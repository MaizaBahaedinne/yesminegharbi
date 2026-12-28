<?php

namespace Tests\Feature;

use App\Libraries\CareerInterview;
use App\Libraries\CvAdapter;
use App\Models\CareerProfileModel;
use App\Models\CareerReviewModel;
use App\Models\CvAtsTestModel;
use App\Models\CvModel;

class CareerProfileTest extends DatabaseFeatureTestCase
{
    private const HOME = 'mon-compte/profil-carriere';
    private const LONG = 'J’ai créé un tableau Excel de sourcing que toute l’équipe utilise encore, et le délai a baissé de 30 %.';
    private const OFFER = 'Nous cherchons une personne pour le sourcing de profils techniques. Sourcing LinkedIn, entretiens, reporting Excel, onboarding des salariés. Le reporting et le sourcing sont au cœur du poste. Onboarding apprécié, marque employeur également.';

    private array $user;

    private function send(string $path, array $data = [])
    {
        return $this->withSession($this->sessionFor($this->user))->csrfPost($path, $data);
    }

    /** Répond à tout le questionnaire avec une réponse longue, ou passe la question si $skip. */
    private function fillAll(string $job, bool $skip = false)
    {
        $this->send(self::HOME . '/questionnaire');
        $n = 0;
        foreach (CareerInterview::QUESTIONS as $key => [, , $type]) {
            $n++;
            $data = match (true) {
                $key === 'job' => ['text' => $job],
                $skip          => ['next' => 'skip'],
                $type === 'one' || $type === 'many' => ['choice' => [array_key_first(lang('Career.options.' . $key))]],
                default        => ['text' => self::LONG],
            };
            $response = $this->send(self::HOME . '/questions/' . $n, $data);
        }

        return $response;
    }

    public function testFollowUpRules(): void
    {
        $ask = static fn (string $key, string $text, array $others = []) => CareerInterview::followUp($key, [$key => ['text' => $text]] + $others);

        $this->assertSame('example', $ask('s1', 'Un rapport'));
        $this->assertSame('action', $ask('w1', 'J’ai géré'));
        $this->assertSame('number', $ask('w4', 'J’ai fait gagner beaucoup de temps à toute mon équipe pendant plusieurs mois de suite'));
        $this->assertNull($ask('w4', 'J’ai fait gagner environ ٣٠ minutes par jour à chaque personne de mon équipe commerciale'));
        $this->assertNull($ask('w2', 'Non.'));
        $this->assertNull($ask('w2', 'لا'));
        $this->assertNull($ask('job', 'RH'));
        $this->assertNull(CareerInterview::followUp('s1', ['s1' => ['text' => 'Un rapport', 'asked' => 'example']]));
        $this->assertNull($ask('s1', 'Un rapport', array_fill_keys(['s2', 's3', 'w1', 'w2', 'w3'], ['asked' => 'action'])));
    }

    public function testJobFamilies(): void
    {
        foreach (['Développeuse PHP' => 'it', 'Chargée de recrutement' => 'hr', 'محاسب' => 'finance', 'Sales manager' => 'sales', 'Infirmier' => 'health', 'أستاذة' => 'teaching', 'Pâtissier' => 'general'] as $job => $family) {
            $this->assertSame($family, CareerInterview::family($job), $job);
        }
    }

    public function testJobWinsOverIndustryAndProperNounsKeepTheirCase(): void
    {
        $this->assertSame('hr', CareerInterview::family('Chargée de recrutement', 'Informatique'));
        $this->assertSame('it', CareerInterview::family('Chef de projet', 'Informatique'));
        $words = (new \App\Libraries\CvAtsScorer())->originals('Maîtrise du sourcing LinkedIn et Excel. Onboarding, SIRH.');
        $this->assertSame(['maîtrise', 'LinkedIn', 'Excel', 'onboarding', 'SIRH'], [$words['maitrise'], $words['linkedin'], $words['excel'], $words['onboarding'], $words['sirh']]);
    }

    public function testEveryQuestionExistsInTheThreeLanguages(): void
    {
        foreach (['fr', 'en', 'ar'] as $locale) {
            service('language')->setLocale($locale);
            foreach (['Développeur', 'RH', 'Infirmier', 'Professeur', 'Comptable', 'Commercial', 'Marketing', 'Logistique', 'Pâtissier'] as $job) {
                foreach (array_keys(CareerInterview::QUESTIONS) as $key) {
                    $this->assertStringNotContainsString('Career.', CareerInterview::question($key, ['job' => ['text' => $job]]));
                }
            }
        }
        service('language')->setLocale('fr');
    }

