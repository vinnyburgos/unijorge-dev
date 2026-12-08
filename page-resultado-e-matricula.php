<?php get_header(); ?>
<?php // Template Name: Resultado e Matrícula
?>

<main class="page page--resultado-matricula">
  <section class="payment-offers">
    <div class="banner">
      <?php
      $groupBanner = get_field('banner');
      $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
      $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
      $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
      $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
      ?>
      <picture class="banner__image">
        <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl; ?>">
        <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
        <img src="<?php echo $bannerDesktopUrl; ?>" alt="<?php echo $bannerDesktopAltText; ?>">
      </picture>
    </div>
    <div class="result-and-registration__body">
      <div class="template-wisiwig">
        <?php the_field('conteudo'); ?>
      </div>
    </div>
  </section>
  <div class="admission__body" data-tab-content="enem" style="display: block !important;">
    <div class="admission__content" data-tab-content="admission-enem-2">
      <form class="admission__form" data-result-form="enem">
        <p class="admission__title">Digite o seu CPF para consultar o seu resultado e iniciar o processo de matrícula
        </p>

        <div class="form__input">
          <input type="text" placeholder="CPF" name="cpf" required mask="cpf" />
        </div>

        <button class="admission__button">Acessar</button>
      </form>
    </div>
  </div>
  <div class="result-and-registration__result result-and-registration__result--not-subscription">
    <h2>Sua inscrição não foi localizada.</h2>
    <a class="btn btn--blue" href="/resultado-e-matricula">Clique aqui para realizar uma nova consulta </a>
  </div>
  
</main>
<?php include 'chat.php'; ?>
<?php include 'modais.php'; ?>

<?php get_footer(); ?>
