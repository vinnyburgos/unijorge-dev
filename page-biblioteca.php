<?php include 'header-students.php' ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Biblioteca ?>


<main class="page page--template">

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
  <div class="library-page-intro">
    <div class="library-page__wrapper">
      <h1 class="library-page__title">
        <?php echo $titleIntro; ?>
      </h1>
      <p class="library-page__text">
        <?php echo $descriptionIntro; ?>
      </p>
    </div>
  </div>

  <section class="library-page">
    <div class="library-page__tabs" data-active-tab="biblioteca">
      <input type="radio" name="library-page-tab" id="biblioteca" checked />
      <label class="library-page__tab" for="biblioteca">Bibliotecas</label>

      <input type="radio" name="library-page-tab" id="acervo" />
      <label class="library-page__tab" for="acervo">Acervo</label>

      <input type="radio" name="library-page-tab" id="espaco-fisico" />
      <label class="library-page__tab" for="espaco-fisico">Espaço Físico</label>

      <input type="radio" name="library-page-tab" id="informatizacao" />
      <label class="library-page__tab" for="informatizacao">Informatização</label>

      <input type="radio" name="library-page-tab" id="normas-procedimentos"/>
      <label class="library-page__tab" for="normas-procedimentos">Normas e<br/> Procedimentos</label>

      <input type="radio" name="library-page-tab" id="orientacoes-gerais"/>
      <label class="library-page__tab" for="orientacoes-gerais">Orientações<br/> Gerais</label>

      <input type="radio" name="library-page-tab" id="servicos-oferecidos" />
      <label class="library-page__tab" for="servicos-oferecidos">Serviços<br/> Oferecidos</label>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="biblioteca">
      <?php include 'library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="acervo">
      <?php include 'acervo-library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="espaco-fisico">
      <?php include 'espaco-fisico-library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="informatizacao">
      <?php include 'informatizacao-library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="normas-procedimentos">
      <?php include 'normas-procedimentos-library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="orientacoes-gerais">
      <?php include 'orientacoes-gerais-library.php'; ?>
    </div>

    <div class="library-page__body library-page__body--diff" data-tab-content="servicos-oferecidos">
      <?php include 'servicos-oferecidos-library.php'; ?>
    </div>
</section>

  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>
