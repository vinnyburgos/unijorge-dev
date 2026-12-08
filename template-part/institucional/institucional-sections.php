<?php
defined('ABSPATH') || exit;

$sections = get_field('institutional_sections');

if (!is_array($sections) || !$sections) {
    return;
}

$rendered_index = 0;

foreach ($sections as $section) {
    $layout = $section['acf_fc_layout'] ?? '';
    $is_valid = false;

    switch ($layout) {
        case 'text_full':
            $is_valid = !empty(trim((string) ($section['section_title'] ?? '')))
                || !empty(trim(wp_strip_all_tags((string) ($section['section_content'] ?? ''))));
            break;

        case 'media_text':
            $media_type = $section['media_type'] ?? 'image';
            $has_media = $media_type === 'video'
                ? !empty($section['video_url'])
                : !empty($section['image']);
            $has_text = !empty(trim((string) ($section['title'] ?? '')))
                || !empty(trim(wp_strip_all_tags((string) ($section['content'] ?? ''))));
            $is_valid = $has_media && $has_text;
            break;

        case 'cta':
            $link = $section['cta_button_link'] ?? [];
            $is_valid = !empty(trim((string) ($section['cta_title'] ?? '')))
                && !empty($link['url'])
                && !empty($link['title']);
            break;
    }

    if (!$is_valid) {
        continue;
    }

    $theme = $rendered_index % 2 === 0 ? 'light' : 'brand';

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
