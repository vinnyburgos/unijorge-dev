<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<?php
  $groupBanner = get_field("banner");
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerMobileAlt = $groupBanner['banner_mobile']['alt'];
?>

<section class="pressroom">
  <div class="banner">
    <picture class="banner__image">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAlt; ?>">
    </picture>
  </div>

  <?php
    $groupTitle = get_field("titulo_da_secao");
    $title = $groupTitle['titulo'];
  ?>
  <div class="pressroom__body">
    <div>
      <h1 class="pressroom__title">
        <?php echo $title; ?>
      </h1>
    </div>

    <div>
    </div>
  </div>

  <div class="pressroom__box">
    <div class="pressroom__tabs pressroom__tabs--scroll"
      data-active-tab="contato">
      <input type="radio" name="pressroom-attendance" id="contato" checked />
      <label class="pressroom__tab" for="contato">Contato</label>
      <h3 style="display: none;">Contato</h3>

      <!--input type="radio" name="pressroom-attendance" id="cadastro" />
      <label class="pressroom__tab" for="cadastro">Cadastro</label>
      <h3 style="display: none;">Cadastro</h3>

      <input type="radio" name="pressroom-attendance" id="downloads" />
      <label class="pressroom__tab"
        for="downloads">Downloads</label>
        <h3 style="display: none;">Downloads</h3-->
    </div>

    <?php
      $groupContentContat = get_field("conteudo_contato");
      $description = $groupContentContat['descricao'];
      $descriptionDestaque = $groupContentContat['descricao_destaque'];
      $descriptionList = $groupContentContat['descricao_lista']
    ?>
    <div class="pressroom__content" data-tab-content="contato">
      <div class="full full--contato">
        <p>
          <?php echo $description; ?>
        </p>

        <p>
          <?php echo $descriptionDestaque; ?>
        </p>
        <br/><br/>

        <?php foreach($descriptionList as $item) : ?>
          <?php
            $textList = $item['contato_lista'];
          ?>
          <p>
            <?php echo $textList; ?>
          </p>
          <br/><br/>
        <?php endforeach; ?>
      </div>
    </div>

    <!--?php
      $groupContentCadastro = get_field("conteudo_cadastro");
      $paragraph = $groupContentCadastro['paragrafo'];
    ?>
    <div class="pressroom__content" data-tab-content="cadastro">
      <div class="full">
        <p class="pressroom__paragraph">
          <!-?php echo $paragraph; ?>
        </p>

        <form class="pressroom__form " name="pressroom__cadastro">
          <div class="form__content">
            <div class="form__input">
              <input type="text" placeholder="Nome" name="nome"/>
            </div>

            <div class="form__input">
              <input type="text" placeholder="Telefone" name="telefone"/>
            </div>

            <div class="form__input">
              <input type="email" placeholder="E-mail" name="email"/>
            </div>

            <div class="form__input">
              <input type="text" placeholder="Data de aniversário (dd/mm/aaaa)" name="aniversario" required/>
            </div>

            <div class="form__input">
              <select name="estado">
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

            <div class="form__input">
              <input type="text" placeholder="Cidade" name="cidade" required/>
            </div>

            <div class="form__input">
              <input type="text" placeholder="Veículo que trabalha" name="veiculo" required/>
            </div>

            <div class="form__input">
              <input type="text" placeholder="Cargo" name="cargo" required/>
            </div>
          </div>

          <button class="pressroom__button">Enviar</button>
        </form>
      </div>
    </div>

    <!-?php
      $groupContentDownloads = get_field("conteudo_downloads");
      $description = $groupContentDownloads['descricao'];
      $btnTexto = $groupContentDownloads['texto_botao'];
      $btnUrl = $groupContentDownloads['url_botao'];
    ?>
    <div class="pressroom__content" data-tab-content="downloads">
      <div class="full">
        <p class="pressroom__paragraph pressroom__paragraph--downloads">
          <!-?php echo $description; ?>
        </p>

        <a href="<!_?php echo $btnUrl; ?>" target="_blank" class="pressroom__paragraph pressroom__paragraph--downloads">
          <!_?php echo $btnTexto; ?>
        </a>

        <form class="pressroom__form pressroom__form--small" name="pressroom__login">

            <div class="form__input">
              <input type="text" placeholder="Login" name="login"/>
            </div>

            <div class="form__input">
              <input type="password" placeholder="Senha" name="senha"/>
            </div>

            <button class="pressroom__button pressroom__button--downloads">Enviar</button>
        </form>
      </div>
    </div-->

  </div>
</section>
