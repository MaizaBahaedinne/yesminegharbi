<?php

namespace Tests\Feature;

class AdminAuthTest extends DatabaseFeatureTestCase
{
    public function testAdminPagesRequireLogin(): void
    {
        $this->get('admin/users')->assertRedirectTo(base_url('admin/login'));
    }

    public function testLoginIsBlockedAfterFiveFailures(): void
    {
        $email = 'intrus-' . bin2hex(random_bytes(4)) . '@example.com';

        for ($i = 0; $i < 5; $i++) {
            $this->csrfPost('admin/login', ['email' => $email, 'password' => 'faux'])
                ->assertSessionHas('error', 'Identifiants incorrects');
        }

        $this->csrfPost('admin/login', ['email' => $email, 'password' => 'faux'])
            ->assertSessionHas('error', 'Trop de tentatives. Réessayez dans quelques minutes.');
    }
}
