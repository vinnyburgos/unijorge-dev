<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Campi ?>

<main class="page page--campi">
  <?php get_template_part('template-part/pages/campi-polo/campi', 'campis-polos'); ?>
  <!-- include 'facilities.php'; -->
  <?php get_template_part('template-part/pages/list-course/list-course', 'facilities'); ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>