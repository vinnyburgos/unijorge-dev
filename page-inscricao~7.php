<script>
	function disparo_princ(){

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);
    
    var modal = $('#select2-inscodaty-container').html();
    var tipo = 'grad';
    
    var campusV = $('#inscmpus option').val();
      var campus = 
      $('#select2-inscmpus-container').filter(function () { return $(this).html() == campusV; }).val() +
      '#' +
      campusV
    ;
    
    var nomeCursoV = $('#select2-inscurse-container').html();
    var selectedText = $('#select2-inscurse-container').text().trim();
    if (selectedText === nomeCursoV) {
        var curso = $('#inscurse').val() + "#" + nomeCursoV; // pega o valor real do select
    }
    
    var turno = $('#select2-inturn-container').html();
    var forma = $('#select2-inscri-ee-container').html();
    
    var sobrenome = $('#inscri-header > div:nth-child(4) > input[type=text]').val();
    var nome = 
        $('#inscri-header > div:nth-child(3) > input:nth-child(2)').val();
        ;
    var cpf = $('#info-cpf').val();
    var email = $('#inscri-header > div:nth-child(5) > input').val();
    var cel = $('#inscri-header > div:nth-child(6) > input:nth-child(3)').val();
    
    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");
    
    //NAO UTILIZADAS
    //var turno = '';
    //var forma = '';
    
    //DISPAROS
    
    if( modal != '' && modal != 'Modalidade'  && cel != ''){
                                    //META
    var userIP = $('#userIP').val();
    var sha256 = function sha256(ascii) {
    function rightRotate(value, amount) {
      return (value>>>amount) | (value<<(32 - amount));
    };
    
    var mathPow = Math.pow;
    var maxWord = mathPow(2, 32);
    var lengthProperty = 'length'
    var i, j; // Used as a counter across the whole file
    var result = ''
    
    var words = [];
    var asciiBitLength = ascii[lengthProperty]*8;
    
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
          hash[primeCounter] = (mathPow(candidate, .5)*maxWord)|0;
          k[primeCounter++] = (mathPow(candidate, 1/3)*maxWord)|0;
      }
    }
    
    ascii += '\x80' // Append Ƈ' bit (plus zero padding)
    while (ascii[lengthProperty]%64 - 56) ascii += '\x00' // More zero padding
    for (i = 0; i < ascii[lengthProperty]; i++) {
      j = ascii.charCodeAt(i);
      if (j>>8) return; // ASCII check: only accept characters in range 0-255
      words[i>>2] |= j << ((3 - i)%4)*8;
    }
    words[words[lengthProperty]] = ((asciiBitLength/maxWord)|0);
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
          var w15 = w[i - 15], w2 = w[i - 2];
    
          // Iterate
          var a = hash[0], e = hash[4];
          var temp1 = hash[7]
              + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
              + ((e&hash[5])^((~e)&hash[6])) // ch
              + k[i]
              // Expand the message schedule if needed
              + (w[i] = (i < 16) ? w[i] : (
                      w[i - 16]
                      + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15>>>3)) // s0
                      + w[i - 7]
                      + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2>>>10)) // s1
                  )|0
              );
          // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
          var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
              + ((a&hash[1])^(a&hash[2])^(hash[1]&hash[2])); // maj
          
          hash = [(temp1 + temp2)|0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
          hash[4] = (hash[4] + temp1)|0;
      }
      
      for (i = 0; i < 8; i++) {
          hash[i] = (hash[i] + oldHash[i])|0;
      }
    }
    
    for (i = 0; i < 8; i++) {
      for (j = 3; j + 1; j--) {
          var b = (hash[i]>>(j*8))&255;
          result += ((b < 16) ? 0 : '') + b.toString(16);
      }
    }
    return result;
    };
    
    email_hash = sha256(email);
    ph_hash = sha256(cel);
    name_hash = sha256(nome);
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
    
    var cookies = document.cookie.split('; ');
    var hutkStr = cookies.find((c) => c.startsWith('hubspotutk='));
    var hutk = hutkStr ? hutkStr.split('=')[1] : null;

        
        function getUrlParameter(name) {
      var urlParams = new URLSearchParams(document.location.search);
      return urlParams.get(name);
    }
        var landing = getUrlParameter('landing');
        var origemHub = "UJ | Site | Inscr Alter";
        if (landing == 'UJ') {
            origemHub = "LP Admissão UJ"
        }
            
    
        var dadosHub =
            + '999=' + "999"
            + '&landing=' + origemHub
            + '&ies=' + "UJ"
            + '&utmSource=' + landingSource
            + '&utmMedium=' + landingMedium
            + '&utmTerm=' + landingTerm
            + '&utmContent=' + landingContent
            + '&utmIP=' + landingIP
            + '&tipo=' + tipo
            + '&modal=' + modal
            + '&turno=' + turno
            + '&campus=' + campus
            + '&curso=' + curso
            + '&forma=' + forma
            + '&nome=' + nome
            + '&sobrenome=' + sobrenome
            + '&email=' + email
            + '&cpf=' + cpf
            + '&celular=' + cel
            + '&empresa=' + "."
            + '&hutk=' + hutk
            + '&url_request=' + encodeURIComponent(window.location.href)
        +'';
    
        // SALVANDO DADOS HUBSPOT
        $.ajax({
            type: "POST",
            async: false,
            url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
            data: dadosHub
        });
    
        // BANCO INTERNO
        var dadosInternos =
                                      + '999=' + "999"
                                      + '&landing=' + "UJ | Site | Inscr Alter"
                                      + '&ies=' + "UJ"
                                      + '&utmSource=' + landingSource
                                      + '&utmMedium=' + landingMedium
                                      + '&utmTerm=' + landingTerm
                                      + '&utmContent=' + landingContent
                                      + '&utmIP=' + landingIP
                                      + '&tipo=' + tipo
                                      + '&modal=' + modal 
                                      + '&turno=' + turno
                                      + '&campus=' + campus
                                      + '&curso=' + curso
                                      + '&forma=' + forma
                                      + '&nome=' + nome
                                      + '&email=' + email
                                      + '&cpf=' + cpf
                                      + '&celular=' + cel
                                      + '&hutk=' + hutk
                                      + '&url=' + encodeURIComponent(window.location.href)
                                  +'';
    
                                  $.ajax({
                                      type: "POST",
                                  async: false,
                                      url: "https://recursoslab.com/API/leadsInternos/UJ/control/cadLead.php",
                                      data: dadosInternos,
                                      success: function(data) {
                                      console.log(data);
    
                                      }
                                  });
    
    
        
    
    
    }
    }    
