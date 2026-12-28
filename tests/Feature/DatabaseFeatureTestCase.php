<?php

namespace Tests\Feature;

use App\Models\RessourceModel;
use App\Models\UserModel;
use CodeIgniter\Config\Factories;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/** Feature tests on a dedicated database (see phpunit.dist.xml). */
abstract class DatabaseFeatureTestCase extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $config = new TestDatabaseConfig();
        Factories::injectMock('config', 'Database', $config);
        Factories::injectMock('config', \Config\Database::class, $config);

        $database = $config->tests['database'];
        if (! str_ends_with($database, '_test')) {
            $this->fail('Refusing to run: "' . $database . '" is not a *_test database.');
        }

        service('migrations')->setNamespace('App')->latest();
        service('superglobals')->setPostArray([]);
        $this->withSession([]);
    }

    protected function csrfPost(string $path, array $data = [])
    {
        return $this->post($path, $data + [csrf_token() => csrf_hash()]);
    }

    protected function createUser(array $data = []): array
    {
        $model = new UserModel();
        $id = $model->insert($data + [
            'prenom'        => 'Alicia',
            'nom'           => 'Durand',
            'email'         => 'alicia-' . bin2hex(random_bytes(6)) . '@example.com',
            'password_hash' => password_hash('mot-de-passe', PASSWORD_DEFAULT),
            'is_active'     => 1,
        ], true);

        return $model->find($id);
    }

    protected function createRessource(bool $premium): array
    {
        $model = new RessourceModel();
        $id = $model->insert([
            'slug'               => 'test-' . bin2hex(random_bytes(6)),
            'titre'              => 'Ressource de test',
            'description_courte' => 'Test',
            'type'               => 'guide',
            'is_premium'         => (int) $premium,
            'prix'               => $premium ? 50 : 0,
        ], true);

        return $model->find($id);
    }

    protected function sessionFor(array $user): array
    {
        return ['user_id' => (int) $user['id'], 'user' => ['id' => (int) $user['id'], 'email' => $user['email'], 'prenom' => $user['prenom'], 'nom' => $user['nom']]];
    }
}
