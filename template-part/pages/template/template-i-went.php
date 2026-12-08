<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $groupBanner = get_field('banner');
  $bannerDesktopData = $groupBanner['banner_desktop'];
  $bannerDesktopUrl = $bannerDesktopData['url'];
  $bannerDesktopAltText = $bannerDesktopData['alt'];
  $bannerMobileData = $groupBanner['banner_mobile'];
  $bannerMobileUrl = $bannerMobileData['url'];
  $bannerMobileAltText = $bannerMobileData['alt'];
?>
<section class="template">
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php the_field('conteudo'); ?>
    <?php
      $depoimentList = get_field('depoimentos');
      foreach($depoimentList as $depoiment) :
        $depoimentText = $depoiment['texto_do_depoimento'];
        $depoimentAuthor = $depoiment['autora_do_depoimento'];
        $localExchange = $depoiment['local_do_intercambio'];
    ?>
    <div class="template__testimony template__testimony--exchange">
      <p class="testimony__paragraph overflow-visible" data-hide-text>
        <?php echo $depoimentText; ?>

        <span data-show-text>Ler mais +</span>
      </p>

      <p class="testimony__author">
        <?php echo $depoimentAuthor;?>
        <span><?php echo $localExchange;?></span>
      </p>
    </div>
    <?php endforeach; ?>
  </div>
</section>