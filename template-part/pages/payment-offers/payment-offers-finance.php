<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="payment-offers">
  <div class="banner">
    <?php
      $groupBanner = get_field('banner');
      $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
      $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
      $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
      $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
    ?>

    <picture class="banner__image">
      <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
      <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div class="template-wisiwig">
      <?php the_field('conteudo');?>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="fies">
      <input type="radio" name="payment-offers-finance" id="fies" checked />
      <label class="payment-offers__tab" for="fies">FIES</label>
      <h3 style="display: none;">FIES</h3>

      <!--input type="radio" name="payment-offers-finance" id="pravaler" />
      <label class="payment-offers__tab" for="pravaler">PRAVALER</label-->
      <h3 style="display: none;">PRAVALER</h3>
    </div>

    <div class="payment-offers__content" data-tab-content="fies">
      <?php
        $groupTabFies = get_field('aba_fies');
        $firstTabFies = $groupTabFies['primeiro_texto'];
      ?>
      <div>
        <p class="payment-offers__paragraph">
          <?php echo $firstTabFies;?>
        </p>
        <?php
          $groupTextDocument = $groupTabFies['texto_documentos'];
          $titleTextDocument = $groupTextDocument['titulo'];
          $textTextDocument = $groupTextDocument['texto'];
        ?>
        <p class="payment-offers__subtitle"><?php echo $titleTextDocument;?></p>

        <p class="payment-offers__paragraph">
          <?php echo $textTextDocument;?>
        </p>
      </div>
      <?php
        $tableImage = $groupTabFies['imagem_tabela_fies'];
        $tableImageUrl = $tableImage['url'];
        $tableImageAlt = $tableImage['alt'];
      ?>
      <div>
        <div class="payment-offers__table">
          <img src="<?php echo $tableImageUrl;?>" alt="<?php echo $tableImageAlt;?>">
        </div>
      </div>

      <div class="full">
        <div class="payment-offers__accordion">
          <?php
            $listInformationsFies = $groupTabFies['informacoes_fies'];
          ?>
          <?php foreach($listInformationsFies as $informationFiesItem) : ?>
          <?php
            $titleInformation = $informationFiesItem['titulo'];
            $textInformation = $informationFiesItem['conteudo'];
          ?>
          <div class="accordion__item">
            <p class="accordion__title"><?php echo $titleInformation;?></p>

            <div class="accordion__content">
              <?php echo $textInformation;?>
            </div>
          </div>
          <?php endforeach;?>
          <!-- <div class="accordion__item">
            <p class="accordion__title">Para a entrevista 2021.2 FIES</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
                <strong>1. </strong>RG e CPF do aluno e dos demais membros do grupo
                familiar maior de idade seguintes graus de parentesco: pai, padrasto, mãe, madrasta, cônjuge,
                companheiro (a), filho(a), enteado(a), irmão(ã), avô(ó). Menores de idade, certidão de nascimento;<br>
                <strong>2. </strong>Histórico Escolar do Ensino Médio. (aluno)<br>
                <strong>3. </strong>Seguro Prestamista<br>
                <strong>4. </strong>Certidão de Casamento, Divórcio ou Separação Judicial de todos os membros do grupo
                familiar, conforme o caso;<br>
                <strong>5. </strong>Certidão de óbito se houver caso de morte no grupo familiar;<br>
                Salvo em caso de dúvidas será apresentado, somente um dos seguintes comprovantes de condições de moradia
                do aluno e dos membros do grupo familiar.<br>
                <strong>6. </strong>Comprovante de condições de moradia em nome do aluno e membros do grupo familiar
                apresentando:<br>
                <strong>6.1</strong> - Contas de água, gás, energia elétrica ou telefone (fixo ou móvel).<br>
                <strong>6.2</strong> - Contratos de aluguel em vigor, com firma do proprietário do imóvel reconhecida em
                cartório, acompanhado de um dos comprovantes de conta de água, gás, energia elétrica ou telefone em nome
                do proprietário do imóvel.<br>
                <strong>6.3</strong> - Declaração do proprietário do imóvel confirmando a residência, com firma
                reconhecida em cartório, acompanhada de um dos comprovantes de conta de água, gás, energia elétrica ou
                telefone em nome do proprietário do imóvel.<br>
                <strong>6.4 </strong>- Declaração anual do Imposto de Renda Pessoa Física – IRPF.<br>
                <strong>6.5&nbsp;</strong>- Demonstrativo ou comunicado do Instituto Nacional do Seguro Social - INSS ou
                da Receita Federal do Brasil – RFB.<br>
                <strong>6.7&nbsp;</strong>- Boleto bancário de mensalidade escolar, de mensalidade de plano de saúde, de
                condomínio ou de financiamento habitacional.<br>
                <strong>6.8</strong> - Fatura de cartão de crédito.<br>
                <strong>6.9</strong> - Extrato ou demonstrativo bancário de outras contas, corrente ou poupança.<br>
                <strong>6.10</strong> - Extrato ou demonstrativo bancário de empréstimo ou aplicação financeira.<br>
                <strong>6.11&nbsp;</strong>- Extrato do Fundo de Garantia do Tempo de Serviço – FGTS.<br>
                <strong>6.12</strong>.- Guia ou carnê do Imposto Predial e Territorial Urbano - IPTU ou do Imposto sobre
                a Propriedade de Veículos Automotores - IPVA Salvo em caso de dúvidas será apresentado, somente um dos
                seguintes comprovantes de rendimento do aluno e dos membros do grupo familiar.
              </p>
            </div>
          </div>
          <div class="accordion__item">
            <p class="accordion__title">Assalariados</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
                • Três últimos contracheques, no caso de renda fixa.<br>
                • Seis últimos contracheques, quando houver pagamento de comissão.<br>
                • Seis últimos contracheques, no caso de pagamento de hora extra.<br>
                • Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                notificação de restituição.<br>
                • CTPS registrada e atualizada.<br>
                • CTPS registrada e atualizada ou carnê do INSS com recolhimento em dia, no caso de empregada
                doméstica.<br>
                • Extrato da conta vinculada do trabalhador no FGTS referente aos seis últimos meses.
              </p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Atividade Rural</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
                • Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                notificação de restituição.<br>
                • Declaração de Imposto de Renda Pessoa Jurídica – IRPJ.<br>
                • Quaisquer declarações tributárias referentes a pessoas jurídicas vinculadas ao estudante ou a membros
                de seu grupo familiar, quando for o caso.<br>
                • Extratos bancários dos últimos três meses, pelo menos, da pessoa física e das pessoas jurídicas
                vinculadas.<br>
                • Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                notificação de restituição.<br>
                • Notas fiscais de vendas dos últimos seis meses.</p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Aposentados e Pensionistas</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
              <ul>
                <li>• Três últimos comprovantes de recebimento de aposentadoria ou pensão, pelo menos. Extratos
                  bancários
                  dos últimos três meses, pelo menos.</li>
                <li>• Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                  notificação de restituição</li>
                <li>• Extrato de pagamento dos últimos três meses emitido pela Internet no endereço eletrônico
                  http://www.mpas.gov.br.</li>
              </ul>
              </p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Autônomos</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
              <ul>
                <li>• Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                  notificação de restituição.</li>
                <li>• Quaisquer declarações tributárias referentes a pessoas jurídicas vinculadas ao estudante ou a
                  membros de seu grupo familiar, quando for o caso.</li>
                <li>• Guias de recolhimento ao INSS dos três últimos meses, compatíveis com a renda declarada.</li>
                <li>• Extratos bancários dos últimos três meses, pelo menos.</li>
              </ul>
              </p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Profissionais Liberais</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
              <ul>
                <li>• Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                  notificação de restituição.</li>
                <li>• Quaisquer declarações tributárias referentes a pessoas jurídicas vinculadas ao estudante ou a
                  membros de seu grupo familiar, quando for o caso.</li>
                <li>• Guias de recolhimento ao INSS dos três últimos meses, compatíveis com a renda declarada.</li>
                <li>• Extratos bancários dos últimos três meses, pelo menos.</li>
              </ul>
              </p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Sócios e Dirigentes de Empresas</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
              <ul class="list-in-list">
                <li>• Três últimos contracheques de remuneração mensal.</li>
                <li>• Declaração de IRPF acompanhada do recibo de entrega à Receita Federal do Brasil e da respectiva
                  notificação de restituição.</li>
                <li>• Declaração de Imposto de Renda Pessoa Jurídica – IRPJ.</li>
                <li>• Quaisquer declarações tributárias referentes a pessoas jurídicas vinculadas ao estudante ou a
                  membros de seu grupo familiar, quando for o caso.</li>
                <li>• Extratos bancários dos últimos três meses, pelo menos, da pessoa física e das pessoas jurídicas
                  vinculadas.</li>
                <li>• Para comprovar que o aluno ou membro familiar não tem vínculo empregatício:
                  <ul>
                    <li>• Carteira de trabalho (pág. da foto, qualificação civil e pág. do último contrato assinado e a
                      pág. seguinte em branco) do aluno e dos demais membros do grupo familiar.</li>
                  </ul>
                </li>
                <li>• Para o aluno ou membro do grupo familiar que não possui Carteira de trabalho, retirar junto aos
                  órgãos abaixo relacionados o nada consta:
                  <ul>
                    <li>• INSS (Nada consta da Previdência) Qualquer posto de atendimento</li>
                    <li>• Estado (Nada consta do Estado) site www.certidaoprevidencia.ba.gov.br</li>
                    <li>• Município (Nada consta do Município) – IPS – (em frente ao Colégio Central).</li>
                  </ul>
                </li>
              </ul>
              </p>
            </div>
          </div>

          <div class="accordion__item">
            <p class="accordion__title">Contratação</p>

            <div class="accordion__content">
              <p class="payment-offers__paragraph">
              <ul>
                <li>• Após concluir a contratação no agente financeiro enviar o contrato através do&nbsp;<u><a
                      href="http://web.unijorge.edu.br/TelaNaoAluno/?_ga=2.47586919.1798961213.1530790039-656904333.1490892875"><span
                        style="color:#3498db;">AtendeDesk</span></a><span style="color:#3498db;">.</span></u></li>
              </ul>
              </p>
            </div>
          </div> -->
        </div>
        <?php
          $btnFies = $groupTabFies['botao'];
          $btnFiesText = $btnFies['texto'];
          $btnFiesLink = $btnFies['link'];
        ?>
        <a target="_blank" href="<?php echo $btnFiesLink;?>"
          class="payment-offers__button btn btn--newBlue"><?php echo $btnFiesText;?></a>
        <?php
          $centerFiesUJ = $groupTabFies['central_fies_texto'];
          $centerFiesUJTitle = $centerFiesUJ['titulo'];
          $centerFiesUJContent = $centerFiesUJ['conteudo'];
        ?>
        <p class="payment-offers__subtitle"><?php echo $centerFiesUJTitle;?></p>

        <p class="payment-offers__paragraph">
          <?php echo $centerFiesUJContent;?>
        </p>
        <?php
          $btnFiesCenterUJ = $centerFiesUJ['botao'];
          $btnFiesCenterUJText = $btnFiesCenterUJ['texto'];
          $btnFiesCenterUJLink = $btnFiesCenterUJ['link'];
        ?>

        <a href="<?php echo $btnFiesCenterUJLink;?>" class="payment-offers__link"><?php echo $btnFiesCenterUJText;?></a>
      </div>
    </div>


    <div class="payment-offers__content d-block" data-tab-content="pravaler">
      <?php
        $groupTabPraValer = get_field('aba_pravaler');
        $textPraValer = $groupTabPraValer['texto'];
        $btnPraValer = $groupTabPraValer['botao'];
        $btnPraValerText = $btnPraValer['texto'];
        $btnPraValerLink = $btnPraValer['link'];
      ?>
      <p class="payment-offers__paragraph">
        <?php echo $textPraValer;?>
      </p>
      <br>
      <a target="_blank" href="<?php echo $btnPraValerLink;?>"
        class="payment-offers__button btn btn--newBlue"><?php echo $btnPraValerText;?></a>
    </div>
  </div>














</section>