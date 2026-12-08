<?php get_header(); ?>
<?php //$pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php //Template Name: Pós-Graduação ?>


<?php 
$pos_mba = get_field('pos_mba');
$por_que_a_pos_da_uj = get_field('por_que_a_pos_da_uj');
$qual_a_diferenca_entre_pos_e_mba = get_field('qual_a_diferenca_entre_pos_e_mba');
$modelos_de_formacao_que_se_adaptam_a_sua_rotina01 = get_field('modelos_de_formacao_que_se_adaptam_a_sua_rotina01');
$modelos_de_formacao_que_se_adaptam_a_sua_rotina_02 = get_field('modelos_de_formacao_que_se_adaptam_a_sua_rotina_02');
$depoimento_01 = get_field('depoimento_01');
$depoimento_02 = get_field('depoimento_02');
$imagem_depoimento_01 = get_field('imagem_depoimento_01');
$imagem_depoimento_02 = get_field('imagem_depoimento_02');
?>  

<script src=""></script>

<section class="section-duvidas graduation__introduction">
  <div class="wrapper section-duvidas__wrapper">

    <div class="graduation__introduction__column" style="background-color: transparent!important; width: 100%; padding-top: 40px;">
      <div class="section-duvidas__title">
        <h1 class="title title--duvidas circle-title circle-title--pink">PÓS-GRADUAÇÃO E MBA</h1>
      </div>

      <div class="graduation__introduction__text"> 
        <p><?php echo $pos_mba; ?></p>
        
        <a href="https://www.unijorge.edu.br/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" type="button" class="btn-pos-cta">Conheça todos os cursos de Pós e MBA</a>

      </div>
      
  </div>


</section>

<div class="payment-offers__body" style="margin-top: 30px;">
  <div class="template-wisiwig" style="width: 40%;">
    <h1 class="payment-titulo1">POR QUE A PÓS DA UJ?</h1>
    <p class="payment-texto1"><?php echo $por_que_a_pos_da_uj; ?></p>
    <h1>QUAL A DIFERENÇA ENTRE PÓS E MBA?</h1>
    <p style="margin-left: -46px;"><?php echo $qual_a_diferenca_entre_pos_e_mba; ?></p>
    <p>&nbsp;</p>
  </div>
  <div class="template-wisiwig template-wisiwig-2" style="width: 40%; padding-left: 25px;">
    <img class="template-wisiw" src="https://graduacao.unijorge.edu.br/dist/png/img-pos-1.png">
  </div>
</div>

