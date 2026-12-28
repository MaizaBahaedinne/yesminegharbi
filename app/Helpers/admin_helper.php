<?php

/** Briques HTML communes aux écrans d'administration. */

function admin_icon(string $name): string
{
    return view('partials/icon', ['name' => $name]);
}

/** Titre de page. $back = [url, libellé] ; $actions = HTML des boutons. */
function admin_head(string $title, string $sub = '', string $actions = '', array $back = []): string
{
    return '<header class="a-head"><div>'
        . ($back ? '<a class="a-back" href="' . esc($back[0]) . '">' . esc($back[1]) . '</a>' : '')
        . '<h1>' . esc($title) . '</h1>'
        . ($sub !== '' ? '<p>' . esc($sub) . '</p>' : '')
        . '</div>' . ($actions !== '' ? '<div class="a-actions">' . $actions . '</div>' : '') . '</header>';
}

function admin_link(string $url, string $label, string $class = '', bool $newTab = false): string
{
    return '<a class="a-btn ' . $class . '" href="' . esc($url) . '"' . ($newTab ? ' target="_blank" rel="noopener"' : '') . '>' . esc($label) . '</a>';
}

/** Bouton envoyé en POST (suppression, activation…), avec confirmation facultative. */
function admin_post(string $url, string $label, string $confirm = '', string $class = 'a-btn-quiet'): string
{
    return '<form action="' . esc($url) . '" method="post"' . ($confirm !== '' ? ' data-confirm="' . esc($confirm) . '"' : '') . '>'
        . csrf_field() . '<button type="submit" class="a-btn ' . $class . '">' . esc($label) . '</button></form>';
}

function admin_attributes(array $attributes): string
{
    $html = '';
    foreach ($attributes as $name => $value) {
        if ($value === false || $value === null) {
            continue;
        }
        $html .= ' ' . $name . ($value === true ? '' : '="' . esc((string) $value) . '"');
    }

    return $html;
}

/** Champ texte, ou zone de texte dès que « rows » est donné. « help » = aide sous le champ. */
function admin_field(string $name, string $label, $value = '', array $attributes = []): string
{
    static $count = 0;
    $id   = $attributes['id'] ?? 'f-' . $name . '-' . ++$count;
    $help = $attributes['help'] ?? '';
    unset($attributes['id'], $attributes['help']);
    $attributes = ['id' => $id, 'name' => $name] + $attributes + ($help !== '' ? ['aria-describedby' => $id . '-help'] : []);

    if (isset($attributes['rows'])) {
        $control = '<textarea' . admin_attributes($attributes) . '>' . esc((string) $value) . '</textarea>';
    } else {
        $attributes += ['type' => 'text'];
        if ($attributes['type'] !== 'file') {
            $attributes += ['value' => (string) $value];
        }
        $control = '<input' . admin_attributes($attributes) . '>';
    }

    return '<div class="a-field"><label for="' . $id . '">' . esc($label) . (empty($attributes['required']) ? '' : ' <span aria-hidden="true">*</span>') . '</label>'
        . $control . ($help !== '' ? '<small id="' . $id . '-help">' . esc($help) . '</small>' : '') . '</div>';
}

function admin_select(string $name, string $label, array $options, $current = '', array $attributes = []): string
{
    static $count = 0;
    $id   = $attributes['id'] ?? 's-' . $name . '-' . ++$count;
    unset($attributes['id']);
    $html = '';
    foreach ($options as $value => $text) {
        $html .= '<option value="' . esc((string) $value) . '"' . ((string) $current === (string) $value ? ' selected' : '') . '>' . esc($text) . '</option>';
    }

    return '<div class="a-field"><label for="' . $id . '">' . esc($label) . '</label><select' . admin_attributes(['id' => $id, 'name' => $name] + $attributes) . '>' . $html . '</select></div>';
}

function admin_check(string $name, string $label, bool $checked, string $help = '', string $value = '1'): string
{
    return '<label class="a-check"><input type="checkbox" name="' . esc($name) . '" value="' . esc($value) . '"' . ($checked ? ' checked' : '') . '><span>' . esc($label)
        . ($help !== '' ? '<small>' . esc($help) . '</small>' : '') . '</span></label>';
}

function admin_badge(string $label, string $tone = ''): string
{
    return '<span class="a-badge' . ($tone !== '' ? ' is-' . $tone : '') . '">' . esc($label) . '</span>';
}

function admin_empty(string $title, string $text, string $action = ''): string
{
    return '<div class="a-empty"><h2>' . esc($title) . '</h2><p>' . esc($text) . '</p>' . $action . '</div>';
}

function admin_search(string $label): string
{
    return '<input type="search" class="a-search" placeholder="' . esc($label) . '" aria-label="' . esc($label) . '">';
}

function admin_date(?string $date, string $format = 'd/m/Y'): string
{
    return empty($date) ? '—' : date($format, strtotime($date));
}

function admin_price($price, string $zero = 'Gratuit'): string
{
    return (float) $price > 0 ? number_format((float) $price, 0, ',', ' ') . ' TND' : $zero;
}
