/* Ajustes de página — versão enxuta: um único observer e passes debounced */
(function () {
  "use strict";

  var BEBAS = "bebas-neue-pro";

  // ---------------------------------------------------------------------------
  // Imagem do ebook (executa uma vez)
  // ---------------------------------------------------------------------------
  function trocarImagem() {
    var tituloEbook = document.querySelectorAll(".centro_carreiras_4_content_title");
    for (var i = 0; i < tituloEbook.length; i++) {
      tituloEbook[i].style.marginTop = "-29px";
    }

    var imagens = document.querySelectorAll(".centro_carreiras_4_content_image");
    for (var j = 0; j < imagens.length; j++) {
      imagens[j].src = "https://wwwhml.unijorge.edu.br/wp-content/uploads/2026/08/carreira-executiva-foto-blog-UJ.webp";
      imagens[j].style.maxHeight = "350px";
      imagens[j].style.height = "350px";
    }
  }

  // ---------------------------------------------------------------------------
  // Regras de estilo (seletor, propriedades, usar true = !important)
  // ---------------------------------------------------------------------------
  var REGRAS = [
    [".tabs-video .campus__link", { "font-family": BEBAS }, true],
    [".course-about__title", { "font-family": BEBAS, "font-size": "90px", "margin-bottom": "-20px", "margin-top": "-50px" }, true],
    [".course-coordinators__item .item__label", { "font-family": BEBAS }, true],
    [".course-coordinators__item .item__title", { "font-family": BEBAS, "margin-left": "20px", "margin-top": "-39px", "margin-bottom": "-10px" }, true],
    [".presentation__infos p, .presentation__campus-list p", { "font-family": BEBAS, "font-size": "20px", "margin-right": "20px" }, true],
    [".presentation__infos span", { "font-family": BEBAS, "font-size": "30px" }, true],
    [".differentials__title", { "font-family": BEBAS, "font-size": "40px", "margin-top": "-20px" }, true],
    [".course-entry__item .item__title", { "font-family": BEBAS }, true],
    [".registration__text", { "font-family": BEBAS, "font-size": "25px" }, true],
    [".doubt__links a", { "font-family": BEBAS, "font-size": "20px" }, true],
    [".doubt__title", { "font-family": BEBAS, "font-size": "42px" }, true],
    [".item__header", { "font-family": BEBAS }, true],
    [".centro_carreiras_2_card_subtitle", { "font-size": "18px" }, true],
    [".template__subtitle", { "font-size": "40px" }, true],
    [".graduation__tab__title", { "font-family": BEBAS }, true],
    [".pos-graduation-intro2 h4", { "font-family": BEBAS, "font-size": "28px" }, true],
    [".item__name__name", { "font-family": BEBAS }, true],
    ["#regulamentosP b", { "font-family": BEBAS, "font-size": "40px" }, true],
    [".header__menu .menu__title", { "font-size": "16px" }, true],
    [".course-plans__title", { "font-family": BEBAS, "margin-bottom": "-50px", "margin-top": "-30px" }, true],
    [".investment__title", { "font-family": BEBAS, "margin-bottom": "-6px", "margin-top": "-30px" }, true],
    [".regulation__title", { "font-family": BEBAS }, true],
    [".course-steps__title", { "font-family": BEBAS, "margin-bottom": "-6px" }, true],
    [".step__title", { "margin-top": "-30px" }, true],
    [".course-methodology__title", { "font-family": BEBAS, "line-height": "70px" }, true],
    [".modern__title", { "font-family": BEBAS, "line-height": "70px" }, true],
    [".course-entry__title", { "font-family": BEBAS, "line-height": "70px" }, true],
    [".course-plans__info > .info__title", { "line-height": "0.6" }, true],
    // sem !important
    [".item__schedule", { "width": "120%" }, false],
    [".presentation__campus-list .campus-list__item .item__name", { "float": "left" }, false]
  ];

  function aplicarProps(el, props, importante) {
    var prio = importante ? "important" : "";
    for (var prop in props) {
      if (!Object.prototype.hasOwnProperty.call(props, prop)) continue;
      var valor = props[prop];
      if (el.style.getPropertyValue(prop) === valor && el.style.getPropertyPriority(prop) === prio) continue;
      el.style.setProperty(prop, valor, prio);
    }
  }

  function aplicarLabel(el) {
    if (el.style.getPropertyValue("font-family") === BEBAS) return;
    if (el.textContent && el.textContent.indexOf("Campus") !== -1) {
      aplicarProps(el, { "font-family": BEBAS }, true);
    }
  }

  function aplicarTitulo(el) {
    aplicarProps(el, { "font-family": BEBAS }, true);
  }

  // aplica tudo o que diz respeito a um único elemento (usado quando só a class muda)
  function aplicarEm(el) {
    if (!el || el.nodeType !== 1) return;
    for (var i = 0; i < REGRAS.length; i++) {
      if (el.matches && el.matches(REGRAS[i][0])) {
        aplicarProps(el, REGRAS[i][1], REGRAS[i][2]);
      }
    }
    if (el.tagName === "LABEL") aplicarLabel(el);
    else if (el.closest) {
      var label = el.closest("label");
      if (label) aplicarLabel(label);
    }
    if (/title/i.test(el.getAttribute("class") || "")) aplicarTitulo(el);
  }

  // aplica as regras só na subárvore que acabou de ser inserida
  function aplicarSubarvore(root) {
    aplicarEm(root);

    for (var i = 0; i < REGRAS.length; i++) {
      var nos = root.querySelectorAll(REGRAS[i][0]);
      for (var j = 0; j < nos.length; j++) {
        aplicarProps(nos[j], REGRAS[i][1], REGRAS[i][2]);
      }
    }

    var labels = root.querySelectorAll("label");
    for (var k = 0; k < labels.length; k++) aplicarLabel(labels[k]);

    var titulos = root.querySelectorAll('[class*="title" i]');
    for (var t = 0; t < titulos.length; t++) aplicarTitulo(titulos[t]);
  }

  // varredura completa: só no início, no load, no pageshow e no passe de 2s
  function aplicarRegras() {
    for (var i = 0; i < REGRAS.length; i++) {
      var nos = document.querySelectorAll(REGRAS[i][0]);
      for (var j = 0; j < nos.length; j++) {
        aplicarProps(nos[j], REGRAS[i][1], REGRAS[i][2]);
      }
    }
  }

  function aplicarLabelsCampus() {
    var labels = document.querySelectorAll("label");
    for (var i = 0; i < labels.length; i++) aplicarLabel(labels[i]);
  }

  function aplicarTitulosGenericos() {
    var nos = document.querySelectorAll('[class*="title" i]');
    for (var i = 0; i < nos.length; i++) aplicarTitulo(nos[i]);
  }

  // ---------------------------------------------------------------------------
  // Agendadores: a mutação só entra na fila; um passe aplica apenas o que mudou
  // ---------------------------------------------------------------------------
  var LIMITE_FILA = 150;
  var estilosTimer = null;
  var campiTimer = null;
  var pendentes = new Set();
  var alterados = new Set();
  var varrerTudo = false;

  function aplicarTudo() {
    if (estilosTimer) {
      clearTimeout(estilosTimer);
      estilosTimer = null;
    }
    pendentes.clear();
    alterados.clear();
    varrerTudo = false;
    if (!document.body) return;
    aplicarRegras();
    aplicarLabelsCampus();
    aplicarTitulosGenericos();
  }

  function processarPendencias() {
    estilosTimer = null;

    if (varrerTudo) {
      aplicarTudo();
      return;
    }

    var novos = pendentes;
    var mudados = alterados;
    pendentes = new Set();
    alterados = new Set();

    novos.forEach(function (n) {
      if (n.isConnected) aplicarSubarvore(n);
    });

    mudados.forEach(function (n) {
      if (n.isConnected) aplicarEm(n);
    });
  }

  function agendarEstilos() {
    if (estilosTimer) return;
    estilosTimer = setTimeout(processarPendencias, 250);
  }

  function agendarCampi() {
    if (campiTimer) return;
    campiTimer = setTimeout(verificarCampi, 300);
  }

  // ---------------------------------------------------------------------------
  // Ordenação e paginação dos campi
  // ---------------------------------------------------------------------------

  var PAGE_SIZE = 5;
  var allBlocks = [];
  var visibleCount = PAGE_SIZE;
  var fetchToken = 0;

  function sortKey(name) {
    return name
      .replace(/\s+/g, " ")
      .trim()
      .replace(/^(unidade|campus)\b[\s:\-–—]*/i, "")
      .trim();
  }

  function fetchAll() {
    var cityInput = document.querySelector('[name="city"]');
    var orderSelect = document.querySelector('[name="order-by"]');
    var ajaxUrl =
      (window.WPAJAX && window.WPAJAX.ajaxUrl) ||
      (window.wpAjax && window.wpAjax.ajaxUrl) ||
      "/wp-admin/admin-ajax.php";
    var body = new URLSearchParams();

    body.set("action", "filter");
    body.set("postType", "campi-polos");
    body.set("orderBy", orderSelect ? orderSelect.value : "ASC");
    body.set("cityName", cityInput ? cityInput.value : "");
    body.set("loadMore", "1");
    body.set("numberPosts", "9999");

    return fetch(ajaxUrl, {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: body.toString()
    }).then(function (response) {
      return response.text();
    });
  }

  function parseBlocks(html) {
    var holder = document.createElement("div");
    holder.innerHTML = html;

    return Array.from(holder.querySelectorAll(".campi__item"))
      .map(function (item) {
        var previous = item.previousElementSibling;
        var nameEl = item.querySelector(".item__name .item__name__name");
        return {
          item: item,
          paragrafo: previous && previous.classList.contains("campi__paragrafo") ? previous : null,
          key: sortKey(nameEl ? nameEl.textContent || "" : "")
        };
      })
      .sort(function (a, b) {
        if (!a.key && b.key) return 1;
        if (a.key && !b.key) return -1;
        return a.key.localeCompare(b.key, "pt-BR", { sensitivity: "base", numeric: true });
      });
  }

  function render() {
    var grid = document.querySelector(".campi__grid");
    if (!grid || !allBlocks.length) return;

    var owned = new Set();
    for (var i = 0; i < allBlocks.length; i++) {
      owned.add(allBlocks[i].item);
      if (allBlocks[i].paragrafo) owned.add(allBlocks[i].paragrafo);
    }

    var atuais = grid.querySelectorAll(".campi__item, .campi__paragrafo");
    for (var j = 0; j < atuais.length; j++) {
      if (!owned.has(atuais[j])) atuais[j].remove();
    }

    var button = grid.querySelector(".campi__more");

    for (var k = 0; k < allBlocks.length; k++) {
      var block = allBlocks[k];
      var show = k < visibleCount;

      if (block.paragrafo) {
        block.paragrafo.style.display = show ? "" : "none";
        grid.insertBefore(block.paragrafo, button);
      }

      block.item.style.display = show ? "" : "none";
      grid.insertBefore(block.item, button);
    }

    if (button) {
      button.removeAttribute("data-load-more");
      button.style.display = visibleCount >= allBlocks.length ? "none" : "";
      grid.appendChild(button);
    }
  }

  function loadAll() {
    var token = ++fetchToken;

    fetchAll().then(function (html) {
      if (token !== fetchToken) return;
      allBlocks = parseBlocks(html);
      render();
    });
  }

  function verificarCampi() {
    campiTimer = null;
    var grid = document.querySelector(".campi__grid");
    if (!grid || !allBlocks.length) return;

    var itens = grid.querySelectorAll(".campi__item");
    for (var i = 0; i < itens.length; i++) {
      var achou = false;
      for (var j = 0; j < allBlocks.length; j++) {
        if (allBlocks[j].item === itens[i]) { achou = true; break; }
      }
      if (!achou) { loadAll(); return; }
    }
  }

  document.addEventListener("click", function (event) {
    var button = event.target.closest(".campi__more");
    if (!button || !button.closest(".campi__grid")) return;

    event.preventDefault();
    event.stopPropagation();
    visibleCount += PAGE_SIZE;
    render();
  }, true);

  // ---------------------------------------------------------------------------
  // Único observer: só sinaliza o que mudou; o trabalho roda no debounce
  // ---------------------------------------------------------------------------
  function observar() {
    if (!document.body) return;

    new MutationObserver(function (muts) {
      var achouEstilo = false;
      var achouCampi = false;

      for (var i = 0; i < muts.length; i++) {
        var m = muts[i];

        if (m.type === "childList") {
          var nodes = m.addedNodes;
          var temTexto = false;
          for (var j = 0; j < nodes.length; j++) {
            var no = nodes[j];
            if (no.nodeType === 1) {
              pendentes.add(no);
              achouEstilo = true;
            } else if (no.nodeType === 3) {
              temTexto = true;
            }
          }
          if (temTexto && m.target && m.target.nodeType === 1) {
            alterados.add(m.target);
            achouEstilo = true;
          }
        } else if (m.attributeName === "class" && m.target.nodeType === 1) {
          alterados.add(m.target);
          achouEstilo = true;
        }

        if (!achouCampi && m.target && m.target.nodeType === 1 && m.target.closest) {
          if (m.target.closest(".campi__grid")) achouCampi = true;
        }
      }

      if (achouEstilo) {
        if (pendentes.size + alterados.size > LIMITE_FILA) {
          varrerTudo = true;
          pendentes.clear();
          alterados.clear();
        }
        agendarEstilos();
      }
      if (achouCampi) agendarCampi();
    }).observe(document.body, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ["class"]
    });
  }

  function iniciar() {
    trocarImagem();
    observar();
    aplicarTudo();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", iniciar);
  } else {
    iniciar();
  }

  window.addEventListener("load", aplicarTudo);
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) aplicarTudo();
  });

  // conteúdo tardio (mesmo atraso do original)
  setTimeout(aplicarTudo, 3000);
  setTimeout(function () {
    var shown = document.querySelectorAll(".campi__grid .campi__item").length;
    if (shown > PAGE_SIZE) visibleCount = shown;
    loadAll();
  }, 2000);
})();


