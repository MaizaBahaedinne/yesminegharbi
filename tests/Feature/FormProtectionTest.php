<?php

namespace Tests\Feature;

use CodeIgniter\Security\Exceptions\SecurityException;

class FormProtectionTest extends DatabaseFeatureTestCase
{
    public function testPostWithoutCsrfTokenIsRejected(): void
    {
        $this->expectException(SecurityException::class);
        $this->post('api/newsletter', ['email' => 'test@example.com']);
    }

    public function testContactMessageIsStored(): void
    {
        $sujet = 'Sujet ' . bin2hex(random_bytes(6));

        $result = $this->csrfPost('api/contact', [
            'nom'     => 'Alicia Durand',
            'email'   => 'alicia@example.com',
            'sujet'   => $sujet,
            'message' => 'Un message de test suffisamment long.',
        ]);

        $this->assertTrue(json_decode($result->getJSON(), true)['success']);
        $this->assertSame(1, db_connect()->table('contact_messages')->where('sujet', $sujet)->countAllResults());
    }

    public function testActivationCodeCannotBeBruteForced(): void
    {
        $user = $this->createUser([
            'is_active'                  => 0,
            'activation_code'            => '123456',
            'activation_code_expires_at' => date('Y-m-d H:i:s', time() + 900),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->csrfPost('verification-compte', ['email' => $user['email'], 'code' => '000000'])
                ->assertSessionHas('error', 'Code invalide ou expiré.');
        }

        // Even the right code is refused once the limit is reached.
        $this->csrfPost('verification-compte', ['email' => $user['email'], 'code' => '123456'])
            ->assertSessionHas('error', 'Trop de tentatives. Réessayez dans quelques minutes.');
    }
}
