<?php
  $currentPage = get_post();
  $currentPageSlug = $currentPage->post_name;
?>
<section class="discount-cta discount-cta--nopadding">
  <?php if($currentPageSlug !== 'financiamento' || $currentPageSlug !== 'bolsa-de-estudos') : ?>
  <div>
    <p class="discount-cta__title">Simule e descubra<br /> o seu desconto</p>
    <h2 style="display: none;">Simule e descubra o seu desconto</h2>

    <?php if($currentPageSlug === 'convenios') : ?>
    <a href="/simulador-de-desconto/" target="_blank"
      class="discount-cta__button btn btn--newBlue">Quero simular agora</a>
    <?php endif;?>
  </div>
  <?php endif; ?>

  <div>
    <?php
      $idPage = get_post();
      $contentBlockSimulatorAndDiscount = get_field('conteudo_bloco_simule_e_descubra_o_seu_desconto', $idPage);
      $pagesContentBlockSimulatorAndDiscount = $contentBlockSimulatorAndDiscount['paginas'];
    ?>
    <p class="discount-cta__text">Bolsas de estudo e convênios:</p>
    <?php if($pagesContentBlockSimulatorAndDiscount) : ?>
    <?php foreach($pagesContentBlockSimulatorAndDiscount as $pageItem) : ?>
    <?php
      $titlePage = $pageItem['titulo'];
      $linkPage = $pageItem['link'];
    ?>
    <a href="<?php echo $linkPage;?>" class="discount-cta__box"><?php echo $titlePage;?></a>
    <?php endforeach;?>
    <?php endif;?>
    <?php if(!$pagesContentBlockSimulatorAndDiscount) : ?>
    <a href="/financiamento?financingForm=fies" class="discount-cta__box">FIES</a>
    <a a href="/financiamento?tipo=pravaler" class="discount-cta__box">PRAVALER</a>
    <a href="/bolsa-de-estudos?bagStudy=prouni" class="discount-cta__box">Prouni</a>
    <a href="/bolsa-de-estudos/?tipo=beneficios" class="discount-cta__box">Programa<br />de benefícios</a>
    <?php endif;?>
  </div>
</section>
