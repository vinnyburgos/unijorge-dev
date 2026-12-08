<?php

defined('ABSPATH') || exit;
$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['title'] ?? ''));
$items   = is_array($section['items'] ?? null) ? $section['items'] : [];
$section_id = 'institutional-accordion-' . wp_unique_id();
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-accordion">
    <div class="institutional-container">
        <div class="institutional-accordion__card">
            <?php if ($title !== '') : ?>
                <h2 class="institutional-section__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <div class="institutional-accordion__list" data-institutional-accordion>
                <?php foreach ($items as $index => $item) : ?>
                    <?php
                    $item_title = trim((string) ($item['title'] ?? ''));
                    $content    = (string) ($item['content'] ?? '');
                    $link       = is_array($item['link'] ?? null) ? $item['link'] : null;
                    if ($item_title === '' || $content === '') { continue; }
                    $button_id = $section_id . '-button-' . $index;
                    $panel_id  = $section_id . '-panel-' . $index;
                    ?>
                    <div class="institutional-accordion__item">
                        <h3 class="institutional-accordion__heading">
                            <button
                                id="<?php echo esc_attr($button_id); ?>"
                                class="institutional-accordion__trigger"
                                type="button"
                                aria-expanded="false"
                                aria-controls="<?php echo esc_attr($panel_id); ?>"
                                data-accordion-trigger
                            >
                                <span class="institutional-accordion__number"><?php echo esc_html((string) ($index + 1)); ?></span>
                                <span class="institutional-accordion__label"><?php echo esc_html($item_title); ?></span>
                                <span class="institutional-accordion__icon" aria-hidden="true"></span>
                            </button>
                        </h3>
                        <div
                            id="<?php echo esc_attr($panel_id); ?>"
                            class="institutional-accordion__panel"
                            role="region"
                            aria-labelledby="<?php echo esc_attr($button_id); ?>"
                            hidden
                        >
                            <div class="institutional-accordion__content">
                                <?php echo wp_kses_post($content); ?>
                                <?php if ($link && !empty($link['url']) && !empty($link['title'])) : ?>
                                    <p><a class="institutional-inline-link" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"><?php echo esc_html($link['title']); ?></a></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
