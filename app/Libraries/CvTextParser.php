<?php

namespace App\Libraries;

use App\Models\CvModel;

/**
 * Range le texte d'un CV dans la structure de CvModel, sans service externe.
 * Le classement repose sur les titres de rubriques et les dates ; ce qui n'est pas reconnu est rendu à part, jamais perdu.
 */
class CvTextParser
{
    private const HEADINGS = [
        'summary' => ['profil', 'profil professionnel', 'mon profil', 'a propos', 'a propos de moi', 'resume', 'resume professionnel', 'presentation', 'objectif', 'objectif professionnel', 'objectifs',
            'profile', 'professional profile', 'summary', 'professional summary', 'about', 'about me', 'objective', 'career objective', 'الملخص', 'الملخص المهني', 'نبذة', 'نبذة عني', 'نبذة شخصية', 'الملف الشخصي', 'الهدف', 'الهدف المهني'],
        'experiences' => ['experience', 'experiences', 'experience professionnelle', 'experiences professionnelles', 'parcours professionnel', 'parcours', 'stages', 'experiences et stages', 'stages et experiences',
            'work experience', 'professional experience', 'employment', 'employment history', 'work history', 'career history', 'internships', 'الخبرة', 'الخبرات', 'الخبرة المهنية', 'الخبرات المهنية', 'الخبرة العملية', 'الخبرات العملية'],
        'education' => ['formation', 'formations', 'formation academique', 'formations academiques', 'etudes', 'diplomes', 'diplomes et formations', 'formation et diplomes', 'formations et diplomes', 'parcours academique', 'cursus', 'cursus universitaire', 'education', 'academic background', 'education and training',
            'التعليم', 'المؤهلات', 'المؤهلات العلمية', 'المؤهلات الدراسية', 'الدراسة', 'التكوين', 'المسار الدراسي'],
        'skills' => ['competences', 'competences cles', 'competences techniques', 'competences professionnelles', 'competences personnelles', 'savoir faire', 'savoir etre', 'qualites', 'atouts', 'outils', 'logiciels', 'informatique', 'soft skills', 'hard skills',
            'skills', 'key skills', 'technical skills', 'core skills', 'core competencies', 'tools', 'expertise', 'المهارات', 'المهارات التقنية', 'المهارات الشخصية', 'مهارات', 'الكفاءات'],
        'languages' => ['langues', 'langues parlees', 'competences linguistiques', 'languages', 'language skills', 'اللغات', 'لغات', 'المهارات اللغوية'],
        'certifications' => ['certifications', 'certification', 'certificats', 'certificats et formations', 'formations et certifications', 'formations complementaires', 'certificates', 'licenses and certifications', 'courses', 'الشهادات', 'شهادات', 'الدورات التدريبية', 'الدورات'],
        'contact' => ['contact', 'coordonnees', 'informations personnelles', 'mes coordonnees', 'contact information', 'personal information', 'personal details', 'details', 'الاتصال', 'معلومات الاتصال', 'المعلومات الشخصية', 'بيانات شخصية', 'التواصل'],
        'other' => ['centres d interet', 'centre d interet', 'interets', 'loisirs', 'references', 'projets', 'projets academiques', 'projets personnels', 'vie associative', 'benevolat', 'activites', 'divers', 'publications', 'distinctions',
            'interests', 'hobbies', 'projects', 'volunteering', 'awards', 'الهوايات', 'الاهتمامات', 'المراجع', 'المشاريع', 'المشاريع الاكاديمية', 'الانشطة'],
    ];

