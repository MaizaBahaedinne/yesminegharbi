<?php

namespace App\Libraries;

/**
 * Transforme le texte d'un guide en HTML. Tout le texte est échappé : seules les balises produites ici sortent.
 *
 *   ## Titre, ### Sous-titre, - liste, 1. étapes, > encadré, **gras**, [texte](lien)
 *   ```            bloc à copier (un intitulé peut suivre les accents)
 *   ? Question     réponse dépliable, jusqu'à la question ou au titre suivant
 *   - [ ] Texte (5)         case à cocher qui vaut 5 points
 *   ! 8 Texte               priorité affichée si la section vaut moins de 8 points
 *   = 0-50 | Titre | Texte  résultat affiché pour un total de 0 à 50
 */
class GuideText
{
    private array $toc = [];
    private array $results = [];
    private int $total = 0;

    /** @return array{html: string, toc: array<string, string>} */
    public static function render(string $text): array
    {
        $guide = new self();
        $html  = $guide->blocks(preg_split('/\R/u', trim($text)) ?: []);

        return ['html' => $html . $guide->score(), 'toc' => $guide->toc];
    }

    /** Lit un fichier de guide : en-tête « clé: valeur », ligne « --- », puis le texte. */
    public static function fromFile(string $path): array
    {
        [$head, $body] = explode("\n---\n", str_replace("\r\n", "\n", (string) file_get_contents($path)), 2);
        $data = ['statut' => 'publie'];
        foreach (explode("\n", trim($head)) as $line) {
            [$key, $value] = explode(':', $line, 2);
            $data[trim($key)] = trim($value);
        }
        preg_match('/^(\d+)-(.+)\.md$/', basename($path), $name);

        return $data + ['langue' => basename(dirname($path)), 'ordre' => (int) $name[1], 'slug' => $name[2], 'contenu' => trim($body)];
    }

    /**
     * Traduit le texte ligne par ligne en gardant la mise en forme. Les blocs à copier et les adresses ne changent pas.
     *
     * @param callable(list<string>): ?list<string> $translate
     */
    public static function translate(string $text, callable $translate): ?string
    {
        $parts = [];
        $texts = [];
        $code  = false;
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $fence = str_starts_with(trim($line), '```');
            if ($fence || $code || trim($line) === '') {
                $code = $fence ? ! $code : $code;
                $parts[] = [$line . "\n", false];
                continue;
            }
            preg_match('/^(#{2,3} |- \[ \] |[-•] |\d+\. |> ?|\? |! \d+ |= \d+-\d+ \| )?(.*?)( \(\d+\))?$/u', trim($line), $m);
            $parts[] = [$m[1], false];
            foreach (preg_split('/(\]\([^)\s]+\)|\[|\*\*| \| )/u', $m[2], -1, PREG_SPLIT_DELIM_CAPTURE) as $i => $piece) {
                $words = $i % 2 === 0 && preg_match('/\p{L}/u', $piece) === 1;
                if (! $words) {
                    $parts[] = [$piece, false];
                    continue;
                }
                preg_match('/^(\s*)(.*?)(\s*)$/us', $piece, $w);
                array_push($parts, [$w[1], false], [count($texts), true], [$w[3], false]);
                $texts[] = $w[2];
            }
            $parts[] = [($m[3] ?? '') . "\n", false];
        }

        $done = $texts === [] ? [] : $translate($texts);
        if ($done === null) {
            return null;
        }

