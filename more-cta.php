<?php
  $groupTabAboutWhy = get_field('aba_-_porque_a_uj');
  $groupAboutMore = $groupTabAboutWhy['saiba_mais_sobre_a_unijorge'];
  $titleAboutMore = $groupAboutMore['titulo'];
  $listPages = $groupAboutMore['paginas'];
?>
<div class="more-cta">
  <h2 class="more-cta__title"><?php echo $titleAboutMore;?></h2>
  <?php foreach($listPages as $pageItem) : ?>
  <?php
    $titlePage = $pageItem->post_title;
    $linkPage = get_permalink($pageItem->ID);
  ?>
  <a href="<?php echo $linkPage;?>" class="more-cta__box"><?php echo $titlePage;?></a>
  <?php endforeach;?>
<!--   <? //if(!$listPages) : ?>
  <a href="/acessibilidade" class="more-cta__box">acessibilidade</a>
  <a href="/responsabilidade-social" class="more-cta__box">responsa<br class="desktop-only" />bilidade<br /> social</a>
  <a href="/publicacoes" class="more-cta__box">Publicações</a>
  <a href="/alunos-diplomados" class="more-cta__box">Alunos<br />Diplomados</a>
  <a href="/taxa-de-servico" class="more-cta__box">taxa de<br />serviço</a>
  <a href="/politica-de-privacidade" class="more-cta__box">política de<br />privacidade</a>
  <a href="/codigo-de-etica" class="more-cta__box">Código<br />de ètica</a>
  <?php //endif;?> -->
</div>
