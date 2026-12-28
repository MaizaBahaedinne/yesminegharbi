<?php

namespace Tests\Feature;

use App\Libraries\CvTranslator;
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

        $save('fr', 'lang:en', 'Texte français', '111');
        $cv = $model->findOwned($id, (int) $user['id']);
        $this->assertSame('en', $cv['langue']);
        $this->assertTrue(CvModel::isBlank($cv['data']));
        $this->assertSame('111', $cv['data']['personal']['phone']);

        $save('en', 'lang:fr', 'English text', '222');
        $cv = $model->findOwned($id, (int) $user['id']);
        $this->assertSame('fr', $cv['langue']);
        $this->assertSame('Texte français', $cv['data']['summary']);
        $this->assertSame('English text', $cv['versions']['en']['summary']);
        $this->assertSame('222', $cv['data']['personal']['phone']);

        $save('fr', 'lang:xx', 'Texte français', '222');
        $this->assertSame('fr', $model->findOwned($id, (int) $user['id'])['langue']);
    }

    public function testTranslationFillsOnlyEmptyPartsAndKeepsPrivateNames(): void
    {
        $translator = new class () extends CvTranslator {
            public array $sent = [];

            protected function translate(array $texts, string $from, string $to): ?array
            {
                $this->sent = $texts;

                return array_map(static fn ($text) => $to . ':' . $text, $texts);
            }
        };
        $source = CvModel::withDefaults([
            'personal'    => ['full_name' => 'Leïla', 'email' => 'l@example.com', 'headline' => 'Recruteuse'],
            'summary'     => 'Profil',
            'experiences' => [['title' => 'RH', 'company' => 'Orange', 'city' => '', 'start' => '2022-03', 'end' => '', 'current' => true, 'bullets' => ['Un', 'Deux']]],
            'skills'      => ['Excel'],
        ]);
        $target = CvModel::withDefaults(['personal' => ['full_name' => 'Leïla'], 'summary' => 'Mine']);

        $cv = $translator->fill($target, $source, 'fr', 'en');

        $this->assertSame(['Recruteuse', 'RH', 'Un', 'Deux', 'Excel'], $translator->sent);
        $this->assertSame('Mine', $cv['summary']);
        $this->assertSame('en:Recruteuse', $cv['personal']['headline']);
        $this->assertSame('Orange', $cv['experiences'][0]['company']);
        $this->assertSame(['en:Un', 'en:Deux'], $cv['experiences'][0]['bullets']);
        $this->assertSame('2022-03', $cv['experiences'][0]['start']);
    }

    public function testAnotherUserCannotSaveTheCv(): void
    {
        $owner = $this->createUser();
        $id    = (new CvModel())->insert(['user_id' => $owner['id'], 'titre' => 'CV', 'langue' => 'fr', 'data' => '{}'], true);

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->withSession($this->sessionFor($this->createUser()))->csrfPost('mon-compte/cv/' . $id, ['summary' => 'intrus', 'next' => 'autosave']);
    }
}
