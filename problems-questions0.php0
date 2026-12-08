<?php
  $titleSectionCampus = get_field('titulo_secao_problemas_e_questoes');
  $arrTabs = array();
  $arrContent = array();
  $arrTestimony = array();
  $arrMedia = array();
  $arrButtons = array();
?>
<?php if( have_rows('problemas_e_questoes') ): ?>
<?php while( have_rows('problemas_e_questoes') ): the_row();
    $tabItem = get_sub_field('nome_da_navegacao');
    $titleCampus = get_sub_field('titulo_da_navegacao');
    $descriptionCampus = get_sub_field('conteudo_navegacao');
    $studentDepoiment = get_sub_field('depoimento_do_aluno');
    $studentName = get_sub_field('nome_do_aluno');
    $studentCourse = get_sub_field('curso_do_aluno');
    $mediaType = get_sub_field('midia');
    $textNavigation = get_sub_field('texto_do_link_da_navegacao');
    $linkNavigation = get_sub_field('link_da_navegacao');
    $mediaObject;
    if($mediaType === 'Vídeo') {
      $thumbnailVideo = get_sub_field('capa_do_video')['url'];
      $thumbnailVideoMobile = get_sub_field('capa_do_video_mobile')['url'];
      $urlVideo = get_sub_field('url_video');
      $callToActionVideo = get_sub_field('frase_do_video');
      $mediaObject = (object) [
        'mediaType' => 'video',
        'thumbnailVideo' => $thumbnailVideo,
        'thumbnailVideoMobile' => $thumbnailVideoMobile,
        'urlVideo' => $urlVideo,
        'callToActionVideo' => $callToActionVideo,
      ];
    }
    if($mediaType === 'Imagem') {
      $photo = get_sub_field('foto')['url'];
      $photoMobile = get_sub_field('foto_mobile')['url'];
      $mediaObject = (object) [
        'mediaType' => 'image',
        'photo' => $photo,
        'photoMobile' => $photoMobile
      ];
    }
    $testimonyObject = (object) [
      'studentDepoiment' => $studentDepoiment,
      'studentName' => $studentName,
      'studentCourse'=> $studentCourse,
    ];
    $arrPhotoDescriptionCampus = array();
    while( have_rows('fotos_campus') ): the_row();
      $photoCampus1 = get_sub_field('foto_campus_1')['url'];
      $photoCampus2 = get_sub_field('foto_campus_2')['url'];
      $photoCampus3 = get_sub_field('foto_campus_3')['url'];
      array_push($arrPhotoDescriptionCampus, $photoCampus1);
      array_push($arrPhotoDescriptionCampus, $photoCampus2);
      array_push($arrPhotoDescriptionCampus, $photoCampus3);
    endwhile;
    while( have_rows('links') ): the_row();
      $linkText = get_sub_field('texto_do_link');
      $linkUrl = get_sub_field('link');
      $objectLink = (object) [
        'linkText' => $linkText,
        'linkUrl' => $linkUrl
      ];
      array_push($arrButtons, $objectLink);
    endwhile;
    $contentObjectItem = (object) [
      'titleCampus' => $titleCampus,
      'descriptionCampus' => $descriptionCampus,
      'photosCampus' => $arrPhotoDescriptionCampus,
      'textLinkNavigation' => $textNavigation,
      'linkNavigation' => $linkNavigation
    ];
    array_push($arrTabs, $tabItem);
    array_push($arrContent, $contentObjectItem);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
  ?>
