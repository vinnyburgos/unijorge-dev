<?php
defined('ABSPATH') || exit;

$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['section_title'] ?? ''));
$content = (string) ($section['section_content'] ?? '');
?>

<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-section--text">
    <div class="institutional-container institutional-prose">
        <?php if ($title !== '') : ?>
            <h2 class="institutional-section__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($content !== '') : ?>
            <div class="institutional-section__content">
                <?php echo wp_kses_post($content); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
