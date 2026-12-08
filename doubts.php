<section class="section-duvidas">
  <div class="wrapper section-duvidas__wrapper">
    <div class="section-duvidas__title">
      <h3 class="title title--duvidas circle-title circle-title--pink">Solicite informações sobre os cursos de graduação</h3>
    </div>
    <div class="section-duvidas__form">
      <form class="form form-group" method="post" id="form-solicite-rodape" name="form-solicite-rodape">
        <div id="form-etapa-1">
          <div class="form-row">
            <!-- CAMPOS DE TEXTO -->
            <input type="text" name="nomeRodape" class="form-control campo-obrigatorio" id="nomeRodape" placeholder="Nome Completo">
            <input type="email" name="emailRodape" class="form-control campo-obrigatorio" id="emailRodape" placeholder="E-mail">
            <input type="tel" name="celularRodape" class="form-control campo-obrigatorio" id="celularRodape" placeholder="Celular">
            <input type="text" name="cpfRodape" class="form-control campo-obrigatorio" id="cpfRodape" placeholder="CPF">
            <!-- SELECTS BLOQUEADOS -->
            <select class="form-control" name="tipoRodape" id="tipoRodape" disabled>
              <option value="">Tipo de Curso</option>
            </select>
            <select class="form-control" name="modalRodape" id="modalRodape" disabled>
              <option value="MIX">Modalidade</option>
            </select>
            <select class="form-control" name="campusRodape" id="campusRodape" disabled>
              <option value="">Campus</option>
            </select>
            <select class="form-control" name="cursoRodape" id="cursoRodape" disabled>
              <option value="">Curso de Interesse</option>
            </select>
            <select required id="info-contact-crm" name="forma_contato">
              <option selected disabled value="">Preferência de Contato</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="email">E-mail</option>
                <option value="telefone">Telefone</option>
                <option value="qualquer">Qualquer</option>
            </select>
          </div>
          <div class="liAceito">
            <input type="checkbox" id="termos_aceiteRodape" class="form-checkbox">
            <label for="termos_aceiteRodape" class="simulador-texto-2">
              Li e aceito os <a class="form-termos-link" target="_blank"
                href="https://www.unijorge.edu.br/politica-de-privacidade/">termos de uso e política de dados</a>.
            </label>
          </div>
          <button type="button" class="section-duvidas__btn btn btn--newBlue" id="finalizarBTNRodape" onclick="disparoHubRodape()" disabled>Solicitar informação</button>
          <p id="feedbackRodape" class="section-duvidas__message section-duvidas__message--success success-modal">Seu cadastro foi realizado com sucesso. Em breve entraremos em contato.</p>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
<?php
$uj_doubts_file = get_stylesheet_directory() . '/dist/js/doubts.js';
$uj_doubts_version = file_exists($uj_doubts_file) ? filemtime($uj_doubts_file) : wp_get_theme()->get('Version');
?>
<script src="<?php echo esc_url(add_query_arg('ver', $uj_doubts_version, get_stylesheet_directory_uri() . '/dist/js/doubts.js')); ?>"></script>
<style>
  #feedbackRodape {
    display: none;
  }

  .form-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }
  
  .form-control {
      width: 300px;
  }

  .form-btn-continuar {
    background-color: #38B2AC;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px 20px;
    cursor: pointer;
    transition: 0.3s;
  }

  .form-btn-continuar:disabled {
    background-color: #ccc;
    cursor: not-allowed;
  }

  .simulador-texto-2 {
    padding-top: 13px;
    padding-left: 5px;
  }

  .liAceito {
    display: flex;
  }

  .header__menu .menu__item.active .menu__title:not(.menu__title--link)::after, .registration__form select, select {
    background-image: none!important;
  }
  
  .btn--newBlue:after, .btn--white-2:after {
      top: 0!important;
  }
</style>