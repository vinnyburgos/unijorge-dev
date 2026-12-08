<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktop = $groupBanner['banner_desktop'];
    $bannerDesktopUrl = $bannerDesktop['url'];
    $bannerDesktopAlt = $bannerDesktop['alt'];
    $bannerMobile = $groupBanner['banner_mobile'];
    $bannerMobileUrl = $bannerMobile['url'];
    $bannerMobileAlt = $bannerMobile['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAlt;?>">
  </picture>
  <?php
    $content = get_field('conteudo');
  ?>
  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php echo $content;?>

  </div>
  <div class="template__body">
    <?php
      $groupPublicationsDiaryOficial = get_field('publicacoes_diario_oficial');
      $textPublicationsDiaryOficial = $groupPublicationsDiaryOficial['texto'];
      $publicationsDiaryOficial = $groupPublicationsDiaryOficial['publicacoes'];
    ?>
    <p class="template__paragraph template__paragraph--bold">
      <?php echo $textPublicationsDiaryOficial; ?>
      <br /><br />
      <?php foreach($publicationsDiaryOficial as $publicationsDiaryOficialItem) : ?>
      <?php
        $textPublicationsDiaryOficialItem = $publicationsDiaryOficialItem['texto'];
        $archivePublicationsDiaryOficialItem = $publicationsDiaryOficialItem['arquivo'];
      ?>
      <?php if($textPublicationsDiaryOficialItem && $archivePublicationsDiaryOficialItem) : ?>
      <a target="_blank" href="<?php echo $archivePublicationsDiaryOficialItem['url'];?>"
        class="template__link template__link--darkblue"><?php echo $textPublicationsDiaryOficialItem;?></a>
      <?php endif;?>
      <?php endforeach; ?>
    </p>
  </div>


</section>