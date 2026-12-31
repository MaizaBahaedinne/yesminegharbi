<?php

namespace App\Controllers;

use App\Models\FormationModel;
use App\Models\GuideModel;
use App\Models\NewsArticleModel;
use App\Models\RessourceModel;

class Search extends BaseController
{
    public function index(): string
    {
        $query = trim(strip_tags((string) $this->request->getGet('q')));
        $query = mb_substr($query, 0, 100);
        $results = ['formations' => [], 'guides' => [], 'ressources' => [], 'articles' => []];

        if (mb_strlen($query) >= 2) {
            $formations = new FormationModel();
            $results['formations'] = $formations
                ->groupStart()
                    ->like('titre', $query)
                    ->orLike('description_courte', $query)
                    ->orLike('description_longue', $query)
                    ->orLike('objectifs', $query)
                ->groupEnd()
                ->where('statut !=', 'archive')
                ->orderBy('sort_order', 'ASC')
                ->findAll(8);

            // On cherche dans la version que le visiteur va lire.
            $results['guides'] = array_slice(array_filter(
                (new GuideModel())->published($this->viewData['siteLocale']),
                static fn (array $g): bool => mb_stripos($g['titre'] . ' ' . $g['resume'] . ' ' . $g['contenu'], $query) !== false
            ), 0, 8);

            $ressources = new RessourceModel();
            $results['ressources'] = $ressources
                ->groupStart()
                    ->like('titre', $query)
                    ->orLike('description_courte', $query)
                    ->orLike('description_longue', $query)
                    ->orLike('thematique', $query)
                ->groupEnd()
                ->orderBy('sort_order', 'ASC')
                ->findAll(8);

            $articles = new NewsArticleModel();
            $results['articles'] = array_map([NewsArticleModel::class, 'forDisplay'], $articles
                ->where('statut', 'publie')
                ->where('published_at <=', date('Y-m-d H:i:s'))
                ->groupStart()
                    ->like('titre', $query)
                    ->orLike('extrait', $query)
                    ->orLike('contenu', $query)
                ->groupEnd()
                ->orderBy('published_at', 'DESC')
                ->findAll(8));
        }

        return $this->render('pages/search', [
            'page_title'       => ($query !== '' ? 'Recherche : ' . $query . ' — ' : '') . 'Yesmine Gharbi',
            'page_description' => 'Recherchez des formations, guides, ressources et articles sur le site Yesmine Gharbi.',
            'query'             => $query,
            'results'           => $results,
            'hasSearched'       => $query !== '',
        ]);
    }
}
