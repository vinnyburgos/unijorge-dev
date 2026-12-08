<?php include 'header-students.php' ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Sala de Imprensa ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/template/template', 'sala-imprensa', null); ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
