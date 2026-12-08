<?php
$arrSlides = array();
?>
<?php if (have_rows('slide')): ?>
  <?php while (have_rows('slide')): the_row();
    $typeOfSlide = get_sub_field('tipo_de_slide');
    $idButton = get_sub_field('id_do_botao');
    $slideObject;
    if ($typeOfSlide === 'Imagem') {
      $bannerDesktop = get_sub_field('banner')['url'];
      $bannerMobile = get_sub_field('banner_mobile')['url'];
      $linkBanner = get_sub_field('link_do_banner');
      $slideObject = (object) [
        'typeOfSlide' => $typeOfSlide,
        'bannerDesktop' => $bannerDesktop,
        'bannerMobile' => $bannerMobile,
        'linkBanner' => $linkBanner,
        'idButton' => $idButton
      ];
    }
    if ($typeOfSlide === 'Editavel') {
      $titleSlide = get_sub_field('titulo_do_slide');
      $descriptionSlide = get_sub_field('descricao_do_slide');
      $textButton = get_sub_field('texto_do_botao');
      $linkButton = get_sub_field('link_do_botao');
      $typeMedia = get_sub_field('midia');
      $slideContent = (object) [
        'titleSlide' => $titleSlide,
        'descriptionSlide' => $descriptionSlide,
        'textButton' => $textButton,
        'linkButton' => $linkButton,
        'idButton' => $idButton
      ];
      if ($typeMedia === 'Imagem') {
        $photoMidia = get_sub_field('foto_de_midia')['url'];
        $slideObject = (object) [
          'typeOfSlide' => $typeOfSlide,
          'slideContent' => $slideContent,
          'typeMedia' => $typeMedia,
          'photoMedia' => $photoMidia,
          'idButton' => $idButton
        ];
      }
      if ($typeMedia === 'Vídeo') {
        $thumbnailVideo = get_sub_field('foto_de_capa_do_video')['url'];
        $urlVideo = get_sub_field('url_do_video');
        $callToActionVideo = get_sub_field('frase_de_call_to_action_do_video');
        $slideObject = (object) [
          'typeOfSlide' => $typeOfSlide,
          'slideContent' => $slideContent,
          'typeMedia' => $typeMedia,
          'thumbnailVideo' => $thumbnailVideo,
          'urlVideo' => $urlVideo,
          'callToActionVideo' => $callToActionVideo,
          'idButton' => $idButton
        ];
      }
    }
    array_push($arrSlides, $slideObject);
    //print_r($arrSlides);
  ?>
  <?php endwhile; ?>
<?php endif; ?>
<section class="sliders swiper swiper2">
  <div class="sliders__slide swiper-wrapper">
    <?php
    $countSlide = 0;
    $counter = 0;
    // var_dump($arrSlides);
    foreach ($arrSlides as &$slideItem) :
    ?>
      <div class="slide__item swiper-slide" data-hash="<?php echo 'slide' . $counter; ?>">
        <?php
        if ($slideItem->typeOfSlide === 'Imagem') :
        ?>
          <a class="slide__item__slide__banner" href="<?php echo $slideItem->linkBanner; ?>">
            <?php $is_first = ($counter === 0); ?>

            <img
              class="slide__item__slide__banner__desktop desktop-only <?php echo $is_first ? '' : 'lazyload'; ?>"
              src="<?php echo esc_url($slideItem->bannerDesktop); ?>"
              alt=""
              <?php if ($is_first): ?>
              loading="eager" fetchpriority="high" decoding="async"
              <?php else: ?>
              loading="lazy" decoding="async"
              <?php endif; ?>>
            <img
              class="slide__item__slide__banner__mobile mobile-only <?php echo $is_first ? '' : 'lazyload'; ?>"
              src="<?php echo esc_url($slideItem->bannerMobile); ?>"
              alt=""
              <?php if ($is_first): ?>
              loading="eager" fetchpriority="high" decoding="async"
              <?php else: ?>
              loading="lazy" decoding="async"
              <?php endif; ?>
              </a>
          <?php endif; ?>
          <?php
          if ($slideItem->typeOfSlide === 'Editavel') :
          ?>
            <div class="sliders__slide__content">
              <h2 class="sliders__slide__content__title">
                <?php echo $slideItem->slideContent->titleSlide; ?>
              </h2>
              <p class="sliders__slide__content__description">
                <?php echo $slideItem->slideContent->descriptionSlide; ?>
              </p>
              <a target="_blank" id="_<?php echo $slideItem->slideContent->idButton; ?>" class="sliders__slide__content__link btn btn--newBlue"
                href="<?php echo $slideItem->slideContent->linkButton; ?>">
                <?php echo $slideItem->slideContent->textButton; ?>
              </a>
            </div>
            <div class="sliders__slide__media" <?php
                                                echo $slideItem->typeMedia === 'Vídeo'
                                                  ? 'data-thumbnail="' . $countSlide++ . '"' : ''; ?>>
              <?php
              if ($slideItem->typeMedia === 'Imagem'): ?>
                <img class="sliders__slide__media__photo desktop-only lazyload" src="<?php echo $slideItem->photoMedia; ?>" alt="Slider Imagem" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
                <img class="sliders__slide__media__photo-mobile mobile-only lazyload" src="<?php echo $slideItem->photoMedia; ?>" alt="Slider Imagem" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
              <?php endif; ?>
              <?php
              if ($slideItem->typeMedia === 'Vídeo'): ?>
                <img class="sliders__slide__media__thumbnail-video desktop-only lazyload" src="<?php echo $slideItem->thumbnailVideo; ?>"
                  alt="Imagem Video" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
                <img class="sliders__slide__media__photo-mobile mobile-only lazyload" src="<?php echo $slideItem->thumbnailVideo; ?>" alt="Slider Imagem" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
                <div class="sliders__slide__media__description">
                  <img class="sliders__slide__media__description__image lazyload" src="<?php echo $pathToImages . 'player-icon.svg'; ?>"
                    alt="Player" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
                  <span class="sliders__slide__media__description__text">
                    <?php echo $slideItem->callToActionVideo; ?>
                  </span>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
      </div>
    <?php $counter++;
    endforeach; ?>
  </div>
  <div class="swiper-pagination swiper-pagination2"></div>
</section>
<?php
$count = 0;
foreach ($arrSlides as &$slideItem) :
?>
  <?php
  if ($slideItem->typeMedia === 'Vídeo'): ?>
    <div class="slider__video__modal modal-video" data-video-modal="data-video-slider-<?php echo $count++; ?>">
      <div class="slider__video__modal__header modal-video__header">
        <p class="slider__video__modal__header__name"></p>
        <button type="button" class="slider__video__modal__header__close modal-video__header__close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="slider__video__modal__body modal-video__body">
        <iframe class="slider__video__modal__body__video modal-video__body__video" src="<?php echo $slideItem->urlVideo; ?>">
        </iframe>
      </div>
    </div>

    <style>
      .sliders__slide__content__title {
        margin-top: -63px;
      }

      .sliders__slide__media>img {
        margin-top: -51px;
      }

      .sliders .swiper-pagination2 .swiper-pagination-bullet {
        margin-top: 73px;
        margin-bottom: -34px;
      }

      .sliders__slide__media {
        aspect-ratio: 16 / 9;
      }

      @media (max-width: 900px) {
        .sliders__slide__media {
          aspect-ratio: 392 / 236;
        }
      }
    </style>

  <?php endif; ?>
<?php endforeach; ?>