/* =========================================================================
   MENU -> LISTAGEM DE CURSOS  (com trigger real no select)
   Parte 1: clique no menu  -> /listagem-de-cursos/?modality=TEXTO
   Parte 2: na listagem     -> dispara clique + seleção na modalidade
   Cole em todas as páginas. Ligue CFG.debug para ver o diagnóstico.
   ========================================================================= */
(function () {
  'use strict';

  var CFG = {
    destino:       'https://www.unijorge.edu.br/listagem-de-cursos/',
    param:         'modality',
    storageKey:    'uj_modality',
    paginaDestino: '/listagem-de-cursos',
    menuSelector:  '.header__menu .menu__item .menu__content .list__item ul li a',
    abrirPicker:   false,   // true = tenta select.showPicker() (abre o dropdown nativo)
    botaoFiltrar:  '',      // ex.: 'button[type="submit"]' clicado após selecionar
    debug:         true
  };

  /* ------------------------------ utils ------------------------------- */
  function norm(t) {
    return (t == null ? '' : String(t)).normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, ' ').trim().toLowerCase();
  }
  function log() {
    if (!CFG.debug || !window.console) return;
    console.log.apply(console, ['%c[menu→cursos]', 'color:#0a0'].concat([].slice.call(arguments)));
  }
  function salvar(v)   { try { sessionStorage.setItem(CFG.storageKey, v); } catch (e) {} }
  function recuperar() { try { return sessionStorage.getItem(CFG.storageKey); } catch (e) { return null; } }
  function limpar()    { try { sessionStorage.removeItem(CFG.storageKey); } catch (e) {} }
  function visivel(el) {
    if (!el || !el.getBoundingClientRect) return false;
    var r = el.getBoundingClientRect(), s = getComputedStyle(el);
    return r.width > 1 && r.height > 1 && s.display !== 'none' &&
           s.visibility !== 'hidden' && parseFloat(s.opacity) > 0;
  }
  /* busca em shadow DOM também */
  function deepAll(sel, root, out) {
    root = root || document; out = out || [];
    try { [].forEach.call(root.querySelectorAll(sel), function (n) { out.push(n); }); } catch (e) {}
    try {
      [].forEach.call(root.querySelectorAll('*'), function (n) {
        if (n.shadowRoot) deepAll(sel, n.shadowRoot, out);
      });
    } catch (e) {}
    return out;
  }

  /* ====================== PARTE 1 — CLIQUE NO MENU ====================== */
  document.addEventListener('click', function (ev) {
    var link = ev.target && ev.target.closest ? ev.target.closest(CFG.menuSelector) : null;
    if (!link) return;
    var texto = (link.textContent || '').replace(/\s+/g, ' ').trim();
    if (!texto) return;

    salvar(texto);
    ev.preventDefault(); ev.stopPropagation(); ev.stopImmediatePropagation();
    log('menu clicado:', texto);
    window.location.href = CFG.destino + '?' + CFG.param + '=' + encodeURIComponent(texto);
  }, true);

  /* ==================== PARTE 2 — TRIGGER NO SELECT ==================== */

  /* clique "humano" com coordenadas reais */
  function cliqueHumano(el) {
    if (!el) return;
    var r;
    try { r = el.getBoundingClientRect(); } catch (e) { r = { left: 0, top: 0, width: 0, height: 0 }; }
    var x = Math.round(r.left + r.width / 2), y = Math.round(r.top + r.height / 2);
    var base = {
      bubbles: true, cancelable: true, composed: true, view: window,
      clientX: x, clientY: y, screenX: x, screenY: y, button: 0, buttons: 0, detail: 1
    };
    ['pointerover', 'pointerdown', 'mousedown', 'pointerup', 'mouseup', 'click'].forEach(function (t) {
      var Ctor = /^pointer/.test(t) ? (window.PointerEvent || window.MouseEvent) : window.MouseEvent;
      try { el.dispatchEvent(new Ctor(t, base)); } catch (e) {}
    });
    try { el.click && el.click(); } catch (e) {}
  }

  function disparar(el, tipos) {
    tipos.forEach(function (tipo) {
      var ev;
      try { ev = new Event(tipo, { bubbles: true, cancelable: true, composed: true }); }
      catch (e) { ev = document.createEvent('HTMLEvents'); ev.initEvent(tipo, true, true); }
      try { el.dispatchEvent(ev); } catch (e) {}
      /* handlers globais que escutam no document/window */
      try { document.dispatchEvent(new Event(tipo, { bubbles: true })); } catch (e) {}
      try { window.dispatchEvent(new Event(tipo)); } catch (e) {}
    });
  }

  function escreverValor(select, valor) {
    var proto = window.HTMLSelectElement && window.HTMLSelectElement.prototype;
    var desc  = proto && Object.getOwnPropertyDescriptor(proto, 'value');
    try {
      if (desc && desc.set) desc.set.call(select, valor);
      else select.value = valor;
    } catch (e) { try { select.value = valor; } catch (_) {} }
  }

  function naPaginaDeDestino() {
    return window.location.pathname.indexOf(CFG.paginaDestino) !== -1;
  }
  function textoAlvo() {
    var v = null;
    try { v = new URLSearchParams(window.location.search).get(CFG.param); } catch (e) {}
    return norm(v || recuperar() || '') || null;
  }

  /* escolhe o select mais provável (modalidade) */
  function acharSelect() {
    var todos = deepAll('select').filter(visivel);
    if (!todos.length) return null;
    var pontuados = todos.map(function (s) {
      var id = ((s.id || '') + ' ' + (s.name || '') + ' ' +
                (s.getAttribute('aria-label') || '') + ' ' +
                (s.getAttribute('data-name') || '') + ' ' +
                (s.getAttribute('data-testid') || '')).toLowerCase();
      var p = 0;
      if (/modal/.test(id)) p += 100;
      if (/modal/.test((s.closest('form, [class*="filter"], [class*="filtro"]') || {}).className || '')) p += 10;
      if (s.options && s.options.length > 1) p += 5;
      return { s: s, p: p };
    }).sort(function (a, b) { return b.p - a.p; });
    log('selects encontrados:', pontuados.map(function (o) { return o.s.id || o.s.name || '(sem id)'; }));
    return pontuados[0].s;
  }

  function acharOpcao(select, alvo) {
    var opts = [].slice.call(select.options || []).filter(function (o) { return !o.disabled; });
    if (!opts.length) return null;
    function txt(o) { return norm(o.textContent); }
    function val(o) { return norm(o.value); }

    var exato = opts.filter(function (o) { return val(o) === alvo || txt(o) === alvo; })[0];
    if (exato) return exato;

    var contem = opts.filter(function (o) {
      var v = val(o), t = txt(o);
      return (v && (v.indexOf(alvo) !== -1 || alvo.indexOf(v) !== -1)) ||
             (t && (t.indexOf(alvo) !== -1 || alvo.indexOf(t) !== -1));
    })[0];
    if (contem) return contem;

    log('NENHUMA opção casou com "' + alvo + '". Opções disponíveis:',
        opts.map(function (o) { return '[' + o.value + '] ' + o.textContent.trim(); }));
    return null;
  }

  /* ---------- sequência de trigger completa no select nativo ---------- */
  function triggerSelect(select, opt, cb) {
    log('trigger no select:', select.id || select.name, '->', opt.textContent.trim(), '(' + opt.value + ')');

    try { select.scrollIntoView({ block: 'center', behavior: 'instant' }); } catch (e) {}
    try { select.focus({ preventScroll: true }); } catch (e) { try { select.focus(); } catch (_) {} }

    cliqueHumano(select);                        /* abre / ativa o select */

    if (CFG.abrirPicker) {                       /* opcional: abre o dropdown nativo */
      try { select.showPicker && select.showPicker(); } catch (e) { log('showPicker bloqueado:', e.name); }
    }

    /* marca a opção por todos os caminhos possíveis */
    try { [].forEach.call(select.options, function (o) { o.selected = (o === opt); }); } catch (e) {}
    try { select.selectedIndex = opt.index; } catch (e) {}
    escreverValor(select, opt.value);

    cliqueHumano(opt);                           /* funciona em widgets custom */
    disparar(select, ['input', 'change']);

    /* jQuery, se o site usar */
    if (window.jQuery) {
      try { window.jQuery(select).val(opt.value).trigger('change'); log('jQuery.trigger(change)'); } catch (e) {}
      try { window.jQuery(select).trigger('input'); } catch (e) {}
    }

    setTimeout(function () {
      var ok = String(select.value) === String(opt.value);
      if (!ok) {
        log('framework reverteu — reaplicando');
        try { select.selectedIndex = opt.index; } catch (e) {}
        escreverValor(select, opt.value);
        disparar(select, ['change']);
      }
      try { select.blur(); } catch (e) {}
      cb(ok);
    }, 450);
  }

  /* ---------- fallback: widget custom / botões de modalidade ---------- */
  function tentarWidgetCustom(alvo, cb) {
    var gatilhos = deepAll('[role="combobox"], [aria-haspopup="listbox"], ' +
      'button[class*="select"], [class*="dropdown"] [class*="trigger"], [class*="select"] [class*="control"]')
      .filter(visivel);

    log('gatilhos custom encontrados:', gatilhos.length);

    if (!gatilhos.length) return cb(false);

    var g = gatilhos[0];
    try { g.scrollIntoView({ block: 'center' }); } catch (e) {}
    cliqueHumano(g);

    setTimeout(function () {
      var opcoes = deepAll('[role="option"], [role="menuitem"], li[class*="option"], ' +
                           'div[class*="option"], li[class*="item"], button[class*="option"]')
        .filter(visivel);

      var alvoEl = opcoes.filter(function (el) { return norm(el.textContent) === alvo; })[0] ||
                   opcoes.filter(function (el) {
                     var t = norm(el.textContent);
                     return t && (t.indexOf(alvo) !== -1 || alvo.indexOf(t) !== -1);
                   })[0];

      if (!alvoEl) {
        log('opções do widget:', opcoes.map(function (o) { return o.textContent.trim(); }));
        return cb(false);
      }
      log('clicando opção do widget:', alvoEl.textContent.trim());
      cliqueHumano(alvoEl);
      disparar(alvoEl, ['input', 'change']);
      cb(true);
    }, 400);
  }

  /* fallback extra: modalidade como botões/abas/chips */
  function tentarBotoes(alvo) {
    var candidatos = deepAll('button, a[role="tab"], [role="tab"], label, [class*="chip"]')
      .filter(visivel)
      .filter(function (el) {
        var t = norm(el.textContent);
        return t && (t === alvo || t.indexOf(alvo) !== -1);
      });
    if (!candidatos.length) return false;
    log('clicando filtro em botão/aba:', candidatos[0].textContent.trim());
    cliqueHumano(candidatos[0]);
    return true;
  }

  function clicarNoFiltro() {
    if (!CFG.botaoFiltrar) return;
    var b = document.querySelector(CFG.botaoFiltrar);
    if (b) { log('clicando botão filtrar'); cliqueHumano(b); }
  }

  /* ------------------------------ loop -------------------------------- */
  var tentativas = 0, MAX = 45, rodando = false, concluido = false;

  function tentar() {
    if (concluido) return;

    var alvo = window.__ujAlvo || textoAlvo();
    if (!alvo) { log('sem modalidade alvo (nem na URL nem no storage)'); return; }

    var sel = acharSelect();

    /* 1) select nativo com a opção disponível */
    if (sel) {
      var opt = acharOpcao(sel, alvo);
      if (opt) {
        return triggerSelect(sel, opt, function (ok) {
          log('resultado do select:', ok);
          clicarNoFiltro();
          concluido = ok; limpar();
          if (!ok && ++tentativas < MAX) setTimeout(tentar, 500);
        });
      }
      if (sel.options && sel.options.length <= 1) log('select ainda sem opções, aguardando...');
    }

    /* 2) depois de algumas tentativas, tenta widget custom e botões */
    if (tentativas === 8) {
      return tentarWidgetCustom(alvo, function (ok) {
        if (ok) { log('widget custom OK'); clicarNoFiltro(); concluido = true; limpar(); return; }
        if (tentarBotoes(alvo)) { concluido = true; limpar(); return; }
        if (++tentativas < MAX) setTimeout(tentar, 500);
      });
    }

    if (++tentativas < MAX) setTimeout(tentar, 350);
    else log('desisti após ' + MAX + ' tentativas. Rode __ujDiagnostico() e envie a saída.');
  }

  function iniciar() {
    if (!naPaginaDeDestino()) return;
    if (rodando) return;
    rodando = true;

    /* espera o select existir (DOM direto, AJAX, ou via MutationObserver) */
    var obs = new MutationObserver(function () { tentar(); });
    try { obs.observe(document.documentElement, { childList: true, subtree: true }); } catch (e) {}
    setTimeout(tentar, 300);
    setTimeout(function () { try { obs.disconnect(); } catch (e) {} }, 20000);
  }

  /* ------------------ API manual + diagnóstico ------------------------ */
  window.__ujDiagnostico = function () {
    var sels = deepAll('select');
    console.log('URL:', location.href);
    console.log('selects:', sels.length);
    sels.forEach(function (s, i) {
      console.group('#' + i, s.id || s.name || '(sem id)', 'visível:', visivel(s));
      console.log('atributos:', [].slice.call(s.attributes).map(function (a) { return a.name + '=' + a.value; }).join(' '));
      console.log('opções:', [].slice.call(s.options).map(function (o) { return '[' + o.value + '] ' + o.textContent.trim(); }));
      console.groupEnd();
    });
    var combos = deepAll('[role="combobox"], [aria-haspopup="listbox"]');
    console.log('comboboxes custom:', combos.length, combos);
    return sels;
  };
  window.__ujForcar = function (texto) {   /* ex.: __ujForcar('EAD') */
    window.__ujAlvo = norm(texto || '');
    concluido = false; tentativas = 0; tentar();
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
  else iniciar();
})();


