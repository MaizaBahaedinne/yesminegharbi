<?php

namespace Tests\Feature;

use App\Libraries\GuideText;
use App\Models\GuideModel;
use CodeIgniter\Exceptions\PageNotFoundException;

final class GuidesTest extends DatabaseFeatureTestCase
{
    public function testEveryGuideIsPublishedInThreeLanguages(): void
    {
        foreach (['fr', 'en', 'ar'] as $locale) {
            $guides = (new GuideModel())->published($locale);
            $this->assertGreaterThanOrEqual(12, count($guides));
            $index = $this->get('guides?lang=' . $locale);
            foreach (array_slice($guides, 0, 12) as $guide) {
                $this->assertSame($locale, $guide['langue'], $guide['slug']);
                $index->assertSee(esc($guide['titre']));
                $this->get('guides/' . $guide['slug'] . '?lang=' . $locale)->assertSee('lang="' . $locale . '" dir="' . ($locale === 'ar' ? 'rtl' : 'ltr'));
            }
        }
    }

    public function testTranslationsKeepTheSameStructure(): void
    {
        $shape = static fn (string $text): array => array_map(static fn (string $p): int => preg_match_all($p, $text), ['/^## /m', '/^```/m', '/^- \[ \]/m', '/^\? /m', '/^= /m', '/\]\(/']);
        foreach ((new GuideModel())->published('fr') as $guide) {
            foreach (['en', 'ar'] as $langue) {
                $other = (new GuideModel())->where(['slug' => $guide['slug'], 'langue' => $langue])->first();
                if ($other && (int) $guide['ordre'] !== 11 && (int) $guide['ordre'] !== 9) {
                    $this->assertSame($shape($guide['contenu']), $shape($other['contenu']), $guide['slug'] . ' ' . $langue);
                }
            }
        }
    }

    public function testAutomaticTranslationKeepsMarkupAndPrompts(): void
    {
        $upper = static fn (array $texts): array => array_map('mb_strtoupper', $texts);
        $text  = "## Titre\n- [ ] Une **bonne** photo (5)\n1. Ouvrez [Claude](https://claude.ai), puis\n```\nne pas toucher\n```\n= 0-50 | moyen | texte";
        $this->assertSame(
            "## TITRE\n- [ ] UNE **BONNE** PHOTO (5)\n1. OUVREZ [CLAUDE](https://claude.ai), PUIS\n```\nne pas toucher\n```\n= 0-50 | MOYEN | TEXTE",
            GuideText::translate($text, $upper)
        );
        $this->assertNull(GuideText::translate($text, static fn (): ?array => null));
    }

    public function testDraftIsHiddenFromVisitorsAndOpenToAdmin(): void
    {
        $this->get('guides')->assertDontSee('Planifiez votre semaine LinkedIn');
        $this->withSession(['admin_logged_in' => true])->get('guides/semaine-linkedin')->assertSee('Brouillon');

        $this->withSession([]);
        $this->expectException(PageNotFoundException::class);
        $this->get('guides/semaine-linkedin');
    }

    public function testDiagnosticIsWorthOneHundredPoints(): void
    {
        $versions = (new GuideModel())->where('slug', 'diagnostic-linkedin')->findAll();
        $this->assertCount(3, $versions);
        foreach ($versions as $guide) {
            $html = GuideText::render($guide['contenu'])['html'];
            $this->assertStringContainsString('</output> / 100</strong>', $html);
            $this->assertSame(6, substr_count($html, 'data-min='));
        }
    }

    public function testTextIsEscapedAndUnsafeLinksAreDropped(): void
    {
        $html = GuideText::render("<script>x</script>\n[a](javascript:alert)\n[b](//evil.test)\n[c](https://ok.test/?a=1&b=2)\n```\n<b>\n## prompt\n```")['html'];
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript', $html);
        $this->assertStringNotContainsString('evil', $html);
        $this->assertStringNotContainsString('<h2', $html);
        $this->assertStringContainsString('&lt;b&gt;', $html);
        $this->assertStringContainsString('ok.test', $html);
    }

    public function testAdminCreatesEditsAndDeletesAGuide(): void
    {
        $model = new GuideModel();
        $admin = ['admin_logged_in' => true, 'admin_id' => 1];
        $title = 'Guide ' . bin2hex(random_bytes(4));
        $data  = ['titre' => $title, 'resume' => '', 'parcours' => 'cv', 'langue' => 'fr', 'contenu' => '## Un', 'statut' => 'brouillon', 'ordre' => '5'];

        $this->withSession($admin)->csrfPost('admin/guides/store', $data)->assertRedirect();
        $guide = $model->where('titre', $title)->first();
        $this->assertNotNull($guide);

        $this->withSession($admin)->csrfPost("admin/guides/{$guide['id']}/update", ['statut' => 'publie'] + $data)->assertRedirect();
        $this->assertSame('publie', $model->find($guide['id'])['statut']);

        // Sans service de traduction, la nouvelle langue reprend le texte d'origine, en brouillon.
        $this->withSession($admin)->csrfPost("admin/guides/{$guide['id']}/langue/en")->assertRedirect();
        $english = $model->where(['slug' => $guide['slug'], 'langue' => 'en'])->first();
        $this->assertSame('brouillon', $english['statut']);
        $this->withSession($admin)->csrfPost("admin/guides/{$english['id']}/update", ['parcours' => 'emploi'] + $data)->assertRedirect();
        $this->assertSame('emploi', $model->find($guide['id'])['parcours']);
        $model->delete($english['id']);

        $this->withSession($admin)->csrfPost("admin/guides/{$guide['id']}/delete")->assertRedirect();
        $this->assertNull($model->find($guide['id']));
    }
}