    private const MONTHS = [
        1 => 'janvier|janv|jan|january|جانفي|يناير', 2 => 'fevrier|fevr|fev|february|feb|فيفري|فبراير', 3 => 'mars|march|mar|مارس', 4 => 'avril|avr|april|apr|افريل|ابريل',
        5 => 'mai|may|ماي|مايو', 6 => 'juin|june|jun|جوان|يونيو', 7 => 'juillet|juil|july|jul|جويلية|يوليو', 8 => 'aout|august|aug|اوت|اغسطس',
        9 => 'septembre|sept|sep|september|سبتمبر', 10 => 'octobre|oct|october|اكتوبر', 11 => 'novembre|nov|november|نوفمبر', 12 => 'decembre|dec|december|ديسمبر',
    ];
    private const NOW    = 'present|aujourd ?hui|a ce jour|ce jour|en cours|actuel(?:lement)?|maintenant|current(?:ly)?|now|today|ongoing|حتى الان|الان|الى الان|حاليا|اليوم';
    private const JOB    = 'charge|responsable|manager|directeur|directrice|chef|developpeu|ingenieur|assistant|consultant|stagiaire|stage|technicien|commercial|comptable|recruteu|conseill|formateur|formatrice|enseignant|coordinat|gestionnaire|analyste|designer|vendeu|agent|secretaire|juriste|infirmi|community|freelance|alternan|engineer|developer|officer|analyst|intern|recruiter|specialist|lead|head of|director|coordinator|teacher|trainer|accountant|administrator|generalist|مدير|مسؤول|مهندس|مساعد|مستشار|محاسب|متدرب|مطور|مكلف|رئيس|استاذ|منسق|اخصائي';
    private const DEGREE = 'master|mastere|licence|bac\b|baccalaureat|diplome|ingenieur|bachelor|doctorat|mba|bts|dut|certificat|cycle|maitrise|degree|phd|diploma|engineering|high school|ماجستير|اجازة|بكالوريا|باكالوريا|شهادة|دبلوم|دكتوراه|بكالوريوس|ليسانس';
    private const SCHOOL = 'universite|institut|ecole|faculte|lycee|\bisg\b|\biset\b|\bihec\b|\besprit\b|university|school|college|institute|academy|academie|جامعة|معهد|كلية|مدرسة|المدرسة|المعهد';
    private const TONGUES = 'francais|anglais|arabe|allemand|espagnol|italien|portugais|turc|chinois|russe|japonais|neerlandais|berbere|amazigh|french|english|arabic|german|spanish|italian|portuguese|turkish|chinese|russian|japanese|dutch|العربية|الفرنسية|الانجليزية|الالمانية|الاسبانية|الايطالية|التركية|الصينية|الروسية';

    private array $unplaced = [];
    private bool $guessedMonths = false;

    /** Marque posée par cv-import.js devant une ligne qui n'est que la suite de la précédente. */
    private const WRAP = "\u{21A9}";

    /** @var array<string, true> Lignes portant cette marque */
    private array $wrapped = [];

    /** @return array{data: array, lang: string, unplaced: list<string>, guessedMonths: bool} */
    public function parse(string $text, string $bigText = ''): array
    {
        $this->unplaced      = [];
        $this->wrapped       = [];
        $this->guessedMonths = false;

        $lines    = $this->clean($text);
        $bigText  = trim(self::letters($bigText));
        $sections = $this->split($lines, $bigText);
        $data     = CvModel::withDefaults([]);

        $this->header($data, $sections['header'], $sections['contact'], implode("\n", $lines), $bigText);
        if ($sections['summary']) {
            $data['summary'] = trim($data['summary'] . ' ' . $this->paragraph($sections['summary']));
        }
        $data['experiences'] = $this->entries($sections['experiences'], true);
        $data['education']   = $this->entries($sections['education'], false);
        $data['skills']      = $this->skills($sections['skills']);
        $data['languages']   = $this->languages($sections['languages']);
        $data['certifications'] = $this->certifications($sections['certifications']);
        array_push($this->unplaced, ...array_map(static fn ($l) => str_replace("\t", ' ', $l), $sections['other']));

        return [
            'data'          => $data,
            'lang'          => $this->language($lines),
            'unplaced'      => array_values(array_filter(array_map('trim', $this->unplaced))),
            'guessedMonths' => $this->guessedMonths,
        ];
    }

