<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Home 
?>

<div class="main-slider__wrapper">
  <?php include 'slider.php'; ?>
</div>
<?php include 'stats.php'; ?>

<?php get_template_part('template-part/pages/home/most', 'popular-courses', null); ?>

<?php include 'tradition.php'; ?>
<?php include 'campus.php'; ?>
<?php include 'registration.php'; ?>
<?php include 'simulation.php'; ?>

<?php get_template_part('template-part/sections/sections', 'depoiments', null); ?>
<?php get_template_part('template-part/pages/home/events', null); ?>
<?php get_template_part('template-part/pages/home/our', 'network', null); ?>

<?php include 'doubts.php'; ?>

<?php include 'modais.php'; ?>

<?php get_footer(); ?>