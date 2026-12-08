<?php
  $fieldPresential = $args['fieldsModality'];
  $differentialsList = $fieldPresential['diferenciais_do_curso'];
?>
<?php if($differentialsList) : ?>
<div class="differentials-list differentials-list--diff">
  <div class="differentials-list__wrapper">
    <p class="differentials-list__title">conheça os<br /> diferenciais<br /> do curso</p>

    <div class="differentials-list__content">
      <?php $count = 0; ?>
      <?php if($differentialsList) : ?>
      <?php foreach($differentialsList as $differentialItem) : ?>
      <div class="differentials-list__item">
        <p class="item__text"><?php echo $differentialItem['texto_do_diferencial'];?></p>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>

      <span class="differentials-list__more">Veja + diferenciais</span>
    </div>
  </div>
</div>
<?php endif;?>
