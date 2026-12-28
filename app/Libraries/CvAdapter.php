<?php

namespace App\Libraries;

use App\Models\CvModel;

/**
 * Adapte un CV à une offre à partir du Profil Carrière.
 * Rien n'est inventé : chaque phrase proposée est une réponse de la personne, qu'elle relit et coche.
 */
class CvAdapter
{
    /** En dessous de cette part des points « correspondance avec l'offre », l'adaptation est proposée. */
    public const THRESHOLD = 0.7;
    private const MAX      = 6;

    public static function isWeak(array $result): bool
    {
        foreach ($result['sections'] ?? [] as $section) {
            if (($section['key'] ?? '') === 'match' && $section['max'] > 0) {
                return $section['points'] < $section['max'] * self::THRESHOLD;
            }
        }

        return false;
    }

    /** @return array{sentences: list<array>, skills: list<string>} */
    public function suggest(array $cv, array $result, string $offer, ?array $profile): array
    {
        $scorer  = new CvAtsScorer();
        $matched = (array) ($result['matched'] ?? []);
        $missing = $scorer->notIn((array) ($result['missing'] ?? []), CvModel::toText($cv));
        $labels  = $scorer->originals($offer);
        $label   = static fn (string $kw): string => implode(' ', array_map(static fn ($w) => $labels[$w] ?? $w, explode(' ', $kw)));

        $sentences = [];
        $already   = CvModel::toText($cv);
        foreach ($profile['data']['items'] ?? [] as $item) {
            if (! in_array($item['section'], ['wins', 'strengths'], true)) {
                continue;
            }
            $text = $this->asBullet($item['text']);
            if (str_contains($already, $text)) {
                continue;
            }
            $new    = array_values(array_diff($missing, $scorer->notIn($missing, $text)));
            $known  = array_values(array_diff($matched, $scorer->notIn($matched, $text)));
            $number = (bool) preg_match('/\p{N}/u', $text);
            $rank   = 3 * count($new) + count($known) + ($number ? 1 : 0);
            if ($rank > 0) {
                $sentences[] = ['text' => $text, 'new' => array_map($label, $new), 'known' => array_map($label, $known), 'number' => $number, 'rank' => $rank];
            }
        }
        usort($sentences, static fn ($a, $b) => $b['rank'] <=> $a['rank']);

        $single = array_filter($missing, static fn ($kw) => ! str_contains($kw, ' '));

        return [
            'sentences' => array_slice($sentences, 0, self::MAX),
            'skills'    => array_values(array_unique(array_map($label, $single))),
        ];
    }

    /**
     * Ajoute au CV ce que la personne a coché.
     *
     * @return array{0: array, 1: list<string>} CV modifié et liste des changements
     */
    public function apply(array $cv, array $input, string $jobTitle): array
    {
        $clean   = static fn ($v, int $max): string => mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags((string) $v))), 0, $max);
        $changes = [];

        if (! empty($input['headline']) && $jobTitle !== '' && $cv['personal']['headline'] !== $jobTitle) {
            $cv['personal']['headline'] = $jobTitle;
            $changes[] = lang('Career.adapt.done_headline', [$jobTitle]);
        }
        foreach (array_slice((array) ($input['sentences'] ?? []), 0, self::MAX) as $row) {
            $text = $clean($row['text'] ?? '', 400);
            if (! is_array($row) || empty($row['on']) || $text === '') {
                continue;
            }
            $to = (string) ($row['to'] ?? '');
            if (ctype_digit($to) && isset($cv['experiences'][(int) $to]) && count($cv['experiences'][(int) $to]['bullets']) < 12) {
                $cv['experiences'][(int) $to]['bullets'][] = $text;
                $changes[] = lang('Career.adapt.done_bullet', [$cv['experiences'][(int) $to]['title'] ?: $cv['experiences'][(int) $to]['company'], $text]);
            } else {
                $cv['summary'] = mb_substr(trim($cv['summary'] . ' ' . $text), 0, 1500);
                $changes[] = lang('Career.adapt.done_summary', [$text]);
            }
        }
        $skills = array_filter(array_map(static fn ($s) => is_string($s) ? $clean($s, 60) : '', (array) ($input['skills'] ?? [])));
        $skills = array_diff($skills, $cv['skills']);
        if ($skills) {
            $cv['skills'] = array_slice(array_values(array_unique(array_merge($cv['skills'], $skills))), 0, 40);
            $changes[] = lang('Career.adapt.done_skills', [implode(', ', $skills)]);
        }

        return [$cv, $changes];
    }

    /** « J'ai créé un outil » devient « Créé un outil », la forme attendue dans un CV. */
    private function asBullet(string $text): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        $cut  = preg_replace('/^j[’\']ai\s+(?!été|eu\b|toujours|déjà|souvent|\d)(?=\p{L})/iu', '', $text);
        $cut  = preg_replace('/^I\s+(?=\p{L}+ed\b|built\b|led\b|made\b|wrote\b|ran\b|set\b)/u', '', $cut);

        return mb_substr(mb_strtoupper(mb_substr($cut, 0, 1)) . mb_substr($cut, 1), 0, 400);
    }
}
