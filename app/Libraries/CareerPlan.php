<?php

namespace App\Libraries;

use App\Models\CareerReviewModel;

/** Brouillon du plan d'action, tiré du profil par des règles. Yesmine le corrige avant que la personne le voie. */
class CareerPlan
{
    /** @return array{strengths: string, gaps: string, steps: string} une ligne par point, dans la langue du profil */
    public static function draft(array $profile, ?array $test, bool $hasCv): array
    {
        $say     = static fn (string $key, array $args = []): string => lang('Career.draft.' . $key, $args, $profile['langue']);
        $items   = $profile['data']['items'];
        $adapter = new CvAdapter();
        $number  = static fn (array $item): bool => (bool) preg_match('/\p{N}/u', $item['text']);

        $facts = array_values(array_filter($items, static fn ($i) => in_array($i['section'], ['wins', 'strengths'], true)));
        usort($facts, static fn ($a, $b) => [$number($b), $b['section'] === 'wins'] <=> [$number($a), $a['section'] === 'wins']);
        $strengths = array_values(array_unique(array_map(static fn ($i) => mb_strimwidth($adapter->asBullet($i['text']), 0, 200, '…'), $facts)));

        $gaps = $steps = [];
        if (! array_filter($facts, $number)) {
            $gaps[]  = $say('gap_number');
            $steps[] = $say('step_number');
        }
        if (count(array_filter($items, static fn ($i) => $i['section'] === 'wins')) < 3) {
            $gaps[]  = $say('gap_wins');
            $steps[] = $say('step_wins');
        }
        $missing = array_slice(array_values(array_filter((array) ($test['result']['missing'] ?? []), static fn ($kw) => ! str_contains((string) $kw, ' '))), 0, 8);
        if ($missing) {
            $labels = (new CvAtsScorer())->originals((string) $test['offer_text']);
            $gaps[] = $say('gap_words', [trim((string) $test['job_title']) ?: '—', implode(', ', array_map(static fn ($kw) => $labels[$kw] ?? $kw, $missing))]);
        }
        if (! $hasCv) {
            $gaps[] = $say('gap_cv');
        }
        $steps[] = $say($hasCv ? ($test ? 'step_adapt' : 'step_test') : 'step_cv');

        foreach (['g4' => ['grow', 'pivot', 'unsure'], 'c4' => ['fast', 'wait']] as $key => $codes) {
            $choice = $profile['answers'][$key]['choice'][0] ?? '';
            if (in_array($choice, $codes, true)) {
                $steps[] = $say('step_' . $choice);
            }
        }

        return array_combine(CareerReviewModel::PLAN, array_map(static fn (array $lines) => implode("\n", $lines), [array_slice($strengths, 0, 4), $gaps, $steps]));
    }

    /** @return list<string> */
    public static function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $text))));
    }
}
