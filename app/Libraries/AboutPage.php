<?php

namespace App\Libraries;

use App\Models\SettingsModel;

/**
 * Contenu de la page À propos : textes d'origine (app/Language/{langue}/About.php),
 * remplacés par ceux enregistrés dans l'admin (réglage « about_{langue} »).
 * Logos et photo envoyés depuis l'admin : public/uploads/about, prioritaires sur les fichiers d'origine.
 */
class AboutPage
{
    public const LANGUES = ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'];

    /** Listes à lignes, avec leurs champs. */
    public const ROWS = [
        'numbers' => ['value', 'label'],
        'path'    => ['dates', 'title', 'org', 'logo', 'text'],
        'media'   => ['title', 'org', 'logo'],
        'edu'     => ['dates', 'title', 'org', 'logo', 'text'],
        'eng'     => ['dates', 'title', 'org', 'logo', 'text'],
    ];

    private const MAX_ROWS = 30;

    public static function defaults(string $locale): array
    {
        return require APPPATH . 'Language/' . $locale . '/About.php';
    }

    public static function saved(string $locale): array
    {
        $row = (new SettingsModel())->find('about_' . $locale);

        return json_decode((string) ($row['value'] ?? ''), true) ?: [];
    }

    public static function content(string $locale): array
    {
        return array_replace(self::defaults($locale), array_intersect_key(self::saved($locale), self::defaults($locale)));
    }

    /** « Mon *histoire* » : le texte entre étoiles s'affiche en orange. */
    public static function accent(string $text): string
    {
        return preg_replace('/\*([^*]+)\*/u', '<em>$1</em>', esc($text));
    }

    /** « {instagram} » reprend le nombre d'abonnés saisi dans Réseaux et contact. */
    public static function numbers(array $content, array $settings): array
    {
        $numbers = array_map(static fn (array $n): array => [
            'value' => trim(preg_replace_callback('/\{(instagram|tiktok|linkedin|facebook)\}/', static fn (array $m): string => (string) ($settings[$m[1] . '_followers'] ?? ''), $n['value'])),
        ] + $n, $content['numbers']);

        return array_filter($numbers, static fn (array $n): bool => $n['value'] !== '');
    }

    /** Remet le formulaire de l'admin dans la forme du contenu. Les lignes vides sont retirées. */
    public static function fromForm(array $post, string $locale): array
    {
        $line    = static fn ($value, int $max = 300): string => mb_substr(trim(preg_replace('/[ \t\r\n]+/', ' ', is_string($value) ? $value : '')), 0, $max);
        $content = [];
        foreach (self::defaults($locale) as $key => $default) {
            $value = $post[$key] ?? null;
            if (isset(self::ROWS[$key])) {
                $content[$key] = [];
                foreach (array_slice(is_array($value) ? $value : [], 0, self::MAX_ROWS, true) as $row) {
                    $clean = [];
                    foreach (self::ROWS[$key] as $field) {
                        $clean[$field] = $line($row[$field] ?? '', $field === 'text' ? 600 : 160);
                    }
                    if (isset($clean['logo'])) {
                        $clean['logo'] = self::key($clean['logo']);
                    }
                    $content[$key][] = $clean;
                }
            } elseif ($key === 'story') {
                $content[$key] = self::lines($value, '/\R\s*\R/u', 1200);
            } elseif ($key === 'skills') {
                $content[$key] = self::lines($value, '/\R/u', 80);
            } elseif (is_array($default)) {
                $content[$key] = ['title' => $line($value['title'] ?? ''), 'lead' => $line($value['lead'] ?? ''), 'items' => self::lines($value['items'] ?? '', '/\R/u', 200), 'cta' => $line($value['cta'] ?? '', 60)];
            } else {
                $content[$key] = $line($value);
            }
        }

        return $content;
    }

    /** Une ligne compte dès qu'un champ autre que le logo est rempli. */
    public static function isEmptyRow(array $row): bool
    {
        unset($row['logo']);

        return implode('', $row) === '';
    }

    /** Traduit un contenu. Noms d'entités, logos et nombres sont repris tels quels. Null si le service ne répond pas. */
    public static function translate(array $content, callable $translate): ?array
    {
        $texts = [];
        array_walk_recursive($content, static function (&$value, $key) use (&$texts): void {
            if (! in_array($key, ['logo', 'org', 'value'], true) && preg_match('/\p{L}/u', (string) $value)) {
                $texts[] = &$value;
            }
        });
        $found = $translate(array_values(array_map(static fn ($text): string => (string) $text, $texts)));
        if ($found === null || count($found) !== count($texts)) {
            return null;
        }
        foreach ($found as $i => $text) {
            $texts[$i] = $text;
        }
        unset($texts);

        return $content;
    }

    public static function key(string $name): string
    {
        helper('text');

        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(convert_accented_characters($name))), '-');
    }

    public static function directory(): string
    {
        return FCPATH . 'uploads/about/';
    }

    /** Fichier envoyé depuis l'admin (chemin depuis public/), ou null. $name : « photo », « logo.crit ». */
    public static function upload(string $name): ?string
    {
        $file = glob(self::directory() . $name . '.*.*')[0] ?? null;

        return $file === null ? null : 'uploads/about/' . basename($file);
    }

    /** Logo d'une entité : celui de l'admin, sinon celui d'origine. */
    public static function logo(string $key): ?string
    {
        if ($key === '') {
            return null;
        }
        if ($file = self::upload('logo.' . $key)) {
            return $file;
        }
        foreach (['svg', 'png', 'jpg', 'webp'] as $extension) {
            if (is_file(FCPATH . 'assets/img/entites/' . $key . '.' . $extension)) {
                return 'assets/img/entites/' . $key . '.' . $extension;
            }
        }

        return null;
    }

    /** Logos que l'on peut choisir : fichiers présents et logos déjà utilisés. */
    public static function logoChoices(array $content): array
    {
        $keys = array_map(static fn (string $f): string => pathinfo($f, PATHINFO_FILENAME), glob(FCPATH . 'assets/img/entites/*.*') ?: []);
        foreach (glob(self::directory() . 'logo.*.*.*') ?: [] as $file) {
            $keys[] = explode('.', basename($file))[1];
        }
        foreach (['path', 'media', 'edu', 'eng'] as $group) {
            $keys = array_merge($keys, array_column($content[$group], 'logo'));
        }
        $keys = array_diff(array_unique($keys), ['', 'yg']);
        sort($keys);
        $choices = ['' => 'Aucun : afficher les initiales', 'yg' => 'Logo Yesmine Gharbi'];
        foreach ($keys as $key) {
            $choices[$key] = ucfirst(str_replace('-', ' ', $key));
        }

        return $choices;
    }

    public static function photo(): string
    {
        return self::upload('photo') ?? 'assets/img/yesmine-hero.png';
    }

    private static function lines($text, string $separator, int $max): array
    {
        $lines = array_map(static fn (string $l): string => mb_substr(trim(preg_replace('/[ \t\r\n]+/', ' ', $l)), 0, $max), preg_split($separator, is_string($text) ? $text : '') ?: []);

        return array_slice(array_values(array_filter($lines, static fn (string $l): bool => $l !== '')), 0, self::MAX_ROWS);
    }
}
