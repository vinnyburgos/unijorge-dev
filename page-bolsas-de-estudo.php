<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Bolsas de estudo ?>
<?php
  $groupTabProuni = get_field('aba_prouni');
  $listPagesConvenants = $groupTabProuni['bloco_bolsa_de_estudo_e_convenios'];
  $groupTheBestEntryWays = $groupTabProuni['bloco_escolha_melhor_forma_de_ingressar'];
  $listPagesTheBestEntryWays = $groupTheBestEntryWays['link_das_paginas'];
  $titleTheBestEntryWays = $groupTheBestEntryWays['titulo'];
?>
<main class="page page--template">

  <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'scholarship', null); ?>
  <?php get_template_part('discount', 'cta', array('list-pages' => $listPagesConvenants));?>
  <?php get_template_part('admission', 'forms', array('title' => $titleTheBestEntryWays, 'list-pages' => $listPagesTheBestEntryWays)); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
  </main>
  <?php get_footer(); ?>