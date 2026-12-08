<?php
$parentAllFiedlsSectionDoubt = get_field('secao_ficou_em_duvidas');
?>
<section data-no-course class="cta-tests cta-tests--no-course cta-tests--no-course--disable">
  <div class="cta-tests__texts">
    <p class="cta-tests__title">Não há cursos disponíveis para os filtros selecionados.</p>
    <p class="cta-tests__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_descritivo_da_secao'];?></p>
  </div>

  <div class="cta-tests__boxes">
    <a href="<?php echo $parentAllFiedlsSectionDoubt['link_do_primeiro_card'];?>" class="cta-tests__box">
      <p class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_primeiro_card'];?></p>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_primeiro_card'];?></p>
    </a>

    <a href="<?php echo $parentAllFiedlsSectionDoubt['link_do_segundo_card'];?>" class="cta-tests__box">
      <p class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_segundo_card'];?></p>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_segundo_card'];?></p>
    </a>
  </div>
</section>
<section class="cta-tests">
  <div class="cta-tests__texts">
    <p class="cta-tests__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_da_secao'];?></p>
    <p class="cta-tests__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_descritivo_da_secao'];?></p>
  </div>

  <div class="cta-tests__boxes">
    <a href="<?php echo $parentAllFiedlsSectionDoubt['link_do_primeiro_card'];?>" class="cta-tests__box">
      <p class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_primeiro_card'];?></p>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_primeiro_card'];?></p>
    </a>

    <a href="<?php echo $parentAllFiedlsSectionDoubt['link_do_segundo_card'];?>" class="cta-tests__box">
      <p class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_segundo_card'];?></p>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_segundo_card'];?></p>
    </a>
  </div>
</section>