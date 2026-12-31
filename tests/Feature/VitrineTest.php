<?php

namespace Tests\Feature;

use App\Models\NewsArticleModel;
use App\Models\NewsletterModel;
use App\Models\RessourceModel;
use App\Models\SettingsModel;
use App\Models\UserModel;

final class VitrineTest extends DatabaseFeatureTestCase
{
    public function testGuidesFillTheResourcesPage(): void
    {
        foreach (['ressources', 'ressources?access=gratuit', 'ressources?thematique=ia-carriere'] as $url) {
            $this->get($url)->assertSee('guides/offres-adaptees-profil');
        }
        $this->get('ressources?type=checklist')->assertDontSee('guides/offres-adaptees-profil');
        $this->get('ressources?type=checklist')->assertSee('guides/diagnostic-linkedin');
    }

    public function testLegalPagesHideWhatIsNotFilledIn(): void
    {
        $settings = new SettingsModel();
        $settings->saveAll(['legal_address' => '', 'legal_host' => '', 'legal_name' => 'Société <Test>']);
        $page = $this->get('mentions-legales?lang=fr');
        $page->assertStatus(200);
        $page->assertSee('Société &lt;Test&gt;');
        $page->assertDontSee('Adresse');
        $page->assertDontSee('Hébergement');

        $settings->saveAll(['legal_host' => 'Hébergeur SA']);
        $this->get('mentions-legales?lang=fr')->assertSee('Hébergeur SA');
        foreach (['fr', 'en', 'ar'] as $locale) {
            $this->get('confidentialite?lang=' . $locale)->assertDontSee('{');
        }
        $settings->saveAll(['legal_host' => '', 'legal_name' => '']);
    }

    public function testArticleTitlesAreNotShouted(): void
    {
        $show = static fn (string $titre, string $extrait = ''): array => NewsArticleModel::forDisplay(['titre' => $titre, 'extrait' => $extrait]);
        $this->assertSame('Vous visez le salaire idéal ?', $show('VOUS VISEZ LE SALAIRE IDÉAL ?')['titre']);
        $this->assertSame(['titre' => 'Checklist diagnostic LinkedIn', 'extrait' => ''], $show('CHECKLIST DIAGNOSTIC LINKEDIN', 'Checklist Diagnostic LinkedIn '));
        $this->assertSame(['titre' => 'Mon CV en 2026', 'extrait' => 'Un résumé'], $show('Mon CV en 2026', 'Un résumé'));
    }

    public function testAccountNeedsOnlyNameAndEmail(): void
    {
        $email = 'zoe-' . bin2hex(random_bytes(5)) . '@example.com';
        $this->get('inscription')->assertDontSee('date_naissance');
        $this->csrfPost('inscription', ['prenom' => 'Zoé', 'nom' => "Ben-Ali d'Été", 'email' => $email])->assertRedirect();
        $user = (new UserModel())->findByEmail($email);
        $this->assertSame('Zoé', $user['prenom']);
        $this->assertNull($user['date_naissance']);

        $this->csrfPost('inscription', ['prenom' => '<b>x</b>', 'nom' => 'Test', 'email' => 'x' . $email])->assertRedirect();
        $this->assertNull((new UserModel())->findByEmail('x' . $email));
    }

    public function testPagesUseVous(): void
    {
        $texts  = [];
        $career = require APPPATH . 'Language/fr/Career.php';
        array_walk_recursive($career, static function ($text) use (&$texts): void { $texts[] = $text; });
        $this->assertSame([], preg_grep("/\\b(tu|ton|ta|tes|toi|te)\\b|\\bt’/iu", $texts));
    }

    public function testDownloadSubscribesOnlyOnRequest(): void
    {
        $model = new RessourceModel();
        $id    = $model->insert(['slug' => 'libre-' . bin2hex(random_bytes(5)), 'titre' => 'Libre', 'type' => 'guide', 'thematique' => 'carriere', 'is_premium' => 0, 'prix' => 0], true);
        foreach ([[], ['newsletter' => '1']] as $choice) {
            $email  = 'dl-' . bin2hex(random_bytes(5)) . '@example.com';
            $result = $this->csrfPost('api/ressource-download', $choice + ['prenom' => 'ياسمين', 'nom' => 'Élodie', 'email' => $email, 'resource_id' => $id]);
            $this->assertTrue(json_decode($result->getJSON(), true)['success']);
            $this->assertSame($choice !== [], (bool) (new NewsletterModel())->isSubscribed($email));
        }
        $model->delete($id, true);
    }

    public function testAboutPageIsAnOnlineCvInThreeLanguages(): void
    {
        $shape = static fn (array $a) => array_map(static fn ($v) => is_array($v) ? count($v, COUNT_RECURSIVE) : 1, $a);
        $fr    = require APPPATH . 'Language/fr/About.php';
        foreach (['fr', 'en', 'ar'] as $locale) {
            $text = require APPPATH . "Language/{$locale}/About.php";
            $this->assertSame($shape($fr), $shape($text));
            $page = $this->get('a-propos?lang=' . $locale);
            $page->assertStatus(200);
            $this->assertSame(1, substr_count($page->getBody(), '<h1'));
            $page->assertSee('LYNDATAS');
            $page->assertDontSee('About.');
            $page->assertDontSee('COMPLÉTER');
            $this->assertFileExists(FCPATH . "assets/cv/cv-yesmine-gharbi-{$locale}.pdf");
        }
        $this->assertLessThanOrEqual(120, count(preg_split('/\s+/u', implode(' ', $fr['story']))));
    }
}
