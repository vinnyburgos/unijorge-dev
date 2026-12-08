$(document).ready(function () {
    
 // 1. Máscara do celular corrigida (trabalha primeiro os números e formata tudo de uma vez)
document.getElementById("celularRodape").addEventListener("input", function (e) {
  let v = e.target.value.replace(/\D/g, "").substring(0, 11);

  if (v.length > 10) {
    v = v.replace(/^(\d{2})(\d{5})(\d{4})/, "($1) $2-$3");
  } else if (v.length > 6) {
    v = v.replace(/^(\d{2})(\d{4})(\d{0,4})/, "($1) $2-$3");
  } else if (v.length > 2) {
    v = v.replace(/^(\d{2})(\d{0,5})/, "($1) $2");
  } else if (v.length > 0) {
    v = v.replace(/^(\d*)/, "($1");
  }

  e.target.value = v;
});

// 2. Funções auxiliares de validação
function validarCPF(cpfRodape) {
  cpfRodape = cpfRodape.replace(/[^\d]+/g, '');
  if (cpfRodape.length !== 11 || /^(\d)\1+$/.test(cpfRodape)) return false; 

  var soma = 0, resto;
  for (var i = 1; i <= 9; i++) soma += parseInt(cpfRodape.substring(i - 1, i)) * (11 - i);
  resto = (soma * 10) % 11;
  if ((resto === 10) || (resto === 11)) resto = 0;
  if (resto !== parseInt(cpfRodape.substring(9, 10))) return false;

  soma = 0;
  for (var i = 1; i <= 10; i++) soma += parseInt(cpfRodape.substring(i - 1, i)) * (12 - i);
  resto = (soma * 10) % 11;
  if ((resto === 10) || (resto === 11)) resto = 0;
  if (resto !== parseInt(cpfRodape.substring(10, 11))) return false;

  return true;
}

function validarEmail(emailRodape) {
  var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(emailRodape);
}

function validarCelular(celRodape) {
  var somenteNumeros = celRodape.replace(/\D/g, '');
  return somenteNumeros.length === 11;
}

// 3. Controle dos botões e termos
var camposValidados = false; 

var $btn = $('#finalizarBTNRodape');
var $check = $('#termos_aceiteRodape');
var $msg = $('<p id="erro-termosRodape" style="color:red; font-size:14px; margin-top:8px; display:none;">Você precisa aceitar os termos antes de continuar.</p>');

$check.closest('.liAceito').append($msg);
$btn.prop('disabled', true).css('opacity', '0.6');

function atualizarEstadoBotao() {
  if (camposValidados) {
    $btn.prop('disabled', false).css('opacity', '1');
  } else {
    $btn.prop('disabled', true).css('opacity', '0.6');
  }
  verificarCampos();
}

$check.on('change', function () {
  if ($(this).is(':checked')) {
    $msg.hide();
  }
  atualizarEstadoBotao();
});

function verificarCampos() {
  var nome = $('#nomeRodape').val().trim();
  var email = $('#emailRodape').val().trim();
  var cpf = $('#cpfRodape').val().trim();
  var celular = $('#celularRodape').val().trim();

  camposValidados =
    nome.length > 1 &&
    validarEmail(email) &&
    validarCPF(cpf) &&
    validarCelular(celular);

  // Habilita/Desabilita os selects com base no estado de validação
  $('#cursoRodape, #modalRodape, #campusRodape, #tipoRodape').prop('disabled', !camposValidados);

}

// 4. VINCULAÇÃO DOS EVENTOS (Obrigatório para disparar a verificação enquanto o usuário digita)
$('#nomeRodape, #emailRodape, #cpfRodape, #celularRodape').on('input change blur', function () {
  verificarCampos();
});

// Executa uma checagem inicial para garantir que os selects iniciem desabilitados
verificarCampos();

    
    $('.campo-obrigatorio').on('input', verificarCampos);

    
    $btn.on('click', function (e) {
      
      
      if (!camposValidados) {
        e.preventDefault();
        
        $('#textoCorrigirCamposRodape').text('Preencha corretamente todos os campos obrigatórios ⚠️');
        return false;
      }

      
      if (!$check.is(':checked')) {
        e.preventDefault();
        $msg.fadeIn(200);
        return false;
      }

      
      
      if (typeof disparoHub === 'function') {
        disparoHub();
      } else {
        console.warn('disparoHub não definida');
      }
    });

    
    var cursosData = [];

    
    async function carregarJSON() {
      try {
        var response = await fetch("https://graduacao.unijorge.edu.br/forms/admissao/controlFront/proxy-unificado.php");
        var jsonData = await response.json();
        
        
        cursosData = jsonData.cursos || jsonData.data || jsonData;
        console.log("Dados carregados da API:", cursosData);
        
        popularTipos();
      } catch (err) {
        console.error("Erro ao carregar JSON:", err);
      }
    }


    function popularTipos() {
      var select = document.getElementById("tipoRodape");
      select.innerHTML = "<option value=''>Tipo de Curso</option>";

      var tiposEncontrados = {};

      for (var i = 0; i < cursosData.length; i++) {
        var t = (cursosData[i].tipo || "").toLowerCase();
        if (t === "grad" || t === "pos") {
          tiposEncontrados[t] = true;
        }
      }

      var tipoMap = {
        "grad": "Graduação",
        "pos": "Pós-Graduação"
      };

      Object.keys(tiposEncontrados).forEach(function (tipoKey) {
        var opt = document.createElement("option");
        opt.value = tipoKey;
        opt.textContent = tipoMap[tipoKey] || tipoKey;
        select.appendChild(opt);
      });

      resetsAbaixoDe("tipoRodape");
      atualizarModalidades()
    }


    function atualizarModalidades() {
      var tipo = document.getElementById("tipoRodape").value;
      var select = document.getElementById("modalRodape");
      select.innerHTML = "<option value=''>Modalidade</option>";

      resetsAbaixoDe("modalRodape");

      if (!tipo) return;

      var vistos = {};

      
      var modalMap = {
        "presencial": "Presencial",
        "pres": "Presencial",
        "ead": "A Distância",
        "virtual": "A Distância",
        "pos": "A Distância",
        "a distancia": "A Distância",
        "MIX": "Semipresencial",
        "semipresencial": "Semipresencial",
        "semi-presencial": "Semipresencial"
      };

      for (var i = 0; i < cursosData.length; i++) {
        var c = cursosData[i];
        var cTipo = (c.tipo || "").toString().toLowerCase().trim();
        var cModal = (c.modal || "").toString().trim();

        
        var nomeExibicao = modalMap[cModal];

        if (cTipo === tipo && nomeExibicao && !vistos[cModal]) {
          vistos[cModal] = true;

          var opt = document.createElement("option");
          opt.value = c.modal; 
          opt.textContent = nomeExibicao;
          select.appendChild(opt);
        }
      }
    }


    function atualizarCampus() {
      var tipo = document.getElementById("tipoRodape").value;
      var modal = document.getElementById("modalRodape").value;
      var select = document.getElementById("campusRodape");
      select.innerHTML = "<option value=''>Campus</option>";

      resetsAbaixoDe("campusRodape");

      if (!tipo || !modal) return;

      var vistos = {};

      for (var i = 0; i < cursosData.length; i++) {
        var c = cursosData[i];
        var cTipo = (c.tipo || "").toLowerCase();

        if (cTipo === tipo && String(c.modal).toLowerCase() === modal.toLowerCase() && !vistos[c.campus]) {
          vistos[c.campus] = true;

          var opt = document.createElement("option");
          opt.value = String(c.campus);
          opt.textContent = c.campus_nome || c.campus;
          select.appendChild(opt);
        }
      }
    }


    function atualizarCursos() {
      var tipo = document.getElementById("tipoRodape").value;
      var modal = document.getElementById("modalRodape").value;
      var campus = document.getElementById("campusRodape").value;
      var select = document.getElementById("cursoRodape");
      select.innerHTML = "<option value=''>Curso de Interesse</option>";

      resetsAbaixoDe("cursoRodape");

      if (!tipo || !modal || !campus) return;

      var cursosUnicos = [];
      var vistos = {};

      for (var i = 0; i < cursosData.length; i++) {
        var c = cursosData[i];
        var cTipo = (c.tipo || "").toLowerCase();

        if (
          cTipo === tipo &&
          String(c.modal).toLowerCase() === modal.toLowerCase() &&
          String(c.campus) === String(campus)
        ) {
          var nomeCurso = c.curso;
          if (!nomeCurso || nomeCurso.toLowerCase() === "curso") continue;

          if (!vistos[nomeCurso]) {
            vistos[nomeCurso] = true;
            cursosUnicos.push(nomeCurso);
          }
        }
      }

      cursosUnicos.sort().forEach(function (nomeCurso) {
        var opt = document.createElement("option");
        opt.value = nomeCurso;
        opt.textContent = nomeCurso;
        select.appendChild(opt);
      });
    }


    document.addEventListener("DOMContentLoaded", function() {
      document.getElementById("tipoRodape").addEventListener("change", atualizarModalidades);
      document.getElementById("modalRodape").addEventListener("change", atualizarCampus);
      document.getElementById("campusRodape").addEventListener("change", atualizarCursos);

      carregarJSON();
    });

    
    function resetsAbaixoDe(nivel) {
      if (nivel === "tipoRodape") {
        document.getElementById("modalRodape").innerHTML = "<option value=''>Modalidade</option>";
      }
      if (nivel === "tipoRodape" || nivel === "modalRodape") {
        document.getElementById("campusRodape").innerHTML = "<option value=''>Campus</option>";
      }
      if (nivel === "tipoRodape" || nivel === "modalRodape" || nivel === "campusRodape") {
        document.getElementById("cursoRodape").innerHTML = "<option value=''>Curso de Interesse</option>";
      }
    }

    
      function verificarCamposTexto() { 
      var campos = document.querySelectorAll(".campo-obrigatorio");
      var todosPreenchidos = Array.prototype.slice.call(campos).every(function (c) { return c.value.trim() !== ""; });
      var selects = document.querySelectorAll("#cursoRodape, #modalRodape, #campusRodape, #tipoRodape");
      Array.prototype.slice.call(selects).forEach(function (s) { s.disabled = !todosPreenchidos; });
    }

      
      document.querySelectorAll(".campo-obrigatorio").forEach(function (campo) {
      campo.addEventListener("input", function () {
        verificarCampos();
        verificarCamposTexto();
      });
    });


  
  carregarJSON();
  
    $('#tipoRodape').on('change', atualizarModalidades);
    $('#modalRodape').on('change', atualizarCampus);
    $('#campusRodape').on('change', atualizarCursos);
    });



  function disparoHubRodape() {
    function getParameterByName(name, url) {
      if (!url) url = window.location.href;
      name = name.replace(/[\[\]]/g, '\\$&');
      var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
        results = regex.exec(url);
      if (!results) return null;
      if (!results[2]) return '';
      return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }

    var lpNome = "UJ | Site | Rodapé";

    if (getParameterByName('evento')) {
      lpNome += ' - Evento: ' + getParameterByName('evento');
    }

    var tipo = $('#tipoRodape').val();
    var modal = $('#modalRodape option:selected').html();
    var curso = $('#cursoRodape').val() + "#" + $('#cursoRodape option:selected').html();
    var cursoID = $('#cursoRodape').val();
    var campus = $('#campusRodape').val() + "#" + $('#campusRodape option:selected').html();
    var nome = $('#nomeRodape').val();
    var cpf = $('#cpfRodape').val().trim();
    var email = $("#emailRodape").val();
    var cel = $('#celularRodape').val();
    var formaContato = $('#info-contact-crm').val();
    if (!formaContato) {
      $('#info-contact-crm').focus();
      alert('Selecione sua preferência de contato.');
      return;
    }
    var landingSource = $('#landingSource').val();
    var landingMedium = $('#landingMedium').val();
    var landingTerm = $('#landingTerm').val();
    var landingContent = $('#landingContent').val();
    var landingIP = $('#landingIP').val();
    var landingUrl = window.location.href;

    
    url_string = window.location.href;
    url = new URL(url_string);

    landingSource = url.searchParams.get("utm_source");
    landingMedium = url.searchParams.get("utm_medium");
    landingTerm = url.searchParams.get("utm_term");
    landingContent = url.searchParams.get("utm_content");
    landingIP = url.searchParams.get("utm_campaign");

    
    if (landingSource) {
      $('#utm_div').append("<input id='landingSource' value='" + landingSource + "' type='hidden'></input>");
    }
    
    if (landingMedium) {
      $('#utm_div').append("<input id='landingMedium' value='" + landingMedium + "' type='hidden'></input>");
    }

    
    if (landingTerm) {
      $('#utm_div').append("<input id='landingTerm' value='" + landingTerm + "' type='hidden'></input>");
    }
    
    if (landingContent) {
      $('#utm_div').append("<input id='landingContent' value='" + landingContent + "' type='hidden'></input>");
    }
    
    if (landingIP) {
      $('#utm_div').append("<input id='landingIP' value='" + landingIP + "' type='hidden'></input>");
    }

    var hutk = '';
    var dadosInternos =
      '999=' + "999"
      + '&landing=' + lpNome
      + '&ies=' + "UJ"
      + '&utmSource=' + landingSource
      + '&utmMedium=' + landingMedium
      + '&utmTerm=' + landingTerm
      + '&utmContent=' + landingContent
      + '&utmIP=' + landingIP
      + '&tipo=' + tipo
      + '&modal=' + modal
      + '&campus=' + campus
      + '&curso=' + curso
      + '&nome=' + nome
      + '&email=' + email
      + '&cpf=' + cpf
      + '&celular=' + cel
      + '&empresa=' + "."
      + '&hutk=' + hutk
      + '&url=' + encodeURIComponent(landingUrl)
      + '&forma_contato=' + encodeURIComponent(formaContato)
      + '';

    var dadosHub =
      '999=' + "999"
      + '&landing=' + lpNome
      + '&ies=' + "UJ"
      + '&utmSource=' + landingSource
      + '&utmMedium=' + landingMedium
      + '&utmTerm=' + landingTerm
      + '&utmContent=' + landingContent
      + '&utmIP=' + landingIP
      + '&tipo=' + tipo
      + '&modal=' + modal
      + '&campus=' + campus
      + '&curso=' + curso
      + '&nome=' + nome
      + '&email=' + email
      + '&cpf=' + cpf
      + '&celular=' + cel
      + '&empresa=' + "."
      + '&hutk=' + hutk
      + '&url_request=' + encodeURIComponent(landingUrl)
      + '&forma_contato=' + encodeURIComponent(formaContato)
      + '';

    console.log(dadosHub);

    
    $.ajax({
      type: "POST",
      async: false,
      url: "https://recursoslab.com/API/leadsInternos/UJ/control/cadLead.php",
      data: dadosInternos
    });

    
    $.ajax({
      type: "POST",
      async: false,
      url: "https://recursoslab.com/API/Hubspot/contact.php",
      data: dadosHub
    });

    
    dataLayer.push({
      "event": "DATA_SEND",
      "modalidad": modal,
      "programa": cursoID,
      "type": tipo,
      "ingresso": lpNome,
    });

    $('#feedbackRodape').show();
  }