<?php
  $groupAboutWhy = get_field('aba_-_porque_a_uj');
  $differentialList = $groupAboutWhy['diferenciais'];
?>
<div class="about-accordion">
  <h3 class="about-accordion__title">Veja a seguir alguns dos nossos diferenciais:</h3>
  <?php foreach($differentialList as $differentialItem) : ?>
  <?php
    $titleDifferential = $differentialItem['titulo'];
    $descriptionDifferential = $differentialItem['descricao'];
    $linkDifferential = $differentialItem['link'];
  ?>
  <div class="about-accordion__item">
    <p class="item__header"><?php echo $titleDifferential;?></p>
    <h4 style="display: none;"><?php echo $titleDifferential;?></h4>

    <div class="item__content">
      <p class="about-accordion__text">
        <?php echo $descriptionDifferential;?>
      </p>

      <a href="<?php echo $linkDifferential;?>" class="about-accordion__link">Conferir</a>

    </div>
  </div>
  <?php endforeach; ?>
</div>
