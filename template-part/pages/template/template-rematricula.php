<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="re-enrollment">
  <?php
  $groupBanner = get_field("banner");
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
  <div class="banner">
    <picture class="banner__image">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAlt; ?>">
    </picture>
  </div>
  <?php
  $groupIntro = get_field("introducao");
  $titleIntro = $groupIntro['titulo_intro'];
  $descriptionIntro = $groupIntro['descricao_intro'];
  ?>
  <div class="re-enrollment-intro">
    <div class="re-enrollment__wrapper">
      <h1 class="re-enrollment__title">
        <?php echo $titleIntro; ?>
      </h1>
      <p class="re-enrollment__text">
        <?php echo $descriptionIntro; ?>
      </p>
    </div>
  </div>

  <div class="re-enrollment__tabs" data-active-tab="graduacao-presencial">
    <input type="radio" name="re-enrollment-tab" id="graduacao-presencial" checked />
    <label class="re-enrollment__tab" for="graduacao-presencial">Graduação Presencial</label>

    <input type="radio" name="re-enrollment-tab" id="graduacao-ead" />
    <label class="re-enrollment__tab" for="graduacao-ead">Graduação EAD</label>

    <input type="radio" name="re-enrollment-tab" id="graduacao-semipresencial" />
    <label class="re-enrollment__tab" for="graduacao-semipresencial">Graduação Semipresencial</label>
  </div>

  <?php
  $groupGraduation = get_field("graduacao_presencial");
  $paragraphGraduation = $groupGraduation['paragrafo'];
  $listVeterans = $groupGraduation['lista_imagens_passos'];

  $accordion = $groupGraduation['lista_de_passos'];
  $textInformation = $groupGraduation['texto_informacao'];
  $textInformationBold = $groupGraduation['texto_informacao_destaque'];
  $textInformationBoldvideo1 = $groupGraduation['video_1'];
  $textInformationBoldvideo2 = $groupGraduation['video_2'];
  $textInformationBoldsemipres = $groupGraduation['graduacao_semipresencial'];

  $counter = 0;
  ?>

  <div class="re-enrollment__body re-enrollment__body--1" data-tab-content="graduacao-presencial">
    <p class="re-enrollment__paragraph">
      <?php echo $paragraphGraduation; ?>
    </p>

    <div class="veterans">
      <?php foreach ($listVeterans as $item) : ?>
        <?php
        $imagemPassosUrl = $item['imagem_passos']['url'];
        $imagemPassosAlt = $item['imagem_passos']['alt'];
        $textVeterans = $item['texto_descricao_imagem'];
        $videoLink = $item['video_link'];
        ?>
        <div class="veterans__item" <?php
                                    echo $videoLink ? 'data-thumbnail="' . $counter . '"' : ''; ?>>
          <img src="<?php echo $imagemPassosUrl; ?>" alt="<?php echo $imagemPassosAlt; ?>" class="veterans__img">
          <p class="veterans__text">
            <?php echo $textVeterans; ?>
          </p>
        </div>

        <?php if ($videoLink): ?>
          <div class="slider__video__modal modal-video" data-video-modal="data-video-slider-<?php echo $counter; ?>">
            <div class="slider__video__modal__header modal-video__header">
              <p class="slider__video__modal__header__name"></p>
              <button type="button" class="slider__video__modal__header__close modal-video__header__close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="slider__video__modal__body modal-video__body">
              <iframe class="slider__video__modal__body__video modal-video__body__video" src="<?php echo $videoLink; ?>">
              </iframe>
            </div>
          </div>
        <?php endif; ?>
        <?php $counter++; ?>
      <?php endforeach; ?>
    </div>

    <div class="accordion-container accordion-container--steps">
      <?php foreach ($accordion as $itemAccordion) : ?>
        <?php
        $titleItemAccordion = $itemAccordion['titulo_do_passo'];
        $textItemAccordion = $itemAccordion['descricao_do_passo'];
        ?>
        <div class="accordion">
          <p class="accordion__header">
            <?php echo $titleItemAccordion; ?>
          </p>
          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $textItemAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php echo $textInformation; ?>
    <br /><br />
    <?php echo $textInformationBold; ?>
    <?php if ($textInformationBoldvideo1): ?>
    <?php endif; ?>
  </div>
  <div class="video-container">
    <?php echo $textInformationBoldsemipres; ?>
    </p>
  </div>

  <?php
  $groupGraduation = get_field("graduacao_ead");
  $paragraphGraduation = $groupGraduation['paragrafo'];
  $listVeterans = $groupGraduation['lista_imagens_passos'];
  $accordion = $groupGraduation['lista_de_passos'];
  ?>

  <div class="re-enrollment__body" data-tab-content="graduacao-ead">

    <p class="re-enrollment__paragraph" style="margin-top: -39px;">
      <?php echo $paragraphGraduation; ?>
    </p>

    <div class="veterans">
      <?php foreach ($listVeterans as $item) : ?>
        <?php
        $imagemPassosUrl = $item['imagem_passos']['url'];
        $imagemPassosAlt = $item['imagem_passos']['alt'];
        $textVeterans = $item['texto_descricao_imagem'];
        $videoLink = $item['video_link'];
        ?>
        <div class="veterans__item" <?php
                                    echo $videoLink ? 'data-thumbnail="' . $counter . '"' : ''; ?>>
          <img src="<?php echo $imagemPassosUrl; ?>" alt="<?php echo $imagemPassosAlt; ?>" class="veterans__img">
          <p class="veterans__text">
            <?php echo $textVeterans; ?>
          </p>
        </div>
        <?php echo $textInformationBoldsemipres; ?>
        <?php if ($videoLink): ?>
          <div class="slider__video__modal modal-video" data-video-modal="data-video-slider-<?php echo $counter; ?>">
            <div class="slider__video__modal__header modal-video__header">
              <p class="slider__video__modal__header__name"></p>
              <button type="button" class="slider__video__modal__header__close modal-video__header__close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="slider__video__modal__body modal-video__body">
              <iframe class="slider__video__modal__body__video modal-video__body__video" src="<?php echo $videoLink; ?>">
              </iframe>
            </div>
          </div>
        <?php endif; ?>
        <?php $counter++; ?>
      <?php endforeach; ?>
    </div>

    <div class="accordion-container accordion-container--ead">
      <?php foreach ($accordion as $itemAccordion) : ?>
        <?php
        $titleItemAccordion = $itemAccordion['titulo_do_passo'];
        $textItemAccordion = $itemAccordion['descricao_do_passo'];
        ?>
        <div class="accordion">
          <p class="accordion__header">
            <?php echo $titleItemAccordion; ?>
          </p>
          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $textItemAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php
  $groupGraduation = get_field("graduacao_semipresencial");
  $paragraphGraduation = $groupGraduation['paragrafo'];
  $listVeterans = $groupGraduation['lista_imagens_passos'];
  $accordion = $groupGraduation['lista_de_passos'];
  ?>

  <div class="re-enrollment__body" data-tab-content="graduacao-semipresencial">

    <p class="re-enrollment__paragraph" style="margin-top: -39px;">
      <?php echo $paragraphGraduation; ?>
    </p>

    <div class="veterans">
      <?php foreach ($listVeterans as $item) : ?>
        <?php
        $imagemPassosUrl = $item['imagem_passos']['url'];
        $imagemPassosAlt = $item['imagem_passos']['alt'];
        $textVeterans = $item['texto_descricao_imagem'];
        $videoLink = $item['video_link'];
        ?>
        <div class="veterans__item" <?php
                                    echo $videoLink ? 'data-thumbnail="' . $counter . '"' : ''; ?>>
          <img src="<?php echo $imagemPassosUrl; ?>" alt="<?php echo $imagemPassosAlt; ?>" class="veterans__img">
          <p class="veterans__text">
            <?php echo $textVeterans; ?>
          </p>
        </div>
        <?php echo $textInformationBoldsemipres; ?>
        <?php if ($videoLink): ?>
          <div class="slider__video__modal modal-video" data-video-modal="data-video-slider-<?php echo $counter; ?>">
            <div class="slider__video__modal__header modal-video__header">
              <p class="slider__video__modal__header__name"></p>
              <button type="button" class="slider__video__modal__header__close modal-video__header__close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="slider__video__modal__body modal-video__body">
              <iframe class="slider__video__modal__body__video modal-video__body__video" src="<?php echo $videoLink; ?>">
              </iframe>
            </div>
          </div>
        <?php endif; ?>
        <?php $counter++; ?>
      <?php endforeach; ?>
    </div>

    <div class="accordion-container accordion-container--ead">
      <?php foreach ($accordion as $itemAccordion) : ?>
        <?php
        $titleItemAccordion = $itemAccordion['titulo_do_passo'];
        $textItemAccordion = $itemAccordion['descricao_do_passo'];
        ?>
        <div class="accordion">
          <p class="accordion__header">
            <?php echo $titleItemAccordion; ?>
          </p>
          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $textItemAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>