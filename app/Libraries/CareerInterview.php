<?php

namespace App\Libraries;

/**
 * Questionnaire du Profil Carrière. Tout repose sur des règles : aucune réponse n'est envoyée à un service externe.
 * Les textes sont dans Language/{fr,en,ar}/Career.php.
 */
class CareerInterview
{
    public const MAX_FOLLOWUPS = 5;
    public const SECTIONS      = ['strengths', 'wins', 'style', 'goals', 'constraints'];

    /** clé => [temps, rubrique du profil, type] ; l'ordre est celui du parcours. */
    public const QUESTIONS = [
        'job' => [1, '', 'line'], 'domain' => [1, '', 'line'], 'years' => [1, '', 'text'],
        's1' => [2, 'strengths', 'text'], 's2' => [2, 'strengths', 'text'], 's3' => [2, 'strengths', 'text'],
        'w1' => [2, 'wins', 'text'], 'w2' => [2, 'wins', 'text'], 'w3' => [2, 'wins', 'text'], 'w4' => [2, 'wins', 'text'], 'w5' => [2, 'wins', 'text'],
        'v1' => [2, 'style', 'text'], 'v2' => [2, 'style', 'text'], 'v3' => [2, 'style', 'text'], 'v4' => [2, 'style', 'text'], 'v5' => [2, 'style', 'many'],
        'g1' => [2, 'goals', 'text'], 'g2' => [2, 'goals', 'text'], 'g3' => [2, 'goals', 'text'], 'g4' => [2, 'goals', 'one'],
        'c1' => [2, 'constraints', 'many'], 'c2' => [2, 'constraints', 'line'], 'c3' => [2, 'constraints', 'many'], 'c4' => [2, 'constraints', 'one'],
        // Souvenir vécu, mise en situation, préférence : le texte dépend du métier déclaré.
        'x1' => [3, 'wins', 'text'], 'x2' => [3, 'style', 'text'], 'x3' => [3, 'style', 'text'],
    ];

    /** Le premier métier reconnu l'emporte, du plus précis au plus général. */
    private const FAMILIES = [
        'it'       => 'develop|informati|software|programm|data|devops|reseau|network|cyber|\bit\b|\bweb\b|مطور|برمج|معلوماتي|شبكات',
        'hr'       => 'recrut|recruit|ressources humaines|human resources|\brh\b|\bhr\b|talent|paie\b|payroll|موارد بشري|الموارد البشري|توظيف',
        'health'   => 'infirm|medecin|medic|sante|pharma|nurse|doctor|health|kine|dentist|soignant|طبيب|ممرض|تمريض|صيدل|الصحه',
        'teaching' => 'enseign|profess?eur|formateur|formatrice|educat|teach|trainer|tutor|pedagog|استاذ|معلم|تدريس|مدرب|التعليم',
        'finance'  => 'compta|financ|audit|banque|bank|account|controle de gestion|tresor|fiscal|\btax\b|محاسب|ماليه|بنك|تدقيق',
        'sales'    => 'commercial|vente|vendeu|sales|business develop|account manager|televente|client|customer|مبيعات|تجاري|بائع|عملاء|حرفاء',
        'marketing' => 'marketing|communicat|community|contenu|content|graphi|design|redact|media|publicit|تسويق|اتصال|تصميم|محتوي|اعلام',
        'operations' => 'logisti|product|supply|achat|qualite|quality|maintenance|industri|chantier|genie|ingenieur|engineer|technicien|technician|لوجست|انتاج|مهندس|صيانه|جوده|تقني',
    ];

    public static function family(string $job, string $domain = ''): string
    {
        $job = self::plain($job);
        foreach (self::FAMILIES as $family => $pattern) {
            if (preg_match('/' . $pattern . '/u', $job)) {
                return $family;
            }
        }

        // Le secteur ne départage que si le métier n'est pas reconnu : une recruteuse IT reste une recruteuse.
        return $domain !== '' ? self::family($domain) : 'general';
    }

    public static function question(string $key, array $answers): string
    {
        return lang('Career.q.' . self::questionId($key, $answers));
    }

    /** Identifiant du texte (et de l'enregistrement audio) : dépend du métier au temps 3. */
    public static function questionId(string $key, array $answers): string
    {
        return str_starts_with($key, 'x') ? self::family($answers['job']['text'] ?? '', $answers['domain']['text'] ?? '') . '_' . $key : $key;
    }

    /** Relance à poser après cette réponse, ou null. Une seule par question, cinq au plus sur tout le parcours. */
    public static function followUp(string $key, array $answers): ?string
    {
        [$step, $section, $type] = self::QUESTIONS[$key];
        $text = trim($answers[$key]['text'] ?? '');
        $used = count(array_filter($answers, static fn ($a) => ! empty($a['asked'])));
        if ($step === 1 || $type !== 'text' || ! empty($answers[$key]['asked']) || $used >= self::MAX_FOLLOWUPS || self::isNone($text)) {
            return null;
        }
        if ($key === 'w4' && ! preg_match('/\p{N}/u', $text)) {
            return 'number';
        }
        if (mb_strlen($text) >= 60 && count(preg_split('/\s+/u', $text)) >= 9) {
            return null;
        }

        return ['strengths' => 'example', 'wins' => 'action'][$section] ?? 'why';
    }

    /** « Non », « aucun », « rien » : la question ne s'applique pas. */
    public static function isNone(string $text): bool
    {
        return (bool) preg_match('/^(|non|aucune?|rien|jamais|pas vraiment|je ne sais pas|no|none|nothing|never|not really|n a|i don t know|لا|لا شيء|لا يوجد|ابدا|لا اعرف)$/u', trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', self::plain($text))));
    }

    /** Profil structuré : les mots de la personne, rangés par rubrique, avec la question d'origine. */
    public static function build(array $answers): array
    {
        $items = [];
        foreach (self::QUESTIONS as $key => [$step, $section, $type]) {
            $answer = $answers[$key] ?? [];
            if ($step === 1) {
                continue;
            }
            if ($type === 'one' || $type === 'many') {
                $labels = lang('Career.options.' . $key);
                $text   = implode(', ', array_intersect_key($labels, array_flip($answer['choice'] ?? [])));
            } else {
                $text = self::isNone($answer['text'] ?? '') ? '' : trim($answer['text']);
                $more = self::isNone($answer['more'] ?? '') ? '' : trim($answer['more']);
                if ($more !== '') {
                    $text .= ($text === '' || preg_match('/[.!?؟…]$/u', $text) ? ' ' : '. ') . $more;
                }
            }
            if (trim($text) !== '') {
                $items[] = ['key' => $key, 'section' => $section, 'question' => self::question($key, $answers), 'text' => trim($text)];
            }
        }

        return [
            'job'    => trim($answers['job']['text'] ?? ''),
            'domain' => trim($answers['domain']['text'] ?? ''),
            'years'  => trim($answers['years']['text'] ?? ''),
            'items'  => $items,
        ];
    }

    private static function plain(string $s): string
    {
        $s = preg_replace('/\p{Mn}+/u', '', \Normalizer::normalize(mb_strtolower($s), \Normalizer::FORM_D));

        return strtr($s, ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ة' => 'ه', 'ى' => 'ي']);
    }
}
