<?php
  $courseId = get_the_ID();
  $pathToImages = get_template_directory_uri() . '/dist/images/';
  $fieldsPresencial = $args['fieldsModalityPresential'];
  $fieldsEad = $args['fieldsModalityEad'];
  $fieldsSemiPresential = $args['fieldsModalitySemiPresential'];
  $fieldsCourse = $args['fieldsCourse'];
  $discountPhrasePresenital = $fieldsPresencial['texto_de_apoio_inscricoes_abertas'];
  $categories = get_the_category($courseId);
  $categoryTypeCourseId = get_cat_ID('Tipos de Cursos');
  function filterTypeCourseByName($objectCategory) {
  $categoryTypeCourseId = get_cat_ID('Tipos de Cursos');
    if($objectCategory->category_parent === $categoryTypeCourseId) {
      return $objectCategory;
    }
  }
  $typeCourse = array_shift(array_values(array_filter($categories, "filterTypeCourseByName")))->name;
  $courseName = get_the_title();
  $phraseSupport = $fieldsCourse['frase_de_apoio'];
  $isSubscriptionOpenedPresential = $fieldsPresencial['inscricoes_abertas'];
  $subscriptionOpenedPresentialTextSupport = $fieldsPresencial['texto_de_apoio_inscricoes_abertas'];
  $isSubscriptionOpenedEad = $fieldsEad['inscricoes_abertas'];
  $subscriptionOpenedEadTextSupport = $fieldsEad['texto_de_apoio_inscricoes_abertas'];
  $isSubscriptionOpenedSemiPresential = $fieldsSemiPresential['inscricoes_abertas'];
  $subscriptionOpenedSemiPresentialTextSupport = $fieldsSemiPresential['texto_de_apoio_inscricoes_abertas'];
  $validatorsImagesPresential = $fieldsPresencial['imagens_dos_validadores'];
  $validatorsImagesEad = $fieldsEad['imagens_dos_validadores'];
  $validatorsImagesSemiPresential = $fieldsSemiPresential['imagens_dos_validadores'];
