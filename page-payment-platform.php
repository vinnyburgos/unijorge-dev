<?php get_header();?>
<?php // Template Name: Plataforma de Pagamento ?>
<main class="page page--template">
  <div class="banner banner--without-text">
    <picture class="banner__image">
      <?php
        $groupBanner = get_field('banner');
        $bannerDesktopData = $groupBanner['banner_desktop'];
        $bannerDesktopUrl = $bannerDesktopData['url'];
        $bannerDesktopAltText = $bannerDesktopData['alt'];
        $bannerMobileData = $groupBanner['banner_mobile'];
        $bannerMobileUrl = $bannerMobileData['url'];
        $bannerMobileAltText = $bannerMobileData['alt'];
      ?>
      <source media="(min-width: 900px)" srcset="<?php echo $bannerDesktopUrl;?>">
      <img src="<?php echo $bannerMobileUrl;?>" alt="<?php echo $bannerMobileAltText;?>">
    </picture>
  </div>
  <?php
    $contentPage = get_field('conteudo');
  ?>
  <section class="content template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template__content template-wisiwig">
      <?php echo $contentPage;?>
    </div>
  </section>
  <?php
    $videoUrl = get_field('video');
  ?>
  <div class="video-container">
    <div class="platform-payment__video-container">
      <iframe
        class="platform-payment__video"
        src="<?php echo $videoUrl;?>"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>
  </div>
	</div>
</main>
<?php get_footer();?>
