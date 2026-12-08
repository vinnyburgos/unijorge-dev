<?php
global $isTestEnvironment;
$pathToImages = get_template_directory_uri() . '/dist/images/';
header("Access-Control-Allow-Origin: https://web.unijorge.edu.br");
?>
<?php $pathToArchives = get_template_directory_uri() . '/dist/archives/'; ?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta name="google-site-verification" content="PT_wyjRWCT_R8dT_gkRWYvj91i8Y9PnKYzs_kA5ArhQ" />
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
    <?php if ($isTestEnvironment) : ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>UNIJORGE</title>
    <meta name="adopt-website-id" content="a256c8fa-5498-4e80-8d7a-f502272f510f" />
    <script src="//tag.goadopt.io/injector.js?website_code=a256c8fa-5498-4e80-8d7a-f502272f510f" class="adopt-injector"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css" integrity="sha512-bkB9w//jjNUnYbUpATZQCJu2khobZXvLP5GZ8jhltg7P/dghIrTaSJ7B/zdlBUT0W/LXGZ7FfCIqNvXjWKqCYA==" crossorigin="anonymous" />
    <?php wp_head(); ?>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script type="application/javascript" charset="UTF-8" src="https://cdn.agentbot.net/core/54e2be4bc42587cfb05f593c12e224b5.js"></script>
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
    <header class="header">
        <div class="header__wrapper">
            <div class="header__content header__content__home">
                <div class="header__logo">
                    <a href="/">
                        <img src="<?php echo $pathToImages . 'header_logo.svg'; ?>" alt="UJ">
                        <h1 style="display: none;">Unijorge</h1>
                    </a>
                </div>

                <div class="header__search"></div>

                <a href="/home-alunos" class="header__aluno">
                    ÁREA DO<br /> ALUNO
                </a>

                <div class="header__open"></div>

                <div class="header__menu">
                    <div class="menu__item">
                        <p class="menu__title">A UNIJORGE<b class="seta_desk">></b></p>
                        <div class="menu__content" style="transform: translateY(92.2%);">
                            <div class="menu__boxes">
                                <div class="boxes__item">
                                    <p class="boxes__title">Porque a Unijorge</p>

                                    <div class="boxes__grid boxes__grid--first" style="margin-top: -5px">
                                        <a href="/sobre" class="box">
                                            <p class="box__title">A UNIJORGE</p>
                                            <p class="box__text">Diferenciais, corpo diretivo e valores</p>
                                        </a>
                                    </div>
                                </div>

                                <div class="boxes__item">
                                    <p class="boxes__title">Diferenciais</p>

                                    <div class="boxes__grid__boxes">
                                        <a href="/centro-de-carreiras" class="box box--yellow">
                                            <p class="box__title">Centro de<br class="mobile-only"> Carreiras</p>
                                        </a>

                                        <a href="/centro-de-idiomas" class="box box--yellow">
                                            <p class="box__title">Centro de<br> Idiomas</p>
                                        </a>

                                        <a href="/escritorio-internacional" class="box box--yellow">
                                            <p class="box__title">Escritório<br> Interna<br class="mobile-only">cional</p>
                                        </a>

                                        <a href="/home/campus-collab/" class="box box--yellow">
                                            <p class="box__title">Campus <br> Collab</p>
                                        </a>

                                        <a href="/iniciacao-cientifica" class="box box--yellow">
                                            <p class="box__title">Iniciação<br> Cientifica</p>
                                        </a>

                                        <a href="/instituto-de-saude" class="box box--yellow">
                                            <p class="box__title">Instituto<br class="mobile-only"> de Saúde</p>
                                        </a>

                                        <a href="/laboratorios" class="box box--yellow">
                                            <p class="box__title">Labora<br class="mobile-only" />tórios</p>
                                        </a>

                                        <a href="/nucleos-de-pratica-uj" class="box box--yellow">
                                            <p class="box__title">Núcleos de<br> Prática UJ</p>
                                        </a>

                                        <a href="/programa-de-mentoring" class="box box--yellow">
                                            <p class="box__title">Programa de<br> Mentoring</p>
                                        </a>

                                        <a href="/publicacoes" class="box box--yellow">
                                            <p class="box__title">Publicações</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="menu_linkslaterais">
                                <div class="menu__links">
                                    <div class="menu__links__bottom">
                                        <div class="links--link" style="width: 100%; margin-left:29px;">
                                            <a href="/responsabilidade-social"> Responsabilidade social e<br> Extensão
                                            </a>
                                        </div>

                                        <div class="links--link" style="width: 100%; margin-left:29px;">
                                            <a href="/experiencia-uj">
                                                Experiências UJ
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">CURSOS <b class="seta_desk">></b></p>

                        <div class="menu__content menu__content--cursos" style="transform: translateY(93.2%);">
                            <div class="menu__list">
                                <div class="list__item">
                                    <p class="list__title"><a href="/graduacao" style="color: inherit;">GRADUAÇÃO</a></p>
                                    <?php
                                    $typeCourseCategoryId = get_cat_ID('Tipos de Cursos');
                                    $graduationCategoryId = get_cat_ID('Graduação');
                                    $urlPageListCourse = get_permalink(get_page_by_title('Listagem de Cursos'));
                                    ?>
                                    <ul>
                                        <?php
                                        $modalityCategoryId = get_cat_ID('Modalidades');
                                        $presentialCategoryId = get_cat_ID('Presencial');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$presentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Presencial</a>
                                        </li>
                                        <?php
                                        $distanceCategoryId = get_cat_ID('A Distância');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$distanceCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">A
                                                distância</a></li>
                                        <?php
                                        $semiPresentialCategoryId = get_cat_ID('Semipresencial');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$semiPresentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Semipresencial</a>
                                        </li>
                                        <ul>
                                </div>

                                <div class="list__item">
                                    <p class="list__title">PÓS-GRADUAÇÃO<br class="desktop-only" /> E MBA</p>
                                    <?php
                                    $posGraduationCategoryId = get_cat_ID('Pós-graduação');
                                    $liveLearningCategoryId = get_cat_ID('Presencial - Live Learning');
                                    ?>
                                    <ul>
                                        <li><a href="https://www.unijorge.edu.br/pos-graduacao-presencial/.">Presencial</a></li>
                                        <li><a href="http://posonline.unijorge.edu.br/">On-line</a></li>
                                        <ul>
                                </div>

                                <div class="list__item">
                                    <div>
                                        <?php
                                        $extensionCategoryId = get_cat_ID('Extensão');
                                        ?>
                                        <p class="list__title">Extensão</p>
                                        <ul>
                                            <li>
                                                <a href="https://landing.unijorge.edu.br/cursoslivres">Cursos Livres</a>
                                            </li>
                                            <ul>
                                    </div>

                                </div>
                            </div>

                            <div class="menu__links">
                                <!-- <a href="#" class="menu__link">E-books</a> -->
                            </div>

                            <div class="menu__boxes">
                                <div class="boxes__item boxes__item--small">
                                    <p class="boxes__title">ÁREAS DE CONHECIMENTO</p>

                                    <div class="boxes__flex">
                                        <a href="/listagem-de-cursos/?categoryId=37&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="font-size:19px !important; margin-right: 0px !important;">Arquitetura, Engenharia e Tecnologias</p>
                                        </a>

                                        <a href="/listagem-de-cursos/?categoryId=3&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title">Ciências sociais<br />e jurídicas</p>
                                        </a>

                                        <a href="/listagem-de-cursos/?categoryId=4&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title">Comunicação<br />e Design</p>
                                        </a>

                                        <a href="/listagem-de-cursos/?categoryId=5&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title">Educação</p>
                                        </a>

                                        <a href="/listagem-de-cursos/?categoryId=38&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="font-size:19px !important; margin-right: 0 !important; margin-left: 0px !important;">Empreendedorismo, Gestão e Negócios</p>
                                        </a>

                                        <a href="/listagem-de-cursos/?categoryId=21&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title">Saúde<br />e bem-estar</p>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="menu__buttons">
                                <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a>
                                <a href="/simulador-de-desconto/" class="btn btn--blue">Simule seu desconto</a>
                                <a href="#informacoes" rel="modal:open" class="btn btn--blue desktop-only">Solicite informações</a>

                            </div>

                            <div class="menu__doubt">

                                <a href="https://blog.unijorge.edu.br/vocacional-perfil-profissional/" class="menu__link">Teste
                                    vocacional</a>

                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">FORMAS DE INGRESSO <b class="seta_desk">></b></p>

                        <div class="menu__content" style="transform: translateY(91.2%);">
                            <div class="menu__boxes">
                                <div class="boxes__item">
                                    <div class="boxes__grid">
                                        <?php
                                        $activeList = get_all_active_wayform();
                                        ?>

                                        <?php if ($activeList["aba_enem"] == 1) { ?>
                                            <a href="/ingresso?wayForm=enem" class="box box--diff" style="min-height: 90px" style="min-height: 90px;">
                                                <p class="box__title">Enem</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_tradicional"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-tradicional" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Vestibular<br />tradicional</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_online"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-on-line" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Vestibular<br />online</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_transferencia_externa"] == 1) { ?>
                                            <a href="/ingresso?wayForm=transferencia-externa" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Transfe<br class="mobile-only" />rência Externa</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_diplomados"] == 1) { ?>
                                            <a href="/ingresso?wayForm=diplomados" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Diplomados</p>
                                                <p class="box__text">Inscrição, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_anterior"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-anterior" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Vestibular<br />anterior</p>
                                                <p class="box__text">Inscrição, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_reingresso"] == 1) { ?>
                                            <a href="/ingresso?wayForm=reingresso" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Reingresso</p>
                                                <p class="box__text">Inscrição graduação, inscrição Pós-Graduação.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_segunda_licenciatura"] == 1) { ?>
                                            <a href="/ingresso?wayForm=segunda_licenciatura" class="box box--diff" style="min-height: 90px">
                                                <p class="box__title">Segunda Licenciatura</p>
                                                <p class="box__text">Inscrição, <br>matricula.</p>
                                            </a>
                                        <?php } ?>

                                    </div>
                                </div>
                            </div>

                            <div class="menu__buttons">
                                <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a>
                                <a href="/simulador-de-desconto" class="btn btn--blue">SIMULE SEU DESCONTO</a>

                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">FINANCIAMENTO E BOLSAS <b class="seta_desk">></b></p>

                        <div class="menu__content" style="transform: translateY(92.2%);">
                            <div class="menu__boxes menu__boxes--green">

                                <div class="boxes__item">
                                    <p class="boxes__title">Financiamento</p>

                                    <div class="boxes__grid">
                                        <a href="/financiamento?financingForm=fies" class="box box--green">
                                            <p class="box__title">fies</p>
                                        </a>

                                        <a href="/financiamento?financingForm=pravaler" class="box box--green">
                                            <p class="box__title">pra<br class="mobile-only" />valer</p>
                                        </a>
                                    </div>
                                </div>

                                <div class="boxes__item">
                                    <p class="boxes__title">Bolsas e benefícios</p>

                                    <div class="boxes__grid">
                                        <a href="/bolsa-de-estudos?bagStudy=prouni" class="box box--green" style="background: #29bfcb;">
                                            <p class="box__title">prouni</p>

                                        </a>
                                        <a href="/bolsa-de-estudos?bagStudy=programa-de-beneficios" class="box box--green" style="background: #29bfcb;">
                                            <p class="box__title">Programa de Benefícios</p>
                                        </a>
                                        <a href="/convenios" class="box box--green" style="background: #29bfcb;">
                                            <p class="box__title">Convênios com empresas</p>
                                        </a>
                                    </div>
                                </div>

                                <div class="boxes__item">


                                </div>

                            </div>

                            <div class="menu__buttons">
                                <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a>
                                <a href="/simulador-de-desconto" class="btn btn--blue">Simulador de
                                    desconto</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="header__links">
                    <!--a href="https://eventos.unijorge.edu.br/eventos/" class="header__link">Eventos</a-->
                    <a href="/noticias" class="header__link">Notícias</a>
                    <a href="/atendimento" class="header__link">Atendimento (71) 3206-8000</a>
                    <a href="/sobre?tab=about-benefits" class="header__link">High School</a>
                    <a href="/sedes" class="header__link">Campi/Unidades</a>
                    <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" class="header__link">Conclua sua
                        Matrícula</a>
                </div>

                <div class="header__buttons">
                    <a href="#inscricao" rel="modal:open" class="header__button header__button--pink">INSCREVA-SE</a>
                    <a href="#informacoes" rel="modal:open" class="header__button header__button--blue">SOLICITE INFORMAÇÕES</a>
                </div>

                <div class="header__actions">
                    <a class="header__home-alunos" href="/home-alunos/">ÁREA DO ALUNO</a>
                    <div class="dropdown">
                        <button class="login"><img src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu">LOGIN</button>
                        <div class="dropdown-content" style="z-index:99;">
                            <a style="margin-left: 8px; margin-right: 0;" target='_blank' href="https://portalaluno.unijorge.edu.br/" class="login-inside">ALUNO</a>
                            <a style="margin-left: 21px; margin-right: 0;" target='_blank' href="https://portalprofessor.unijorge.edu.br/Login" class="login-inside">PROFESSOR</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    </header>






    <style>
   .header__menu .menu__boxes .box__text {
       height: 15px;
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
            background: #014C84 !important;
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
                font-size: 20px;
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
            }

            .header__actions {
                /*margin-left: -40px;*/
            }


            .header__actions a {
                height: 80%;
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
                z-index: 9;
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
            
            .header__link, .header__links {
            	font-size: 13px!important;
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
                background-color: #F3F3F3;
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
                font-family: futura pt, sans-serif;
                height: 100%;
                width: 100%;
                font-size: 15px;
                font-weight: 500;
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
        }

        @media (max-width: 900px) {
            .header {
                top: 0;
            }
            
            .header__link, .header__links {
               font-size: 13px!important;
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
            background-color: #F3F3F3;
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

        .login {
            border: none;
            background-color: transparent;
            color: #014C84;
            font-family: Neutro, sans-serif;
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

            .header__menu .menu__boxes .box--diff {
                min-height: 70px!important;
                height: 70px!important;
            }
        }

        p.box__title.box__novo_0 {
            margin-bottom: 5px;
        }

        .header__menu .menu__boxes .box__text {
            font-size: 13px !important;
            line-height: 10pt;
            text-align: left !important;
            height: 190px;
            margin-left: 21px;
        }

        .regula {
            margin: 5px;
            margin-top: 35px;
        }

        @media (max-width: 1279px) {
            .header__menu .menu__boxes .box__text {
                font-size: 12px !important;
                height: 29px !important;
            }

            .box__title {
                font-weight: 600 !important;
                font-size: 17px !important;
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

        .seta_desk {
            margin-left: 5px;
            font-weight: 900;
            /*transition: all 0.2s ease-out;*/
        }

        .header__menu .menu__item:hover .menu__title .seta_desk {
            transform: rotate(90deg);
        }

        div.modal .modal__input {
            width: 100%;
            height: 40px;
            margin: 0 0 10px;
        }

        @media (max-width: 900px) {

            .header__buttons {
                margin-top: 14px!important;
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
                height: 70px!important;
                max-height: 70px!important;
                min-height: 70px!important;
            }

            .header__menu .menu__boxes .boxes__grid--first {
                height: 100px!important;
            }

            .header__menu .menu__boxes .box--green {
                height: 70px!important;
                max-height: 70px!important;
                min-height: 70px!important;
            }
        }

        .menu__links__bottom {
            display: flex;
            flex-direction: column;
            margin-top: -230px;
            margin-bottom: -150px;
        }

        .links--link {
            margin-bottom: 10px;
            /* Espaçamento entre os links */
        }

        .header__menu .menu__boxes .boxes__grid--first {
            height: 160px;
        }

        /*Lik azul de teste vocacional */
        .header__menu .menu__doubt {
            padding-left: 20px!important;
        }

        .header__menu .menu__doubt a:last-of-type {
            font-family: Neutro,sans-serif;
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
            width: 205px;
            margin-right: 0px !important;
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
            margin-left: -7px;
        }

        p.box__title {
            margin-left: 0 !important;
            text-align: left !important;
        }

        p.box__text {
            margin-left: 0 !important;
            text-align: left !important;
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
        }
    </style>