<?php
global $isTestEnvironment;
$pathToImages = get_template_directory_uri() . '/dist/images/';
$pathToArchives = get_template_directory_uri() . '/dist/archives/';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <?php if (!$isTestEnvironment) : ?>
    <!-- Google Tag Manager -->
    <script>
      (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
          'gtm.start': new Date().getTime(),
          event: 'gtm.js'
        });
        var
          f = d.getElementsByTagName(s)[0],
          j = d.createElement(s),
          dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
          'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'GTM-PCQB5X');
    </script>
    <!-- End Google Tag Manager -->
  <?php endif; ?>
  <?php if ($isTestEnvironment): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>UNIJORGE</title>
  <meta name="adopt-website-id" content="a256c8fa-5498-4e80-8d7a-f502272f510f" />
  <script src="//tag.goadopt.io/injector.js?website_code=a256c8fa-5498-4e80-8d7a-f502272f510f"
    class="adopt-injector"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css"
    integrity="sha512-bkB9w//jjNUnYbUpATZQCJu2khobZXvLP5GZ8jhltg7P/dghIrTaSJ7B/zdlBUT0W/LXGZ7FfCIqNvXjWKqCYA=="
    crossorigin="anonymous" />
  <?php wp_head(); ?>
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="shortcut icon" href="<?php echo $pathToArchives . 'favicon.ico'; ?>" type="image/ico">

  <script type="text/javascript">
    function getCookie(name) {
      var value = `; ${document.cookie}`;
      var parts = value.split(`; ${name}=`);
      if (parts.length === 2) return parts.pop().split(";").shift();
    }
  </script>

</head>

