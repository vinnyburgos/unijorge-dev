<?php get_header(); ?>
<?php // Template Name: Seja Nosso Parceiro EAD ?>
<main class="page page--template">
  <div class="banner banner--without-text">
    <picture class="banner__image">
      <?php
        $groupBanner = get_field('banner');
        $bannerDesktopData = $groupBanner['banner_desktop'];
        $bannerDesktopUrl = $bannerDesktopData['url'];
        $bannerDesktopAltText = $bannerDesktopData['alt'];
        $bannerMobileData = $groupBanner['banner_mobile'];
        $bannerMobileUrl = $bannerMobileData['url'];
        $bannerMobileAltText = $bannerMobileData['alt'];
      ?>
      <source media="(min-width: 900px)" srcset="<?php echo $bannerDesktopUrl;?>">
      <img src="<?php echo $bannerMobileUrl;?>" alt="<?php echo $bannerMobileAltText;?>">
    </picture>
  </div>
  <?php
    $contentPage = get_field('conteudo');
  ?>
  <section class="content template__body">
	<a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template__content template-wisiwig">
      <?php echo $contentPage;?>
    </div>
    <?php
      $reasonsPartnerList = get_field('motivos_para_ser_parceiro');
    ?>
    <?php if($reasonsPartnerList) : ?>
    <ul class="be-our-ead-partner__reasons-list">
      <?php foreach($reasonsPartnerList as $reasonsPartnerItem) : ?>
      <?php
        $reasonPartnerIconData = $reasonsPartnerItem['icone'];
        $reasonPartnerIconUrl = $reasonPartnerIconData['url'];
        $reasonPartnerIconAltText = $reasonPartnerIconData['alt'];
        $reasonPartnerText = $reasonsPartnerItem['texto'];
      ?>
      <li class="be-our-ead-partner__item">
        <img class="be-our-ead-partner__icon" src="<?php echo $reasonPartnerIconUrl;?>"
          alt="<?php echo $reasonPartnerIconAltText;?>">
        <p class="be-our-ead-partner__text">
          <?php echo $reasonPartnerText;?>
        </p>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
  <section class="content template__body">
    <?php
      $contentEntrepreneurProfileGroup = get_field('secao_perfil_empreendedor');
      $entrepreneurProfileTitle = $contentEntrepreneurProfileGroup['titulo'];
      $entrepreneurProfileText = $contentEntrepreneurProfileGroup['texto'];
    ?>
    <div class="template__content template-wisiwig">
      <h3><?php echo $entrepreneurProfileTitle;?></h3>
      <p><?php echo $entrepreneurProfileText;?></p>
    </div>
  </section>
  <section>
    <section class="information-for-contact">
      <h2 class="information-for-contact__title">Informações Para Contato</h2>
      <form class="information-for-contact__form" id="be-our-partner_form">
        <div class="information-for-contact__inputs-container">
          <div class="input-container">
            <input type="text" placeholder="Nome" name="name" required>
          </div>
          <div class="input-container">
            <input type="email" placeholder="E-mail" name="email" required>
          </div>
          <div class="input-container">
            <input type="text" placeholder="Telefone" name="tel" class="mask-phone" >
          </div>
          <div class="input-container">
            <input type="text" placeholder="Celular" name="mobile" class="mask-phone">
          </div>
          <div class="input-container">
            <input type="text" placeholder="CEP" name="postcode" class="mask-postcode" required>
          </div>
          <div class="input-container">
            <input type="text" placeholder="Cidade" name="city" required>
          </div>
          <div class="input-container input-container--radio">
            <p class="input-container__phrase">Possui experiência na área educacional?</p>
            <div class="input-container__input-group">
              <div class="input-container__radio">
                <input type="radio" name="has_experience" id="has_experience_sim" value="Sim" required>
                <label for="has_experience_sim">Sim.</label>
              </div>
              <div class="input-container__radio">
                <input type="radio" name="has_experience" id="has_experience_nao" value="Nao" required>
                <label for="has_experience_nao">Não.</label>
              </div>
            </div>
          </div>
        </div>
        <button class="information-for-contact__submit btn btn--newBlue">Enviar</button>
      </form>
    </section>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const btn = document.querySelector('.information-for-contact__submit.btn.btn--newBlue');
        if (btn) {
          btn.addEventListener('click', function () {
            dataLayer.push({
              "event": "FORM_EAD_PARTNER"
            });
          });
        }
      });
    </script>
  </section>
  <?php include 'doubts.php';?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
