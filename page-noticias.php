<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Notícias ?>
<?php
  $dataPageListNotices = get_post();
?>
<main class="page page--noticias">
  <?php include 'news-list.php'; ?>
  <?php include 'events-cta.php'; ?>
  <?php
    $relatedEvents = get_field('eventos_relacionados', $dataPageListNotices->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php // include 'blog-cta.php'; ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
