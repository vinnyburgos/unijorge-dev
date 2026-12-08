<?php

defined('ABSPATH') || exit;
$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['title'] ?? ''));
$items   = is_array($section['items'] ?? null) ? $section['items'] : [];
$extra   = (string) ($section['extra_content'] ?? '');
$section_id = 'institutional-principles-' . wp_unique_id();
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-principles">
    <div class="institutional-container">
        <?php if ($title !== '') : ?>
            <h2 class="institutional-section__title institutional-section__title--center"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <div class="institutional-principles__grid" data-institutional-principles>
            <?php foreach ($items as $index => $item) : ?>
                <?php
                $item_title = trim((string) ($item['title'] ?? ''));
                $content    = (string) ($item['content'] ?? '');
                if ($item_title === '' && $content === '') { continue; }

                $button_id = $section_id . '-button-' . $index;
                $panel_id  = $section_id . '-panel-' . $index;
                ?>
                <article class="institutional-principles__item">
                    <?php if ($item_title !== '') : ?>
                        <h3 class="institutional-principles__heading">
                            <button
                                id="<?php echo esc_attr($button_id); ?>"
                                class="institutional-principles__trigger"
                                type="button"
                                aria-expanded="true"
                                aria-controls="<?php echo esc_attr($panel_id); ?>"
                                data-principles-trigger
                            >
                                <span class="institutional-principles__title"><?php echo esc_html($item_title); ?></span>
                                <span class="institutional-principles__icon" aria-hidden="true"></span>
                            </button>
                        </h3>
                    <?php endif; ?>

                    <div
                        id="<?php echo esc_attr($panel_id); ?>"
                        class="institutional-principles__content"
                        role="region"
                        aria-labelledby="<?php echo esc_attr($button_id); ?>"
                        data-principles-panel
                    >
                        <?php echo wp_kses_post($content); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($extra !== '') : ?>
            <div class="institutional-prose institutional-principles__extra"><?php echo wp_kses_post($extra); ?></div>
        <?php endif; ?>
    </div>
</section>
