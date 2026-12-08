<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Política de Privacidade ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/template/template', 'privacy-policy', null); ?>
  <!-- include 'doubts.php'; -->
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