    public function testInterviewAsksOnceThenBuildsVersionedProfile(): void
    {
        $this->user = $this->createUser();
        $model = new CareerProfileModel();
        $id = (int) $this->user['id'];

        $this->send(self::HOME . '/questionnaire');
        $this->send(self::HOME . '/questions/1', ['text' => 'Recruteuse']);
        $this->send(self::HOME . '/questions/4', ['text' => 'Un rapport'])->assertRedirectTo(base_url(self::HOME . '/questions/4'));
        $this->send(self::HOME . '/questions/4', ['text' => 'Un rapport', 'more' => 'Vite'])->assertRedirectTo(base_url(self::HOME . '/questions/5'));

        $this->fillAll('Recruteuse')->assertRedirectTo(base_url(self::HOME));
        $first = $model->current($id, 'active');
        $this->assertSame(1, (int) $first['version']);
        $this->assertCount(24, $first['data']['items']);
        $this->assertNull($model->current($id, 'draft'));

        $this->send(self::HOME, ['job' => 'Recruteuse IT', 'items' => ['s1' => 'Texte relu <b>x</b>', 's2' => '']]);
        $edited = $model->current($id, 'active')['data'];
        $this->assertSame('Texte relu x', $edited['items'][0]['text']);
        $this->assertCount(23, $edited['items']);

        $this->fillAll('Recruteuse');
        $this->assertSame(2, (int) $model->current($id, 'active')['version']);
        $this->assertSame($edited['items'], $model->findOwned((int) $first['id'], $id)['data']['items']);
        $this->assertNull($model->findOwned((int) $first['id'], $id + 1));

        $this->send(self::HOME . '/supprimer');
        $this->assertSame(0, $model->where('user_id', $id)->countAllResults());
    }

    public function testEmptyInterviewDoesNotCreateAProfile(): void
    {
        $this->user = $this->createUser();
        $this->fillAll('Recruteuse', true)->assertRedirectTo(base_url(self::HOME . '/questions/2'));
        $this->assertNull((new CareerProfileModel())->current((int) $this->user['id'], 'active'));
    }

    public function testVoiceNeedsAnAccountAndAConfiguredService(): void
    {
        $this->withSession([])->csrfPost(self::HOME . '/transcrire')->assertStatus(401);
        $this->user = $this->createUser();
        $this->send(self::HOME . '/transcrire')->assertStatus(422);
        $this->send(self::HOME . '/questionnaire');
        $page = $this->withSession($this->sessionFor($this->user))->get(self::HOME . '/questions/1');
        $page->assertSee('data-listen=');
        $page->assertDontSee('data-record=');
    }

    public function testAdaptingAddsOnlyWhatWasTicked(): void
    {
        $this->user = $this->createUser();
        $this->fillAll('Recruteuse');
        $cvs   = new CvModel();
        $cvId  = $cvs->insert(['user_id' => $this->user['id'], 'titre' => 'CV', 'langue' => 'fr', 'data' => json_encode(CvModel::withDefaults([
            'experiences' => [['title' => 'Assistante', 'company' => 'Alpha', 'city' => '', 'start' => '2020-01', 'end' => '', 'current' => true, 'bullets' => ['Accueil']]],
        ]))], true);
        $this->send('mon-compte/cv/' . $cvId . '/test-ats', ['job_title' => 'Recruteuse IT', 'offer_text' => self::OFFER]);
        $test   = (new CvAtsTestModel())->where('cv_id', $cvId)->first();
        $result = json_decode($test['result'], true);
        $this->assertTrue(CvAdapter::isWeak($result));

        $page = $this->withSession($this->sessionFor($this->user))->get('mon-compte/cv/test/' . $test['id'] . '/adapter');
        $page->assertDontSee('Créé un tableau Excel de sourcing');
        $reviews = new CareerReviewModel();
        $reviews->where('user_id', $this->user['id'])->set(['status' => 'approved'])->update();

        $page = $this->withSession($this->sessionFor($this->user))->get('mon-compte/cv/test/' . $test['id'] . '/adapter');
        $page->assertSee('Créé un tableau Excel de sourcing');
        $page->assertSee('salariés');

        $url = 'mon-compte/cv/test/' . $test['id'] . '/adapter';
        $this->send($url, ['target' => 'copy', 'sentences' => [['text' => 'non cochée', 'to' => '0']]])->assertRedirectTo(base_url($url));
        $this->assertCount(1, $cvs->forUser((int) $this->user['id']));

        $this->send($url, ['target' => 'copy', 'headline' => '1', 'skills' => ['onboarding'], 'sentences' => [
            ['on' => '1', 'text' => 'Créé un outil de sourcing', 'to' => '0'], ['text' => 'non cochée', 'to' => '0'],
        ]]);
        $this->assertSame(['Accueil'], $cvs->findOwned((int) $cvId, (int) $this->user['id'])['data']['experiences'][0]['bullets']);
        $copy = $cvs->where('user_id', $this->user['id'])->orderBy('id', 'DESC')->first();
        $data = json_decode($copy['data'], true);
        $this->assertSame(['Accueil', 'Créé un outil de sourcing'], $data['experiences'][0]['bullets']);
        $this->assertSame(['onboarding'], $data['skills']);
        $this->assertSame('Recruteuse IT', $data['personal']['headline']);

        $review = $reviews->of('cv', (int) $copy['id']);
        $this->assertSame('pending', $review['status']);
        $this->admin()->get('admin/validations/' . $review['id'])->assertSee('Créé un outil de sourcing');
        $this->decide($review, ['decision' => 'approved', 'advice' => 'Beau travail']);
        $this->withSession($this->sessionFor($this->user))->get('mon-compte/cv/' . $copy['id'])->assertSee('Beau travail');

        $this->user = $this->createUser();
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->send($url, ['headline' => '1']);
    }

