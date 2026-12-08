<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Evento ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/event/event', 'internal', null); ?>

  <?php
    $relatedEvents = get_field('eventos_relacionados', get_post()->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php // include 'events-cta.php'; ?>
  <!-- <?php include 'news-cta.php'; ?> -->
  <?php
    $listCourseSuggestions = get_field('sugestoes_de_curso', get_post()->ID);
  ?>
  <?php
    $relatedNews = get_field('noticias_relacionadas');
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews)); ?>
  <?php if($listCourseSuggestions) : ?>
  <?php get_template_part('components/course', 'suggestions', array('listCourse' => $listCourseSuggestions)); ?>
  <?php endif;?>
  <?php include 'doubts.php'; ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
  </div>
  <?php get_footer(); ?>
