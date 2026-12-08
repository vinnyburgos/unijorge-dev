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
    <source media="(max-width:900px)" srcset="<?php echo  $bannerDesktopUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php the_field('conteudo'); ?>

    <?php
      $groupBlockRegistrationTeacher = get_field('bloco_cadastro_de_docentes');
      $contentBlockRegistrationTeacher = $groupBlockRegistrationTeacher['conteudo'];
      $btnRegistrationTeacher = $groupBlockRegistrationTeacher['botao'];
      $btnTextRegistrationTeacher = $btnRegistrationTeacher['texto'];
      $btnLinkRegistrationTeacher = $btnRegistrationTeacher['link'];
    ?>
    <?php echo $contentBlockRegistrationTeacher; ?>
    <a href="<?php echo $btnLinkRegistrationTeacher;?>" target="_blank"
      class="template__button"><?php echo $btnTextRegistrationTeacher;?></a>
    <br>
	 <?php
      $groupBlockRegistrationTutors = get_field('bloco_cadastro_de_tutores');
      $contentBlockRegistrationTutors = $groupBlockRegistrationTutors['conteudo'];
      $btnRegistrationTutors = $groupBlockRegistrationTutors['botao'];
      $btnTextRegistrationTutors = $btnRegistrationTutors['texto'];
      $btnLinkRegistrationTutors = $btnRegistrationTutors['link'];
    ?>
    <?php echo $contentBlockRegistrationTutors ?>
    <a href="<?php echo $btnLinkRegistrationTutors;?>" target="_blank"
      class="template__button"><?php echo $btnTextRegistrationTutors;?></a>
    <br>
    <?php
      $groupBlockRegistrationAdministrative= get_field('bloco_cadastro_de_administrativo');
      $contentBlockRegistrationAdministrative = $groupBlockRegistrationAdministrative['conteudo'];
      $btnRegistrationAdministrative = $groupBlockRegistrationAdministrative['botao'];
      $btnTextRegistrationAdministrative = $btnRegistrationAdministrative['texto'];
      $btnLinkRegistrationAdministrative = $btnRegistrationAdministrative['link'];
    ?>
    <?php echo $contentBlockRegistrationAdministrative;?>
    <a href="<?php echo $btnLinkRegistrationAdministrative;?>" target="_blank"
      class="template__button template__button--beige"><?php echo $btnTextRegistrationAdministrative;?></a>
  </div>
</section>