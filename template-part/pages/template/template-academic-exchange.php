<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field("banner");
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAlt;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php the_field('conteudo');?>



    <p class="template__paragraph">
      <?php
        $groupBlockStepByStep = get_field('bloco_passo_a_passo');
        $archive = $groupBlockStepByStep['link_download'];
        $content = $groupBlockStepByStep['conteudo'];
      ?>
      <a href="<?php echo $archive['url'];?>" class="template__link">Clique para fazer download</a>

      <?php echo $content; ?>
    </p>
  </div>
</section>