<?php
global $isTestEnvironment;
$lyceymURL = $isTestEnvironment ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro"
?>



<script>
    function disparo_princ() {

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

    function disparo_footer() {

        //rodapé uj
        if ($('body > section.section-duvidas > div > div.section-duvidas__form > form > div > div:nth-child(5) > select option:selected').val() == '' || $('body > section.section-duvidas > div > div.section-duvidas__form > form > div > div:nth-child(5) > select option:selected').val() == 'undefined' || $('body > section.section-duvidas > div > div.section-duvidas__form > form > div > div:nth-child(6) > select option:selected').val() == '' || $('body > section.section-duvidas > div > div.section-duvidas__form > form > div > div:nth-child(6) > select option:selected').val() == 'undefined') {
            alert("Por favor preencha os dados corretamente!");
        } else {

            //REUNE DADOS
            url_string = window.location.href;
            url = new URL(url_string);

            var modal = $('body > section.section-duvidas > div > div.section-duvidas__form > form > div.form-duvidas > div:nth-child(5) > span > span.selection > span').text().substring(1);
            var tipo = 'grad';

            var nomeCursoV = $('body > section.section-duvidas > div > div.section-duvidas__form > form > div.form-duvidas > div:nth-child(6) > span > span.selection > span').text().substring(1);
            var curso =
                $('body > b > b > section.section-duvidas > div > div.section-duvidas__form > form > div > div:nth-child(6) > select option').filter(function() {
                    return $(this).html() == nomeCursoV;
                }).val() +
                '#' +
                nomeCursoV;

            var campus = '';

            var turno = '';

            var nome = $('body > b > b > section.section-duvidas > div > div.section-duvidas__form > form > div > input[type=text]:nth-child(1)').val();
            var sobrenome = ".";
            var cpf = $('body > b > b > section.section-duvidas > div > div.section-duvidas__form > form > div > input[type=text]:nth-child(4)').val();
            var email = $('body > b > b > section.section-duvidas > div > div.section-duvidas__form > form > div > input[type=email]:nth-child(2)').val();
            var cel = $('body > b > b > section.section-duvidas > div > div.section-duvidas__form > form > div > input[type=text]:nth-child(3)').val();

            var landingSource = url.searchParams.get("utm_source");
            var landingMedium = url.searchParams.get("utm_medium");
            var landingTerm = url.searchParams.get("utm_term");
            var landingContent = url.searchParams.get("utm_content");
            var landingIP = url.searchParams.get("utm_campaign");
            var forma_contato = $('#info-contact-crm').val();

            //NAO UTILIZADAS
            var turno = '';
            var forma = '';
            var campanha = '';
            var origem = '';

            //DISPAROS

            if (modal != '' && modal != 'Modalidade' && cel != '') {

                function getCookie(name) {
                    var value = `; ${document.cookie}`;
                    var parts = value.split(`; ${name}=`);
                    if (parts.length === 2) return parts.pop().split(";").shift();
                }
                var hutk = getCookie("hubspotutk");

                var dadosHub = +'999=' + "999" +
                    '&landing=' + "UJ | Site | Rodape" +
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
                    '&nome=' + nome +
                    '&email=' + email +
                    '&cpf=' + cpf +
                    '&celular=' + cel +
                    '&empresa=' + "." +
                    '&hutk=' + hutk +
                    '&url_request=' + encodeURIComponent(window.location.href) +
                    "&forma_contato=" + forma_contato +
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

                // BANCO INTERNO
                var dadosInternos = +'999=' + "999" +
                    '&landing=' + "UJ | Site | Rodape" +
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
                    "&forma_contato=" + forma_contato +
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
    }

    function disparo_princ() {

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




    function disparo_aba1() {

        //REUNE DADOS
        url_string = window.location.href;
        url = new URL(url_string);

        var forma = $('#form-subscription-convenants > div:nth-child(8) > span > span.selection > span > span.select2-selection__rendered').html();
        var modal = $('#form-subscription-convenants > div:nth-child(9) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';

        var nomeCursoV = $('#form-subscription-convenants > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('#form-subscription-convenants > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var campusV = $('#form-subscription-convenants > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('#form-subscription-convenants > div:nth-child(10) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        var turno = $('#form-subscription-convenants > div.form__select > span > span.selection > span > span.select2-selection__rendered').html();

        var nome = $('#form-subscription-convenants > div:nth-child(4) > input[type=text]').val();
        var sobrenome = ".";
        var cpf = $('#form-subscription-convenants > div:nth-child(6) > input[type=text]').val();
        var email = $('#form-subscription-convenants > div:nth-child(5) > input[type=email]').val();
        var cel = $('#form-subscription-convenants > div:nth-child(7) > input.info-phone-full').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        var campanha = '';
        var origem = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {

            hutk = getCookie("hubspotutk");

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UJ | Site | Simulador B2B | Aba 1" +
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
                '&nome=' + nome +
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

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UJ | Site | Simulador B2B | Aba 1" +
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

<div id="inscricao" class="modal modal--inscricao">
    <p class="modal__title">Faça aqui sua<br class="mobile-only" /> inscrição</p>

    <!-- form class="modal__form" name="inscri" id="inscri-header" method="POST" action="<?php echo $lyceymURL; ?>" -->
    <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="https://sis.lyceum.com.br/processo-seletivo/cadastro">
        <input type="hidden" id="et" name="et" value="5">
        <input type="hidden" id="codOferta" name="codOferta" value="">

        <div class="modal__input">
            <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome" />
            <input required type="text" name="NOME" placeholder="Nome" />
        </div>

        <div class="modal__input">
            <input required type="text" name="SOBRENOME" placeholder="Sobrenome" />
        </div>

        <div class="modal__input">
            <input required type="email" name="E_MAIL" placeholder="E-mail" />
        </div>

        <div class="modal__input">
            <input required type="hidden" name="DDD_FONE_CELULAR" />
            <input required type="hidden" name="FONE_CELULAR" />
            <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" />
        </div>

        <div class="modal__input">
            <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="modal__input">
            <select required id="inscri-entrance" name="ingresso">
                <?php include 'get-entrance.php'; ?>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-modality" name="modalidade" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-campus" name="campus" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select onchange="getUserIP()" required id="inscri-course" name="curso" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-turn" name="turno" disabled="disabled">
                <option></option>
            </select>
        </div>
        <div class="modal__checkbox" id="modal_checkbox_out_f" style="display: inline-flex;">
            <input class="termos-checkbox" name="terms" required="required" type="checkbox" id="termos-checkbox-footer" style="margin-right:5px;height:20px;width:20px;padding:5px;appearance:auto;" checked="checked">
            <label style="color:#fff;" for="termos-checkbox-footer" class="text-checkbox">
                Li e aceito os <a class="text-checkbox__link" href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UJ.</label>
        </div>

        <div class="modal__buttons">
            <a href="#" rel="modal:close" class="modal__back">Voltar</a>
            <button class="btn btn--blue" type="button" name="inscri-submit-before" id="inscri-submit-before" disabled>Continuar Inscrição</button>
            <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" onclick="disparo_princ();" style="display: none;">Continuar Inscrição</button>
        </div>
    </form>
    <script>
        var buttonBefore = document.querySelector('#inscri-submit-before');
        buttonBefore.addEventListener('click', function(e) {
            var form = document.querySelector('#inscri-header');
            var entrance = form['10'].value;
            var modality = form['11'].value;
            var campus = form['12'].value;
            var course = form['13'].value;
            var turn = form['14'].value;
            if (entrance === '' || entrance === ' ' || entrance === 'undefined' || modality === '' || modality === ' ' || modality === 'undefined' || campus === '' || campus === ' ' || campus === 'undefined' || course === '' || course === ' ' || course === 'undefined' || turn === '' || turn === ' ' || turn === 'undefined') {
                alert('Favor preencher todos os dados corretamente.');
            } else {
                checkFields();
            }
        });

        function checkFields() {
            document.getElementById("inscri-submit").click();
        }
    </script>

</div>

<div id="informacoes" class="modal modal--informacoes form-duvidas">
    <h3 class="modal__title">Tem dúvidas ou precisa de ajuda?</h3>
    <form class="form form-group" method="post" id="form-solicite" name="form-solicite">
        <div class="modal__input">
            <!-- CAMPOS DE TEXTO -->
            <input type="text" name="nomeSolicite" class="form-control campo-obrigatorio" id="nomeSolicite" placeholder="Nome Completo">
        </div>
        <div class="modal__input">
            <input type="email" name="emailSolicite" class="form-control campo-obrigatorio" id="emailSolicite" placeholder="E-mail">
        </div>
        <div class="modal__input">
            <input type="tel" maxlength="15" name="celularSolicite" class="form-control campo-obrigatorio" id="celularSolicite" placeholder="Celular">
        </div>
        <div class="modal__input">
            <input type="text" name="cpfSolicite" class="form-control campo-obrigatorio" id="cpfSolicite" placeholder="CPF">
        </div>
        <div class="modal__input">
            <!-- SELECTS BLOQUEADOS -->
            <select class="form-control" name="tipoSolicite" id="tipoSolicite" disabled>
                <option value="">Tipo de Curso</option>
            </select>
        </div>
        <div class="modal__input">
            <select class="form-control" name="modalSolicite" id="modalSolicite" disabled>
                <option value="MIX">Modalidade</option>
            </select>
        </div>
        <div class="modal__input">
            <select class="form-control" name="campusSolicite" id="campusSolicite" disabled>
                <option value="">Campus</option>
            </select>
        </div>
        <div class="modal__input">
            <select class="form-control" name="cursoSolicite" id="cursoSolicite" disabled>
                <option value="">Curso de Interesse</option>
            </select>
        </div>
        <div class="modal__input">
            <div class="select">
            <select required id="info-contact-crm-sol" name="forma_contato">
                <option selected disabled value="">Preferência de Contato</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="email">E-mail</option>
                <option value="telefone">Telefone</option>
                <option value="qualquer">Qualquer</option>
            </select>
            </div>
        </div>
        <div class="liAceito">
            <input type="checkbox" id="termos_aceiteSolicite" class="form-checkbox">
            <label for="termos_aceiteSolicite" class="simulador-texto-2">
                Li e aceito os <a class="form-termos-link" target="_blank"
                href="https://www.unijorge.edu.br/politica-de-privacidade/">termos de uso e política de dados</a>.
            </label>
        </div>
        <div class="liAceito">
            <button type="button" class="section-duvidas__btn btn btn--newBlue" id="finalizarBTNSolicite" onclick="disparoHubSolicite()" disabled>Solicitar informação</button>
        </div>
        <div class="liAceito">
            <p id="feedbackSolicite" class="section-duvidas__message section-duvidas__message--success success-modal" style="padding-top: 15px;">Seu cadastro foi realizado com sucesso. Em breve entraremos em contato.</p>
        </div>
        <?php
        $solicite_js_path = get_template_directory() . '/dist/js/solicite.js';
        $solicite_js_version = file_exists($solicite_js_path) ? filemtime($solicite_js_path) : wp_get_theme()->get('Version');
        ?>
        <script src="<?php echo esc_url( add_query_arg('ver', $solicite_js_version, get_template_directory_uri() . '/dist/js/solicite.js') ); ?>"></script>
    </form>
</div>
<style>
  #feedbackSolicite {
    display: none;
  }

  .solicite-form {
    background-color: #014c84;
  }

  .form-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }

  .form-solicite {
    display: block;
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

  select#info-contact-crm-sol {
    min-height: 40px;
  }

  button#finalizarBTNSolicite {
    display: flex;
    align-items: center;
    margin-top: 0
  }

  #feedbackSolicite {
    display: none;
    margin-top: 10px !important;
  }

  .btn--newBlue:after, .btn--white-2:after {
    top: 7px;
  }
</style>

<div id="programa" class="modal modal--programa">
    <div class="modal__wrapper">
        <p class="modal__title">Lorem ipsum<br /> dolor sit amet</p>
        <p class="modal__subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit,<br class="desktop-only" /> sed
            do eiusmod tempor incididunt ut labore et dolore.</p>

        <form class="modal__form">
            <div class="modal__input">
                <input required type="text" name="nome" placeholder="Nome" />
            </div>

            <div class="modal__input">
                <input required type="text" name="email" placeholder="E-mail" />
            </div>

            <div class="modal__input">
                <select required>
                    <option value="">Área de interesse</option>
                </select>
            </div>
        </form>

        <div class="modal__buttons">
            <a href="#" rel="modal:close" class="modal__back">Voltar</a>
            <a href="#" class="btn btn--pink">Receber programa</a>
        </div>
    </div>
</div>

<div id="documentos" class="modal modal--documentos">
    <div class="modal__wrapper">
        <p class="modal__title">documentos necessários</p>

        <?php include 'course-documents.php'; ?>
    </div>
</div>

<script defer type="text/javascript" id="hs-script-loader" src="//js.hs-scripts.com/23345940.js?businessUnitId=711252"></script>
<script>
    function disparo_solicite() {
        //solicitar informações uj
        if ($('#modal-info > div:nth-child(5) > select option:selected').val() == '' || $('#modal-info > div:nth-child(5) > select option:selected').val() == 'undefined' || $('#modal-info > div:nth-child(6) > select option:selected').val() == '' || $('#modal-info > div:nth-child(6) > select option:selected').val() == 'undefined' || $('#modal-info > div:nth-child(6) > select option:selected').val() == 'Curso') {
            alert("Por favor preencha os dados corretamente!");
        } else {
            //REUNE DADOS
            url_string = window.location.href;
            url = new URL(url_string);

            var forma = "ENEM";

            var modal = $('#modal-info > div:nth-child(5) > select option:selected').text();
            var tipo = "grad";
            if (modal === "Pós Graduação EAD") {
                tipo = "POSEAD_PD";
                modal = "virtual";
            }
            console.log(tipo);

            var nomeCursoV = $('#modal-info > div:nth-child(6) > select option:selected').val() + "#";
            var curso = nomeCursoV + $('#modal-info > div:nth-child(6) > select option:selected').text();
            var campus = '';


            var nome = $('#info-name-sol').val();
            var sobrenome = "";
            var cpf = $('#info-cpf-sol').val();
            var email = $('#email').val();
            var cel = $('#info-doubt-phone').val();

            var landingSource = url.searchParams.get("utm_source");
            var landingMedium = url.searchParams.get("utm_medium");
            var landingTerm = url.searchParams.get("utm_term");
            var landingContent = url.searchParams.get("utm_content");
            var landingIP = url.searchParams.get("utm_campaign");
            var forma_contato = $('#info-contact-crm-sol').val();

            var campanha = '';
            var origem = '';
            var turno = '';

            //DISPAROS

            if (modal != '' && modal != 'Modalidade' && cel != '') {

                var hutk = "";

                // Atribuir a forma de ingresso com base no tipo de curso selecionado
                if (tipo === 'POSEAD_PD') {
                    forma = 'PD'; // Portador de Diploma
                } else {
                    forma = 'ENEM'; // Forma de ingresso = Graduação
                }

                //GA
                dataLayer.push({
                    "event": "DATA_SEND",
                    "modalidad": modal,
                    "programa": curso,
                    "type": tipo,
                    "ingresso": "Site_Solicite"
                });

                var dadosHub = +'999=' + "999" +
                    '&landing=' + "UJ | Site | Botao Solicite Informacoes" +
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
                    '&nome=' + nome +
                    '&email=' + email +
                    '&cpf=' + cpf +
                    '&celular=' + cel +
                    '&empresa=' + "." +
                    '&hutk=' + hutk +
                    '&url_request=' + encodeURIComponent(window.location.href) +
                    "&forma_contato=" + forma_contato +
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
                    '&landing=' + "UJ | Site | Botao Solicite Informacoes" +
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
                    "&forma_contato=" + forma_contato +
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
                console.log('a função roda');
                $('p.section-duvidas__message.section-duvidas__message--success.success-modal').css('display', 'block');
            }
        }
    }
</script>
