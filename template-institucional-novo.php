<?php
/**
 * Template Name: Institucional - Modular
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

require_once get_template_directory() . '/inc/institutional/bootstrap.php';
uj_institutional_bootstrap();

get_header();
?>
<main id="main-content" class="page page--institutional-v2">
    <?php
    while (have_posts()) :
        the_post();

        get_template_part('template-part/institucional/hero');
        get_template_part('template-part/institucional/intro');
        get_template_part('template-part/institucional/navigation');
        get_template_part('template-part/institucional/page-header');
        get_template_part('template-part/institucional/sections/renderer');
    endwhile;
    ?>
</main>
<?php get_footer(); ?>
