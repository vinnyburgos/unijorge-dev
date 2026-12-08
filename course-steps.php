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

    <form class="register__form course-steps__form" action="https://web.unijorge.edu.br/ProcessoSeletivoSimplificado?tipo_ingresso=" method="POST">

      <div class="form__input form__input--name">
        <input type="text" name="nome" placeholder="Nome"/>
      </div>

      <div class="form__input form__input--email">
        <input type="email" name="email" placeholder="E-mail" />
      </div>

      <div class="form__input form__input--phone">
        <input type="text" name="telefone" placeholder="Telefone" data-id="course-steps-field-phone" />
      </div>

      <div class="form__input form__input--cpf">
        <input type="text" name="cpf" placeholder="CPF" data-id="course-steps-field-cpf" />
      </div>
		
	  <div class="form__input form__input--way-form">
        <select data-name="course-steps-field-way-form" data-id="course-steps-field-way-form" name="tipo_ingresso">
          <option value="">Forma de Ingresso</option>
        </select>
      </div>

      <div class="form__input form__input--modality">
        <select data-name="course-steps-field-modality" data-id="course-steps-field-modality" name="modalidade">
          <option value="">Modalidade</option>
        </select>
      </div>


      <div class="form__input form__input--course">
        <select data-name="course-steps-field-course" data-id="course-steps-field-course" name="curso">
          <option value="">Curso</option>
        </select>
      </div>

      <button class="form__button">Enviar</button>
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

      <a href="/resultado-e-matricula" class="step__button">Faça sua matrícula
        online</a>

      <p class="step__text">
        Se preferir, você também pode levar sua documentação até a Central de Admissão do campus e fazer sua matrícula
        no local.
      </p>

      <a href="#documentos" rel="modal:open" class="step__button">Ver documentos necessários</a>
    </div>
  </div>
</div>