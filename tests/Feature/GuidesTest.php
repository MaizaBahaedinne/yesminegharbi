<?php

namespace Tests\Feature;

use App\Libraries\GuideText;
use App\Models\GuideModel;
use CodeIgniter\Exceptions\PageNotFoundException;

final class GuidesTest extends DatabaseFeatureTestCase
{
    public function testEveryPublishedGuideOpensAndIsListed(): void
    {
        $guides = (new GuideModel())->published();
        $this->assertGreaterThanOrEqual(12, count($guides));
        $index = $this->get('guides');
        foreach ($guides as $guide) {
            $index->assertSee(esc($guide['titre']));
            $this->get('guides/' . $guide['slug'])->assertStatus(200);
        }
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
        $guide = (new GuideModel())->where('slug', 'diagnostic-linkedin')->first();
        $html  = GuideText::render($guide['contenu'])['html'];
        $this->assertStringContainsString('</output> / 100</strong>', $html);
        $this->assertSame(6, substr_count($html, 'data-min='));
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

        $this->withSession($admin)->csrfPost("admin/guides/{$guide['id']}/delete")->assertRedirect();
        $this->assertNull($model->find($guide['id']));
    }
}
