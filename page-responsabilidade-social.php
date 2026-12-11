<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Responsabilidade Social ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/template/template', 'social-responsability', null); ?>
  <!-- include 'doubts.php'; -->
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>

<style>
.template-wisiwig p {
    left: 0;
}
</style>