////////////////////////////////////////////////////////////////////////////////////////////////

// remove itens do footer com link quebrado
window.onload = function() {
  document.querySelector(".footer__contact__colaborador__link:nth-child(1)").remove();
  document.querySelector(".footer__contact__colaborador__app").remove();
};
// remove itens do footer com link quebrado


// https://wwwdev.unijorge.edu.br/wp-content/uploads/rocket.html (LIMPA O CACHE WP ROCKET)







// Consultei a listagem de cursos da Unijorge. Ela mostra 82 resultados de graduação. Abaixo, agrupei os cursos pelas modalidades exibidas nos cartões do site.

// Listados em uma única modalidade
// A Distância (21 resultados): Administração Pública, Agronegócio, Artes Visuais, Banco de Dados, Ciências Econômicas*, Comércio Exterior, Educação Especial, Gestão Comercial, Gestão da Qualidade, Gestão da Tecnologia da Informação, Gestão de Produção Industrial, Gestão Financeira, Investigação Forense e Perícia Criminal, Marketing, Marketing Digital, Negócios Imobiliários, Processos, Gerenciais, Segurança no Trabalho, Segurança Pública, Serviços Jurídicos Cartorários e Notariais e Teologia.

// Presencial (8 resultados): Cinema e Audiovisual, Design Gráfico*, Direito, Enfermagem, Engenharia de Software, Odontologia, Psicologia e Psicomotricidade.

