<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Turmas confirmadas presencial ?>

<main class="page page--turmas-confirmadas-presencial">
  <?php get_template_part('template-part/pages/turmas-confirmadas/turmas-confirmadas-presencial', 'turmas-confirmadas-presencial', null); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>