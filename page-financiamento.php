<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Financiamento ?>
<?php
  $uj_fin_loader = get_template_directory() . '/inc/financiamento-caixas-acf.php';
  if ( is_readable( $uj_fin_loader ) ) {
    require_once $uj_fin_loader;
  }
  $listPagesConvenants = get_field('bolsa_de_estudos_e_convenios');
  $groupTheBestEntryWays = get_field('bolsa_de_estudos_e_convenios');
  $listPagesTheBestEntryWays = is_array($groupTheBestEntryWays) ? ($groupTheBestEntryWays['paginas'] ?? array()) : array();
  $titleTheBestEntryWays = is_array($groupTheBestEntryWays) ? ($groupTheBestEntryWays['titulo'] ?? '') : '';
?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'finance', null); ?>
  <?php get_template_part('discount', 'cta', array('list-pages' => $listPagesConvenants));?>
  <?php get_template_part('admission', 'forms', array('title' => $titleTheBestEntryWays, 'list-pages' => $listPagesTheBestEntryWays)); ?>
  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
