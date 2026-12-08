<?php
  $graduationIntroductionText = get_field("introduction_text");
  $titulodaPagina = get_field("titulo_da_pagina");
  $modalidadesHeader = get_field("modalidades_header");
?>
<section class="section-duvidas graduation__introduction">
  <div class="wrapper section-duvidas__wrapper">

    <div class="graduation__introduction__column">
      <div class="section-duvidas__title">
        <h1 class="title title--duvidas circle-title circle-title--pink"><?php echo $titulodaPagina ?></h1>
      </div>

      <div class="graduation__introduction__text">
        <?php echo $graduationIntroductionText ?>
      </div>
 
    
    <?php
        $groupModelo = get_field('modelos_interna');
        $tituloModeloPresencial = $groupModelo['titulo_modelo_presencial'];
        $conteudoModeloPresencial = $groupModelo['conteudo_modelo_presencial'];
        $imagemModeloPresencial = $groupModelo['imagem_modelo_presencial'];

        $tituloModeloSemiPresencial = $groupModelo['titulo_modelo_semipresencial'];
        $conteudoModeloSemiPresencial = $groupModelo['conteudo_modelo_semipresencial'];
        $imagemModeloSemiPresencial = $groupModelo['imagem_modelo_semipresencial'];

        $tituloModeloDistancia = $groupModelo['titulo_modelo_distancia'];
        $conteudoModeloDistancia = $groupModelo['conteudo_modelo_distancia'];
        $imagemModeloDistancia = $groupModelo['imagem_modelo_distancia'];
      ?>
      
    <div class="graduation__introduction__resumo">
        <div class="column">
          <img src="<?php echo $imagemModeloPresencial ?>" alt="">
          <h5><?php echo $tituloModeloPresencial ?></h5>
          <p>
           <?php echo $conteudoModeloPresencial ?>
          </p>
        </div>
        <div class="column">
          <img src="<?php echo $imagemModeloSemiPresencial ?>" alt="">
          <h5><?php echo $tituloModeloSemiPresencial ?></h5>
          <p>
            <?php echo $conteudoModeloSemiPresencial ?>
          </p>
        </div>
        <div class="column">
          <img src="<?php echo $imagemModeloDistancia ?>" alt="">
          <h5><?php echo $tituloModeloDistancia ?></h5>
          <p>
            <?php echo $conteudoModeloDistancia ?>
          </p>
        </div>
      </div>
    </div>

    <div class="graduation__introduction__column">
      <section class="simulator">
        <div class="simulator__body">
          <div class="simulator__container__title">
            <h1 class="simulator__title">SIMULE O SEU DESCONTO AQUI</h1>

            <p class="simulator__paragraph">PREENCHA OS CAMPOS ABAIXO:</p>
          </div>

          <?php
          $groupForm = get_field("textos_formulario");
          $titleForm = $groupForm['titulo_formulario'];
          $subtitleForm = $groupForm['subtitulo_formulario'];
          ?>
          <div class="simulator__simule" id="simulador-simule">
            <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
              <input name="origem" value="OLBR-5419" class="hidden valid" id="origem" aria-invalid="false">
              <input type="text" name="campanha" class="hidden" value="" id="campanha">
              <div class="simulator__form-flex">
                <div>
                  <select class="form-control" name="modal" id="modal" onchange="buscaTipo();resetaa();">
                    <option value="">Modalidade</option>
                    <option value="presencial">Presencial</option>
                    <option value="virtual">A distância</option>
                    <option value="MIX">Semipresencial</option>
                  </select>
                </div>
                <div>
                  <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();">
                    <option value="">Tipo de Programa</option>
                    <!--<option value="grad">Graduação</option>
                        <option value="pos">Pós-graduação</option>-->
                  </select>
                </div>
                <div>
                  <select id="campus" onchange="buscaTurno();resetaa2();">
                    <option value="">Campus</option>
                  </select>
                </div>
                <div>
                  <select name="turno" id="turno">
                    <option value="">Turno</option>
                  </select>
                </div>
                <div>
                  <select name="curso" id="curso">
                    <option value="">Curso de interesse</option>
                  </select>
                </div>
                <div>
                  <select name="forma" id="forma">
                    <option value="">Forma de ingresso</option>
                  </select>
                </div>
                <div>
                  <input type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo">
                </div>
                <div>
                  <input type="text" name="email" class="form-control" placeholder="E-mail"
                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" id='email'>
                </div>
                <div>
                  <input type="text" name="cpf" class="form-control" placeholder="CPF" required='true' id='cpf'>
                  <input name="cpfflag" id="cpfflag" class="hidden">
                </div>
                <div>
                  <input type="tel" name="celular" class="form-control " placeholder="Celular" id='celular'>
                  <input name="celtag" id="celflag" class="hidden">
                </div>
              </div>
              <div class="simulator__check">
                <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled"
                  checked required>
                <label for="simulator-check">Li e aceito os <a href="#" target="_blank">termos de uso e política de
                    dados</a>.</label>
              </div>
              <button type="button" name="button_descubra" class="simulator__button btn btn--newBlue"
                id="descubra">Descobrir
                meu desconto</button>
            </form>

          </div>

          <div class="simulator__sucess" id="resultado">
            <div class="sucess__wrapper">
              <div class="box-formulario">
                <div class="box-resultado">
                  <h3>Parabéns!</h3>
                  <div class="divresult" id="desconto"></div>
                  <div class="botaoenviar">
                    <a class="btn btn--newBlue" id="inscricao2" target="blank"
                      onclick="window.open('https://sis.lyceum.com.br/processo-seletivo/r/historico');">Faça já a sua
                      inscrição</a>
                  </div>
                </div>
                <div class="aviso">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <?php get_template_part('course-suggestions-simulator') ?> -->

      </section>
    </div>

  </div>


