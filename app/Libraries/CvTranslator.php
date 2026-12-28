<?php

namespace App\Libraries;

use App\Models\CvModel;

/**
 * Traduit un CV avec DeepL (clé « deepl.key » du fichier .env).
 * Le nom, les coordonnées, les entreprises, les écoles et les certifications ne sont jamais envoyés.
 */
class CvTranslator
{
    private const SOURCE = ['fr' => 'FR', 'en' => 'EN', 'ar' => 'AR'];
    private const TARGET = ['fr' => 'FR', 'en' => 'EN-GB', 'ar' => 'AR'];
    private const BATCH  = 50;

    public static function isConfigured(): bool
    {
        return trim((string) env('deepl.key', '')) !== '';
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

    /** @return list<string>|null Traductions dans l'ordre reçu. */
    protected function translate(array $texts, string $from, string $to): ?array
    {
        $key = trim((string) env('deepl.key', ''));
        // Les clés de l'offre gratuite se terminent par « :fx » et utilisent un autre serveur.
        $url = (string) env('deepl.url', str_ends_with($key, ':fx') ? 'https://api-free.deepl.com' : 'https://api.deepl.com');
        $out = [];

        foreach (array_chunk($texts, self::BATCH) as $batch) {
            try {
                $response = service('curlrequest', ['http_errors' => false], null, null, false)->post($url . '/v2/translate', [
                    'timeout'         => 20,
                    'connect_timeout' => 5,
                    'headers'         => ['Authorization' => 'DeepL-Auth-Key ' . $key, 'Content-Type' => 'application/json'],
                    'body'            => json_encode([
                        'text'            => $batch,
                        'source_lang'     => self::SOURCE[$from],
                        'target_lang'     => self::TARGET[$to],
                        'split_sentences' => '0',
                        'context'         => 'Curriculum vitae, candidature professionnelle.',
                    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                ]);
            } catch (\Throwable $e) {
                log_message('error', 'DeepL injoignable : ' . $e->getMessage());

                return null;
            }

            $found = array_column((array) (json_decode((string) $response->getBody(), true)['translations'] ?? []), 'text');
            if ($response->getStatusCode() !== 200 || count($found) !== count($batch)) {
                // 403 : clé refusée ; 429 : trop de demandes ; 456 : quota du mois épuisé.
                log_message('error', 'DeepL a répondu ' . $response->getStatusCode());

                return null;
            }
            array_push($out, ...$found);
        }

        return $out;
    }
}