// Semipresencial (24 resultados): Acupuntura, Ciências Biológicas, Ciências Econômicas*, Curso Superior de Tecnologia em Segurança Cibernética, Educação Física – Licenciatura, Engenharia de Petróleo e Gás, Engenharia Mecatrônica, Estética e Cosmética, Farmácia, Filosofia, Geografia, Gerontologia, Gestão de Tecnologia da Informação, Gestão Hospitalar, História – Licenciatura, Letras – Língua Portuguesa – Licenciatura, Letras – Português e Inglês – Licenciatura, Matemática, Pedagogia – Licenciatura, Psicopedagogia (aparece em dois resultados), Química, Radiologia e Serviço Social.

// Listados em mais de uma modalidade
// A Distância, Presencial e Semipresencial: Administração, Análise e Desenvolvimento de Sistemas, Ciência de Dados e Inteligência Artificial, Ciências Contábeis e Sistemas de Informação.
// Presencial e Semipresencial: Arquitetura e Urbanismo, Biomedicina, Educação Física, Engenharia Ambiental e Sanitária, Engenharia Civil, Engenharia da Computação, Engenharia de Produção, Engenharia Elétrica, Engenharia Mecânica, Fisioterapia, Fonoaudiologia, Gestão de Recursos Humanos, Medicina Veterinária, Nutrição e Terapia Ocupacional.
// A Distância e Presencial: Ciência da Computação, Jornalismo, Publicidade e Propaganda e Relações Internacionais.
// A Distância e Semipresencial: CST em Ciência de Dados e IA, Design Gráfico, Gestão Ambiental, Gestão Pública e Logística.
// Observação: há nomes repetidos em cadastros diferentes. Ciências Econômicas aparece em resultados separados como A Distância e Semipresencial; Design Gráfico aparece como Presencial em um resultado e A Distância/Semipresencial em outro. Psicopedagogia aparece duas vezes, ambas como Semipresencial. Portanto, os 82 resultados não correspondem a 82 nomes distintos.











