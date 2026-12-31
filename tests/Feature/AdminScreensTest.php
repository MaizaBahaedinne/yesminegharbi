<?php

namespace Tests\Feature;

use App\Models\NewsArticleModel;

final class AdminScreensTest extends DatabaseFeatureTestCase
{
    private const ADMIN = ['admin_logged_in' => true, 'admin_id' => 1];

    /** Tous les écrans d'administration sans paramètre s'ouvrent. */
    public function testEveryAdminScreenOpens(): void
    {
        $routes = array_filter(
            array_keys(service('routes')->loadRoutes()->getRoutes('GET')),
            static fn (string $r): bool => preg_match('#^admin(/[a-z-]+)*$#', $r) === 1 && ! preg_match('#log(in|out)|export#', $r)
        );
        $this->assertContains('admin/news', $routes);
        $failed = [];
        foreach ($routes as $route) {
            $status = $this->withSession(self::ADMIN)->get($route)->response()->getStatusCode();
            if ($status !== 200) {
                $failed[$route] = $status;
            }
        }
        $this->assertSame([], $failed);
    }

    public function testArticleIsUpdatedAndKeepsItsAddress(): void
    {
        $model = new NewsArticleModel();
        $ids   = [];
        foreach (['article-de-test', 'article-de-test-2'] as $slug) {
            $ids[] = $model->insert(['slug' => $slug, 'titre' => 'Article de test', 'contenu' => '<p>Texte</p>', 'thumbnail' => 'uploads/news/x.png', 'statut' => 'brouillon']);
        }
        try {
            $this->withSession(self::ADMIN)->get('admin/news')->assertSee('Article de test');
            $this->withSession(self::ADMIN)->get("admin/news/{$ids[0]}/edit")->assertStatus(200);
            $this->withSession(self::ADMIN)->csrfPost("admin/news/{$ids[0]}/update", ['titre' => 'Article de test', 'contenu' => '<p>Nouveau texte</p>', 'statut' => 'publie'])->assertRedirect();
            $article = $model->find($ids[0]);
            $this->assertSame('article-de-test', $article['slug']);
            $this->assertStringContainsString('Nouveau texte', $article['contenu']);
        } finally {
            $model->delete($ids);
        }
    }
}
