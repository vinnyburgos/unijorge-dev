<?php
  $currentPage = get_post();
  $currentPageSlug = $currentPage->post_name;
  $listLinks = $args['list-pages'];
?>
<section class="discount-cta">
  <?php if(!($currentPageSlug === 'financiamento') && $currentPageSlug !== 'bolsa-de-estudos' || !($currentPageSlug === 'bolsa-de-estudos') && $currentPageSlug !== 'financiamento') : ?>
  <div>
    <p class="discount-cta__title">Simule e descubra<br /> o seu desconto</p>
    <h2 style="display: none;">Simule e descubra o seu desconto</h2>

    <a href="https://www.uva.edu.br/simulador-de-desconto/" target="_blank"
      class="discount-cta__button btn btn--newBlue">Quero simular agora</a>
  </div>
  <?php endif; ?>
  <div>
    <p class="discount-cta__text">Bolsas de estudo e convênios:</p>
    <?php if($listLinks) : ?>
    <?php foreach($listLinks as $listLinkItem) : ?>
    <?php
      $link = $listLinkItem['link'];
      $text = $listLinkItem['texto'];
    ?>
    <a href="<?php echo $link;?>" class="discount-cta__box"><?php echo $text;?></a>
    <?php endforeach;?>
    <?php endif;?>
    <?php if(!$listLinks) : ?>
    <a href="/financiamento" class="discount-cta__box">FIES</a>
    <a href="/financiamento?tipo=pravaler" class="discount-cta__box">PRAVALER</a>
    <a href="/bolsa-de-estudos" class="discount-cta__box">Prouni</a>
    <a href="/bolsa-de-estudos/?tipo=beneficios" class="discount-cta__box">Programa<br />de benefícios</a>
    <?php endif;?>
  </div>
</section>
