<?php

defined('ABSPATH') || exit;
$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['title'] ?? ''));
$text    = trim((string) ($section['text'] ?? ''));
$link    = is_array($section['link'] ?? null) ? $section['link'] : null;
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-cta">
    <div class="institutional-container institutional-cta__inner">
        <div class="institutional-cta__content">
            <?php if ($title !== '') : ?>
                <h2 class="institutional-section__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($text !== '') : ?>
                <p class="institutional-cta__text"><?php echo esc_html($text); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($link && !empty($link['url']) && !empty($link['title'])) : ?>
            <a class="institutional-button" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                <?php echo esc_html($link['title']); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
