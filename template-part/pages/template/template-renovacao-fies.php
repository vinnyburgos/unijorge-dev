<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="renovation">
  <?php
    $groupBanner = get_field("banner");
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
  <div class="banner">
    <picture class="banner__image">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAlt; ?>">
    </picture>
  </div>

  <?php
    $groupIntro = get_field("introducao");
    $titleIntro = $groupIntro['titulo_intro'];
    $descriptionIntro = $groupIntro['descricao_intro'];
  ?>
  <div class="renovation-intro">
    <div class="renovation__wrapper">
      <h1 class="renovation__title">
        <?php echo $titleIntro; ?>
      </h1>
      <p class="renovation__text">
        <?php echo $descriptionIntro; ?>
      </p>
    </div>
  </div>

  <?php
    $groupRenovation = get_field("renovacao_fies");
    $paragraphRenovation = $groupRenovation['paragrafo'];
    $btnText = $groupRenovation['texto_do_link'];
    $btnUrl = $groupRenovation['url_do_link'];
    $accordion = $groupRenovation['lista_de_passos'];
  ?>
  <div class="renovation__body">

    <p class="renovation__paragraph">
      <?php echo $paragraphRenovation; ?>
    </p>

    <a class="renovation__link" href="<?php echo $btnUrl; ?>">
      <?php echo $btnText; ?>
    </a>

    <div class="accordion-container accordion-container--renovation">
      <?php foreach($accordion as $itemAccordion) : ?>
        <?php
          $titleItemAccordion = $itemAccordion['titulo_do_passo'];
          $textItemAccordion = $itemAccordion['descricao_do_passo'];
        ?>
        <div class="accordion">
          <p class="accordion__header">
            <?php echo $titleItemAccordion; ?>
          </p>
          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $textItemAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</section>
