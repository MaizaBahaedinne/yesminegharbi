<?php

namespace App\Controllers;

use App\Models\FormationModel;
use App\Models\RessourceModel;
use App\Models\SettingsModel;
use App\Models\PartnerModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index(): string
    {
        $formationModel    = new FormationModel();
        $ressourceModel    = new RessourceModel();
        $settingsModel     = new SettingsModel();
        $testimonialModel  = new TestimonialModel();

        $data = [
            'page_title'         => 'Yesmine Gharbi — Experte Recrutement & Personal Branding',
            'page_description'   => 'Formations, ressources et conseils recrutement par Yesmine Gharbi. Des conseils du terrain, pas des manuels.',
            'formations'         => $formationModel->getAll(3),
            'ressources_free'    => $ressourceModel->getFree(3),
            'ressources_premium' => $ressourceModel->getPremium(4),
            'ressources_rh'      => $ressourceModel->where('profil', 'recruteur')->orderBy('sort_order', 'ASC')->findAll(2),
            'settings'           => $settingsModel->getAll(),
            'partners'           => (new PartnerModel())->activePartners(),
            'testimonials'       => $testimonialModel->getActive(),
        ];

        return $this->render('pages/home', $data);
    }
}
