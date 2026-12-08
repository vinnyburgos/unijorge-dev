<div class="admission-banner">
  <?php
  $groupBanner = get_field('banner');
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
?>
  <picture overlay>
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl; ?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAlt;?>">
  </picture>

  <!-- <h3>Formas de ingresso</h3> -->
</div>