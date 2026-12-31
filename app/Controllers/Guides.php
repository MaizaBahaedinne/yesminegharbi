<?php

namespace App\Controllers;

use App\Libraries\GuideText;
use App\Models\GuideModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Guides extends BaseController
{
    public function index(): string
    {
        $groups = array_fill_keys(array_keys(GuideModel::PARCOURS), []);
        foreach ((new GuideModel())->published() as $guide) {
            $groups[$guide['parcours']][] = $guide;
        }

        return $this->render('pages/guides/index', [
            'page_title'       => lang('Guides.name') . ' — Yesmine Gharbi',
            'page_description' => lang('Guides.intro'),
            'groups'           => array_filter($groups),
            'arabicFont'       => true,
        ]);
    }

    public function detail(string $slug): string
    {
        $model = new GuideModel();
        $guide = $model->where('slug', $slug)->first();
        // Un brouillon n'est visible que depuis une session admin.
        if (! $guide || ($guide['statut'] !== 'publie' && ! session()->get('admin_logged_in'))) {
            throw PageNotFoundException::forPageNotFound();
        }

        $others = array_filter($model->published(), static fn (array $g): bool => $g['parcours'] === $guide['parcours'] && $g['id'] !== $guide['id']);

        return $this->render('pages/guides/detail', [
            'page_title'       => $guide['titre'] . ' — Yesmine Gharbi',
            'page_description' => $guide['resume'],
            'guide'            => $guide,
            'others'           => $others,
            'arabicFont'       => true,
        ] + GuideText::render($guide['contenu']));
    }
}
