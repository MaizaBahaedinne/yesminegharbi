<?php

namespace App\Controllers;

use App\Libraries\GuideText;
use App\Models\SettingsModel;
use App\Models\PartnerModel;

class Pages extends BaseController
{
    private function settings(): array
    {
        return (new SettingsModel())->getAll();
    }

    public function apropos(): string
    {
        $locale = $this->viewData['siteLocale'] ?? 'fr';
        return $this->render('pages/a-propos', [
            'page_title'       => $locale === 'ar' ? 'من أنا — ياسمين الغربي' : ($locale === 'en' ? 'About — Yesmine Gharbi' : 'À propos — Yesmine Gharbi'),
            'page_description' => $locale === 'ar' ? 'تعرفوا على مسيرة ياسمين الغربي وفلسفتها ورسالتها في مجال التوظيف وصناعة المحتوى.' : ($locale === 'en' ? 'Learn about Yesmine Gharbi’s background, approach, and work in recruitment and content creation.' : 'Parcours, philosophie et mission de Yesmine Gharbi, spécialiste recrutement et créatrice de contenu.'),
            'settings'         => $this->settings(),
        ]);
    }

    public function entreprises(): string
    {
        $locale = $this->viewData['siteLocale'] ?? 'fr';
        return $this->render('pages/entreprises', [
            'page_title'       => $locale === 'ar' ? 'للشركات — ياسمين الغربي' : ($locale === 'en' ? 'For companies — Yesmine Gharbi' : 'Entreprises — Yesmine Gharbi'),
            'page_description' => $locale === 'ar' ? 'طوّروا علامتكم كجهة عمل، ودرّبوا فرق الموارد البشرية، وروّجوا لشركتكم لدى جمهور متخصص.' : ($locale === 'en' ? 'Employer branding, tailored HR training, and promotion to a qualified audience.' : 'Marque employeur, formations RH sur-mesure et promotion auprès d\'une audience qualifiée.'),
            'settings'         => $this->settings(),
            'partners'         => (new PartnerModel())->activePartners(),
        ]);
    }

    public function legal(string $page): string
    {
        $settings = $this->settings();
        $values   = ['name' => 'Yesmine Gharbi', 'email' => 'yesminegharbipro@gmail.com'];
        foreach (SettingsModel::LEGAL as $key => $label) {
            $values[$key] = trim((string) ($settings['legal_' . $key] ?? '')) ?: ($values[$key] ?? '');
        }
        $values['email'] = trim((string) ($settings['email'] ?? '')) ?: $values['email'];

        // Une information non renseignée retire sa ligne plutôt que d'afficher un vide.
        $lines = array_filter(explode("\n", lang('Legal.' . $page, [])), static function (string $line) use ($values): bool {
            preg_match_all('/\{(\w+)\}/', $line, $keys);

            return array_filter($keys[1], static fn (string $key): bool => ($values[$key] ?? '') === '') === [];
        });
        // Une partie restée sans contenu disparaît aussi.
        $text = preg_replace('/^## [^\n]*\n\s*(?=## )/mu', '', implode("\n", $lines));
        $text = strtr($text, array_combine(array_map(static fn (string $k): string => '{' . $k . '}', array_keys($values)), array_values($values)));

        return $this->render('pages/legal', [
            'page_title'       => lang('Legal.' . $page . '_title') . ' — Yesmine Gharbi',
            'page_description' => lang('Legal.' . $page . '_title'),
            'heading'          => lang('Legal.' . $page . '_title'),
        ] + GuideText::render($text));
    }

    public function contact(): string
    {
        return $this->render('pages/contact', [
            'page_title'       => 'Contact — Yesmine Gharbi',
            'page_description' => 'Contactez Yesmine Gharbi pour toute collaboration ou question.',
            'settings'         => $this->settings(),
        ]);
    }

    public function confirmation(): string
    {
        return $this->render('pages/confirmation', [
            'page_title' => 'Confirmation — Yesmine Gharbi',
        ]);
    }
}
