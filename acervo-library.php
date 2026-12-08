<?php
  $groupAcervo = get_field("acervo");
  $titleAcervo = $groupAcervo['titulo'];
  $descriptionAcervo = $groupAcervo['descricao'];
  $btnTextoAcervo = $groupAcervo['texto_do_botao'];
  $btnUrlAcervo = $groupAcervo['url_do_botao'];
?>

<section class="acervo">
  <h1 class="acervo__title">
    <?php echo $titleAcervo; ?>
  </h1>

  <div class="acervo__body" data-hide-text>
    <p class="acervo__description">
      <?php echo $descriptionAcervo; ?>
    </p>

    <span id="acervo" class="read-more mobile-only" data-show-text>Leia mais +</span>
  </div>

  <a href="<?php echo $btnUrlAcervo; ?>" class="acervo__btn">
    <?php echo $btnTextoAcervo; ?>
  </a>
</section>