        return trim(implode('', array_map(static fn (array $part): string => $part[1] ? trim($done[$part[0]]) : $part[0], $parts)));
    }

    private function blocks(array $lines): string
    {
        $html = '';
        $open = false; // une réponse dépliable est ouverte
        for ($i = 0, $n = count($lines); $i < $n; $i++) {
            $line = trim($lines[$i]);
            if ($line === '') {
                continue;
            }

            if (str_starts_with($line, '```')) {
                $code = [];
                while (++$i < $n && ! str_starts_with(trim($lines[$i]), '```')) {
                    $code[] = rtrim($lines[$i]);
                }
                $html .= $this->copyBlock(trim($line, '` '), implode("\n", $code));
            } elseif (preg_match('/^(##|###)\s+(.+)$/u', $line, $m)) {
                if ($open) {
                    $html .= '</div></details>';
                    $open = false;
                }
                if ($m[1] === '##') {
                    $id = 'partie-' . (count($this->toc) + 1);
                    $this->toc[$id] = str_replace('**', '', $m[2]);
                    $html .= '<h2 id="' . $id . '">' . $this->inline($m[2]) . '</h2>';
                } else {
                    $html .= '<h3>' . $this->inline($m[2]) . '</h3>';
                }
            } elseif (preg_match('/^\?\s+(.+)$/u', $line, $m)) {
                $html .= ($open ? '</div></details>' : '') . '<details class="g-question"><summary>' . $this->inline($m[1]) . '</summary><div>';
                $open = true;
            } elseif (preg_match('/^- \[ \]/', $line)) {
                $html .= $this->checks($this->take($lines, $i, '/^(?:- \[ \]|!)\s*(.+)$/u', true));
            } elseif (preg_match('/^=\s*(\d+)-(\d+)\s*\|([^|]+)\|(.+)$/u', $line, $m)) {
                $this->results[] = [(int) $m[1], (int) $m[2], trim($m[3]), trim($m[4])];
            } elseif (preg_match('/^[-•]\s/u', $line)) {
                $html .= $this->list('ul', $this->take($lines, $i, '/^[-•]\s+(?!\[ \])(.+)$/u'));
            } elseif (preg_match('/^\d+\.\s/', $line)) {
                $html .= $this->list('ol', $this->take($lines, $i, '/^\d+\.\s+(.+)$/u'));
            } elseif (str_starts_with($line, '>')) {
                $html .= '<blockquote>' . implode('', array_map(fn (string $l): string => '<p>' . $this->inline($l) . '</p>', $this->take($lines, $i, '/^>\s*(.+)$/u'))) . '</blockquote>';
            } elseif (preg_match('/^\[[^\]]+\]\([^)\s]+\)$/u', $line)) {
                $html .= '<p>' . str_replace('<a ', '<a class="btn-primary" ', $this->inline($line)) . '</p>';
            } else {
                $html .= '<p>' . $this->inline($line) . '</p>';
            }
        }

        return $html . ($open ? '</div></details>' : '');
    }

    /** Lignes consécutives qui suivent le motif ; $i avance jusqu'à la dernière. */
    private function take(array $lines, int &$i, string $pattern, bool $whole = false): array
    {
        $found = [];
        while (isset($lines[$i]) && preg_match($pattern, trim($lines[$i]), $m)) {
            $found[] = $whole ? $m[0] : $m[1];
            $i++;
        }
        $i--;

        return $found;
    }

    private function list(string $tag, array $items): string
    {
        return "<{$tag}>" . implode('', array_map(fn (string $item): string => '<li>' . $this->inline($item) . '</li>', $items)) . "</{$tag}>";
    }

    private function copyBlock(string $label, string $code): string
    {
        return '<figure class="g-copy"><figcaption><span>' . esc($label !== '' ? $label : lang('Guides.prompt')) . '</span>'
            . '<button type="button" data-copy data-done="' . esc(lang('Guides.copied')) . '">' . esc(lang('Guides.copy')) . '</button></figcaption>'
            . '<pre dir="auto" tabindex="0">' . esc($code) . '</pre></figure>';
    }

    private function checks(array $lines): string
    {
        $html = '';
        $warning = '';
        $max = 0;
        foreach ($lines as $line) {
            if (preg_match('/^!\s*(\d+)\s+(.+)$/u', $line, $m)) {
                $warning = ' data-min="' . $m[1] . '" data-warning="' . esc($m[2]) . '"';
            } elseif (preg_match('/^- \[ \]\s*(.+?)\s*\((\d+)\)$/u', $line, $m)) {
                $max += (int) $m[2];
                $html .= '<label><input type="checkbox" value="' . $m[2] . '"><span>' . $this->inline($m[1]) . '</span><small>' . $m[2] . '&nbsp;' . esc(lang('Guides.points')) . '</small></label>';
            }
        }
        $this->total += $max;

        return '<div class="g-checks"' . $warning . ' data-title="' . esc((string) end($this->toc)) . '">' . $html . '</div>';
    }

    private function score(): string
    {
        if ($this->total === 0) {
            return '';
        }

        return '<div class="g-result" tabindex="-1" hidden data-results="' . esc(json_encode($this->results, JSON_UNESCAPED_UNICODE)) . '">'
            . '<h2></h2><p></p><div hidden><h3>' . esc(lang('Guides.priorities')) . '</h3><ul></ul></div></div>'
            . '<div class="g-score" hidden><span>' . esc(lang('Guides.score')) . ' <strong dir="ltr"><output>0</output> / ' . $this->total . '</strong></span>'
            . '<button type="button" class="btn-primary">' . esc(lang('Guides.see_result')) . '</button></div>';
    }

    private function inline(string $text): string
    {
        $html = preg_replace('/(?<=«) | (?=[:;?!»])/u', "\u{A0}", esc($text));
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html);

        return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', static function (array $m): string {
            $url = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('~^/(?!/)~', $url)) {
                return '<a href="' . esc(site_url(ltrim($url, '/'))) . '">' . $m[1] . '</a>';
            }

            return preg_match('~^https?://~i', $url) ? '<a href="' . esc($url) . '" target="_blank" rel="noopener">' . $m[1] . '</a>' : $m[1];
        }, $html);
    }
}
