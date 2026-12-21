<script defer>
  function disparo_princ() {

    setInterval(function() {
      $('#inscri-entrance > option:nth-child(5)').html('ProUni');
      $("#inscri-entrance").empty().trigger("change");
    }, 500);

    //REUNE DADOS
    url_string = window.location.href;
    url = new URL(url_string);


    var modal = $('#inscri-header > div:nth-child(9) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var nomeCursoV = $('#inscri-header > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('#inscri-header > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var campusV = $('#inscri-header > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('#inscri-header > div:nth-child(10) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var forma = $('#inscri-header > div:nth-child(8) > span > span.selection > span > span.select2-selection__rendered').html();
    var turno = $('#inscri-header > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();

    var modalCod = '';
    var tipoOp = '';
    var campanha = '';
    var origem = '';

    var nome = $('#inscri-header > div:nth-child(3) > input[type=text]:nth-child(2)').val() + ' ' + $('#inscri-header > div:nth-child(4) > input[type=text]').val();
    var primeiroNome = $('#inscri-header > div:nth-child(3) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('#inscri-header > div:nth-child(4) > input[type=text]').val();
    var cpf = $('#inscri-header > div:nth-child(7) > input[type=text]').val();
    var email = $('#inscri-header > div:nth-child(5) > input[type=email]').val();
    var cel = $('#inscri-header > div:nth-child(6) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");


    if (modal != '') {

      hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Botao Inscreva-se" +
        '&ies=' + "UJ" +
        '&campanha=' + campanha +
        '&utmSource=' + landingSource +
        '&utmMedium=' + landingMedium +
        '&utmTerm=' + landingTerm +
        '&utmContent=' + landingContent +
        '&utmIP=' + landingIP +
        '&tipo=' + tipo +
        '&modal=' + modal +
        '&turno=' + turno +
        '&campus=' + campus +
        '&curso=' + curso +
        '&origem=' + origem +
        '&forma=' + forma +
        '&nome=' + $('#inscri-header > div:nth-child(3) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('#inscri-header > div:nth-child(4) > input[type=text]').val() +
        '&email=' + email +
        '&cpf=' + cpf +
        '&celular=' + cel +
        '&empresa=' + "." +
        '&hutk=' + hutk +
        '&url_request=' + encodeURIComponent(window.location.href) +
        '';

      // SALVANDO DADOS HUBSPOT
      $.ajax({
        type: "POST",
        async: false,
        url: "https://recursoslab.com/API/Hubspot/contact.php",
        data: dadosHub
      });

      //META
      var userIP = $('#userIP').val();
      var sha256 = function sha256(ascii) {
        function rightRotate(value, amount) {
          return (value >>> amount) | (value << (32 - amount));
        };

        var mathPow = Math.pow;
        var maxWord = mathPow(2, 32);
        var lengthProperty = 'length'
        var i, j; // Used as a counter across the whole file
        var result = ''

        var words = [];
        var asciiBitLength = ascii[lengthProperty] * 8;

        //* caching results is optional - remove/add slash from front of this line to toggle
        // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
        // (we actually calculate the first 64, but extra values are just ignored)
        var hash = sha256.h = sha256.h || [];
        // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
        var k = sha256.k = sha256.k || [];
        var primeCounter = k[lengthProperty];
        /*/
        var hash = [], k = [];
        var primeCounter = 0;
        //*/

        var isComposite = {};
        for (var candidate = 2; primeCounter < 64; candidate++) {
          if (!isComposite[candidate]) {
            for (i = 0; i < 313; i += candidate) {
              isComposite[i] = candidate;
            }
            hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
            k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
          }
        }

        ascii += 'x80' // Append Ƈ' bit (plus zero padding)
        while (ascii[lengthProperty] % 64 - 56) ascii += 'x00' // More zero padding
        for (i = 0; i < ascii[lengthProperty]; i++) {
          j = ascii.charCodeAt(i);
          if (j >> 8) return; // ASCII check: only accept characters in range 0-255
          words[i >> 2] |= j << ((3 - i) % 4) * 8;
        }
        words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
        words[words[lengthProperty]] = (asciiBitLength)

        // process each chunk
        for (j = 0; j < words[lengthProperty];) {
          var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
          var oldHash = hash;
          // This is now the undefinedworking hash", often labelled as variables a...g
          // (we have to truncate as well, otherwise extra entries at the end accumulate
          hash = hash.slice(0, 8);

          for (i = 0; i < 64; i++) {
            var i2 = i + j;
            // Expand the message into 64 words
            // Used below if 
            var w15 = w[i - 15],
              w2 = w[i - 2];

            // Iterate
            var a = hash[0],
              e = hash[4];
            var temp1 = hash[7] +
              (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
              +
              ((e & hash[5]) ^ ((~e) & hash[6])) // ch
              +
              k[i]
              // Expand the message schedule if needed
              +
              (w[i] = (i < 16) ? w[i] : (
                w[i - 16] +
                (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                +
                w[i - 7] +
                (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
              ) | 0);
            // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
            var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
              +
              ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

            hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
            hash[4] = (hash[4] + temp1) | 0;
          }

          for (i = 0; i < 8; i++) {
            hash[i] = (hash[i] + oldHash[i]) | 0;
          }
        }

        for (i = 0; i < 8; i++) {
          for (j = 3; j + 1; j--) {
            var b = (hash[i] >> (j * 8)) & 255;
            result += ((b < 16) ? 0 : '') + b.toString(16);
          }
        }
        return result;
      };

      email_hash = sha256(email);
      ph_hash = sha256(cel);
      name_hash = sha256(primeiroNome);
      lastname_hash = sha256(sobrenome);

      var utcTimestamp = new Date().getTime();
      var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

      clientUserAgent = navigator.userAgent;

      var data_json_meta = '';
      data_json_meta += '{';
      data_json_meta += '    "data": [{';
      data_json_meta += '        "event_name": "Lead",';
      data_json_meta += '        "event_id": "lead_01",';
      data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
      data_json_meta += '        "action_source": "website",';
      data_json_meta += '        "user_data": {';
      data_json_meta += '            "em": "' + email_hash + '",';
      data_json_meta += '            "ph": "' + ph_hash + '",';
      data_json_meta += '            "fn": "' + name_hash + '",';
      data_json_meta += '            "ln": "' + lastname_hash + '",';
      data_json_meta += '            "client_ip_address": "' + userIP + '",';
      data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
      data_json_meta += '        }';
      data_json_meta += '    }]';
      data_json_meta += '}';


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          },
          body: data_json_meta
        })
        .then(response => response.json())
        .then(response => console.log(JSON.stringify(response)))
      console.log(data_json_meta);

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Botao Inscreva-se" +
        '&ies=' + "UJ" +
        '&utmSource=' + landingSource +
        '&utmMedium=' + landingMedium +
        '&utmTerm=' + landingTerm +
        '&utmContent=' + landingContent +
        '&utmIP=' + landingIP +
        '&tipo=' + tipo +
        '&modal=' + modal +
        '&turno=' + turno +
        '&campus=' + campus +
        '&curso=' + curso +
        '&forma=' + forma +
        '&nome=' + nome +
        '&email=' + email +
        '&cpf=' + cpf +
        '&celular=' + cel +
        '&hutk=' + hutk +
        '&url=' + encodeURIComponent(window.location.href) +
        '';

      $.ajax({
        type: "POST",
        async: false,
        url: "https://recursoslab.com/API/leadsInternos/UJ/control/cadLead.php",
        data: dadosInternos,
        success: function(data) {
          console.log(data);
          //alert(data);

        }
      });

    }
  }
</script>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<footer class="footer">

  <div class="footer__menus">
    <div class="footer__menus__menu footer__menus__menu__1">
      <h5 class="footer__menus__menu__title">
        A UNIJORGE
      </h5>
      <div class="footer__menus__menu__list footer__menus__menu__list--flex">
        <ul class="footer__menus__menu__list--two">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/sobre/">
              Porque a UJ
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/instituto-de-saude/">
              Instituto de saúde
            </a>
          </li>
          <!-- <li class="footer__menus__menu__list__item">
              <a class="footer__menus__menu__list__item__link" href="#">
                Biblioteca
              </a>
            </li> -->
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/laboratorios">
              Laboratórios
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/sedes">
              Campi/Unidades
            </a>
          </li>
          <!-- <li class="footer__menus__menu__list__item">
              <a class="footer__menus__menu__list__item__link" href="#">
                Projetos Unijorge
              </a>
            </li> -->
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="/seja-nosso-parceiro-ead/">
              Seja nosso parceiro EAD
            </a>
          </li>

          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/regulamentos">
              Regulamentos
            </a>
          </li>
        </ul>

        <ul class="footer__menus__menu__list--two">
          <!-- <li class="footer__menus__menu__list__item">
              <a class="footer__menus__menu__list__item__link" href="#">
                Projetos UJ
              </a>
            </li> -->
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/codigo-de-etica">
              Código de ética
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/politica-de-privacidade">
              Política de privacidade
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/acessibilidade">
              Acessibilidade
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/responsabilidade-social">
              Responsabilidade social
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/relatorios/">
              Relatórios
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href=" https://app.unijorge.edu.br/fornecedor">
              Cadastro de Fornecedor
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer__menus__menu footer__menus__menu__2">
      <h5 class="footer__menus__menu__title">
        Cursos
      </h5>

      <ul class="footer__menus__menu__list">
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/listagem-de-cursos/?categoryId=10&parentCategory=9">
            Graduação
          </a>
        </li>
        <!--<li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/listagem-de-cursos/?categoryId=11&parentCategory=9">
              Pós-graduação e MBA
            </a>
          </li>-->
       <!--  <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/listagem-de-cursos/?firstCategoryId=75&&firstCategoryParentId=9&&secondCategoryId=68&&secondCategoryParentId=15">
            Cursos de Extensão
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="https://admission.worka.love/chat/unijorge?utm_source=Site&utm_content=Site+UJ+-+Home&link_identification=8110&utm_medium=link">
            Teste de orientação e de carreira
          </a>
        </li> -->
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="https://nam02.safelinks.protection.outlook.com/?url=https%3A%2F%2Ftransformauj.com.br%2Fescolas%2Fteste-de-orientacao-de-carreira%2F%3F_gl%3D1*11lf2n3*_gcl_au*MTc3NjI5NTY1MC4xNzUyMTc4MDk3&data=05%7C02%7Cchristal.oliveira%40uva.br%7Cdd68abec778b43aee97308ddf09a23f8%7Ccead56e7e91a41d0b0e7187bb38061bf%7C0%7C0%7C638931267060702546%7CUnknown%7CTWFpbGZsb3d8eyJFbXB0eU1hcGkiOnRydWUsIlYiOiIwLjAuMDAwMCIsIlAiOiJXaW4zMiIsIkFOIjoiTWFpbCIsIldUIjoyfQ%3D%3D%7C0%7C%7C%7C&sdata=2rxHKhn0lTTq1nJJbn7sK9gjZnPsRdk5v4xxD4xr3HI%3D&reserved=0">
            Teste Vocacional
          </a>
        </li>
      </ul>
    </div>
    <div class="footer__menus__menu footer__menus__menu__3">
      <h5 class="footer__menus__menu__title">
        Formas de Ingresso</h5>
      <ul class="footer__menus__menu__list">
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=vestibular-on-line">
            Vestibular Online
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=enem">
            ENEM
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=transferencia-externa">
            Transferência
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=diplomados">
            Portador de Diploma
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=vestibular-anterior">
            Vestibular Anterior
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ingresso?wayForm=reingresso">
            Reingresso
          </a>
        </li>
      </ul>
    </div>
    <div class="footer__menus__menu footer__menus__menu__4">
      <h5 class="footer__menus__menu__title">
        Financimento e Bolsas</h5>
      <ul class="footer__menus__menu__list">
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/financiamento?financingForm=fies">
            FIES
          </a>
        </li>
        <!-- li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/financiamento?financingForm=pravaler">
              PRAVALER
            </a>
          </li-->
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/bolsa-de-estudos?bagStudy=prouni">
            PROUNI
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/convenios">
            Convênios com empresas
          </a>
        </li>
      </ul>
    </div>
    <div class="footer__menus__menu footer__menus__menu__5">
      <h5 class="footer__menus__menu__title">
        Resultado e Matrícula</h5>
      <ul class="footer__menus__menu__list">

        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="/resultado-e-matricula">
            Resultado e matrícula
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="/coeficiente-de-rendimento">
            Coeficiente de rendimento
          </a>
        </li>
      </ul>
    </div>
    <div class="footer__menus__menu footer__menus__menu__6">
      <h5 class="footer__menus__menu__title">
        Acontece na Unijorge</h5>
      <ul class="footer__menus__menu__list">
        <!-- <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="/galeria">
            Galerias
          </a>
        </li> -->
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="/noticias/">
            Notícias
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="https://eventos.unijorge.com.br/eventos/" target="_blank">
            Eventos
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link"
            href="/blog/">
            Blog
          </a>
        </li>

        <!--li class="footer__menus__menu__list__item">
            <a target="_blank" class="footer__menus__menu__list__item__link"
              href="https://blog.unijorge.edu.br/">
              Games
            </a>
          </li-->

        <li class="footer__menus__menu__list__item">
          <a target="_blank" class="footer__menus__menu__list__item__link"
            href="https://graduacao.unijorge.edu.br/ebooks/">
            E-books
          </a>
        </li>

      </ul>
    </div>
    <div class="footer__menus__menu footer__menus__menu__7">
      <h5 class="footer__menus__menu__title">
        Atendimento</h5>
      <ul class="footer__menus__menu__list">
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/atendimento">
            Fale conosco
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/perguntas-frequentes/">
            FAQ
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/ouvidoria">
            Ouvidoria
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/sala-de-imprensa/">
            Sala de imprensa
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <a class="footer__menus__menu__list__item__link" href="/trabalhe-conosco">
            Trabalhe conosco
          </a>
        </li>
        <li class="footer__menus__menu__list__item">
          <p class="footer__menus__menu__list__item__link" style="padding-right: 40px;color: #000;line-height: 100%;font-weight: 700;font-size: 15px;">
            CONSULTE <a style="color: #000;text-decoration: underline;" href="https://emec.mec.gov.br/emec/consulta-cadastro/detalhamento/d96957f455f6405d14c6542552b0f6eb/MTE4NQ==" target="_blank">AQUI</a> O CADASTRO DA UJ NO SISTEMA E-MEC
            <img alt="Selo do MEC" loading="lazy" loading="lazy" style="margin-top: 8px;" src="https://graduacao.unijorge.edu.br/dist/png/qrcodemec.png" width="124px" height="179px">
          </p>
        </li>
      </ul>
    </div>
  </div>


<!-- RESPONSABILIDADE SOCIAL -->
<?php
  // Exibe os selos SOMENTE nestas páginas (slug). Para adicionar outra, separe por vírgula.
  // Ex.: array( 'responsabilidade-social', 'sobre' )
  $uj_seals_pages = array( 'responsabilidade-social' );

  if ( is_page( $uj_seals_pages ) ) :
?>
  <div class="footer__menus" id="responsabilidade_social" style="background-color: white;display:block;padding:0.5rem 0;">
    <div class="footer__menus__menu footer__menus__menu__1">
      <h5 class="footer__menus__menu__title" style="text-align: center;padding-top: 15px;padding-bottom: 0;">
        SELOS DE RESPONSABILIDADE SOCIAL:
      </h5>
      <div class="footer__menus__menu__list footer__menus__menu__list--flex">
        <ul class="footer__menus__menu__list--two footer-seals">
          <li class="footer-seals__item">
            <p class="footer-seals__text">Selo da Diversidade<br> Étnico Racial</p>
            <img class="footer-seals__img"
              loading="lazy"
              src="<?php echo esc_url(home_url('/wp-content/uploads/2024/04/seal-2-1.png')); ?>"
              alt="Selo da Diversidade Étnico Racial">
          </li>

          <li class="footer-seals__item">
            <p class="footer-seals__text">Selo de Diversidade LGBT+</p>
            <img class="footer-seals__img"
              loading="lazy"
              src="<?php echo esc_url(home_url('/wp-content/uploads/2024/04/selo-lgbt-3-e1683231799925.png')); ?>"
              alt="Selo de Diversidade LGBT+">
          </li>

          <li class="footer-seals__item">
            <p class="footer-seals__text">Selo Responsabilidade<br> social das IES</p>
            <img class="footer-seals__img"
              loading="lazy"
              src="https://www.unijorge.edu.br/wp-content/uploads/2026/04/HorztNegtv.webp"
              alt="Selo Responsabilidade social das IES">
          </li>
        </ul>
      </div>
    </div>
  </div>
  <style>.footer__menus__menu__list--flex ul:first-child {margin: 0 auto !important;}
    .footer__menus__menu__list--two.footer-seals > .footer-seals__item {display: flex !important;}</style>
<?php endif; ?>
<!-- RESPONSABILIDADE SOCIAL -->


  <div class="footer__contact">
    <div class="footer__contact__colaborador__rh">
      <p class="footer__contact__colaborador__text">
        Espaço do colaborador:
      </p>
      <div class="footer__contact__colaborador__link__first">
        <a class="footer__contact__colaborador__link" href="https://sistemas1.unijorge.edu.br:8443/RhOnline"
          target="_blank">
          <img width="18" height="16" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'rh.svg'; ?>"
            alt="Telefone Unijorge">
          <span class="footer__contact__colaborador__link__number">
            RH ONLINE
          </span>
        </a>
        <a class="footer__contact__colaborador__link" href="https://outlook.office365.com/" target="_blank">
          <img width="17" height="14" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'email.svg'; ?>"
            alt="Telefone Unijorge">
          <span class="footer__contact__colaborador__link__number">
            WEBMAIL
          </span>
        </a>
      </div>
    </div>

    <div class="footer__contact__colaborador__app">
      <p class="footer__contact__colaborador__text">
        Espaço do aluno:
      </p>
      <p class="footer__contact__socials__text">
        baixe o aplicativo uj
      </p>
      <div class="stores">
        <a href="https://play.google.com/store/apps/details?id=br.uj.AppUJ&hl=pt_BR&gl=US" target="_blank">
          <img width="143" height="44" loading="lazy" src="<?php echo $pathToImages . 'google-play.png'; ?>" alt="Google Play">
        </a>
        <a href="https://apps.apple.com/br/app/app-uj/id1471032371" target="_blank">
          <img width="144" height="44" loading="lazy" src="<?php echo $pathToImages . 'app-store.png'; ?>" alt="App Store">
        </a>
      </div>
    </div>


    <div class="footer__contact__colaborador__central">
      <p class="footer__contact__colaborador__text">
        ATENDIMENTO:
      </p>
      <!--<a class="footer__contact__colaborador__link" href="/atendimento/">
          <span class="footer__contact__colaborador__link__number">
            CENTRAL DE ATENDIMENTO
          </span>
        </a>-->
      <a class="footer__contact__colaborador__link" href="/atendimento/">

        <span class="footer__contact__colaborador__link__number">
          (71) 3206-8000 <span style="font-size: 0.7em; white-space: nowrap;">(Salvador e Região Metropolitana)</span>
          <br />
          0800-071-1121 <span style="font-size: 0.7em; white-space: nowrap;">(Outras localidades)</span>
          <br />
          <!-- (21) 2574-8942 <span style="font-size: 0.7em; white-space: nowrap;">Pós Online</span>-->
        </span>
      </a>
    </div>
    <div class="footer__contact__colaborador__links">
      <a class="footer__contact__colaborador__link" href="/ouvidoria/">
        <img width="17" height="14" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'email.svg'; ?>"
          alt="ouvidoria">
        <span class="footer__contact__colaborador__link__number">
          OUVIDORIA
        </span>
      </a>
      <a class="footer__contact__colaborador__link" href="/atendimento/">
        <img width="11" height="15" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'phone.svg'; ?>"
          alt="Telefone Unijorge">
        <span class="footer__contact__colaborador__link__number">
          telefones e ramais
        </span>
      </a>
      <a class="footer__contact__colaborador__link" href="/atendimento/">
        <img width="18" height="16" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'chat.svg'; ?>"
          alt="Telefone Unijorge">
        <span class="footer__contact__colaborador__link__number">
          atendimento virtual
        </span>
      </a>
      <a class="footer__contact__colaborador__link" href="/atendimento/">
        <img width="18" height="16" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'rh.svg'; ?>"
          alt="Telefone Unijorge">
        <span class="footer__contact__colaborador__link__number">
          central de atendimento
        </span>
      </a>
      <a id="footer__contact__colaborador__link" class="footer__contact__colaborador__link" href="https://api.whatsapp.com/send?phone=557132068001"
        target="_blank">
        <img width="15" height="16" loading="lazy" class="footer__contact__colaborador__link__icon" src="<?php echo $pathToImages . 'whats.svg'; ?>"
          alt="Telefone Unijorge">
        <span class="footer__contact__colaborador__link__number">
          whatsapp
        </span>
      </a>
    </div>
    <div class="footer__contact__socials">
      <p class="footer__contact__socials__text">
        Siga a Unijorge nas redes sociais
      </p>
      <ul class="footer__contact__socials__list">
        <li class="footer__contact__socials__list__item">
          <a href="https://www.tiktok.com/@unijorge_oficial" target="_blank"
            class="footer__contact__socials__list__item__link">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'tiktok-icon-footer.png'; ?>" width="32px" alt="TikTok Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
        <li class="footer__contact__socials__list__item">
          <a href="https://www.facebook.com/Unijorge" target="_blank"
            class="footer__contact__socials__list__item__link">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'facebook-icon-footer.svg'; ?>" alt="Facebook Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
        <li class="footer__contact__socials__list__item">
          <a href="https://twitter.com/UNIJORGE" target="_blank" class="footer__contact__socials__list__item__link">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'twitter-icon-footer.svg'; ?>" alt="Twitter Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
        <li class="footer__contact__socials__list__item">
          <a href="https://www.youtube.com/channel/UCnlUy7-ybRG6flOopnE2pyA" target="_blank"
            class="footer__contact__socials__list__item__link">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'youtube-icon-footer.svg'; ?>" alt="Youtube Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
        <li class="footer__contact__socials__list__item">
          <a href="https://www.linkedin.com/school/unijorge" target="_blank"
            class="footer__contact__socials__list__item__link" href="">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'linkedin-icon-footer.svg'; ?>" alt="Linkedin Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
        <li class="footer__contact__socials__list__item">
          <a href="https://www.instagram.com/Unijorge_Oficial" target="_blank"
            class="footer__contact__socials__list__item__link" href="">
            <img width="32" height="32" loading="lazy" src="<?php echo $pathToImages . 'instagram-icon-footer.svg'; ?>" alt="Instagram Unijorge" style="z-index: 1000000!important; position: relative;">
          </a>
        </li>
      </ul>
    </div>
  </div>
</footer>

<!-- Swiper JS -->
<script defer src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
  integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<!-- jQuery Modal -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"
  integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw=="
  crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
<?php wp_footer(); ?>

<!-- START Botmaker WebChat-->

<script defer>
  (function() {

    let js = document.createElement('script');

    js.type = 'text/javascript';

    js.async = 1;

    js.src = 'https://go.botmaker.com/rest/webchat/p/XMKY5EMFFV/init.js';

    document.body.appendChild(js);

  })();
</script>

<!-- END Botmaker WebChat-->



<button onclick="window.open('https://api.whatsapp.com/send?phone=557132068001');" id="wc-button" tabindex="0" aria-label="Abrir chat" class="wc-button wc-button-anim wc-button-minimized">
  <div id="wc-button-whatsapp-002" class="wc-button-1 wc-button-1-anim"></div>
</button>



<script defer type="text/javascript" id="hs-script-loader" src="//js.hs-scripts.com/23345940.js?businessUnitId=711252"></script>
</body>

</html>


<div class="sticky-chat-box stick-close" onclick="abrechat();">X</div>
<div class="sticky-chat-box">
  <img alt="Chat Unijorge" width="80" height="80" loading="lazy" id="sticky-chat-box-open" src="<?php echo esc_url( home_url('/wp-content/uploads/2024/11/main.svg') ); ?>" class="sticky-chat-main-icon" onclick="openStickyChat();">
  <p id="sticky-chat-box-close" class="sticky-chat-box-close" onclick="closeStickyChat();">X</p>
</div>
<div id="sticky-chat-box-text" class="sticky-chat-text">Oi, como posso te ajudar?<div class="sticky-chat-sidearrow"></div>
</div>

<div id="sticky-chat-box-content" class="sticky-chat-content">
  <p class="sticky-content-title">ESCOLHA UMA DESTAS OPÇÕES E <a class="sticky-content-title-pink">FALE COM A GENTE:</a></p>
  <div class="sticky-chat-item" onclick="window.open('https://api.whatsapp.com/send?phone=557132068001');"><img alt ="WhatsApp" width="20" height="20" loading="lazy" style="max-width: 28px;" src="<?php echo esc_url( home_url('https://www.unijorge.edu.br/wp-content/uploads/2023/08/Grupo-236.png') ); ?>" class="sticky-item-icon"><a id="wpp-sticky-chat-item" class="sticky-item-link">WhatsApp</a></div>
  <div class="sticky-chat-item" onclick="abrechat();closeStickyChat();"><img alt="Chat" width="20" height="20" loading="lazy" style="max-width: 35px;" src="<?php echo esc_url( home_url('https://www.unijorge.edu.br/wp-content/uploads/2023/08/Grupo-238.png') ); ?>" class="sticky-item-icon"><a class="sticky-item-link" href="#">Nosso chat</a></div>
  <div class="sticky-chat-item" onclick="window.open('tel:08000246172');"><img alt="Telefone" width="20" height="20" loading="lazy" style="max-width: 26px;" src="<?php echo esc_url( home_url('https://www.unijorge.edu.br/wp-content/uploads/2023/08/Grupo-240.png') ); ?>" class="sticky-item-icon"><a class="sticky-item-link">0800-024-6172</a></div>
</div>

<script defer>
  setInterval(function() {
    //s$('.wc-button').css('display','none');
  }, 100);


  function abrechat() {

    //find iframe
    var iframe = $('iframe[name="Botmaker"]');

    //find button inside iframe
    var button = iframe.contents().find('#wc-button');

    //trigger button click
    button.trigger("click");

    //$('body > div.sticky-chat-box.stick-close').toggle();

  };

  setInterval(function() {
    var iframe = $('iframe[name="Botmaker"]');
    var button = iframe.contents().find('#wc-button');
    button.hide();
    $('iframe[name="Botmaker"]').parent().css('z-index', '999');


    var chat = iframe.contents().find('#wc-chat-frame');
    if (chat.width() >= 1) {
      $('body > div.sticky-chat-box.stick-close').show();
      $('body > b > b > div.sticky-chat-box.stick-close').show();
    } else {
      $('body > div.sticky-chat-box.stick-close').hide();
      $('body > b > b > div.sticky-chat-box.stick-close').hide();
    };

  }, 100);

  document.addEventListener('DOMContentLoaded', function() {
    const currentParams = new URLSearchParams(window.location.search);
    const excludedParams = ['type', 'fonte', 'categoryId', 'parentCategory', 'financingForm', 'cat', 'firstCategoryId', 'firstCategoryParentId', 'secondCategoryId', 'secondCategoryParentId'];

    const seenKeys = new Set();
    const cleanedParams = new URLSearchParams();

    // Remove duplicates and excluded
    currentParams.forEach((value, key) => {
      const lowerKey = key.toLowerCase();
      if (!seenKeys.has(lowerKey) && !excludedParams.includes(lowerKey)) {
        cleanedParams.set(key, value);
        seenKeys.add(lowerKey);
      }
    });

    // OPTIONAL: Clean the current URL in the browser bar
    if (window.history.replaceState) {
      const url = new URL(window.location.href);
      url.search = cleanedParams.toString();
      window.history.replaceState({}, '', url);
    }

    if ([...cleanedParams].length === 0) return;

    // Update internal links
    document.querySelectorAll('a[href]').forEach(link => {
      const href = link.getAttribute('href');
      if (!href || href.startsWith('mailto:') || href.startsWith('#')) return;

      const isInternal = href.startsWith('/') || href.includes(location.hostname);
      if (!isInternal) return;

      try {
        const url = new URL(href, location.origin);

        // Remove existing keys
        cleanedParams.forEach((_, key) => url.searchParams.delete(key));
        // Append cleaned keys
        cleanedParams.forEach((value, key) => url.searchParams.append(key, value));

        link.setAttribute('href', url.toString());
      } catch (e) {
        console.warn('Bad link:', href, e);
      }
    });

    // JS redirects patch
    const patchRedirect = (originalFn) => function(url) {
      try {
        const u = new URL(url, location.origin);
        cleanedParams.forEach((_, key) => u.searchParams.delete(key));
        cleanedParams.forEach((value, key) => u.searchParams.append(key, value));
        return originalFn.call(location, u.toString());
      } catch (e) {
        return originalFn.call(location, url);
      }
    };

    window.location.assign = patchRedirect(window.location.assign);
    window.location.replace = patchRedirect(window.location.replace);

    Object.defineProperty(window.location, 'href', {
      set: patchRedirect(function(url) {
        location.href = url;
      }),
      get: function() {
        return location.href;
      }
    });
  });
</script>

<script src="/wp-content/themes/unijorge/dist/js/chat.js" defer></script>
<div id="hubspot-controller-button" class="hubspot-c-cyPWlR" onClick="(function(){var _hsp = window._hsp = window._hsp || [];_hsp.push(['showBanner']);})()">
  <div class="hubspot-c-bnqOOO">
    <img loading="lazy" width="60" height="60" src="<?php echo get_template_directory_uri(); ?>/dist/images/SVMyCSs.png" alt="hubspot controller">
  </div>
</div>


<style type="text/css" charset="utf-8">
  /* https://yoksel.github.io/url-encoder/ */
  /* https://jakearchibald.github.io/svgomg/ */
  /* https://www.base64-image.de/ */
  /* https://www.base64encode.net/ */
  /* https://www.urldecoder.org/ */

  /* Version 5.5 */
  @import url('https://fonts.googleapis.com/css?family=Roboto:300,300i,500,600');
  @import url('https://fonts.googleapis.com/css?family=Mulish:300,300i,400,500,600,800');

  :root {
    --main-bm-launcher-img-height: 50px;
    --main-bm-launcher-img-width: 50px;
    --main-bm-launcher-img: url("https://storage.googleapis.com/m-infra.appspot.com/public/res/universidadeveigaalmeida/20220509-KbEoASCql3fSLrCGZrasZU6Xk1N2-QNB3N-.png");
    --main-bm-launcher-img-hover: var(--main-bm-launcher-img);
    --main-bm-launcher-animation: var(--main-bm-launcher-img-hover);
    --main-bm-launcher-animation-delay: 2s;
    --main-bm-launcher-close: url("data:image/svg+xml,%3Csvg id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' viewBox='0 0 65 65'%3E%3Cstyle%3E.st1%7Bfill:%23004b78;stroke:%23004b78;stroke-width:2;stroke-linecap:round;stroke-miterlimit:10%7D%3C/style%3E%3Cimage width='74' height='74' xlink:href='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEoAAABKCAYAAAAc0MJxAAAACXBIWXMAAAsSAAALEgHS3X78AAAA GXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAFT1JREFUeNrsXMuO3La2JSmpVI9u d7dfgHENH8CTDPILGeQncr/H/5N5xpkFZ5BhMgySwEBgJ337WQ+9yLvWJimxytUP98vJOTYgS6VS SeTS2ot7b262Up//Xeuf/ge1wf03AaVv8J37O4CnH/gZcvzmzRv1008/ffDsP//8c+3cs2fPPgDi yy+/dPz9FqDcPxGoNXDYrZ+++UZHIM7OzmT/erXS569eXasNO7//7n4ZjwWM3d1dF4H88ttv3ZsH AE3fJ0DfBHAITARluVzqqqr006dPZV/XtfzmUdNo9eTJ+t0OD9VpUUinR6ORK8vS/fXXX7KfTCYu gkfgCNq3AG0DKPd3A+pCgJ4/f26Oj48NgcFngw4agGVmbatXZWm6rtMTbGpnR/E4vWmWZU6dn6sl 9jweV5Wd5zlBsriHBUCWwO3v79v379/bDcDulGH6DkHqAcJmXoE9aHyGxps8z7NytTI4yBboMT6b omlMjX3etsaORtpaK/eJe2OMi3tT167NcztqW9sUhW2xnwJVHHTVeMzP3e7ZmT0DcHi2BVh2C2Du UwKl4z2+/vprExkUAcLpHLhk3Dvncu4nxmQrHGut+ZXJus502BMgXKOLcOOGN9baEShcY3GNJTYj 5zqcb521HR7QGhzPscd3XdM03ePVqmufP+8iw77//vsI1q0Ay24JkLAIppC9fPnSzOdzAWQ2mxEI 9MmVRVGMcd24sHYC+5mic1MgMosb0Ji5rptlxkxxw6kLG68DCBPXthNcMwHVxri+xHcj69wIABZN 1+WEm3ZZAvAZAD8rSw2GSdsAlN7b21NfffWV+vnnn29FDn0bU4ssQoMyiC0ZkoEZsKa2yJpmBHMZ AbASnZK9attS4xhsKEyWkTxZB5bB7sAbBxsza+3BeWe1tjhvMzAJgLWgVYN7NLgHLDevuFfOVThf d3lewzzrKssasg7PbTFYdNEcwS6bsMrdJ1A9kwCSaNGjR48yjEJiXhDloioKvu0Sn7mNQTGO6WPH fZaNMwCGzo3Q6RF/o2iGBElrihL+c16rYHY4cPjO4jtLkHCaJtcA5Irg4DMBWmG/wrUrMHAl562t utGoLhaL5ti5Fi+vPT097QJYqSm6+wBKp4JNc6MW/c94nFU7O0VWVSPIdUnm5DAzaMoELKDZTNHQ KcCbwGQmGQHENXi1I5gXx/4cWxbAWmeUo2ppqjuHwxa/aXCugcJXYNvKEhxjFrj/EkPkAkPosjNm qZtmhXuv4EdUYHcNtjdoK6TreYfRstsQ+muBlX8skyJIHMnw4Px0uRxBf0ag/bgEa8D3qWhR287Q yZmiFlGHvO5MYGQT3KhEh0dgDc2PppcBPNrd+osjq8goYzr8vg0g1TiusCd7lmDYAmDNcTzHuTle TgnQ5haDK8wf/oUyOXy3g4MDjTYrtJ0RQJeYoL4OWPpjNSmChDdTFGARGkV2jCGq0xbsAWN2wIMd PHkHHZBjOtbKi/gU+jJW3hxpegVHPzAtw0PMlvY4XGdhUp2jRpFRSglQjmxSaoHzC5yf4/M57sXt DAw7J3B43tzm+SJvmiWctKopyxrtb+hOkFlBs67Fquy6bCJI1CR408Ap70Fqi4Kj2Q7Ys4O3uQfG 7KGBB+jcARp7AFY8xu/3eYxO7KFj+7j2EW66q/y2g/MeSGzYz8LxBPsJvpsqmrD/LHpnODB4DaQZ c6AocM8C+pZjn+F69ktDyyByGlTU7KgDwxSAczBDBc1yiBvVr7/+eifuQa9Lv/32W0bhfvLkSVHW 9QiAjGuwiB0FQLu4cA9s2ceegBwov38cANonSABwj9GKITBkmjECSgDBuwEBEByLW9FvBIcjKMBx ASiy0tB8uTlXwEQ9SDRjOmGicJZeK85mEEHYatu6ZxhFIfYKrHIbrsONgIpmIGEHbBx4OJrKqGYn 8nxK7YGn+EiRKQEgXEMGxe0A5/fRuT1cw+t2VWBPBIgM0R6MyJJR2PpjAqJ57EdKMdlk7zetc+0H hQwoiRnD9GlTztCEgRvdfgPP3palmBtGa/Xu3Tv1xx9/uKukKLuOySGWgj9ocsRnhRqPSzqPeOgM DWIYv4fv9oVBBAksIqvwHc+RSR4gr1ORQZExNJv1Dq9v4s3rIPrpeT3sc4Ikm++PMEp5Rnm15iG4 hTY58MsifLLw/C0D7RcvXlgMSleaYHYZm2ByBogbhAYZPOzC4c6Iuya2KDia7aIhj3QEyZvZY4B2 EEDbV4MW7fQA+W2Ea0cqjnoBkL6jwyYsicdq/Vh8MAHIh0c9SDQ7vEjxNdA+HMDFAJsQ+3QFBoUK n8eIFw3iROiVS0zQXcSqy9wDcQUYu+FGNLs8gzZ1FNOum1gO/dAbYRSY46hFAI17ng8mNnPelyq1 95mK0CGjvHmIibhLaO/WYzTrPHidikzi/aI2xfuRPzA7jKZWeY++g6a26ARCcNMCtBaOcQvL6GB+ ltkH9PVSVyG7SsCfYJSryxJDG/wTOo15PkNryCTqzr5o0aBLBEkEW8SaI5Y3sag3uVpnT3QJ/F4P /5R3PvXGNUZv7AXwBKSwjx1x3snXHfVJ0XElYAigMWJ3JBmjrsPDQ8dREDLjLmLVhYwim+DBmv+D 2QGBfIm4DbQtM+oTnUqOdDA9jDSPBJhh2xUtIkjRzCIwvlPGy4YflTa9JneJFPifOBdY6IHx9xh8 MHxNU1NkE0DB5S2OMf7oGgyrEDFXQKfGlXXGdAOYhVi1g+XEDOxWVm1lVNSmp3Wdt5NJkbOzjP7p Yee5uAI0MXyOAn4Q2PUoEe1xMjKl+mLUunOpr7n11+qBbR9uMQrSYtFEUUIggNWSTYwX8fAGbW87 BtlgFVl3dHTkEEDbRKsuZZROtelsuTTMCLSI9EHXEdzjMTzcKf0fTUeRoAzeNwWe39HzLhOQIkCb LLpJQO45Qw3SJJPb5s0LmyRnRUDAJgbPzgfMSxwv0ZIlgvVVo3WF8almKov5M7pBiVat5a7MZmve hOQ/07cMVUCNHKJXKO/kjRncIr6aiVAnQ772ou1BGobzHiQ+K4Ckb5kw1FGwE2amoyFHUzpKdFwZ X0rOK7RT2ssg3fm+jCz7ht+xr+wz+/5my0M/AIqzJZwIYI6b6VvYdY7gaMQ8Eug1lodAf7TXoCm+ 50PFceyZBMd0i1jf9WSGTvoQn5ElPpa8WOe9fYZB3odDu+Vlwzok09HRY3A5+8o+s+/E4DKgerPj bAknApjjth7tAoGkeM6GnjQeboNnrf1G77pM/KJej/SQOrmPqbEo8jpxOTI3OKYCFtnONktQjmOm e5gbYyIRsiKDDfvKPrPviajrS0c9TinRXhd1nQGVDIpXkFFCaWhQDDvwcB6XdB5dItpxREo06T4n WrUfCEW9IqtsEuaUIXE4AZPG+GKCkbsMfRkVBAl+2AL9nMCfZt/VVabHGVjaKOfbOKXE2ZI4KcD0 re26EqNfKfkkbHgzkldKhdslJvfB8H//M9I6GVWjZkl8KhpLcwuJQ2ZZpU/YONnBvrLP7Lvo1Js3 FwMVp7lpq5x3kyklIE1vmDlusErSGYFBI/G2ffTeC7deH8IfdNpep06qd0JzySowmPeRgYRONgTY 7JPzsWTGvrLP7HuKxYWmRzE7Aarw7Y1MJ0XPN8RVTN8yM6m9YBehMal/9CnYFP2GAagYIjE/5eNB aW/IWwlA8mLDtFkN+4NfZTL0nRhcZHr9FxQzTnNz1paTk5x34806nxDL3RDRe8EGSG5omN5WlPEJ Ck6i82ncwK4stNn3AX3pQj/YR/aVfWbfN+oh9Fb3IP7jNDdncMPkpOGUkkwA8IHWSvpW+Qf7uItO 4LoH/UlLmXQIb9KYUFLOsQ/Ys09kofQRfZ1sTOlf5h6ovmBiZ0emt7nBBrUJU0p8QJgIMGrdgWTM oNXfpDjNbYY2BMa7KzKJ4fMLSluYXOwn+yx934KJ2Vqf9ORJXzBBxGUzRh7ukjhLh4j/A5PTnxCr jRmvtbYG7aQ5CpDokwn9638RKmo2a7XMZc8kykV68YZAuyF6f5CiqzsELxX//l93TdP7z/3nrjch LGVGNwGKlSRNyjCt3carcWrj3J1Wb90elH7Oziafg6051jYweNBb+nApUH3N5OFhj268kdw0PCQ+ UNK0yeePfYP3CZdeTyGzD1aSfkMtgxSAINqQ0qJYj8VM5xoWW4Dqv5BywPNzFW/Am/GmfcEE93xJ ITnWN+YGVSL3h5R2bmgPQfIp4dgPbBzwuOm2lWI1TjJcZBwXpoJZDjjFjxVHT04Y+jci2ULWAhju /TS3gJakadM5/U+CkbxAb158mb7dTA0TKGY70X6MVKxnkJIi9gGBP5wsLSWQOzs7H5Q1mk3kWEDK +S7+gOWArHQjIPAsW5besKpEym88SDLDoUNWccs8vntYEgWGD3Lgs51+1qZVw176wj5I37rOFkVh ERhLe7fNHH8g5qyyZdUtC0tZM8lywB6UtPTGVw82eDOtCswKYNmk0Q9MpTUBl7aEF9sAGGkvGsYi tEYlL5xkYF3ofD53nJEZAwPWs18IVPySlbasvmVhKW8ktUld13A2Az+o8dA6VJWwsi02og3UtiGv 7R6QVf7FOBdH4WhmzJu3ESTOvMiMjEEMzL7gPHPr3Dh7DIBk9jimnC7NR7FANNRxC8pjX+In5YB8 ACvapD4pVLeF5H2TULtn1UOaXngvLrC6Cywn2+UFc4IBm1TnSbvxskPbhVXtaGSn06ll32PB/5Xz eix2lzpuPHBO4TamhaTXUGwpB8Qxh4cV3sQSZrhyvhGlWp8J9kGpny25T4fd9QNJnM+LWgQwAkAC EssX2e74kjFANVnbNjA90Sq6BlLovy7mW90DKWinoLPYnXXcfGDedbXK80p3Heskl85vLOKS4/Cm 2JhGR2YFvQpzS/fFLpeMtusgBTMTUDhFxaIzbDC5JcsaCVSOraWlwGoqaDL7/Dv6vumsbpsA1f8L xf/3q1dMBxsznUqKQuqOmOUc6gd8gQWLuJjpZFLMZznzJA27NvuSlGfqewHJb23YqggOZ9/oGgKY E7gFx2jJMT6fsDIPoj7Xeb7EcQV9aiDm7Ww267777jt35ahHCaONsnChDYyiRiFApoCLueHcnBua ec5cn/Wf+caWoZF10uhtzHK3HNwuA8lPeHqWL2Jb+825BQamZUszLIoqq2thFAv6aXbbVnRt06je ff/ll1+kAZyX50wqwCJNV1momdSsQeAUkK+U87VOoco3qcfU6XPCzG5klftIhrl17b4QJDE1PYB0 DlTPDJllLY/n8BEX0KcVX37HmnR0EGyynFKHPqltL3Nr7QEdri+++EKDVYqrAHBjSQvDC2XyTqra HCvcwqSCY5WbL8IYMp7b6gZ0mrLSH22Ga4ykcF8AkuOLBDCO5qbUMY5pckf4zOMT9OMM95qzCBYj VZxS56Blt5ndZSGMUJDFCvQtDg4O2q4oaHoVvFgKOGsn/UxMmK6yfnaGeem0HmC9+D3krtX69PoA GKt9UvoMwbWLNEo87m5NuANIagDpFJp0Auaf4FpGugTnXMqt0QebZVUdVjhAj7uzszP7+vXrC2Xh woo7sopVs2QVE+4j5s+7TjKd2jPLgMqxXtKnWaNbkKRi9RAwp+ZzUajjtmw22XfJxhG2iUO/S0AS seYGBuH4CD88IqvQ9lO0/aylTmHkQ9hSNU3TbmGTuy6jelZRqwASha4tm6auiiLHQxY0u9yY3EaW BCZpX+MkaQ12SArp/b5Tw1R3X70b07TuAjPUMZ0TnckY2DIcCUC5QZPOySQxL5gaQVLB3PBCCdCc qxzQttUIb1+V5bXYdBmj1rTqxYsXMs1eOR+U4034XDpTp5x48MnowXSwNyGc0IPgrm8ByH4/ePUp a/oANonXUi97EVjE0fcMbSBAZNMRNQmfjwAKmXSCtp7BFM8p5GARByZO5XHZB2S4dZex6Uqg+B+r ZcEmWR7Bfyw5JkjwaMU3MmnhVsgcBnWxIVlmzRB7DVuorYyMS0Q53ZrAHIktZUFQ4kBGFwXfn+JZ J46i7cVb2KSDz2T4Pa5DRLEAaGJyFHAO5+/evbM//PCDvcplya8Yjv0i6devLUyQ63o13kYDgdcw ahkNeQ2GPdWFdSs6CR+0D6BXwaeRShLnizt8UQdHzrT+MoQ9KfBB3zzQrJoLxWESjoQIgYwSVmlN x9KbHja8qVO07RRtO0dksQAu9MqrxWJBv7DjEjX27ccff7wyLXSthY3RBI+OjgiWgveqGi6XsFZS xlB5QGThIxjb+drJLpYDStBJ0+ExUxwh1aF9HObNKMRkeiMuUzEu8+xZ4JhrXubibQMEGdnAmiDa 4nVTm0DjkyyYmzDOGJrbEteLBw4ZkWVpGM2jyV3pBF97BShNkKMg9cq+fauy/X1H2+YD6EjZPGfZ rdUh+2mZngE4ztdNir4wj0XHVQ86U1FY8fMIzLIHZYjP5jDv6Fmf03HEM2TID+HIcQQLzz82QZMs wYQm0dxa+lYACRJS5+/ft4//9S/Rw49ZNHRdh6+vbuOCRllh9f59BiXMQd/ChHV6jAIMl7yyznO9 JFCqhMX0wjI0qYjZWIa2pT1+MoCp27gMjekRAswMBsOpECmE8ET2cCg5/HOdtwCEY9ZqNgSpDWv2 wgJHe92cWf4R4YMOLoOsd3uG4fTt27cy+cC0BKNvPzttW0TlTF3UYBpNh43lyDRNi7hkYWOoKgne /sULG2PyEMxkwk0zRcJ0j/fCFzoAxkWNdIg7gohr8BIrDD41NQlb+/L167hs9qMXY//jlsrGDGXH mvGuY5AuZtt6LZN0DxlEn28Jz5u/oa/0kEtlN3/zsIuvQ54rXXzNHFkwLWYrKzy4ZqgFV4ZaKBkB jmxoYxeW9lt1w2X9t1nOLwLPAnYu5eIqJS7AEXEnXtAVDsHwWWT1QMgkNjlF3KeQhQHGC+0SvsZi My0CQObMGWUc7WC+kj/y4n6OIX+Be84B5JJahJezkuQiNIxhCXNLdCbpJ9EFSEa3G+Xx/3F/IIIp W+bxl37FgUwMqPAHIrhnOPJ8/Q9E3HgJ/10waqv7QHadnJzIApynT5/KsgnOl5Fh46qC3aGD2Gga Jf9OAcOIkGaOrgK1x1Ko4UEz8yj7tuVIsSq5dB9edQ1Tm0GHcugQKEsPuwFALQL49vDwkLGpffny pbsti+6jQufzH7G5K8Ae8M8i3ctM9ec/tPWJgboQtDjR+vlPt938ef/1fwzwrtrwt6i7+vzvin// L8AAzr+qUJfcmb0AAAAASUVORK5CYII=' transform='translate(-4.5 -4.5)' overflow='visible' opacity='.3'/%3E%3Ccircle cx='32.5' cy='32.5' r='25' fill='%23FFFFFF'/%3E%3Cpath class='st1' d='M23.5 41.5l9-9 9-9M23.5 23.5l9 9 9 9'/%3E%3C/svg%3E");
    --main-bm-launcher-close-hover: url("data:image/svg+xml,%3Csvg id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' viewBox='0 0 65 65'%3E%3Cstyle%3E.st1%7Bfill:%23FFFFFF;stroke:%23FFFFFF;stroke-width:2;stroke-linecap:round;stroke-miterlimit:10%7D%3C/style%3E%3Cimage width='74' height='74' xlink:href='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEoAAABKCAYAAAAc0MJxAAAACXBIWXMAAAsSAAALEgHS3X78AAAA GXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAFT1JREFUeNrsXMuO3La2JSmpVI9u d7dfgHENH8CTDPILGeQncr/H/5N5xpkFZ5BhMgySwEBgJ337WQ+9yLvWJimxytUP98vJOTYgS6VS SeTS2ot7b262Up//Xeuf/ge1wf03AaVv8J37O4CnH/gZcvzmzRv1008/ffDsP//8c+3cs2fPPgDi yy+/dPz9FqDcPxGoNXDYrZ+++UZHIM7OzmT/erXS569eXasNO7//7n4ZjwWM3d1dF4H88ttv3ZsH AE3fJ0DfBHAITARluVzqqqr006dPZV/XtfzmUdNo9eTJ+t0OD9VpUUinR6ORK8vS/fXXX7KfTCYu gkfgCNq3AG0DKPd3A+pCgJ4/f26Oj48NgcFngw4agGVmbatXZWm6rtMTbGpnR/E4vWmWZU6dn6sl 9jweV5Wd5zlBsriHBUCWwO3v79v379/bDcDulGH6DkHqAcJmXoE9aHyGxps8z7NytTI4yBboMT6b omlMjX3etsaORtpaK/eJe2OMi3tT167NcztqW9sUhW2xnwJVHHTVeMzP3e7ZmT0DcHi2BVh2C2Du UwKl4z2+/vprExkUAcLpHLhk3Dvncu4nxmQrHGut+ZXJus502BMgXKOLcO…");
  }

  a {
    color: rgb(255, 255, 255);
    text-decoration: none;
    font-family: Neutro, sans-serif;
    margin-top: 5px;
  }

  body {
    background-color: #f4f4f4;
  }

  #sticky-chat-box-content {
    display: none;
    transition: 0.5s;
  }

  #sticky-chat-box-close {
    display: none;
  }

  .sticky-chat-box {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    width: 80px;
    height: 80px;
    border-radius: 50px;
    background-color: #fff;
    box-shadow: 0px 0px 20px #55555574;
    z-index: 9999999;
  }

  .sticky-chat-box:hover {
    cursor: pointer;
  }

  .sticky-chat-text {
    display: none;
    background-color: #fff;
    position: fixed;
    right: 120px;
    bottom: 40px;
    padding: 8px;
    font-size: 10pt;
    border-radius: 5px;
    color: #555;
    transition: 0.5s;
    box-shadow: 0px 0px 20px #55555574;
    z-index: 9999999;
  }

  .sticky-chat-box-close {
    color: #004B78;
    font-size: 24pt;
    position: fixed;
    right: 40px;
    bottom: 39px;
    padding: 0 10px;
    font-weight: 600;
  }

  .sticky-chat-box:hover+.sticky-chat-text {
    display: block;
  }

  .sticky-chat-main-icon {
    padding: 21px;
  }

  .sticky-chat-sidearrow {
    right: 107px;
    bottom: 47px;
    position: fixed;
    border-top: 10px solid transparent;
    border-left: 15px solid #fff;
    border-bottom: 10px solid transparent;
  }

  .sticky-chat-content {
    background-color: #fff;
    width: 290px;
    height: 340px;
    position: fixed;
    right: 20px;
    bottom: 110px;
    box-shadow: 0px 0px 20px #55555574;
    padding: 22px;
    font-size: 11pt;
    font-weight: 600;
    z-index: 99999;
  }

  .sticky-content-title {
    margin-top: 10px;
    margin-bottom: 30px;
  }

  .sticky-content-title-pink {
    color: #004B78;
    text-decoration: none;
  }

  .sticky-content-title-pink:hover {
    cursor: pointer;
  }

  .sticky-chat-item {
    margin: 0 10px;
    height: 50px;
    background-color: #29BFCB;
    padding: 11px 40px;
    margin-top: 20px;
    color: rgb(255, 255, 255);
    font-weight: 600;
    display: flex;
  }

  .sticky-chat-item:hover {
    cursor: pointer;
  }

  .sticky-item-icon {
    margin-right: 8px;
  }

  .sticky-item-text {
    margin-top: 3px;
  }

  .stick-close {
    bottom: 40px;
    position: fixed;
    bottom: 100px;
    right: 20px;
    z-index: 9999;
    width: 30px;
    height: 30px;
    background-color: #fff;
    box-shadow: 0px 0px 20px #55555574;
    z-index: 9999999;
    text-align: center;
    line-height: 30px;
    font-weight: bold;
    color: #014C84;

  }

  .wc-button {
    cursor: pointer;
    margin-right: 25px;
    margin-bottom: 10px;
    position: fixed !important;
    bottom: 10px;
    right: 0;
    backface-visibility: hidden;
    overflow: visible;
    -webkit-tap-highlight-color: transparent;
    transition: all 0.1s ease-in-out;
    border: none;
    background-color: unset;
  }

  .wc-button-minimized {
    background-image: var(--main-bm-launcher-img);
    background-size: 55px 55px;
    height: 55px;
    width: 55px;
    background-repeat: no-repeat;
    z-index: 9999;
  }


  .wc-button-1-anim {
    animation-name: wc-button-1-anim;
    animation-duration: 1s;
    animation-delay: calc(1s + var(--main-bm-launcher-animation-delay));
    animation-iteration-count: 1;
    animation-fill-mode: backwards;
  }


  .wc-button-1 {
    background-image: var(https: //i.imgur.com/ZrplXra.png);
        background-repeat: no-repeat;
        opacity: 0;
        position: absolute;
        bottom: 0;
        right: 0;
        width: 50px;
        height: 50px;
        background-size: 50px 50px;
    }

    .hubspot-c-cyPWlR {
      all: unset !important;
      position: fixed !important;
      bottom: 20px !important;
      left: 20px !important;
      width: 60px !important;
      height: 60px !important;
      cursor: pointer !important;
      opacity: 0.5 !important;
      z-index: 2147483647 !important;
      border-radius: 50% !important;
      overflow: hidden !important;
    }

    .hubspot-c-cyPWlR:hover {
      opacity: 1 !important;
    }

    .hubspot-c-bnqOOO {
      all: unset !important;
      display: flex !important;
      justify-content: center !important;
      align-items: center !important;
      width: 100% !important;
      height: 100% !important;
      border-radius: 50% !important;
      background: rgb(1, 76, 132) !important;
    }

    .footer-seals {
      display: flex;
      flex-wrap: nowrap;
      gap: 18px;
      margin: 0 auto;
      padding: 0;
      list-style: none;

      justify-content: flex-start;
      align-items: center;

      max-width: 100%;
      overflow-x: auto;
      overflow-y: hidden;
      -webkit-overflow-scrolling: touch;


      scrollbar-gutter: stable;
    }


    .footer-seals__item {
      flex: 0 0 auto;
      display: flex;
      align-items: center;
      gap: 14px;

      padding-left: 18px;
      border-left: 1px solid #999;


      white-space: normal;
    }


    .footer-seals__item:first-child {
      border-left: 0;
      padding-left: 0;
    }


    .footer-seals__text {
      margin: 0;
      font-weight: 600;
      text-align: right;
      line-height: 1.2;

      max-width: 260px;
      flex: 0 0 auto;
    }


    .footer-seals__img {
      height: 274px;
      width: auto;
      max-width: 228px;
      object-fit: contain;
      display: block;
    }

    .footer-seals::-webkit-scrollbar {
      height: 8px;
    }
</style>