<?php endwhile; ?>
<?php endif; ?>
<section class="campus">
  <div class="campus__wrapper">
    <h3 class="campus__title"><?php echo $titleSectionCampus;?></h3>
    <?php
      $count = 0;
      $countSlide = 0;
      foreach($arrMedia as &$mediaItem) :?>
    <a href="#" <?php echo $mediaItem->mediaType === 'video'
      ? 'data-thumbnail="'.$countSlide++.'"' : '' ; ?>
      class="campus__<?php echo $mediaItem->mediaType === 'video' ? 'video' : 'image'; ?>"
      data-tab-content-video="<?php echo $count;?>">
      <?php
          if($mediaItem->mediaType === 'image'): ?>
      <img class="desktop-only" src="<?php echo $mediaItem->photo;?>" alt="Imagem Video">
      <img class="mobile-only" src="<?php echo $mediaItem->photoMobile;?>" alt="Imagem Video">
      <?php endif; ?>
      <?php
          if($mediaItem->mediaType === 'video'): ?>
      <img class="desktop-only" src="<?php echo $mediaItem->thumbnailVideo;?>'" alt="Imagem Video">
      <img class="mobile-only" src="<?php echo $mediaItem->thumbnailVideoMobile;?>'" alt="Imagem Video">
      <div class="campus__play"><?php echo $mediaItem->callToActionVideo;?></div>
      <?php endif; ?>
    </a>
    <?php $count++; endforeach; ?>
    <?php
      $count = 0;
    ?>
    <div class="tabs-video" data-active-tab-video="<?php echo $count;?>">
      <?php
        foreach($arrTabs as &$nameCampus) :?>
      <div class="tab">
        <input type="radio" name="campus-tab" id="tab-<?php echo $count;?>"
          <?php echo $count === 0 ? 'checked' : ''; ?> />
        <label for="tab-<?php echo $count;?>"><?php echo $nameCampus;?></label>
        <h4 style="display: none;"><?php echo $nameCampus;?></h4>
      </div>
      <?php $count++; endforeach; ?>
    </div>
    <?php
      $count = 0;
      foreach($arrContent as &$contentItem) :?>
    <div class="campus__banner" data-tab-content-video="<?php echo $count;?>">
      <div class="banner__list">
        <img src="<?php echo $contentItem->photosCampus['0']?>" alt="Imagem Aluno">
        <img src="<?php echo $contentItem->photosCampus['1']?>" alt="Imagem Aluno">
        <img src="<?php echo $contentItem->photosCampus['2']?>" alt="Imagem Aluno">
      </div>
    </div>

    <div class="campus__content" data-tab-content-video="<?php echo $count;?>">
      <p class="campus__name"><?php echo $contentItem->titleCampus;?></p>
      <p class="campus__description"><?php echo $contentItem->descriptionCampus;?></p>
      <?php if($arrButtons) : ?>
      <?php foreach($arrButtons as $button) : ?>
      <?php if($button->linkUrl && $button->linkText) : ?>
      <a class="btn btn--newBlue2 btn--newBlu2--campus" target="_blank"
        href="<?php echo $button->linkUrl;?>"><?php echo $button->linkText;?></a>
      <?php endif;?>
      <?php endforeach;?>
      <?php endif;?>
    </div>
    <?php $count++; endforeach; ?>
    <?php $count = 0;
      foreach($arrTestimony as &$testimonyItem):
    ?>
    <div class="campus__testimony" data-tab-content-video="<?php echo $count;?>">
      <p class="testimony__text"><?php echo $testimonyItem->studentDepoiment; ?></p>
      <p class="testimony__author">
        <?php echo $testimonyItem->studentName;?><br />
        <span><?php echo $testimonyItem->studentCourse;?></span>
      </p>
    </div>
    <?php $count++; endforeach; ?>
  </div>
</section>
<?php
  $count = 0;
  foreach($arrMedia as &$mediaItem) :?>
<?php
  if($mediaItem->mediaType === 'video'): ?>
<div class="campus__video__modal modal-video" data-video-modal="data-video-campus-<?php echo $count++;?>">
  <div class="campus__video__modal__header modal-video__header">
    <p class="campus__video__modal__header__name"></p>
    <button type="button" class="campus__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="campus__video__modal__body modal-video__body">
    <iframe class="campus__video__modal__video modal-video__body__video" src="<?php echo $mediaItem->urlVideo;?>">
    </iframe>
  </div>
</div>
<?php endif;?>
<?php endforeach;?>