    private function admin(): self
    {
        return $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@example.com']);
    }

    private function decide(array $review, array $data)
    {
        return $this->admin()->csrfPost('admin/validations/' . $review['id'], $data);
    }

    public function testEveryProfileWaitsForYesmineAndThePlanStaysHiddenUntilApproved(): void
    {
        $this->user = $this->createUser();
        $id      = (int) $this->user['id'];
        $reviews = new CareerReviewModel();
        $home    = fn () => $this->withSession($this->sessionFor($this->user))->get(self::HOME);

        $this->fillAll('Recruteuse');
        $profile = (new CareerProfileModel())->current($id, 'active');
        $review  = $reviews->of('profile', (int) $profile['id']);
        $this->assertSame('pending', $review['status']);
        $this->assertNull($reviews->approvedProfileId($id));
        $home()->assertSee(lang('Career.review.pending'));

        $this->withSession($this->sessionFor($this->user))->get('admin/validations/' . $review['id'])->assertRedirect();
        $this->admin()->get('admin/validations')->assertSee('Recruteuse');
        $page = $this->admin()->get('admin/validations/' . $review['id']);
        $page->assertSee('Créé un tableau Excel de sourcing');
        $page->assertSee(lang('Career.draft.step_cv'));

        $this->decide($review, ['decision' => 'returned', 'steps' => 'Brouillon caché']);
        $this->assertSame('pending', $reviews->of('profile', (int) $profile['id'])['status']);
        $this->decide($review, ['decision' => 'returned', 'steps' => 'Brouillon caché', 'advice' => 'Précise les chiffres']);
        $page = $home();
        $page->assertSee('Précise les chiffres');
        $page->assertDontSee('Brouillon caché');

        $this->send(self::HOME, ['job' => 'Recruteuse', 'items' => ['s1' => 'Texte complété']]);
        $this->assertSame('pending', $reviews->of('profile', (int) $profile['id'])['status']);
        $this->decide($review, ['decision' => 'approved', 'steps' => '']);
        $this->assertNull($reviews->approvedProfileId($id));
        $this->decide($review, ['decision' => 'approved', 'steps' => "Étape une\n\nÉtape deux <b>x</b>"]);
        $this->assertSame((int) $profile['id'], $reviews->approvedProfileId($id));
        $home()->assertSee('<li>Étape deux x</li>');

        // Nouvelle version : elle attend, l'ancienne validée reste utilisable.
        $this->fillAll('Recruteuse');
        $this->assertSame((int) $profile['id'], $reviews->approvedProfileId($id));
        $home()->assertSee(lang('Career.review.pending'));

        $this->send(self::HOME . '/supprimer');
        $this->assertSame(0, $reviews->where('user_id', $id)->countAllResults());
    }

    public function testOldProfilesAreOnlySharedWhenSent(): void
    {
        $this->user = $this->createUser();
        $this->fillAll('Recruteuse');
        $reviews = new CareerReviewModel();
        $reviews->where('user_id', $this->user['id'])->delete();
        $this->withSession($this->sessionFor($this->user))->get(self::HOME)->assertSee(lang('Career.review.send_title'));
        $this->assertSame(0, $reviews->where('user_id', $this->user['id'])->countAllResults());
        $this->send(self::HOME . '/envoyer');
        $this->assertSame(1, $reviews->where('user_id', $this->user['id'])->where('status', 'pending')->countAllResults());
    }

    public function testReviewTextsExistInTheThreeLanguages(): void
    {
        $keys = static fn (string $l): array => array_map('array_keys', array_intersect_key(require APPPATH . 'Language/' . $l . '/Career.php', array_flip(['review', 'draft', 'mail'])));
        $this->assertCount(3, $keys('fr'));
        $this->assertSame($keys('fr'), $keys('en'));
        $this->assertSame($keys('fr'), $keys('ar'));
    }
}
