<?php

namespace App\Controllers\Admin;

class Dashboard extends BaseAdminController
{
    public function index()
    {
        $db    = \Config\Database::connect();
        $count = static fn (string $table, array|string $where = []): int => (is_string($where) ? $db->table($table)->where($where, null, false) : $db->table($table)->where($where))->countAllResults();

        return $this->render('admin/dashboard', [
            'title'         => 'Tableau de bord',
            'counts'        => [
                'formations' => $count('formations'),
                'ressources' => $count('ressources'),
                'abonnes'    => $count('newsletter_subscribers'),
                'users'      => $count('users'),
            ],
            'todo'          => $this->todo($count),
            'last_messages' => $db->table('contact_messages')->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray(),
            'last_abonnes'  => $db->table('newsletter_subscribers')->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray(),
        ]);
    }

    /** Ce qui manque sur le site public : [texte, page où agir]. */
    private function todo(callable $count): array
    {
        $noPrice = $count('ressources', ['is_premium' => 1, 'prix <=' => 0]);
        $noFile  = $count('ressources', "COALESCE(fichier_path, '') = '' AND COALESCE(video_url, '') = ''");
        $empty   = $count('formations', "statut = 'disponible' AND id NOT IN (SELECT formation_id FROM modules)");

        return array_filter([
            $noFile > 0 ? [$noFile . ($noFile > 1 ? ' ressources n’ont' : ' ressource n’a') . ' ni fichier ni vidéo', 'ressources'] : null,
            $noPrice > 0 ? [$noPrice . ($noPrice > 1 ? ' ressources premium n’ont' : ' ressource premium n’a') . ' pas de prix', 'ressources'] : null,
            $empty > 0 ? [$empty . ($empty > 1 ? ' formations disponibles n’ont' : ' formation disponible n’a') . ' pas de programme', 'formations'] : null,
            $count('formations', ['statut !=' => 'archive']) === 0 ? ['Aucune formation publiée', 'formations/new'] : null,
            $count('news_articles', ['statut' => 'publie']) === 0 ? ['Aucun article publié dans les actualités', 'news/new'] : null,
            $count('partners', ['is_active' => 1]) === 0 ? ['Aucun partenaire : la section est masquée sur le site', 'partners/new'] : null,
            $count('testimonials', ['is_active' => 1]) === 0 ? ['Aucun témoignage : la section est masquée sur le site', 'testimonials/new'] : null,
        ]);
    }
}
