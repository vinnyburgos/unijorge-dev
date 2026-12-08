<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Atendimento ?>

<main class="page page--atendimento">
  <?php get_template_part('template-part/pages/attendance/attendance', 'attendance', null); ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
