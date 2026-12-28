<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\RessourceModel;
use App\Models\UserModel;
use App\Models\UserResourceModel;
use CodeIgniter\HTTP\ResponseInterface;

class RessourceAccess extends BaseController
{
    public function claim(): ResponseInterface
    {
        if (! session()->has('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Connexion requise.']);
        }

        $resourceId = (int) $this->request->getPost('resource_id');
        if ($resourceId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Ressource invalide.']);
        }

        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user || empty($user['is_active'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Votre compte doit être activé.']);
        }

        $ressource = (new RessourceModel())->find($resourceId);
        if (! $ressource) {
            return $this->response->setJSON(['success' => false, 'message' => 'Ressource introuvable.']);
        }

        // Premium resources can only be unlocked by an order, never claimed here.
        $userResourceModel = new UserResourceModel();
        if (! empty($ressource['is_premium']) && ! $userResourceModel->hasAccess($userId, $resourceId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cette ressource premium doit être achetée.']);
        }

        $userResourceModel->grantAccess($userId, $resourceId);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Commande confirmée.',
            'downloadUrl' => site_url('ressources/download/' . $ressource['slug']),
        ]);
    }
}
