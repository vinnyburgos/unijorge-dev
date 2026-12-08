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
    <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template-wisiwig">
      <?php the_field('conteudo'); ?>
    </div>
    </p>

    <div class="template__grid template__grid--3">
      <?php
        $destinationList = get_field('destinos');
      ?>
      <?php foreach($destinationList as $destinationItem) : ?>
      <div>
        <?php
          $countryName = $destinationItem['nome_do_pais'];
          $cityList = $destinationItem['cidade'];
        ?>
        <p class="template__subtitle"><?php echo $countryName;?>:</p>
        <?php foreach($cityList as $cityItem) : ?>
        <?php
          $cityName = $cityItem['nome_da_cidade'];
          $archive = $cityItem['arquivo_de_mais_informacoes'];
        ?>
        <ul class="template__list">
          <li><?php echo $cityName;?></li>
        </ul>
        <?php if($archive) : ?>
        <a href="<?php echo $archive['url'];?>" class="template__link template__link--blue">Conferir mais
          informações</a>
        <?php endif;?>
        <?php endforeach; ?>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>
