<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $groupBanner = get_field('banner');
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
  $groupInitialContent = get_field('conteudo_inicial');
  $titleInitialContent = $groupInitialContent['titulo'];
  $descriptionInitialContent = $groupInitialContent['descricao'];
  $groupVideo = $groupInitialContent['video'];
  $thumbnailVideoUrl = $groupVideo['capa_do_video']['url'];
  $thumbnailVideoAltText = $groupVideo['capa_do_video']['alt'];
  $phraseVideo = $groupVideo['frase_do_video'];
  $linkVideo = $groupVideo['link_do_video'];
  $content = get_field('conteudo');
?>
<section class="template">
  <picture class="template__banner">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerMobileAltText; ?>" alt="<?php echo $bannerMobileAltText;?>">
  </picture>

  <div class="template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <h1 class="template__title"><?php echo $titleInitialContent;?></h1>

    <div class="template__flex template__flex--video">
      
      <div class="template__thumbnail">
        <img src="<?php echo $thumbnailVideoUrl;?>" alt="<?php echo $thumbnailVideoAltText;?>">

        <p class="template__play"><?php echo $phraseVideo;?></p>
      </div>

    </div>

    <div class="template__flex" style="margin-top: 20px;margin-bottom: 40px;">
      <p class="template__paragraph" style="width: 100%;margin-top: 20px;margin-bottom: 40px;">
        <?php echo $descriptionInitialContent; ?>
      </p>
    </div>


    <div class="template-wisiwig">
      <?php
      echo $content;
    ?>
    </div>
  </div>
</section>
<div class="experience-uj__video__modal modal-video" data-video-modal="data-video-experience-uj">
  <div class="experience-uj__video__modal__header modal-video__header">
    <p class="experience-uj__video__modal__header__name"></p>
    <button type="button" class="experience-uj__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="experience-uj__video__modal__body modal-video__body">
    <iframe class="experience-uj__video__modal__video modal-video__body__video" src="<?php echo $linkVideo;?>">
    </iframe>
  </div>
</div>
