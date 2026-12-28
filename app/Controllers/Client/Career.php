<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Libraries\AttemptLimiter;
use App\Libraries\CareerInterview;
use App\Libraries\CvAdapter;
use App\Libraries\CvAtsScorer;
use App\Libraries\SpeechToText;
use App\Models\CareerProfileModel;
use App\Models\CareerReviewModel;
use App\Models\CvAtsTestModel;
use App\Models\CvModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Profil Carrière : questionnaire guidé, profil modifiable et adaptation d'un CV à une offre. */
class Career extends BaseController
{
    private const HOME = 'mon-compte/profil-carriere';

    private CareerProfileModel $profiles;
    private CareerReviewModel $reviews;

    public function __construct()
    {
        $this->profiles = new CareerProfileModel();
        $this->reviews  = new CareerReviewModel();
    }

    public function landing()
    {
        return $this->render('pages/profil-carriere', [
            'page_title'       => lang('Career.name') . ' — Yesmine Gharbi',
            'page_description' => lang('Career.landing_intro'),
            'hasProfile'       => session()->has('user_id') && $this->profiles->current($this->userId(), 'active') !== null,
        ]);
    }

    public function index()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        // Venu d'un test ATS sans profil : on y reviendra après le questionnaire.
        if (ctype_digit((string) $this->request->getGet('offre'))) {
            session()->set('career_offer', (int) $this->request->getGet('offre'));
        }
        $draft = $this->profiles->current($this->userId(), 'draft');