    /** Minuscules sans accents ni variantes de lettres arabes, pour comparer. La longueur en caractères est conservée. */
    private static function plain(string $s): string
    {
        $s = mb_strtolower($s);
        $s = strtr($s, ['à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ô' => 'o', 'ö' => 'o', 'ó' => 'o',
            'û' => 'u', 'ù' => 'u', 'ü' => 'u', 'ú' => 'u', 'ç' => 'c', 'ñ' => 'n', '’' => ' ', "'" => ' ', 'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا']);

        return $s;
    }

    /** Accents décomposés, formes de présentation et variantes de lettres arabes : fréquents dans les PDF. */
    private static function letters(string $text): string
    {
        $text = \Normalizer::normalize($text, \Normalizer::FORM_KC) ?: $text;

        return strtr($text, ['ی' => 'ي', 'ک' => 'ك', 'ھ' => 'ه', 'ہ' => 'ه', "\u{00A0}" => ' ', "\u{200B}" => '', "\u{00AD}" => '', "\u{200F}" => '', "\u{200E}" => '', "\u{0640}" => '']);
    }

    /** @return list<string> */
    private function clean(string $text): array
    {
        $text  = self::letters($text);
        $lines = [];
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $wrap = str_starts_with($line, self::WRAP);
            $line = str_replace(self::WRAP, '', $line);
            $line = preg_replace('/^[\s]*[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25E6}\x{25A0}\x{25A1}\x{27A2}\x{2713}\x{2714}\x{2756}\x{25BA}\x{25B8}\x{2023}\x{00B7}\x{E000}-\x{F8FF}\*]+\s*/u', '• ', $line);
            $line = preg_replace('/^\s*[-–—]\s+/u', '• ', $line);
            $line = preg_replace('/[\x{E000}-\x{F8FF}]/u', '', $line);
            $line = trim(preg_replace('/ {2,}/', ' ', $line));
            // « E X P É R I E N C E » : titres à lettres espacées
            if (preg_match('/^(?:\p{L} ){3,}\p{L}$/u', $line)) {
                $line = str_replace(' ', '', $line);
            }
            if ($line !== '' && $line !== '•' && ! preg_match('/^(?:page\s*)?\d+\s*(?:\/|sur|of)\s*\d+$/iu', $line)) {
                $lines[] = $line;
                if ($wrap) {
                    $this->wrapped[$line] = true;
                }
            }
        }

