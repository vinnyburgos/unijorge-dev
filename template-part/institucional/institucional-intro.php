<?php
defined('ABSPATH') || exit;

$intro = trim((string) get_field('institutional_intro'));
?>

<header class="institutional-intro institutional-section institutional-section--brand">
    <div class="institutional-intro__container">
        <h1 class="institutional-intro__title">
            <?php the_title(); ?>
        </h1>

        <?php if ($intro !== '') : ?>
            <div class="institutional-intro__text">
                <?php echo wpautop(esc_html($intro)); ?>
            </div>
        <?php endif; ?>
    </div>
</header>
