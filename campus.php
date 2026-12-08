<?php
  $titleSectionCampus = get_field('titulo_secao_campus');
  $arrTabs = array();
  $arrContent = array();
  $arrTestimony = array();
  $arrMedia = array();
?>
<?php if( have_rows('campus') ): ?>
<?php while( have_rows('campus') ): the_row();
    $tabItem = get_sub_field('nome_do_campus');
    $titleCampus = get_sub_field('titulo_do_campus');
    $descriptionCampus = get_sub_field('descricao_do_campus');
    $studentDepoiment = get_sub_field('depoimento_do_aluno');
    $studentName = get_sub_field('nome_do_aluno');
    $studentCourse = get_sub_field('curso_do_aluno');
    $mediaType = get_sub_field('midia');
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
    $contentObjectItem = (object) [
      'titleCampus' => $titleCampus,
      'descriptionCampus' => $descriptionCampus,
      'photosCampus' => $arrPhotoDescriptionCampus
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
          <img class="desktop-only lazyload" src="<?php echo $mediaItem->photo;?>" alt="Imagem Video">
          <img class="mobile-only lazyload" src="<?php echo $mediaItem->photoMobile;?>" alt="Imagem Video">
          <?php endif; ?>
          <?php
              if($mediaItem->mediaType === 'video'): ?>
          <img class="desktop-only lazyload" src="<?php echo $mediaItem->thumbnailVideo;?>'" alt="Imagem Video">
          <img class="mobile-only lazyload" src="<?php echo $mediaItem->thumbnailVideoMobile;?>'" alt="Imagem Video">
          <!-- <div class="campus__play"><?php echo $mediaItem->callToActionVideo;?></div> -->
          <?php
            $videoURL = $mediaItem->urlVideo;
            preg_match('/embed\/([a-zA-Z0-9_-]+)/', $videoURL, $matches);
            $videoId = $matches[1] ?? '';
          ?>
          <div class="campus__play play open-video-modal" data-video-id="<?php echo esc_attr($videoId); ?>">
            <?php echo $mediaItem->callToActionVideo; ?>
          </div>
          <?php endif; ?>
        </a>
    <?php $count++; endforeach; ?>
    <?php
      $count = 0;
    ?>
    <div class="tabs-video" data-active-tab-video="<?php echo $count;?>">
      <a class="campus__link" href="<?php echo get_permalink(get_page_by_title('Campi/Polos')->ID);?>">Ver todas as
        unidades</a>

      <?php
        foreach($arrTabs as &$nameCampus) :?>
      <div class="tab">
        <input type="radio" name="campus-tab" id="tab-<?php echo $count;?>"
          <?php echo $count === 0 ? 'checked' : ''; ?> />
        <label for="tab-<?php echo $count;?>"><?php echo $nameCampus;?></label>
      </div>
      <?php $count++; ?>
    <?php endforeach; ?>
    </div>
    <?php
      $count = 0;
      foreach($arrContent as &$contentItem) :?>
    <div class="campus__banner" data-tab-content-video="<?php echo $count;?>">
      <div class="banner__list">
        <img class="lazyload" src="<?php echo $contentItem->photosCampus['0']?>" alt="Imagem Aluno">
        <img class="lazyload" src="<?php echo $contentItem->photosCampus['1']?>" alt="Imagem Aluno">
        <img class="lazyload" src="<?php echo $contentItem->photosCampus['2']?>" alt="Imagem Aluno">
      </div>
    </div>

    <div class="campus__content" data-tab-content-video="<?php echo $count;?>">
      <p class="campus__name"><?php echo $contentItem->titleCampus;?></p>
      <p class="campus__description"><?php echo $contentItem->descriptionCampus;?></p>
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

    <?php if ($videoId): ?>
      <div class="youtube-lite" data-video-id="<?php echo esc_attr($videoId); ?>">
        <div class="youtube-thumbnail">
          <img class="lazyload" alt="Preview do vídeo" src="https://img.youtube.com/vi/<?php echo esc_attr($videoId); ?>/hqdefault.jpg" />
          <div class="youtube-play-button"></div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>
<?php endif;?>
<?php endforeach;?>

<style>
  .video-placeholder {
  position: relative;
  cursor: pointer;
  display: inline-block;
}

.video-placeholder img {
  display: block;
  height: auto;
}

.youtube-thumbnail, .youtube-thumbnail img, .youtube-thumbnail iframe {
  max-width: 1280px;
  width: 100%;
  max-height: 450px;
  height: 100%;
}

.youtube-play-button {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 68px;
  height: 48px;
  background: url('https://img.icons8.com/ios-filled/100/ffffff/play-button-circled.png') no-repeat center center;
  background-size: contain;
}
</style>

<script defer>
  document.addEventListener('click', function (e) {
    const liteEl = e.target.closest('.youtube-lite');
    if (liteEl && !liteEl.classList.contains('yt-loaded')) {
      const videoId = liteEl.getAttribute('data-video-id');
      const iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
      iframe.frameborder = '0';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      iframe.className = 'campus__video__modal__video modal-video__body__video';

      // Limpa a thumbnail antes de adicionar o iframe
      while (liteEl.firstChild) {
        liteEl.removeChild(liteEl.firstChild);
      }

      liteEl.appendChild(iframe);
      liteEl.classList.add('yt-loaded');
    }
  });
</script>

