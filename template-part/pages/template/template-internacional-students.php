<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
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
      <?php the_field('conteudo');?>
    </div>

    <div data-hide-text>

      <p class="template__subtitle template__subtitle--black">
        <?php the_field('titulo_partnerts_universities'); ?>
      </p>

      <p class="template__paragraph">
        <a href="<?php echo the_field('link_partners_universities');?>"
          class="template__link template__link--blue">Check here</a><br />
        <?php the_field('texto_partners_universities');?>
      </p>

      <p class="template__subtitle template__subtitle--black">
        <?php the_field('titulo_documentos_requisitados');?>
      </p>

      <?php
        $groupLinksRequiredDocuments = get_field('link_documentos_requisitados');
        $archiveSpanish = $groupLinksRequiredDocuments['arquivo_espanhol'];
        $archiveEnglish = $groupLinksRequiredDocuments['arquivo_em_ingles'];
      ?>
      <p class="template__paragraph">
        <a href="<?php echo $archiveSpanish['url'];?>" class="template__link template__link--blue">Spanish</a>
        <a href="<?php echo $archiveEnglish['url'];?>" class="template__link template__link--blue">English</a><br />

        <?php the_field('texto_documentos_requisitados');?>
      </p>

      <p class="template__subtitle template__subtitle--black"><?php the_field('titulo_universidades_parceiras');?></p>
      <?php
        $archivePartnersUniversitys = get_field('arquivo_universidades_parceiros');
      ?>
      <a href="<?php echo $archivePartnersUniversitys['url'];?>" class="template__link template__link--blue">
        Confira aqui
      </a>

      <p class="template__paragraph">
        <?php the_field('texto_universidades_parceiras'); ?>
      </p>

      <p class="template__subtitle template__subtitle--black"><?php the_field('titulo_documentacao_exigida');?></p>
		
		<?php $archivePortuguese = get_field('arquivo_documentacao_exigida'); ?>
      <a href="<?php echo $archivePortuguese['url']; ?>" class="template__link template__link--blue">Português</a>

      <div class="template-wisiwig">
        <?php echo the_field('conteudo_contato');?>
      </div>

      <span data-show-text>Ler mais +</span>
    </div>
    <br>
    <div data-hide-text>
      <div class="template-wisiwig">
        <?php the_field('conteudo_acordo_de_estudos');?>
      </div>
      <br>
      <a href="<?php the_field('link_acordo_de_estudos');?>" class="template__link template__link--blue">
        Undergraduate Degrees and Courses List offered by Unijorge
      </a>
      <br>
      <div class="template-wiswig">
        <?php the_field('segundo_conteudo_de_acordo_de_estudos'); ?>
      </div>
      <a href="<?php the_field('segundo_link_acordo_de_estudos');?>" class="template__link template__link--blue">Confira as
        graduações e matérias oferecidas pela
        Unijorge</a>
      <span data-show-text>Ler mais +</span>
    </div>
    <div class="template-wisiwig" data-hide-text>
      <?php the_field('conteudo_intercambio_unijorge');?>
      <?php
        $linkGringoAmigo = get_field('link_gringo_amigo');
      ?>
      <a href="<?php echo $linkGringoAmigo;?>" class="template__link template__link--blue">Confira aqui</a>
      <span data-show-text>Ler mais +</span>
    </div>
  </div>
</section>