<body>
  <?php
  if ($isTestEnvironment) {
    echo "<div style='position: fixed; top: 0; left: 0; color: red; z-index: 9999999;'>Ambiente de teste</div>";
  }
  ?>
  <div class="modal-overlay"></div>
  <header class="header header--students">
    <div class="header__wrapper">
      <div class="header__content">
        <div class="header__logo">
          <a href="/">
            <img src="<?php echo $pathToImages . 'header_logo.svg'; ?>" alt="Unijorge">
            <h1 style="display: none;">Unijorge</h1>
          </a>
        </div>

        <!--div class="header__search"></div-->

        <a href="/" class="header__aluno">
          ÁREA DO<br /> CANDIDATO
        </a>

        <div class="header__open"></div>

        <div class="header__menu">
          <div class="menu__item">
            <p class="menu__title">A UNIJORGE</p>
            <div class="menu__content" style="transform: translateY(89.1%);padding-bottom:20px">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <div class="boxes__grid__boxes">
                    <a href="/centro-de-carreiras" class="box">
                      <p class="box__title box__title2" style="font-size:21px;">AVALIAÇÕES MEC</p>
                    </a>
                    <a href="/codigo-de-etica/" class="box">
                      <p class="box__title" style="font-size:21px;">CÓDIGO DE ÉTICA</p>
                    </a>
                    <a href="/biblioteca" class="box">
                      <p class="box__title" style="font-size:21px;">BIBLIOTECA</p>
                    </a>
                    <a href="/instituto-de-saude" class="box">
                      <p class="box__title" style="font-size:21px;">INSTITUTO DE SAÚDE</p>
                    </a>
                    <a href="/laboratorios" class="box">
                      <p class="box__title" style="font-size:21px;">LABORATÓRIOS</p>
                    </a>
                    <a href="/responsabilidade-social" class="box">
                      <p class="box__title" style="font-size:21px;">Responsabilidade Social e Extensão</p>
                    </a>
                    <a href="/cpa" class="box">
                      <p class="box__title" style="font-size:21px;">CPA - Comissão Própria de Avaliação</p>
                    </a>
                    <a href="/acessibilidade" class="box">
                      <p class="box__title" style="font-size:21px;">Acessibilidade</p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="menu__item">
            <a href="<?php echo esc_url( home_url('/wp-content/uploads/2026/06/Calendarios-1-1.pdf') ); ?>">
              <p class="menu__title">CALENDÁRIO</p>
            </a>
          </div>

          <div class="menu__item">
            <p class="menu__title">FINANCIAMENTOS E BOLSAS</p>

            <div class="menu__content" style="transform: translateY(80.5%); text-align:left !important; padding-bottom: 20px!important;">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <div class="boxes__grid">
                    <a href="/renovacao-fies" class="box" style="height: 75px!important; text-align:left !important;">
                      <p class="box__title box__title2">FIES</p>
                    </a>

                    <a href="/financiamento/?financingForm=pravaler" class="box" style="height: 75px!important; text-align:left !important;">
                      <p class="box__title box__title2">PRAVALER</p>
                    </a>

                    <a href="/bolsa-de-estudos/?bagStudy=prouni" class="box" style="height: 75px!important; text-align:left !important;">
                      <p class="box__title box__title2">PROUNI</p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="menu__item">
            <a href="https://unijorge.edu.br/centro-de-carreiras">
              <p class="menu__title">ESTÁGIO</p>
            </a>
          </div>

          <div class="menu__item">
            <p class="menu__title">SERVIÇOS</p>

            <div class="menu__content" style="transform: translateY(81.2%); padding-bottom: 20px!important;">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <div class="boxes__grid">
                    <a href="https://graduacao.unijorge.edu.br/dist/pdf/Calendario_Academico_2023_1.pdf" class="box"
                      style="height: 75px!important;">
                      <p class="box__title box__title2">NÚCLEOS INSTITUCIONAIS</p>
                    </a>

                    <a href="/nucleos-de-pratica-uj" class="box"
                      style="height: 75px!important;">
                      <p class="box__title box__title2">NÚCLEOS DE PRÁTICA</p>
                    </a>

                    <a href="/alunos-diplomados/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">ALUNOS DIPLOMADOS</p>
                    </a>

                    <a href="/renovacao-fies" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">ENADE</p>
                    </a>

                   <!--  <a href="https://sistemas1.unijorge.edu.br:8443/SistemaEventos/login.jsf" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">EMISSÃO DE CERTIFICADOS</p>
                    </a> -->
                    <a href="https://www.unijorge.edu.br/boas-vindas/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">VIDA ACADÊMICA</p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="menu__item">
            <a href="https://www.unijorge.edu.br/perguntas-frequentes">
              <p class="menu__title">FAQ</p>
            </a>
          </div>
        </div>

        <div class="header__links">
          <a href="https://eventos.unijorge.com.br/eventos/" class="header__link">Eventos</a>
          <a href="/noticias" class="header__link">Notícias</a>
          <a href="/atendimento" class="header__link">Atendimento (71) 3206-8000</a>
          <!--a href="" class="header__link">Setores e Horários</a-->
          <a href="/sedes" class="header__link">Campi/Unidades</a>
        </div>


        <div class="header__buttons">
          <div class="dropdown-2">
            <button class="header__button header__button--pink" style="border: none;">REMATRÍCULA</button>
            <div class="dropdown-2-content" style="z-index:99;">
              <a style="margin-left: 8px; margin-right: 0;" target='_blank' href="https://portalaluno.unijorge.edu.br/" class="login-inside">PÓS-GRADUAÇÃO</a>
              <a style="margin-left: 8px; margin-right: 0;" target='_blank' href="https://portalaluno.unijorge.edu.br/Login" class="login-inside">GRADUAÇÃO</a>
            </div>
          </div>
          <a href="#informacoes" rel="modal:open" class="header__button header__button--blue">REINGRESSO</a>
        </div>

        <div class="header__actions">
          <a class="header__home-alunos" href="https://www.unijorge.edu.br/">PÁGINA INICIAL</a>
          <div class="dropdown">
            <button class="login"><img src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu">LOGIN</button>
            <div class="dropdown-content" style="z-index:99;">
              <a style="margin-left: -17px; margin-right: 0;" target='_blank' href="https://portalaluno.unijorge.edu.br/" class="login-inside">ALUNO</a>
              <a style="margin-left: 0; margin-right: 0;" target='_blank' href="https://portalprofessor.unijorge.edu.br/Login" class="login-inside">PROFESSOR</a>
            </div>
          </div>

        </div>

        <!--div class="header__buttons justify-content-end">
          <div id="dropdown-mobile" class="dropdown">
            <button class="login" onclick="window.open('https://hportalaluno.unijorge.edu.br/');"><img src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu">LOGIN</button>
          </div>
          <a href="/ingresso?wayForm=reingresso" class="header__button header__button--blue">REINGRESSO</a>
          <div class="header__actions">
            <div class="dropdown">
            <div id="dropdown-desktop" class="dropdown">
              <button class="login" onclick="window.open('https://hportalaluno.unijorge.edu.br/');"><img src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu">LOGIN</button>
            </div>
          </div>
        </div-->
      </div>
    </div>
    </div>

  </header>





  <style>
    #dropdown-mobile {
      display: none;
    }

    #dropdown-desktop {
      display: block;
    }

    @media (max-width:900px) {
      #dropdown-mobile {
        display: block;
      }

      #dropdown-desktop {
        display: none;
      }
    }

    .login-boneco-menu {
      height: 15px;
      margin-right: 5px;
    }

    .login-inside::before {
      content: '';
      display: inline-flex;
      width: 13px;
      min-width: 13px;
      height: 13px;
      background: #014c84 !important;
      border-radius: 50%;
      margin: 0 5px -2px 0;
    }

    @media (min-width: 1280px) {
      .header__menu .menu__boxes .boxes__item--small .box {
        width: 205px;
      }

      .header__menu .menu__list {
        padding: 20px 0 25px 30px;
      }

      .header__menu .menu__list .list__title {
        font-size: 16px;
      }
    }

    @media (min-width: 900px) {

      .header {
        min-height: 80px;
      }

      .header__wrapper {
        max-height: 80px;
      }

      .header__logo {
        border-right: transparent;
        height: 80%;
      }

      .header__links {
        height: 80%;
      }

      .header__links::after {
        background: transparent;
      }

      .header__menu .menu__title {
        height: 70%;
        margin-top: -8px;
        font-size: 10pt;
      }

      .header__actions {
        margin-left: -35px;
        width: 100%;
      }

      .header__home-alunos {
        width: 100%;
      }

      .dropdown {
        width: 100%;
      }

      .header__actions a {
        height: 80%;
        width: 100% !important;
      }

      .header__actions a.login {
        border: none;
      }

      a.menu__link {
        height: auto !important;
      }

      .header__button {
        height: 90%;
        margin-top: -16px;
        z-index: 99;
      }

      .header__menu .menu__link::after {
        display: none;
      }

      .header__menu .menu__link {
        height: 100%;
      }

      .dropdown-login {
        position: relative;
        display: inline-block;
      }

      .header__link:hover {
        text-decoration: underline !important;
      }

      .header__home-alunos {
        color: #707070 !important;
      }

      .header__home-alunos:hover {
        text-decoration: underline !important;
      }

      /* Dropdown Button */
      .dropbtn {
        background-color: #04AA6D;
        color: white;
        padding: 16px;
        font-size: 15px;
        border: none;
      }

      /* The container <div> - needed to position the dropdown content */
      .dropdown {
        position: relative;
        display: inline-block;
        height: 80%;
        width: 100%;
      }

      .dropdown:hover {
        cursor: pointer !important;
        background-color: #F3F3F3;
      }

      /* Dropdown Content (Hidden by Default) */
      .dropdown-content {
        display: none;
        position: absolute;
        background-color: #F3F3F3;
        min-width: 155px;
        z-index: 10;
        margin-top: -4px;
        margin-left: 0;
      }

      /* Links inside the dropdown */
      .dropdown-content a {
        color: #707070;
        padding: 12px 30px;
        text-decoration: none;
        display: flex;
      }

      /* Change color of dropdown links on hover */
      .dropdown-content a:hover {
        cursor: pointer !important;
      }

      /* Show the dropdown menu on hover */
      .dropdown:hover .dropdown-content {
        display: block;
      }

      /* Change the background color of the dropdown button when the dropdown content is shown */
      .dropdown:hover .dropbtn {
        background-color: #F3F3F3;
        cursor: pointer !important;
      }

      .header__menu .menu__content {
        transform: translateY(95.2%);
      }

      .login {
        border: none;
        background-color: transparent;
        color: #707070;
        font-family: Neutro, sans-serif;
        height: 100%;
        width: 100%;
        font-size: 15px;
        font-weight: 500;
        margin-top: 0;
      }

      .header__menu .menu__boxes {
        padding: 20px 39px 5px !important;
      }

      .header__menu .menu__boxes .box {
        height: 100px !important;
      }



      .header__menu .menu__boxes .box {
        margin: 5px 5px 0 0 !important;
      }

      .header__menu .menu__boxes .box {
        height: 60px !important;
      }

      .header__menu .menu__boxes .boxes__item--small .box {
        padding: 5px !important;
      }

      .header__menu .menu__buttons {
        border-top: none !important;
      }

      .header__menu .menu__doubt {
        border-top: none !important;
        margin-top: -300px;
      }

      .header__menu .menu__content--cursos .menu__boxes {
        padding: 20px 0 0 20px !important;
      }

      .header__menu .menu__boxes .boxes__item--small .boxes__grid {
        max-width: 650px !important;
      }

      .menu__boxes .box__title {
        font-size: 20px !important;
        text-transform: uppercase;
        color: #fff;
        font-style: normal;
        font-weight: 700;
        margin-left: auto;
        text-align: right;
        line-height: 1 !important;
        margin-right: 90px !important;
      }

      .header__menu .menu__boxes .box {
        height: 70px !important;
        width: 195px !important;
      }

      .menu__boxes .box__title {
        font-size: 18px !important;
      }

      .header__link,
      .header__links {
        font-size: 13px !important;
      }
    }

    @media (max-width: 900px) {
      .header {
        top: 25px;
      }
    }

    /* The container <div> - needed to position the dropdown content */
    .dropdown {
      position: relative;
      display: inline-block;
      height: 80%;
      width: 50%;
    }

    .dropdown:hover {
      cursor: pointer !important;
      background-color: #F3F3F3;
    }

    /* Dropdown Content (Hidden by Default) */
    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #F3F3F3;
      min-width: 160px;
      z-index: 10;
      margin-top: -4px;
      margin-left: -27px;
    }

    /* Links inside the dropdown */
    .dropdown-content a {
      color: #707070;
      padding: 12px 16px;
      text-decoration: none;
      display: flex;
    }

    /* Change color of dropdown links on hover */
    .dropdown-content a:hover {
      cursor: pointer !important;
    }

    /* Show the dropdown menu on hover */
    .dropdown:hover .dropdown-content {
      display: block;
    }

    /* Change the background color of the dropdown button when the dropdown content is shown */
    .dropdown:hover .dropbtn {
      background-color: #F3F3F3;
      cursor: pointer !important;
    }

    /* The container <div> - needed to position the dropdown content */
    .dropdown-2 {
      position: relative;
      display: inline-block;
      height: 100%;
      width: 100%;
      z-index: 99;
    }

    .dropdown-2:hover {
      cursor: pointer !important;
      background-color: #00b3d3;
    }

    /* Dropdown Content (Hidden by Default) */
    .dropdown-2-content {
      display: none;
      position: absolute;
      background-color: #00b3d3;
      min-width: 194px;
      z-index: 100;
      margin-top: -4px;
      margin-left: 0;
    }

    /* Links inside the dropdown */
    .dropdown-2-content a {
      color: #fff;
      padding: 12px 16px;
      text-decoration: none;
      display: flex;
    }

    /* Change color of dropdown links on hover */
    .dropdown-2-content a:hover {
      cursor: pointer !important;
    }

    /* Show the dropdown menu on hover */
    .dropdown-2:hover .dropdown-2-content {
      display: block;
    }

    /* Change the background color of the dropdown button when the dropdown content is shown */
    .dropdown-2:hover .dropbtn {
      background-color: #F3F3F3;
      cursor: pointer !important;
    }

    .header--students .header__button--blue,
    .header--students .header__button--pink {
      width: 100%;
    }

    .login {
      border: none;
      background-color: transparent;
      color: #707070;
      font-family: neutro, sans-serif;
      height: 100%;
      width: 100%;
      font-size: 15px;
      font-weight: 500;
    }

    .box__novo_0 {
      color: #FFD000 !important;
    }

    .box__novo {
      color: #004B78 !important;
    }

    .box__novo_2 {
      color: #FFF !important;
    }

    .box__novo_0::before {
      background: #8CD5BE !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .box__novo::before {
      background: #E60073 !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .box__novo_2::before {
      background: #004B78 !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .boxes__novo_2 {
      background-color: #8CD5BE !important;
    }

    .box__title {
      font-size: 25px !important;
      font-weight: 600 !important;
      font-size: 25px !important;
      font-weight: 600 !important;
      text-align: right !important;
      margin-right: 90px;
    }

    .header__menu .menu__boxes .box {
      padding: 5px 10px 15px !important;
    }

    .header__menu .menu__list ul li {
      margin-bottom: 10px !important;
      font-size: 18px;
    }

    .box__vocacional {
      color: #FFF !important;
      width: 205px !important;
      font-size: 14px !important;
    }

    .box__vocacional::before {
      content: '';
      display: inline-block;
      width: 13px;
      min-width: 13px;
      height: 13px;
      background: #004B78 !important;
      border-radius: 50%;
      margin: 0 5px -2px 0;
    }

    .header__menu .menu__boxes .box__title::before {
      width: 14px !important;
      min-width: 14px !important;
      height: 14px !important;
      font-style: normal;
      font-weight: 700;
      text-align: left;
      font-size: 20px !important;
      line-height: 25px;
      text-transform: uppercase;
      color: #fff;
      margin-left: auto;
      text-align: left !important;
    }

    .header__menu .menu__boxes .box {
      padding: 5px 8px 15px !important;
    }

    .content-1 {
      transform: translateY(91%) !important;
    }

    .content-2 {
      transform: translateY(94.2%) !important;
    }

    .content-3 {
      transform: translateY(91.2%) !important;
    }

    .content-4 {
      transform: translateY(91.2%) !important;
    }

    @media (max-width: 900px) {
      .content-1 {
        transform: translateY(0%) !important;
      }

      .content-2 {
        transform: translateY(0%) !important;
      }

      .content-3 {
        transform: translateY(0%) !important;
      }

      .content-4 {
        transform: translateY(0%) !important;
      }

      .header__menu .menu__buttons {
        flex-direction: row !important;
        padding-left: 0 !important;
        margin-top: 100px;
        width: 100%;
      }

      .header__buttons {
        margin-top: 14px !important;
      }

      .seta_desk {
        display: none !important;
      }

      .dropdown {
        position: relative;
        display: inline-block;
        height: 100%;
        width: 50%;
      }

      .select2-container {
        margin-bottom: 0px !important;
      }

      .menu__content {
        transform: translate(0) !important;
      }

      .header__menu .menu__boxes .boxes__item--small .boxes__flex .box {
        height: 70px !important;
        max-height: 70px !important;
        min-height: 70px !important;
      }

      .header__menu .menu__boxes .boxes__grid--first {
        height: 100px !important;
      }

      .header__menu .menu__boxes .box--green {
        height: 70px !important;
        max-height: 70px !important;
        min-height: 70px !important;
      }
    }

    p.box__title.box__novo_0 {
      margin-bottom: 5px;
    }

    .header__menu .menu__boxes .box__text {
      font-size: 13px !important;
      line-height: 10pt;
      text-align: left !important;
      height: 160px;
      margin-left: 21px;
    }

    .regula {
      margin: 5px;
      margin-top: 35px;
    }

    @media (max-width: 1279px) {
      .header__menu .menu__boxes .box__text {
        font-size: 12px !important;
      }

      .box__title {
        font-size: 13px !important;
        font-weight: 600 !important;
        font-size: 15px !important;
        margin-right: 100px;
        margin-top: 5px;
        line-height: 1 !important;
      }

    }

    @media (max-width: 890px) {
      .regula {
        margin-top: 20px;
      }

    }

    .gtranslate_wrapper {
      display: flex !important;
    }

    b.seta_desk {
      margin-left: 5px;
      font-weight: 900;
      /*transition: all 0.2s ease-out;*/
    }

    .header__menu .menu__item:hover .menu__title .seta_desk {
      transform: rotate(90deg);
    }

    @media (max-width: 900px) {
      b.seta_desk {
        display: none;
      }
    }

    div.modal .modal__input {
      width: 100%;
      height: 40px;
      margin: 0 0 10px;
    }

    @media (max-width: 900px) {
      .select2-container {
        margin-bottom: 0px !important;
      }
    }

    .menu__links__bottom {
      display: flex;
      flex-direction: column;
      margin-top: -230px;
      margin-bottom: -150px;
    }

    .links--link {
      margin-bottom: 2px;
      /* Espaçamento entre os links */
    }

    .header__menu .menu__boxes .boxes__grid--first {
      height: 160px;
    }

    /*Lik azul de teste vocacional */

    .header__menu .menu__doubt a:last-of-type {
      background-color: #29bfcb;
      align-items: center;
      -webkit-box-pack: center;
      border: none;
      color: #fff;
      padding: 0 34px 0 20px;
      margin-top: 20px;
      font-size: .9375rem;
      font-weight: 400;
      outline: 0;
      border: 2px;
      display: inline-block;
      padding: 25px;
      width: 200px;
    }

    .header__menu .menu__content .menu__links__bottom {
      align-items: normal !important;
    }

    .header__menu .menu__boxes .box--diff .box__title {
      color: rgb(255, 255, 255);
      font-size: 20px !important;
      margin-left: 25px;

    }

    .header__menu .menu__boxes .box--green .box__title {
      color: rgb(255, 255, 255);
      font-size: 22px !important;
    }

    .header__menu .menu__boxes .box--green {
      background: #014c84;
      top: 141px;
      left: 287px;
      width: 214px;
      height: 85px;
      opacity: 1;
      min-height: 70px
    }

    .header__menu .menu__content--cursos {
      width: 1440px;
      height: 305px;
    }

    .header__menu .menu__content--cursos .menu__buttons .btn {
      margin: 0 20px 0 0;
      margin-top: -290px;
    }

    .header__menu .menu__boxes .boxes__item--small .box__title {
      font-weight: 700;
      font-size: 20px;
      line-height: 20px;
      text-transform: uppercase;
      color: #014c84;
      text-align: left;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
    }

    .header__menu .menu__boxes .box--alt .box__title {
      color: #ffffff;
      text-align: left !important;

    }

    p.box__title {
      margin-left: 0 !important;
      text-align: left !important;
    }

    p.box__text {
      margin-left: 0 !important;
      text-align: left !important;
    }

    @media (min-width: 900px) {
      .header__buttons {
        border-top: none !important;
        height: 100%;
      }

      .dropdown {
        width: 100%;
        margin-left: 0;
      }
    }

    @media (max-width: 1360px) {
      .seta_desk {
        display: none !important;
      }

      .header__menu .menu__title {
        font-size: 15px !important;
      }
    }

    @media (max-width: 700px) {
      .menu__boxes {
        transform: translateY(0) !important;
      }

      .header__menu .menu__boxes .box {
        width: calc(80% - 2.5px);
      }

      .header__menu .menu__list .list__title {
        font-size: 18px;
      }

      .header__menu .menu__list ul a {
        line-height: 8px;
        font-size: 15px !important;
      }

      .header__menu .menu__content--cursos {
        width: 1440px;
        height: 1200px;

      }

      .header__menu .menu__content--cursos .menu__buttons .btn {
        margin-top: -80px;
        margin-left: 0;
      }

      .header__menu .menu__boxes .box__title {
        margin-right: -50px !important;
      }

      .header__open {
        margin-left: 79px;
      }
    }
  </style>