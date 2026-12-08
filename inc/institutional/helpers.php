<?php

defined('ABSPATH') || exit;

function uj_institutional_settings_page_id(): int
{
    static $settings_id = null;

    if ($settings_id !== null) {
        return $settings_id;
    }

    $pages = get_posts([
        'post_type'              => 'page',
        'post_status'            => 'publish',
        'posts_per_page'         => 1,
        'fields'                 => 'ids',
        'meta_key'               => '_wp_page_template',
        'meta_value'             => 'template-institutional-settings.php',
        'orderby'                => 'ID',
        'order'                  => 'ASC',
        'no_found_rows'          => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
    ]);

    $settings_id = !empty($pages) ? (int) $pages[0] : 0;

    return $settings_id;
}

function uj_institutional_shared_field(string $field_name)
{
    $settings_id = uj_institutional_settings_page_id();

    if (!$settings_id || !function_exists('get_field')) {
        return null;
    }

    return get_field($field_name, $settings_id);
}

function uj_institutional_current_page_id(): int
{
    $page_id = get_queried_object_id();

    if ($page_id) {
        return (int) $page_id;
    }

    return get_the_ID() ? (int) get_the_ID() : 0;
}

function uj_institutional_page_field(string $field_name, $default = null)
{
    if (!function_exists('get_field')) {
        return $default;
    }

    $page_id = uj_institutional_current_page_id();
    if (!$page_id) {
        return $default;
    }

    $value = get_field($field_name, $page_id);

    return $value !== null ? $value : $default;
}

/**
 * Retorna os banners efetivos da pagina.
 *
 * Regra:
 * - por padrao usa os banners compartilhados;
 * - se a pagina selecionar banner proprio e houver pelo menos um item valido,
 *   usa o repeater da propria pagina;
 * - se o modo personalizado estiver vazio, faz fallback para o compartilhado.
 */
function uj_institutional_get_banners(): array
{
    $page_id = uj_institutional_current_page_id();
    $mode    = 'shared';

    if ($page_id && function_exists('get_field')) {
        $saved_mode = get_field('institutional_banner_mode', $page_id);
        if (is_string($saved_mode) && $saved_mode !== '') {
            $mode = $saved_mode;
        }
    }

    if ($mode === 'custom' && $page_id && function_exists('get_field')) {
        $custom_banners = get_field('institutional_page_banners', $page_id);

        if (is_array($custom_banners) && !empty($custom_banners)) {
            return $custom_banners;
        }
    }

    $shared_banners = uj_institutional_shared_field('institutional_banners');

    return is_array($shared_banners) ? $shared_banners : [];
}

/**
 * O titulo visual fica ativo por padrao, inclusive em paginas criadas antes
 * da inclusao deste campo. Quando desativado, o H1 continua no HTML apenas
 * para acessibilidade e estrutura semantica.
 */
function uj_institutional_should_show_page_title(): bool
{
    $page_id = uj_institutional_current_page_id();

    if (!$page_id || !function_exists('get_field')) {
        return true;
    }

    if (!metadata_exists('post', $page_id, 'institutional_show_page_title')) {
        return true;
    }

    return (bool) get_field('institutional_show_page_title', $page_id);
}

function uj_institutional_asset_version(string $relative_path): ?string
{
    $absolute_path = get_template_directory() . $relative_path;
    return file_exists($absolute_path) ? (string) filemtime($absolute_path) : null;
}

function uj_institutional_section_has_content(array $section): bool
{
    $layout = $section['acf_fc_layout'] ?? '';

    switch ($layout) {
        case 'rich_text':
            return trim((string) ($section['content'] ?? '')) !== '';

        case 'media_text':
            $has_text = trim((string) ($section['title'] ?? '')) !== ''
                || trim((string) ($section['content'] ?? '')) !== ''
                || trim((string) ($section['content_after'] ?? '')) !== '';
            $media_type = $section['media_type'] ?? 'image';
            $has_media = $media_type === 'video'
                ? !empty($section['video_url'])
                : !empty($section['image']);
            return $has_text || $has_media;

        case 'accordion':
            return !empty($section['items']) && is_array($section['items']);

        case 'link_grid':
            return !empty($section['pages']) && is_array($section['pages']);

        case 'principles':
            return !empty($section['items']) && is_array($section['items']);

        case 'cta':
            return trim((string) ($section['title'] ?? '')) !== ''
                || !empty($section['link']);

        case 'people_groups':
            $has_people = !empty($section['people']) && is_array($section['people']);
            $has_legacy_groups = !empty($section['groups']) && is_array($section['groups']);
            $has_intro = trim((string) ($section['title'] ?? '')) !== ''
                || trim((string) ($section['intro'] ?? '')) !== ''
                || !empty($section['image']);
            return $has_people || $has_legacy_groups || $has_intro;

        case 'institutional_highlight':
            return trim((string) ($section['title'] ?? '')) !== ''
                || trim((string) ($section['text'] ?? '')) !== ''
                || !empty($section['icon'])
                || !empty($section['link']);
    }

    return false;
}

function uj_institutional_section_theme(int $index): string
{
    return $index % 2 === 0 ? 'light' : 'brand';
}

function uj_institutional_get_layouts_in_use(): array
{
    $sections = function_exists('get_field') ? get_field('institutional_sections') : [];

    if (!$sections || !is_array($sections)) {
        return [];
    }

    $layouts = [];

    foreach ($sections as $section) {
        if (!is_array($section) || !uj_institutional_section_has_content($section)) {
            continue;
        }

        $layout = $section['acf_fc_layout'] ?? '';
        if ($layout !== '') {
            $layouts[] = $layout;
        }
    }

    return array_values(array_unique($layouts));
}
