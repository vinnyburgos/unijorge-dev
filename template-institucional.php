<?php
/**
 * Template Name: Institucional - Página Básica
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="page page--institucional">
    <?php
    while (have_posts()) :
        the_post();

        get_template_part(
            'template-part/institucional/institucional-banner'
        );

        get_template_part(
            'template-part/institucional/institucional-intro'
        );
        ?>

        <section class="institutional-content institutional-section institutional-section--light">
            <div class="institutional-content__container">
                <?php the_content(); ?>
            </div>
        </section>

        <?php
    endwhile;
    ?>
</main>

<?php
get_footer();