/* ============================================================================
   INICIO BLOCO anti-termo  (pode apagar daqui até "FIM BLOCO anti-termo")
   ============================================================================

   O QUE FAZ
   --------
   Assim que a página carrega, varre todo o documento e DESTRÓI de verdade
   (removeChild, não é display:none) qualquer coisa que cite o termo alvo,
   definido em CONFIG.TERMO. Remove:
     - elementos com o termo em QUALQUER atributo (href, src, class, style,
       data-*, title, alt, ...);
     - elementos cujo texto direto ou comentário filho contenha o termo;
     - nós de comentário HTML que citem o termo — deixam de existir no DOM.

   IMPORTANTE SOBRE "VER CÓDIGO-FONTE"
   ----------------------------------
   Isto limpa o DOM: o que aparece no Inspect / Elements desaparece. Não é
   possível esconder do "Exibir código-fonte" (Ctrl+U): esse comando baixa de
   novo o HTML original do servidor, e JavaScript não altera o que já veio na
   resposta. Para o termo não existir nem no código-fonte, a remoção tem que
   ser feita no servidor (PHP do tema, filtro de conteúdo, etc.).

   COMO DESLIGAR / ROLLBACK
   ------------------------
   1) Rápido e reversível: mude ATIVO para false na CONFIG abaixo.
   2) Definitivo: apague todo este bloco, do comentário
      "INICIO BLOCO anti-termo" até "FIM BLOCO anti-termo".
   3) Em runtime, pelo console do navegador:
        window.__ujAntiTermoParar()   // para a varredura e o observer
        window.__ujAntiTermo()        // roda uma varredura manual
        window.__ujAntiTermoTotal()   // quantos nós foram destruídos

   Este bloco é 100% independente: não usa nada declarado acima no arquivo e
   nenhuma outra parte do stylewww.js foi alterada.

   REGRAS DE COMPARAÇÃO
   --------------------
   - Compara sem case e por substring: pega qualquer variação, inclusive
     dentro de URLs completas.
   - O termo é montado em partes na CONFIG de propósito, para não aparecer
     escrito neste arquivo.
   - Nunca destrói html, body nem head (CONFIG.PROTEGIDOS).

   COMPORTAMENTO
   -------------
   - Como destrói o elemento inteiro, se o termo estiver num card ou numa
     linha de tabela, o card/linha vai embora junto (é o esperado).
   - O observer pega conteúdo injetado depois (AJAX, Elementor, etc.).
   ========================================================================== */

