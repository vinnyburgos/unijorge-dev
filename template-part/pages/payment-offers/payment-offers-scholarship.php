<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="payment-offers">
  <div class="banner">
    <!-- <h1 class="banner__title">Bolsas de estudo</h1> -->
    <?php
      $groupBanner = get_field('banner');
      $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
      $bannerDesktopAlt = $groupBanner['banner_desktop']['alt'];
      $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
      $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
    ?>
    <picture class="banner__image">
      <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
      <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAlt;?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div class="template-wisiwig">
      <?php the_field('conteudo'); ?>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="prouni">
      <input type="radio" name="payment-offers-scholarship" id="prouni" checked />
      <label class="payment-offers__tab" for="prouni">ProUni</label>
      <h3 style="display: none;">ProUni</h3>

      <input type="radio" name="payment-offers-scholarship" id="programa-de-beneficios" />
      <label class="payment-offers__tab" for="programa-de-beneficios">Programa<br /> de
        Benefícios</label>
        <h3 style="display: none;">Programa de Benefícios</h3>
    </div>

    <div class="payment-offers__content" data-tab-content="prouni">
      <div>
        <?php
          $groupTabProUni = get_field('aba_prouni');
          $firstTextGroup = $groupTabProUni['primeiro_texto'];
          $firstTextTitle = $firstTextGroup['titulo'];
          $firstTextDescription = $firstTextGroup['texto'];
        ?>
        <p class="payment-offers__subtitle"><?php echo $firstTextTitle;?></p>

        <p class="payment-offers__paragraph">
          <?php echo $firstTextDescription;?>
        </p>
        <?php
          $groupInformationProof = $groupTabProUni['comprovacao_de_informacao'];
          $titleInformationProof = $groupInformationProof['titulo'];
          $listInformationProof = $groupInformationProof['lista_de_informacoes'];
        ?>
        <p class="payment-offers__subtitle"><?php echo $titleInformationProof;?></p>

        <ul class="payment-offers__list payment-offers__list--decimal">
          <?php foreach($listInformationProof as $listInformationProofItem) : ?>
          <?php
            $informationText = $listInformationProofItem['informacao'];
            $informationLink = $listInformationProofItem['link'];
          ?>
          <li>
            <p class="payment-offers__paragraph"><?php echo $informationText;?></p>
            <?php if($informationLink) : ?>
            <a href="<?php echo $informationLink;?>" class="payment-offers__link">Conferir listagem de documentos
              aqui</a>
            <?php endif;?>
          </li>
          <?php endforeach;?>
        </ul>
        <?php
          $groupIWasSelected = $groupTabProUni['bloco_fui_selecionadoa_e_agora'];
          $titleIWasSelected = $groupIWasSelected['titulo'];
          $textIWasSelected = $groupIWasSelected['texto'];
          $linkIWasSelected = $groupIWasSelected['link'];
        ?>
        <p class="payment-offers__subtitle"><?php echo $titleIWasSelected;?></p>

        <p class="payment-offers__paragraph">
          <?php echo $textIWasSelected;?>
          <br /><br />
        </p>

        <a href="<?php echo $linkIWasSelected;?>" class="payment-offers__link">Processo seletivo ProUni</a>
      </div>

      <div>
        <?php
          $imageTableSchedule = $groupTabProUni['imagem_da_tabela_cronograma'];
          $descriptionTableSchedule = $groupTabProUni['descricao_da_tabela'];
          $imageTableScheduleUrl = $imageTableSchedule['url'];
          $imageTableScheduleAlt = $imageTableSchedule['alt'];
        ?>
        <div class="payment-offers__table full">
          <img src="<?php echo $imageTableScheduleUrl;?>" alt="<?php echo $imageTableScheduleAlt;?>">
        </div>

        <p class="payment-offers__paragraph">
          <br /><br />
          <?php echo $descriptionTableSchedule;?>
        </p>
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="programa-de-beneficios">
      <?php
        $groupTabProgramBenefits = get_field('aba_programa_de_beneficios');
        $contentProgramBenefits = $groupTabProgramBenefits['conteudo'];
      ?>
      <div class="template-payment-offers">
        <?php echo $contentProgramBenefits;?>
        <?php
          $btnSimulator = $groupTabProgramBenefits['botao'];
          $textBtnSimulator = $btnSimulator['texto'];
          $linkBtnSimulator = $btnSimulator['link'];
        ?>
        <a href="<?php echo $linkBtnSimulator;?>" target="_blank"
          class="discount-cta__button btn btn--newBlue"><?php echo $textBtnSimulator;?></a>
      </div>
    </div>
  </div>
</section>