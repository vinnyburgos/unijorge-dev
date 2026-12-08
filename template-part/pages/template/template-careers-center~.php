<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $groupBanner = get_field('banner');
  $bannerMobile = $groupBanner['banner_mobile'];
  $bannerMobileUrl = $bannerMobile['url'];
  $bannerMobileAlt = $bannerMobile['alt'];
  $bannerDesktop = $groupBanner['banner_desktop'];
  $bannerDesktopUrl = $bannerDesktop['url'];
  $bannerDesktopAlt = $bannerDesktop['alt'];
?>
<section class="template">
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAlt;?>">
  </picture>

  <div class="template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template-wisiwig">
      <?php echo get_field('conteudo'); ?>
    </div>
  </div>
</section>