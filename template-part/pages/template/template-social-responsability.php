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


    <div class="template-wisiwig" data-hide-text>
      <?php the_field('conteudo');?>

      <span data-show-text>Ler mais +</span>
    </div>
    <?php
      $contentConcept = get_field('conteudo_conceito');
      $titleConcept = $contentConcept['titulo'];
      $textConcept = $contentConcept['conteudo'];
    ?>
    <p class="template__subtitle"><?php echo $titleConcept?></p>

    <div class="hide-text-desktop template-wisiwig" data-hide-text>
      <?php echo $textConcept;?>

      <span data-show-text>Ler mais +</span>
    </div>
    <?php
      $contentBeMore = get_field('conteudo_ser_mais');
      $titleBeMore = $contentBeMore['titulo'];
      $textBeMore = $contentBeMore['conteudo'];
    ?>
    <p class="template__subtitle"><?php echo $titleBeMore;?></p>

    <div class="hide-text-desktop template-wisiwig" data-hide-text>
      <?php echo $textBeMore;?>
      <span data-show-text>Ler mais +</span>
    </div>
    <?php
      $contentUJOfGood = get_field('conteudo_unijorge_do_bem');
      $informations = $contentUJOfGood['informacoes'];
    ?>
    <p class="template__subtitle">Unijorge do Bem</p>
    <div class="hide-text-desktop hide-text-desktop--big" data-hide-text>
      <?php foreach($informations as $informationItem) : ?>
      <?php
        $informationImage = $informationItem['imagem'];
        $informationImageUrl = $informationItem['imagem']['url'];
        $informationImageAlt = $informationItem['imagem']['alt'];
        $informationText = $informationItem['conteudo'];
      ?>
      <div class="template__flex template__flex--seal">
        <img src="<?php echo $informationImageUrl;?>" alt="<?php $informationImageAlt;?>">

        <div>
          <?php echo $informationText;?>
        </div>
      </div>
      <?php endforeach;?>
      <?php
        $contentResponsibilitySeal =  $contentUJOfGood['conteudo_selo_de_responsabilidade'];
        $titleResponsibilitySeal = $contentResponsibilitySeal['titulo'];
        $imageResponsibilitySeal = $contentResponsibilitySeal['imagem'];
        $imageResponsibilitySealUrl = $imageResponsibilitySeal['url'];
        $imageResponsibilitySealAlt = $imageResponsibilitySeal['alt'];
        $firstTable = $contentResponsibilitySeal['tabela'];
      ?>
      <div class="template__flex template__flex--seal">
        <img src="<?php echo $imageResponsibilitySealUrl;?>" alt="<?php echo $imageResponsibilitySealAlt;?>">

        <div>
          <p class="template__paragraph template__paragraph--bold">
            <?php echo $titleResponsibilitySeal;?>
          </p>

          <div class="template__abmes">
            <?php foreach($firstTable as $firstTableItem) : ?>
            <?php
              $firstTableYear = $firstTableItem['ano'];
              $firstTableYesOrNo = $firstTableItem['sim_ou_nao'];
            ?>
            <div class="abmes__item">
              <p class="abmes__year"><?php echo $firstTableYear;?></p>
              <p class="abmes__text"><?php echo $firstTableYesOrNo;?></p>
            </div>
            <?php endforeach;?>
          </div>
        </div>
      </div>

      <span data-show-text>Ler mais +</span>
    </div>
    <?php
      $contentContact = get_field('conteudo_contato');
      $titleContact = $contentContact['titulo'];
      $descriptionContact = $contentContact['conteudo'];
    ?>
    <p class="template__subtitle"><?php echo $titleContact;?></p>

    <div class="template-wisiwig">
      <?php echo $descriptionContact;?>
    </div>

    <?php
      $contentProject = get_field('conteudo_projeto');
      $titleProject = $contentProject['titulo'];
      $descriptionProject = $contentProject['conteudo'];
    ?>
    <p class="template__subtitle"><?php echo $titleProject;?></p>
    <div class="template-wisiwig">
      <?php echo $descriptionProject;?>
    </div>
    </ul>
  </div>
</section>