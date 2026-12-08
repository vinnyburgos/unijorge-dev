<?php

defined('ABSPATH') || exit;

$sections = function_exists('get_field') ? get_field('institutional_sections') : [];

if (!$sections || !is_array($sections)) {
    return;
}

/*
 * O mockup aprovado nao trabalha com alternancia cega entre claro/azul.
 * Cada componente tem um papel visual proprio dentro do template.
 */
$layout_themes = [
    'rich_text'     => 'light',
    'media_text'    => 'brand',
    'accordion'     => 'light',
    'link_grid'     => 'brand',
    'principles'    => 'light',
    'cta'           => 'brand',
    'people_groups'           => 'light',
    'institutional_highlight' => 'light',
];

$rendered_index = 0;

foreach ($sections as $section) {
    if (!is_array($section) || !uj_institutional_section_has_content($section)) {
        continue;
    }

    $layout = $section['acf_fc_layout'] ?? '';
    if ($layout === '') {
        continue;
    }

    $theme = $layout_themes[$layout]
        ?? uj_institutional_section_theme($rendered_index);

    get_template_part(
        'template-part/institucional/sections/' . str_replace('_', '-', $layout),
        null,
        [
            'section' => $section,
            'theme'   => $theme,
            'index'   => $rendered_index,
        ]
    );

    $rendered_index++;
}
