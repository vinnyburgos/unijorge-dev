<?php
  $groupInformatizacao = get_field("informatizacao");
  $titleInformatizacao = $groupInformatizacao['titulo'];
  $descriptionInformatizacao = $groupInformatizacao['descricao'];
  $btnTextoInformatizacao = $groupInformatizacao['texto_do_botao'];
  $btnUrlInformatizacao = $groupInformatizacao['url_do_botao'];
?>

<section class="informatizacao">
  <h1 class="informatizacao__title">
    <?php echo $titleInformatizacao; ?>
  </h1>

  <div class="informatizacao__body">
    <p class="informatizacao__description">
      <?php echo $descriptionInformatizacao; ?>
    </p>
  </div>

  <a href="<?php echo $btnUrlInformatizacao; ?>" class="informatizacao__btn">
    <?php echo $btnTextoInformatizacao; ?>
  </a>
</section>