</script>

<?php include 'header-clean-2.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Inscricao ?>

<?php
  $idPage = get_post();
?>
<section class="inscricao">
    <div class="inscricao__content">
        <div class="inscricao__inner__content">
            <h1 style="color: #fff;font:normal normal bold 28px/28px Arial; text-align:left;margin-bottom:30px;max-width: 900px;margin-right:0;">
                INSCREVA-SE NA UNIJORGE. A MELHOR DE SALVADOR, SEGUNDO O MEC.
            </h1>
            <h1 style="color: #fff;font:normal normal bold 28px/28px Arial; text-align:left;margin-bottom:30px">
                CURSOS A PARTIR DE R$99/MÊS
            </h1>
            <h2 id="preenchaForm" style="color: #29BFCB;font:normal normal bold 20px/25px Arial; text-align:left;margin-bottom:30px;font-weight:700;">
                PREENCHA O FORMULÁRIO AO LADO ->
            </h2>
            <h5 id="legal_desk" style="font-weight: 400;font-size: 10px;line-height: 10px;margin-bottom: 15px;margin-top: auto;width: 70%;">
                1º lugar em Salvador entre os Centros Universitários privados com fins lucrativos no Índice Geral de Cursos, com Conceito 4.<br><br>​*Confira as condições e exceções em unijorge.edu.br/regulamentos
            </h5>
        </div>
    </div>
    <div class="inscricao__content inscricao__content__2">
        <svg style="margin: 0 auto; margin-bottom: 30px;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="138.529" height="98.056" viewBox="0 0 138.529 98.056">
            <defs>
                <clipPath id="clip-path">
                <rect id="Retângulo_145" data-name="Retângulo 145" width="138.529" height="98.056" fill="none"/>
                </clipPath>
            </defs>
            <g id="Grupo_390" data-name="Grupo 390" clip-path="url(#clip-path)">
                <path id="Caminho_2207" data-name="Caminho 2207" d="M19.116,180.386H17.968a2.343,2.343,0,0,0-.523.057,1.057,1.057,0,0,0-.443.242,1.233,1.233,0,0,0-.292.524,3.319,3.319,0,0,0-.1.918v10.426a6.96,6.96,0,0,1-.389,2.414,4.461,4.461,0,0,1-1.2,1.82,5.5,5.5,0,0,1-2.081,1.139,9.894,9.894,0,0,1-3.018.407,13.26,13.26,0,0,1-3.132-.341,5.994,5.994,0,0,1-2.326-1.063,4.735,4.735,0,0,1-1.46-1.881,7.228,7.228,0,0,1-.5-2.805l0-10.223a2.784,2.784,0,0,0-.105-.853,1.26,1.26,0,0,0-.3-.492.956.956,0,0,0-.427-.231,2.358,2.358,0,0,0-.519-.057H0v-1.407H9.214v1.407H8.1a2.427,2.427,0,0,0-.528.057,1.03,1.03,0,0,0-.434.242,1.161,1.161,0,0,0-.3.524,3.48,3.48,0,0,0-.1.918v10.322a5.454,5.454,0,0,0,.283,1.891,2.913,2.913,0,0,0,.8,1.231,3.168,3.168,0,0,0,1.258.658,6.115,6.115,0,0,0,1.642.206,5.149,5.149,0,0,0,1.609-.231,3.086,3.086,0,0,0,1.22-.706,3.337,3.337,0,0,0,.781-1.232,5.109,5.109,0,0,0,.265-1.76V182.019a2.793,2.793,0,0,0-.1-.853,1.1,1.1,0,0,0-.3-.492.963.963,0,0,0-.434-.231,2.452,2.452,0,0,0-.528-.057H12.114v-1.407h7Z" transform="translate(0 -106.432)" fill="#ed1c24"/>
                <path id="Caminho_2208" data-name="Caminho 2208" d="M67.223,198.069l-10.438-14.73V194.9a3.11,3.11,0,0,0,.114.913,1.307,1.307,0,0,0,.3.526.926.926,0,0,0,.436.242,2.256,2.256,0,0,0,.526.055h1.127v1.429h-6.99v-1.429h1.124a2.306,2.306,0,0,0,.541-.055.994.994,0,0,0,.434-.242,1.2,1.2,0,0,0,.3-.526,3.28,3.28,0,0,0,.106-.913V182.018a2.7,2.7,0,0,0-.115-.853,1.232,1.232,0,0,0-.3-.491,1,1,0,0,0-.438-.231,2.316,2.316,0,0,0-.524-.057H52.293v-1.408h5.944l9.438,13.347V182.018a2.731,2.731,0,0,0-.107-.853,1.227,1.227,0,0,0-.3-.491.98.98,0,0,0-.439-.231,2.284,2.284,0,0,0-.519-.057H65.185v-1.408h6.984v1.408H71.043a2.276,2.276,0,0,0-.515.057,1.019,1.019,0,0,0-.443.241,1.216,1.216,0,0,0-.292.524,3.208,3.208,0,0,0-.1.919l0,15.943Z" transform="translate(-31.097 -106.431)" fill="#ed1c24"/>
                <path id="Caminho_2209" data-name="Caminho 2209" d="M106.964,198.069v-1.429h1.118a2.3,2.3,0,0,0,.549-.055.978.978,0,0,0,.436-.242,1.168,1.168,0,0,0,.282-.526,3.265,3.265,0,0,0,.106-.913v-12.77a3.248,3.248,0,0,0-.106-.91,1.191,1.191,0,0,0-.282-.524.84.84,0,0,0-.436-.236,2.178,2.178,0,0,0-.549-.065h-1.118v-1.422H116.2V180.4h-1.126a2.237,2.237,0,0,0-.541.065.8.8,0,0,0-.435.236,1.322,1.322,0,0,0-.287.524,2.972,2.972,0,0,0-.106.91V194.9a2.988,2.988,0,0,0,.106.913,1.292,1.292,0,0,0,.287.526.926.926,0,0,0,.435.242,2.347,2.347,0,0,0,.541.055H116.2v1.429Z" transform="translate(-63.607 -106.431)" fill="#ed1c24"/>
                <path id="Caminho_2210" data-name="Caminho 2210" d="M142.036,180.386h-1.128a2.531,2.531,0,0,0-.54.057.959.959,0,0,0-.435.242,1.212,1.212,0,0,0-.291.524,2.963,2.963,0,0,0-.118.918V198.12a7.715,7.715,0,0,1-.27,2.15,5.78,5.78,0,0,1-.76,1.656,4.711,4.711,0,0,1-1.156,1.2,6.083,6.083,0,0,1-1.457.792,8.671,8.671,0,0,1-1.675.442,11.938,11.938,0,0,1-1.794.129h-.967V202.94h.48a3.341,3.341,0,0,0,1.246-.243,2.781,2.781,0,0,0,1.085-.807,4.359,4.359,0,0,0,.755-1.479,7.59,7.59,0,0,0,.283-2.262V182.019a2.922,2.922,0,0,0-.1-.853,1.2,1.2,0,0,0-.3-.492.955.955,0,0,0-.438-.231,2.389,2.389,0,0,0-.524-.057h-1.123v-1.407h9.223Z" transform="translate(-78.166 -106.432)" fill="#004d85"/>
                <path id="Caminho_2211" data-name="Caminho 2211" d="M165.322,188.039a21.038,21.038,0,0,0,.254,3.422,8.266,8.266,0,0,0,.8,2.54,4.055,4.055,0,0,0,1.413,1.585,4.363,4.363,0,0,0,4.234,0A4.083,4.083,0,0,0,173.427,194a8.348,8.348,0,0,0,.769-2.54,23.643,23.643,0,0,0,0-6.843,8.3,8.3,0,0,0-.769-2.535,4.038,4.038,0,0,0-1.4-1.584,3.913,3.913,0,0,0-2.1-.536,3.7,3.7,0,0,0-3.549,2.12,8.265,8.265,0,0,0-.8,2.535,21.082,21.082,0,0,0-.254,3.421m13.612,0a13.066,13.066,0,0,1-.59,4.02,8.7,8.7,0,0,1-1.756,3.111,7.894,7.894,0,0,1-2.836,2,9.823,9.823,0,0,1-3.854.709,10.33,10.33,0,0,1-3.989-.709,7.577,7.577,0,0,1-2.828-2,8.536,8.536,0,0,1-1.684-3.117,13.649,13.649,0,0,1-.565-4.04,13.452,13.452,0,0,1,.565-4.023,8.235,8.235,0,0,1,1.693-3.1,7.6,7.6,0,0,1,2.832-1.983,10.563,10.563,0,0,1,4-.7,9.988,9.988,0,0,1,3.849.7A7.764,7.764,0,0,1,176.6,180.9a8.713,8.713,0,0,1,1.747,3.1,13.123,13.123,0,0,1,.59,4.04" transform="translate(-95.641 -105.976)" fill="#004d85"/>
                <path id="Caminho_2212" data-name="Caminho 2212" d="M216.2,188.215h1.511a4.1,4.1,0,0,0,1.545-.247,2.3,2.3,0,0,0,.991-.734,3.176,3.176,0,0,0,.537-1.23,8.291,8.291,0,0,0,.16-1.717,7.1,7.1,0,0,0-.186-1.724,2.76,2.76,0,0,0-.57-1.154,2.227,2.227,0,0,0-1.021-.649,4.727,4.727,0,0,0-1.511-.206H216.2Zm-6.707,8.425h1.123a2.321,2.321,0,0,0,.519-.051,1,1,0,0,0,.438-.21,1.118,1.118,0,0,0,.3-.488,2.8,2.8,0,0,0,.111-.844V182.018a2.867,2.867,0,0,0-.111-.853,1.127,1.127,0,0,0-.3-.491.926.926,0,0,0-.438-.231,2.313,2.313,0,0,0-.519-.056h-1.123v-1.409h8.615q3.792,0,5.558,1.268a4.229,4.229,0,0,1,1.768,3.67,5.114,5.114,0,0,1-.312,1.887,4.892,4.892,0,0,1-.831,1.435,5.265,5.265,0,0,1-1.165,1.041,8.085,8.085,0,0,1-1.334.7l3.187,5.481a8.95,8.95,0,0,0,.659.982,3.963,3.963,0,0,0,.642.679,1.989,1.989,0,0,0,.658.39,2.01,2.01,0,0,0,.717.125h.107v1.429h-.875c-.8,0-1.5-.037-2.1-.1a5.737,5.737,0,0,1-1.561-.362,3.616,3.616,0,0,1-1.169-.734,5.458,5.458,0,0,1-.9-1.212l-3.17-5.891H216.2v5.273a2.652,2.652,0,0,0,.118.844,1.091,1.091,0,0,0,.3.488,1.054,1.054,0,0,0,.439.21,2.339,2.339,0,0,0,.519.051h1.148v1.429h-9.232Z" transform="translate(-124.577 -106.431)" fill="#004d85"/>
                <path id="Caminho_2213" data-name="Caminho 2213" d="M265,197.927a12.06,12.06,0,0,1-4.331-.709,8.355,8.355,0,0,1-3.077-2,8.2,8.2,0,0,1-1.828-3.111,12.812,12.812,0,0,1-.595-4.02,11.808,11.808,0,0,1,.633-3.972,8.452,8.452,0,0,1,1.895-3.092,8.673,8.673,0,0,1,3.12-2.011,12.1,12.1,0,0,1,4.322-.717,15.419,15.419,0,0,1,2.916.244,8.32,8.32,0,0,1,2.094.655,3.326,3.326,0,0,1,1.253.987,2,2,0,0,1,.422,1.22,1.887,1.887,0,0,1-.219.884,2.212,2.212,0,0,1-.667.72,3.46,3.46,0,0,1-1.089.492,5.708,5.708,0,0,1-1.485.173,5.486,5.486,0,0,0-.194-1.486,3.19,3.19,0,0,0-.608-1.163,2.753,2.753,0,0,0-1.035-.751,3.815,3.815,0,0,0-1.481-.262,5.249,5.249,0,0,0-2.482.532,4.206,4.206,0,0,0-1.676,1.568,7.638,7.638,0,0,0-.942,2.539,18.2,18.2,0,0,0-.291,3.438,17.376,17.376,0,0,0,.309,3.432,6.793,6.793,0,0,0,.991,2.507,4.334,4.334,0,0,0,1.777,1.548,6.065,6.065,0,0,0,2.663.529c.333,0,.661-.013.991-.038a8.336,8.336,0,0,0,.975-.139V192a1.9,1.9,0,0,0-.49-1.495,2.106,2.106,0,0,0-1.422-.418h-.356v-1.407H273.5v1.407h-.354a2.412,2.412,0,0,0-.7.1,1.072,1.072,0,0,0-.494.336,1.4,1.4,0,0,0-.283.625,4.065,4.065,0,0,0-.092.958v4.385a15.63,15.63,0,0,1-3.162,1.074,15.249,15.249,0,0,1-3.419.368" transform="translate(-151.737 -106.027)" fill="#004d85"/>
                <path id="Caminho_2214" data-name="Caminho 2214" d="M309.339,196.434h5.36a1.5,1.5,0,0,0,.692-.147,1.622,1.622,0,0,0,.5-.43,2.286,2.286,0,0,0,.329-.644,4.63,4.63,0,0,0,.186-.815l.211-1.257h1.861l-.2,4.929H302.606v-1.43h1.124a2.415,2.415,0,0,0,.532-.051,1.006,1.006,0,0,0,.443-.21,1.141,1.141,0,0,0,.291-.487,2.851,2.851,0,0,0,.1-.844V182.126a3.316,3.316,0,0,0-.1-.918,1.263,1.263,0,0,0-.286-.524.95.95,0,0,0-.431-.242,2.5,2.5,0,0,0-.548-.057h-1.124v-1.407h14.85l.1,4.924h-1.869l-.127-1.268a2.982,2.982,0,0,0-.5-1.5,1.43,1.43,0,0,0-1.22-.52h-4.508V187.3h6.352v1.6h-6.352Z" transform="translate(-179.948 -106.432)" fill="#004d85"/>
                <path id="Caminho_2215" data-name="Caminho 2215" d="M87.839,53.056A18.159,18.159,0,0,1,77.774,58.2l-3.492.553a19.848,19.848,0,0,1-13.09-18.661V0H83.021l0,40.089a19.76,19.76,0,0,0,4.823,12.965" transform="translate(-36.389 -0.001)" fill="#700812"/>
                <path id="Caminho_2216" data-name="Caminho 2216" d="M119.394,0v40.09a19.852,19.852,0,0,1-16.71,19.6,20.334,20.334,0,0,0,3.124.239h15.571a20.347,20.347,0,0,0,3.128-.239,19.851,19.851,0,0,0,16.714-19.6V0Z" transform="translate(-61.062 -0.001)" fill="#ed1c24"/>
                <path id="Caminho_2217" data-name="Caminho 2217" d="M206.122,40.01v.08a19.855,19.855,0,0,1-13.705,18.874.5.5,0,0,0,.169.969h15.529A19.846,19.846,0,0,0,227.952,40.09V0h-21.83Z" transform="translate(-114.229)" fill="#004d85"/>
            </g>
        </svg>

        <h1 style="font-weight: 800;margin-bottom: 30px;text-align: center;">
            FAÇA AQUI SUA INSCRIÇÃO 
        </h1>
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
    <div class="inscricao__content inscricao__content__3">
        <h5 id="legal_mobile" style="font-weight: 400;font-size: 10px;line-height: 10px;margin-bottom: 15px;margin-top: auto;width: 70%;">
            1º lugar em Salvador entre os Centros Universitários privados com fins lucrativos no Índice Geral de Cursos, com Conceito 4.<br><br>​*Confira as condições e exceções em unijorge.edu.br/regulamentos
        </h5>
    </div>

