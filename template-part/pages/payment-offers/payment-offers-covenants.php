<?php
global $isTestEnvironment;
$lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
$pathToImages = get_template_directory_uri() . '/dist/images/';
?>

<section class="payment-offers">
  <div class="banner">
    <?php
    $groupBanner = get_field('bannner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
    ?>
    <picture class="banner__image">
      <source media="(max-width:900px)" srcset="<?php echo $bannerMobileUrl; ?>">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerDesktopUrl; ?>" alt="<?php echo $bannerDesktopAlt; ?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div class="template-wisiwig">
      <?php the_field('conteudo'); ?>
    </div>

    <div>
    </div>
  </div>
  <div style="padding-left: 122px; padding-right: 73px;">
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f5f5f5;
      }

      .container {
        width: 80%;
        margin: 40px auto;
        text-align: left;
      }

      h2 {
        color: #014c84;
        font-family: "bebas-neue-by-fontfabric", sans-serif;
        font-size: 53px;
        margin-bottom: 10px;
      }

      .descricao {
        font-size: 16px;
        color: #333;
        margin-bottom: 30px;
      }

      .beneficios {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
      }

      .beneficio {
        background-color: #29bfcb;
        color: white;
        padding: 20px;
        width: 23%;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        text-align: center;

      }

      .beneficio img {
        width: 50px;
        height: auto;
        margin-bottom: 10px;
      }

      .beneficio h3 {
        font-size: 16px;
        margin-top: 10px;
      }

      .beneficio p {
        font-size: 14px;
      }

      .covenants {
        display: flex;
        height: 400px;
      }

      .partners__list {
        height: fit-content;
      }

      @media (max-width: 1024px) {
        .beneficios {
          flex-wrap: wrap;
        }

        .beneficio {
          width: 48%;
        }
      }

      @media (max-width: 768px) {
        .beneficios {
          flex-direction: column;
        }

        .beneficio {
          width: 100%;
        }
      }
    </style>
    <div class="container">
      <h2><?php the_field('subtitulo'); ?></h2>
      <p class="descricao">
        <?php the_field('texto_subtitulo'); ?>
      </p>

      <div class="beneficios">
        <div class="beneficio">
          <img src="<?php echo get_field('imagem_box_1'); ?>">
          <h3><?php the_field('titulo_box_1'); ?></h3>
          <p><?php the_field('texto_box_1'); ?></p>
        </div>
        <div class="beneficio">
          <img src="<?php echo get_field('imagem_box_2'); ?>">
          <h3><?php the_field('titulo_box_2'); ?></h3>
          <p><?php the_field('texto_box_2'); ?></p>
        </div>
        <div class="beneficio">
          <img src="<?php echo get_field('imagem_box_3'); ?>">
          <h3><?php the_field('titulo_box_3'); ?></h3>
          <p><?php the_field('texto_box_3'); ?></p>
        </div>
        <div class="beneficio">
          <img src="<?php echo get_field('imagem_box_4'); ?>">
          <h3><?php the_field('titulo_box_4'); ?></h3>
          <p><?php the_field('texto_box_4'); ?></p>
        </div>
      </div>
    </div>
  </div>
  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="payments-offers-simulator">

      <input type="radio" name="payment-offers-finance" id="payments-offers-alunos" />
      <label class="payment-offers__tab" for="payments-offers-alunos">Empresas Conveniadas</label>
      <h3 style="display: none;">Empresas Conveniadas</h3>

      <input type="radio" name="payment-offers-finance" id="payments-offers-simulator" checked />
      <label class="payment-offers__tab" for="payments-offers-simulator">Simule desconto para empresas</label>
      <h3 style="display: none;">Simule desconto para empresas</h3>

      <input type="radio" name="payment-offers-finance" id="payments-offers-empresas" />
      <label class="payment-offers__tab" for="payments-offers-empresas">Cadastre sua empresa</label>
      <h3 style="display: none;">Cadastre dua Empresa</h3>
    </div>
    <?php
    $groupCompanysConvenants = get_field('aba_empresas_conveniadas');
    $firstTextCompanysConvenants = $groupCompanysConvenants['primeiro_texto'];
    ?>

    <div class="payment-offers__content" data-tab-content="payments-offers-simulator">
      <div class="full">
        <p>Se você é colaborador de uma empresa conveniada, descubra agora o seu desconto.</p>
        <div class="simulator inner">
          <div class="simulator__simule" id="simulador-simule">
            <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
              <input name="origem" value="OLBR-5491" class="hidden valid" id="origem" aria-invalid="false">
              <input type="text" name="campanha" class="hidden" value="" id="campanha">
              <input type="hidden" name="empresa_nome" id="empresa_nome" value="">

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
                  <input type="text" name="email" class="form-control" placeholder="E-mail" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+.[a-z]{2,4}$" id='email'>
                </div>
                <div>
                  <input type="text" name="cpf" class="form-control" placeholder="CPF" required='true' id='cpf'>
                  <input name="cpfflag" id="cpfflag" class="hidden">
                </div>
                <div>
                  <input type="tel" name="celular" class="form-control " placeholder="Celular" id='celular'>
                  <input name="celtag" id="celflag" class="hidden">
                </div>
                <div>
                  <select style="padding-top: 7px;padding-bottom: 7px;" class="form-control" name="empresa" id="empresa" required="true" ng-model="lead.empresa" ng-options="f.nombre for f in DataEmpresas track by f.id">
                    <?php
                    global $wpdb;

                    // remove duplicados no SELECT (sem mexer na tabela), pegando o menor cod_empresa por nome
                    $empresas = $wpdb->get_results(
                      "SELECT MIN(cod_empresa) AS cod_empresa, Nome
                      FROM empresas_convenio
                      GROUP BY Nome
                      ORDER BY Nome ASC"
                    );
                    ?>
                    <option value="">Empresa</option>
                    <?php if (!empty($empresas)) : ?>
                      <?php foreach ($empresas as $e):
                        $nome = preg_replace('/\s+/u', ' ', trim($e->Nome));
                        $id   = (int) $e->cod_empresa;
                      ?>
                        <option value="<?php echo esc_attr($id); ?>"><?php echo esc_html($nome); ?></option>
                      <?php endforeach; ?>

                    <?php endif; ?>

                  </select>
                </div>
              </div>
              <div>
                <label for="info-contact-crm-b2b" style="color: #fff; display: block;">Como você prefere ser contatado?</label>
                <select class="form-control" id="info-contact-crm-b2b" name="forma_contato" required>
                  <option value="" selected disabled>Preferência de Contato</option>
                  <option value="whatsapp">WhatsApp</option>
                  <option value="email">E-mail</option>
                  <option value="telefone">Telefone</option>
                  <option value="qualquer">Qualquer</option>
                </select>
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
            <div class="sucess__wrapper">
              <div class="box-formulario">
                <div class="box-resultado">
                  <h3>Parabéns!</h3>
                  <div class="divresult" id="desconto"></div>
                  <div class="botaoenviar">
                    <a class="btn btn--newBlue" id="inscricao2" target="blank" onclick="window.open('https://ambiente-hep3.lyceum.com.br/processo-seletivo/r/historico');">Faça já a sua inscrição</a>
                  </div>
                </div>
                <div class="aviso">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="payment-offers__content" data-tab-content="payments-offers-empresas">
    <div class="full">
      <?php
      $groupRegisterCompany = get_field('aba_cadastre_sua_empresa');
      $textDescriptionForm = $groupRegisterCompany['texto_descritivo_do_formulario'];
      ?>
      <p class="payment-offers__paragraph">
        <?php echo $textDescriptionForm; ?>
      </p>

      <form class="payment-offers__form payment-offers__form--company" name="payment_offers" id="form-subscription-convenants-company">
        <p class="form__title">Cadastre sua empresa</p>

        <div>
          <input type="text" placeholder="Nome" name="nome" required />
        </div>

        <div>
          <input type="text" placeholder="CNPJ" class="mask-cnpj" name="cnpj" required />
        </div>

        <div>
          <input type="text" placeholder="Responsável" name="responsavel" required />
        </div>

        <div>
          <input type="number" placeholder="Número de Funcionários" name="numero_funcionarios" required />
        </div>

        <div>
          <input type="text" placeholder="Telefone" class="mask-phone" name="telefone" required />
        </div>

        <div>
          <input type="text" placeholder="Celular" class="mask-phone" name="celular" />
        </div>

        <div>
          <input type="email" placeholder="E-mail" name="email" required />
        </div>

        <div>
          <input type="text" placeholder="CEP" maxlength="9" class="mask-postcode" name="cep" required />
        </div>

        <div>
          <input type="text" placeholder="Endereço" id="endereco" name="endereco" required />
        </div>

        <div>
          <input type="text" placeholder="Complemento" name="complemento" />
        </div>

        <div>
          <input type="text" placeholder="Número" name="numero" />
        </div>

        <div>
          <input type="text" placeholder="Bairro" id="bairro" name="bairro" />
        </div>

        <div>
          <select id="estado" name="estado" required>
            <option disabled="true" selected="true">Estado</option>
            <option value="AC">Acre</option>
            <option value="AL">Alagoas</option>
            <option value="AP">Amapá</option>
            <option value="AM">Amazonas</option>
            <option value="BA">Bahia</option>
            <option value="CE">Ceará</option>
            <option value="DF">Distrito Federal</option>
            <option value="ES">Espírito Santo</option>
            <option value="GO">Goiás</option>
            <option value="MA">Maranhão</option>
            <option value="MT">Mato Grosso</option>
            <option value="MS">Mato Grosso do Sul</option>
            <option value="MG">Minas Gerais</option>
            <option value="PA">Pará</option>
            <option value="PB">Paraíba</option>
            <option value="PR">Paraná</option>
            <option value="PE">Pernambuco</option>
            <option value="PI">Piauí</option>
            <option value="RJ">Rio de Janeiro</option>
            <option value="RN">Rio Grande do Norte</option>
            <option value="RS">Rio Grande do Sul</option>
            <option value="RO">Rondônia</option>
            <option value="RR">Roraima</option>
            <option value="SC">Santa Catarina</option>
            <option value="SP">São Paulo</option>
            <option value="SE">Sergipe</option>
            <option value="TO">Tocantins</option>
          </select>
        </div>

        <div>
          <input type="text" placeholder="Cidade" id="cidade" name="cidade" required />
        </div>

        <button class="payment-offers__button btn btn--newBlue" name="payment_offers-submit" id="btn-form-subscription-convenants-company">Enviar</button>
      </form>
    </div>
  </div>
  </div>

  <div class="payment-offers__partners">
    <?php
    $groupCompanysConvenantsBlock = get_field('conteudo_bloco_empresas_conveniadas');
    $titleCompanysConvenants = $groupCompanysConvenantsBlock['titulo'];
    ?>
    <p class="partners__title"><?php echo $titleCompanysConvenants; ?></p>
    <h3 style="display: none;"><?php echo $titleCompanysConvenants; ?></h3>

    <div class="covenants">

      <div class="partners__list">
        <?php
        $count = 1;
        ?>
        <?php
        $companysConvenants = $groupCompanysConvenantsBlock['empresas_conveniadas'];
        ?>
        <?php foreach ($companysConvenants as $company) : ?>
          <?php
          $nameCompany = $company['nome_da_empresa'];
          ?>
          <?php if ($count === 1) : ?>
            <?php echo '<div>'; ?>
          <?php endif; ?>
          <p><?php echo $nameCompany; ?></p>
          <?php if ($count % 4 === 0) : ?>
            <?php echo '</div>'; ?>
          <?php $count = 0;
          endif; ?>
        <?php $count++;
        endforeach; ?>
      </div>

      <div class="b2b-find">
        <?php
        $btnGroupCompanysConvenants = $groupCompanysConvenantsBlock['botao'];
        $btnTextCompanysConvenants = $btnGroupCompanysConvenants['texto'];
        $btnArchiveCompanysConvenants = $btnGroupCompanysConvenants['arquivo']['url'];
        ?>
        <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'b2b'); ?>
      </div>
    </div>

    <div class="consultants">

      <h2 style="color: #004b78;font-size: 38px;">CONSULTORES</h2>
      <p class="payment-offers__paragraph">
        <?php echo $textInformative; ?>
      </p>
      <?php get_template_part('template-part/pages/payment-offers/payment-offers', 'consultants'); ?>
    </div>
  </div>

  <script>
    changeTab();

    function getEmpresaNomeLimpo() {
      const raw = document.querySelector('#empresa option:checked')?.textContent || '';
      return raw.replace(/\s+/g, ' ').trim();
    }

    const formularioConvenios = document.querySelector('.payment-offers__content[data-tab-content="payments-offers-simulator"] form#form-desconto');
    if (formularioConvenios) {
      formularioConvenios.addEventListener('submit', function() {
        const campoEmpresa = formularioConvenios.querySelector('#empresa_nome');
        if (campoEmpresa) campoEmpresa.value = getEmpresaNomeLimpo();
      });
    }
  </script>





</section>
<style>
  form#form-subscription-convenants {
    max-width: 730px;
  }

  form#form-subscription-convenants .form__input {
    border-radius: 15px
  }

  div#form-fields,
  div#col-left,
  div#col-right {
    gap: 18px;
    display: flex;
    flex-direction: column;
  }

  div#form-fields {
    width: 100%;
  }

  @media (min-width: 768px) {
    form#form-subscription-convenants {
      width: 100%;
      padding: 30px 57px;
    }

    div#form-fields {
      flex-direction: row;
      justify-content: space-between;
    }

    div#col-left,
    div#col-right {
      flex-direction: column;
      width: 100%;
    }
  }
</style>