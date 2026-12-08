<?php
  $groupSectionTutorials = get_field('secao_tutoriais');
  $titleSection = $groupSectionTutorials['titulo'];
  $descriptionSection = $groupSectionTutorials['descricao'];
  $firstButtonText = $groupSectionTutorials['primeiro_botao']['texto'];
  $firstButtonLink = $groupSectionTutorials['primeiro_botao']['link'];
  $secondButtonText = $groupSectionTutorials['segundo_botao']['texto'];
  $secondButtonLink = $groupSectionTutorials['segundo_botao']['link'];
  $thirdButtonText = $groupSectionTutorials['terceiro_botao']['texto'];
  $thirdButtonLink = $groupSectionTutorials['terceiro_botao']['link'];
?>
<section class="tutorials">
  <div class="tutorials__wrapper">
    <h1 class="tutorials__title"><?php echo $titleSection;?></h1>
    <p class="tutorials__text">
      <?php echo $descriptionSection;?>
    </p>

    <div class="tutorials__links">
      <a href="<?php echo $firstButtonLink;?>" target="_blank"
        class="tutorials__link"><?php echo $firstButtonText;?></a>
      <a href="<?php echo $secondButtonLink;?>" target="_blank"
        class="tutorials__link"><?php echo $secondButtonText;?></a>
      <a href="<?php echo $thirdButtonLink;?>" target="_blank"
        class="tutorials__link"><?php echo $thirdButtonText;?></a>
    </div>
  </div>
</section>
