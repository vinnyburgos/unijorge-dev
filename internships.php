<?php
  $groupSectionLeverageCarrers = get_field('secao_alavancar_carreiras');
  $titleSection = $groupSectionLeverageCarrers['titulo'];
  $descriptionSection = $groupSectionLeverageCarrers['descricao'];
  $formsLeverageCarrer = $groupSectionLeverageCarrers['formas_de_alavancagem'];
  $numberFormsLeverageCarrer = count($formsLeverageCarrer ?? $formsLeverageCarrer);
?>
<section class="internships">
  <div class="internships__wrapper">
    <h1 class="internships__title"><?php echo $titleSection;?></h1>

    <p class="internships__text">
      <?php echo $descriptionSection;?>
    </p>
    <div class="internships__list <?php echo $numberFormsLeverageCarrer > 2 ? 'swiper' : ''; ?>">
      <?php if($numberFormsLeverageCarrer > 2) : ?>
      <div class="swiper-wrapper">
        <?php endif; ?>
        <?php foreach($formsLeverageCarrer as $formLeverageCarrerItem) : ?>
        <?php
          $formLeverageCarrerItemLink = $formLeverageCarrerItem['link'];
          $formLeverageCarrerItemTitle = $formLeverageCarrerItem['titulo'];
          $formLeverageCarrerItemImageUrl = $formLeverageCarrerItem['imagem']['url'];
        ?>
        <a href="<?php echo $formLeverageCarrerItemLink;?>"
          class="internships__item <?php echo $numberFormsLeverageCarrer > 2 ? 'swiper-slide' : ''; ?>">
          <img src="<?php echo $formLeverageCarrerItemImageUrl;?>" alt="<?php echo $formLeverageCarrerItemTitle;?>">
          <p><?php echo $formLeverageCarrerItemTitle;?></p>
        </a>
        <?php endforeach;?>
        <?php if($numberFormsLeverageCarrer > 2) : ?>
      </div>
      <div class="swiper-button-next"></div>
      <?php endif;?>
    </div>
  </div>
</section>