<?php
global $isTestEnvironment;
$lyceymURL = $isTestEnvironment ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>

<script>
  function disparo_enem() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var campusV = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var nomeCursoV = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var turno = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();

    var nome =
      $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
      ' ' +
      $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();

    var primeiroNome = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
    var cpf = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS  
    var forma = 'ENEM';

    //DISPAROS

    if (modal != '' && modal != 'Modalidade' && cel != '') {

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


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO8IaY8mnmvyogR8Ex1BcjNNkvJkpxSgeuQm3ZCs4bvGcvcYncwJv59VkyybaZAfq9nua7nNpoy3RB6zaSpskbAePtuQyw1Ox3lnbdYxm0ZCwF1kTOWHGQe1yQq3Eqzgndw5hjNmquTFjvjIUemQDZACkojoFZCMjwpK3aRuUVxDkPibT7Yk0UhwZDZD.', {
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

      var hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | Enem" +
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
        '&nome=' + $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('body > main > section > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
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

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | Enem" +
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

  function disparo_vest_o() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var campusV = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var nomeCursoV = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var turno = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();

    var nome =
      $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
      ' ' +
      $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();

    var primeiroNome = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
    var cpf = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS  
    var forma = 'Vestibular_Online';

    //DISPAROS

    if (modal != '' && modal != 'Modalidade' && cel != '') {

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


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO8IaY8mnmvyogR8Ex1BcjNNkvJkpxSgeuQm3ZCs4bvGcvcYncwJv59VkyybaZAfq9nua7nNpoy3RB6zaSpskbAePtuQyw1Ox3lnbdYxm0ZCwF1kTOWHGQe1yQq3Eqzgndw5hjNmquTFjvjIUemQDZACkojoFZCMjwpK3aRuUVxDkPibT7Yk0UhwZDZD.', {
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

      var hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | Vest Online" +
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
        '&nome=' + $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('body > main > section > div:nth-child(5) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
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

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | Vest Online" +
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


  function disparo_te() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var campusV = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var nomeCursoV = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var turno = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();

    var nome =
      $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
      ' ' +
      $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();

    var primeiroNome = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
    var cpf = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS  
    var forma = 'Transferencia';

    //DISPAROS

    if (modal != '' && modal != 'Modalidade' && cel != '') {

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


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO8IaY8mnmvyogR8Ex1BcjNNkvJkpxSgeuQm3ZCs4bvGcvcYncwJv59VkyybaZAfq9nua7nNpoy3RB6zaSpskbAePtuQyw1Ox3lnbdYxm0ZCwF1kTOWHGQe1yQq3Eqzgndw5hjNmquTFjvjIUemQDZACkojoFZCMjwpK3aRuUVxDkPibT7Yk0UhwZDZD.', {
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

      var hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | TE" +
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
        '&nome=' + $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('body > main > section > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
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

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | TE" +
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


  function disparo_pd() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var campusV = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var nomeCursoV = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var turno = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();

    var nome =
      $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
      ' ' +
      $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();

    var primeiroNome = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
    var cpf = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS  
    var forma = 'Portador Diploma';

    //DISPAROS

    if (modal != '' && modal != 'Modalidade' && cel != '') {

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


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO8IaY8mnmvyogR8Ex1BcjNNkvJkpxSgeuQm3ZCs4bvGcvcYncwJv59VkyybaZAfq9nua7nNpoy3RB6zaSpskbAePtuQyw1Ox3lnbdYxm0ZCwF1kTOWHGQe1yQq3Eqzgndw5hjNmquTFjvjIUemQDZACkojoFZCMjwpK3aRuUVxDkPibT7Yk0UhwZDZD.', {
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

      var hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | PD" +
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
        '&nome=' + $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('body > main > section > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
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

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | PD" +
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

  function disparo_ri() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('#inscri-modal-ri option:selected').text();
    var tipo = 'grad';

    //var campusV = $('body > main.page.page--ingresso > section > div:nth-child(10) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('#inscri-campus-ri option:selected').val() +
      '#' +
      $('#inscri-campus-ri option:selected').text();

    //var nomeCursoV = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('#inscri-course-ri option:selected').val() +
      '#' +
      $('#inscri-course-ri option:selected').text();

    var turno = $('#inscri-turn-ri option:selected').text();
    var forma = 'Reingresso';
    var nome =
      $('#fullname-ri').val() +
      ' ' +
      $('#lastname-ri').val();

    var primeiroNome = $('#name-ri').val();
    var sobrenome = $('#lastname-ri').val();
    var cpf = $('#cpf-ri').val().trim();
    var email = $('#email-ri').val();
    var cel = $('#phone-ri').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");


    //DISPAROS

    //GA
    dataLayer.push({
        "event": "DATA_SEND",
        "modalidad": modal,
        "programa": curso,
        "type": tipo,
        "ingresso": "Site_FormadeIngresso_Reingresso"
    });

    if (modal != '' && modal != 'Modalidade' && cel != '') {

      if (document.cookie.includes("hubspotutk")) {
        var hutk = "";
      }

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | RI" +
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
        '&nome=' + primeiroNome +
        '&sobrenome=' + sobrenome +
        '&email=' + email +
        '&cpf=' + cpf +
        '&celular=' + cel +
        '&empresa=' + "." +
        '&hutk=' + hutk +
        '&url_request=' + encodeURIComponent(window.location.href) +
        '';

      console.log("dados hub: " + dadosHub);
      // SALVANDO DADOS HUBSPOT
      $.ajax({
        type: "POST",
        async: false,
        url: "https://recursoslab.com/API/Hubspot/contact.php",
        data: dadosHub
      });

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | RI" +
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

  function disparo_vest_a(btn) {
    var $ = window.jQuery;
    if (!$) return;

    // ---------- helper: POST resiliente a redirect/unload ----------
    function postLead(url, params) {
      var body = params.toString();

      // 1) Melhor opção para redirect/unload
      if (navigator.sendBeacon) {
        try {
          var blob = new Blob([body], {
            type: 'application/x-www-form-urlencoded; charset=UTF-8'
          });
          var ok = navigator.sendBeacon(url, blob);
          return Promise.resolve({
            ok: ok,
            via: 'beacon'
          });
        } catch (e) {
          // cai para fetch
        }
      }

      // 2) Fallback moderno
      if (window.fetch) {
        return fetch(url, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body,
            keepalive: true,
            credentials: 'omit'
          })
          .then(function(res) {
            return {
              ok: res.ok,
              status: res.status,
              via: 'fetch'
            };
          })
          .catch(function() {
            return {
              ok: false,
              via: 'fetch'
            };
          });
      }

      // 3) Último fallback (bloqueante)
      try {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', url, false); // sync
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
        xhr.send(body);
        return Promise.resolve({
          ok: (xhr.status >= 200 && xhr.status < 300),
          status: xhr.status,
          via: 'xhr-sync'
        });
      } catch (e) {
        return Promise.resolve({
          ok: false,
          via: 'xhr-sync'
        });
      }
    }

    // ---------- pega o form correto ----------
    var $form = btn ? $(btn).closest('form') : $('form[name="admission__previous"]');
    if (!$form.length) $form = $('form[name="admission__previous"]');

    // ---------- URL params (utm) ----------
    var url = new URL(window.location.href);
    var landingSource = url.searchParams.get("utm_source") || "";
    var landingMedium = url.searchParams.get("utm_medium") || "";
    var landingTerm = url.searchParams.get("utm_term") || "";
    var landingContent = url.searchParams.get("utm_content") || "";
    var landingIP = url.searchParams.get("utm_campaign") || "";

    // Helpers
    function selVal($s) {
      return ($s.val() || "").toString().trim();
    }

    function selText($s) {
      return ($s.find('option:selected').text() || "").toString().trim();
    }

    function buildCodeHash($s) {
      var v = selVal($s);
      var t = selText($s);
      if (!v && !t) return "";
      return (v || t) + "#" + t;
    }

    // ---------- campos do form ----------
    var primeiroNome = selVal($form.find('input[name="NOME"]'));
    var sobrenome = selVal($form.find('input[name="SOBRENOME"]'));
    var nome = (primeiroNome + " " + sobrenome).trim();

    var email = selVal($form.find('input[name="E_MAIL"]'));
    var cpf = selVal($form.find('input[name="CPF"]'));
    var cel = selVal($form.find('input[name="phone"]'));

    // selects
    var $modalSel = $form.find('select[name="modalidade"]');
    var $campusSel = $form.find('select[name="campus"]');
    var $cursoSel = $form.find('select[name="curso"]');
    var $turnoSel = $form.find('select[name="turno"]');

    var modal = selText($modalSel);
    var campus = buildCodeHash($campusSel);
    var curso = buildCodeHash($cursoSel);
    var turno = selText($turnoSel);

    var tipo = 'grad';
    var forma = 'Vestibular_Anterior';

    // Condição mínima para disparar
    if (!modal || !cel) {
      console.log('[disparo_vest_a] Bloqueado: modal ou cel vazio', {
        modal: modal,
        cel: cel
      });
      return;
    }

    // Cookie hubspotutk
    function getCookie(name) {
      var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
      return match ? decodeURIComponent(match[2]) : '';
    }
    var hutk = getCookie("hubspotutk");

    // ---------- HUBSPOT ----------
    var hubParams = new URLSearchParams();
    hubParams.set('999', '999');
    hubParams.set('landing', 'UJ | Site | Formas de Ingresso | Vest Anterior'); // padronizei aqui
    hubParams.set('ies', 'UJ');
    hubParams.set('utmSource', landingSource);
    hubParams.set('utmMedium', landingMedium);
    hubParams.set('utmTerm', landingTerm);
    hubParams.set('utmContent', landingContent);
    hubParams.set('utmIP', landingIP);

    hubParams.set('tipo', tipo);
    hubParams.set('modal', modal);
    hubParams.set('turno', turno);
    hubParams.set('campus', campus);
    hubParams.set('curso', curso);
    hubParams.set('forma', forma);

    hubParams.set('nome', primeiroNome);
    hubParams.set('sobrenome', sobrenome);
    hubParams.set('email', email);
    hubParams.set('cpf', cpf);
    hubParams.set('celular', cel);

    hubParams.set('empresa', '.');
    hubParams.set('hutk', hutk);
    hubParams.set('url_request', window.location.href);

    postLead("https://recursoslab.com/API/Hubspot/contact.php", hubParams)
      .then(function(r) {
        console.log('[HubSpot]', r);
      });

    // ---------- BANCO INTERNO ----------
    var intParams = new URLSearchParams();
    intParams.set('999', '999');
    intParams.set('landing', 'UJ | Site | Formas de Ingresso | Vestibular_Anterior');
    intParams.set('ies', 'UJ');
    intParams.set('utmSource', landingSource);
    intParams.set('utmMedium', landingMedium);
    intParams.set('utmTerm', landingTerm);
    intParams.set('utmContent', landingContent);
    intParams.set('utmIP', landingIP);

    intParams.set('tipo', tipo);
    intParams.set('modal', modal);
    intParams.set('turno', turno);
    intParams.set('campus', campus);
    intParams.set('curso', curso);
    intParams.set('forma', forma);

    intParams.set('nome', nome);
    intParams.set('email', email);
    intParams.set('cpf', cpf);
    intParams.set('celular', cel);
    intParams.set('hutk', hutk);
    intParams.set('url', window.location.href);

    postLead("https://recursoslab.com/API/leadsInternos/UJ/control/cadLead.php", intParams)
      .then(function(r) {
        console.log('[Interno]', r);
      });

    // Obs: não bloqueia submit/redirect — beacon/keepalive já cobre isso.
  }


  function disparo_sl() {

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';

    var campusV = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var campus =
      $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
        return $(this).html() == campusV;
      }).val() +
      '#' +
      campusV;

    var nomeCursoV = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso =
      $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
        return $(this).html() == nomeCursoV;
      }).val() +
      '#' +
      nomeCursoV;

    var turno = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();

    var nome =
      $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
      ' ' +
      $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();

    var primeiroNome = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val();
    var sobrenome = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
    var cpf = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS  
    var forma = 'Segunda Licenciatura';

    //DISPAROS

    if (modal != '' && modal != 'Modalidade' && cel != '') {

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


      fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO8IaY8mnmvyogR8Ex1BcjNNkvJkpxSgeuQm3ZCs4bvGcvcYncwJv59VkyybaZAfq9nua7nNpoy3RB6zaSpskbAePtuQyw1Ox3lnbdYxm0ZCwF1kTOWHGQe1yQq3Eqzgndw5hjNmquTFjvjIUemQDZACkojoFZCMjwpK3aRuUVxDkPibT7Yk0UhwZDZD.', {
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

      var hutk = getCookie("hubspotutk");

      var dadosHub = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | 2 Licenciatura" +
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
        '&nome=' + $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
        '&sobrenome=' + $('body > main > section > div:nth-child(11) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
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

      // BANCO INTERNO
      var dadosInternos = +'999=' + "999" +
        '&landing=' + "UJ | Site | Formas de Ingresso | 2 Licenciatura" +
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

<section class="admission">
  <?php include 'admission-banner.php'; ?>
  <?php include 'admission-intro.php'; ?>
  <?php
  $activeList = get_all_active_wayform();
  ?>
  <div class="admission__tabs" data-active-tab="enem">
    <?php if ($activeList["aba_enem"] == 1) { ?>
      <input type="radio" name="admission-tab" id="enem" checked />
      <label class="admission__tab" for="enem">ENEM</label>
      <h3 style="display: none;">ENEM</h3>
    <?php } ?>

    <?php if ($activeList["aba_vestibular_tradicional"] == 1) { ?>
      <input type="radio" name="admission-tab" id="vestibular-tradicional" />
      <label class="admission__tab" for="vestibular-tradicional">Vestibular<br /> Tradicional</label>
      <h3 style="display: none;">Vestibular Tradicional</h3>
    <?php } ?>

    <?php if ($activeList["aba_vestibular_online"] == 1) { ?>
      <input type="radio" name="admission-tab" id="vestibular-on-line" />
      <label class="admission__tab" for="vestibular-on-line">Vestibular<br /> Online</label>
      <h3 style="display: none;">Vestibular Online</h3>
    <?php } ?>

    <?php if ($activeList["aba_transferencia_externa"] == 1) { ?>
      <input type="radio" name="admission-tab" id="transferencia-externa" />
      <label class="admission__tab" for="transferencia-externa">Transferência<br /> Externa</label>
      <h3 style="display: none;">Transferência Externa</h3>
    <?php } ?>

    <?php if ($activeList["aba_diplomados"] == 1) { ?>
      <input type="radio" name="admission-tab" id="diplomados" />
      <label class="admission__tab" for="diplomados">Diplomados</label>
      <h3 style="display: none;">Diplomados</h3>
    <?php } ?>

    <?php if ($activeList["aba_vestibular_anterior"] == 1) { ?>
      <input type="radio" name="admission-tab" id="vestibular-anterior" />
      <label class="admission__tab" for="vestibular-anterior">Vestibular<br /> Anterior</label>
      <h3 style="display: none;">Vestibular Anterior</h3>
    <?php } ?>

    <?php if ($activeList["aba_reingresso"] == 1) { ?>
      <input type="radio" name="admission-tab" id="reingresso" />
      <label class="admission__tab" for="reingresso">Reingresso</label>
      <h3 style="display: none;">Reingresso</h3>
    <?php } ?>

    <?php if (!isset($activeList["aba_pos_graduacao"]) || $activeList["aba_pos_graduacao"] == 1) { ?>
      <input type="radio" name="admission-tab" id="pos-graduacao" />
      <label class="admission__tab" for="pos-graduacao">Pós-graduação</label>
      <h3 style="display: none;">Pós-graduação</h3>
    <?php } ?>

  </div>

  <style>
    /* Ajusta os botões das abas para caberem no tamanho da tela */
    .admission__tabs {
      display: flex !important;
      flex-wrap: wrap;
      width: 100%;
      box-sizing: border-box;
    }

    .admission__tabs .admission__tab {
      flex: 1 1 0;
      min-width: 0;
      box-sizing: border-box;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding-left: 6px;
      padding-right: 6px;
      margin: 0;
    }

    @media (max-width: 767px) {
      .admission__tabs .admission__tab {
        flex: 1 1 50%;
        max-width: 50%;
        font-size: 13px;
      }
    }

    /* Subtabs da aba Pós-graduação (Inscreva-se / Matrícula) */
    .admission__body[data-tab-content="pos-graduacao"] .admission__subtabs {
      display: flex !important;
      flex-wrap: wrap;
      width: 100%;
      box-sizing: border-box;
    }

    .admission__body[data-tab-content="pos-graduacao"] .admission__subtab {
      flex: 1 1 50%;
      min-width: 0;
      box-sizing: border-box;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      margin: 0;
    }
  </style>

  <div class="admission__body" data-tab-content="enem">
    <div class="admission__subtabs" data-active-tab="admission-enem-1">
      <input type="radio" name="admission-enem-tab" id="admission-enem-1" checked />
      <label class="admission__subtab" for="admission-enem-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <input type="radio" name="admission-enem-tab" id="admission-enem-2" />
      <label class="admission__subtab" for="admission-enem-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>
      <input type="radio" name="admission-enem-tab" id="admission-enem-3" />
      <label class="admission__subtab" for="admission-enem-3">Próximos passos</label>
      <h4 style="display: none;">Próximos passos</h4>
      <input type="radio" name="admission-enem-tab" id="admission-enem-4" />
      <label class="admission__subtab" for="admission-enem-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-enem-1">
      <div class="admission__wrap">
        <?php
        $groupTabEnem = get_field('aba_enem');
        $contentTabEnem = $groupTabEnem['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentTabEnem; ?>
        </div>

        <div class="admission__full desktop-only">


        </div>
      </div>

      <!--<form class="admission__form-2 admission__form--small" name="admission__enem" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="ENEM">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
         <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button  class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_enem();">Continuar</button>
        </div>

      </form>-->

      <style>
        body {
          background-color: #fde0ba;
          font-family: Arial, sans-serif;
        }

        .botao-graduacao {
          background-color: #004b8d;
          color: #fff;
          font-weight: bold;
          font-size: 16px;
          border: none;
          padding: 12px 24px;
          border-radius: 2px;
          cursor: pointer;
          display: inline-flex;
          align-items: center;
          gap: 8px;
        }

        .botao-graduacao .seta {
          font-size: 14px;
        }
      </style>
      <a href="https://app.unijorge.edu.br/inscricao/MinhasInscricoes/buscar" id="btn_inscreva-se_formas-de-ingresso_enem" class="botao-graduacao">
        Inscreva-se <span class="seta">▶</span>
      </a>
      <div class="admission__full mobile-only">
        <?php $secondTextTabEnem = $groupTabEnem['segundo_texto']; ?>
        <p class="admission__text">
          <?php echo $secondTextTabEnem; ?>
        </p>
        <?php
        $listClassificationEnem = $groupTabEnem['lista_de_classificacao'];

        if ($listClassificationEnem) :
          foreach ($listClassificationEnem as $classificationItem) :
        ?>

            <a href="<?php echo $classificationItem['arquivo']; ?>" class="admission__link" target="_blank">
              <?php echo $classificationItem['texto']; ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
        <?php
        $btnTabEnem = $groupTabEnem['botao'];
        $btnTabEnemText = $btnTabEnem['texto'];
        $btnTabEnemLink = $btnTabEnem['link'];
        ?>
        <a href="<?php echo $btnTabEnemLink; ?>" class="admission__button" target="_blank" rel="noopener noreferrer"><?php echo $btnTabEnemText; ?></a>

      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-enem-2">
      <?php
      $groupTabEnem = get_field('aba_enem');
      $contentTabEnem = $groupTabEnem['matricula_enem'];
      ?>
      <div class="template-admission">
        <?php echo $contentTabEnem; ?>
      </div>


    </div>

    <div data-tab-content="admission-enem-2">

    </div>

    <div class="admission__content" data-tab-content="admission-enem-3">

      <?php
      $groupTabEnem = get_field('aba_enem');
      $contentTabEnem = $groupTabEnem['proximos_passos_enem'];
      ?>
      <div class="template-admission">
        <?php echo $contentTabEnem; ?>
      </div>


    </div>
    <div class="admission__content" data-tab-content="admission-enem-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabEnem['editais_manuais_regulamentos'];
        $groupArchivesEnem = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesEnem) : ?>
          <?php foreach ($groupArchivesEnem as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="admission__body" data-tab-content="vestibular-on-line">
    <div class="admission__subtabs" data-active-tab="admission-online-1">
      <input type="radio" name="admission-online-tab" id="admission-online-1" checked />
      <label class="admission__subtab" for="admission-online-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <!-- <input type="radio" name="admission-online-tab" id="admission-online-2" />
      <label class="admission__subtab" for="admission-online-2">Resultado e<br class="mobile-only" /> Matrícula</label> -->
      <input type="radio" name="admission-online-tab" id="admission-online-2" />
      <label class="admission__subtab" for="admission-online-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-online-tab" id="admission-online-3" />
      <label class="admission__subtab" for="admission-online-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-online-tab" id="admission-online-4" />
      <label class="admission__subtab" for="admission-online-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-online-1">
      <div class="admission__wrap">
        <?php
        $groupTabEntranceExamOnline = get_field('aba_vestibular_online');
        $contentEntranceExamOnline = $groupTabEntranceExamOnline['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentEntranceExamOnline; ?>
        </div>

      </div>


      <style>
        .admission__wrap {
          width: calc(97% - 30px) !important;
        }

        body {
          background-color: #fde0ba;
          font-family: Arial, sans-serif;
        }

        .botao-graduacao {
          background-color: #004b8d;
          color: #fff;
          font-weight: bold;
          font-size: 16px;
          border: none;
          padding: 12px 24px;
          border-radius: 2px;
          cursor: pointer;
          display: inline-flex;
          align-items: center;
          gap: 8px;
        }

        .botao-graduacao .seta {
          font-size: 14px;
        }
      </style>
      <a href="https://app.unijorge.edu.br/inscricao" id="bnt_inscreva-se_formas-de-ingresso" class="botao-graduacao">
        Inscreva-se <span class="seta">▶</span>
      </a>

      <?php $secondTextExamOnline = $groupTabEntranceExamOnline['segundo_texto']; ?>
      <div class="admission__full">
        <p class="admission__text">
          <?php echo $secondTextExamOnline; ?>
        </p>
        <?php
        $listClassificationExamOnline = $groupTabEntranceExamOnline['lista_de_classificacao'];

        if ($listClassificationExamOnline) :
          foreach ($listClassificationExamOnline as $classificationItem) :
        ?>
            <a href="<?php echo $classificationItem['arquivo']; ?>" class="admission__link" target="_blank">
              <?php echo $classificationItem['texto']; ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
        <p class="admission__text">Dúvidas? Ligue (71) 3206-8000.</p>
        <?php
        $btnEntranceExamOnline = $groupTabEntranceExamOnline['botao'];
        $btnEntranceExamText = $btnEntranceExamOnline['texto'];
        $btnEntranceExamLink = $btnEntranceExamOnline['link'];
        ?>

        <a href="<?php echo $btnEntranceExamLink; ?>" class="admission__button"><?php echo $btnEntranceExamText; ?></a>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-online-2">
      <?php
      $groupTabEntranceExamOnline = get_field('aba_vestibular_online');
      $contentEntranceExamOnline = $groupTabEntranceExamOnline['matricula_vest_online'];
      ?>
      <div class="template-admission">
        <?php echo $contentEntranceExamOnline; ?>
      </div>

    </div>

    <div class="admission__content" data-tab-content="admission-online-3">
      <?php
      $groupTabEntranceExamOnline = get_field('aba_vestibular_online');
      $contentEntranceExamOnline = $groupTabEntranceExamOnline['proximos_passos_vest_online'];
      ?>
      <div class="template-admission">
        <?php echo $contentEntranceExamOnline; ?>
      </div>

    </div>
    <div class="admission__content" data-tab-content="admission-online-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabEntranceExamOnline['editais_manuais_regulamentos'];
        $groupArchivesExamOnline = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesExamOnline) : ?>
          <?php foreach ($groupArchivesExamOnline as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- NOVO -->
  <div class="admission__body" data-tab-content="vestibular-tradicional">
    <div class="admission__subtabs" data-active-tab="admission-tradicional-1">
      <input type="radio" name="admission-tradicional-tab" id="admission-tradicional-1" checked />
      <label class="admission__subtab" for="admission-tradicional-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>

      <input type="radio" name="admission-tradicional-tab" id="admission-tradicional-2" />
      <label class="admission__subtab" for="admission-tradicional-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-tradicional-tab" id="admission-tradicional-3" />
      <label class="admission__subtab" for="admission-tradicional-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-tradicional-tab" id="admission-tradicional-4" />
      <label class="admission__subtab" for="admission-tradicional-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-tradicional-1">
      <div class="admission__wrap">
        <?php
        $groupTabEntranceExamOnline = get_field('aba_vestibular_tradicional');
        $contentEntranceExamOnline = $groupTabEntranceExamOnline['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentEntranceExamOnline; ?>
        </div>
      </div>

      <!--<form class="admission__form admission__form--small" name="admission__vestibular"  method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Vestibular">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
         <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_vest_a();">Continuar</button>
        </div>
      </form>-->
      <style>
        body {
          background-color: #fde0ba;
          font-family: Arial, sans-serif;
        }

        .botao-graduacao {
          background-color: #004b8d;
          color: #fff;
          font-weight: bold;
          font-size: 16px;
          border: none;
          padding: 12px 24px;
          border-radius: 2px;
          cursor: pointer;
          display: inline-flex;
          align-items: center;
          gap: 8px;
        }

        .botao-graduacao .seta {
          font-size: 14px;
        }
      </style>
      <a href="https://app.unijorge.edu.br/inscricao" id="btn_inscreva-se_formas-de-ingresso_vestibular_online" class="botao-graduacao">
        Inscreva-se <span class="seta">▶</span>
      </a>

      <?php $secondTextExamOnline = $groupTabEntranceExamOnline['segundo_texto']; ?>
      <div class="admission__full">
        <p class="admission__text">
          <?php echo $secondTextExamOnline; ?>
        </p>
        <?php
        $listClassificationExamOnline = $groupTabEntranceExamOnline['lista_de_classificacao'];

        if ($listClassificationExamOnline) :
          foreach ($listClassificationExamOnline as $classificationItem) :
        ?>
            <a href="<?php echo $classificationItem['arquivo']; ?>" class="admission__link" target="_blank">
              <?php echo $classificationItem['texto']; ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
        <p class="admission__text">Dúvidas? Ligue (71) 3206-8000.</p>
        <?php
        $btnEntranceExamOnline = $groupTabEntranceExamOnline['botao'];
        $btnEntranceExamText = $btnEntranceExamOnline['texto'];
        $btnEntranceExamLink = $btnEntranceExamOnline['link'];
        ?>

        <a href="<?php echo $btnEntranceExamLink; ?>" class="admission__button"><?php echo $btnEntranceExamText; ?></a>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-tradicional-2">
      <form class="admission__form" data-result-form="admission-tradicional-2">
        <p class="admission__title">Digite o seu CPF para consultar o seu resultado e iniciar o processo de matrícula
        </p>

        <div class="form__input">
          <input type="text" placeholder="CPF" name="cpf" required required />
        </div>

        <button class="admission__button">Acessar</button>
      </form>
    </div>

    <div data-tab-content="admission-tradicional-2">
      <?php include 'admission-yield.php'; ?>
    </div>

    <div class="admission__content" data-tab-content="admission-tradicional-3">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabEntranceExamOnline['editais_manuais_regulamentos'];
        $groupArchivesExamOnline = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesExamOnline) : ?>
          <?php foreach ($groupArchivesExamOnline as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="admission__content" data-tab-content="admission-tradicional-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabEntranceExamOnline['editais_manuais_regulamentos'];
        $groupArchivesExamOnline = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesExamOnline) : ?>
          <?php foreach ($groupArchivesExamOnline as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <!-- FIM NOVO -->

  <div class="admission__body" data-tab-content="transferencia-externa">
    <div class="admission__subtabs" data-active-tab="admission-transfer-1">
      <input type="radio" name="admission-transfer-tab" id="admission-transfer-1" checked />
      <label class="admission__subtab" for="admission-transfer-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>

      <input type="radio" name="admission-transfer-tab" id="admission-transfer-2" />
      <label class="admission__subtab" for="admission-transfer-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-transfer-tab" id="admission-transfer-3" />
      <label class="admission__subtab" for="admission-transfer-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-transfer-tab" id="admission-transfer-4" />
      <label class="admission__subtab" for="admission-transfer-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-transfer-1">
      <div class="admission__wrap">
        <?php
        $groupTabTransferExternal = get_field('aba_transferencia_externa');
        $contentTransferExternal = $groupTabTransferExternal['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentTransferExternal; ?>
        </div>
      </div>

      <!--<form class="admission__form admission__form--small" name="admission__transferencia" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Transferencia">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
         <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_te();">Continuar</button>
        </div>
      </form>-->


      <div class="admission__area">
        <?php
        $secondTextTransferExternal = $groupTabTransferExternal['segundo_texto'];
        ?>
        <div class="template-admission-2">
          <?php echo $secondTextTransferExternal; ?>
          <?php
          $btnTransferExternal = $groupTabTransferExternal['botao'];
          $btnTransferExternalText = $btnTransferExternal['texto'];
          $btnTransferExternalLink = $btnTransferExternal['link'];
          ?>
          <a href="<?php echo $btnTransferExternalLink; ?>"
            class="admission__button"><?php echo $btnTransferExternalText; ?></a>
        </div>
        <br>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-transfer-2">
      <?php
      $groupTabTransferExternal = get_field('aba_transferencia_externa');
      $contentTransferExternal = $groupTabTransferExternal['matricula_trasfe'];
      ?>
      <div class="template-admission">
        <?php echo $contentTransferExternal; ?>
      </div>
    </div>



    <div class="admission__content" data-tab-content="admission-transfer-3">
      <?php
      $groupTabTransferExternal = get_field('aba_transferencia_externa');
      $contentTransferExternal = $groupTabTransferExternal['proximos_trasfe'];
      ?>
      <div class="template-admission">
        <?php echo $contentTransferExternal; ?>
      </div>

    </div>

    <div class="admission__content" data-tab-content="admission-transfer-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabTransferExternal['editais_manuais_regulamentos'];
        $groupArchivesTransferExternal = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesTransferExternal) : ?>
          <?php foreach ($groupArchivesTransferExternal as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="admission__body" data-tab-content="diplomados">
    <div class="admission__subtabs" data-active-tab="admission-graduate-1">
      <input type="radio" name="admission-graduate-tab" id="admission-graduate-1" checked />
      <label class="admission__subtab" for="admission-graduate-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <!-- <input type="radio" name="admission-graduate-tab" id="admission-graduate-2" />
      <label class="admission__subtab" for="admission-graduate-2">Resultado e<br class="mobile-only" />
        Matrícula</label> -->

      <input type="radio" name="admission-graduate-tab" id="admission-graduate-2" />
      <label class="admission__subtab" for="admission-graduate-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-graduate-tab" id="admission-graduate-3" />
      <label class="admission__subtab" for="admission-graduate-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-graduate-tab" id="admission-graduate-4" />
      <label class="admission__subtab" for="admission-graduate-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-graduate-1">
      <div class="admission__wrap">
        <?php
        $groupTabGraduated = get_field('aba_diplomados');
        $contentGraduated = $groupTabGraduated['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentGraduated; ?>
        </div>

        <div class="admission__area desktop-only">
          <?php $secondContentGraduated = $groupTabGraduated['segundo_conteudo']; ?>
          <div class="template-admission-2">
            <?php echo $secondContentGraduated; ?>
          </div>
          <?php
          $btnGraduated = $groupTabGraduated['botao'];
          $btnGraduatedText = $btnGraduated['texto'];
          $btnGraduatedLink = $btnGraduated['link'];
          ?>
          <a href="<?php echo $btnGraduatedLink; ?>" class="admission__button"><?php echo $btnGraduatedText; ?></a>

          <p class="admission__text">
            <b style="font-weight: 700;">Ficou com alguma dúvida? Entre em contato pelo (71) 3206-8000.</b>
          </p>
        </div>

      </div>

      <!--<form class="admission__form admission__form--small" name="admission__diplomados" method="POST" action="<?php echo $lyceymURL; ?>">

        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Portador Diploma">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
         <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>
        <div style="width: 100%;">
          <button  class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_pd();">Continuar</button>
        </div>
      </form>-->
      <style>
        body {
          background-color: #fde0ba;
          font-family: Arial, sans-serif;
        }

        .botao-graduacao {
          background-color: #004b8d;
          color: #fff;
          font-weight: bold;
          font-size: 16px;
          border: none;
          padding: 12px 24px;
          border-radius: 2px;
          cursor: pointer;
          display: inline-flex;
          align-items: center;
          gap: 8px;
        }

        .botao-graduacao .seta {
          font-size: 14px;
        }
      </style>
      <a href="https://app.unijorge.edu.br/inscricao/MinhasInscricoes/buscar" id="btn_inscreva-se_formas-de-ingresso_diplomados" class="botao-graduacao">
        Inscreva-se <span class="seta">▶</span>
      </a>

      <div class="admission__area mobile-only">
        <?php $secondContentGraduated = $groupTabGraduated['segundo_conteudo']; ?>
        <div class="template-admission-2">
          <?php echo $secondContentGraduated; ?>
        </div>
        <?php
        $btnGraduated = $groupTabGraduated['botao'];
        $btnGraduatedText = $btnGraduated['texto'];
        $btnGraduatedLink = $btnGraduated['link'];
        ?>
        <a href="<?php echo $btnGraduatedLink; ?>" class="admission__button"><?php echo $btnGraduatedText; ?></a>

        <p class="admission__text">
          <br /><br />
          <b>Ficou com alguma dúvida? Entre em contato pelo (71) 3206-8000.</b>
        </p>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-graduate-2">
      <?php
      $groupTabGraduated = get_field('aba_diplomados');
      $contentGraduated = $groupTabGraduated['matricula_diplomados'];
      ?>
      <div class="template-admission">
        <?php echo $contentGraduated; ?>
      </div>
    </div>



    <div class="admission__content" data-tab-content="admission-graduate-3">
      <?php
      $groupTabGraduated = get_field('aba_diplomados');
      $contentGraduated = $groupTabGraduated['proximos_passos_diplomados_'];
      ?>
      <div class="template-admission">
        <?php echo $contentGraduated; ?>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-graduate-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabGraduated['editais_manuais_regulamentos'];
        $groupArchivesGraduated = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesGraduated) : ?>
          <?php foreach ($groupArchivesGraduated as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="admission__body" data-tab-content="vestibular-anterior">
    <div class="admission__subtabs" data-active-tab="admission-previous-1">
      <input type="radio" name="admission-previous-tab" id="admission-previous-1" checked />
      <label class="admission__subtab" for="admission-previous-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <!-- <input type="radio" name="admission-previous-tab" id="admission-previous-2" />
      <label class="admission__subtab" for="admission-previous-2">Resultado e<br class="mobile-only" />
        Matrícula</label> -->

      <input type="radio" name="admission-previous-tab" id="admission-previous-2" />
      <label class="admission__subtab" for="admission-previous-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-previous-tab" id="admission-previous-3" />
      <label class="admission__subtab" for="admission-previous-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-previous-tab" id="admission-previous-4" />
      <label class="admission__subtab" for="admission-previous-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-previous-1">
      <div class="admission__wrap">
        <?php
        $groupTabPreviousAdmission = get_field('aba_vestibular_anterior');
        $contentPreviousAdmission = $groupTabPreviousAdmission['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentPreviousAdmission; ?>
        </div>
      </div>

      <form class="admission__form admission__form--small" name="admission__previous" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="AproveitaVestibular">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_vest_a(this);">Continuar</button>
        </div>
      </form>

      <div class="admission__area">
        <?php
        $btnPreviousAdmission = $groupTabPreviousAdmission['botao'];
        $btnPreviousAdmissionText = $btnPreviousAdmission['texto'];
        $btnPreviousAdmissionLink = $btnPreviousAdmission['link'];
        ?>
        <a href="<?php echo $btnPreviousAdmissionLink; ?>" class="admission__button">
          <?php echo $btnPreviousAdmissionText; ?>
        </a>

        <p class="admission__text">
          <br /><br />
          <b>Ficou com alguma dúvida? Entre em contato pelo (71) 3206-8000.</b>
        </p>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-previous-2">
      <?php
      $groupTabPreviousAdmission = get_field('aba_vestibular_anterior');
      $contentPreviousAdmission = $groupTabPreviousAdmission['matricula_vestibular_anterior'];
      ?>
      <div class="template-admission">
        <?php echo $contentPreviousAdmission; ?>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-previous-3">
      <?php
      $groupTabPreviousAdmission = get_field('aba_vestibular_anterior');
      $contentPreviousAdmission = $groupTabPreviousAdmission['proximos_passos_vestibular_anterior'];
      ?>
      <div class="template-admission">
        <?php echo $contentPreviousAdmission; ?>
      </div>
    </div>
    <div class="admission__content" data-tab-content="admission-previous-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabPreviousAdmission['editais_manuais_regulamentos'];
        $groupArchivesPreviousAdmission = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesPreviousAdmission) : ?>
          <?php foreach ($groupArchivesPreviousAdmission as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="admission__body" data-tab-content="reingresso">
    <div class="admission__subtabs" data-active-tab="admission-re-entry-1">
      <input type="radio" name="admission-re-entry-tab" id="admission-re-entry-1" checked />
      <label class="admission__subtab" for="admission-re-entry-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <!-- <input type="radio" name="admission-re-entry-tab" id="admission-re-entry-2" />
      <label class="admission__subtab" for="admission-re-entry-2">Resultado e<br class="mobile-only" />
        Matrícula</label> -->

      <input type="radio" name="admission-re-entry-tab" id="admission-re-entry-2" />
      <label class="admission__subtab" for="admission-re-entry-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-re-entry-tab" id="admission-re-entry-3" />
      <label class="admission__subtab" for="admission-re-entry-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-re-entry-tab" id="admission-re-entry-4" />
      <label class="admission__subtab" for="admission-re-entry-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-re-entry-1">
      <div class="admission__wrap">
        <?php
        $groupTabReingresso = get_field('aba_reingresso');
        $contentReingresso = $groupTabReingresso['conteudo'];
        ?>
        <div class="template-admission mt-1">
          <?php echo $contentReingresso; ?>
        </div>
      </div>
      <form class="admission__form admission__form--small" name="admission__reopenning" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Reingresso">

        <div class="form__input">
          <input id="fullname-ri" required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input id="name-ri" required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input id="lastname-ri" required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input id="email-ri" required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input id="cpf-ri" required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input id="phone-ri" required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select id="inscri-modal-ri" required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select id="inscri-campus-ri" required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select id="inscri-course-ri" required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select id="inscri-turn-ri" onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_ri()">Continuar</button>
        </div>
      </form>
      <!-- <form class="admission__form admission__form--small" name="admission__diplomados" action="https://web.unijorge.edu.br/ProcessoSeletivoSimplificado?tipo_ingresso=AproveitaVestibular" method="post">
        <p class="form__title">Faça aqui sua inscrição</p>

        <div class="form__input">
          <input type="text" placeholder="Nome" name="nome" required/>
        </div>

        <div class="form__input">
          <input type="email" placeholder="E-mail" name="email" required/>
        </div>

        <div class="form__input">
          <input type="text" placeholder="Celular" name="telefone" required/>
        </div>

        <div class="form__input">
          <input type="text" placeholder="CPF" name="cpf" required required/>
        </div>

        <div class="form__input">
          <select data-name="modalidade" name="modalidade">
          </select>
        </div>

        <div class="form__input">
          <select data-name="curso" required name="curso" required>
          </select>
        </div>
        <input type="hidden" value="AproveitaVestibular" name="tipo_ingresso">
        <input type="hidden" value="AproveitaVestibular" name="modalidade">
        <button class="admission__button">Continuar</button>
      </form> -->

      <!-- <p class="admission__title">Volte para UJ e continue investindo nos seus estudos.</p> -->
      <!-- <div class="admission__subtitle">
        RESULTADO
        <p class="admission__text">Em até 24h</p>
      </div> -->
      <!-- <p class="admission__text">
        Nunca é tarde para recomeçar. Aproveite que o período de solicitações para reingresso neste semestre está
        aberto. <br><br>

        Você pode retomar seus estudos por meio da matrícula on-line no site da UJ.

        <br /><br />
        Você pode retomar seus estudos por meio da matrícula on-line no site da UJ.
      </p>

      <p class="admission__text">Como se matricular:</p>

      <ul class="admission__list">
        <li>
          <p class="admission__text">
            <a href="https://www.unijorge.edu.br/resultado-e-matricula/editais-manuais-regulamentos/index.html"
              class="admission__link admission__link--simple">Clique aqui</a> e leia com atenção o
            regulamento;
          </p>
        </li>

        <li>
          <p class="admission__text">
            <a href="https://sistemas.unijorge.edu.br:8443/Reingresso/index.jsf"
              class="admission__link admission__link--simple">Clique aqui</a>, digite seu CPF e inicie seu processo de
            matrícula. A primeira etapa consiste na conferência e atualização dos dados pessoais;
            Preencha as informações referentes ao Responsável Financeiro (o responsável financeiro pode ser o próprio
            aluno);
          </p>
        </li>

        <li>
          <p class="admission__text">
            Preencha as informações referentes ao Responsável Financeiro (o responsável financeiro pode ser o próprio
            aluno);
          </p>
        </li>

        <li>
          <p class="admission__text">
            Selecione a opção Contrato, faça a leitura do documento e realize o aceite eletrônico ao final do arquivo
            (clique em "Concordo", ou seja: ‘’Li o contrato, estou ciente dos termos e aceito”, e, em seguida,
            selecionar ‘’Enviar’’);
          </p>
        </li>

        <li>
          <p class="admission__text">
            Imprima o boleto e efetue o pagamento. Após realização desta etapa sua matrícula será concluída.
          </p>
        </li>
      </ul>

      <p class="admission__text">
        <br />
        <b>Ficou com alguma dúvida? Entre em contato pelo (71) 3206-8000.</b>
      </p> -->
    </div>

    <div class="admission__content" data-tab-content="admission-re-entry-2">
      <?php
      $groupTabReingresso = get_field('aba_reingresso');
      $contentReingresso = $groupTabReingresso['matricula_reeingresso'];
      ?>
      <div class="template-admission mt-1">
        <?php echo $contentReingresso; ?>
      </div>
    </div>


    <div class="admission__content" data-tab-content="admission-re-entry-3">
      <?php
      $groupTabReingresso = get_field('aba_reingresso');
      $contentReingresso = $groupTabReingresso['proximos_reingresso'];
      ?>
      <div class="template-admission mt-1">
        <?php echo $contentReingresso; ?>
      </div>
    </div>
    
    <div class="admission__content" data-tab-content="admission-re-entry-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabReingresso['editais_manuais_regulamentos'];
        $groupArchivesReingresso = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesReingresso) : ?>
          <?php foreach ($groupArchivesReingresso as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>

  </div>

  <div class="admission__body" data-tab-content="segunda_licenciatura">
    <div class="admission__subtabs" data-active-tab="admission-second-lice-1">
      <input type="radio" name="admission-second-lice-tab" id="admission-second-lice-1" checked />
      <label class="admission__subtab" for="admission-second-lice-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>
      <!-- <input type="radio" name="admission-second-lice-tab" id="admission-second-lice-2" />
      <label class="admission__subtab" for="admission-second-lice-2">Resultado e<br class="mobile-only" />
        Matrícula</label> -->

      <input type="radio" name="admission-second-lice-tab" id="admission-second-lice-2" />
      <label class="admission__subtab" for="admission-second-lice-2">Matricula</label>
      <h4 style="display: none;">Matricula</h4>

      <input type="radio" name="admission-second-lice-tab" id="admission-second-lice-3" />
      <label class="admission__subtab" for="admission-second-lice-3">Próximos Passos</label>
      <h4 style="display: none;">Próximos Passos</h4>

      <input type="radio" name="admission-second-lice-tab" id="admission-second-lice-4" />
      <label class="admission__subtab" for="admission-second-lice-4">Editais, Manuais e<br /> Regulamentos</label>
      <h4 style="display: none;">Editais, Manuais e Regulamentos</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-second-lice-1">
      <div class="admission__wrap">
        <?php
        $groupTabPreviousAdmission = get_field('aba_segunda_licenciatura');
        $contentPreviousAdmission = $groupTabPreviousAdmission['conteudo'];
        ?>
        <div class="template-admission">
          <?php echo $contentPreviousAdmission; ?>
        </div>
      </div>

      <form class="admission__form admission__form--small" name="admission__segunda_licenciatura" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="SegundaLicenciatura">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select onchange="getUserIP()" required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div style="width: 100%;">
          <button class="admission__button" type="button" name="inscri-submit" disabled onclick="disparo_sl();">Continuar</button>
        </div>
      </form>

      <div class="admission__area">
        <?php
        $btnPreviousAdmission = $groupTabPreviousAdmission['botao'];
        $btnPreviousAdmissionText = $btnPreviousAdmission['texto'];
        $btnPreviousAdmissionLink = $btnPreviousAdmission['link'];
        ?>
        <a href="<?php echo $btnPreviousAdmissionLink; ?>" class="admission__button">
          <?php echo $btnPreviousAdmissionText; ?>
        </a>

        <p class="admission__text">
          <br /><br />
          <b>Ficou com alguma dúvida? Entre em contato pelo (71) 3206-8000.</b>
        </p>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-second-lice-2">
      <?php
      $groupTabPreviousAdmission = get_field('aba_segunda_licenciatura');
      $contentPreviousAdmission = $groupTabPreviousAdmission['matricula_segunda'];
      ?>
      <div class="template-admission">
        <?php echo $contentPreviousAdmission; ?>
      </div>
    </div>


    <div class="admission__content" data-tab-content="admission-second-lice-3">
      <?php
      $groupTabPreviousAdmission = get_field('aba_segunda_licenciatura');
      $contentPreviousAdmission = $groupTabPreviousAdmission['proximos_passos_segunda_'];
      ?>
      <div class="template-admission">
        <?php echo $contentPreviousAdmission; ?>
      </div>
    </div>
    <div class="admission__content" data-tab-content="admission-second-lice-4">
      <div class="admission__accordion">
        <?php
        $groupNoticesManualsRegulations = $groupTabPreviousAdmission['editais_manuais_regulamentos'];
        $groupArchivesPreviousAdmission = $groupNoticesManualsRegulations['grupo_de_arquivos'];
        ?>
        <?php if ($groupArchivesPreviousAdmission) : ?>
          <?php foreach ($groupArchivesPreviousAdmission as $archiveItemGroup) : ?>
            <?php
            $titleGroupArchive = $archiveItemGroup['titulo_do_grupo'];
            $archives = $archiveItemGroup['arquivos'];
            ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $titleGroupArchive; ?></p>
              <h4 style="display: none;"><?php echo $titleGroupArchive; ?></h4>

              <div class="accordion__content">
                <?php if ($archives) : ?>
                  <?php foreach ($archives as $archiveItem) : ?>
                    <?php
                    $titleArchive = $archiveItem['titulo'];
                    $nameArchive = $archiveItem['nome_do_arquivo'];
                    $archiveUrl = $archiveItem['arquivo']['url'];
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      $archiveUrl = wp_get_attachment_url($archiveItem['arquivo']);
                    }
                    if ($archiveUrl === null || trim($archiveUrl) === '') {
                      continue;
                    }
                    ?>
                    <p class="accordion__text"><?php echo $titleArchive; ?></p>
                    <a target="_blank"
                      href="<?php echo $archiveUrl; ?>"
                      class="admission__link"><?php echo $nameArchive; ?></a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- NOVO: aba Pós-graduação -->
  <div class="admission__body" data-tab-content="pos-graduacao">
    <div class="admission__subtabs" data-active-tab="admission-pos-1">
      <input type="radio" name="admission-pos-tab" id="admission-pos-1" checked />
      <label class="admission__subtab" for="admission-pos-1">Inscreva-se</label>
      <h4 style="display: none;">Inscreva-se</h4>

      <input type="radio" name="admission-pos-tab" id="admission-pos-2" />
      <label class="admission__subtab" for="admission-pos-2">Matrícula</label>
      <h4 style="display: none;">Matrícula</h4>
    </div>

    <div class="admission__content" data-tab-content="admission-pos-1">
      <div class="admission__wrap">
        <div class="template-admission">

          Se você já possui um diploma de graduação e quer avançar na sua carreira com uma pós-graduação on-line na UNIJORGE, temos um processo fácil e ágil para você começar seus estudos.<br><br>

          Na plataforma de inscrição, preencha as informações básicas e selecione a área de interesse Informe o CEP, rua, número, complemento, bairro, cidade e estado.<br><br>

          Escolha a melhor opção para o seu perfil, com parcelas mensais fixas. Leia e aceite eletronicamente o contrato. <br>

          Efetue o pagamento da 1ª mensalidade, via Pix ou cartão de crédito Aguarde o recebimento por e-mail do seu acesso ao conteúdo do curso. Garanta agora mesmo sua vaga e comece sua pós com flexibilidade.

          <a href="https://app.unijorge.edu.br/inscricao-pos" target="_blank" id="" style="display:block;color:#fff;" class="botao-graduacao">Inscrição <span class="seta" style="color:#fff">▶</span></a>

        </div>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-pos-2">
      <div class="admission__wrap">
        <div class="template-admission">

          Se você já foi deu início à sua inscrição, conclua sua matrícula.<br><br>

          Para concluir sua matrícula, é simples:<br><br>

          1. Entre na plataforma de inscrição, clicando <a href="https://app.unijorge.edu.br/inscricao-pos/minhasinscricoes/buscar" target="_blank">aqui.</a><br>
          2. Busque sua inscrição com seu CPF ou e-mail.<br>
          3. Confirme a leitura e aceite o contrato, que contém os detalhes e condições do curso, antes de finalizar a compra.<br>
          4. Selecione entre Pix ou cartão de crédito para realizar o pagamento da primeira mensalidade.<br><br>

          Pronto! Você estará matriculado e, no primeiro dia de aula, por e-mail, receberá seu acesso com a liberação automática ao conteúdo.<br><br>

          Se você já foi deu início à sua inscrição, conclua sua matrícula.<br><br>

          Para concluir sua matrícula, é simples:<br><br>

          1. Entre na plataforma de inscrição, clicando aqui.<br>
          2. Busque sua inscrição com seu CPF ou e-mail.<br>
          3. Confirme a leitura e aceite o contrato, que contém os detalhes e condições do curso, antes de finalizar a compra.<br>
          4. Selecione entre Pix ou cartão de crédito para realizar o pagamento da primeira mensalidade.<br><br>

          Pronto! Você estará matriculado e, no primeiro dia de aula, por e-mail, receberá seu acesso com a liberação automática ao conteúdo.

        </div>
      </div>
    </div>
  </div>

  <!--
  <div class="modal-declaracao" id="enem-declaracao">
    <div class="box-modal">
      <div class="header-modal">
        <a class="header-modal__close"></a>
      </div>

      <div class="modal-infos">
        <h2 class="modal-infos__title">Você pode usar o seu Enem na UJ</h2>
        <p class="modal-infos__subtitle">Antes de começar, é importante você confirmar que:</p>

        <ul class="modal-infos__list">
          <li class="modal-infos__item">Tirou nota igual ou acima de 300 pontos.</li>
          <li class="modal-infos__item">Está ciente de que são válidas somente as notas a partir de 2010.</li>
        </ul>

        <form class="modal-infos__forms">
          <input type="checkbox" class="modal-infos__input" id="modal_declaracao" required>
          <label for="modal_declaracao" class="modal-infos__paragraph-input">Declaro que as informações acima são
            verdadeiras.</label>
          <p class="modal-infos__paragraph-erro">* Marque a opção para prosseguir!</p>
        </form>

        <button class="modal__btn" id="btn-concordo" form="enem-form">Concordo</button>
        <a href="#" class="modal__btn" rel="modal:close" id="btn-discordo">Não concordo</a>

      </div>

    </div>
  </div>
  -->

</section>