?>
<div class="course-intro">
    <?php if($isSubscriptionOpenedPresential && $subscriptionOpenedPresentialTextSupport) : ?>
        <div data-intro-info-modality="presential" class="course-intro__discount">
            <?php echo strpos($subscriptionOpenedPresentialTextSupport, "<p style='color:#014C84;>'") === false ? '<p>' . $subscriptionOpenedPresentialTextSupport . '</p>' : $subscriptionOpenedPresentialTextSupport; ?>
        </div>
    <?php endif; ?>
    <?php if($isSubscriptionOpenedEad && $subscriptionOpenedEadTextSupport) : ?>
        <div data-intro-info-modality="ead" class="course-intro__discount">
            <?php echo strpos($subscriptionOpenedEadTextSupport, "<p style='color:#014C84;>'") === false ? '<p>' . $subscriptionOpenedEadTextSupport . '</p>' : $subscriptionOpenedEadTextSupport; ?>
        </div>
    <?php endif; ?>
    <?php if($isSubscriptionOpenedSemiPresential && $subscriptionOpenedSemiPresentialTextSupport) : ?>
        <div data-intro-info-modality="semipresential" class="course-intro__discount">
            <?php echo strpos($subscriptionOpenedSemiPresentialTextSupport, "<p style='color:#014C84;>'") === false ? '<p>' . $subscriptionOpenedSemiPresentialTextSupport . '</p>' : $subscriptionOpenedSemiPresentialTextSupport; ?>
        </div>
    <?php endif; ?>
    <style>
    .course-intro__discount {
        width: 100%;
        height: auto;
        background: #FFEFDC;
        color: #000;
        z-index: 9999;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        -webkit-box-orient: vertical;
        -ms-flex-direction: column;
        flex-direction: column;
        padding: 10px 35px;
        font-weight:600;
    }

    @media (min-width: 900px) {
        .course-intro__discount {
            position: absolute;
            top: 0;
            right: 0;
            display: inline!important;
            width: 330px;
            padding: 20px 30px;
        }
    }

    a .course-intro__discount {
        color: #000!important;
    }
    </style>
  <div class="course-intro__banner">
    <div class="course-intro__image">
      <picture>
        <?php
          $bannerDesktop = $fieldsCourse['banner_desktop']['url'];
          $bannerMobile = $fieldsCourse['banner_mobile']['url'];
        ?>
        <?php if($bannerDesktop) : ?>
        <source media="(min-width:900px)" srcset="<?php echo $bannerDesktop;?>">
        <?php endif;?>
        <?php if($bannerMobile) : ?>
        <img src="<?php echo $bannerMobile;?>'?>" alt="tag">
        <?php endif; ?>
        <?php if(!$bannerDesktop) : ?>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'placeholder-images/1440x363.png';?>"">
        <?php endif; ?>
        <?php if(!$bannerMobile) : ?>
        <img src=" <?php echo $pathToImages . 'placeholder-images/375x326.png';?>" alt="<?php echo $courseName;?>">
        <?php endif;?>
      </picture>
    </div>

    <?php if($isSubscriptionOpenedPresential) : ?>
    <h2 data-intro-info-modality="presential" class="course-intro__status course-intro__status--open">Inscrições Abertas
    </h2>
    <?php endif;?>
    <?php if($isSubscriptionOpenedEad) : ?>
    <h2 data-intro-info-modality="ead" class="course-intro__status course-intro__status--open">Inscrições Abertas</h2>
    <?php endif;?>
    <?php if($isSubscriptionOpenedSemiPresential) : ?>
    <h2 data-intro-info-modality="semipresential" class="course-intro__status course-intro__status--open">Inscrições
      Abertas</h2>
    <?php endif;?>
    <?php if($typeCourse === 'Pós-graduação') : ?>
    <?php $isMBA = get_field('mba'); if($isMBA) : ?>
    <span class="course-intro__label" aria-labelledby="titulo-curso-intro"> MBA em</span>
    <?php /*LAB!*/ $titulo_h1_lab .= 'MBA em ' ?>
    <?php endif; ?>
    <?php if(!$isMBA) : ?>
    <span class="course-intro__label" aria-labelledby="titulo-curso-intro"><?php echo $typeCourse;?> em</span>
    <?php /*LAB!*/ $titulo_h1_lab .= $typeCourse.' em ' ?>
    <?php endif; ?>
    <?php endif; ?>
    <?php if($typeCourse !== 'Pós-graduação') : ?>
    <span class="course-intro__label" aria-labelledby="titulo-curso-intro"><?php echo $typeCourse;?> em</span>
    <?php /*LAB!*/ $titulo_h1_lab .= $typeCourse.' em ' ?>
    <?php endif; ?>
    <?php if($courseName) : ?>
    <h1 class="course-intro__title" aria-labelledby="titulo-curso"><?php echo $courseName;?></h1>
    <?php /*LAB!*/ $titulo_h1_lab .= $courseName.' '; echo '<p style="display: none;">'.$titulo_h1_lab.'</p>' ?>
    <?php endif;?>
    <?php if($phraseSupport) : ?>
    <h2 class="course-intro__subtitle"><?php echo $phraseSupport;?></h2>
    <?php endif; ?>
  </div>

  <?php get_template_part('template-part/pages/course/course', 'types');?>

  <p class="course-intro__text">Toda a qualidade com a experiência que<br /> a convivência nos Campi possibilita.</p>

  <div data-intro-info-modality="presential" class="course-intro__tags">
    <?php if($validatorsImagesPresential) : ?>
    <?php foreach ($validatorsImagesPresential as $validatorImagePresential) : ?>
    <?php
        $validatorImageDesktop = $validatorImagePresential['imagem_desktop']['url'];
        $validatorImageMobile = $validatorImagePresential['imagem_mobile']['url'];
        // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
      ?>
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop;?>">
        <img src="<?php echo $validatorImageMobile;?>" alt="<?php echo $validatorImageAltText;?>">
      </picture>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div data-intro-info-modality="ead" class="course-intro__tags">
    <?php if($validatorsImagesEad) : ?>
    <?php foreach ($validatorsImagesEad as $validatorImageEad) : ?>
    <?php
      $validatorImageDesktop = $validatorImageEad['imagem_desktop']['url'];
      $validatorImageMobile = $validatorImageEad['imagem_mobile']['url'];
      // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
    ?>
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop;?>">
        <img src="<?php echo $validatorImageMobile;?>" alt="<?php echo $validatorImageAltText;?>">
      </picture>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div data-intro-info-modality="semipresential" class="course-intro__tags">
    <?php if($validatorsImagesSemiPresential) : ?>
    <?php foreach ($validatorsImagesSemiPresential as $validatorImageSemiPresential) : ?>
    <?php
      $validatorImageDesktop = $validatorImageSemiPresential['imagem_desktop']['url'];
      $validatorImageMobile = $validatorImageSemiPresential['imagem_mobile']['url'];
      // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
    ?>
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop;?>">
        <img src="<?php echo $validatorImageMobile;?>" alt="<?php echo $validatorImageAltText;?>">
      </picture>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>