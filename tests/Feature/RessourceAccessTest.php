<?php

namespace Tests\Feature;

use App\Models\UserResourceModel;

class RessourceAccessTest extends DatabaseFeatureTestCase
{
    public function testPremiumResourceCannotBeClaimedForFree(): void
    {
        $user = $this->createUser();
        $ressource = $this->createRessource(true);

        $result = $this->withSession($this->sessionFor($user))
            ->csrfPost('api/ressource-access', ['resource_id' => $ressource['id']]);

        $this->assertFalse(json_decode($result->getJSON(), true)['success']);
        $this->assertFalse((new UserResourceModel())->hasAccess((int) $user['id'], (int) $ressource['id']));
    }

    public function testFreeResourceCanBeClaimed(): void
    {
        $user = $this->createUser();
        $ressource = $this->createRessource(false);

        $result = $this->withSession($this->sessionFor($user))
            ->csrfPost('api/ressource-access', ['resource_id' => $ressource['id']]);

        $this->assertTrue(json_decode($result->getJSON(), true)['success']);
        $this->assertTrue((new UserResourceModel())->hasAccess((int) $user['id'], (int) $ressource['id']));
    }

    public function testFreeDownloadStartsActivationFlow(): void
    {
        $ressource = $this->createRessource(false);

        $result = $this->csrfPost('api/ressource-download', [
            'resource_id'        => $ressource['id'],
            'prenom'             => 'Alicia',
            'nom'                => 'Durand',
            'date_naissance'     => '1998-05-20',
            'situation_actuelle' => 'Freelance',
            'email'              => 'alicia-' . bin2hex(random_bytes(6)) . '@example.com',
        ]);

        $body = json_decode($result->getJSON(), true);
        $this->assertTrue($body['success']);
        $this->assertNotEmpty($body['verifyUrl']);
    }

    public function testCardDetailsAreNotKeptInSession(): void
    {
        $user = $this->createUser();
        $ressource = $this->createRessource(true);

        $this->withSession($this->sessionFor($user))->csrfPost('ressources/acheter/' . $ressource['slug'], [
            'action'       => 'pay',
            'accept_terms' => '1',
            'card_holder'  => 'Alicia Durand',
            'card_number'  => '4242424242424242',
            'card_expiry'  => 'invalide',
            'card_cvv'     => '987',
        ])->assertSessionHas('error', 'Date d\'expiration invalide (MM/AA).');

        $this->assertStringNotContainsString('4242424242424242', json_encode($_SESSION));
    }
}
