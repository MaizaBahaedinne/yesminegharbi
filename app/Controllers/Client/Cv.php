<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Libraries\AttemptLimiter;
use App\Libraries\CvAtsScorer;
use App\Libraries\CvDocx;
use App\Libraries\CvTextParser;
use App\Libraries\CvTranslator;
use App\Models\CareerProfileModel;
use App\Models\CareerReviewModel;
use App\Models\CvAtsTestModel;
use App\Models\CvModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Cv extends BaseController
{
    private CvModel $cvs;
    private CvAtsTestModel $tests;

    public function __construct()
    {
        $this->cvs = new CvModel();
        $this->tests = new CvAtsTestModel();
    }

    public function landing()
    {
        $locale = $this->viewData['siteLocale'] ?? 'fr';
        $titles = [
            'fr' => 'Créer un CV ATS et tester sa compatibilité — Yesmine Gharbi',
            'en' => 'Create an ATS-friendly CV and test its compatibility — Yesmine Gharbi',
            'ar' => 'أنشئ سيرة ذاتية متوافقة مع ATS واختبرها — ياسمين الغربي',
        ];
        $descriptions = [
            'fr' => 'Créez gratuitement un CV structuré pour les ATS et testez-le contre une offre d’emploi.',
            'en' => 'Create a free ATS-friendly CV and check its compatibility with a job description.',
            'ar' => 'أنشئ سيرة ذاتية مجانية ومنظمة لأنظمة ATS واختبر توافقها مع إعلان وظيفة.',
        ];
        return $this->render('pages/cv-ats', [
            'page_title'       => $titles[$locale] ?? $titles['fr'],
            'page_description' => $descriptions[$locale] ?? $descriptions['fr'],
        ]);
    }

    public function index()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }

        return $this->render('client/cv/index', [
            'page_title' => 'Mes CV — Yesmine Gharbi',
            'cvs'        => $this->cvs->forUser($this->userId()),
            'maxCv'      => CvModel::MAX_FREE_CV,
            'testsLeft'  => max(0, CvAtsTestModel::FREE_TESTS_PER_DAY - $this->tests->countToday($this->userId())),
        ]);
    }

    public function create()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        if (($r = $this->requireRoom()) !== null) {
            return $r;
        }

        $langue = (string) $this->request->getPost('langue');
        $langue = isset(CvModel::LANGUES[$langue]) ? $langue : 'fr';
        $titre = trim((string) $this->request->getPost('titre')) ?: 'Mon CV';

        $user = session()->get('user') ?? [];
        $data = CvModel::withDefaults([
            'personal' => [
                'full_name' => trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')),
                'email'     => (string) ($user['email'] ?? ''),
            ],
        ]);

        $id = $this->cvs->insert([
            'user_id' => $this->userId(),
            'titre'   => mb_substr($titre, 0, 120),
            'langue'  => $langue,
            'data'    => json_encode($data, JSON_UNESCAPED_UNICODE),
        ]);

        return redirect()->to(base_url('mon-compte/cv/' . $id));
    }

    /** Crée un CV à partir du texte d'un PDF, lu dans le navigateur (voir cv-import.js). */
    public function import()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        if (($r = $this->requireRoom()) !== null) {
            return $r;
        }

        $text = mb_substr((string) $this->request->getPost('texte'), 0, 60000);
        if (! mb_check_encoding($text, 'UTF-8') || mb_strlen(trim($text)) < 80) {
            return redirect()->to(base_url('mon-compte/cv'))->with('error', 'Aucun texte n’a pu être lu dans ce PDF. Réessayez avec un PDF exporté depuis Word ou un éditeur, pas un scan.');
        }

        $found = (new CvTextParser())->parse($text, mb_substr((string) $this->request->getPost('nom_detecte'), 0, 200));
        // Même nettoyage que pour une saisie dans l'éditeur.
        $input = $found['data'];
        $input['skills'] = implode(',', $input['skills']);
        foreach ($input['experiences'] as &$row) {
            $row['bullets'] = implode("\n", $row['bullets']);
        }
        unset($row);

        $id = $this->cvs->insert([
            'user_id' => $this->userId(),
            'titre'   => mb_substr(trim(strip_tags((string) $this->request->getPost('titre'))) ?: 'CV importé', 0, 120),
            'langue'  => $found['lang'],
            'data'    => json_encode(CvModel::fromInput($input), JSON_UNESCAPED_UNICODE),
        ]);

        return redirect()->to(base_url('mon-compte/cv/' . $id))->with('cv_import', [
            'unplaced' => $found['unplaced'],
            'months'   => $found['guessedMonths'],
        ]);
    }

    public function edit(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);

        return $this->render('client/cv/edit', [
            'page_title' => $cv['titre'] . ' — Mes CV',
            'cv'         => $cv,
            'review'     => (new CareerReviewModel())->of('cv', $id),
            // Version vierge : langues déjà remplies d'où l'on peut partir.
            'sources'    => CvModel::isBlank($cv['data'])
                ? array_keys(array_filter($cv['versions'], static fn ($version) => ! CvModel::isBlank($version)))
                : [],
            'canTranslate' => CvTranslator::isConfigured(),
            'translator'   => CvTranslator::provider(),
        ]);
    }

    public function save(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);

        $data  = CvModel::fromInput((array) $this->request->getPost());
        $titre = trim((string) $this->request->getPost('titre')) ?: $cv['titre'];
        // Langue du contenu envoyé : elle peut différer de la langue active si deux onglets sont ouverts.
        $lang  = (string) $this->request->getPost('cv_lang');
        $lang  = isset(CvModel::LANGUES[$lang]) ? $lang : $cv['langue'];
        $next  = (string) $this->request->getPost('next');

        $switchTo = str_starts_with($next, 'lang:') ? substr($next, 5) : null;
        $switchTo = isset(CvModel::LANGUES[$switchTo ?? '']) ? $switchTo : null;

        $this->cvs->saveVersion($cv, $titre, $lang, $data, $switchTo);

        if ($next === 'autosave') {
            return $this->response->setJSON([
                'sheet' => view('client/cv/_sheet', ['cv' => ['data' => $data, 'langue' => $lang]]),
            ]);
        }

        $redirect = redirect()->to(base_url('mon-compte/cv/' . $id));
        if (str_starts_with($next, 'translate:')) {
            return $this->translate($redirect, $id, $titre, $lang, substr($next, 10));
        }

        return $switchTo !== null ? $redirect : $redirect->with('success', 'CV enregistré.');
    }

    /** Remplit la version $lang, déjà enregistrée, à partir de la version $from. */
    private function translate(RedirectResponse $redirect, int $id, string $titre, string $lang, string $from): RedirectResponse
    {
        $cv     = $this->owned($id);
        $source = $from !== $lang ? ($cv['versions'][$from] ?? null) : null;
        if ($source === null || ! CvTranslator::isConfigured()) {
            return $redirect->with('error', 'Traduction indisponible pour le moment.');
        }
        if (! AttemptLimiter::allow('cv-translate', (string) $this->userId(), 10, DAY)) {
            return $redirect->with('error', 'Limite de traductions atteinte pour aujourd’hui. Réessayez demain.');
        }

        $data = (new CvTranslator())->fill($cv['data'], $source, $from, $lang);
        if ($data === null) {
            return $redirect->with('error', 'La traduction n’a pas abouti. Votre CV n’a pas changé : réessayez dans quelques minutes.');
        }
        $this->cvs->saveVersion($cv, $titre, $lang, $data);

        return $redirect->with('success', 'Traduction terminée. Relisez les textes et modifiez-les si besoin.');
    }

    public function delete(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $this->owned($id);

        $this->tests->where('cv_id', $id)->where('user_id', $this->userId())->delete();
        $this->cvs->delete($id);
        (new CareerReviewModel())->where('kind', 'cv')->where('item_id', $id)->delete();

        return redirect()->to(base_url('mon-compte/cv'))->with('success', 'CV supprimé.');
    }

    public function preview(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);

        return view('client/cv/print', ['cv' => $cv, 'autoPrint' => $this->request->getGet('print') === '1']);
    }

    public function docx(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);

        $name = url_title($cv['data']['personal']['full_name'] ?: $cv['titre'], '-', true) ?: 'cv';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->setHeader('Content-Disposition', 'attachment; filename="CV-' . $name . '.docx"')
            ->setBody((new CvDocx())->build($cv['data'], $cv['langue']));
    }

    public function atsForm(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);

        return $this->render('client/cv/ats', [
            'page_title' => 'Test ATS — ' . $cv['titre'],
            'cv'         => $cv,
            'history'    => $this->tests->forCv($id, $this->userId()),
            'testsLeft'  => max(0, CvAtsTestModel::FREE_TESTS_PER_DAY - $this->tests->countToday($this->userId())),
            'test'       => null,
        ]);
    }

    public function atsRun(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $cv = $this->owned($id);
        $userId = $this->userId();

        if ($this->tests->countToday($userId) >= CvAtsTestModel::FREE_TESTS_PER_DAY) {
            return redirect()->to(base_url('mon-compte/cv/' . $id . '/test-ats'))
                ->with('error', 'Vous avez utilisé vos ' . CvAtsTestModel::FREE_TESTS_PER_DAY . ' tests ATS gratuits aujourd’hui. Revenez demain !');
        }

        $offer = trim(strip_tags((string) $this->request->getPost('offer_text')));
        $jobTitle = mb_substr(trim(strip_tags((string) $this->request->getPost('job_title'))), 0, 190);

        if (mb_strlen($offer) < 200) {
            return redirect()->back()->withInput()
                ->with('error', 'Collez le texte complet de l’offre (au moins 200 caractères) pour un test fiable.');
        }
        $offer = mb_substr($offer, 0, 15000);

        $result = (new CvAtsScorer())->score($cv['data'], $cv['langue'], $offer, $jobTitle);

        $testId = $this->tests->insert([
            'user_id'    => $userId,
            'cv_id'      => $id,
            'job_title'  => $jobTitle,
            'offer_text' => $offer,
            'score'      => $result['score'],
            'result'     => json_encode($result, JSON_UNESCAPED_UNICODE),
        ]);

        return redirect()->to(base_url('mon-compte/cv/test/' . $testId));
    }

    public function atsResult(int $testId)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $test = $this->tests->where('id', $testId)->where('user_id', $this->userId())->first();
        if (! $test) {
            throw PageNotFoundException::forPageNotFound();
        }
        $cv = $this->owned((int) $test['cv_id']);
        $test['result'] = json_decode((string) $test['result'], true) ?: [];

        return $this->render('client/cv/ats', [
            'page_title' => 'Résultat du test ATS — ' . $cv['titre'],
            'cv'         => $cv,
            'history'    => $this->tests->forCv((int) $cv['id'], $this->userId()),
            'testsLeft'  => max(0, CvAtsTestModel::FREE_TESTS_PER_DAY - $this->tests->countToday($this->userId())),
            'test'       => $test,
            'hasProfile' => (new CareerProfileModel())->current($this->userId(), 'active') !== null,
        ]);
    }

    private function requireRoom()
    {
        if (count($this->cvs->forUser($this->userId())) >= CvModel::MAX_FREE_CV) {
            return redirect()->to(base_url('mon-compte/cv'))
                ->with('error', 'Vous avez atteint la limite de ' . CvModel::MAX_FREE_CV . ' CV gratuits. Supprimez-en un pour en créer un nouveau.');
        }

        return null;
    }

    private function requireLogin()
    {
        if (! session()->has('user_id')) {
            return redirect()->to(base_url('connexion'))->with('error', 'Connectez-vous pour créer votre CV et le tester.');
        }

        return null;
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    private function owned(int $id): array
    {
        $cv = $this->cvs->findOwned($id, $this->userId());
        if (! $cv) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $cv;
    }
}
