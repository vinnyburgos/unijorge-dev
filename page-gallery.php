<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Galeria ?>

<main class="page page--gallery">
  <?php include 'gallery.php'; ?>
  <?php include 'doubts.php'; ?>
  <?php //include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
