<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Simulador de Desconto ?>

<main class="page page--simulator">
  <?php get_template_part('template-part/pages/simulator/simulator', 'simulator', null); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>