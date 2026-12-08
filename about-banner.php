<?php
  $groupBanner = get_field('banner');
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
  $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
?>
<section class="about-banner">
  <picture>
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
    <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAltText;?>">
  </picture>
</section>