        return $this->show($this->profiles->current($this->userId(), 'active'), [
            'draft'    => $draft,
            'resumeAt' => $draft['data']['at'] ?? 1,
        ]);
    }

    public function version(int $id)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $profile = $this->profiles->findOwned($id, $this->userId()) ?? throw PageNotFoundException::forPageNotFound();
        if ($profile['status'] === 'active') {
            return redirect()->to(base_url(self::HOME));
        }

        return $this->show($profile);
    }

    private function show(?array $profile, array $data = []): string
    {
        return $this->render('client/career/profile', $data + [
            'page_title' => lang('Career.title') . ' — Yesmine Gharbi',
            'profile'    => $profile,
            'review'     => $profile ? $this->reviews->of('profile', (int) $profile['id']) : null,
            'archived'   => $this->profiles->archived($this->userId()),
            'offer'      => session('career_offer'),
            'draft'      => null,
            'resumeAt'   => 1,
        ]);
    }

    /** Ouvre le questionnaire : nouveau, repris ou refait. */
    public function start()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }

        return $this->toQuestion($this->profiles->startDraft($this->userId())['data']['at'] ?? 1);
    }

    public function question(int $n)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $draft = $this->profiles->current($this->userId(), 'draft');
        if ($draft === null) {
            return redirect()->to(base_url(self::HOME));
        }
        $key = $this->key($n);

        return $this->render('client/career/question', [
            'page_title' => lang('Career.progress', [$n, count(CareerInterview::QUESTIONS)]) . ' — ' . lang('Career.name'),
            'n'          => $n,
            'total'      => count(CareerInterview::QUESTIONS),
            'key'        => $key,
            'step'       => CareerInterview::QUESTIONS[$key][0],
            'type'       => CareerInterview::QUESTIONS[$key][2],
            'question'   => CareerInterview::question($key, $draft['answers']),
            'answer'     => $draft['answers'][$key] ?? [],
            'answers'    => $draft['answers'],
        ]);
    }

    public function answer(int $n)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $draft = $this->profiles->current($this->userId(), 'draft');
        if ($draft === null) {
            return redirect()->to(base_url(self::HOME));
        }
        $key     = $this->key($n);
        $type    = CareerInterview::QUESTIONS[$key][2];
        $answers = $draft['answers'];
        $skip    = $this->request->getPost('next') === 'skip';

        if ($skip) {
            if ($key === 'job') {
                return $this->toQuestion($n)->with('error', lang('Career.job_required'));
            }
            $answers[$key] = ['skipped' => true] + array_intersect_key($answers[$key] ?? [], ['asked' => 1]);
        } elseif ($type === 'one' || $type === 'many') {
            $choice = array_values(array_intersect(array_keys(lang('Career.options.' . $key)), (array) $this->request->getPost('choice')));
            if ($choice === []) {
                return $this->toQuestion($n)->with('error', lang('Career.required'));
            }
            $answers[$key] = ['choice' => $type === 'one' ? array_slice($choice, 0, 1) : $choice];
        } else {
            $text = $this->text('text', $type === 'line' ? 190 : 1500);
            if ($text === '') {
                return $this->toQuestion($n)->with('error', lang($key === 'job' ? 'Career.job_required' : 'Career.required'));
            }
            $answers[$key] = array_filter([
                'text'  => $text,
                'more'  => $this->text('more', 1500),
                'asked' => $answers[$key]['asked'] ?? null,
            ]);
            $follow = CareerInterview::followUp($key, $answers);
            if ($follow !== null) {
                $answers[$key]['asked'] = $follow;
                $this->profiles->saveAnswers($draft['id'], $answers, $n);

                return $this->toQuestion($n);
            }
        }
        $this->profiles->saveAnswers($draft['id'], $answers, min($n + 1, count(CareerInterview::QUESTIONS)));

        return $n < count(CareerInterview::QUESTIONS) ? $this->toQuestion($n + 1) : $this->finish($draft, $answers);
    }

    /** Vocal envoyé par career-voice.js : renvoie le texte, sans rien conserver. */
    public function transcribe()
    {
        $fail = fn (int $status, string $key) => $this->response->setStatusCode($status)->setJSON(['error' => lang('Career.voice.' . $key)]);
        if (! session()->has('user_id')) {
            return $fail(401, 'failed');
        }
        $file = $this->request->getFile('audio');
        if (! SpeechToText::isConfigured() || $file === null || ! $file->isValid() || $file->getSize() > SpeechToText::MAX_BYTES) {
            return $fail(422, 'failed');
        }
        if (! AttemptLimiter::allow('career-voice', (string) $this->userId(), 80, DAY)) {
            return $fail(429, 'limit');
        }
        // Libère la session : les autres pages de la personne ne doivent pas attendre la transcription.
        session_write_close();
        $text = (new SpeechToText())->transcribe((string) file_get_contents($file->getTempName()), $this->viewData['siteLocale']);
        if ($text === null || $text === '') {
            return $fail($text === null ? 502 : 422, $text === null ? 'failed' : 'empty');
        }

        return $this->response->setJSON(['text' => $text]);
    }

    private function finish(array $draft, array $answers)
    {
        $data = CareerInterview::build($answers);
        if (count($data['items']) < 3) {
            return $this->toQuestion($this->firstSkipped($answers))->with('error', lang('Career.too_empty'));
        }
        $this->profiles->activate($draft, $data, $this->viewData['siteLocale']);
        // La version remplacée n'a plus à être relue ; validée, elle sert jusqu'à la validation de la nouvelle.
        $this->reviews->where('user_id', $this->userId())->where('kind', 'profile')->where('status !=', 'approved')->delete();
        $this->reviews->submit($this->userId(), 'profile', (int) $draft['id']);

        return redirect()->to(base_url(self::HOME))->with('success', lang('Career.created'));
    }

    public function save()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $profile = $this->profiles->current($this->userId(), 'active');
        if ($profile !== null) {
            $data = $profile['data'];
            foreach (['job', 'domain', 'years'] as $field) {
                $data[$field] = $this->text($field, 500);
            }
            $texts = (array) $this->request->getPost('items');
            foreach ($data['items'] as $i => &$item) {
                if (isset($texts[$item['key']]) && is_string($texts[$item['key']])) {
                    $item['text'] = mb_substr(trim(strip_tags($texts[$item['key']])), 0, 3000);
                }
                if ($item['text'] === '') {
                    unset($data['items'][$i]);
                }
            }
            unset($item);
            $data['items'] = array_values($data['items']);
            $this->profiles->update($profile['id'], ['data' => json_encode($data, JSON_UNESCAPED_UNICODE)]);
            if (($this->reviews->of('profile', (int) $profile['id'])['status'] ?? '') === 'returned') {
                return $this->submit();
            }
        }

        return redirect()->to(base_url(self::HOME))->with('success', lang('Career.saved'));
    }

    /** Envoie la version active à Yesmine : après un complément, ou pour un profil créé avant les validations. */
    public function submit()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $profile = $this->profiles->current($this->userId(), 'active');
        if ($profile !== null && ($this->reviews->of('profile', (int) $profile['id'])['status'] ?? '') !== 'approved') {
            $this->reviews->submit($this->userId(), 'profile', (int) $profile['id']);
        }

        return redirect()->to(base_url(self::HOME))->with('success', lang('Career.review.sent'));
    }

    public function delete()
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        $this->profiles->where('user_id', $this->userId())->delete();
        $this->reviews->where('user_id', $this->userId())->where('kind', 'profile')->delete();

        return redirect()->to(base_url(self::HOME))->with('success', lang('Career.deleted'));
    }

    public function adaptForm(int $testId)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        [$test, $cv] = $this->offer($testId);
        session()->remove('career_offer');
        $approved = $this->reviews->approvedProfileId($this->userId());
        $profile  = $approved ? $this->profiles->findOwned($approved, $this->userId()) : null;

        return $this->render('client/career/adapt', [
            'page_title'  => lang('Career.adapt.title') . ' — ' . $cv['titre'],
            'test'        => $test,
            'cv'          => $cv,
            'profile'     => $profile,
            'waiting'     => $profile === null && $this->profiles->current($this->userId(), 'active') !== null,
            'suggestions' => (new CvAdapter())->suggest($cv['data'], $test['result'], (string) $test['offer_text'], $profile),
            'room'        => $this->hasRoom(),
        ]);
    }

    public function adapt(int $testId)
    {
        if (($r = $this->requireLogin()) !== null) {
            return $r;
        }
        [$test, $cv] = $this->offer($testId);
        $job = trim((string) $test['job_title']);

        [$data, $changes] = (new CvAdapter())->apply($cv['data'], (array) $this->request->getPost(), $job);
        if ($changes === []) {
            return redirect()->to(base_url('mon-compte/cv/test/' . $testId . '/adapter'))->with('error', lang('Career.adapt.nothing'));
        }

        $cvs = new CvModel();
        $id  = (int) $cv['id'];
        if ($this->request->getPost('target') === 'copy' && $this->hasRoom()) {
            $id = (int) $cvs->insert([
                'user_id' => $this->userId(),
                'titre'   => mb_substr($cv['titre'] . ' — ' . ($job ?: lang('Career.adapt.title')), 0, 120),
                'langue'  => $cv['langue'],
                'data'    => json_encode($data, JSON_UNESCAPED_UNICODE),
            ]);
        } else {
            $cvs->saveVersion($cv, $cv['titre'], $cv['langue'], $data);
        }

        $this->reviews->submit($this->userId(), 'cv', $id, ['job' => $job, 'changes' => $changes]);

        $score = static fn (array $d): int => (new CvAtsScorer())->score($d, $cv['langue'], (string) $test['offer_text'], $job)['score'];

        return redirect()->to(base_url('mon-compte/cv/' . $id))->with('cv_adapt', [
            'before' => $score($cv['data']), 'after' => $score($data), 'changes' => $changes,
        ]);
    }

    /** @return array{array, array} Le test ATS et son CV, s'ils appartiennent à la personne connectée. */
    private function offer(int $testId): array
    {
        $test = (new CvAtsTestModel())->where('id', $testId)->where('user_id', $this->userId())->first();
        $cv   = $test ? (new CvModel())->findOwned((int) $test['cv_id'], $this->userId()) : null;
        if ($cv === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $test['result'] = json_decode((string) $test['result'], true) ?: [];

        return [$test, $cv];
    }

    private function hasRoom(): bool
    {
        return (new CvModel())->where('user_id', $this->userId())->countAllResults() < CvModel::MAX_FREE_CV;
    }

    private function key(int $n): string
    {
        return array_keys(CareerInterview::QUESTIONS)[$n - 1] ?? throw PageNotFoundException::forPageNotFound();
    }

    private function firstSkipped(array $answers): int
    {
        foreach (array_keys(CareerInterview::QUESTIONS) as $i => $key) {
            if (empty($answers[$key]) || ! empty($answers[$key]['skipped'])) {
                return $i + 1;
            }
        }

        return 4;
    }

    private function toQuestion(int $n)
    {
        return redirect()->to(base_url(self::HOME . '/questions/' . $n));
    }

    private function text(string $field, int $max): string
    {
        $value = $this->request->getPost($field);

        return is_string($value) ? mb_substr(trim(strip_tags($value)), 0, $max) : '';
    }

    private function requireLogin()
    {
        return session()->has('user_id') ? null : redirect()->to(base_url('connexion'))->with('error', lang('Career.login'));
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }
}
