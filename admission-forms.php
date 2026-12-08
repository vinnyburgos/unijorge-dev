<?php
  $title = '';
  $listPages = '';
  if($args) {
    $title = $args['title'];
    $listPages = $args['list-pages'];
  }
?>
<section class="admission-forms">
  <?php if($title) : ?>
  <h2 class="admission-forms__title"><?php echo $title;?></h2>
  <?php endif;?>
  <?php if(!$title) : ?>
  <h2 class="admission-forms__title">Escolha a melhor forma de ingressar na UJ</h2>
  <?php endif;?>
  <?php if($listPages) : ?>
  <div class="admission-forms__items">
    <?php foreach($listPages as $listPageItem) : ?>
    <?php
      $titlePage = $listPageItem['titulo'];
      $linkPage = $listPageItem['link'];
      $descriptionPage = $listPageItem['descricao_do_link'];
    ?>
    <a href="<?php $linkPage;?>" class="admission-forms__item">
      <p class="item__title"><?php echo $titlePage;?></p>
      <p class="item__text"><?php echo $descriptionPage;?></p>
    </a>
    <?php endforeach;?>
  </div>
  <?php endif;?>
  <?php if(!$listPages) : ?>
  <div class="admission-forms__items">
    <a href="/ingresso?wayForm=enem" class="admission-forms__item">
      <p class="item__title">ENEM</p>
      <h3 style="display: none;">ENEM</h3>
      <p class="item__text">Inscrição, resultado,<br /> matrícula.</p>
    </a>

    <a href="/ingresso?wayForm=vestibular-on-line" class="admission-forms__item">
      <p class="item__title">Vestibular<br /> online</p>
      <h3 style="display: none;">Vestibular Online</h3>
      <p class="item__text">Inscrição, resultado,<br /> matrícula.</p>
    </a>

    <a href="/ingresso?wayForm=transferencia-externa" class="admission-forms__item">
      <p class="item__title">Transferência<br />Externa</p>
      <h3 style="display: none;">Transferência Externa</h3>
      <p class="item__text">Inscrição, resultado,<br /> matrícula.</p>
    </a>

    <a href="/ingresso?wayForm=diplomados" class="admission-forms__item">
      <p class="item__title">Diplomados</p>
      <h3 style="display: none;">Diplomados</h3>
      <p class="item__text">Inscrição, matrícula,<br />Pós-Graduação</p>
    </a>

    <a href="/ingresso?wayForm=vestibular-anterior" class="admission-forms__item">
      <p class="item__title">Vestibular<br /> anterior</p>
      <h3 style="display: none;">Vestibular Anterior</h3>
      <p class="item__text">Inscrição,<br /> matrícula.</p>
    </a>

    <a href="/ingresso?wayForm=reingresso" class="admission-forms__item">
      <p class="item__title">Reingresso</p>
      <h3 style="display: none;">Reingresso</h3>
      <p class="item__text">Inscrição graduação</p>
    </a>
  </div>
  <?php endif;?>
</section>
