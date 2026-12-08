$(document).ready(function() {
  var json_base = WPURLS.urlTheme + "/simulador/tradicional/base/tabela.php";
  var json_consulta = WPURLS.urlTheme + "/simulador/tradicional/base/consulta.php";
  $("#turno").change(function() {
      var modal = $('#modal').val();
      var tipo = $('#tipo').val();
      var turno = $('#turno').val();
      var campus = $('#campus').val();
      if (tipo == tipo) {
          $.getJSON(json_base, {
              turno: turno,
              modal: modal,
              tipo: tipo,
              campus: campus
          }, function(j) {
              var objCurso = j;
              var options = "<option value=''>" + $('#curso').children('option:first-child').text() + "</option>";
              $.each(objCurso, function(i, e) {
                  options += '<option value="' + e.idsistema + ";" + e.curso + ";" + e.tipoOp + ";" + e.id + '">' + e.curso + '</option>'
              });
              $('#curso').html(options)
          })
      }
  });
  $("#descubra").click(function() {
      if ($('#campus option:selected').val() == 'Campus' || $('#campus option:selected').val() == '' || $('#campus option:selected').val() == 'undefined' || $('#curso option:selected').val() == 'Curso' || $('#curso option:selected').val() == '' || $('#curso option:selected').val() == 'undefined' || $('#modal option:selected').val() == '' || $('#modal option:selected').val() == 'undefined' || $('#forma option:selected').val() == '' || $('#forma option:selected').val() == 'undefined' || $('#tipo option:selected').val() == '' || $('#tipo option:selected').val() == 'undefined' || $('#turno option:selected').val() == '' || $('#turno option:selected').val() == 'undefined') {
          alert("Favor preencher todos os dados corretamente.")
      } else {
          var larguraTela = window.innerWidth;
          if (larguraTela <= 768) {} else {}
          var cpfvalido = $("#cpf").hasClass('valid');
          var celvalido = $("#celular").hasClass('valid');
          var emailvalido = $("#email").hasClass('valid');
          var nomeValido = $("#nome").hasClass('valid');
          if (cpfvalido == !0 && celvalido == !0 && emailvalido == !0 && nomeValido == !0) {
              var urlParams = new URLSearchParams(window.location.search);
              var curso = $('#curso').val();
              var modal = $('#modal').val();
              var tipo = $('#tipo').val();
              var splitCurso = curso.split(";");
              var idCRM = splitCurso[0];
              idCRM = idCRM.replace('_', '.');
              var nomeCurso = splitCurso[1];
              var tipoOp = splitCurso[2];
              var idCurso = splitCurso[3];
              var campus = $('#campus').val();
              var forma = $('#forma').val();
              var campanha = $('#campanha').val();
              var tipoCampanha = $('#tipoCampanha').val();
              var turno = $('#turno').val();
              var origem = $('#origem').val();
              var nome = $('#nome').val();
              var cpf = $('#cpf').val();
              var email = $("#email").val();
              var cel = $('#celular').val();
              var empresa = $('#empresa').val();
              var landingSource = urlParams.get("utm_source");
              var landingMedium = urlParams.get("utm_medium");
              var landingTerm = urlParams.get("utm_term");
              var landingContent = urlParams.get("utm_content");
              var landingIP = urlParams.get("utm_campaign");
                var forma_contato = $('#info-contact-crm-sim').val();
                  if (!forma_contato) {
                      $('#info-contact-crm-sim').focus();
                      alert('Selecione sua preferência de contato.');
                      return;
                  }
              var userIP = $('#userIP').val();
              if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial") {
                  fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>"
              } else if (modal == "virtual" && forma == "EN") {
                  fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>"
              } else {
                  fraseEnem = "<p><strong>Atenção:</strong> Oferta válida somente para inscrições nesta semana. O desconto será válido apenas para o curso, o campus, o turno e a forma de ingresso selecionados no simulador, e caso o aluno mantenha o CR igual ou superior a 6 durante todo o curso. Se tiver dúvidas, use o chat do nosso site, o <a href='https://api.whatsapp.com/send?phone=552125748888&' >WhatsApp</a> ou ligue para 21 2574-8888.</p>"
              }
              if (nome != "" && cpf != "" && email != "" & cel != "" && idCurso && forma != "" && campus) {
                  $("#simulador-simule").hide(5);
                  $("#resultado").show(5);
                  enviarAnalytics(modal, nomeCurso, tipo, forma);
                  var dados = 'campanha=' + campanha + '&landingSource=' + landingSource + '&landingMedium=' + landingMedium + '&landingTerm=' + landingTerm + '&landingContent=' + landingContent + '&landingIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&tipoOp=' + tipoOp + '&turno=' + turno + '&campus=' + campus + '&curso=' + idCRM + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '&empresa=' + empresa + '';
                  $.ajax({
                      type: "POST",
                      url: WPURLS.urlTheme + "/simulador/tradicional/control/controlLeads.php",
                      data: dados
                  });

                  //txt legal 26/12/25
                    const today = new Date();
                    const formattedDate = today.toLocaleDateString('pt-BR');
                  $('#resultado > div > div > div.aviso').text("Os descontos informados no simulador têm validade apenas na data da consulta e podem ser alterados sem aviso prévio. A concessão do desconto fica condicionada ao pagamento no mesmo dia ou, para boletos, até o vencimento. Mais informações em https://www.unijorge.edu.br/regulamentos Esta consulta foi gerada em " + formattedDate + ".");

                  function getCookie(name) {
                      var value = `; ${document.cookie}`;
                      var parts = value.split(`; ${name}=`);
                      if (parts.length === 2) return parts.pop().split(";").shift()
                  }
                  buscaCupom();
                  var hutk = getCookie("hubspotutk");
                  var dadosHub = +'999=' + "999" + '&landing=' + "UJ | Site | Simulador" + '&ies=' + "UJ" + '&campanha=' + campanha + '&utmSource=' + landingSource + '&utmMedium=' + landingMedium + '&utmTerm=' + landingTerm + '&utmContent=' + landingContent + '&utmIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&turno=' + $('#turno option:selected').html() + '&campus=' + $('#campus option:selected').val() + '#' + $('#campus option:selected').html() + '&curso=' + idCRM + '#' + $('#curso option:selected').html() + '&origem=' + origem + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '&empresa=' + "." + '&hutk=' + hutk + '&url_request=' + encodeURIComponent(window.location.href) + "&forma_contato=" + encodeURIComponent(forma_contato) +'';
                  $.ajax({
                      type: "POST",
                      async: !1,
                      url: "https://recursoslab.com/API/Hubspot/contact.php",
                      data: dadosHub
                  });
                  var sha256 = function sha256(ascii) {
                      function rightRotate(value, amount) {
                          return (value >>> amount) | (value << (32 - amount))
                      };
                      var mathPow = Math.pow;
                      var maxWord = mathPow(2, 32);
                      var lengthProperty = 'length'
                      var i, j;
                      var result = ''
                      var words = [];
                      var asciiBitLength = ascii[lengthProperty] * 8;
                      var hash = sha256.h = sha256.h || [];
                      var k = sha256.k = sha256.k || [];
                      var primeCounter = k[lengthProperty];
                      var isComposite = {};
                      for (var candidate = 2; primeCounter < 64; candidate++) {
                          if (!isComposite[candidate]) {
                              for (i = 0; i < 313; i += candidate) {
                                  isComposite[i] = candidate
                              }
                              hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                              k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0
                          }
                      }
                      ascii += 'x80'
                      while (ascii[lengthProperty] % 64 - 56) ascii += 'x00'
                      for (i = 0; i < ascii[lengthProperty]; i++) {
                          j = ascii.charCodeAt(i);
                          if (j >> 8) return;
                          words[i >> 2] |= j << ((3 - i) % 4) * 8
                      }
                      words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                      words[words[lengthProperty]] = (asciiBitLength)
                      for (j = 0; j < words[lengthProperty];) {
                          var w = words.slice(j, j += 16);
                          var oldHash = hash;
                          hash = hash.slice(0, 8);
                          for (i = 0; i < 64; i++) {
                              var i2 = i + j;
                              var w15 = w[i - 15],
                                  w2 = w[i - 2];
                              var a = hash[0],
                                  e = hash[4];
                              var temp1 = hash[7] + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) + ((e & hash[5]) ^ ((~e) & hash[6])) + k[i] + (w[i] = (i < 16) ? w[i] : (w[i - 16] + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) + w[i - 7] + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10))) | 0);
                              var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) + ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2]));
                              hash = [(temp1 + temp2) | 0].concat(hash);
                              hash[4] = (hash[4] + temp1) | 0
                          }
                          for (i = 0; i < 8; i++) {
                              hash[i] = (hash[i] + oldHash[i]) | 0
                          }
                      }
                      for (i = 0; i < 8; i++) {
                          for (j = 3; j + 1; j--) {
                              var b = (hash[i] >> (j * 8)) & 255;
                              result += ((b < 16) ? 0 : '') + b.toString(16)
                          }
                      }
                      return result
                  };
                  email_hash = sha256(email);
                  ph_hash = sha256(cel);
                  name_hash = sha256(nome);
                  lastname_hash = sha256(sobrenome);
                  var utcTimestamp = new Date().getTime();
                  var utcTimestamp2 = Math.floor(utcTimestamp / 1000);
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
                  }).then(response => response.json()).then(response => console.log(JSON.stringify(response)))
                  console.log(data_json_meta);
                  var dadosInternos = +'999=' + "999" + '&landing=' + "UJ | Site | Simulador" + '&ies=' + "UJ" + '&utmSource=' + landingSource + '&utmMedium=' + landingMedium + '&utmTerm=' + landingTerm + '&utmContent=' + landingContent + '&utmIP=' + landingIP + '&tipo=' + tipo + '&modal=' + modal + '&turno=' + $('#turno option:selected').html() + '&campus=' + $('#campus option:selected').val() + '#' + $('#campus option:selected').html() + '&curso=' + idCRM + '#' + $('#curso option:selected').html() + '&forma=' + forma + '&nome=' + nome + '&email=' + email + '&cpf=' + cpf + '&celular=' + cel + '&url' + encodeURIComponent(window.location.href) + "&forma_contato=" + encodeURIComponent(forma_contato) + '';
                  $.ajax({
                      type: "POST",
                      async: !1,
                      url: "https://recursoslab.com/API/leadsInternos/UJ/control/cadLead.php",
                      data: dadosInternos,
                      success: function(data) {
                          console.log(data)
                      }
                  })
              } else {
                  alert("Favor preencher todos os campos corretamente.")
              }
              var formpath = "https://wwwdev.unijorge.edu.br/ingresso/?wayForm=";
              var pathComplemento;
              var link2;
              var forma = $('#forma').val();
              if (tipo == "grad") {
                  if (forma == "UOV" || forma == "UOV_O") {
                      pathComplemento = "Vestibular"
                  }
                  if (forma == "UOV_O") {
                      pathComplemento = "Vestibular"
                  } else if (forma == "TE") {
                      pathComplemento = "TransfExterna"
                  } else if (forma == "RI") {
                      pathComplemento = "Reingresso"
                  } else if (forma == "PD") {
                      pathComplemento = "Outros"
                  } else if (forma == "EN") {
                      pathComplemento = "ENEM"
                  }
              } else if (tipo == "pos") {
                  pathComplemento = "SelecaoPos"
              }
              if (modal == modal) {
                  $.getJSON(json_consulta, {
                      idCurso: idCurso
                  }, function(j) {
                      var objConsulta = j;
                      var formaIngresso = $("#forma").val();
                      formaIngresso = nomeForma(formaIngresso);
                      if (formaIngresso === 'RI') {
                          var valoresDesconto = "valorreingresso";
                          var formaIngresso = "reingresso"
                      }
                      var valoresDesconto = "valor" + formaIngresso;
                      if (formaIngresso == 'SL') {
                          valoresDesconto = "valorportador"
                      }
                      var resultado = "<div'>" + $('#desconto').children('option:first-child').text() + "</div>";
                      var link;
                      $.each(objConsulta, function(i, e) {
                          var idCurso = e.idsistema;
                          var frase1
                          var forma = $('#forma').val();
                          if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
                              frase1 = '<p class="resultado-topo">Com a sua aprovação no vestibular, você pode estudar'
                          } else if (forma == "TE") {
                              frase1 = '<p class="resultado-topo">Você pode fazer sua transferência para a Unijorge e estudar'
                          } else if (forma == "EN") {
                              frase1 = '<p class="resultado-topo">Você pode usar sua nota do Enem e estudar '
                          } else if (forma == "RI") {
                              frase1 = '<p class="resultado-topo">Você pode fazer seu reingresso em'
                          } else if (forma == "PD") {
                              frase1 = '<p class="resultado-topo">Você pode fazer sua segunda graduação em'
                          } else if (forma == "SL") {
                              frase1 = '<p class="resultado-topo">Você pode fazer sua segunda Licenciatura em'
                          }
                          if (tipo == "pos") {
                              frase1 = '<p class="resultado-topo">Você pode fazer sua pós-graduação em '
                          }
                          if (tipo == "pos" && modal == "live learning") {
                              frase1 = '<p class="resultado-topo">Você pode fazer sua Pós-Graduação Live Learning em '
                          }
                          if (tipo == "exten" && modal == "live learning") {
                              frase1 = '<p class="resultado-topo">Você pode fazer seu Curso de Extensão Live Learning em '
                          }
                          forma = $('#forma').val();
                          var nomeCampus = '';
                          var nomeTurno = '';
                          var forma1 = nomeForma(forma);
                          if (forma === "RI") {
                              var forma1 = "ri"
                          }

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
                                  case "RI":
                                      forma = "reingresso";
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
                              return forma
                          }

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
                                  case "RI":
                                      forma = "Reingresso";
                                      break;
                                  case "ri":
                                      forma = "Reingresso";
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
                              console.log('disparou data_send')
                          }
                          var turnos = [];
                          turnos.M = "ManhÃ£";
                          turnos.T = "Tarde";
                          turnos.N = "Noite";
                          turnos.MIX = "Misto";
                          turnos.F = "Fim de Semana";
                          turnos.V = "Virtual";
                          nomeTurno = turnos[nomeTurno];
                          nomeCampus = $('#campus option:selected').text();
                          Number.prototype.format = function(n, x, s, c) {
                              var re = 'd(?=(d{' + (x || 3) + '})+' + (n > 0 ? 'D' : '$') + ')',
                                  num = this.toFixed(Math.max(0, ~~n));
                              return (c ? num.replace('.', c) : num).replace(new RegExp(re, 'g'), '$&' + (s || ','))
                          };
                          var matrizTurno = [];
                          matrizTurno.M = 'ManhÃ£';
                          matrizTurno.N = 'Noite';
                          matrizTurno.I = 'Integral';
                          matrizTurno.V = 'Virtual';
                          turnoCerto = matrizTurno[$('#turno option:selected').val()]
                          var dadosFrase = ' <b>' + e.curso + '</b> em ' + nomeCampus + ' (' + turnoCerto + '), ';
                          var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + ' nas demais</strong><span>Valor da mensalidade com desconto: R$' + '' + e[valoresDesconto] + '' + '</span></h1>';
                          if ((tipo == "grad" || tipo == "pos") && (modal == "presencial" || modal == "MIX" || modal == "semi")) {
                              var matrizTurno = [];
                              matrizTurno.M = 'ManhÃ£';
                              matrizTurno.N = 'Noite';
                              matrizTurno.I = 'Integral';
                              matrizTurno.V = 'Virtual';
                              turnoCerto = matrizTurno[$('#turno option:selected').val()]
                              var dadosFrase = ' <b>' + e.curso + '</b> no Campus ' + nomeCampus + ' (' + turnoCerto + '), ';
                              var frase2 = ' com um desconto exclusivo: </p><h1><strong>' + e[forma1] + ' nas demais</strong><span>Valor da mensalidade com desconto: R$' + '' + e[valoresDesconto] + '' + '</span></h1>'
                          }
                          if ((tipo == "pos" && modal == "live learning") || (tipo == "exten" && modal == "live learning")) {
                              var dadosFrase = ' <b style="color: #2dccd3;">' + e.curso + ' (' + turnoCerto + '),</b> '
                          }
                          if (!1) {
                              if (forma == "PA" || forma == "UOV" || forma == "UOV_O") {
                                  frase1 = '<p class="resultado-topo">Com a sua aprovação no vestibular, você pode começar a estudar'
                              } else if (forma == "TE") {
                                  frase1 = '<p class="resultado-topo">Você pode fazer sua transferência para a Unijorge e começar a estudar'
                              } else if (forma == "EN") {
                                  frase1 = '<p class="resultado-topo">Você pode usar sua nota do Enem e começar a estudar '
                              } else if (forma == "PD") {
                                  frase1 = '<p class="resultado-topo">Você pode fazer sua segunda graduação em'
                              }
                              var dadosFrase = ' <b style="color: #2dccd3;">' + e.curso + '</b> agora, sem perder conteúdo, no campus ' + nomeCampus + ' (' + turnoCerto + ').<br /><br />'
                          }
                          var fraseHeader = "<h1><strong>*R$99</strong> na primeira mensalidade.</h1>";
                          var dado = e[forma1];
                          if (dado && dado.includes('-')) {
                              var spl = dado.split("-");
                              var desc1 = spl[0];
                              var desc2 = spl[1]
                          } else {
                              console.error("dado does not contain a hyphen or is not defined:", dado);
                              var spl = dado;
                              var desc2 = ""
                          }
                          if (e[forma1] == "0%") {
                              frase2 = ' </p><h1>' + ' valor da mensalidade: R$' + '<strong>' + e[valoresDesconto] + '</strong>' + '</h1>';
                              //$(".aviso").hide();
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if (desc2 == null) {
                              resultado = frase1 + dadosFrase + frase2
                          } else {
                              var mail
                              var valorDesconto = e[valoresDesconto];
                              var spldesconto = valorDesconto.split("-");
                              var valor1 = parseFloat(spldesconto[0]).format(2, 3, '.', ',');
                              var valor2 = parseFloat(spldesconto[1]).format(2, 3, '.', ',');
                              if (tipo == "grad" && modal == "presencial") {
                                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>'
                              } else if (tipo == "pos") {
                                  if (dado_parc != "#") {
                                      var spl = dado_parc.split("#");
                                      var duracao_parc = spl[0];
                                      var pagamento_parc = spl[1];
                                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2><span style="margin-bottom: 15px;font-size: 11px !important;text-transform: none;font-family: FuturaPTBold;">*Número de parcelas totais incluindo a primeira: 14. Duração do curso: 10 meses.</span>'
                                  } else {
                                      frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>'
                                  }
                              } else {
                                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>'
                              }
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if ((forma == "UOV" || forma == "UOV_O") && modal == "presencial" || forma == "EN" && modal == "presencial") {
                              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if (tipo == "grad" && (forma == "UOV" || forma == "UOV_O") && modal == "presencial" || tipo == "grad" && forma == "EN" && modal == "presencial" || tipo == "grad" && forma == "TE" && modal == "presencial" || tipo == "grad" && forma == "PD" && modal == "presencial") {
                              console.log(e[forma1]);
                              frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
                              var str = curso;
                              var st = "VETERINÁRIA";
                              if (str.indexOf(st) > -1) {
                                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>'
                              } else {
                                  frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>'
                              }
                              var frase3 = '<div class="frase3">Para garantir até 10% de desconto adicional em todo o curso, <strong>ligue para 2574-8888 e saiba como</strong></div>';
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if (tipo == "pos" && modal == "presencial") {
                              frase2 = 'com um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong></span><span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais</strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if (!1) {
                              frase2 = 'Você só paga 3 mensalidades neste semestre e ainda garante um desconto exclusivo: </p><h1>' + '<strong>' + desc1 + '' + ' na 1° mensalidade</strong><br/> <span>Valor da mensalidade com desconto: R$' + '' + valor1 + '' + '</span></h1><h4><img src="' + WPURLS.urlTheme + '/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2>' + '<strong>' + desc2 + ' nas demais </strong><br/><span style="color: #333;">Valor da mensalidade com desconto: R$' + '' + valor2 + '' + '</span></h2>';
                              resultado = frase1 + dadosFrase + frase2
                          }
                          if (modal == "virtual" && tipo == "pos") {
                              formpath = "https://admissoes.posonline.unijorge.edu.br/";
                              pathComplemento = ""
                          }
                          if ((tipo == "pos" && modal == "live learning") || (tipo == "exten" && modal == "live learning")) {
                              formpath = "https://web.unijorge.edu.br/ProcessoSeletivoSimplificado?tipo_ingresso=SelecaoPos";
                              pathComplemento = ""
                          }
                          link2 = formpath + pathComplemento
                      });
                      $("#desconto").html(resultado);

                      // DESATIVADO VIN 
                      // $("#desconto").append('<div id="cupomtxt"></div>');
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

                          // DESATIVADO VIN 
                          // $(".aviso").html("Os descontos informados no simulador têm validade apenas momento da consulta e podem ser alterados sem aviso prévio. A oferta é válida exclusivamente para novos alunos que efetivarem o pagamento no mesmo dia ou, para boletos, até o vencimento. O cupom adicional, se disponível, é válido exclusivamente para matrículas realizadas na data da consulta e não é cumulativo com outros cupons ou benefícios promocionais. Consulte as condições e demais informações em unijorge.edu.br/regulamentos. Esta consulta foi gerada em " + dataAtualFormatada2() + ". Os valores poderão variar conforme previsão legal sobre reajuste de mensalidades escolares (Lei nº 9.870/99).");
                      }
                      //$(".aviso").html("");
                      var urlPai = window.location.href;
                      var urlParam = new URL(urlPai);
                      var params = "&" + new URLSearchParams(urlParam.search);
                      var formpath = "/ingresso/?wayForm=";
                      var pathComplemento = '';
                      var link2 = '';
                      var forma = $('#forma').val();
                      link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
                      if (forma == "UOV") {
                          link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/'
                      }
                      if (forma == "UOV_O") {
                          link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
                      } else if (forma == "TE") {
                          link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
                      } else if (forma == "PD") {
                          link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
                      } else if (forma == "RI") {
                          link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/'
                      } else if (forma == "EN") {
                          link2 = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ%20%7C%20Site%20%7C%20Simulador' + params;
                      } else if (forma == "SL") {
                          link2 = 'https://www.unijorge.edu.br/faca-sua-inscricao/'
                      }
                      $("#inscricao2").attr('onclick', "window.open('" + link2 + "');");
                      $("#tipoOp").attr('value', link2)
                  })
              }
          } else {
              alert("Favor preencher todos os dados corretamente.")
          }
      }
  })
})