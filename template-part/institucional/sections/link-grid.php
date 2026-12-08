<?php

defined('ABSPATH') || exit;
$section = $args['section'] ?? [];
$theme   = $args['theme'] ?? 'light';
$title   = trim((string) ($section['title'] ?? ''));
$pages   = is_array($section['pages'] ?? null) ? $section['pages'] : [];
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-link-grid">
    <div class="institutional-container">
        <?php if ($title !== '') : ?>
            <h2 class="institutional-section__title institutional-section__title--center"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <div class="institutional-link-grid__grid">
            <?php foreach ($pages as $page) : ?>
                <?php
                $page_id = is_object($page) ? (int) $page->ID : (int) $page;
                if (!$page_id) { continue; }
                ?>
                <a class="institutional-link-grid__item" href="<?php echo esc_url(get_permalink($page_id)); ?>">
                    <?php echo esc_html(get_the_title($page_id)); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