</section>
<div class="inscricao__footer">
    <div class="footer__top">
        <div class="footer__top__left">
            <svg xmlns="http://www.w3.org/2000/svg" width="175.004" height="43.801" viewBox="0 0 175.004 43.801">
                <g id="Grupo_388" data-name="Grupo 388" transform="translate(-14.349 -29.853)">
                  <path id="Caminho_2184" data-name="Caminho 2184" d="M277.313,82.12h-.839a1.716,1.716,0,0,0-.382.041.772.772,0,0,0-.324.177.9.9,0,0,0-.213.383,2.437,2.437,0,0,0-.074.671v7.62a5.088,5.088,0,0,1-.284,1.764,3.264,3.264,0,0,1-.876,1.33,4.019,4.019,0,0,1-1.521.833,7.233,7.233,0,0,1-2.206.3,9.689,9.689,0,0,1-2.288-.249,4.384,4.384,0,0,1-1.7-.777,3.461,3.461,0,0,1-1.067-1.375,5.283,5.283,0,0,1-.363-2.05l0-7.472a2.035,2.035,0,0,0-.077-.624.921.921,0,0,0-.222-.359.7.7,0,0,0-.312-.169,1.719,1.719,0,0,0-.379-.041h-.839V81.091h6.734V82.12h-.818a1.776,1.776,0,0,0-.386.041.753.753,0,0,0-.317.177.848.848,0,0,0-.216.383,2.529,2.529,0,0,0-.075.671v7.543a3.985,3.985,0,0,0,.207,1.382,2.132,2.132,0,0,0,.582.9,2.316,2.316,0,0,0,.92.481,4.47,4.47,0,0,0,1.2.151,3.764,3.764,0,0,0,1.176-.169,2.256,2.256,0,0,0,.892-.516,2.443,2.443,0,0,0,.571-.9,3.734,3.734,0,0,0,.193-1.286V83.312a2.041,2.041,0,0,0-.071-.624.8.8,0,0,0-.216-.359.7.7,0,0,0-.317-.169,1.792,1.792,0,0,0-.386-.041H272.2V81.091h5.117Z" transform="translate(-175.232 -36.059)" fill="#fff"/>
                  <path id="Caminho_2185" data-name="Caminho 2185" d="M326.545,95.042l-7.628-10.766v8.452A2.273,2.273,0,0,0,319,93.4a.952.952,0,0,0,.216.385.677.677,0,0,0,.318.177,1.651,1.651,0,0,0,.385.04h.824v1.044h-5.109V94h.821a1.684,1.684,0,0,0,.4-.04.726.726,0,0,0,.317-.177.879.879,0,0,0,.217-.385,2.4,2.4,0,0,0,.077-.667V83.31a1.974,1.974,0,0,0-.084-.623.9.9,0,0,0-.219-.359.727.727,0,0,0-.32-.169,1.693,1.693,0,0,0-.383-.041h-.821V81.089h4.344l6.9,9.754V83.31a2,2,0,0,0-.078-.623.9.9,0,0,0-.222-.359.718.718,0,0,0-.321-.169,1.675,1.675,0,0,0-.379-.041h-.82V81.089h5.1v1.029h-.823a1.667,1.667,0,0,0-.377.041.746.746,0,0,0-.324.176.892.892,0,0,0-.213.383,2.345,2.345,0,0,0-.073.672l0,11.652Z" transform="translate(-212.033 -36.058)" fill="#fff"/>
                  <path id="Caminho_2186" data-name="Caminho 2186" d="M370.3,95.042V94h.817a1.678,1.678,0,0,0,.4-.04.715.715,0,0,0,.319-.177.854.854,0,0,0,.206-.385,2.386,2.386,0,0,0,.077-.667V83.4a2.374,2.374,0,0,0-.077-.665.871.871,0,0,0-.206-.383.614.614,0,0,0-.319-.172,1.592,1.592,0,0,0-.4-.047H370.3V81.089h6.747v1.039h-.823a1.636,1.636,0,0,0-.4.047.586.586,0,0,0-.318.172.966.966,0,0,0-.21.383,2.172,2.172,0,0,0-.077.665v9.333a2.184,2.184,0,0,0,.077.667.944.944,0,0,0,.21.385.677.677,0,0,0,.318.177,1.715,1.715,0,0,0,.4.04h.823v1.044Z" transform="translate(-250.508 -36.058)" fill="#fff"/>
                  <path id="Caminho_2187" data-name="Caminho 2187" d="M402.528,82.12H401.7a1.85,1.85,0,0,0-.394.041.7.7,0,0,0-.318.177.885.885,0,0,0-.213.383,2.165,2.165,0,0,0-.087.671V95.08a5.639,5.639,0,0,1-.2,1.571,4.224,4.224,0,0,1-.555,1.21,3.444,3.444,0,0,1-.845.876,4.446,4.446,0,0,1-1.065.579,6.338,6.338,0,0,1-1.224.323,8.725,8.725,0,0,1-1.311.094h-.707V98.6h.351a2.442,2.442,0,0,0,.911-.178,2.032,2.032,0,0,0,.793-.59,3.185,3.185,0,0,0,.552-1.081A5.546,5.546,0,0,0,397.6,95.1V83.312a2.135,2.135,0,0,0-.074-.624.878.878,0,0,0-.217-.359.7.7,0,0,0-.32-.169,1.746,1.746,0,0,0-.383-.041h-.821V81.091h6.741Z" transform="translate(-267.738 -36.059)" fill="#fff"/>
                  <path id="Caminho_2188" data-name="Caminho 2188" d="M427.456,87.506a15.376,15.376,0,0,0,.186,2.5,6.042,6.042,0,0,0,.583,1.856,2.963,2.963,0,0,0,1.033,1.158,3.188,3.188,0,0,0,3.094,0,2.984,2.984,0,0,0,1.027-1.158,6.1,6.1,0,0,0,.562-1.856,17.277,17.277,0,0,0,0-5,6.069,6.069,0,0,0-.562-1.853A2.951,2.951,0,0,0,432.355,82a2.86,2.86,0,0,0-1.537-.392,2.7,2.7,0,0,0-2.594,1.55,6.041,6.041,0,0,0-.583,1.853,15.407,15.407,0,0,0-.186,2.5m9.948,0a9.549,9.549,0,0,1-.431,2.938,6.358,6.358,0,0,1-1.283,2.274,5.769,5.769,0,0,1-2.073,1.459,7.179,7.179,0,0,1-2.816.518,7.549,7.549,0,0,1-2.916-.518,5.538,5.538,0,0,1-2.067-1.459,6.239,6.239,0,0,1-1.231-2.278,9.977,9.977,0,0,1-.413-2.952,9.832,9.832,0,0,1,.413-2.94,6.019,6.019,0,0,1,1.237-2.263,5.551,5.551,0,0,1,2.07-1.449,7.72,7.72,0,0,1,2.924-.511,7.3,7.3,0,0,1,2.813.511,5.674,5.674,0,0,1,2.064,1.452,6.367,6.367,0,0,1,1.277,2.266,9.591,9.591,0,0,1,.431,2.952" transform="translate(-288.419 -35.52)" fill="#fff"/>
                  <path id="Caminho_2189" data-name="Caminho 2189" d="M477.736,87.84h1.1a2.993,2.993,0,0,0,1.129-.18,1.682,1.682,0,0,0,.725-.536,2.321,2.321,0,0,0,.393-.9,6.058,6.058,0,0,0,.117-1.255,5.192,5.192,0,0,0-.136-1.26,2.018,2.018,0,0,0-.416-.844,1.628,1.628,0,0,0-.747-.474,3.455,3.455,0,0,0-1.1-.15h-1.064ZM472.834,94h.821a1.7,1.7,0,0,0,.379-.037.729.729,0,0,0,.32-.153.818.818,0,0,0,.222-.356,2.05,2.05,0,0,0,.081-.616V83.31a2.1,2.1,0,0,0-.081-.623.824.824,0,0,0-.222-.359.677.677,0,0,0-.32-.169,1.691,1.691,0,0,0-.379-.041h-.821V81.089h6.3a7.031,7.031,0,0,1,4.062.927,3.09,3.09,0,0,1,1.292,2.682,3.738,3.738,0,0,1-.228,1.379,3.575,3.575,0,0,1-.608,1.049,3.847,3.847,0,0,1-.851.761,5.907,5.907,0,0,1-.975.515l2.329,4.005a6.543,6.543,0,0,0,.481.717,2.9,2.9,0,0,0,.469.5,1.454,1.454,0,0,0,.481.285,1.469,1.469,0,0,0,.524.092h.078v1.045h-.64c-.583,0-1.1-.027-1.537-.07a4.192,4.192,0,0,1-1.141-.265,2.642,2.642,0,0,1-.854-.536,3.988,3.988,0,0,1-.66-.885l-2.317-4.305h-1.3v3.853a1.939,1.939,0,0,0,.086.616.8.8,0,0,0,.219.356.77.77,0,0,0,.321.153,1.709,1.709,0,0,0,.379.037h.839v1.045h-6.747Z" transform="translate(-322.664 -36.058)" fill="#fff"/>
                  <path id="Caminho_2190" data-name="Caminho 2190" d="M525.692,94.756a8.814,8.814,0,0,1-3.165-.518,6.107,6.107,0,0,1-2.249-1.46,5.993,5.993,0,0,1-1.336-2.274,9.363,9.363,0,0,1-.435-2.938,8.63,8.63,0,0,1,.462-2.9,6.177,6.177,0,0,1,1.385-2.26,6.338,6.338,0,0,1,2.28-1.47,8.846,8.846,0,0,1,3.159-.524,11.268,11.268,0,0,1,2.131.179,6.081,6.081,0,0,1,1.53.479,2.43,2.43,0,0,1,.916.722,1.465,1.465,0,0,1,.308.892,1.38,1.38,0,0,1-.16.646,1.618,1.618,0,0,1-.488.526,2.529,2.529,0,0,1-.8.36,4.173,4.173,0,0,1-1.085.126,4.009,4.009,0,0,0-.142-1.086,2.331,2.331,0,0,0-.444-.85,2.012,2.012,0,0,0-.757-.549,2.787,2.787,0,0,0-1.082-.191,3.836,3.836,0,0,0-1.814.389,3.074,3.074,0,0,0-1.225,1.146A5.583,5.583,0,0,0,522,85.054a13.307,13.307,0,0,0-.213,2.512,12.7,12.7,0,0,0,.226,2.508,4.966,4.966,0,0,0,.724,1.833,3.167,3.167,0,0,0,1.3,1.132,4.432,4.432,0,0,0,1.947.387c.243,0,.483-.01.725-.028a6.09,6.09,0,0,0,.712-.1V90.422a1.385,1.385,0,0,0-.358-1.093,1.539,1.539,0,0,0-1.039-.305h-.26V88h6.148v1.029h-.259a1.763,1.763,0,0,0-.515.071.784.784,0,0,0-.361.245,1.025,1.025,0,0,0-.207.457,2.968,2.968,0,0,0-.067.7V93.7a11.424,11.424,0,0,1-2.311.785,11.145,11.145,0,0,1-2.5.269" transform="translate(-354.808 -35.58)" fill="#fff"/>
                  <path id="Caminho_2191" data-name="Caminho 2191" d="M570.869,93.848h3.917a1.094,1.094,0,0,0,.506-.108,1.186,1.186,0,0,0,.364-.314,1.668,1.668,0,0,0,.241-.471,3.385,3.385,0,0,0,.136-.6l.154-.919h1.36l-.145,3.6H565.948V94h.821a1.764,1.764,0,0,0,.389-.037.735.735,0,0,0,.324-.153.834.834,0,0,0,.213-.356,2.084,2.084,0,0,0,.076-.617V83.391a2.424,2.424,0,0,0-.076-.671.923.923,0,0,0-.209-.383.694.694,0,0,0-.315-.177,1.829,1.829,0,0,0-.4-.041h-.821V81.091H576.8l.076,3.6h-1.366l-.093-.927a2.18,2.18,0,0,0-.363-1.1,1.045,1.045,0,0,0-.892-.38h-3.295v4.886h4.643V88.34h-4.643Z" transform="translate(-388.194 -36.059)" fill="#fff"/>
                  <path id="Caminho_2192" data-name="Caminho 2192" d="M33.824,68.629a13.272,13.272,0,0,1-7.356,3.758l-2.552.4a14.506,14.506,0,0,1-9.567-13.638v-29.3H30.3l0,29.3a14.442,14.442,0,0,0,3.525,9.475" transform="translate(0 -0.001)" fill="#fff"/>
                  <path id="Caminho_2193" data-name="Caminho 2193" d="M68.054,29.854v29.3A14.508,14.508,0,0,1,55.842,73.475a14.861,14.861,0,0,0,2.283.175h11.38a14.871,14.871,0,0,0,2.286-.175A14.508,14.508,0,0,0,84.007,59.153v-29.3Z" transform="translate(-29.201 -0.001)" fill="#fff"/>
                  <path id="Caminho_2194" data-name="Caminho 2194" d="M155.5,59.094v.058a14.511,14.511,0,0,1-10.016,13.794.366.366,0,0,0,.123.708h11.349a14.5,14.5,0,0,0,14.5-14.5v-29.3H155.5Z" transform="translate(-92.122)" fill="#fff"/>
                </g>
            </svg>
        </div>
        <div class="footer__top__right">
            <a href="https://www.facebook.com/Unijorge" target="_blank"><img src="https://graduacao.unijorge.edu.br/dist/png/facebook.png"></a>
            <a href="https://www.instagram.com/Unijorge_Oficial" target="_blank"><img src="https://graduacao.unijorge.edu.br/dist/png/instagram.png"></a>
            <a href="https://twitter.com/UNIJORGE" target="_blank"><img src="https://graduacao.unijorge.edu.br/dist/png/twitter - x.png"></a>
            <a href="https://www.youtube.com/channel/UCnlUy7-ybRG6flOopnE2pyA" target="_blank"><img src="https://graduacao.unijorge.edu.br/dist/png/youtube.png"></a>
            <a href="https://www.linkedin.com/school/unijorge" target="_blank"><img src="https://graduacao.unijorge.edu.br/dist/png/linkedin.png"></a>
        </div>
    </div>
    Copyright <?php echo date("Y"); ?>
