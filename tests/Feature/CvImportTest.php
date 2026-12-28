<?php

namespace Tests\Feature;

use App\Libraries\CvTextParser;
use App\Models\CvModel;

class CvImportTest extends DatabaseFeatureTestCase
{
    // Textes tels que cv-import.js les envoie : tabulation entre deux colonnes, « ↩ » devant la suite d'une ligne.
    private const FR = "LEÏLA MANSOUR\nChargée de recrutement IT\nleila@example.com | +216 20 123 456 | Tunis, Tunisie\nPROFIL\nCinq ans d’expérience\n↩À l’aise avec les outils ATS.\n"
        . "EXPÉRIENCE PROFESSIONNELLE\nChargée de recrutement IT — Alpha Conseil\tMars 2022 – Présent\nRecruté 25 profils en réduisant le délai\n↩Moyen de 30 %\nPiloté le site carrière\n"
        . "Assistante RH — Beta Industries, Sfax\t09/2019 – 02/2022\nGéré 120 dossiers\nFORMATION\nMaster en GRH — ISG Tunis\t2017 – 2019\n"
        . "COMPÉTENCES\nSourcing, Excel\nLANGUES\nFrançais : courant (C1), Anglais (B2)\nCENTRES D’INTÉRÊT\nRandonnée";

    public function testFrenchCv(): void
    {
        $found = (new CvTextParser())->parse(self::FR, 'LEÏLA MANSOUR');
        $cv    = $found['data'];

        $this->assertSame('fr', $found['lang']);
        $this->assertSame('Leïla Mansour', $cv['personal']['full_name']);
        $this->assertSame('Chargée de recrutement IT', $cv['personal']['headline']);
        $this->assertSame('+216 20 123 456', $cv['personal']['phone']);
        $this->assertSame('Cinq ans d’expérience À l’aise avec les outils ATS.', $cv['summary']);
        $this->assertCount(2, $cv['experiences']);
        $this->assertSame('Alpha Conseil', $cv['experiences'][0]['company']);
        $this->assertSame('2022-03', $cv['experiences'][0]['start']);
        $this->assertTrue($cv['experiences'][0]['current']);
        $this->assertSame(['Recruté 25 profils en réduisant le délai Moyen de 30 %', 'Piloté le site carrière'], $cv['experiences'][0]['bullets']);
        $this->assertSame('Sfax', $cv['experiences'][1]['city']);
        $this->assertSame('ISG Tunis', $cv['education'][0]['school']);
        $this->assertSame(['Sourcing', 'Excel'], $cv['skills']);
        $this->assertSame([['name' => 'Français', 'level' => 'courant (C1)'], ['name' => 'Anglais', 'level' => 'B2']], $cv['languages']);
        $this->assertSame(['Randonnée'], $found['unplaced']);
        $this->assertTrue($found['guessedMonths']);
    }

    public function testEnglishTwoColumnCvWithSpacedHeadings(): void
    {
        $found = (new CvTextParser())->parse("C O N T A C T\nsami@example.com\nS K I L L S\nPHP\nDocker\nL A N G U A G E S\nEnglish (Fluent)\nSami Trabelsi\nSenior PHP Developer\n"
            . "W O R K E X P E R I E N C E\nSenior PHP Developer\nGamma Software | Sousse\nJanuary 2021 - Present\nLed the migration of a platform to 12 services\n"
            . "Web Developer\nDelta Media | Tunis\nJune 2016 - December 2020\nBuilt 30 client websites with the team", 'Sami Trabelsi');
        $cv = $found['data'];

        $this->assertSame('en', $found['lang']);
        $this->assertSame('Senior PHP Developer', $cv['personal']['headline']);
        $this->assertSame(['PHP', 'Docker'], $cv['skills']);
        $this->assertSame([['name' => 'English', 'level' => 'Fluent']], $cv['languages']);
        $this->assertSame(['Gamma Software', 'Delta Media'], array_column($cv['experiences'], 'company'));
        $this->assertSame('2020-12', $cv['experiences'][1]['end']);
        $this->assertSame([], $found['unplaced']);
    }

    public function testArabicCvWithPresentationFormsAndReversedPeriod(): void
    {
        $found = (new CvTextParser())->parse("ﺳﻠﻣﻰ ﺑن ﻋﻠﻲ\nsalma@example.com\nاﻟﺧﺑرة اﻟﻣﮭﻧﯾﺔ\nﻣﺳؤوﻟﺔ اﻟﺗوظﯾف - ﺷرﻛﺔ أﻟﻔﺎ\nﻣﺎرس 2020 - ﺣﺗﻰ اﻵن\nﺗوظﯾف 40 ﻣوظﻔﺎ\n"
            . "اﻟﺗﻌﻠﯾم\nﻣﺎﺟﺳﺗﯾر - ﺟﺎﻣﻌﺔ ﺗوﻧس\n2017 - 2015", 'ﺳﻠﻣﻰ ﺑن ﻋﻠﻲ');
        $cv = $found['data'];

        $this->assertSame('ar', $found['lang']);
        $this->assertSame('سلمى بن علي', $cv['personal']['full_name']);
        $this->assertSame('شركة ألفا', $cv['experiences'][0]['company']);
        $this->assertSame('2020-03', $cv['experiences'][0]['start']);
        $this->assertTrue($cv['experiences'][0]['current']);
        $this->assertSame(['2015-01', '2017-12'], [$cv['education'][0]['start'], $cv['education'][0]['end']]);
    }

    public function testImportCreatesACvWithinTheLimit(): void
    {
        $user = $this->createUser();
        $send = fn (string $text) => $this->withSession($this->sessionFor($user))->csrfPost('mon-compte/cv/importer', [
            'texte' => $text, 'nom_detecte' => 'LEÏLA MANSOUR', 'titre' => 'cv leila',
        ]);
        $count = static fn (): int => (new CvModel())->where('user_id', $user['id'])->countAllResults();

        $send('trop court');
        $this->assertSame(0, $count());

        for ($i = 0; $i < 4; $i++) {
            $send(self::FR);
        }
        $this->assertSame(3, $count());
        $row = (new CvModel())->where('user_id', $user['id'])->first();
        $this->assertSame('cv leila', $row['titre']);
        $this->assertSame('Leïla Mansour', json_decode($row['data'], true)['personal']['full_name']);
    }

    public function testImportRequiresAnAccount(): void
    {
        $before = (new CvModel())->countAllResults();
        $this->csrfPost('mon-compte/cv/importer', ['texte' => self::FR])->assertRedirect();
        $this->assertSame($before, (new CvModel())->countAllResults());
    }
}
