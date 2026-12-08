<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopData = $groupBanner['banner_desktop'];
    $bannerDesktopUrl = $bannerDesktopData['url'];
    $bannerDesktopAltText = $bannerDesktopData['alt'];
    $bannerMobileData = $groupBanner['banner_mobile'];
    $bannerMobileUrl = $bannerMobileData['url'];
    $bannerMobileAltText = $bannerMobileData['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl; ?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php
      $content = get_field('conteudo');
    ?>
    <?php echo $content; ?>
  </div>
</section>