</div>
  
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

body {
    padding-bottom: 0 !important;
}

.btn--blue {
    margin: 24px auto 0;
    display: block;
    width: 350px;
    text-align: center;
    background: #074b86;
    text-transform: uppercase;
    border: 1px solid #391a6a;
    border-radius: 26px;
    padding: 18px 0;
    color: #fff;
    font: normal normal bold 16px / 18px Arial;
}

#legal_desk {
    display: block;
}
#legal_mobile {
    display: none;
}

.inscricao__content__3 {
    display: none!important;
}

.inscricao {
    background-color: #19497D;
    flex-direction: row;
}

.inscricao__content {
    padding-top: 50px;
    max-width: 500px;
    display: flex;
    flex-direction: column;
    color: #fff!important;
    background-color: transparent;
    padding-top:30vh;
    max-width: 900px;
    margin-right: 0;
}

.inscricao__content__2 {
    padding-top: 50px;
    background-color: #fff;
    max-width: 500px;
    display: flex;
    flex-direction: column;
    margin-right: auto;
}

.inscricao__inner__content {   
    height: 100%;
    display: flex;
    flex-direction: column; 
    width: 100%;
}

.inscricao__content__2 h1 {
    color: #004b78;
}

.inscricao__content h2 {
    color: #004b78;
}

