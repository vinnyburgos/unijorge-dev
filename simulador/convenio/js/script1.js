$(document).ready(function () {
  // BASES
  var json_base = WPURLS.urlTheme + "/simulador/convenio/base/tabela.php";
  var json_consulta = WPURLS.urlTheme + "/simulador/convenio/base/consulta.php";
  console.log(json_base);
  // JAVASCRIPT DE CONTEÚDO
  $("#turno").change(function () {
    var modal = $('#modal').val();
    var tipo = $('#tipo').val();
    var turno = $('#turno').val();
    var campus = $('#campus').val();
    // console.log(modal + " " + tipo + " " + turno + " " + campus);
    if (tipo == tipo) {
      $.getJSON(json_base, {
        turno: turno,
        modal: modal,
        tipo: tipo,
        campus: campus
      }, function (j) {
        //console.log(objCurso);
        var objCurso = j;
        var options = "<option value=''>" + $('#curso').children('option:first-child').text() + "</option>";
        $.each(objCurso, function (i, e) {
          options += '<option value="' + e.idsistema + ";" + e.curso + ";" + e.tipoOp + ";" + e.id + '">' + e.curso + '</option>';
        });
        $('#curso').html(options);
      });
    }
  });

  // DESCUBRA
  $("#descubra").click(function () {
    if( $('#campus option:selected').val() == 'Campus' || $('#campus option:selected').val() == '' || $('#campus option:selected').val() == 'undefined' || $('#curso option:selected').val() == 'Curso' || $('#curso option:selected').val() == '' || $('#curso option:selected').val() == 'undefined' ||  $('#modal option:selected').val() == '' || $('#modal option:selected').val() == 'undefined' || $('#forma option:selected').val() == '' || $('#forma option:selected').val() == 'undefined' || $('#tipo option:selected').val() == '' || $('#tipo option:selected').val() == 'undefined' || $('#turno option:selected').val() == '' || $('#turno option:selected').val() == 'undefined'){ 
      alert("Favor preencher todos os dados corretamente.");
    }else {
    //$('html,body').animate({
    //  scrollTop: 0
    //}, 'slow');
    var larguraTela = window.innerWidth;
    // console.log(larguraTela);
    // mudando banner
    if (larguraTela <= 768) {
      /*$(".banner").css("background-image", "url(img/banner_mobile.jpg)");*/
    } else {
      // $(".banner").css("background-image", "url(img/banner2.jpg)");
    }
    // validadores
    var cpfvalido = $("#cpf").hasClass('valid');
    var celvalido = $("#celular").hasClass('valid');
    var emailvalido = $("#email").hasClass('valid');
    var nomeValido = $("#nome").hasClass('valid');
    if (cpfvalido == true && celvalido == true && emailvalido == true && nomeValido == true && $('#empresa').val() != '') {
      // DADOS VESTIBULAR
      var curso = $('#curso').val();
      var modal = $('#modal').val();
      var tipo = $('#tipo').val();
      var splitCurso = curso.split(";");
      var idCRM = splitCurso[0];
      idCRM = idCRM.replace('_', '.');

      var nomeCurso = splitCurso[1];
      var tipoOp = splitCurso[2];
      var idCurso = splitCurso[3];

      /*
      
                  if (tipo == "grad") {
                      if (modal == "presencial") {
                          idCRM = "01." + idCRM;
                      } else if (modal == "virtual") {
                          idCRM = "03." + idCRM;
                      } else if (modal == "Semipresencial") {
                          idCRM = "01." + idCRM;
                      }
                  } else if (tipo == "pos") {
                      if (modal == "presencial") {
                          idCRM = "02." + idCRM;
                      } else if (modal == "virtual") {
                          idCRM = "07." + idCRM;
                      }
                  }
      */


      //console.log("idCRM: " + idCRM + " Nome: " + nomeCurso + " Tipo: " + tipoOp + " IdCurso: " + idCurso);


      var campus = $('#campus').val();
      var forma = $('#forma').val();
      var campanha = $('#campanha').val();
      var tipoCampanha = $('#tipoCampanha').val();
      var turno = $('#turno').val();
      var origem = $('#origem').val();
      // DADOS LEADS
      var nome = $('#nome').val();
      var cpf = $('#cpf').val();
      var email = $("#email").val();
      var cel = $('#celular').val();
      var empresa = $('#empresa option:selected').text();
        var forma_contato = $('#info-contact-crm-b2b').val();
        if (!forma_contato) {
          $('#info-contact-crm-b2b').focus();
          alert('Selecione sua preferência de contato.');
          return;
        }
      
      // dados analitycs

      var userIP = $('#userIP').val();
      //INFO DE enem
      if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {
        fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>";
      } else if (modal == "virtual" && forma == "EN") {
        fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>";
      } else {
        fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>";
      }
      // if (tipo == "grad" && forma == "UOV" && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {
      //     fraseEnem = "<p>Isenção total da segunda cota da semestralidade; válida apenas para matrículas nesta semana. Consulte as datas de vencimento das parcelas do semestre pelo chat do nosso site ou por um destes e-mails:admissaocabofrio@uva.br,admissaotijuca@uva.br,  admissaobarra@uva.br. Atenção: o desconto será válido apenas para o curso, o campus e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6.</p>";
      // }else if(modal == "virtual" && forma=="EN"){
      //   fraseEnem = "<p>Desconto válido somente para CR igual ou superior a 6, curso, campus,turno e forma de ingresso escolhidos, e para matrículas realizadas até a próxima semana.</p><p class='bold'>* Nota do ENEM mínima de 350 pts.</p>";
      // } else {
      //   fraseEnem = "<p>Desconto válido somente para CR igual ou superior a 6, curso, campus, turno e forma de ingresso escolhidos, e para matrículas realizadas até a próxima semana. Consulte as datas de vencimento das parcelas do semestre pelo chat do nosso site ou por um destes e-mails: admissaocabofrio@uva.br, admissaotijuca@uva.br, admissaobarra@uva.br</p>";
      // }
      // CONDIÇÃO QUE VERIFICA SE OS CAMPOS ESTÃO VAZIOS


      /* HERE 02/08/2021 */
      if (nome != "" && cpf != "" && email != "" & cel != "" && idCurso && forma != "" && campus) {

        $("#simulador-simule").hide(5);
        $("#resultado").show(5);

        // condicion para cambio de estilos segun pregrado y presencial
        /*$("section.banner").removeClass('grado-presencial grado-distancia posgrado');
        if (tipo == "grad" && modal == "presencial") {

            $("section.banner").addClass('grado-presencial');
            $("img.image_dynamic").hide();
            $("img#campanhaBanner-grad-pres").show();
            $("img.campanhaLogo").attr("src","img/logoUVA-grad-pres.png");

        }*/

        // condicion para cambio de estilos segun pregrado y distancia
        /*if (tipo == "grad" && modal == "virtual") {

            $("section.banner").addClass('grado-distancia');
            $("img.image_dynamic").hide();
            $("img#campanhaBanner-grad-virtual").show();
            $("img.campanhaLogo").attr("src","img/logoUVA-grad-dist.png");

        }*/

        // condicion para cambio de estilos segun pregrado y distancia
        /*if (tipo == "pos") {

            $("section.banner").addClass('posgrado');
            $("img.image_dynamic").hide();
            $("img.campanhaLogo").hide();

        }*/

        // ENVIAR DATA-SEND
        enviarAnalytics(modal, nomeCurso, tipo, forma);
        // SALVANDO DADOS VIA POST COM AJAX
        // var dados = 'campanha=' + campanha + '&landingSource=' + landingSource + '&landingMedium=' + landingMedium + '&landingTerm=' + landingTerm + '&landingContent=' + landingContent + '&landingIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&tipoOp=' + tipoOp + '&turno=' + turno + '&campus=' + campus + '&curso=' + idCRM + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel +'';
        var dados = 'campanha=' + campanha + '&landingSource=' + landingSource + '&landingMedium=' + landingMedium + '&landingTerm=' + landingTerm + '&landingContent=' + landingContent + '&landingIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&tipoOp=' + tipoOp + '&turno=' + turno + '&campus=' + campus + '&curso=' + idCRM + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '&empresa=' + empresa + '';
        console.log(dados);
        // SALVANDO DADOS VIA AJAX
        $.ajax({
          type: "POST",
          url: WPURLS.urlTheme + "/simulador/tradicional/control/controlLeads.php",
          data: dados
        });

        function getCookie(name) {
          var value = `; ${document.cookie}`;
          var parts = value.split(`; ${name}=`);
          if (parts.length === 2) return parts.pop().split(";").shift();
        }
        var hutk = getCookie("hubspotutk");
        var urlParams = new URLSearchParams(window.location.search);

        var landingSource = urlParams.get("utm_source");
        var landingMedium = urlParams.get("utm_medium");
        var landingTerm = urlParams.get("utm_term");
        var landingContent = urlParams.get("utm_content");
        var landingIP = urlParams.get("utm_campaign");
        var consultorParam = urlParams.get("consultor");
        var consultor = consultorParam ? " | Consultor: " + consultorParam : "";
        
        var dadosHub =
          + '999=' + "999"
          + '&landing=' + "UJ | Site | Simulador B2B" + consultor
          + '&ies=' + "UJ"
          + '&campanha=' + campanha
          + '&utmSource=' + landingSource
          + '&utmMedium=' + landingMedium
          + '&utmTerm=' + landingTerm
          + '&utmContent=' + landingContent
          + '&utmIP=' + landingIP
          + '&tipo=' + tipo
          + '&modal=' + modal
          + '&turno=' + $('#turno option:selected').html()
          + '&campus=' + $('#campus option:selected').val() +'#'+ $('#campus option:selected').html()
          + '&curso=' + idCRM + '#' +  $('#curso option:selected').html()
          + '&origem=' + origem
          + '&forma=' + forma
          + '&nome=' + nome
          + '&email=' + email
          + '&cpf=' + cpf
          + '&celular=' + cel
          + '&empresa=' + empresa
          + '&hutk=' + hutk
          + '&url_request=' + encodeURIComponent(window.location.href)
          + "&forma_contato=" + encodeURIComponent(forma_contato)
        +'';
        
        // SALVANDO DADOS HUBSPOT
        $.ajax({
          type: "POST",
          async: false,
          url: "https://recursoslab.com/API/Hubspot/contact.php",
          data: dadosHub
        });

        //META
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
      var dadosInternos =
      + '999=' + "999"
      + '&landing=' + "UJ | Site | Simulador B2B" + consultor
      + '&ies=' + "UJ"
      + '&utmSource=' + landingSource
      + '&utmMedium=' + landingMedium
      + '&utmTerm=' + landingTerm
      + '&utmContent=' + landingContent
      + '&utmIP=' + landingIP
      + '&tipo=' + tipo
      + '&modal=' + modal 
      + '&turno=' + $('#turno option:selected').html()
      + '&campus=' + $('#campus option:selected').val() +'#'+ $('#campus option:selected').html()
      + '&curso=' + idCRM + '#' +  $('#curso option:selected').html()
      + '&forma=' + forma
      + '&nome=' + nome
      + '&email=' + email
      + '&cpf=' + cpf
      + '&celular=' + cel
      + '&empresa=' + empresa
      + '&url=' + encodeURIComponent(window.location.href)
      + "&forma_contato=" + encodeURIComponent(forma_contato)
  +'';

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


      } else {
        alert("Favor preencher todos os campos corretamente.");
      }

      // LINK PARA O FORMULÁRIO PEDRO
      // var formpath = "http://www5.uva.br/Captacao/";
      // homologacao
      // var formpath = "http://dsrvwww4/captacao/";
      // var path;
      // var path2 = "";
      // var semestre;
      // var codFaculdade;
      // if (tipo == "grad") {
      //   if (modal == "presencial") {
      //     semestre = "2018/2";
      //     codFaculdade = "18";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "Inscricao/";
      //     } else if (forma == "TE") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "Enem/";
      //     }
      //   } else if (modal == "virtual") {
      //     semestre = "2018/2";
      //     codFaculdade = "0";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "InscricaoEad/";
      //     } else if (forma == "TE") {
      //       path = "TransferenciaEAD/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "TransferenciaEAD/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "EnemEad/";
      //     }
      //   } else if (modal == "Semipresencial") {
      //     semestre = "2018/1";
      //     codFaculdade = "19";
      //     if (forma == "PA" || forma == "UOV") {
      //       path = "Inscricao/";
      //     } else if (forma == "TE") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=T"
      //     } else if (forma == "PD") {
      //       path = "Transferencia/"
      //       path2 = "&Transferencia=P"
      //     } else if (forma == "EN") {
      //       path = "Enem/";
      //     }
      //   }
      // } else if (tipo == "pos") {
      //   semestre = "2018/0";
      //   if (modal == "presencial") {
      //     path = "posgraduacao/";
      //   } else if (modal == "virtual") {
      //     path = "posgraduacaoead/";
      //     path2 = "&tipoPos=Nacional";
      //   }
      // }
      // Nuevo link para formulario
      //var formpath = "https://www.uva.br/inscricao/";
      var formpath = "https://web.unijorge.edu.br/ProcessoSeletivoSimplificado?tipo_ingresso=";
      var pathComplemento;
      var link2;
      forma = $('#forma').val();
      if (tipo == "grad") {
        if (forma == "UOV" || forma == "UOV_O") {
          pathComplemento = "Vestibular";
        } if (forma == "UOV_O") {
          pathComplemento = "Vestibular";
        } else if (forma == "TE") {
          pathComplemento = "TransfExterna";
        } else if (forma == "PD") {
          pathComplemento = "Outros";
        } else if (forma == "EN") {
          pathComplemento = "ENEM";
        }
      } else if (tipo == "pos") {
        pathComplemento = "SelecaoPos";
      }
      if (modal == modal) {
        $.getJSON(json_consulta, {
          idCurso: idCurso
        }, function (j) {
          var objConsulta = j;
          var formaIngresso = $("#forma").val();
          formaIngresso = nomeForma(formaIngresso);

          
          
          var valoresDesconto = "valor" + formaIngresso;
          if( formaIngresso == 'SL' ){
            valoresDesconto = "valorportador";
          }

          var resultado = "<div'>" + $('#desconto').children('option:first-child').text() + "</div>";
          var link;
          $.each(objConsulta, function (i, e) {
            // PEGANDO O ID UNIVERSUS NA BASE
            var idCurso = e['idsistema'];
            // definindo frases
            var frase1;
            forma = $('#forma').val();
            // frases
            if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
              frase1 = '<p class=\"resultado-topo\">Com a sua aprovação no vestibular, você pode estudar';
            } else if (forma == "TE") {
              frase1 = '<p class=\"resultado-topo\">Você pode fazer sua transferência para a Unijorge e estudar';
            } else if (forma == "EN") {
              frase1 = '<p class=\"resultado-topo\">Você pode usar sua nota do Enem e estudar ';
            } else if (forma == "PD") {
              frase1 = "<p class=\"resultado-topo\">Você pode fazer sua segunda graduação em";
            } else if (forma == "SL") {
              frase1 = "<p class=\"resultado-topo\">Você pode fazer sua segunda Licenciatura em";
            }

            if (tipo == "pos") {
              frase1 = "<p class=\"resultado-topo\">Você pode fazer sua pós-graduação em ";
            }

            //alert('modal');

            /* HERE LIVE */
            if (tipo == "pos" && modal == "live learning") {
              frase1 = "<p class=\"resultado-topo\">Você pode fazer sua Pós-Graduação Live Learning em ";
            }


            /* HERE LIVE EXT */
            if (tipo == "exten" && modal == "live learning") {
              frase1 = "<p class=\"resultado-topo\">Você pode fazer seu Curso de Extensão Live Learning em ";
            }

            forma = $('#forma').val();
            // NOMEANDO DADOS DE ACORDO COM AS IDS DO SISTEMA
            var nomeCampus = ''; //nomeCampus(modal, tipo, e['campus']);
            var nomeTurno = ''; //nomeTurno(modal, tipo, e['turno']);
            var forma1 = nomeForma(forma);

            //alert(forma);

            //var formaMail = nomeFormaEmail(forma);

            function nomeForma(forma) {
              switch (forma) {
                case "UOV":
                  forma = "agendado";
                  break;
                case "UOV_O":
                  forma = "agendado";
                  break;
                case "TE":
                  forma = "transferencia";
                  break;
                case "PD":
                  forma = "portador";
                  break;
                  case "SL":
                forma = "portador";
                break;

                case "EN":
                  forma = "enem";
                  break;
                case "PA":
                  forma = "agendado";
                  break;
                default:
              }
              return forma;
            }

            //function nomeFormaEmail(forma) {
            //  switch (forma) {
            //    case "UOV":
            //      forma = "Vestibular Presencial";
            //      break;
            //    case "UOV_O":
            //      forma = "Vestibular Online";
            //      break;
            //    case "UCA":
            //      forma = "Vestibular Online";
            //      break;
            //    case "TE":
            //      forma = "transferência";
            //      break;
            //    case "PD":
            //      forma = "segunda graduação";
            //      break;
            //    case "EN":
            //      forma = "ENEM";
            //      break;
            //    case "PA":
            //      forma = "vestibular agendado";
            //      break;
            //    default:
            //  }
            //  return forma;
            //}

            //function nomeCampus(modal, tipo, campus) {
            //  return true;
            //}

            //function nomeTurno(modal, tipo, turno) {
            //  if (tipo == "grad") {
            //    if (modal == "presencial") {
            //      switch (turno) {
            //        case '1':
            //          turno = 'manhã';
            //          break;
            //        case '3':
            //          turno = "noite";
            //          break;
            //        case '4':
            //          turno = "integral";
            //        default:
            //      }
            //    } else if (modal == "virtual") {
            //      switch (turno) {
            //        case '6':
            //          turno = "virtual";
            //          break;
            //        default:
            //      }
            //    } else if (modal == "MIX") {
            //      switch (turno) {
            //        case '6':
            //          turno = "virtual";
            //          break;
            //        default:
            //      }
            //    }
            //  } else if (tipo == "pos") {
            //    if (modal == "presencial" || modal == "virtual") {
            //      switch (turno) {
            //        case '4':
            //          turno = "integral";
            //          break;
            //        case '6':
            //          turno = "virtual";
            //          break;
            //        case '3':
            //          turno = "noite";
            //          break;
            //        default:
            //      }
            //    }
            //  }
            //  return turno;
            //}


            /*IMPLEMENTAÇÃO DO DATALAYER DO ANALYTICS DO LAB - PEDRO - 13/09/2017 */
            function enviarAnalytics(modal, idCurso, tipo, forma) {

              switch (forma) {
                case "UOV":
                  forma = "Vestibular";
                  break;
                case "UOV_O":
                  forma = "Vestibular_online";
                  break;
                case "TE":
                  forma = "Transferencia";
                  break;
                case "PD":
                  forma = "Portador-diploma";
                  break;
                  case "SL":
                forma = "Segunda Licenciatura";
                break;

                case "EN":
                  forma = "ENEM";
                  break;
                case "PA":
                  forma = "Vestibular Agendado";
                  break;
                default:
              }

              var guid = new Date().getUTCMilliseconds();

              dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": idCurso,
                "type": tipo,
                "ingresso": forma + "-simulador"
              });

              console.log('disparou data_send');
            }

            var turnos = [];
            turnos['M'] = "Manhã";
            turnos['T'] = "Tarde";
            turnos['N'] = "Noite";
            turnos['MIX'] = "Misto";
            turnos['F'] = "Fim de Semana";
            turnos['V'] = "Virtual";

            nomeTurno = turnos[nomeTurno];
            nomeCampus = $('#campus option:selected').text();

            console.log(forma1);
            console.log(e[forma1]);

            Number.prototype.format = function (n, x, s, c) {
              var re = '\\d(?=(\\d{' + (x || 3) + '})+' + (n > 0 ? '\\D' : '$') + ')',
                num = this.toFixed(Math.max(0, ~~n));

              return (c ? num.replace('.', c) : num).replace(new RegExp(re, 'g'), '$&' + (s || ','));
            };

            //var dadosMail;
            // DADOS FRASE
			
			var matrizTurno = [];
			matrizTurno['M'] = 'Manhã';
			matrizTurno['N'] = 'Noite';
			matrizTurno['I'] = 'Integral';
			matrizTurno['V'] = 'Virtual';
			
			turnoCerto = matrizTurno[$('#turno option:selected').val()]
			
            var dadosFrase = ' <b>' + e['curso'] + '</b> em ' + nomeCampus + ' (' + turnoCerto + '), ';
            var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + ' nas demais</strong><span>Valor da mensalidade com desconto: R$' + '' + e[valoresDesconto] + '' + '</span></h1>';

            //HERE 6 - ATIVO
            if ((tipo == "grad" || tipo == "pos") && (modal == "presencial" || modal == "MIX" || modal == "semi")) {
              // DADOS FRASE
			  
			  var matrizTurno = [];
        matrizTurno['M'] = 'Manhã';
        matrizTurno['N'] = 'Noite';
        matrizTurno['I'] = 'Integral';
        matrizTurno['V'] = 'Virtual';
			
			turnoCerto = matrizTurno[$('#turno option:selected').val()]
			
              var dadosFrase = ' <b>' + e['curso'] + '</b> no Campus ' + nomeCampus + ' (' + turnoCerto + '), ';
              var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + ' nas demais</strong><span>Valor da mensalidade com desconto: R$' + '' + e[valoresDesconto] + '' + '</span></h1>';
            }

            /* HERE LIVE */
            if ((tipo == "pos" && modal == "live learning") || (tipo == "exten" && modal == "live learning")) {
              var dadosFrase = ' <b style=\'color: #2dccd3;\'>' + e['curso'] + ' (' + turnoCerto + '),</b> ';
            }

            //HERE4 -- desativado
            //if (tipo == "grad" && modal == "presencial") {
            if (false) {

              // frases
              if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
                frase1 = '<p class=\"resultado-topo\">Com a sua aprovação no vestibular, você pode começar a estudar';
              } else if (forma == "TE") {
                frase1 = '<p class=\"resultado-topo\">Você pode fazer sua transferência para a Unijorge e começar a estudar';
              } else if (forma == "EN") {
                frase1 = '<p class=\"resultado-topo\">Você pode usar sua nota do Enem e começar a estudar ';
              } else if (forma == "PD") {
                frase1 = "<p class=\"resultado-topo\">Você pode fazer sua segunda graduação em";
              }
              var dadosFrase = ' <b style=\'color: #2dccd3;\'>' + e['curso'] + '</b> agora, sem perder conteúdo, no campus ' + nomeCampus + ' (' + turnoCerto + ').<br /><br />';
            }

            var fraseHeader = "<h1><strong>*R$99</strong> na primeira mensalidade.</h1>";
            var dado = e[forma1];
            var spl = dado.split("-");
            var desc1 = spl[0];
            var desc2 = spl[1];

            var dado_parc = e['total_parcelas'];


            // console.log(spl);

            if (e[forma1] == "0%") {
              frase2 = ' </p><h1>' + ' valor da mensalidade: R$' + '<strong>' + e[valoresDesconto] + '</strong>' + '</h1>';
              $(".aviso").hide();
              resultado = frase1 + dadosFrase + frase2
            }

            // ALTERAÇÃO NO CODIGO PARA 2 SEMESTRES
            if (desc2 == null) {
              // frase de resposta do simulador
              resultado = frase1 + dadosFrase + frase2
              // frase de dados para SendMail
              //dadosMail = 'tipo=' + tipo + '&modal=' + modal + '&turno=' + nomeTurno + '&campus=' + nomeCampus + '&curso=' + nomeCurso + '&forma=' + formaMail + '&nome=' + nome + '&email=' + email + '&desc=' + e[forma1] + '&valorDesc=' + e[valoresDesconto] + '&desc2=vazio&valorDesc2=vazio';
            } else {
              //		console.log("tem")
              var mail
              var valorDesconto = e[valoresDesconto];
              var spldesconto = valorDesconto.split("-");
              var valor1 = parseFloat(spldesconto[0]).format(2, 3, '.', ',');
              var valor2 = parseFloat(spldesconto[1]).format(2, 3, '.', ',');
              if (tipo == "grad" && modal == "presencial") {
                //alert(curso);
                // frase de resposta do simulador PARA GRADUAÇÃO PRESENCIAL
                // var frase2 = 'com um desconto exclusivo: </p><h1>' + desc1 + ' Na 1ª mensalidade: R$' + valor1 + '.</span></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2>' + desc2 + ' no restante do curso<br/><span>Valor da mensalidade com desconto: R$' + valor2 + '</h2>';
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              } else if (tipo == "pos") {
                //console.log("tem-pos");
                //console.log(duracao_parc+' - '+pagamento_parc);
                if (dado_parc != "#") {
                  var spl = dado_parc.split("#");
                  var duracao_parc = spl[0];
                  var pagamento_parc = spl[1];
                  // frase de resposta do simulador
                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1<h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4>><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2><span style="margin-bottom: 15px;font-size: 11px !important;text-transform: none;font-family: FuturaPTBold;">*Número de parcelas totais incluindo a primeira: 14. Duração do curso: 10 meses.</span>';
                } else {
                  // frase de resposta do simulador
                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
                }
                // aqui------------------------------------------------------------------------------------------------------------------------------------------------
              } else {
                // frase de resposta do simulador
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              }

              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2
              // envio de dados para o sendmail
              //dadosMail = 'tipo=' + tipo + '&modal=' + modal + '&turno=' + nomeTurno + '&campus=' + nomeCampus + '&curso=' + nomeCurso + '&forma=' + formaMail + '&nome=' + nome + '&email=' + email + '&desc=' + desc1 + '&valorDesc=' + valor1 + '&desc2=' + desc2 + '&valorDesc2=' + valor2;
            }


            if ((forma == "UOV" || forma == "UOV_O") && modal == "presencial" || forma == "EN" && modal == "presencial") {
              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2 /*+ frase3*/
            }


            if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial" || tipo == "grad" && forma == "TE" && modal == "presencial" || tipo == "grad" && forma == "PD" && modal == "presencial") {
              console.log(e[forma1]);
              //var frase2 = 'com um desconto exclusivo: </p> <h1><span>ISENÇÃO DE</span> <strong>UMA MENSALIDADE</strong></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2> ' + '<strong>' + e[forma1] + '</strong>' + ' ATÉ O FINAL DO CURSO<br/><span>Valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + e[valoresDesconto] + '</strong>' + '</span></h2>';
              frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              //frase2 = 'com um desconto exclusivo: </p><h1><strong>*R$99</strong> na primeira mensalidade.</h1><h1 class="txt_descuento"><div class="circlediv"><i class="fas fa-plus"></i></div>' + '<strong>' + desc1 + ' nas demais</strong><span style="color: #333;>Valor da mensalidade com desconto: R$' + '' + e[valoresDesconto] + ')' + '.</span></h1>';
              // if (desc2 != null){
              // var frase2 = 'com um desconto exclusivo: </p> <h1><span>ISENÇÃO DA</span> <strong>' + valor1 + 'ª MENSALIDADE</strong></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2> ' + '<strong>' + desc2 + '</strong>' + ' ATÉ O FINAL DO CURSO<br/><span>Valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              // var frase2 = 'com um desconto exclusivo: </p> <h1> <strong>R$</strong>' + '<strong>' + valor1 + '' + ' na 1ª mensalidade</strong> </span><span>Somente para inscrições essa semana.</span></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2> ' + '<strong>' + desc2 + '</strong>' + ' NAS DEMAIS<br/><span>Valor da mensalidade com desconto: <strong>R$</strong>' + '<strong>' + valor2 + '</strong>' + '</span></h2>';
              // }
              var str = curso;
              var st = "VETERINÁRIA";

              if (str.indexOf(st) > -1) {
                //alert(curso);
                // frase de resposta do simulador PARA GRADUAÇÃO PRESENCIAL
                // var frase2 = 'com um desconto exclusivo: </p><h1>' + desc1 + ' Na 1ª mensalidade: R$' + valor1 + '.</span></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2>' + desc2 + ' no restante do curso<br/><span>Valor da mensalidade com desconto: R$' + valor2 + '</h2>';
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              } else {
                //------- here ------- here ------- here ------- here ------- here -------
                // frase de resposta do simulador PARA GRADUAÇÃO PRESENCIAL
                //var frase2 = 'com um desconto exclusivo: </p><h1>' + desc1 + ' Na 1ª mensalidade: R$' + valor1 + '.</span></h1><h4><img src="img/icon-mais.png" alt="icone mais"></h4><h2>' + desc2 + ' no restante do curso<br/><span>Valor da mensalidade com desconto: R$' + valor2 + '</h2>';
                //antiga 23/03 frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na primeira mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h2>' + '<strong style="font-size: 17pt;">100% na segunda e terceira mensalidades*</strong><br/><span style="color: #333;">Valor das demais mensalidades com desconto: R$' + '' + valor2 + '' +  '</span></h2><h2 style="font-size: 1.1em !important;border:  0;margin-top: -15px !important;padding: 0;"><span style="text-align: left;">*fevereiro e março</span></h2>';
                frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              }

              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2
            }


            if (tipo == "pos" && modal == "presencial") {
              frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong></span><span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais</strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2
            }
            //HERE4 -- desativado
            //if (tipo == "grad" && modal == "presencial") {
            if (false) {
              frase2 = 'Você só paga 3 mensalidades neste semestre e ainda garante um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1ª mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
              // MONTAGEM FINAL DO RESULT
              resultado = frase1 + dadosFrase + frase2
            }


            //UJ
            //LINK DIFERENTE PGEAD
            if (modal == "virtual" && tipo == "pos") {
              formpath = "https://admissoes.posonline.unijorge.edu.br/";
              pathComplemento = "";
            }

            /* HERE LIVE */
            if ((tipo == "pos" && modal == "live learning") || (tipo == "exten" && modal == "live learning")) {

              formpath = "https://web.unijorge.edu.br/ProcessoSeletivoSimplificado?tipo_ingresso=SelecaoPos";
              pathComplemento = "";
            }

            // montando o link para o formulário de inscrição com os dados do usuário
            // como posision link pedro
            //link = formpath + path + "AnoPeriodo/" + semestre + "?campus=" + campus + "&Curso=" + idCurso + "&Turno=" + turno + path2 + "&Nome=" + nome + "&Email=" + email + "&Cpf=" + cpf + "&Celular=" + cel + "&codFaculdade=" + codFaculdade;
            // nueva composicion de link
            link2 = formpath + pathComplemento;
            //  composicion de envio de mail pedro no esta en uso por uso
            // mail = dadosMail + "&linkmail=" + formpath + path + "AnoPeriodo/" + semestre + "&idTurno=" + turno + path2 + "&idCurso=" + idCurso + "&idCampus=" + campus;
            // // ENVIANDO PARA SENDMAIL
            //console.log("Mail" + mail);
            //$.ajax({
            //  type: "POST",
            //  url: "mail/mailSender.php?",
            //  data: mail
            //});
          });

          $("#desconto").html(resultado);
          $("#desconto").append('<div id="cupomtxt"></div>');
          buscaCupom();
          function txtLegalCupom() {
               function dataAtualFormatada2(){

                  var hoje = new Date();
            
                  var data = new Date(hoje.getTime());
                  data.setDate(hoje.getDate() +0);
            
                  //var data = new Date(),
                      dia  = data.getDate().toString(),
                      diaF = (dia.length == 1) ? '0'+dia : dia,
                      mes  = (data.getMonth()+1).toString(), //+1 pois no getMonth Janeiro comeÃ§a com zero.
                      mesF = (mes.length == 1) ? '0'+mes : mes,
                      anoF = data.getFullYear();
                  return diaF+"/"+mesF+"/"+anoF;
            
                } 
              $(".aviso").html("Os descontos informados no simulador têm validade apenas momento da consulta e podem ser alterados sem aviso prévio. A oferta é válida exclusivamente para novos alunos que efetivarem o pagamento no mesmo dia ou, para boletos, até o vencimento. O cupom adicional, se disponível, é válido exclusivamente para matrículas realizadas na data da consulta e não é cumulativo com outros cupons ou benefícios promocionais. Consulte as condições e demais informações em unijorge.edu.br/regulamentos. Esta consulta foi gerada em " + dataAtualFormatada2() + "Os valores poderão variar conforme previsão legal sobre reajuste de mensalidades escolares (Lei nº 9.870/99).");
          }
          //$(".aviso").html(fraseEnem);
          // los parametros usaban la variable link sin el dos el 2 pertnece a la nueva funcion

          //HERE 28-10-2021 -- desativado!!

          /*curso_r    = $('#curso option:selected').val().split(';')[0].trim();
          cpf_r      = $('#cpf').val().replaceAll('.', '').replaceAll('-', '').trim();
          nome_r     = $('#nome').val().trim();
          telefone_r = $('#celular').val().replaceAll('(', '').replaceAll(')', '').replaceAll('-', '').trim();
          email_r    = $('#email').val().trim();
          
          
          if( $('#forma option:selected').val() == 'UOV'   ){
            forma_r = 'Vestibular';
          }
          if( $('#forma option:selected').val() == 'UOV_O' ){
            forma_r = 'Vestibular';
          }
          if( $('#forma option:selected').val() == 'TE'    ){
            forma_r = 'TransfExterna';
          }
          if( $('#forma option:selected').val() == 'PD'    ){
            forma_r = 'MatriculaEspecial';
          }
          if( $('#forma option:selected').val() == 'EN'    ){
            forma_r = 'ENEM';
          }
          
          if($('#tipo option:selected').val() == 'pos'){
            forma_r = 'selecaoPos';
          }else if($('#tipo option:selected').val() == 'exten'){
            forma_r = 'SelecaoExtensao';
          }
          
          param_r = '?tipo_ingresso=' + forma_r + '&curso=' + curso_r + '&cpf=' + cpf_r + '&nome=' + nome_r + '&telefone=' + telefone_r + '&email=' + email_r;
          
          link2 = "https://web.unijorge.edu.br/ProcessoSeletivoSimplificado" + param_r;*/


          var formpath = "/ingresso/?wayForm=";
          var pathComplemento = '';
          var link2 = '';
          var forma = $('#forma').val();
          var urlPai = window.location.href;
          var urlParams = new URL(urlPai);
          var params = "&" + new URLSearchParams(urlParams.search);
          link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
          if (forma == "UOV") {
            //pathComplemento = "vestibular-on-line";
            link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/';
          } if (forma == "UOV_O") {
            //pathComplemento = "vestibular-on-line";
            link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
          } else if (forma == "TE") {
            //pathComplemento = "transferencia-externa";
            link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
          } else if (forma == "PD") {
            //pathComplemento = "diplomados";
            link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
          } else if (forma == "RI") {
            //pathComplemento = "reingresso";
            link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/';
          } else if (forma == "EN") {
            //pathComplemento = "enem";
            link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
          }else if (forma == "SL") {
            //pathComplemento = "segunda_licenciatura";
            link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/';
          }
          //link2 = formpath +''+ pathComplemento;
          $("#inscricao2").attr('onclick', "window.open('"+link2+"');");


          $("#tipoOp").attr('value', link2);
        });
      }
    } else {
      alert("Favor preencher todos os dados corretamente.");
    }
  }});
});