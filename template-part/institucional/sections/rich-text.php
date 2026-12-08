<?php

defined('ABSPATH') || exit;
$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['title'] ?? ''));
$content = (string) ($section['content'] ?? '');
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-rich-text">
    <div class="institutional-container institutional-prose">
        <?php if ($title !== '') : ?>
            <h2 class="institutional-section__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        <div class="institutional-rich-text__content">
            <?php echo wp_kses_post($content); ?>
        </div>
    </div>
</section>
