<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
 <picture class="template__banner">
    <?php
    $groupBanner = get_field('banner');
    $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
    <source media="(max-width:900px)" srcset="<?php echo $bannerImageMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerImageDesktopUrl;?>">
    <img src="<?php echo $bannerImageDesktopUrl;?>" alt="<?php echo $bannerImageDesktopAlt;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php echo the_field('conteudo'); ?>
  </div>
</section>