        return $lines;
    }

    private function heading(string $line): ?string
    {
        if (mb_strlen($line) > 48 || str_starts_with($line, '•')) {
            return null;
        }
        $key = trim(preg_replace('/[^\p{L}\p{M}]+/u', ' ', self::plain(str_replace('&', ' et ', $line))));
        $en  = str_replace(' et ', ' and ', $key);
        foreach (self::HEADINGS as $section => $names) {
            // Sans espaces : un titre à lettres espacées perd la séparation entre ses mots.
            $tight = str_replace(' ', '', $names);
            if (in_array(str_replace(' ', '', $key), $tight, true) || in_array(str_replace(' ', '', $en), $tight, true)) {
                return $section;
            }
        }

        return null;
    }

    private function split(array $lines, string $bigText): array
    {
        $sections = array_fill_keys(array_merge(['header'], array_keys(self::HEADINGS)), []);
        $current  = 'header';
        foreach ($lines as $line) {
            $found = $this->heading($line);
            if ($found !== null) {
                $current = $found;
                continue;
            }
            // Le nom peut arriver après la colonne de gauche : l'en-tête commence là.
            if ($bigText !== '' && $line === $bigText) {
                $current = 'header';
            }
            // « Langues : français, anglais » sur une seule ligne
            if (preg_match('/^([^:]{4,40})\s*:\s*(.+)$/u', $line, $m) && in_array($found = $this->heading($m[1]), ['languages', 'skills'], true)
                && ($current !== 'skills' || $found === 'languages')) {
                $sections[$found][] = $m[2];
                continue;
            }
            $sections[$current][] = $line;
        }

        return $sections;
    }

    private function header(array &$data, array $header, array $contact, string $all, string $bigText): void
    {
        $p = &$data['personal'];
        $patterns = [
            'email'    => '/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/u',
            'linkedin' => '~(?:https?://)?(?:[a-z]{2,3}\.)?linkedin\.com/[^\s|,;]+~iu',
            'website'  => '~(?:https?://|www\.)[^\s|,;]+|\b[\w-]+\.(?:com|net|org|io|me|dev|tn|fr)(?:/[^\s|,;]*)?\b~iu',
            'phone'    => '/(?:\+|00)\d[\d\s().-]{7,17}\d|\b\d{2}[\s.-]?\d{3}[\s.-]?\d{3}\b|\b0\d(?:[\s.-]?\d{2}){4}\b/u',
        ];
        $zone = implode("\n", array_merge($header, $contact));
        foreach ($patterns as $key => $pattern) {
            foreach ([$zone, $key === 'website' ? '' : $all] as $where) {
                if ($p[$key] === '' && preg_match($pattern, $where, $m)) {
                    $p[$key] = trim($m[0], " .\t");
                }
            }
            $zone = preg_replace($pattern, ' ', $zone);
        }

        $isName = static fn (string $s): bool => (bool) preg_match('/^\p{L}[\p{L}\p{M}\'’.-]*(?: \p{L}[\p{L}\p{M}\'’.-]*){1,4}$/u', $s)
            && ! preg_match('/curriculum|vitae|resume|سيرة/u', self::plain($s));
        $bigText = trim(preg_replace('/\s+/u', ' ', $bigText));
        $rest    = [];
        foreach (preg_split('/[\n\t|•]+/u', $zone) as $piece) {
            $piece = trim(preg_replace('/^\s*(?:tel(?:ephone)?|t[eé]l|mobile|phone|e-?mail|mail|adresse|address|linkedin|site(?: web)?|web|portfolio|ville|الهاتف|البريد(?: الإلكتروني)?|العنوان)\s*\.?\s*:?\s*(?=$|\W|(?<=:))/iu', '', $piece), " \t:,;/-–—");
            if ($piece !== '') {
                $rest[] = $piece;
            }
        }
        if ($isName($bigText) && $this->heading($bigText) === null) {
            $p['full_name'] = $bigText;
        }
        foreach ($rest as $i => $piece) {
            $same = $p['full_name'] !== '' && str_contains(self::plain($p['full_name']), self::plain($piece));
            if ($same || preg_match('/^(curriculum vitae|cv|resume|السيرة الذاتية)$/u', self::plain($piece))) {
                unset($rest[$i]);
            } elseif ($p['full_name'] === '' && $isName($piece) && ! preg_match('/' . self::JOB . '/u', self::plain($piece))) {
                $p['full_name'] = $piece;
                unset($rest[$i]);
            }
        }
        if (mb_strtoupper($p['full_name']) === $p['full_name']) {
            $p['full_name'] = mb_convert_case($p['full_name'], MB_CASE_TITLE);
        }

        $long = [];
        foreach ($rest as $piece) {
            if ($p['city'] === '' && mb_strlen($piece) < 60 && (preg_match('/^(?:\d{4,5}\s+)?\p{L}[\p{L} \'’-]+,\s*\p{L}[\p{L} -]+$/u', $piece) || preg_match('/\b(tunis|tunisie|tunisia|sfax|sousse|ariana|paris|france|maroc|algerie|تونس)\b/u', self::plain($piece)))
                && ! preg_match('/' . self::JOB . '/u', self::plain($piece))) {
                $p['city'] = $piece;
            } elseif (mb_strlen($piece) > 90 || $long) {
                $long[] = $piece;
            } elseif ($p['headline'] === '' && mb_strlen($piece) > 3 && ! preg_match('/\d{3}/', $piece)) {
                $p['headline'] = $piece;
            } else {
                $this->unplaced[] = $piece;
            }
        }
        $data['summary'] = implode(' ', $long);
    }

    private function paragraph(array $lines): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace('• ', '', implode(' ', $lines))));
    }

    /** Repère une période dans une ligne : [début, fin, en cours, ligne sans la période] ou null. */
    private function period(string $line): ?array
    {
        $plain  = self::plain($line);
        $months = implode('|', self::MONTHS);
        $date   = '(?:(?:\d{1,2}[\/.]){0,2}(?:19|20)\d{2}|(?:' . $months . ')\.?\s*(?:19|20)\d{2})';
        $sep    = '\s*(?:-|–|—|→|a|au|to|until|jusqu a|jusqu au|الى|حتى)\s*';

        if (preg_match('/(?<![\d\p{L}])(?:de |du |from |من )?(' . $date . ')' . $sep . '(' . $date . '|' . self::NOW . ')(?![\d\p{L}])/u', $plain, $m, PREG_OFFSET_CAPTURE)) {
            $end = $m[2][0];
        } elseif (preg_match('/(?<!\p{L})(?:depuis|since|منذ)\s*(?:le |the )?(' . $date . ')/u', $plain, $m, PREG_OFFSET_CAPTURE)) {
            $end = 'present';
        } elseif (preg_match('/(?<![\d\p{L}\/.])(' . $date . ')(?![\d\p{L}\/])/u', $plain, $m, PREG_OFFSET_CAPTURE)) {
            $end = '';
        } else {
            return null;
        }

        $current = (bool) preg_match('/^(?:' . self::NOW . ')$/u', $end);
        $start   = $end === '' ? '' : $this->toMonth($m[1][0], false);
        $stop    = $current ? '' : $this->toMonth($end !== '' ? $end : $m[1][0], true);
        if ($start !== '' && $stop !== '' && $start > $stop) {
            // Les PDF arabes rendent parfois la période à l'envers.
            [$start, $stop] = [$this->toMonth($end, false), $this->toMonth($m[1][0], true)];
        }
        // plain() garde le nombre de caractères : on coupe la ligne d'origine au même endroit.
        $from = mb_strlen(substr($plain, 0, $m[0][1]));
        $rest = mb_substr($line, 0, $from) . "\t" . mb_substr($line, $from + mb_strlen($m[0][0]));
        $rest = preg_replace('/\(\s*\)|\[\s*\]/u', '', $rest);
        $rest = preg_replace('/\(\s*\t|\t\s*\)/u', "\t", $rest);

        return [
            $start,
            $stop,
            $current,
            trim($rest, " \t:|,;-–—()"),
        ];
    }

    private function toMonth(string $date, bool $end): string
    {
        if (preg_match('/(\d{1,2})[\/.]((?:19|20)\d{2})$/', $date, $m) && (int) $m[1] >= 1 && (int) $m[1] <= 12) {
            return $m[2] . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }
        preg_match('/(?:19|20)\d{2}/', $date, $year);
        foreach (self::MONTHS as $n => $names) {
            if (preg_match('/^(?:' . $names . ')(?!\p{L})/u', $date)) {
                return $year[0] . '-' . str_pad((string) $n, 2, '0', STR_PAD_LEFT);
            }
        }
        $this->guessedMonths = true;

        return $year[0] . ($end ? '-12' : '-01');
    }

    /** Découpe une rubrique en expériences ou en formations, chacune repérée par sa période. */
    private function entries(array $lines, bool $jobs): array
    {
        $keyword = '/' . ($jobs ? self::JOB : self::DEGREE) . '/u';
        $starts  = [];
        foreach ($lines as $i => $line) {
            // Une date au milieu d'une réalisation n'ouvre pas une nouvelle entrée.
            if (! str_starts_with($line, '•') && mb_strlen($line) < 130 && ($period = $this->period($line)) !== null
                && ($period[0] !== '' || $period[2] || ! $jobs || mb_strlen($period[3]) < 60)) {
                $starts[$i] = $period;
            }
        }
        if ($starts === []) {
            foreach ($lines as $i => $line) {
                if (! str_starts_with($line, '•') && mb_strlen($line) < 100 && preg_match($keyword, self::plain($line))) {
                    $starts[$i] = ['', '', false, $line];
                }
            }
        }
        if ($starts === []) {
            array_push($this->unplaced, ...$lines);

            return [];
        }

        // Nombre de lignes d'en-tête placées avant la date : le premier bloc donne le modèle du CV.
        $before = min(2, array_key_first($starts));
        $rows   = [];
        $keys   = array_keys($starts);
        $limit  = 0;
        foreach ($keys as $n => $at) {
            $from = $at;
            while ($from > $limit && $at - $from < $before && ! str_starts_with($lines[$from - 1], '•') && mb_strlen($lines[$from - 1]) < 100) {
                $from--;
            }
            $blocks[$n] = [$from, $at];
            $limit = $at + 1;
        }
        array_push($this->unplaced, ...array_slice($lines, 0, $blocks[0][0]));

        foreach ($blocks as $n => [$from, $at]) {
            [$start, $end, $current, $rest] = $starts[$at];
            $head = array_merge(array_slice($lines, $from, $at - $from), $rest !== '' ? [$rest] : []);
            $body = array_slice($lines, $at + 1, ($blocks[$n + 1][0] ?? count($lines)) - $at - 1);

            $pieces = $this->pieces($head);
            while (count($pieces) < 2 && $body && ! str_starts_with($body[0], '•') && mb_strlen($body[0]) < 80 && ! preg_match('/[.;:]$/u', $body[0])) {
                $pieces = array_merge($pieces, $this->pieces([array_shift($body)]));
            }
            [$main, $place, $city, $extra] = $this->assign($pieces, $keyword, $jobs ? null : '/' . self::SCHOOL . '/u');
            $points = $this->bullets(array_merge($extra, $body));

            $rows[] = $jobs
                ? ['title' => $main, 'company' => $place, 'city' => $city, 'start' => $start, 'end' => $end, 'current' => $current, 'bullets' => $points]
                : ['degree' => $main, 'school' => $place, 'city' => $city, 'start' => $start, 'end' => $end, 'details' => implode(' ; ', $points)];
        }

        return $rows;
    }

    /** @return list<string> */
    private function pieces(array $lines): array
    {
        $out = [];
        foreach ($lines as $line) {
            foreach (preg_split('/\t|\s[-–—|•·@]\s|\s*\|\s*|\s(?:chez|at|لدى)\s/u', $line) as $piece) {
                $piece = trim($piece, " \t,;:|-–—()");
                if ($piece !== '') {
                    $out[] = $piece;
                }
            }
        }
        // « Entreprise, Ville » ou « Poste, Entreprise »
        if (count($out) < 3 && $out) {
            $last = array_pop($out);
            if (mb_substr_count($last, ',') <= 2 && mb_strlen($last) < 90) {
                array_push($out, ...array_values(array_filter(array_map('trim', explode(',', $last)), static fn ($s) => $s !== '')));
            } else {
                $out[] = $last;
            }
        }

        return $out;
    }

    /** @return array{string, string, string, list<string>} Intitulé, lieu (entreprise ou école), ville, reste. */
    private function assign(array $pieces, string $keyword, ?string $placeWord): array
    {
        $first = $pieces[0] ?? '';
        $second = $pieces[1] ?? '';
        $is = static fn (string $pattern, string $s): bool => $s !== '' && (bool) preg_match($pattern, self::plain($s));
        $swap = $second !== '' && $is($keyword, $second) && ! $is($keyword, $first)
            || ($placeWord !== null && $is($placeWord, $first) && $second !== '' && ! $is($placeWord, $second));
        if ($swap) {
            [$first, $second] = [$second, $first];
        } elseif ($second === '' && $placeWord !== null && $is($placeWord, $first) && ! $is($keyword, $first)) {
            [$first, $second] = ['', $first];
        }

        $city = '';
        $rest = array_slice($pieces, 2);
        if ($rest && mb_strlen($rest[0]) < 40 && ! preg_match('/\d/', $rest[0]) && ! $is($keyword, $rest[0])) {
            $city = array_shift($rest);
        }

        return [$first, $second, $city, $rest];
    }

    /** Réalisations : une puce ouvre une ligne, une ligne sans puce prolonge la précédente. */
    private function bullets(array $lines): array
    {
        $dotted = (bool) array_filter($lines, static fn ($l) => str_starts_with($l, '•'));
        $out    = [];
        foreach ($lines as $line) {
            $new  = str_starts_with($line, '•');
            $text = trim(preg_replace('/^•\s*/u', '', str_replace("\t", ' ', $line)));
            $last = $out ? $out[count($out) - 1] : '';
            if (! $new && $last !== '' && ($dotted || isset($this->wrapped[$line]) || preg_match('/^\p{Ll}/u', $text))) {
                $out[count($out) - 1] .= ' ' . $text;
            } elseif ($text !== '') {
                $out[] = $text;
            }
        }

        return $out;
    }

    private function skills(array $lines): array
    {
        $out = [];
        foreach ($this->bullets($lines) ? $lines : [] as $line) {
            $line = preg_replace('/^•\s*/u', '', $line);
            if (preg_match('/^([^:]{2,40})\s*:\s*(.+)$/u', $line, $m)) {
                $line = $m[2];
            }
            foreach (preg_split('/[,;|\t•،؛]+|\s\/\s/u', $line) as $skill) {
                $skill = trim($skill, " .:-–—");
                if ($skill === '' || preg_match('/^[\d%\s]+$/', $skill)) {
                    continue;
                }
                if (mb_strlen($skill) > 60) {
                    $this->unplaced[] = $skill;
                } else {
                    $out[] = $skill;
                }
            }
        }

        return array_values(array_unique($out));
    }

    private function languages(array $lines): array
    {
        $out = [];
        foreach ($lines as $line) {
            foreach (preg_split('/[,;|\t•،]+/u', $line) as $piece) {
                $piece = trim($piece, " .:-–—");
                if ($piece === '') {
                    continue;
                }
                if (preg_match('/^(?:ال)?(' . self::TONGUES . ')(?!\p{L})/u', self::plain($piece), $m)) {
                    $length = mb_strlen($m[0]);
                    $out[]  = ['name' => mb_substr($piece, 0, $length), 'level' => preg_replace('/^\((.*)\)$/u', '$1', trim(mb_substr($piece, $length), ' .:-–—/'))];
                } elseif ($out && $out[count($out) - 1]['level'] === '' && mb_strlen($piece) < 50) {
                    $out[count($out) - 1]['level'] = preg_replace('/^\((.*)\)$/u', '$1', $piece);
                } else {
                    $this->unplaced[] = $piece;
                }
            }
        }

        return $out;
    }

    private function certifications(array $lines): array
    {
        $out = [];
        foreach ($this->bullets($lines) as $line) {
            $year = preg_match('/(?:19|20)\d{2}/', $line, $m) ? $m[0] : '';
            $name = trim(preg_replace('/\(?\b(?:\d{1,2}\/)?(?:19|20)\d{2}\b\)?/', '', $line), " ,;:|-–—()");
            $parts = array_values(array_filter(preg_split('/\s[-–—|]\s|\s*\|\s*|,\s/u', $name, 2), static fn ($s) => trim($s) !== ''));
            if ($parts) {
                $out[] = ['name' => trim($parts[0]), 'org' => trim($parts[1] ?? '', " ,;:|-–—()"), 'year' => $year];
            }
        }

        return $out;
    }

    private function language(array $lines): string
    {
        $text = self::plain(implode(' ', $lines));
        if (preg_match_all('/\p{Arabic}/u', $text) > preg_match_all('/[a-z]/', $text)) {
            return 'ar';
        }
        $count = static fn (string $words): int => (int) preg_match_all('/\b(?:' . $words . ')\b/u', $text);

        return $count('the|and|of|with|for|in|to|skills|work') > $count('le|la|les|de|des|et|du|en|pour|avec|competences') ? 'en' : 'fr';
    }
}
