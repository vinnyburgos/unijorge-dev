<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Convênios ?>
<?php
  $groupCompanysConvenants = get_field('conteudo_bloco_melhor_forma_de_ingressar');
  $listPagesTheBestEntryWays = $groupTheBestEntryWays['paginas'];
  $titleTheBestEntryWays = $groupTheBestEntryWays['titulo'];
?>
<main class="page page--template">
  <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'covenants', null); ?>
  <?php include 'discount-cta--nopadding.php'; ?>
  <?php get_template_part('admission', 'forms', array('title' => $titleTheBestEntryWays, 'list-pages' => $listPagesTheBestEntryWays)); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
  </main>
  <?php get_footer(); ?>