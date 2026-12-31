<?php

namespace App\Controllers\Admin;

use App\Libraries\AboutPage;
use App\Libraries\CvTranslator;
use App\Models\SettingsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

class About extends BaseAdminController
{
    public function edit(string $locale = 'fr')
    {
        $this->check($locale);

        return $this->form($locale, AboutPage::content($locale));
    }

    public function update(string $locale)
    {
        $this->check($locale);
        $content = AboutPage::fromForm($this->request->getPost(), $locale);
        if ($content['h1'] === '' || $content['seo_title'] === '') {
            return $this->form($locale, $content, 'Le grand titre et le titre Google sont obligatoires. Rien n’a été enregistré.');
        }

        // Tous les fichiers sont contrôlés avant d'en écrire un seul.
        $moves = [];
        if ($file = $this->file('photo')) {
            $moves[] = [$file, 'photo', 'photo'];
        }
        foreach (['path', 'media', 'edu', 'eng'] as $group) {
            foreach (array_keys((array) $this->request->getPost($group)) as $position => $index) {
                $file = $this->file($group . '_logo.' . $index);
                if (! $file || ! isset($content[$group][$position])) {
                    continue;
                }
                $row = &$content[$group][$position];
                if ($row['logo'] === '' || $row['logo'] === 'yg') {
                    $row['logo'] = AboutPage::key($row['org']) ?: 'logo-' . bin2hex(random_bytes(4));
                }
                $moves[] = [$file, 'logo.' . $row['logo'], 'logo'];
                unset($row);
            }
        }
        foreach ($moves as $i => [$file, , $kind]) {
            $extension = $this->extension($file, $kind);
            if (strlen($extension) > 4) {
                return $this->form($locale, $content, $extension . ' Rien n’a été enregistré.');
            }
            $moves[$i][] = $extension;
        }

        foreach (array_keys(AboutPage::ROWS) as $group) {
            $content[$group] = array_values(array_filter($content[$group], static fn (array $row): bool => ! AboutPage::isEmptyRow($row)));
        }
        $json = json_encode($content, JSON_UNESCAPED_UNICODE);
        if (strlen($json) > 60000) {
            return $this->form($locale, $content, 'La page est trop longue. Raccourcissez les textes. Rien n’a été enregistré.');
        }

        $directory = AboutPage::directory();
        if ($moves && ! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            return $this->form($locale, $content, 'Impossible de créer le dossier des fichiers envoyés. Rien n’a été enregistré.');
        }
        if ($this->request->getPost('reset_photo') === '1') {
            $this->remove('photo');
        }
        foreach ($moves as [$file, $name, , $extension]) {
            // Nom différent à chaque envoi : le navigateur n'affiche pas l'ancien fichier.
            $this->remove($name);
            $file->move($directory, $name . '.' . bin2hex(random_bytes(6)) . '.' . $extension);
        }
        (new SettingsModel())->saveAll(['about_' . $locale => $json]);

        return redirect()->to(base_url('admin/about/' . $locale))->with('success', 'Page À propos enregistrée (' . AboutPage::LANGUES[$locale] . ').');
    }

    /** Remplit le formulaire avec la traduction du français. Rien n'est publié avant « Enregistrer ». */
    public function translate(string $locale)
    {
        $this->check($locale);
        if ($locale === 'fr') {
            throw PageNotFoundException::forPageNotFound();
        }
        set_time_limit(180);
        $content = CvTranslator::isConfigured()
            ? AboutPage::translate(AboutPage::content('fr'), static fn (array $texts): ?array => (new CvTranslator())->texts($texts, 'fr', $locale))
            : null;
        if ($content === null) {
            return redirect()->to(base_url('admin/about/' . $locale))->with('error', 'Le service de traduction ne répond pas. Rien n’a changé.');
        }

        return $this->form($locale, $content, '', 'Traduction proposée à partir du français. Relisez-la, puis enregistrez pour la publier.');
    }

    public function reset(string $locale)
    {
        $this->check($locale);
        (new SettingsModel())->delete('about_' . $locale);

        return redirect()->to(base_url('admin/about/' . $locale))->with('success', 'Textes d’origine rétablis (' . AboutPage::LANGUES[$locale] . ').');
    }

    private function form(string $locale, array $content, string $error = '', string $notice = ''): string
    {
        return $this->render('admin/about/form', [
            'title'     => 'Page À propos',
            'locale'    => $locale,
            'about'     => $content,
            'logos'     => AboutPage::logoChoices($content),
            'isEdited'  => AboutPage::saved($locale) !== [],
            'canTranslate' => CvTranslator::isConfigured(),
            'formError' => $error,
            'notice'    => $notice,
        ]);
    }

    private function check(string $locale): void
    {
        if (! isset(AboutPage::LANGUES[$locale])) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function file(string $input): ?UploadedFile
    {
        $file = $this->request->getFile($input);

        return $file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE ? $file : null;
    }

    /** Extension du fichier s'il est accepté, sinon le message d'erreur. */
    private function extension(UploadedFile $file, string $kind): string
    {
        $label = ['photo' => 'Photo', 'logo' => 'Logo'][$kind] . ' « ' . $file->getClientName() . ' » : ';
        if (! $file->isValid() || $file->hasMoved()) {
            return $label . 'l’envoi a échoué, le fichier est peut-être trop lourd.';
        }
        if ($file->getSize() > 6 * 1024 * 1024) {
            return $label . '6 Mo maximum.';
        }
        $types = ['image/png' => 'png', 'image/webp' => 'webp'] + ($kind === 'logo' ? ['image/jpeg' => 'jpg'] : []);
        $image = @getimagesize($file->getTempName());
        if (! $image || ! isset($types[$image['mime']])) {
            return $label . ($kind === 'logo' ? 'utilisez PNG, JPG ou WebP.' : 'utilisez PNG ou WebP, avec un fond transparent.');
        }
        if ($kind === 'photo' && $image[1] < $image[0] * 1.15) {
            return $label . 'choisissez une photo verticale, plus haute que large.';
        }

        return $types[$image['mime']];
    }

    private function remove(string $name): void
    {
        while ($file = AboutPage::upload($name)) {
            if (! @unlink(FCPATH . $file)) {
                return;
            }
        }
    }
}