<section class="section-duvidas graduation__introduction">
  <div class="wrapper section-duvidas__wrapper">

    <div class="graduation__introduction__column" style="width: 100%; padding-top: 40px;padding-bottom:70px;">
      <div class="section-duvidas__title">
        <h1 class="title title--duvidas circle-title circle-title--pink" style="margin-left: 17px;">VANTAGENS DE ESCOLHER A PÓS-GRADUAÇÃO DA UJ:</h1>
      </div>
    
    <div class="graduation__introduction__resumo pos-mba-intro-resumo">
      <div class="pos-graduation-intro">
        <img class="pos-imagem-intro" src="https://graduacao.unijorge.edu.br/dist/png/img-pos-2.png">
      </div>
      <div class="pos-graduation-intro2">
        <div class="column" style="display: inline-flex;padding-bottom: 30px; margin-left: -49px !important; margin-left: -2px !important;">
          <img src="https://graduacao.unijorge.edu.br/dist/png/icon-pos-1.png" alt="" class="lazyloaded" data-ll-status="loaded" style="height: 90px;"><noscript><img src="https://i.imgur.com/m9JFJF2.png" alt=""></noscript>
          <div class="btn-icon-pos" style="display: block;">
          <h4>CONTEÚDO 100% ON-LINE</h4>
          <p style="color: #FFFFFF;font-size: 15px; margin-left: -327px;">
          Atualize seus conhecimentos com total comodidade e flexibilidade, sem abrir mão da qualidade acadêmica.
          </p></div>
        </div><br>
        <div class="column" style="display: inline-flex;padding-bottom: 30px;">
          <img src="https://graduacao.unijorge.edu.br/dist/png/icon-pos-2.png" alt="" class="lazyloaded" data-ll-status="loaded" style="height: 90px;"><noscript><img src="https://i.imgur.com/OEz3yQJ.png" alt=""></noscript>
          <div class="btn-icon-pos" style="display: block;">
          <h4>LIBERDADE TOTAL PARA ESTUDAR DO SEU JEITO.</h4>
          <p style="color: #FFFFFF; font-size: 15px; margin-left: -327px;">
          Todas as disciplinas disponíveis para você começar agora e concluir no seu tempo.
          </p>
        </div>
        </div><br>
        <div class="column" style="display: inline-flex;padding-bottom: 30px;">
          <img src="https://graduacao.unijorge.edu.br/dist/png/icon-pos-3.png" alt="" class="lazyloaded" data-ll-status="loaded" style="height: 90px;"><noscript><img src="https://i.imgur.com/4r4CCoq.png" alt=""></noscript>
          <div class="btn-icon-pos" style="display: block;">
          <h4>APOIO ESPECIALIZADO DE MESTRES E DOUTORES​</h4>
          <p style="color: #FFFFFF;font-size: 15px; margin-left: -327px;">
          Professores qualificados auxiliam em cada etapa do curso, proporcionando um aprendizado aprofundado e alinhado ao mercado.​
          </p></div>
        </div><br>
        <a href="https://app.unijorge.edu.br/inscricao-pos/minhasinscricoes/buscar" class="btn-pos-cta">Inscreva-se</a>
          

        </div></div>
    </div>

    <div class="graduation__introduction__column pos-mba-intro-column">
      
    </div>
  </div>
</section>

<!--<section class="simulation" style="display: block;">
<h5 class="simulation__title">MODELOS DE FORMAÇÃO QUE SE ADAPTAM À SUA ROTINA</h5>

  <div class="simulation__infos">
    
    <div class="simulation__info" style="background: #F2F2F2; padding-top: 20px; margin-right: 30px;">
      <p class="info__title">TRADICIONAL (10 MESES)</p>
      <p class="info__description"><?php echo $modelos_de_formacao_que_se_adaptam_a_sua_rotina01; ?></p> 
    </div>
    
    <div class="simulation__info" style="background: #F2F2F2; padding-top: 20px; margin-right: 30px;">
      <p class="info__title">INTENSIVO (6 MESES)</p>
      <p class="info__description"><?php echo $modelos_de_formacao_que_se_adaptam_a_sua_rotina_02; ?></p>
    </div>
      </div>
      
</section>


<div class="payment-offers__body" style="margin-top: 50px; padding-bottom:0; padding-top:0;">
    <h5 class="simulation__title">DEPOIMENTOS DE ALUNOS</h5>
</div>
<div class="payment-offers__body" style="margin-top: 30px; padding-top:0;">
    <div class="pos-depoimentos-div" style="padding: 60px;">
        <p style="margin-bottom:20px;"><?php echo $depoimento_01; ?></p>
        <div style="display:flex;">
            <img src="https://graduacao.unijorge.edu.br/dist/png/personagem-pos-dep.png" style="width: 110px;position: relative;margin-left: auto;margin-right: 10%;margin-top: -20px;">
        </div>
    </div>
    <div class="pos-depoimentos-div" style="padding: 60px; width:591px;">
        <p style="margin-bottom:20px;"><?php echo $depoimento_02; ?></p>
        <div style="display:flex;">
            <img src="https://graduacao.unijorge.edu.br/dist/png/personagem-pos-dep.png" style="width: 110px;position: relative;margin-left: auto;margin-right: 10%;margin-top: -20px;">
        </div>
    </div>
</div>-->