(function () {
  "use strict";

  /* ------------------------------- CONFIG --------------------------------- */
  var CONFIG = {
    // DESLIGADO por padrão: o bloco do functions.php já limpa o HTML na
    // origem. Ligue (true) só se existir conteúdo injetado por JS depois do
    // load — foi este bloco que derrubou o CSS.
    ATIVO: false,

    TERMO: "ly" + "ce" + "um",       // termo varrido (montado em partes de propósito)
    MASCARA: "***",                  // texto que substitui o termo

    REMOVER_COMENTARIOS: true,       // destrói nós de comentário que citam o termo
    OBSERVAR_MUDANCAS: true,         // continua limpando conteúdo carregado depois
    DEBOUNCE: 150,                   // debounce do observer (ms)

    // SEGURANÇA: com MODO_SEGURO ligado, blocos grandes (wrapper do layout)
    // e tags críticas de CSS/JS NÃO são destruídos — o termo é mascarado no
    // lugar. Sem isso, apagar um <style> ou um wrapper colapsa a página.
    MODO_SEGURO: true,
    NAO_DESTRUIR_ACIMA_DE: 50,       // acima de N descendentes: só mascara
    LIMPAR_EM_VEZ_DE_DESTRUIR: {
      STYLE: 1, LINK: 1, SCRIPT: 1, NOSCRIPT: 1, TEMPLATE: 1, META: 1
    },

    PROTEGIDOS: { HTML: 1, BODY: 1, HEAD: 1 }  // nunca destruir estes
  };

  if (!CONFIG.ATIVO) return;
  if (window.__ujAntiTermoAtivo) return; // evita carregar duas vezes
  window.__ujAntiTermoAtivo = true;

  var TERMO = String(CONFIG.TERMO).toLowerCase();
  var removidos = 0;
  var observer = null;
  var agendado = false;

  /* ----------------------------- UTILIDADES ------------------------------- */

  function contemTermo(valor) {
    if (!valor || typeof valor !== "string") return false;
    return valor.toLowerCase().indexOf(TERMO) !== -1;
  }

  function destruir(el) {
    if (!el || !el.parentNode) return false;
    if (el.tagName === "HTML" || el.tagName === "BODY" || el.tagName === "HEAD") return false;

    try {
      el.parentNode.removeChild(el);
      removidos++;
      return true;
    } catch (e) {
      return false;
    }
  }

  /* ------------------- PASSE 1: destruir nós de comentário ---------------- */
  /* Comentário não pode ter o texto "limpo", então o nó vai embora inteiro:
     deixa de existir no DOM (some do Inspect).                              */

  function removerComentarios(raiz) {
    if (!CONFIG.REMOVER_COMENTARIOS) return;
    if (typeof document.createTreeWalker !== "function") return;

    raiz = raiz || document.documentElement;
    if (!raiz) return;

    var walker = document.createTreeWalker(raiz, NodeFilter.SHOW_COMMENT, null, false);
    var achados = [];
    var no;

    while ((no = walker.nextNode())) {
      if (contemTermo(no.nodeValue)) achados.push(no);
    }

    for (var i = 0; i < achados.length; i++) {
      var pai = achados[i].parentNode;
      if (!pai) continue;

      try {
        pai.removeChild(achados[i]);
        removidos++;
      } catch (e) {}
    }
  }

  /* ------------- PASSE 2: destruir elementos que citam o termo ------------ */
  /* Um elemento é destruído quando:
       - QUALQUER atributo (href, src, class, style, data-*, title, alt...)
         contém o termo; ou
       - algum nó de texto/comentário FILHO DIRETO contém o termo.
     Olhar só os filhos diretos garante destruir o menor bloco possível, em
     vez de <main> inteiro (que "contém" o termo apenas por herança).        */

  function elementoContemTermo(el) {
    if (!el || el.nodeType !== 1) return false;

    var attrs = el.attributes || [];
    for (var a = 0; a < attrs.length; a++) {
      if (contemTermo(attrs[a].value)) return true;
    }

    var filhos = el.childNodes || [];
    for (var c = 0; c < filhos.length; c++) {
      var filho = filhos[c];

      // 3 = texto, 8 = comentário
      if (filho.nodeType !== 3 && filho.nodeType !== 8) continue;
      if (contemTermo(filho.nodeValue)) return true;
    }

    return false;
  }

  /* Mascara o termo em atributos e nos filhos diretos de texto/comentário. */

  function mascarar(texto) {
    return String(texto).replace(new RegExp(TERMO, "gi"), CONFIG.MASCARA);
  }

  function limparTermoNoElemento(el) {
    var attrs = el.attributes || [];
    for (var a = 0; a < attrs.length; a++) {
      if (!contemTermo(attrs[a].value)) continue;
      try { el.setAttribute(attrs[a].name, mascarar(attrs[a].value)); } catch (e) {}
    }

    var filhos = el.childNodes || [];
    for (var c = 0; c < filhos.length; c++) {
      var filho = filhos[c];

      if (filho.nodeType !== 3 && filho.nodeType !== 8) continue;
      if (!contemTermo(filho.nodeValue)) continue;

      filho.nodeValue = mascarar(filho.nodeValue);
    }
  }

  /* Decide entre destruir e mascarar, com as travas de segurança. */

  function tratarElemento(el) {
    if (!elementoContemTermo(el)) return;

    // 1) tags críticas de CSS/JS: nunca destruir, só mascarar
    if (CONFIG.LIMPAR_EM_VEZ_DE_DESTRUIR[el.tagName]) {
      limparTermoNoElemento(el);
      return;
    }

    // 2) bloco grande (wrapper do layout): só mascarar, senão a página colapsa
    if (CONFIG.MODO_SEGURO && el.querySelectorAll) {
      if (el.querySelectorAll("*").length > CONFIG.NAO_DESTRUIR_ACIMA_DE) {
        limparTermoNoElemento(el);
        return;
      }
    }

    // 3) elemento pequeno e não crítico: destrói
    destruir(el);
  }

  function removerElementos(raiz) {
    raiz = raiz || document.documentElement;
    if (!raiz) return;

    // o próprio nó recebido também pode conter o termo
    if (raiz.nodeType === 1 && !CONFIG.PROTEGIDOS[raiz.tagName]) {
      tratarElemento(raiz);
      if (!raiz.parentNode) return;   // foi destruído
    }

    var elementos = raiz.querySelectorAll ? raiz.querySelectorAll("*") : [];

    for (var i = 0; i < elementos.length; i++) {
      var el = elementos[i];

      if (!el || !el.parentNode) continue;          // já foi junto com o pai
      if (CONFIG.PROTEGIDOS[el.tagName]) continue;  // html / body / head

      tratarElemento(el);
    }
  }

  /* ------------------------------ EXECUÇÃO -------------------------------- */

  function varrer(raiz) {
    try {
      removerComentarios(raiz);
      removerElementos(raiz);
    } catch (e) {
      /* nunca deixa uma exceção quebrar o restante da página */
    }

    return removidos;
  }

  function observar() {
    if (observer || !CONFIG.OBSERVAR_MUDANCAS || !document.body) return;
    if (typeof MutationObserver !== "function") return;

    var pendentes = [];

    observer = new MutationObserver(function (mutacoes) {
      for (var i = 0; i < mutacoes.length; i++) {
        var adicionados = mutacoes[i].addedNodes;

        for (var j = 0; j < adicionados.length; j++) {
          var no = adicionados[j];

          // comentário injetado depois do load
          if (no.nodeType === 8) {
            if (contemTermo(no.nodeValue) && no.parentNode) {
              try { no.parentNode.removeChild(no); removidos++; } catch (e) {}
            }
            continue;
          }

          if (no.nodeType === 1) pendentes.push(no);
        }
      }

      if (agendado || !pendentes.length) return;
      agendado = true;

      setTimeout(function () {
        agendado = false;

        var fila = pendentes;
        pendentes = [];

        for (var k = 0; k < fila.length; k++) {
          if (fila[k].isConnected === false) continue;  // já saiu do DOM
          varrer(fila[k]);                              // varre SÓ o que entrou
        }
      }, CONFIG.DEBOUNCE);
    });

    try {
      observer.observe(document.body, { childList: true, subtree: true });
    } catch (e) {
      observer = null;
    }
  }

  function iniciar() {
    varrer();
    observar();
  }

  /* ---------------------------- API MANUAL -------------------------------- */

  window.__ujAntiTermo = varrer;              // varredura manual
  window.__ujAntiTermoTotal = function () {   // contador
    return removidos;
  };
  window.__ujAntiTermoParar = function () {   // rollback em runtime
    if (observer) {
      try { observer.disconnect(); } catch (e) {}
      observer = null;
    }
    window.__ujAntiTermoAtivo = false;
    return "varredura do termo interrompida (" + removidos + " destruídos)";
  };

  /* ------------------------------ DISPARO --------------------------------- */
  /* Roda o quanto antes, de novo no load e mais uma vez depois, para pegar
     widgets que só montam tarde. Usa addEventListener (não sobrescreve o
     window.onload já usado acima neste arquivo).                             */

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", iniciar);
  } else {
    iniciar();
  }

  window.addEventListener("load", function () {
    varrer();
  });

  setTimeout(varrer, 1500);

})();
/* ============================================================================
   FIM BLOCO anti-termo
   ========================================================================== */