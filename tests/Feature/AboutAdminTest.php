<?php

namespace Tests\Feature;

use App\Libraries\AboutPage;
use App\Models\SettingsModel;

final class AboutAdminTest extends DatabaseFeatureTestCase
{
    private const ADMIN = ['admin_logged_in' => true, 'admin_id' => 1];

    protected function tearDown(): void
    {
        foreach (array_keys(AboutPage::LANGUES) as $locale) {
            (new SettingsModel())->delete('about_' . $locale);
        }
        parent::tearDown();
    }

    /** Le contenu tel que le formulaire l'envoie. */
    private function form(string $locale): array
    {
        $post            = AboutPage::content($locale);
        $post['story']   = implode("\r\n\r\n", $post['story']);
        $post['skills']  = implode("\r\n", $post['skills']);
        foreach (['companies', 'talents'] as $key) {
            $post[$key]['items'] = implode("\r\n", $post[$key]['items']);
        }

        return $post;
    }

    public function testAdminOnly(): void
    {
        $this->get('admin/about')->assertRedirect();
        $this->csrfPost('admin/about/fr/update', $this->form('fr'))->assertRedirect();
        $this->assertSame([], AboutPage::saved('fr'));
    }

    public function testSavingUnchangedFormKeepsThePage(): void
    {
        foreach (array_keys(AboutPage::LANGUES) as $locale) {
            $before = $this->get('a-propos?lang=' . $locale)->getBody();
            $this->withSession(self::ADMIN)->get('admin/about/' . $locale)->assertStatus(200);
            $this->withSession(self::ADMIN)->csrfPost("admin/about/{$locale}/update", $this->form($locale))->assertRedirect();
            $this->assertNotSame([], AboutPage::saved($locale));
            $main = static fn (string $html): string => preg_replace('/<!-- DEBUG-VIEW.*?-->|[a-f0-9]{32,}/', '', substr($html, strpos($html, '<section'), strpos($html, '<footer') - strpos($html, '<section')));
            $this->assertSame($main($before), $main($this->get('a-propos?lang=' . $locale)->getBody()));
        }
    }

    public function testEditsAreShownAndEscaped(): void
    {
        $post = $this->form('fr');
        $post['h1']   = 'Yesmine *<script>x</script>*';
        $post['path'] = [
            7 => ['title' => 'Nouvelle étape', 'org' => 'Société Zéta', 'logo' => '', 'dates' => '2026', 'text' => 'Texte'],
            2 => $post['path'][1],
            9 => ['title' => '', 'org' => '', 'logo' => 'crit', 'dates' => '', 'text' => ''],
        ];
        $post['media'] = [];
        $this->withSession(self::ADMIN)->csrfPost('admin/about/fr/update', $post)->assertRedirect();

        $this->assertSame(['Nouvelle étape', 'Chargée de recrutement IT'], array_column(AboutPage::content('fr')['path'], 'title'));
        $body = $this->get('a-propos?lang=fr')->getBody();
        $this->assertStringContainsString('<em>&lt;script&gt;x&lt;/script&gt;</em>', $body);
        $this->assertStringContainsString('<b dir="ltr">SZ</b>', $body);
        $this->assertStringNotContainsString('OPTIMA', $body);
        $this->get('a-propos?lang=en')->assertSee('OPTIMA');
        $this->assertArrayNotHasKey('about_fr', (new SettingsModel())->getAll());

        $this->withSession(self::ADMIN)->csrfPost('admin/about/fr/reset')->assertRedirect();
        $this->get('a-propos?lang=fr')->assertSee('OPTIMA');
    }

    public function testMissingTitleSavesNothing(): void
    {
        $result = $this->withSession(self::ADMIN)->csrfPost('admin/about/fr/update', ['h1' => ' ', 'hook' => 'Texte gardé'] + $this->form('fr'));
        $result->assertSee('Rien n’a été enregistré');
        $result->assertSee('Texte gardé');
        $this->assertSame([], AboutPage::saved('fr'));
    }

    public function testTranslationKeepsNamesLogosAndNumbers(): void
    {
        $source = AboutPage::content('fr');
        $result = AboutPage::translate($source, static fn (array $texts): array => array_map(static fn (string $t): string => 'T:' . $t, $texts));
        $this->assertSame('T:' . $source['h1'], $result['h1']);
        $this->assertSame('T:' . $source['path'][1]['title'], $result['path'][1]['title']);
        $this->assertSame(array_column($source['path'], 'org'), array_column($result['path'], 'org'));
        $this->assertSame(array_column($source['path'], 'logo'), array_column($result['path'], 'logo'));
        $this->assertSame('{instagram}', $result['numbers'][1]['value']);
        $this->assertNull(AboutPage::translate($source, static fn (): ?array => null));
    }
}
