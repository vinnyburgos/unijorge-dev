<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Iniciação Cienfitica ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/template/template', 'cientific-initiation', null); ?>
  <!-- include 'doubts.php'; -->
  <?php include 'modais.php'; ?>
  </div>
  <?php get_footer(); ?>