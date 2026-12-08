<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
    $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobilepUrl; ?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template-wisiwig">
      <?php $title = get_field('conteudo');?>
	  <?php echo $title; ?>
    </div>
    <?php $publicationsList = get_field('publicacoes'); ?>
    <?php foreach($publicationsList as $publicationItem) : ?>
    <?php
        $publicationImage = $publicationItem['imagem'];
        $publicationImageUrl = $publicationImage['url'];
        $publicationImageAltText = $publicationImage['alt'];
        $publicationTitle = $publicationItem['titulo'];
        $publicationDescription = $publicationItem['descricao'];
        $publicationLink = $publicationItem['link'];
      ?>
    <div class="template__flex template__flex--magazine">
      <img src="<?php echo $publicationImageUrl;?>" alt="<?php echo $publicationImageAltText;?>">

      <div>
        <h2 class="template__subtitle"><?php echo $publicationTitle;?></h2>
        <p class="template__paragraph">
          <?php echo $publicationDescription;?>
        </p>
        <a href="<?php echo $publicationLink;?>" class="template__link">Conferir</a>
      </div>
    </div>
    <?php endforeach; ?>

  </div>
</section>
