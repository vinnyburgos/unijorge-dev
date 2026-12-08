<?php
  $groupOrientation = get_field("orientacoes_gerais");
  $titleOrientation = $groupOrientation['titulo'];
  $listItem = $groupOrientation['lista_titulo_descricao'];
?>

<section class="orientation">
  <h1 class="orientation__title">
    <?php echo $titleOrientation; ?>
  </h1>
  <?php foreach($listItem as $itemOrientarion) : ?>
    <?php
      $descriptionOrientation = $itemOrientarion['descricao'];
    ?>
    <?php echo $descriptionOrientation; ?>
  <?php endforeach; ?>

</section>


