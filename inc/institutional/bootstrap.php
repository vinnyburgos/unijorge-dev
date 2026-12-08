<?php

defined('ABSPATH') || exit;

require_once __DIR__ . '/helpers.php';

function uj_institutional_enqueue_style(string $handle, string $relative_path, array $deps = []): void
{
    wp_enqueue_style(
        $handle,
        get_template_directory_uri() . $relative_path,
        $deps,
        uj_institutional_asset_version($relative_path)
    );
}

function uj_institutional_enqueue_script(string $handle, string $relative_path, array $deps = []): void
{
    wp_enqueue_script(
        $handle,
        get_template_directory_uri() . $relative_path,
        $deps,
        uj_institutional_asset_version($relative_path),
        true
    );
}

function uj_institutional_bootstrap(): void
{
    uj_institutional_enqueue_style(
        'uj-institutional-base',
        '/dist/css/templates/institutional.css'
    );

    uj_institutional_enqueue_style(
        'uj-institutional-hero',
        '/dist/css/components/institutional/hero.css',
        ['uj-institutional-base']
    );

    uj_institutional_enqueue_style(
        'uj-institutional-intro',
        '/dist/css/components/institutional/intro.css',
        ['uj-institutional-base']
    );

    uj_institutional_enqueue_style(
        'uj-institutional-navigation',
        '/dist/css/components/institutional/navigation.css',
        ['uj-institutional-base']
    );

    $banners = uj_institutional_get_banners();
    if (count($banners) > 1) {
        uj_institutional_enqueue_script(
            'uj-institutional-carousel',
            '/dist/js/components/institutional/carousel.js'
        );
    }

    $layouts = uj_institutional_get_layouts_in_use();

    $component_assets = [
        'rich_text'     => 'rich-text',
        'media_text'    => 'media-text',
        'accordion'     => 'accordion',
        'link_grid'     => 'link-grid',
        'principles'    => 'principles',
        'cta'           => 'cta',
        'people_groups'           => 'people-groups',
        'institutional_highlight' => 'institutional-highlight',
    ];

    foreach ($layouts as $layout) {
        if (!isset($component_assets[$layout])) {
            continue;
        }

        $slug = $component_assets[$layout];
        uj_institutional_enqueue_style(
            'uj-institutional-' . $slug,
            '/dist/css/components/institutional/' . $slug . '.css',
            ['uj-institutional-base']
        );
    }

    if (in_array('accordion', $layouts, true)) {
        uj_institutional_enqueue_script(
            'uj-institutional-accordion',
            '/dist/js/components/institutional/accordion.js'
        );
    }

    if (in_array('principles', $layouts, true)) {
        uj_institutional_enqueue_script(
            'uj-institutional-principles',
            '/dist/js/components/institutional/principles.js'
        );
    }
}
