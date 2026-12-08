<?php
  $groupEspaco = get_field("espaco_fisico");
  $listItem = $groupEspaco['lista_titulo_descricao'];
?>

<section class="espaco">
  <?php foreach($listItem as $itemEsp) : ?>
    <?php
      $titleEspaco = $itemEsp['titulo'];
      $descriptionEspaco = $itemEsp['descricao'];
    ?>
    <h1 class="espaco__title">
      <?php echo $titleEspaco; ?>
    </h1>

    <div class="espaco__body" data-hide-text>
      <p class="espaco__description">
        <?php echo $descriptionEspaco; ?>
      </p>

      <span class="read-more mobile-only" data-show-text>Leia mais +</span>
    </div>
  <?php endforeach; ?>

</section>


