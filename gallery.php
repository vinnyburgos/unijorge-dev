<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="intro-banner">
  <h1 class="intro-banner__title">
    <?php echo $titleBanner; ?>
  </h1>
  <img class="intro-banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl?>"
    alt="<?php echo $bannerImageDesktopAlt;?>" />
  <img class="intro-banner__image mobile-only" src="<?php echo $bannerImageMobileUrl;?>"
    alt="<?php echo $bannerImageMobileAlt;?>" />
</section>

<?php
  $groupAbout = get_field('sobre_a_galeria_uj');
  $titleAbout = $groupAbout['titulo'];
  $description = $groupAbout['descricao'];

?>
<section class="about-gallery">
  <div class="about-gallery__container">
    <h1 class="about-gallery__title">
      <?php echo $titleAbout;?>
    </h1>
    <p class="about-gallery__description">
      <?php echo $description; ?>
    </p>
  </div>
</section>
<?php
  $groupEditorials = get_field('editoriais');
  $editorialList = $groupEditorials['editorial'];
  $count = 0;
  $countSlider = 0;
?>

<?php if($editorialList) : ?>

<section class="editorials-gallery">
  <div class="editorials-gallery__container">
    <?php foreach($editorialList as $editorial) : ?>
    <?php
      $editorialName = $editorial['nome_do_editorial'];
      $editorialDescription = $editorial['descricao_do_editorial'];
      $editorialVideoList = $editorial['videos'];
    ?>
    <div class="editorials-gallery__editorial">
      <h2 class="editorials-gallery__editorial__title">
        <?php echo $editorialName;?>
      </h2>
      <p class="editorials-gallery__editorial__description">
        <?php echo $editorialDescription; ?>
      </p>
      <?php
        $numberOfSliders = count($editorialVideoList);
      ?>
      <div class="editorials__slide <?php echo $numberOfSliders <= 3 ? 'editorials__slide--disabled-arrow' : ''?>">
        <div id="editorial__slide-<?php echo $countSlider;?>"
          class="editorials__slider <?php echo $numberOfSliders >= 5 ? 'editorials__slider--fade' : ''?> swiper">
          <ul class="editorials-gallery__editorial__list swiper-wrapper">
            <?php foreach($editorialVideoList as $editorialVideoItem) : ?>
            <?php
            $editorialVideoThumbnailUrl = $editorialVideoItem['thumbnail']['url'];
            $editorialVideoThumbnailAlt = $editorialVideoItem['thumbnail']['alt'];
          ?>
            <li class="editorials-gallery__editorial__item swiper-slide">
              <img src="<?php echo $editorialVideoThumbnailUrl;?>" data-video-number="<?php echo $count++;?>"
                alt="<? echo $editorialVideoThumbnailAlt;?>" class="editorials-gallery__editorial__thumbnail">
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div
          class="editorials__slider__button editorials__slider__button-<?php echo $countSlider;?>  editorials__slider__button__next swiper-button-next">
        </div>
        <div
          class="editorials__slider__button editorials__slider__button-<?php echo $countSlider++;?> editorials__slider__button__prev swiper-button-prev">
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</section>
<?php endif; ?>


<?php
  $count = 0;
  if($editorialList) :
  foreach($editorialList as $editorial) :
    $editorialName = $editorial['nome_do_editorial'];
    $editorialDescription = $editorial['descricao_do_editorial'];
    $editorialVideoList = $editorial['videos'];
    if($editorialList) :
      foreach($editorialVideoList as $editorialVideoItem) :
        $editorialVideoUrl = $editorialVideoItem['url_do_video'];
?>
<div class="tv-uva__video__modal modal-video" data-video-modal="data-video-tv-uva-<?php echo $count++;?>">
  <div class="tv-uva__video__modal__header modal-video__header">
    <p class="tv-uva__video__modal__header__name"></p>
    <button type="button" class="tv-uva__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="tv-uva__video__modal__body modal-video__body">
    <iframe class="tv-uva__video__modal__body__video modal-video__body__video" src="<?php echo $editorialVideoUrl;?>">
    </iframe>
  </div>
</div>
<?php
    endforeach;
  endif;
  endforeach;
  endif;
?>
