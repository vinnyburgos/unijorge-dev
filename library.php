<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>


<?php
  $groupLibrary = get_field('bibliotecas');
  $listagemBiblioteca = $groupLibrary['listagem_de_bibliotecas'];
  $count = 0;
?>
<section class="library library--campus">
  <div class="library__wrapper">
    <div class="library__content">
      <div class="flex-group">
        <div class="flex-group__content">
          <?php foreach($listagemBiblioteca as $item) : ?>
            <?php
              $typeContentListagem = $item['tipo_de_conteudo'];
            ?>

            <?php if($typeContentListagem === "subtitulo") : ?>
              <?php
                $imagemListagemUrl = $item['imagem']['url'];
                $imagemListagemAlt = $item['imagem']['alt'];
                $titleListagem = $item['titulo'];
                $subtitleListagem = $item['subtitulo'];
                $descriptionListagem = $item['descricao'];
                $btnListagem = $item['botao'];
              ?>
              <div class="flex-group__item">
                <img class="flex-group__image" src="<?php echo $imagemListagemUrl?>" alt="<?php echo $imagemListagemUrl?>" />

                <div class="flex-group__text">
                  <p class="flex-group__title">
                    <?php echo $titleListagem; ?>
                  </p>
                  <p class="flex-group__subtitle flex-group__subtitle--bold">
                    <?php echo $subtitleListagem; ?>
                  </p>

                  <p class="flex-group__description">
                    <?php echo $descriptionListagem; ?>
                  </p>

                  <a class="flex-group__link" rel="modal:open" href="#modal-<?php echo $count++; ?>">
                    <?php echo $btnListagem; ?>
                  </a>
                </div>
              </div>
            <?php endif;?>

            <?php if($typeContentListagem === "titulo") : ?>
              <?php
                $imagemListagemUrl = $item['imagem']['url'];
                $imagemListagemAlt = $item['imagem']['alt'];
                $titleListagem = $item['titulo'];
                $descriptionListagem = $item['descricao'];
                $btnListagem = $item['botao'];
              ?>
              <div class="flex-group__item">
                <img class="flex-group__image" src="<?php echo $imagemListagemUrl?>" alt="<?php echo $imagemListagemUrl?>" />

                <div class="flex-group__text">
                  <p class="flex-group__title">
                    <?php echo $titleListagem; ?>
                  </p>

                  <p class="flex-group__description">
                    <?php echo $descriptionListagem; ?>
                  </p>

                  <a class="flex-group__link" rel="modal:open" href="#modal-<?php echo $count++; ?>">
                    <?php echo $btnListagem; ?>
                  </a>
                </div>
              </div>
            <?php endif;?>

            <?php if($typeContentListagem === "lista") : ?>
              <?php
                $imagemListagemUrl = $item['imagem']['url'];
                $imagemListagemAlt = $item['imagem']['alt'];
                $titleListagem = $item['titulo'];
                $subtitleListagem = $item['subtitulo'];
                $descriptionListagem = $item['descricao'];
              ?>
              <div class="flex-group__item">
                <img class="flex-group__image" src="<?php echo $imagemListagemUrl?>" alt="<?php echo $imagemListagemUrl?>" />

                <div class="flex-group__text">
                  <p class="flex-group__title">
                    <?php echo $titleListagem; ?>
                  </p>
                  <p class="flex-group__subtitle">
                    <?php echo $subtitleListagem; ?>
                  </p>

                  <p class="flex-group__description">
                    <?php echo $descriptionListagem; ?>
                  </p>
                </div>
              </div>
            <?php endif;?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php
      $groupFerrament = $groupLibrary["lista_de_ferramentas"];
      $listItemFerrament = $groupFerrament['lista_ferramentas_abnt'];
	  $listCounter = count($listItemFerrament);
	  $listMod = $listCounter % 3;
    ?>
    <div class="group-standardization">
      <div class="group-standardization__wrapper">
        <?php foreach($listItemFerrament as $itemFerramentas) :  ?>
          <?php
            $typeContent = $itemFerramentas['tipo_de_conteudo'];
          ?>
          <?php if($typeContent === "texto") : ?>
            <?php
              $titleFerrament = $itemFerramentas['titulo'];
              $descriptionFerrament = $itemFerramentas['descricao'];
            ?>
            <div class="group-standardization__item
			<?php if($listCounter <= 2 && $listMod == 2) { echo 'group-standardization__item--half';} 
			else if($listCounter == 1 && $listMod == 1) { echo 'group-standardization__item--full';} ?>">
              <p class="group-standardization__title">
                <?php echo $titleFerrament; ?>
              </p>
              <p class="group-standardization__description group-standardization__description--small">
                <?php echo $descriptionFerrament; ?>
              </p>
            </div>
          <?php endif; ?>

          <?php if($typeContent === "imagem") : ?>
            <?php
              $imgFerramentUrl = $itemFerramentas['imagem_ferramenta']['url'];
              $imgFerramentAlt = $itemFerramentas['imagem_ferramenta']['alt'];
              $titleFerrament = $itemFerramentas['titulo'];
              $descriptionFerrament = $itemFerramentas['descricao'];
            ?>
            <div class="group-standardization__item
			<?php if($listCounter <= 2 && $listMod == 2) { echo 'group-standardization__item--half';} 
			else if($listCounter == 1 && $listMod == 1) { echo 'group-standardization__item--full';} ?>">
              <img class="group-standardization__imagem" src="<?php echo $imgFerramentUrl; ?>" alt="<?php echo $imgFerramentAlt; ?>" >
              <p class="group-standardization__subtitle">
                <?php echo $titleFerrament; ?>
              </p>
              <p class="group-standardization__description">
                <?php echo $descriptionFerrament; ?>
              </p>
            </div>
          <?php endif; ?>
			<?php $listCounter--; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <?php
    $groupModal = $groupLibrary['modal_bibliotecas'];
    $listagemModal = $groupModal['listagem_de_modal'];
    $count = 0;
  ?>

  <?php foreach($listagemModal as $itemModal): ?>
    <?php
      $titleModal = $itemModal['titulo'];
      $imagemModalUrl = $itemModal['imagem_modal']['url'];
      $imagemModalAlt = $itemModal['imagem_modal']['alt'];
      $paragraphModalOperation = $itemModal['funcionamento'];
      $paragraphModalLocalization = $itemModal['localizacao'];
      $paragraphModalTelephone = $itemModal['telefones'];
      $paragraphModal = $itemModal['paragrafo'];
      $btnModalUrl = $itemModal['url_do_botao'];
      $btnModalText = $itemModal['texto_do_botao'];
    ?>
    <div class="modal-library modal--library" id="modal-<?php echo $count++; ?>">
        <div class="box-modal">
          <div class="header-modal">
            <h1 class="header-modal__title">
              <?php echo $titleModal; ?>
            </h1>
            <a class="header-modal__close" rel="modal:close"></a>
          </div>

          <div class="wrapper-infos">
            <div class="wrapper-infos__flex">
              <img class="wrapper-infos__image" src="<?php echo $imagemModalUrl; ?>" alt="<?php echo $imagemModalAlt; ?>" />

              <div class="flex-infos">

                <p class="wrapper-infos__paragraph">
                  <?php echo $paragraphModalLocalization; ?>
                </p>

                <p class="wrapper-infos__paragraph">
                  <?php echo $paragraphModalTelephone; ?>
                </p>

                <p class="wrapper-infos__paragraph">
                  <?php echo $paragraphModalOperation; ?>
                </p>
              </div>
            </div>

            <div class="wrapper-infos__description">
              <p class="wrapper-infos__paragraph">
                <?php echo $paragraphModal; ?>
              </p>
            </div>

            <div class="wrapper-infos__buttons">
              <a href="<?php echo $btnModalUrl; ?>"  class="btn btn--link">
                <?php echo $btnModalText; ?>
              </a>
            </div>
          </div>
        </div>
    </div>
  <?php endforeach; ?>

</section>