<style>
 
  .payment-titulo1{
    margin-top: 10px; 
    margin-left: -49px;
  }
  .pos-imagem-intro{
    background-size: cover;
    width: 98%; 
    padding-right: 52px;
    margin-top: -41px; 
    margin-left: 8px; 
  }
  .template-wisiw {
    background-size: cover; 
    width: 100%;
  }

  .template-wisiwig template-wisiwig-2{
  width: 40%; 
  padding-left: 25px;
  }

  .pos-mba-intro-resumo {
    display: flex!important;
    padding: 20px;
  }

  .pos-mba-intro-column {
    background-color: transparent!important;
  }

  .graduation__introduction .wrapper {
   flex-wrap: wrap;
  }

  .btn-pos-cta {
    background-color: #ED1C24;
    border: none;
    color: #fff;
    padding: 12px 30px;
    font-family: Neutro,sans-serif;
    font-size: 17px;
}

.btn-pos-cta:hover {
   background-color: #DB0E74;
   cursor: pointer;
}
.graduation__introduction__resumo .column h4 {
   color: #FFE5C2;
   font-size: 17pt!important;
   margin-left: -331px;
}

.btn-icon-pos {
    margin-left: 15px;
    padding: 5px;
}
.pos-graduation-intro2{
    margin-top: 161px;
    
  }
  .pos-graduation-intro{
    margin-top: 180px;
   
    width: 75%;
  }

  @media (max-width: 900px) {
    .pos-graduation-intro2 {
    margin-top: 309px;
    margin-left: -211px;
}

.pos-imagem-intro {
    background-size: cover;
    width: 199%;
    padding-right: 52px;
    margin-top: -163px;
    margin-left: 8px;
}
.simulation__title{
  margin-left: -11px;
}

.pos-depoimentos-div {
  height: 273px;
  margin-left: -45px;
}
  }


@media (min-width: 900px) {

  
   .simulation {
      margin-top: -80px;
      margin-bottom: 30px;
   }

   .simulation__infos {
      max-width: 100%;
   }

   .simulation__info {
      width: 500px;
      padding-bottom: 30px!important;
      border: none!important;
   }

   .simulation__info .info__description {
      font-size: 16px!important;
   }

   .graduation__introduction__column:first-of-type {
    margin-right: 0;
   }
   .payment-offers__body {
        padding: 50px 115px 60px; 
   }
}

.simulation__title{
   font-size: 58px;
   color: #014C84;
   margin-left: -49px;
}

.simulation__info .info__description{
   color: #515151;
}

.simulation__info .info__title {
   color: #ED1C24;
   font-family: 'Neutro';
   font-size:26px!important;
   font-weight: 600;
}

.pos-depoimentos-div {
    background-image: url(https://graduacao.unijorge.edu.br/dist/png/teste.png);
    background-repeat: no-repeat;
    height: 227px;
    width: 591px;
    max-width: 591px;
}

.template-wisiwig h1{
  margin-left: -43px;
}
.template-wisiwig p{
  margin-left: -42px;
}
@media (max-width: 900px) {
.section-duvidas__title .title {
    max-width: 320px;
    font-size: 43px;
    margin-left: -10px;
    margin-left: 16px;
}
.graduation__introduction__text p {
  font-size: 16px;
}
.template-wisiwig h1 {
  margin-right: -247px;
  font-size: 57px;
  margin-left: -6px;
}
.template-wisiwig p {
  margin-right: -301px;
  padding: 17px;
  padding-left: 40px;
  margin-left: -45px;
}

.payment-offers__body>div:last-child {
    width: 591px!important;
}
.template-wisiw {
    width: 74%;
}
.simulation__title {
  font-size: 37px;
  margin-left: 12px;
}
.simulation__info{
  margin-top: 24px;
}
.payment-titulo1{
    margin-top: 10px; 
    margin-left: -18px;
  }
}
</style>

   <?php get_footer(); ?>