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
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl; ?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php the_field('conteudo'); ?>

    <br />
    <br />

    <?php
      $groupLinks = get_field('links');
      $link1 = $groupLinks['link_viga_institucional_-_destino_benim'];
      $link2 = $groupLinks['link_viga_comunicacao_-_destino_rd_summit_florianopolis'];
    ?>
    <a href="<?php echo $link1;?>" class="template__link template__link--blue">Viga Institucional - Destino Benim</a>

    <a href="<?php echo $link2;?>" class="template__link template__link--blue">Viga Comunicação - Destino RD Summit,
      Florianópolis</a>

    <br />
    <?php
      $textInformations = get_field('texto_de_informacoes');
    ?>
    <?php echo $textInformations;?>
  </div>
</section>
