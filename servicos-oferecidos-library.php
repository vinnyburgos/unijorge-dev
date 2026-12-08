<?php
  $groupServices = get_field("servicos_oferecidos");
  $titleServices = $groupServices['titulo'];
  $listItem = $groupServices['lista_subtitulo_descricao'];
?>

<section class="services">
  <h1 class="services__title">
    <?php echo $titleServices; ?>
  </h1>

  <?php foreach($listItem as $itemServices) : ?>
    <?php
      $subtitleServices = $itemServices['subtitulo'];
      $descriptionServices = $itemServices['descricao'];
    ?>
    <h2 class="services__subtitle">
      <?php echo $subtitleServices; ?>
    </h2>

    <div class="services__body" data-hide-text>
      <?php echo $descriptionServices; ?>

      <span class="read-more mobile-only" data-show-text>Leia mais +</span>
    </div>
  <?php endforeach; ?>

</section>


