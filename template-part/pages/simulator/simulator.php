<?php
   $groupBanner = get_field('banner');
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="banner">
  <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>"
    alt="<?php echo $imagemDesktopAlt; ?>" />
  <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>" />
</section>

<section class="simulator">
  <?php
    $groupIntro = get_field("introducao");
    $titleIntro = $groupIntro['titulo_intro'];
    $textIntro = $groupIntro['texto_intro'];
  ?>
  <div class="simulator__body">
    <div>
      <h1 class="simulator__title">
        <?php echo $titleIntro; ?>
      </h1>

      <p class="simulator__paragraph">
        <?php echo $textIntro; ?>
      </p>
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
                  <select class="form-control" name="modal" id="modal" onchange="buscaTipo();resetaa();" >
                     <option value="">Modalidade</option>
                     <option value="presencial">Presencial</option>
                     <option value="virtual">A distância</option>
                     <option value="MIX">Semipresencial</option>
                  </select>
               </div>
               <div>
                  <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();" >
                     <option value="">Tipo de Programa</option>
                     <!--<option value="grad">Graduação</option>
                        <option value="pos">Pós-graduação</option>-->
                  </select>
               </div>
               <div>
                  <select id="campus" onchange="buscaTurno();resetaa2();" >
                     <option value="">Campus</option>
                  </select>
               </div>
               <div>
                  <select name="turno" id="turno">
                     <option value="">Turno</option>
                  </select>
               </div>
               <div>
                  <select name="curso" id="curso" >
                     <option value="">Curso de interesse</option>
                  </select>
               </div>
               <div>
                  <select name="forma" id="forma">
                     <option value="">Forma de ingresso</option>
                  </select>
               </div>
               <div>
                  <input type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo" >
               </div>
               <div>
                  <input type="text" name="email" class="form-control" placeholder="E-mail" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" id='email'>
               </div>
               <div>
                  <input type="text" name="cpf" class="form-control" placeholder="CPF"  required='true' id='cpf' >
                  <input name="cpfflag" id="cpfflag" class="hidden">
               </div>
               <div>
                  <input type="tel" name="celular" class="form-control " placeholder="Celular"   id='celular'>
                  <input name="celtag" id="celflag" class="hidden">
               </div>
                <div>
                  <p style="color: #fff;">Como você prefere ser contatado?</p>
                  <select required id="info-contact-crm-sim" name="forma_contato">
                    <option selected disabled value="">Preferência de Contato</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="email">E-mail</option>
                    <option value="telefone">Telefone</option>
                    <option value="qualquer">Qualquer</option>
                  </select>
                </div>
            </div>
            <div class="simulator__check">
               <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" checked required>
               <label for="simulator-check">Li e aceito os <a href="#"
                  target="_blank">termos de uso e política de dados</a>.</label>
            </div>
            <button type="button" name="button_descubra" class="simulator__button btn btn--newBlue" id="descubra">Descobrir meu desconto</button>
         </form>
         
      </div>
      
      <div class="simulator__sucess" id="resultado">
         <div class="sucess__wrapper" >
               <div class="box-formulario">
                  <div class="box-resultado">
                    <h3>Parabéns!</h3>
                    <div class="divresult" id="desconto"></div>
                    <div class="botaoenviar">
                      <a class="btn btn--newBlue" id="inscricao2" target="blank" onclick="window.open('https://sis.lyceum.com.br/processo-seletivo/r/historico');">Faça já a sua inscrição</a>
                    </div>
                  </div>
                  <div class="aviso">
                  </div>
               </div>
            </div>
         </div>
      </div>

  <?php get_template_part('course-suggestions-simulator')?>

</section>