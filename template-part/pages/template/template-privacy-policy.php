<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
    $content = get_field('conteudo');
  ?>
  <picture class="template__banner">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php echo $content;?>
  </div>
</section>