</section>
<style>
.graduation__introduction__resumo {
    display: -webkit-box!important;
    display: -ms-flexbox!important;
    display: flex!important;
    -ms-flex-wrap: wrap!important;
    flex-wrap: wrap!important;
    margin: 0 45px 30px!important;
    gap: 29px!important;
}

@media(min-width: 1280px) {
    .graduation__introduction__resumo {
        -webkit-box-pack:justify!important;
        -ms-flex-pack: justify!important;
        justify-content: space-between!important;
        margin: 0!important;
        gap: 0!important;
        padding: 0 10px!important;
    }
}

.graduation__introduction__resumo .column {
    display: -webkit-box!important;
    display: -ms-flexbox!important;
    display: flex!important;
    -ms-flex-direction: column!important;
    flex-direction: column!important;
    -webkit-box-pack: center!important;
    -ms-flex-pack: center!important;
    justify-content: center!important;
    gap: 9px!important;
}

.graduation__introduction__resumo .column img {
    height: 44px!important;
    -o-object-fit: contain!important;
    object-fit: contain!important;
}

.graduation__introduction__resumo .column h5 {
    font-weight: 700!important;
    font-size: 21px!important;
    color: #ffe5c5!important;
    line-height: 1em!important;
    text-align: center!important;
}

@media(min-width: 1280px) {
    .graduation__introduction__resumo .column {
        -webkit-box-pack:start!important;
        -ms-flex-pack: start!important;
        justify-content: flex-start!important;
        width: calc(33.333% - 10px)!important;
    }

    .graduation__introduction__resumo .column img {
        -o-object-position: left!important;
        object-position: left!important;
    }

    .graduation__introduction__resumo .column h5 {
        text-align: left!important;
        margin-right: 10px!important;
    }
}

.graduation__introduction__resumo .column p {
    color: #ffe5c5!important;
    font-size: 16px!important;
    line-height: 23px!important;
    text-align: center!important;
}

@media(min-width: 1280px) {
    .graduation__introduction__resumo .column p {
        text-align:left!important;
    }
}
</style>