.modal__input {
    margin: 0 auto;
    display: flex;
    width: 360px;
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
    border: 1px solid #19497D;
    border-radius: 8px;
}

span.select2.select2-container.select2-container--default {
    width: 360px !important;
    margin-bottom: 0;
    margin-bottom: 10px;
    border: 1px solid #19497D!important;
    border-radius: 8px;
}

.inscricao__content__2 form .btn:after {
    display: none;
}

.inscricao__footer {
    background-color: #29BFCB;
    height: auto;
    border-top: none;
}
.footer__top {
    border-bottom: 1px solid #fff;
    display: flex;
    margin-bottom: 16px;
}

.footer__top__left {
    margin: 0 auto;
    margin-bottom: 16px;
}
.footer__top__right {
    margin: auto;
    margin-top: 12px;
}
.inscricao__content form {
    padding-bottom: 50px;
}

@media (max-width: 1600px) {
    .inscricao__content {
        padding-left: 5%!important;
        padding-top: 5%!important;
    }
}
@media (max-width: 931px) {
    .inscricao__content__3 {
        display: block;
    }
    #legal_desk {
        display: none;
    }
    #legal_mobile {
        display: block;
    }
    .inscricao {
        flex-direction: column;
    }
    .inscricao__content__2 {
        padding: 50px!important;
    }
    .inscricao__content__2 {
        max-width: 100%;
    }
    .inscricao__content__3 {
        padding: 10px!important;
    }
}
  </style>
  <script>
    function checkScreenWidth() {
        const element = document.getElementById("preenchaForm");
        if (window.innerWidth <= 931) {
            element.innerHTML = "PREENCHA O FORMULÁRIO ABAIXO:";
        } else {
            element.innerHTML = "PREENCHA O FORMULÁRIO AO LADO ->";
        }
    }

    window.onload = checkScreenWidth;

    window.onresize = checkScreenWidth;
  </script>
<?php wp_footer(); ?>