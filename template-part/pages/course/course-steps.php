<!-- <?php
  $fieldsModality = $args['fieldsModality'];
  $hasFinancingsForms = $fieldsModality['investimento']['possui_financiamento'];
  $financingForms = $fieldsModality['investimento']['financiamentos'];
  $hasStudentAgreement = $fieldsModality['investimento']['possui_convenio'];
  $studentAgreements = $fieldsModality['investimento']['convenios'];
  $hasBagsForms = $fieldsModality['investimento']['possui_bolsa'];
  $bagsForms = $fieldsModality['investimento']['bolsas'];
  $hasBenefit = $fieldsModality['investimento']['possui_beneficios'];
  $benefitsForms = $fieldsModality['investimento']['beneficios'];
  $waysForms = $fieldsModality['investimento']['formas_de_ingresso'];
  global $isTestEnvironment;
  $lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro"
?>
<div class="course-steps">
  <div class="course-steps__wrapper">
    <p class="course-steps__title">Iniciar seus estudos na UJ é fácil.</p>
    <p class="course-steps__subtitle">Como começar? A gente explica. Siga o passo a passo:</p>

    <div class="course-steps__step">
      <p class="step__title">
        <span class="step__number">1</span>
        Inscreva-se
      </p>

    </div>

    <form class="course-steps__form" method="POST" action="<?php echo $lyceymURL; ?>">

      <input type="hidden" name="et" value="5">
      <input type="hidden" name="codOferta" value="">

      <div class="form__input form__input--way-form">
        <select required name="ingresso">
          <?php
            global $wpdb;
            $rows = $wpdb->get_results("SELECT DISTINCT tipo_ingresso_codigo, tipo_ingresso_descricao FROM wp_uj_lyceum");

            echo "<option></option>";
            foreach( $rows as $row ) {
              echo "<option value='". $row->tipo_ingresso_codigo ."'>" . $row->tipo_ingresso_descricao . "</option>";
            }
          ?>
        </select>
      </div>

      <div class="form__input form__input--modality">
        <select required name="modalidade" disabled="disabled">
          <option></option>
        </select>
      </div>

      <div class="form__input form__input--campus">
        <select required name="campus" disabled="disabled">
          <option></option>
        </select>
      </div>

      <div class="form__input form__input--course">
        <select required name="curso" disabled="disabled">
          <option></option>
        </select>
      </div>

      <div class="form__input form__input--turn">
        <select required name="turno" disabled="disabled">
            <option></option>
          </select>
      </div>

      <button class="form__button" type="button" name="inscri-submit" disabled>Enviar</button>
    </form>
    <div class="course-steps__step">
      <p class="step__title">
        <span class="step__number">2</span>
        Matricule-se
      </p>

      <p class="course-steps__subtitle">Já foi aprovado e tem todos os documentos?<br /> Hora de fazer a matrícula.</p>

      <p class="step__text">
        Primeiro, confirme seus dados cadastrais e de escolaridade.<br /><br />

        Feito isto, é só dar o aceite eletrônico ao contrato educacional, fazer o pagamento da primeira mensalidade e
        enviar sua documentação.<br /><br />

        Candidatos de Transferência e Portadores de Diploma devem enviar a documentação (digitalizada no formato PDF)
        exigida no edital através do e-mail <a
          href="mailto:transferencia@unijorge.edu.br">transferencia@unijorge.edu.br</a> com o seguinte assunto:
        Transferência Externa/Diplomados, nome  e curso. Inserindo no corpo do e-mail: tipo de Ingresso/ modalidade,
        instituição de origem e se possui algum financiamento ou bolsa estudantil (fies ou prouni).
      </p>

      <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" class="step__button">Conclua sua matrícula</a>

      <p class="step__text">
        Se preferir, você também pode levar sua documentação até a Central de Admissão do campus e fazer sua matrícula
        no local.
      </p>

      <a href="https://www.unijorge.edu.br/ingresso/"
        class="step__button">Ver documentos necessários</a>
    </div>
  </div>
</div>
 -->