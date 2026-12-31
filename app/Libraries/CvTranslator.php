<?php

namespace App\Libraries;

use App\Models\CvModel;

/**
 * Traduit un CV avec LibreTranslate, gratuit et installé sur le serveur (« libretranslate.url » du fichier .env),
 * ou avec DeepL (« deepl.key ») si LibreTranslate n'est pas configuré.
 * Le nom, les coordonnées, les entreprises, les écoles et les certifications ne sont jamais envoyés.
 */
class CvTranslator
{
    private const SOURCE = ['fr' => 'FR', 'en' => 'EN', 'ar' => 'AR'];
    private const TARGET = ['fr' => 'FR', 'en' => 'EN-GB', 'ar' => 'AR'];
    private const BATCH  = 50;

    public static function isConfigured(): bool
    {
        return self::provider() !== null;
    }

    public static function provider(): ?string
    {
        return match (true) {
            trim((string) env('libretranslate.url', '')) !== '' => 'libretranslate',
            trim((string) env('deepl.key', '')) !== ''          => 'deepl',
            default                                             => null,
        };
    }

    /**
     * Complète les parties vides de $target avec la traduction de $source : une saisie n'est jamais écrasée.
     * Renvoie null si le service ne répond pas correctement.
     */
    public function fill(array $target, array $source, string $from, string $to): ?array
    {
        $missing = CvModel::withDefaults([]);
        foreach (['headline', 'city'] as $key) {
            if ($target['personal'][$key] === '') {
                $missing['personal'][$key] = $source['personal'][$key];
            }
        }
        $parts = ['summary', 'experiences', 'education', 'skills', 'languages', 'certifications'];
        foreach ($parts as $key) {
            if (empty($target[$key])) {
                $missing[$key] = $source[$key];
            }
        }

        $texts = [];
        $this->map($missing, static function (string $text) use (&$texts): string {
            $texts[] = $text;

            return $text;
        });
        if ($texts !== []) {
            $translated = $this->translate($texts, $from, $to);
            if ($translated === null) {
                return null;
            }
            $missing = $this->map($missing, static function () use (&$translated): string {
                return array_shift($translated);
            });
        }

        foreach (['headline', 'city'] as $key) {
            $target['personal'][$key] = $target['personal'][$key] ?: $missing['personal'][$key];
        }
        foreach ($parts as $key) {
            $target[$key] = $target[$key] ?: $missing[$key];
        }

        return $target;
    }

    /** Applique $fn à chaque texte traduisible non vide, toujours dans le même ordre. */
    private function map(array $cv, callable $fn): array
    {
        $do = static fn ($text): string => trim((string) $text) === '' ? '' : $fn((string) $text);
        $rows = static function (array $rows, array $keys) use ($do): array {
            foreach ($rows as &$row) {
                foreach ($keys as $key) {
                    $row[$key] = is_array($row[$key] ?? '') ? array_map($do, $row[$key]) : $do($row[$key] ?? '');
                }
            }

            return $rows;
        };

        $cv['personal']['headline'] = $do($cv['personal']['headline']);
        $cv['personal']['city']     = $do($cv['personal']['city']);
        $cv['summary']     = $do($cv['summary']);
        $cv['experiences'] = $rows($cv['experiences'], ['title', 'city', 'bullets']);
        $cv['education']   = $rows($cv['education'], ['degree', 'city', 'details']);
        $cv['skills']      = array_map($do, $cv['skills']);
        $cv['languages']   = $rows($cv['languages'], ['name', 'level']);

        return $cv;
    }

    /** @return list<string>|null Traductions dans l'ordre reçu, pour des textes hors CV. */
    public function texts(array $texts, string $from, string $to): ?array
    {
        return $this->translate($texts, $from, $to);
    }

    /** @return list<string>|null Traductions dans l'ordre reçu. */
    protected function translate(array $texts, string $from, string $to): ?array
    {
        $out = [];
        foreach (array_chunk($texts, self::BATCH) as $batch) {
            $found = self::provider() === 'libretranslate' ? $this->libreTranslate($batch, $from, $to) : $this->deepl($batch, $from, $to);
            if ($found === null || count($found) !== count($batch)) {
                return null;
            }
            array_push($out, ...array_map('strval', $found));
        }

        return $out;
    }

    private function libreTranslate(array $texts, string $from, string $to): ?array
    {
        $json = $this->post(rtrim(trim((string) env('libretranslate.url')), '/') . '/translate', [
            'q' => $texts, 'source' => $from, 'target' => $to, 'format' => 'text',
        ], [], 90);

        return isset($json['translatedText']) ? array_values((array) $json['translatedText']) : null;
    }

    private function deepl(array $texts, string $from, string $to): ?array
    {
        $key = trim((string) env('deepl.key', ''));
        // Les clés de l'offre gratuite se terminent par « :fx » et utilisent un autre serveur.
        $url  = (string) env('deepl.url', str_ends_with($key, ':fx') ? 'https://api-free.deepl.com' : 'https://api.deepl.com');
        $json = $this->post($url . '/v2/translate', [
            'text'            => $texts,
            'source_lang'     => self::SOURCE[$from],
            'target_lang'     => self::TARGET[$to],
            'split_sentences' => '0',
            'context'         => 'Curriculum vitae, candidature professionnelle.',
        ], ['Authorization' => 'DeepL-Auth-Key ' . $key], 20);

        return isset($json['translations']) ? array_column($json['translations'], 'text') : null;
    }

    private function post(string $url, array $body, array $headers, int $timeout): ?array
    {
        try {
            $response = service('curlrequest', ['http_errors' => false], null, null, false)->post($url, [
                'timeout'         => $timeout,
                'connect_timeout' => 5,
                'headers'         => $headers + ['Content-Type' => 'application/json'],
                'body'            => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Traduction injoignable : ' . $e->getMessage());

            return null;
        }
        if ($response->getStatusCode() !== 200) {
            // DeepL : 403 clé refusée, 429 trop de demandes, 456 quota du mois épuisé.
            log_message('error', 'Le service de traduction a répondu ' . $response->getStatusCode());

            return null;
        }

        return json_decode((string) $response->getBody(), true);
    }
}
