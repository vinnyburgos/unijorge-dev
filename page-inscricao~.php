<?php include 'header-clean.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Inscricao ?>

<?php
  $idPage = get_post();
?>
<section class="inscricao">
  <div class="inscricao__content">
    <h1>
      FAÇA AQUI SUA INSCRIÇÃO 
    </h1>
    <h2>
      PREENCHA O FORMULÁRIO ABAIXO.
    </h2>
    <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="https://sis.lyceum.com.br/processo-seletivo/cadastro">
    <input type="hidden" id="et" name="et" value="5">
    <input type="hidden" id="codOferta" name="codOferta" value="">

    <div class="modal__input">
      <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome">
      <input required="" type="text" name="NOME" placeholder="Nome">
    </div>

    <div class="modal__input">
      <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
    </div>

    <div class="modal__input">
      <input required="" type="email" name="E_MAIL" placeholder="E-mail">
    </div>

    <div class="modal__input">
      <input required="" type="hidden" name="DDD_FONE_CELULAR">
      <input required="" type="hidden" name="FONE_CELULAR">
      <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
    </div>

    <div class="modal__input">
      <input required="" id="info-cpf" type="text" name="CPF" placeholder="CPF" maxlength="14">
    </div>

    <div class="modal__input">
      <select required="" id="inscri-ee" name="ingresso" tabindex="-1" class="" aria-hidden="true">
        <option></option><option value="Transferencia">Transferência Externa</option><option value="ENEM">ENEM</option><option value="SegundaLicenciatura">Segunda Licenciatura</option><option value="AproveitaVestibular">Vestibular Anterior</option><option value="Vestibular">Vestibular Online</option><option value="Portador Diploma">Portador de Diploma</option>      </select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-inscri-entrance-container"><span class="select2-selection__rendered" id="select2-inscri-entrance-container"><span class="select2-selection__placeholder">Forma de ingresso</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>

    <div class="modal__input">
      <select required="" id="inscodaty" name="modalidade" disabled="" tabindex="-1" class="select2-hiddecessible" aria-hidden="true">
        <option></option>
      </select><span class="select2 select2-container select2-container--default select2-container--disabled" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" tabindex="-1" aria-labelledby="select2-inscri-modality-container"><span class="select2-selection__rendered" id="select2-inscri-modality-container"><span class="select2-selection__placeholder">Modalidade</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>

    <div class="modal__input">
      <select required="" id="inscmpus" name="campus" disabled="" tabindex="-1" class="select2-hiddencessible" aria-hidden="true">
        <option></option>
      </select><span class="select2 select2-container select2-container--default select2-container--disabled" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" tabindex="-1" aria-labelledby="select2-inscri-campus-container"><span class="select2-selection__rendered" id="select2-inscri-campus-container"><span class="select2-selection__placeholder">Campus</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>

    <div class="modal__input">
      <select required="" id="inscurse" name="curso" disabled="" tabindex="-1" class="select2-hidden-assible" aria-hidden="true">
        <option></option>
      </select><span class="select2 select2-container select2-container--default select2-container--disabled" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" tabindex="-1" aria-labelledby="select2-inscri-course-container"><span class="select2-selection__rendered" id="select2-inscri-course-container"><span class="select2-selection__placeholder">Curso</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>

    <div class="modal__input">
      <select required="" id="inturn" name="turno" disabled="" tabindex="-1" class="select2-hidden-acible" aria-hidden="true">
        <option></option>
      </select><span class="select2 select2-container select2-container--default select2-container--disabled" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" tabindex="-1" aria-labelledby="select2-inscri-turn-container"><span class="select2-selection__rendered" id="select2-inscri-turn-container"><span class="select2-selection__placeholder">Turno</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>


    <div class="modal__buttons">
      <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" disabled="" onclick="disparo_princ();">Continuar Inscrição</button>
    </div>
  </form>
  </div>
  <div class="inscricao__footer">
    Copyright <?php echo date("Y"); ?>
  </div>
</section>
  
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"
  integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw=="
  crossorigin#inscri-header > div:nth-child(8) > span:nth-child(3)#inscri-header > div:nth-child(8) > span:nth-child(3)="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
<style>
#inscri-header > div:nth-child(8) > span:nth-child(3),
#inscri-header > div:nth-child(9) > span:nth-child(3),

#inscri-header > div:nth-child(10) > span:nth-child(3),
#inscri-header > div:nth-child(11) > span:nth-child(3),
#inscri-header > div:nth-child(12) > span:nth-child(3)
{
display: none !important;
} 

.inscricao__content {
	padding-top: 50px;
}

.modal__input {
    margin: 0 auto;
    display: flex;
    width: 300px;
    margin-bottom: 10px;
}

span.selection {
    width: 300px;
    display: block;
    margin-bottom: 10px;
}
pan.select2.select2-container.select2-container--default {
    width: 300px;
    margin-bottom: 10px;
}
input {
    width: 100%;
    margin-bottom: 10px;
}

span.select2.select2-container.select2-container--default {
    width: 300px !important;
    margin-bottom: 0;
    margin-bottom: 10px;
}
  </style>
<?php wp_footer(); ?>