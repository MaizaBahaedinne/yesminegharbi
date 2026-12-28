<?php

namespace App\Libraries;

/** Transcrit un vocal avec le service Whisper installé sur le serveur (tools/transcription, « whisper.url » du fichier .env). */
class SpeechToText
{
    public const MAX_BYTES = 4 * 1024 * 1024;

    public static function isConfigured(): bool
    {
        return self::url() !== '';
    }

    private static function url(): string
    {
        return rtrim(trim((string) env('whisper.url', '')), '/');
    }

    /** Texte reconnu (vide si personne ne parle), ou null si le service ne répond pas correctement. */
    public function transcribe(string $audio, string $lang): ?string
    {
        try {
            $response = service('curlrequest', ['http_errors' => false], null, null, false)->post(self::url() . '/transcribe?lang=' . $lang, [
                'timeout'         => 150,
                'connect_timeout' => 5,
                'headers'         => ['Content-Type' => 'application/octet-stream', 'Expect' => ''],
                'body'            => $audio,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Transcription injoignable : ' . $e->getMessage());

            return null;
        }
        $json = json_decode((string) $response->getBody(), true);
        if ($response->getStatusCode() !== 200 || ! is_string($json['text'] ?? null)) {
            log_message('error', 'Le service de transcription a répondu ' . $response->getStatusCode());

            return null;
        }

        return trim($json['text']);
    }
}
