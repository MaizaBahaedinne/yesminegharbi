<?php

namespace Tests\Feature;

use App\Models\CvModel;

class CvLanguageTest extends DatabaseFeatureTestCase
{
    public function testEachLanguageKeepsItsOwnTextAndSharesContactDetails(): void
    {
        $user  = $this->createUser();
        $model = new CvModel();
        $id    = $model->insert(['user_id' => $user['id'], 'titre' => 'CV', 'langue' => 'fr', 'data' => '{}'], true);
        $save  = function (string $lang, string $next, string $summary, string $phone) use ($user, $id) {
            return $this->withSession($this->sessionFor($user))->csrfPost('mon-compte/cv/' . $id, [
                'titre' => 'CV', 'cv_lang' => $lang, 'next' => $next, 'summary' => $summary, 'personal' => ['phone' => $phone],
            ]);
        };

        $save('fr', 'lang:en', 'Texte français', '111')->assertSessionHas('cv_copied_from', 'Français');
        $cv = $model->findOwned($id, (int) $user['id']);
        $this->assertSame('en', $cv['langue']);
        $this->assertSame('Texte français', $cv['data']['summary']);

        $save('en', 'lang:fr', 'English text', '222');
        $cv = $model->findOwned($id, (int) $user['id']);
        $this->assertSame('fr', $cv['langue']);
        $this->assertSame('Texte français', $cv['data']['summary']);
        $this->assertSame('English text', $cv['versions']['en']['summary']);
        $this->assertSame('222', $cv['data']['personal']['phone']);

        $save('fr', 'lang:xx', 'Texte français', '222');
        $this->assertSame('fr', $model->findOwned($id, (int) $user['id'])['langue']);
    }

    public function testAnotherUserCannotSaveTheCv(): void
    {
        $owner = $this->createUser();
        $id    = (new CvModel())->insert(['user_id' => $owner['id'], 'titre' => 'CV', 'langue' => 'fr', 'data' => '{}'], true);

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->withSession($this->sessionFor($this->createUser()))->csrfPost('mon-compte/cv/' . $id, ['summary' => 'intrus', 'next' => 'autosave']);
    }
}
