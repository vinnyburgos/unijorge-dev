<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="payment-offers">
  <div class="banner">
    <?php
      $groupBanner = get_field('banner');
      $bannerDesktop = $groupBanner['banner_desktop'];
      $bannerDesktopUrl = $bannerDesktop['url'];
      $bannerDesktopAlt = $bannerDesktop['alt'];
      $bannerMobile = $groupBanner['banner_mobile'];
      $bannerMobileUrl = $bannerMobile['url'];
      $bannerMobileAlt = $bannerMobile['alt'];
    ?>
    <picture class="banner__image">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
      <img src="<?php echo $bannerMobileUrl;?>" alt="<?php echo $bannerMobileAlt;?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div>
      <?php $title = get_field('titulo'); ?>
      <h1 class="payment-offers__title"><?php echo $title;?></h1>
    </div>

    <div>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs payment-offers__tabs--scroll"
      data-active-tab="payments-offers-atendimento-virtual">
      <input type="radio" name="payment-offers-attendance" id="payments-offers-atendimento-virtual" checked />
      <label class="payment-offers__tab" for="payments-offers-atendimento-virtual">Atendimento<br />Virtual</label>
      <h3 style="display: none;">Atendimento Virtual</h3>

      <input type="radio" name="payment-offers-attendance" id="payments-offers-telefones-e-ramais" />
      <label class="payment-offers__tab" for="payments-offers-telefones-e-ramais">Telefones<br />e Ramais</label>
      <h3 style="display: none;">Telefones e Ramais</h3>

      <input type="radio" name="payment-offers-attendance" id="payments-offers-atendimento-presencial" />
      <label class="payment-offers__tab"
        for="payments-offers-atendimento-presencial">Atendimento<br />Presencial</label>
        <h3 style="display: none;">Atendimento Presencial</h3>

      <input type="radio" name="payment-offers-attendance" id="payments-offers-ouvidoria" />
      <label class="payment-offers__tab" for="payments-offers-ouvidoria">Ouvidoria</label>
      <h3 style="display: none;">Ouvidoria</h3>

      <input type="radio" name="payment-offers-attendance" id="payments-offers-central-de-atendimento" />
      <label class="payment-offers__tab" for="payments-offers-central-de-atendimento">Central
        de<br />Atendimento</label>
        <h3 style="display: none;">Centrl de Atendimento</h3>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-atendimento-virtual">
      <div class="full">
        <?php
          $groupAttendanceVirtual = get_field('aba_atendimento_virtual');
        ?>
        <?php
          $btnAttendanceVirtual = $groupAttendanceVirtual['botao'];
          $btnAttendanceVirtualText = $btnAttendanceVirtual['texto'];
          $btnAttendanceVirtualUrl = $btnAttendanceVirtual['link'];
        ?>
        <a href="<?php echo $btnAttendanceVirtualUrl;?>" target="_blank"
          class="payment-offers__button btn btn--newBlue"><?php echo $btnAttendanceVirtualText;?></a>

        <?php
          $content = $groupAttendanceVirtual['conteudo'];
        ?>
        <?php echo $content; ?>
        <!-- <p class="payment-offers__subtitle">ALUNO</p>

        <p class="payment-offers__paragraph">Passo-a-passo:</p>

        <ul class="payment-offers__list payment-offers__list--decimal">
          <li>
            <p class="payment-offers__paragraph">No topo do site, informe o seu login e senha para entrar no Portal do
              Aluno. Selecione a opção “Secretaria Virtual” → "Atendimento Virtual";</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Selecione a opção "nova solicitação", preenchendo todos os campos
              necessários;</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Caso precise, você também pode anexar itens à sua solicitação. Basta
              procurar o anexo, clicando no botão "Selecionar Arquivo", e, após a escolha, clicar no ícone "adicionar".
            </p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Após os passos 2 e 3, clique na opção "Registrar a solicitação".</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Anote o número de protocolo do atendimento solicitado para
              acompanhamentos futuros.</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Acompanhe o andamento do seu chamado na opção "Minhas solicitações".
              Nosso prazo de resposta é de até 04 (quatro) dias.</p>
          </li>
        </ul>

        <p class="payment-offers__subtitle">NÃO-ALUNOS</p>

        <p class="payment-offers__paragraph">Confira o passo a passo para o encaminhamento de sua dúvida.</p>

        <ul class="payment-offers__list payment-offers__list--decimal">
          <li>
            <p class="payment-offers__paragraph"><a href="http://web.unijorge.edu.br/TelaNaoAluno/"
                class="payment-offers__link payment-offers__link--simple">Clique aqui</a>, cadastre os dados solicitados
              e selecione a opção “enviar”;</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Na próxima tela, selecione a opção “Nova Solicitação”, preenchendo
              todos os campos necessários;</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Caso precise, você também pode anexar itens à sua solicitação. Basta
              procurar o anexo, clicando no botão "Selecionar Arquivo", e, após a escolha, clicar no ícone "adicionar";
            </p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Após os passos 2 e 3, clique na opção "registrar a solicitação";</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Anote o número de protocolo do atendimento solicitado para
              acompanhamentos futuros.</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Acompanhe o andamento do seu chamado na opção "Minhas solicitações".
              Nosso prazo de resposta é de até 04 (quatro) dias.</p>
          </li>
        </ul> -->
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-telefones-e-ramais">
      <?php
        $groupTelephonesBranches = get_field('aba_telefones_e_ramais');
        $campusList = $groupTelephonesBranches['campus'];
      ?>
      <div class="payment-offers__accordion">
        <?php foreach($campusList as $campusItem) : ?>
        <div class="accordion__item">
          <?php
            $campusName = $campusItem['nome_do_campus'];
            $campusContactList = $campusItem['contato'];
          ?>
          <p class="accordion__title"><?php echo $campusName;?></p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">
              <?php foreach($campusContactList as $campusContactItem) : ?>
              <?php
                $localCampusName = $campusContactItem['local'];
                $localCampusNumbersList = $campusContactItem['numero'];
              ?>
              <div class="numbers__item">
                <p class="payment-offers__paragraph"><?php echo $localCampusName;?></p>
                <?php foreach($localCampusNumbersList as $campusNumber) : ?>
                <?php $number = $campusNumber['texto']; ?>
                <p class="payment-offers__paragraph"><b class="low"><?php echo $number;?></b></p>
                <?php endforeach;?>
              </div>
              <?php endforeach;?>

              <!-- <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Letras</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8737</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Logística</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8737</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Pedagogia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8737</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Recursos Humanos</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8737</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. Segurança no Trabalho, Gestão Ambiental e Segurança Privada
                </p>
                <p class="payment-offers__paragraph"><b class="low">3206-8740</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Recepção</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8732</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Seap III</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8733</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Seop</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8734</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Téc. de Segurança do Trabalho</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8736</b></p>
              </div> -->
            </div>
          </div>
        </div>
        <?php endforeach;?>
        <!-- <div class="accordion__item">
          <p class="accordion__title">Campus Comércio | Prédio IV</p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">
              <div class="numbers__item">
                <p class="payment-offers__paragraph">Carreiras</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8745</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de ADM</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Ciências Contábeis</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Enfermagem</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Gestão Comercial / Gestão Financeira</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Logística</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Recursos Humanos</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Segurança no Trabalho</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. de Serv. Social</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>


              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. Redes de Computadores e Análise e Desenvolvimento de
                  Sistemas</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Escritório Internacional</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8757</b></p>
              </div>



              <div class="numbers__item">
                <p class="payment-offers__paragraph">Seap IV</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8743</b></p>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion__item">
          <p class="accordion__title">Campus Tancredo Neves</p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. ADM</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8792</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Coord. Ciências Contábeis</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8792</b></p>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion__item">
          <p class="accordion__title">Centro Universitário Jorge Amado</p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">
              <div class="numbers__item">
                <p class="payment-offers__paragraph">Balcão de Justiça e Cidadania</p>
                <p class="payment-offers__paragraph"><b class="low">3366-0509</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Biblioteca</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8051</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Call Center</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8000</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Central de Atendimento ao Aluno</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8000</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Centro de Carreiras UNIJORGE</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8757 <br /> 3206-8466<br /> 3206-8745</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Clínica Escola</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8461</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Educação a Distância UNIJORGE.COM</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8000</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Extensão</p>
                <p class="payment-offers__paragraph"><b class="low">3271-9931</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Fax</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8099</b></p>
              </div>


              <div class="numbers__item">
                <p class="payment-offers__paragraph">Núcleo de Prática Jurídica</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8096</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Secretaria de Pós-Graduação</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8797 <br /> 3206-8798 <br /> 3206-8799</b></p>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion__item">
          <p class="accordion__title">Coordenações dos Cursos | Bacharelados e Licenciaturas - Campus Paralela</p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">
              <div class="numbers__item">
                <p class="payment-offers__paragraph">Administração / Ciências Biológicas / Ciências Contábeis / Relações
                  Internacionais</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8081</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Arquitetura e Urbanismo / Engenharias</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8072</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Comunicação Social / Design Gráfico</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8454</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Direito</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8078</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Educação Física</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8102</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Enfermagem</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8117</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Fisioterapia / Fonoaudiologia / Nutrição / Psicologia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8102</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Letras</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Pedagogia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>


              <div class="numbers__item">
                <p class="payment-offers__paragraph">Serviço Social</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8747</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Sistemas de Informação / Turismo</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>
            </div>
          </div>
        </div> -->

        <!-- <div class="accordion__item">
          <p class="accordion__title">Coordenações dos Cursos | Bacharelados e Licenciaturas - Campus Paralela</p>

          <div class="accordion__content">
            <p class="payment-offers__paragraph">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
              tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
              ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
          </div>
        </div> -->

        <!-- <div class="accordion__item">
          <p class="accordion__title">Coordenações dos Cursos | Superiores de Tecnologia - Campus Paralela</p>

          <div class="accordion__content">
            <div class="payment-offers__numbers">
              <div class="numbers__item">
                <p class="payment-offers__paragraph">Análise Desenvolvimento de Sistemas / Redes de Computadores</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Design de Interiores</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8072</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Design de Moda / Fotografia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8004</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Estética e Cosmética</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Gastronomia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Logística</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Produção Audiovisual / Produção Multimídia</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8004</b></p>
              </div>

              <div class="numbers__item">
                <p class="payment-offers__paragraph">Recursos Humanos</p>
                <p class="payment-offers__paragraph"><b class="low">3206-8011</b></p>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-atendimento-presencial">
      <div class="full">
        <?php
          $groupAttendancePresential = get_field('aba_atendimento_presencial');
        ?>
        <?php
          $contentAttendancePresential = $groupAttendancePresential['conteudo'];
        ?>
        <p class="payment-offers__paragraph">
          <?php echo $contentAttendancePresential;?>
        </p>
        <?php
          $btnAttendancePresential = $groupAttendancePresential['botao'];
          $btnAttendancePresentialText = $btnAttendancePresential['texto'];
          $btnAttendancePresentialUrl = $btnAttendancePresential['link'];
        ?>
        <a href="<?php echo $btnAttendancePresentialUrl;?>" target="_blank"
          class="payment-offers__button btn btn--newBlue"><?php echo $btnAttendancePresentialText;?></a>
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-ouvidoria">
      <div class="full">
        <?php
          $groupOmbudsman = get_field('aba_ouvidoria');
          $contentOmbudsman = $groupOmbudsman['conteudo'];
        ?>
        <?php echo $contentOmbudsman; ?>
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-central-de-atendimento">
      <div class="full">
        <?php
          $groupCallCenter = get_field('aba_central_de_atendimento');
          $contentCallCenter = $groupCallCenter['conteudo'];
        ?>
        <?php echo $contentCallCenter; ?>
        <!-- <p class="payment-offers__paragraph">
          Neste período de isolamento, o atendimento presencial está suspenso.
          <br /><br />

          Em caso de dúvidas ou solicitações, utilize nossos canais de comunicação:
        </p>

        <ul class="payment-offers__list">
          <li>
            <p class="payment-offers__paragraph">Chat on-line</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Ouvidoria - ouvidoria@unijorge.edu.br</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Call Center - 71 3206-8000</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">WhatsApp - 71 3206-8000</p>
          </li>
        </ul>

        <p class="payment-offers__paragraph">
          O Centro Universitário Jorge Amado, visando aprimorar e tornar mais eficaz o relacionamento entre a
          instituição e seus alunos, possui duas Centrais de Atendimento no campus Paralela e Comércio, através das
          quais o aluno poderá: esclarecer dúvidas sobre procedimentos acadêmicos, financeiros, de convênios e
          Pós-Graduação; entregar e receber o Termo de Compromisso de Estágio; receber diversos documentos como, por
          exemplo, atestados, históricos, declarações, certidões e extrato financeiro (que são solicitados por meio de
          requerimento eletrônico, através do Portal do Aluno, como prazo estabelecido para cada serviço); realizar
          matrícula e receber documentos acadêmicos e pessoais dos alunos/candidatos, etc.

          <br /><br />

          O atendimento nas Centrais de Atendimento (CEAT) é agendado. Para agendamento de atendimento você deve seguir
          os seguintes passos:
        </p>

        <ul class="payment-offers__list payment-offers__list--decimal">
          <li>
            <p class="payment-offers__paragraph">Acessar o site: www.unijorge.edu.br</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Clicar em Serviço ao Estudante / Central de atendimento / Faça seu
              agendamento;</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Preencher os dados (identificação, categoria, etc.), clicar no próximo
              passo e escolher o Tipo de Atendimento desejado;</p>
          </li>
          <li>
            <p class="payment-offers__paragraph">Escolher o dia e horário (disponíveis no sistema), confirmar até gerar
              o número de protocolo.</p>
          </li>
        </ul>

        <p class="payment-offers__paragraph">
          Caso não esteja disponível horário para agendamento, a Central de Atendimento (CEAT) disponibiliza senhas
          extras (condicionadas à demanda de atendimento). Ressaltamos que o atendimento é prioritário para senhas
          agendadas previamente e não para senhas extras.
          <br /><br />

          A Central de Atendimento está à disposição dos estudantes diariamente. Confira abaixo os horários de
          funcionamento de cada campus:
          <br /><br />

          <b>Horário Paralela:</b><br />
          2ª a 6ª das 7h30 às 20h<br />
          Sábado: das 8h às 12h<br /><br />

          <b>Atenção:</b> O aluno tem à sua disposição terminais de consulta/solicitação de serviços distribuídos pela
          instituição nos Prédios I e II, em todos os andares , na biblioteca e também nos laboratórios de informática.
        </p> -->
        <?php
          $btnCallCenter = $groupCallCenter['botao'];
          $btnCallCenterText = $btnCallCenter['texto'];
          $btnCallCenterUrl = $btnCallCenter['link'];
        ?>
        <a href="<?php echo $btnCallCenterUrl;?>" target="_blank"
          class="payment-offers__button btn btn--newBlue"><?php echo $btnCallCenterText;?></a>
      </div>
    </div>
  </div>
</section>
