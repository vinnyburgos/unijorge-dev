<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Lista ?>

<main class="page page--lista">
  <?php get_template_part('template-part/pages/list-course/list-course', 'intro', null); ?>
  <?php // include 'intro.php'; ?>
  <?php include 'courses.php'; ?>
  <?php get_template_part('template-part/pages/list-course/list-course', 'cta-tests', null); ?>
  <?php // include 'cta-tests.php'; ?>
  <?php get_template_part('template-part/pages/list-course/list-course', 'facilities', null); ?>
  <?php // include 'facilities.php'; ?>
  <?php get_template_part('template-part/sections/sections', 'campus-diff', null); ?>
  <?php get_template_part('template-part/sections/sections', 'depoiments', null); ?>
  <?php // include 'campus-diff.php'; ?>
  <!-- include 'depoiments-diff.php'; -->
  <!-- include 'doubts.php'; -->
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
  </div>
  <?php get_footer(); ?>