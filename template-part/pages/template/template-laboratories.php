<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
?>
	<picture class="template__banner">
    <?php
    $groupBanner = get_field('banner');
    $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
    <source media="(max-width:900px)" srcset="<?php echo $bannerImageMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerImageDesktopUrl;?>">
    <img src="<?php echo $bannerImageDesktopUrl;?>" alt="<?php echo $bannerImageDesktopAlt;?>">
  </picture>
	
	
  

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php
      $content = get_field('conteudo');
    ?>
    <?php echo $content; ?>
    <div class="template__accordion">
      <?php
        $laboratories = get_field('laboratorios');
      ?>
      <?php foreach($laboratories as $laboratory) : ?>
      <div class="accordion__item">
        <?php
          $typeLaboratoryName = $laboratory['nome_do_tipo_de_laboratorio'];
        ?>
        <p class="accordion__title"><?php echo $typeLaboratoryName;?></p>
        <?php
          $laboratoriesInterns = $laboratory['lista_de_laboratorios'];
        ?>
        <p class="template__paragraph accordion__content"><b>
            <?php foreach($laboratoriesInterns as $laboratoryName) : ?>
            <?php echo $laboratoryName['nome_do_laboratorio'] . '<br />'; ?>
            <?php endforeach;?>
          </b></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</section>