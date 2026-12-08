<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Evento ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/event/event', 'internal', null); ?>
  <?php include 'events-cta.php'; ?>
  <?php include 'news-cta.php'; ?>
  <?php include 'blog-cta.php'; ?>
  <?php include 'course-suggestions.php'; ?>
  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
