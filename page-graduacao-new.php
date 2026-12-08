<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Graduação - New ?>

<main class="page page--graduacao" style="padding-top: 60px;">

  <?php get_template_part('template-part/pages/graduation/graduation', 'header'); ?>
  <?php get_template_part('template-part/pages/graduation/graduation', 'types'); ?>
  <?php get_template_part('template-part/pages/graduation/graduation', 'benefits'); ?>

  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
