<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <picture class="template__banner">
    <?php
      $groupBanner = get_field('banner');
      $bannerMobile = $groupBanner['banner_mobile'];
      $bannerMobileUrl = $bannerMobile['url'];
      $bannerMobileAlt = $bannerMobile['alt'];
      $bannerDesktop = $groupBanner['banner_desktop'];
      $bannerDesktopUrl = $bannerDesktop['url'];
      $bannerDesktopAlt = $bannerDesktop['alt'];
    ?>
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl; ?>" alt="<?php echo $bannerDesktopUrl;?>">
  </picture>
  <?php
    $content = get_field('conteudo');
  ?>
  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php echo $content; ?>
  </div>
</section>
