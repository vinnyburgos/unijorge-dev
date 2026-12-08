<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Financiamento ?>
<?php
  $listPagesConvenants = get_field('bolsa_de_estudos_e_convenios');
  $groupTheBestEntryWays = get_field('bolsa_de_estudos_e_convenios');
  $listPagesTheBestEntryWays = $groupTheBestEntryWays['paginas'];
  $titleTheBestEntryWays = $groupTheBestEntryWays['titulo'];
?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'finance', null); ?>
  <?php get_template_part('discount', 'cta', array('list-pages' => $listPagesConvenants));?>
  <?php get_template_part('admission', 'forms', array('title' => $titleTheBestEntryWays, 'list-pages' => $listPagesTheBestEntryWays)); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>