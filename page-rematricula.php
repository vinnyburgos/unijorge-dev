<?php include 'header-students.php' ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Rematrícula ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/template/template', 'rematricula', null); ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
