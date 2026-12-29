<?php
global $isTestEnvironment;
$pathToImages = get_template_directory_uri() . '/dist/images/';
header("Access-Control-Allow-Origin: https://web.unijorge.edu.br");
?>
<?php $pathToArchives = get_template_directory_uri() . '/dist/archives/'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.typekit.net/wbz3xtw.css">
    <link rel="stylesheet" href="https://wwwdev.unijorge.edu.br/wp-content/themes/unijorge/dist/fonts/fonts.css">
    <link rel="stylesheet" href="https://wwwdev.unijorge.edu.br/wp-content/uploads/stylewww.css">
    <script src="https://wwwdev.unijorge.edu.br/wp-content/uploads/stylewww.js"></script>
    <!-- <meta name="adopt-website-id" content="a256c8fa-5498-4e80-8d7a-f502272f510f" /> LGPD -->
    <title>UNIJORGE</title>

<!-- control fonts vini -->
<link rel="stylesheet" href="https://use.typekit.net/wbz3xtw.css">/
<script>  
(function () {
  if (location.pathname.indexOf("/wp-admin") === 0) return;

  var TEXTO = "univers-next-pro";
  var TITULO = "bebas-neue-pro";

  function path() {
    var p = location.pathname || "/";
    if (p.length > 1 && p.charAt(p.length - 1) === "/") p = p.slice(0, -1);
    return p.toLowerCase();
  }

  function na(trecho) {
    var p = path();
    return p === trecho || p.indexOf(trecho + "/") === 0;
  }

  function primeira(ff) {
    return String(ff || "").split(",")[0].replace(/["']/g, "").trim().toLowerCase();
  }

  function classes(el) {
    if (!el.className) return "";
    if (typeof el.className === "string") return el.className;
    return el.className.baseVal || "";
  }

  function familiaIcone(ff) {
    return /font awesome|fontawesome|icomoon|eicons|dashicons|material icons|material symbols|revicons|fontello|themify|eleganticons|linearicons|glyphicons|socicon|flaticon|line awesome/.test(String(ff || "").toLowerCase());
  }

  function familiaPermitida(ff) {
    var nome = primeira(ff);
    return nome === TEXTO || nome === TITULO || familiaIcone(nome) || familiaIcone(ff);
  }

  function pularTag(el) {
    var t = el.tagName;
    return t === "SCRIPT" || t === "STYLE" || t === "LINK" || t === "META" || t === "BR" || t === "HR" || t === "IMG" || t === "SVG" || t === "PATH" || t === "USE" || t === "IFRAME" || t === "CANVAS" || t === "VIDEO" || t === "AUDIO" || t === "SOURCE" || t === "NOSCRIPT" || t === "PICTURE";
  }

  function isIcon(el) {
    var c = classes(el);
    if (/(^|\s)(fa[srlb]?|fa-solid|fa-regular|fa-brands|fa-light|fa-thin|eicon|dashicons|material-icons|material-symbols|glyphicon)(\s|$|-)/i.test(c)) return true;
    if (el.closest && el.closest("#wpadminbar")) return true;
    try {
      if (familiaIcone(getComputedStyle(el).fontFamily)) return true;
    } catch (e) {}
    return false;
  }

  function isBotao(el) {
    var t = el.tagName;
    if (t === "BUTTON") return true;
    if (t === "INPUT") {
      var tipo = (el.type || "").toLowerCase();
      return tipo === "button" || tipo === "submit" || tipo === "reset";
    }
    var c = classes(el);
    if (/\b(btn|elementor-button|wp-block-button__link|facilities__button|sliders__slide__content__link)\b/i.test(c)) return true;
    if (t === "A" && /\b(btn|button|elementor-button)\b/i.test(c)) return true;
    return false;
  }

  function dentroDeBotao(el) {
    var n = el.parentElement;
    while (n && n !== document.body) {
      if (isBotao(n)) return true;
      n = n.parentElement;
    }
    return false;
  }

  function isTitulo(el) {
    var c = classes(el);
    if (/(^|\s)menu__title(\s|$)/.test(c)) return false;
    if (/^H[1-6]$/.test(el.tagName)) return true;
    if (el.getAttribute && el.getAttribute("role") === "heading") return true;
    return /(^|\s)(elementor-heading-title|entry-title|page-title|post-title|wp-block-heading|subtitle|sub-title|titulo|uk-heading|slide-heading|banner-title|section-title|site-title|widget-title|boxes__title|box__title|box__subtitle|list__title|campus__title|campus__name|testimony__text|simulation__title|info__title|registration__title|form__title|accordion__title|admission__title|admission__subtab|cta-tests__title|cta-tests__subtitle|facilities__title|facilities__subtitle|course-name|title-section|footer-seals__text)(\s|$)/i.test(c);
  }

  function fonteAtual(el) {
    if (el.style && el.style.fontFamily) return primeira(el.style.fontFamily);
    try { return primeira(getComputedStyle(el).fontFamily); } catch (e) { return ""; }
  }

  function destinoEl(el) {
    if (isBotao(el) || dentroDeBotao(el)) return TEXTO;
    var n = el;
    while (n && n !== document.body) {
      if (isTitulo(n)) return TITULO;
      n = n.parentElement;
    }
    return TEXTO;
  }

  function aplicarEl(el) {
    if (!el || el.nodeType !== 1 || pularTag(el)) return;
    if (isIcon(el)) {
      if (el.getAttribute("data-uj-fonte")) {
        el.style.removeProperty("font-family");
        el.removeAttribute("data-uj-fonte");
      }
      return;
    }
    var destino = destinoEl(el);
    if (fonteAtual(el) === destino) return;
    el.style.setProperty("font-family", '"' + destino + '"', "important");
    el.setAttribute("data-uj-fonte", destino);
  }

  function aplicar(root) {
    if (!root || root.nodeType !== 1 || root.id === "uj-fontes-base") return;
    aplicarEl(root);
    if (!root.querySelectorAll) return;
    var lista = root.querySelectorAll("*");
    for (var i = 0; i < lista.length; i++) aplicarEl(lista[i]);
  }

  function selectorDeTitulo(sel) {
    var partes = String(sel || "").split(",");
    if (!partes.length || !sel) return false;
    for (var i = 0; i < partes.length; i++) {
      var s = partes[i];
      if (/button|btn|input|textarea|select|placeholder/i.test(s)) return false;
      if (/menu__title/i.test(s)) return false;
      if (!/h[1-6]|heading-title|entry-title|page-title|post-title|wp-block-heading|subtitle|sub-title|titulo|uk-heading|slide-heading|banner-title|section-title|site-title|widget-title|boxes__title|box__title|box__subtitle|list__title|campus__title|campus__name|testimony__text|simulation__title|info__title|registration__title|form__title|accordion__title|admission__title|admission__subtab|cta-tests__title|cta-tests__subtitle|facilities__title|facilities__subtitle|course-name|title-section|footer-seals__text/i.test(s)) return false;
    }
    return true;
  }

  function destinoDaVariavel(prop) {
    if (/text|body|secondary|accent|paragraph|button/.test(prop)) return TEXTO;
    if (/primary|heading|title/.test(prop)) return TITULO;
    return TEXTO;
  }

  function corrigirStyle(style, sel) {
    var destino = /placeholder|button|btn|\binput\b|textarea|select/i.test(sel) ? TEXTO : (selectorDeTitulo(sel) ? TITULO : TEXTO);
    for (var i = 0; i < style.length; i++) {
      var prop = style[i];
      if (prop !== "font-family" && !/font-family$/.test(prop)) continue;
      var ff = style.getPropertyValue(prop);
      if (!ff || familiaIcone(ff) || familiaIcone(primeira(ff))) continue;
      var quer = prop === "font-family" ? destino : destinoDaVariavel(prop);
      if (primeira(ff) === quer) continue;
      style.setProperty(prop, '"' + quer + '"', "important");
    }
  }

  function varrerRegras(regras, parent, typekit) {
    if (!regras || !parent) return;
    for (var i = regras.length - 1; i >= 0; i--) {
      var r = regras[i];
      if (r.type === 5 && r.style) {
        if (typekit) continue;
        if (familiaPermitida(r.style.fontFamily || "")) continue;
        try { parent.deleteRule(i); } catch (e) {}
      } else if (r.type === 1 && r.style && r.style.length) {
        corrigirStyle(r.style, r.selectorText || "");
      } else if (r.cssRules) {
        varrerRegras(r.cssRules, r, typekit);
      }
    }
  }

  function ajustarFolhas() {
    var folhas = document.styleSheets;
    for (var i = 0; i < folhas.length; i++) {
      var href = (folhas[i].href || "").toLowerCase();
      try { varrerRegras(folhas[i].cssRules, folhas[i], href.indexOf("typekit") !== -1); } catch (e) {}
    }
  }

  function hrefDeFonteIndesejada(href) {
    href = (href || "").toLowerCase();
    if (!href) return false;
    if (familiaIcone(href) || /eicons|fontawesome|font-awesome|fa-solid|dashicons|icomoon/.test(href)) return false;
    if (href.indexOf("typekit.net") !== -1) return href.indexOf("wbz3xtw") === -1;
    if (href.indexOf("fonts.googleapis.com") !== -1 || href.indexOf("fonts.gstatic.com") !== -1) return true;
    if (href.indexOf("google-fonts") !== -1) return true;
    return /roboto(-|\.)|robotocondensed|neutro|futura/.test(href);
  }

  function limparLink(el) {
    var href = el.getAttribute("href") || "";
    if (hrefDeFonteIndesejada(href) && el.parentNode) el.parentNode.removeChild(el);
  }

  function limpar(root) {
    if (!root.querySelectorAll) return;
    var links = root.querySelectorAll("link[href]");
    for (var i = 0; i < links.length; i++) limparLink(links[i]);
  }

  function cssDoDocumento() {
    return [
      'input::placeholder,textarea::placeholder{font-family:"univers-next-pro"!important}',
      ':root,body{',
      '--e-global-typography-primary-font-family:"bebas-neue-pro"!important;',
      '--e-global-typography-secondary-font-family:"bebas-neue-pro"!important;',
      '--e-global-typography-text-font-family:"univers-next-pro"!important;',
      '--e-global-typography-accent-font-family:"univers-next-pro"!important;',
      '}',
      'body,p,li,td,th,label,figcaption,.box__text,.info__description,.sliders__slide__content__description,.campus__text,.accordion__text{font-family:"univers-next-pro"!important;font-weight:400}',
      'h1,h2,h3,h4,h5,h6,.boxes__title,.box__title,.box__subtitle,.list__title,.campus__title,.campus__name,.testimony__text,.simulation__title,.info__title,.registration__title,.form__title,.accordion__title,.admission__title,.admission__subtab,.cta-tests__title,.cta-tests__subtitle,.facilities__title,.facilities__subtitle,.course-name,.title-section,.footer-seals__text,.elementor-heading-title,.entry-title{font-family:"bebas-neue-pro"!important;font-weight:400!important;letter-spacing:.03em;line-height:1.08!important}',
      '.btn,button,.facilities__button,.sliders__slide__content__link,input,textarea,select{font-family:"univers-next-pro"!important;font-weight:400!important}',
      '.header__menu .menu__boxes .boxes__title,p.box__title{font-weight:400!important;line-height:1.2!important;margin-right:0px!important}',
      '.header__menu .menu__boxes .box{padding:12px 14px!important;height:auto!important}',
      '.header__menu .menu__boxes .box--diff{min-height:104px!important;height:auto!important}',
      '.header__menu .menu__boxes .box__text{height:auto!important;line-height:1.4!important;font-weight:400!important;font-family:"univers-next-pro"!important}',
      '.header__menu .boxes__grid.personal-vin,.header__menu .boxes__flex{gap:8px}',
      '.simulation{display:flex;gap:32px;align-items:stretch}',
      '.simulation__content{padding-right:28px}',
      '.simulation__infos{display:flex;gap:28px;flex:1}',
      '.simulation__info{padding:0 8px}',
      '.info__description{line-height:1.5!important;margin-top:8px}',
      '.main-slider__wrapper{position:relative}',
      '.main-slider__wrapper .swiper-pagination,.swiper-pagination2{z-index:1!important;bottom:12px!important}',
      '.sliders__slide__content{position:relative;z-index:2}',
      '.sliders__slide__content__link.btn{position:relative;z-index:3;overflow:visible}',
      '.sliders .btn--newBlue:after,.sliders .btn--white-2:after,.sliders__slide__content .btn:after{top:50%!important;transform:translateY(-50%);pointer-events:none}',
      '.cta-tests{display:flex;gap:24px;align-items:center;flex-wrap:wrap}',
      '.cta-tests__title{font-size:40px!important;line-height:1!important}',
      '.cta-tests .box__subtitle{font-family:"univers-next-pro"!important;font-weight:400!important;line-height:1.4!important}',
      '.uj-curso p,.uj-curso li{line-height:1.6!important}',
      '.uj-curso p+p{margin-top:.75em}',
      '.uj-curso h1,.uj-curso h2,.uj-curso h3,.uj-curso [class*="__title"]{max-width:100%;white-space:normal!important;overflow:visible!important}',
      '.uj-texto p{margin:0 0 .9em!important;line-height:1.6!important}',
      '.uj-texto li{margin:0 0 .45em!important;line-height:1.5!important}',
      '.uj-listas ul{margin:0 0 1em 1.15em!important;padding:0!important}',
      '.uj-listas li{display:list-item!important;margin-bottom:8px!important;line-height:1.5!important}',
      '.uj-titulos-grandes section h1,.uj-titulos-grandes section h2,.uj-titulos-grandes article h1,.uj-titulos-grandes article h2{font-size:clamp(34px,4vw,56px)!important;line-height:.98!important}',
      '.uj-titulos-grandes section h3,.uj-titulos-grandes section [class*="subtitle"]{font-size:clamp(22px,2.4vw,34px)!important}',
      '.uj-fonte-maior section p,.uj-fonte-maior section li{font-size:18px!important;line-height:1.6!important}',
      '.uj-fonte-maior section h1{font-size:52px!important}',
      '.uj-fonte-maior section h2,.uj-fonte-maior section h3{font-size:36px!important}',
      '.uj-ingresso .admission__subtab,.uj-ingresso .form__title,.uj-ingresso .accordion__title,.uj-ingresso .admission__title{font-size:26px!important;line-height:1.1!important;text-align:left!important}',
      '.uj-ingresso .admission__subtab{display:inline-flex!important;align-items:center;justify-content:center;text-align:center!important;padding:10px 16px!important}',
      '.uj-ingresso .form__title{margin-bottom:16px!important}',
      '.uj-bolsa .btn,.uj-bolsa button,.uj-bolsa .box__title{font-size:22px!important;line-height:1.1!important}',
      '.uj-faq .accordion__title,.uj-faq h2,.uj-faq h3{font-size:28px!important}'
    ].join("");
  }

  function marcarPagina() {
    var b = document.body;
    if (!b) return;
    var mapa = {
      "uj-curso": na("/cursos"),
      "uj-texto": na("/cursos") || na("/porque-a-uj") || na("/escritorio-internacional") || na("/convenios") || na("/acessibilidade") || na("/responsabilidade-social") || na("/regulamentos") || na("/iniciacao-cientifica") || na("/home/campus-collab") || na("/programa-de-mentoring") || na("/publicacoes") || na("/pos-graduacao"),
      "uj-listas": na("/home/campus-collab") || na("/iniciacao-cientifica") || na("/acessibilidade") || na("/responsabilidade-social"),
      "uj-titulos-grandes": na("/centro-de-carreiras") || na("/centro-de-idiomas") || na("/escritorio-internacional") || na("/home/campus-collab") || na("/publicacoes") || na("/atendimento") || na("/sedes") || na("/convenios") || na("/seja-nosso-parceiro-ead") || na("/high-school"),
      "uj-fonte-maior": na("/high-school"),
      "uj-ingresso": na("/ingresso"),
      "uj-bolsa": na("/bolsa-de-estudos"),
      "uj-faq": na("/perguntas-frequentes")
    };
    for (var classe in mapa) {
      if (mapa[classe]) b.classList.add(classe);
      else b.classList.remove(classe);
    }
  }

  function textoDireto(el) {
    var s = "";
    for (var i = 0; i < el.childNodes.length; i++) {
      if (el.childNodes[i].nodeType === 3) s += el.childNodes[i].textContent;
    }
    return s.replace(/\s+/g, " ").trim();
  }

  function trocarTexto(re, fn) {
    if (!document.body) return;
    var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
    var lista = [];
    var n;
    while ((n = walker.nextNode())) {
      if (n.parentElement && n.parentElement.closest && n.parentElement.closest("script,style")) continue;
      if (re.test(n.nodeValue)) lista.push(n);
    }
    for (var i = 0; i < lista.length; i++) lista[i].nodeValue = fn(lista[i].nodeValue);
  }

  function separarPorQue() {
    if (!na("/sobre")) return;
    var els = document.querySelectorAll("a,button,p,span,h1,h2,h3,h4,li,label");
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      var cheio = (el.textContent || "").replace(/\s+/g, " ").trim();
      if (cheio.length > 48 || !/\bporque\b/i.test(cheio)) continue;
      var nodes = el.childNodes;
      for (var j = 0; j < nodes.length; j++) {
        if (nodes[j].nodeType !== 3) continue;
        nodes[j].nodeValue = nodes[j].nodeValue
          .replace(/\bPORQUE\b/g, "POR QUE")
          .replace(/\bPorque\b/g, "Por que")
          .replace(/\bporque\b/g, "por que");
      }
    }
  }

  function acentuarMatricula() {
    if (!na("/ingresso")) return;
    trocarTexto(/\bmatricula\b/i, function (v) {
      return v
        .replace(/\bMATRICULA\b/g, "MATRÍCULA")
        .replace(/\bMatricula\b/g, "Matrícula")
        .replace(/\bmatricula\b/g, "matrícula");
    });
  }

  function esconderWorkalove() {
    if (!na("/centro-de-carreiras")) return;
    var els = document.querySelectorAll("section,iframe,article,.elementor-section,.elementor-widget,div");
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.getAttribute("data-uj-oculto")) continue;
      var href = ((el.getAttribute("src") || "") + " " + (el.getAttribute("href") || "")).toLowerCase();
      var txt = (el.innerText || "").replace(/\s+/g, " ").trim();
      var hit = /workalove|work\s*a\s*love/.test(txt.toLowerCase()) || href.indexOf("workalove") !== -1;
      if (!hit) continue;
      if (txt.length > 1800 && href.indexOf("workalove") === -1) continue;
      el.style.setProperty("display", "none", "important");
      el.setAttribute("data-uj-oculto", "workalove");
    }
  }

  function umaInscricaoAberta() {
    if (!na("/cursos")) return;
    var els = document.querySelectorAll("li,p,span,a,div");
    var primeiro = null;
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      var t = (el.textContent || "").replace(/\s+/g, " ").trim().toLowerCase();
      if (t !== "inscrições abertas" && t !== "inscricoes abertas") continue;
      if (!primeiro) {
        primeiro = el;
        continue;
      }
      if (primeiro.contains(el) || el.contains(primeiro)) continue;
      el.style.setProperty("display", "none", "important");
    }
  }

  function botaoInscreva() {
    if (!na("/listagem-de-cursos")) return;
    var links = document.querySelectorAll("a");
    for (var i = 0; i < links.length; i++) {
      var a = links[i];
      var t = (a.textContent || "").replace(/\s+/g, " ").trim().toLowerCase();
      if (t.indexOf("conheça o curso") === -1 && t.indexOf("conheca o curso") === -1) continue;
      var card = (a.closest && a.closest(".list__course, .course, article, li")) || a.parentElement;
      if (!card || card.querySelector("[data-uj-inscreva]")) continue;
      if (/inscreva/.test((card.textContent || "").toLowerCase())) continue;
      var btn = document.createElement("a");
      btn.href = "https://app.unijorge.edu.br/inscricao/";
      btn.target = "_blank";
      btn.rel = "noopener noreferrer";
      btn.className = "btn btn--newBlue";
      btn.setAttribute("data-uj-inscreva", "1");
      btn.textContent = "INSCREVA-SE";
      btn.style.marginTop = "12px";
      btn.style.display = "inline-flex";
      a.parentNode.insertBefore(btn, a.nextSibling);
    }
  }

  function fotosCursos() {
    var imgs = document.querySelectorAll(".course-card img,.course-image,.list__course img,.courses__list img,.section-cursos-mais-procurados img");
    for (var i = 0; i < imgs.length; i++) {
      var img = imgs[i];
      var real = img.getAttribute("data-lazy-src") || img.getAttribute("data-src") || img.getAttribute("data-original");
      var src = img.getAttribute("src") || "";
      if (real && (!src || src.indexOf("data:image") === 0)) img.src = real;
    }
  }

  function esferas() {
    if (!na("/cursos")) return;
    var els = document.querySelectorAll("span,p,div,strong,b");
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.children.length) continue;
      if (!/^\d{1,2}º?$/.test((el.textContent || "").replace(/\s+/g, ""))) continue;
      var r = el.getBoundingClientRect();
      if (r.width < 16 || r.width > 90 || r.height > 90) continue;
      el.style.setProperty("font-family", '"bebas-neue-pro"', "important");
      el.style.setProperty("font-size", "22px", "important");
      el.style.setProperty("font-weight", "400", "important");
      el.style.setProperty("line-height", "1", "important");
      el.style.setProperty("display", "flex", "important");
      el.style.setProperty("align-items", "center", "important");
      el.style.setProperty("justify-content", "center", "important");
    }
  }

  function ajustesConteudo() {
    marcarPagina();
    separarPorQue();
    acentuarMatricula();
    esconderWorkalove();
    umaInscricaoAberta();
    botaoInscreva();
    fotosCursos();
    esferas();
  }

  function rodar() {
    limpar(document);
    ajustarFolhas();
    if (document.body) {
      aplicar(document.body);
      ajustesConteudo();
    }
  }

  var css = document.createElement("style");
  css.id = "uj-fontes-base";
  css.textContent = cssDoDocumento();
  (document.head || document.documentElement).appendChild(css);

  rodar();
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", rodar);
  window.addEventListener("load", rodar);
  setTimeout(rodar, 800);
  setTimeout(rodar, 2500);

  var timer;
  new MutationObserver(function (muts) {
    var folhasNovas = false;
    for (var i = 0; i < muts.length; i++) {
      var nodes = muts[i].addedNodes;
      for (var j = 0; j < nodes.length; j++) {
        var n = nodes[j];
        if (!n || n.nodeType !== 1 || n.id === "uj-fontes-base") continue;
        if (n.tagName === "LINK") {
          limparLink(n);
          if (n.parentNode) folhasNovas = true;
        } else {
          limpar(n);
          if (n.tagName === "STYLE" || (n.querySelector && n.querySelector("link,style"))) folhasNovas = true;
          aplicar(n);
        }
      }
    }
    clearTimeout(timer);
    timer = setTimeout(function () {
      if (folhasNovas) ajustarFolhas();
      ajustesConteudo();
    }, 80);
  }).observe(document.documentElement, { childList: true, subtree: true });
})();
</script>
<!-- control fonts vini -->







    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css" integrity="sha512-bkB9w//jjNUnYbUpATZQCJu2khobZXvLP5GZ8jhltg7P/dghIrTaSJ7B/zdlBUT0W/LXGZ7FfCIqNvXjWKqCYA==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />

    <!-- <script defer src="//tag.goadopt.io/injector.js?website_code=a256c8fa-5498-4e80-8d7a-f502272f510f" class="adopt-injector"></script> LGPD -->
    <link rel="shortcut icon" href="<?php echo $pathToArchives . 'favicon.ico'; ?>?ver=1.0" type="image/ico">

    <meta name="google-site-verification" content="PT_wyjRWCT_R8dT_gkRWYvj91i8Y9PnKYzs_kA5ArhQ" />
    <meta name="google-site-verification" content="VwkxeHl3uAmOO9ohX8rs4AJ1LWOp9y45oZFuirNKse8" />
    <?php
    $linkBuilderPath = get_template_directory() . '/dist/js/linkbuilder.js';
    $linkBuilderVersion = file_exists($linkBuilderPath) ? filemtime($linkBuilderPath) : null;
    $linkBuilderUrl = get_template_directory_uri() . '/dist/js/linkbuilder.js';

    if ($linkBuilderVersion) {
        $linkBuilderUrl = add_query_arg('ver', $linkBuilderVersion, $linkBuilderUrl);
    }
    ?>
    <script defer src="<?php echo esc_url($linkBuilderUrl); ?>"></script>

    <?php if ($isTestEnvironment) : ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>

    <?php wp_head(); ?>

    <!-- Google Tag Manager -->

    <script async>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PCQB5X');
    </script>

    <!-- End Google Tag Manager -->

</head>

<style>
    .intro__title {
        font-size: 30px;
        line-height: 36px;
    }
    .wc-button {
        display: none !important;
    }
    .registration__courses .item__text {
        font-size: 13px !important;
    }

    header {
        height: 60px;
        /* Altura do cabeçalho no mobile*/
    }

    .header__buttons {
        border-top: none !important;
    }


    .header__button header__button--pink:hover {
        cursor: pointer;
    }

    .dropdown-edital-medicina {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .dropdown-edital-medicina-li {
        padding: 18px 1px;
        border-bottom: 1px solid #004b78;
        background-color: #29bfcb;
        color: #fff;
    }

    .dropdown-edital-medicina-li:hover {
        cursor: pointer;
    }

    .edital-drop-inside {
        padding: 18px 60px;
        padding-left: 15px;
        text-decoration: none;
        color: #fff !important;
        font-weight: 600;
    }

    .edital-drop-inside:hover {
        color: #fff !important;
        font-weight: 700;
    }

    #menuinscdisplay {
        display: none;
        position: absolute;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 99;
        margin-top: 25px;
        margin-left: 0;
    }

    #menuinscdisplay2 {
        display: none;
        position: absolute;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 99;
        margin-top: 168px;
        margin-left: 0;
    }

    #menuinscdisplay3 {
        display: none;
        position: absolute;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 99;
        margin-top: 168px;
        margin-left: 0;
    }

    #menuinscdisplay4 {
        display: none;
        position: absolute;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 99;
        margin-top: -120px;
        margin-left: -7px;
    }

    #menuinscdisplay5 {
        display: none;
        position: absolute;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 99;
        margin-top: 168px;
        margin-left: 0;
    }

    #menuinscdisplay:hover {
        cursor: pointer;
    }

    #menuinscdisplay2:hover {
        cursor: pointer;
    }

    #menuinscdisplay3:hover {
        cursor: pointer;
    }

    #menuinscdisplay4:hover {
        cursor: pointer;
    }

    #menuinscdisplay5:hover {
        cursor: pointer;
    }

    #menuinsccontainer:hover {
        cursor: pointer;
    }

    #menuinsccontainer2:hover {
        cursor: pointer;
    }

    #menuinsccontainer3:hover {
        cursor: pointer;
    }

    #menuinsccontainer4:hover {
        cursor: pointer;
    }

    #menuinsccontainer5:hover {
        cursor: pointer;
    }

    .conclua-matricula button.header__link {
        border: none;
        background: none;
        width: fit-content;
        font-family: Neutro, sans-serif;
    }

    .dropdown.conclua-matricula {
        width: fit-content !important;
        display: flex !important;
        justify-content: center;
    }

    .sliders__slide .slide__item {
        left: -4px !important;
    }
    .header__menu .menu__item:hover .menu__content {
        bottom: -21px !important;
    }
    .content-vin {
        bottom: -21px !important;
    }

   /*  .personal-vin a.box.box--diff {
        width: 11.5% !important;
    } */

    @media (max-width: 900px) {
        #menuinscdisplay {
            margin-top: -115px;
            margin-left: 0px;
        }

        #menuinscdisplay2 {
            margin-top: 81px;
            margin-left: 57px;
        }

        #menuinscdisplay3 {
            margin-top: 81px;
            margin-left: 57px;
        }

        #menuinscdisplay4 {
            margin-top: 81px;
            margin-left: 57px;
        }

        #menuinscdisplay5 {
            margin-top: 81px;
            margin-left: 57px;
        }
    }

    .header__menu .menu__boxes .box__text {
        height: 15px;
    }

    .login-boneco-menu {
        height: 15px !important;
        margin-right: 5px !important;
    }

    .login-inside::before {
        content: '' !important;
        display: inline-flex !important;
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
        background: #014C84 !important;
        border-radius: 50% !important;
        margin: 0 5px -2px 0 !important;
    }

    @media (min-width: 1280px) {
        .header__menu .menu__boxes .boxes__item--small .box {
            width: 205px;
        }

        .header__menu .menu__list {
            padding: 20px 0 25px 30px;
        }

        .header__menu .menu__list .list__title {
            font-size: 20px;
        }
    }

    @media (min-width: 900px) {

        .header {
            min-height: 80px !important;
        }

        .header__wrapper {
            max-height: 80px !important;
        }

        .header__logo {
            border-right: transparent !important;
            height: 80% !important;
        }

        .header__links {
            height: 80% !important;
        }

        .header__links::after {
            background: transparent !important;
        }

        .header__menu .menu__title {
            height: 70% !important;
            margin-top: -8px !important;
        }

        .header__actions {
            /*margin-left: -40px;*/
        }


        .header__actions a {
            height: 80% !important;
        }

        .header__actions a.login {
            border: none !important;
        }

        a.menu__link {
            height: auto !important;
        }

        .header__button {
            height: 90% !important;
            margin-top: -16px !important;
            z-index: 9 !important;
        }

        .header__menu .menu__link::after {
            display: none !important;
        }



        .dropdown-login {
            position: relative !important;
            display: inline-block !important;
        }

        .header__link:hover {
            text-decoration: underline !important;
        }

        .header__home-alunos {
            color: #707070 !important;
        }

        .header__home-alunos:hover {
            text-decoration: underline !important;
        }

        .header__link,
        .header__links {
            font-size: 13px !important;
        }

        /* Dropdown Button */
        .dropbtn {
            background-color: #04AA6D !important;
            color: white !important;
            padding: 16px !important;
            font-size: 15px !important;
            border: none !important;
        }

        /* The container <div> - needed to position the dropdown content */
        .dropdown {
            position: relative !important;
            display: inline-block !important;
            height: 80% !important;
            width: 50% !important;
        }

        .dropdown:hover {
            cursor: pointer !important;
            background-color: #F3F3F3 !important;
        }

        /* Dropdown Content (Hidden by Default) */
        .dropdown-content {
            display: none !important;
            position: absolute !important;
            background-color: #F3F3F3 !important;
            min-width: 160px !important;
            z-index: 10 !important;
            margin-top: -4px !important;
            margin-left: -27px !important;
        }

        /* Links inside the dropdown */
        .dropdown-content a {
            color: #707070 !important;
            padding: 12px 16px !important;
            text-decoration: none !important;
            display: flex !important;
        }

        /* Change color of dropdown links on hover */
        .dropdown-content a:hover {
            background-color: #F3F3F3;
            cursor: pointer !important;
        }

        /* Show the dropdown menu on hover */
        .dropdown:hover .dropdown-content {
            display: block !important;
        }

        /* Change the background color of the dropdown button when the dropdown content is shown */
        .dropdown:hover .dropbtn {
            background-color: #F3F3F3 !important;
            cursor: pointer !important;
        }



        .login {
            border: none !important;
            background-color: transparent !important;
            color: #707070 !important;
            font-family: futura pt, sans-serif !important;
            height: 100% !important;
            width: 100% !important;
            font-size: 15px !important;
            font-weight: 500 !important;
        }

        .header__menu .menu__boxes {
            padding: 20px 39px 5px !important;
        }

        .header__menu .menu__boxes .box {
            height: 100px !important;
        }



        .header__menu .menu__boxes .box {
            margin: 5px 5px 0 0 !important;
        }

        .header__menu .menu__boxes .box {
            height: 60px !important;
        }

        .header__menu .menu__boxes .boxes__item--small .box {
            padding: 5px !important;

        }

        .header__menu .menu__buttons {
            border-top: none !important;
        }

        .header__menu .menu__doubt {
            border-top: none !important;
            margin-top: -300px;
        }

        .header__menu .menu__content--cursos .menu__boxes {
            padding: 20px 0 0 20px !important;
        }

        .header__menu .menu__boxes .boxes__item--small .boxes__grid {
            max-width: 650px !important;

        }

        .menu__boxes .box__title {
            font-size: 16px !important;
            text-transform: uppercase !important;
            color: #fff !important;
            font-style: normal !important;
            font-weight: 700;
            margin-left: auto;
            text-align: right;
            line-height: 1 !important;
            margin-right: 90px !important;
        }
        .header__menu .menu__boxes .boxes__item--small .box__title {
            font-size: 14px !important;
        }

        .conclua-matricula .dropdown-content {
            margin-top: 35px !important;
        }
    }



    @media (max-width: 900px) {
        .header {
            top: 0 !important;
        }

        .header__link,
        .header__links {
            font-size: 13px !important;
        }
    }

    /* The container <div> - needed to position the dropdown content */
    .dropdown {
        position: relative !important;
        display: inline-block !important;
        height: 80% !important;
        width: 50% !important;
    }

    .dropdown:hover {
        cursor: pointer !important;
        background-color: #F3F3F3 !important;
    }

    /* Dropdown Content (Hidden by Default) */
    .dropdown-content {
        cursor: pointer !important;
        display: none !important;
        position: absolute !important;
        background-color: #F3F3F3 !important;
        min-width: 160px !important;
        z-index: 10 !important;
        margin-top: -4px !important;
        margin-left: -27px !important;
    }

    /* Links inside the dropdown */
    .dropdown-content a {
        color: #707070 !important;
        padding: 12px 16px !important;
        text-decoration: none !important;
        display: flex !important;
    }

    /* Change color of dropdown links on hover */
    .dropdown-content a:hover {
        background-color: #F3F3F3 !important;
        cursor: pointer !important;
    }

    /* Show the dropdown menu on hover */
    .dropdown:hover .dropdown-content {
        display: block !important;
    }

    /* Change the background color of the dropdown button when the dropdown content is shown */
    .dropdown:hover .dropbtn {
        background-color: #F3F3F3 !important;
        cursor: pointer !important;
    }

    .login {
        border: none !important;
        background-color: transparent !important;
        color: #014C84 !important;
        font-family: Neutro, sans-serif !important;
        height: 100% !important;
        width: 100% !important;
        font-size: 15px !important;
        font-weight: 500 !important;
    }

    .box__novo_0 {
        color: #FFD000 !important;
    }

    .box__novo {
        color: #004B78 !important;
    }

    .box__novo_2 {
        color: #FFF !important;
    }

    .box__novo_0::before {
        background: #8CD5BE !important;
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
    }

    .box__novo::before {
        background: #E60073 !important;
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
    }

    .box__novo_2::before {
        background: #004B78 !important;
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
    }

    .boxes__novo_2 {
        background-color: #8CD5BE !important;
    }

    .box__title {
        font-size: 25px !important;
        font-weight: 600 !important;
        font-size: 25px !important;
        font-weight: 600 !important;
        text-align: right !important;
        margin-right: 90px;
    }

    .header__menu .menu__boxes .box {
        padding: 5px 10px 15px !important;
    }

    .header__menu .menu__list ul li {
        margin-bottom: 10px !important;
        font-size: 18px !important;
    }

    .box__vocacional {
        color: #FFF !important;
        width: 205px !important;
        font-size: 14px !important;
    }

    .box__vocacional::before {
        content: '' !important;
        display: inline-block !important;
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
        background: #004B78 !important;
        border-radius: 50% !important;
        margin: 0 5px -2px 0 !important;
    }
    .header__menu .menu__boxes .box__title::before {
        width: 14px !important;
        min-width: 14px !important;
        height: 14px !important;
        font-style: normal !important;
        font-weight: 700 !important;
        text-align: left !important;
        font-size: 20px !important;
        line-height: 25px !important;
        text-transform: uppercase !important;
        color: #fff !important;
        margin-left: auto !important;
    }

    .header__menu .menu__boxes .box {
        padding: 5px 8px 15px !important;
    }

    .content-1 {
        transform: translateY(91%) !important;
    }

    .content-2 {
        transform: translateY(94.2%) !important;
    }

    .content-3 {
        transform: translateY(91.2%) !important;
    }

    .content-4 {
        transform: translateY(91.2%) !important;
    }

    @media (max-width: 900px) {
        .content-1 {
            transform: translateY(0%) !important;
        }

        .content-2 {
            transform: translateY(0%) !important;
        }

        .content-3 {
            transform: translateY(0%) !important;
        }

        .content-4 {
            transform: translateY(0%) !important;
        }

        .header__menu .menu__buttons {
            flex-direction: row !important;
            padding-left: 0 !important;
            margin-top: 100px !important;
            width: 100% !important;
        }

        .header__menu .menu__boxes .box--diff {
            min-height: 70px !important;
            height: 70px !important;
        }
    }

    p.box__title.box__novo_0 {
        margin-bottom: 5px !important;
    }

    .header__menu .menu__boxes .box__text {
        font-size: 10px !important;
        line-height: 10pt !important;
        text-align: left !important;
        height: 190px !important;
        position: relative;
        left: -18px;

    }

    .regula {
        margin: 5px !important;
        margin-top: 35px !important;
    }

    @media (max-width: 1279px) {
        .header__menu .menu__boxes .box__text {
            font-size: 12px !important;
            height: 29px !important;
        }

        .box__title {
            font-weight: 600 !important;
            font-size: 17px !important;

            margin-top: 5px !important;
            line-height: 1 !important;
        }

    }

    @media (max-width: 890px) {
        .regula {
            margin-top: 20px !important;
        }

    }

    .gtranslate_wrapper {
        display: flex !important;
    }

    .seta_desk {
        margin-left: 5px !important;
        font-weight: 900 !important;
        /*transition: all 0.2s ease-out;*/
    }

    .header__menu .menu__item:hover .menu__title .seta_desk {
        transform: rotate(90deg) !important;
    }

    div.modal .modal__input {
        width: 100% !important;
        height: 40px !important;
        margin: 0 0 10px !important;
    }

    @media (max-width: 900px) {

        .header__buttons {
            margin-top: 14px !important;
        }

        .seta_desk {
            display: none !important;
        }

        .dropdown {
            position: relative !important;
            display: inline-block !important;
            height: 100% !important;
            width: 50% !important;
        }

        .select2-container {
            margin-bottom: 0px !important;
        }

        .menu__content {
            transform: translate(0) !important;
        }

        .header__menu .menu__boxes .boxes__item--small .boxes__flex .box {
            height: 70px !important;
            max-height: 70px !important;
            min-height: 70px !important;
        }

        .header__menu .menu__boxes .boxes__grid--first {
            height: 100px !important;
        }

        .header__menu .menu__boxes .box--green {
            height: 70px !important;
            max-height: 70px !important;
            min-height: 70px !important;
        }
    }

    .menu__links__bottom {
        display: flex !important;
        flex-direction: column !important;
        margin-top: -230px !important;
        margin-bottom: -150px !important;
    }

    .links--link {
        margin-bottom: 10px !important;
        /* Espaçamento entre os links */
    }


    /*Lik azul de teste vocacional */
    .header__menu .menu__doubt {
        padding-left: 20px !important;
    }

    .header__menu .menu__doubt a:last-of-type {
        /* font-family: Neutro, sans-serif !important; */
        background-color: #29bfcb !important;
        align-items: center !important;
        -webkit-box-pack: center !important;
        border: none !important;
        color: #fff !important;
        padding: 0 34px 0 20px !important;
        margin-top: 20px !important;
        font-size: .9375rem !important;
        font-weight: 400 !important;
        outline: 0 !important;
        border: 2px !important;
        display: inline-block !important;
        padding: 25px !important;
        width: 205px !important;
        margin-right: 0px !important;
    }

    .header__menu .menu__boxes .box--diff .box__title {
        color: rgb(255, 255, 255) !important;
        font-size: 16px !important;

    }

    .header__menu .menu__boxes .box--green .box__title {
        color: rgb(255, 255, 255) !important;
        font-size: 18px !important;
    }

    .header__menu .menu__boxes .box--green {
        background: #014c84;
        top: 141px !important;
        left: 287px !important;
        width: 214px !important;
        height: 85px !important;
        opacity: 1 !important;
        min-height: 70px
    }

    .header__menu .menu__content--cursos {
        width: 1440px !important;
        height: 305px !important;
    }

    .header__menu .menu__content--cursos .menu__buttons .btn {
        margin: 0 20px 0 0 !important;
        margin-top: -290px !important;
        margin-left: -7px !important;
    }

    p.box__title {
        margin-left: 0 !important;
        text-align: left !important;
    }

    p.box__text {
        margin-left: 0 !important;
        text-align: left !important;
    }

    @media (max-width: 1360px) {
        .seta_desk {
            display: none;
        }

        .header__menu .menu__title {
            font-size: 15px;
        }
    }

    @media (max-width: 700px) {
        .menu__boxes {
            transform: translateY(0) !important;
        }



        .header__menu .menu__list .list__title {
            font-size: 18px !important;
        }

        .header__menu .menu__list ul a {
            line-height: 8px !important;
            font-size: 15px !important;
        }

        .header__menu .menu__content--cursos {
            width: 1440px !important;
            height: 1200px !important;

        }

        .header__menu .menu__content--cursos .menu__buttons .btn {
            margin-top: -80px !important;
            margin-left: 0 !important;
        }
    }

    #overlay.pop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: none;
    }

    .popup {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 100px;
        background-color: #004D85;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        width: 947px;
        height: 606px;
        z-index: 10000;
    }

    .popup img.pop {
        width: 207px;
        height: 55px;
        margin-left: 260px;
        margin-top: -60px;
    }

    .popup-button {
        width: 426px;
        height: 80px;
        background: #29BFCB;
        border: 2px solid #29BFCB;
        border-radius: 3px;
        text-align: center;
        font: normal normal bold 28px/32px Arial;
        letter-spacing: 0px;
        color: #FFFFFF;
        text-transform: uppercase;
        opacity: 1;
        margin-top: 15px;
        margin-left: 148px;
        opacity: 1;
        position: relative;
        padding: 10px;
        display: flex;
        align-items: center;

    }

    .popup-button img {
        margin-right: 30px;
        width: 40px;
        height: 40px;
        margin-left: 20px;
    }

    .popup-button:hover {
        background-color: #29BFCB;
    }

    .closeButton {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        background: transparent;
        border: 0;
    }

    .pop {
        color: #fff;
    }

    h1.pop {
        top: 196px;
        left: 0.243988037109375px;
        height: 50px;
        color: var(--unnamed-color-ffd000);
        text-align: center;
        letter-spacing: 0.36px;
        color: #FFE5C5;
        text-transform: uppercase;
        margin-top: 20px;
        text-align: center;
        margin-right: 40px;
    }

    h2.pop {
        left: 100px;
        width: 632px;
        height: 48px;
        color: var(--unnamed-color-ffffff);
        text-align: center;
        letter-spacing: 0.38px;
        color: #FFFFFF;
        text-transform: uppercase;
        margin-left: 39px;
        text-align: center;
        margin-top: -12px;
        font-size: 34px;
    }

    h3.pop {
        top: 748px;
        left: 487px;
        height: 9px;
        color: var(--unnamed-color-ffffff);
        text-align: center;
        font: normal normal normal 8px/10px Arial;
        letter-spacing: 0px;
        color: #FFFFFF;
        opacity: 1;
        margin-top: 20px;
    }

    h4.pop {
        top: 196px;
        left: 280px;
        color: var(--unnamed-color-ffd000);
        text-align: center;
        letter-spacing: 0.5px;
        color: #FFE5C5;
        text-transform: uppercase;
        margin-top: 80px;
        font-size: 35px;
    }

/*     @font-face {
        font-family: 'Futura PT' !important;
        src: url(https://graduacao.uva.br/admissao/css/FuturaPTMedium.otf) !important;
    } */

    /* ===== Overlay ===== */
    .ujpop__overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .7);
        z-index: 999999;
    }

    /* ===== Dialog ===== */
    .ujpop__dialog {
        background: #00427A;
        color: #fff;
        width: min(92vw, 760px);
        /* mais largo, responsivo */
        margin: 7vh auto;
        padding: 42px 40px 32px;
        border-radius: 12px;
        position: relative;
        text-align: center;
        font-family: Arial, Helvetica, sans-serif;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
    }

    /* Close */
    .ujpop__close {
        position: absolute;
        top: 10px;
        right: 16px;
        background: none;
        border: none;
        color: #fff;
        font-size: 30px;
        line-height: 1;
        cursor: pointer;
    }

    /* Logo */
    .ujpop__logo {
        font-size: 56px;
        font-weight: 800;
        margin: 0;
    }

    .ujpop__dot {
        color: #FFD200;
    }

    /* Textos */
    .ujpop__pretitle {
        font-size: 36px;
        font-weight: 800;
        margin: 14px 0 10px;
        font-family: 'futura-pt';
        color: #FFE5C5;
    }

    .ujpop__title {
        color: #FFFFFF;
        font-size: 28px;
        font-weight: 800;
        margin: 8px 0 12px;
        font-family: 'futura-pt';
    }

    .ujpop__date {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 18px;
        font-family: 'futura-pt';
    }

    .ujpop__offer {
        font-size: 22px;
        line-height: 1.55;
        margin: 18px 0 24px;
        font-weight: 800;
        font-family: 'futura-pt';
    }

    .ujpop__yellow {
        color: #00b3d3;
        font-family: 'futura-pt';
    }

    /* CTA */
    .ujpop__cta {
        display: inline-block;
        background: #00b3d3;
        color: #FFFFFF;
        text-decoration: none;
        font-weight: 800;
        padding: 18px 28px;
        border-radius: 8px;
        font-size: 18px;
        transition: filter .2s ease;
        font-family: 'futura-pt';
    }

    .ujpop__cta:hover {
        filter: brightness(.95);
    }

    /* Rodapé */
    .ujpop__small {
        font-size: 12px;
        opacity: .95;
        margin-top: 18px;
    }

    /* Mobile ajustes finos */
    @media (max-width:480px) {
        .ujpop__logo {
            font-size: 44px;
        }

        .ujpop__pretitle {
            font-size: 20px;
            font-family: 'futura-pt';
        }

        .ujpop__title {
            font-size: 19px;
        }

        .ujpop__offer {
            font-size: 19px;
            font-family: 'futura-pt';
        }
    }
</style>

<body>



<!-- modal popup vin bf -->
<!-- <style>
  #promo-pop{position:fixed;inset:0;z-index:999999;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.72);padding:24px}
  #promo-pop.is-open{display:flex}
  #promo-pop .box{position:relative;max-width:min(920px,100%);line-height:0}
  #promo-pop img{display:block;width:100%;height:auto;max-height:88vh;object-fit:contain;border-radius:16px;cursor:pointer}
  #promo-pop .x{position:absolute;top:-14px;right:-14px;z-index:2;width:36px;height:36px;border:0;border-radius:50%;background:#fff;color:#111;font:700 22px/34px Arial,sans-serif;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.35)}
  @media(max-width:640px){#promo-pop{padding:16px}#promo-pop .x{top:8px;right:8px}}
</style>
<script>
(function () {
  var POP = {
    uva: { img: "https://inscricao.uva.br/wp-content/uploads/2026/11/popupUva.png", alt: "Black Friday UVA. Cupom BLACKFRIDAY5S até 30/11.", href: "https://www7.uva.br/inscricao/Home/IndexLab" },
    unijorge: { img: "https://inscricao.uva.br/wp-content/uploads/2026/11/popUpUj.png", alt: "Black November UJ. Cupom BLACKFRIDAY5S até 30/11.", href: "https://app.unijorge.edu.br/inscricao/Home/IndexLab" }
  };

  function marca() {
    var q = new URLSearchParams(location.search).get("popup");
    if (q === "uva") return "uva";
    if (q === "uj" || q === "unijorge") return "unijorge";
    var h = location.hostname.toLowerCase();
    if (h.indexOf("unijorge") !== -1 || h.indexOf("uj") !== -1) return "unijorge";
    if (h.indexOf("uva") !== -1) return "uva";
    return "";
  }

  function jaViu(id) {
    try { return sessionStorage.getItem("promo-pop-" + id) === "1"; } catch (e) { return false; }
  }
  function marcar(id) {
    try { sessionStorage.setItem("promo-pop-" + id, "1"); } catch (e) {}
  }

  var disparado = false;

  function abrir() {
    if (disparado || location.pathname.indexOf("/wp-admin") === 0) return;
    var id = marca();
    var item = POP[id];
    if (!item || jaViu(id)) return;
    disparado = true;
    marcar(id);

    var root = document.createElement("div");
    root.id = "promo-pop";
    root.setAttribute("role", "dialog");
    root.setAttribute("aria-modal", "true");
    root.setAttribute("aria-label", item.alt);

    var box = document.createElement("div");
    box.className = "box";

    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "x";
    btn.setAttribute("aria-label", "Fechar");
    btn.textContent = "×";

    var img = document.createElement("img");
    img.src = item.img;
    img.alt = item.alt;

    var visual = img;
    if (item.href) {
      var link = document.createElement("a");
      link.href = item.href;
      link.appendChild(img);
      visual = link;
    }

    box.appendChild(btn);
    box.appendChild(visual);
    root.appendChild(box);

    function fechar() {
      root.classList.remove("is-open");
      document.body.style.overflow = "";
      document.removeEventListener("keydown", onKey);
      root.remove();
    }
    function onKey(e) { if (e.key === "Escape") fechar(); }

    btn.addEventListener("click", fechar);
    root.addEventListener("click", function (e) { if (e.target === root) fechar(); });
    document.addEventListener("keydown", onKey);

    document.body.appendChild(root);
    document.body.style.overflow = "hidden";
    root.classList.add("is-open");
  }

  function vigiarSaida() {
    var id = marca();
    if (!id || !POP[id] || jaViu(id) || location.pathname.indexOf("/wp-admin") === 0) return;

    var pronto = false;
    setTimeout(function () { pronto = true; }, 1500);

    document.documentElement.addEventListener("mouseleave", function (e) {
      if (!pronto || e.clientY > 0) return;
      abrir();
    });

    if (window.matchMedia("(hover: none)").matches) {
      history.pushState({ promoPop: 1 }, "");
      window.addEventListener("popstate", function () {
        if (disparado || jaViu(marca())) return;
        abrir();
        history.pushState({ promoPop: 1 }, "");
      });
    }
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", vigiarSaida);
  else vigiarSaida();
})();
</script> -->
<!-- modal popup vin bf -->




    <input type="hidden" name="userip" value="XXXX" id="userIP">
    <script defer>
        function getUserIP() {
            $(function() {
                $.getJSON("https://api64.ipify.org?format=jsonp&callback=?",
                    function(json) {
                        $('#userIP').val(json.ip);
                    }
                );
            });
        }
    </script>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PCQB5X"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <?php
    if ($isTestEnvironment) {
        echo "<div style='position: fixed !important; top: 0 !important; left: 0 !important; color: red !important; z-index: 9999999 !important;'>Ambiente de teste</div>";
    }
    ?>
    <div class="modal-overlay"></div>
    <header class="header">
        <div class="header__wrapper">
            <div class="header__content header__content__home">
                <div class="header__logo">
                    <a href="/">
                        <img class="lazyload" width="110" height="30" src="<?php echo $pathToImages . 'header_logo.svg'; ?>" alt="UJ">
                        <span style="display: none !important;">Unijorge -- Transformando Vidas com Educação de Qualidade</span>
                    </a>
                </div>

                <div class="header__search"></div>

                <a href="/home-alunos" class="header__aluno">
                    ÁREA DO<br /> ALUNO
                </a>

                <div class="header__open"></div>

                <div class="header__menu">
                    <div class="menu__item">
                        <p class="menu__title">A UNIJORGE<b class="seta_desk">></b></p>
                        <div class="menu__content" style="transform: translateY(94.2%);">
                            <div class="menu__boxes">
                                <div class="boxes__item">
                                    <p class="boxes__title">Porque a Unijorge</p>

                                    <div class="boxes__grid boxes__grid--first" style="margin-top: -5px !important;">
                                        <a href="/sobre" class="box">
                                            <p class="box__title">A UNIJORGE</p>
                                            <p class="box__text">Diferenciais, corpo diretivo e valores</p>
                                        </a>
                                    </div>
                                </div>

                                <div class="boxes__item">
                                    <p class="boxes__title">Diferenciais</p>

                                    <div class="boxes__grid__boxes">
                                        <a href="/centro-de-carreiras" class="box box--yellow">
                                            <p class="box__title">Centro de<br class="mobile-only"> Carreiras</p>
                                        </a>

                                        <a href="/centro-de-idiomas" class="box box--yellow">
                                            <p class="box__title">Centro de<br> Idiomas</p>
                                        </a>

                                        <a href="/escritorio-internacional" class="box box--yellow">
                                            <p class="box__title">Escritório<br> Interna<br class="mobile-only">cional</p>
                                        </a>

                                        <a href="/home/campus-collab/" class="box box--yellow">
                                            <p class="box__title">Campus <br> Collab</p>
                                        </a>

                                        <a href="/iniciacao-cientifica" class="box box--yellow">
                                            <p class="box__title">Iniciação<br> Cientifica</p>
                                        </a>

                                        <a href="/instituto-de-saude" class="box box--yellow">
                                            <p class="box__title">Instituto<br class="mobile-only"> de Saúde</p>
                                        </a>

                                        <a href="/laboratorios" class="box box--yellow">
                                            <p class="box__title">Labora<br class="mobile-only" />tórios</p>
                                        </a>

                                        <!--a href="/nucleos-de-pratica-uj" class="box box--yellow">
                                            <p class="box__title">Núcleos de<br> Prática UJ</p>
                                        </a-->

                                        <a href="/programa-de-mentoring" class="box box--yellow">
                                            <p class="box__title">Programa de<br> Mentoring</p>
                                        </a>

                                        <a href="/publicacoes" class="box box--yellow">
                                            <p class="box__title">Publicações</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="menu_linkslaterais">
                                <div class="menu__links">
                                    <div class="menu__links__bottom">
                                        <div class="links--link" style="width: 100% !important; margin-top: -150px;">
                                            <a href="/responsabilidade-social" style="¨fot-size:10px;"> Responsabilidade social e<br> Extensão
                                            </a>
                                        </div>

                                        <!--div class="links--link" style="width: 100% !important; margin-left:29px !important;">
                                            <a href="/experiencia-uj">
                                                Experiências UJ
                                            </a>
                                        </div-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">CURSOS <b class="seta_desk">></b></p>

                        <div class="menu__content menu__content--cursos" style="transform: translateY(93.2%)">
                            <div class="menu__list">
                                <div class="list__item" style="margin: 0 150px 0 30px;">
                                    <p class="list__title"><a href="/graduacao" style="color: inherit !important;">GRADUAÇÃO</a></p>
                                    <?php
                                    $typeCourseCategoryId = get_cat_ID('Tipos de Cursos');
                                    $graduationCategoryId = get_cat_ID('Graduação');
                                    /* $urlPageListCourse = get_permalink(get_page_by_title('Listagem de Cursos')); */
                                    $urlPageListCourse = get_permalink(get_page_by_path('listagem-de-cursos'));

                                    ?>
                                    <ul>
                                        <?php
                                        $modalityCategoryId = get_cat_ID('Modalidades');
                                        $presentialCategoryId = get_cat_ID('Presencial');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$presentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Presencial</a>
                                        </li>
                                        <?php
                                        $distanceCategoryId = get_cat_ID('A Distância');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$distanceCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">A
                                                distância</a></li>
                                        <?php
                                        $semiPresentialCategoryId = get_cat_ID('Semipresencial');
                                        ?>
                                        <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$semiPresentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Semipresencial</a>
                                        </li>
                                        <ul>
                                </div>

                                <div class="list__item" style="margin: 0 150px 0 30px;">
                                    <p class="list__title" style="color: #014c84;"><a href="/pos-graduacao/" class="list__title">PÓS-GRADUAÇÃO<br class="desktop-only" /> E MBA</a></p>
                                    <?php
                                    $posGraduationCategoryId = get_cat_ID('Pós-graduação');
                                    $liveLearningCategoryId = get_cat_ID('Presencial - Live Learning');
                                    ?>
                                    <ul>
                                        <!-- <li><a href="<?php bloginfo('url'); ?>/pos-graduacao-presencial/.">Presencial</a></li>-->
                                        <li><a href="<?php bloginfo('url'); ?>/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15">On-line</a></li>
                                        <ul>
                                </div>

                                <!--div class="list__item">
                                    <div>
                                        <!?php
                                        $extensionCategoryId = get_cat_ID('Extensão');
                                        ?>
                                        <p class="list__title">Extensão</p>
                                        <ul>
                                            <li>
                                                <a href="https://landing.unijorge.edu.br/cursoslivres">Cursos Livres</a>
                                            </li>
                                            <ul>
                                    </div>

                                </div-->
                            </div>

                            <div class="menu__links">
                                <!-- <a href="#" class="menu__link">E-books</a> -->
                            </div>

                            <div class="menu__boxes">
                                <div class="boxes__item boxes__item--small">
                                    <p class="boxes__title">ÁREAS DE CONHECIMENTO</p>

                                    <div class="boxes__flex">
                                        <a href="/lista-de-cursos/?categoryId=2&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="margin-right: 0px !important; z-index: 100000;">Arquitetura, Engenharia e Tecnologias</p>
                                        </a>

                                        <a href="/lista-de-cursos/?categoryId=3&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="z-index: 100000;">Ciências sociais<br />e jurídicas</p>
                                        </a>

                                        <a href="/lista-de-cursos/?categoryId=4&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="z-index: 100000;">Comunicação<br />e Design</p>
                                        </a>

                                        <a href="/lista-de-cursos/?categoryId=5&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="z-index: 100000;">Educação</p>
                                        </a>

                                        <a href="/lista-de-cursos/?categoryId=38&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="margin-right: 0 !important; margin-left: 0px !important; z-index: 100000;">Empreendedorismo, Gestão e Negócios</p>
                                        </a>

                                        <a href="/lista-de-cursos/?categoryId=21&parentCategory=2" class="box box--yellow box--knowledge">
                                            <p class="box__title" style="z-index: 100000;">Saúde<br />e bem-estar</p>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="menu__buttons">
                                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a> -->
                                <a href="<?php bloginfo('url'); ?>/centro-universitario-ia-unijorge/" class="btn btn--newBlue desktop-only">
                                  <span>UNIVERSIDADE IA</span>
                                </a><br>

                                <a id="menuinsccontainer4" onclick="turnDropdownEditalOn4()" class="btn btn--newBlue desktop-only">INSCREVA-SE</a>
                                <div id="menuinscdisplay4">
                                    <ul class="dropdown-edital-medicina">
                                        <li class="dropdown-edital-medicina-li">
                                            <a id="btn-inscreva-se_header_cursos" href="https://app.unijorge.edu.br/inscricao" style="margin-right: 0;" class="edital-drop-inside">Graduação</a>
                                        </li>
                                        <li class="dropdown-edital-medicina-li">
                                            <a href="https://app.unijorge.edu.br/inscricao-pos/" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                                        </li>
                                    </ul>
                                </div>
                                <a href="/simulador-de-desconto/" class="btn btn--blue">Simule seu desconto</a>
                                <a href="#informacoes" rel="modal:open" class="btn btn--blue desktop-only">Solicite informações</a>
                            </div>
                            <style>
                              .menu__buttons a {
                                font-size: 14px !important;
                              }
                            </style>

                            <div class="menu__doubt">

                                <a href="https://transformauj.com.br/escolas/teste-de-orientacao-de-carreira/" class="menu__link">Teste
                                    vocacional</a>

                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">FORMAS DE INGRESSO <b class="seta_desk">></b></p>

                        <div class="menu__content content-vin" style="transform: translateY(91.2%)">
                            <div class="menu__boxes">
                                <div class="boxes__item">
                                    <div class="boxes__grid personal-vin">
                                        <?php
                                        $activeList = get_all_active_wayform();
                                        ?>

                                        <?php if ($activeList["aba_enem"] == 1) { ?>
                                            <a href="/ingresso?wayForm=enem" class="box box--diff" style="min-height: 90px !important;" style="min-height: 90px !important;">
                                                <p class="box__title">Enem</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_tradicional"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-tradicional" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Vestibular<br />tradicional</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_online"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-on-line" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Vestibular<br />online</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_transferencia_externa"] == 1) { ?>
                                            <a href="/ingresso?wayForm=transferencia-externa" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Transfe<br class="mobile-only" />rência Externa</p>
                                                <p class="box__text">Inscrição, resultado, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_diplomados"] == 1) { ?>
                                            <a href="/ingresso?wayForm=diplomados" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Diplomados</p>
                                                <p class="box__text">Inscrição, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_vestibular_anterior"] == 1) { ?>
                                            <a href="/ingresso?wayForm=vestibular-anterior" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Vestibular<br />anterior</p>
                                                <p class="box__text">Inscrição, matrícula.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_reingresso"] == 1) { ?>
                                            <a href="/ingresso?wayForm=reingresso" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Reingresso</p>
                                                <p class="box__text">Inscrição graduação, inscrição Pós-Graduação.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_reingresso"] == 1) { ?>
                                            <a href="/ingresso?wayForm=pos-graduacao" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Pós-graduação</p>
                                                <p class="box__text">Inscrição Pós-Graduação.</p>
                                            </a>
                                        <?php } ?>

                                        <?php if ($activeList["aba_segunda_licenciatura"] == 1) { ?>
                                            <!--<a href="/ingresso?wayForm=segunda_licenciatura" class="box box--diff" style="min-height: 90px !important">
                                                <p class="box__title">Segunda Licenciatura</p>
                                                <p class="box__text">Inscrição, <br>matricula.</p>
                                            </a>-->
                                        <?php } ?>

                                    </div>
                                </div>
                            </div>

                            <div class="menu__buttons">
                                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a> -->
                                <a id="menuinsccontainer3" onclick="turnDropdownEditalOn3()" class="btn btn--newBlue desktop-only">INSCREVA-SE</a>
                                <div id="menuinscdisplay3">
                                    <ul class="dropdown-edital-medicina">
                                        <li class="dropdown-edital-medicina-li">
                                            <a id="btn-inscreva-se_header_fdi" href="https://app.unijorge.edu.br/inscricao" style="margin-right: 0;" class="edital-drop-inside">Graduação</a>
                                        </li>
                                        <li class="dropdown-edital-medicina-li">
                                            <a href="https://app.unijorge.edu.br/inscricao-pos/" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                                        </li>
                                    </ul>
                                </div>
                                <a href="/simulador-de-desconto" class="btn btn--blue">SIMULE SEU DESCONTO</a>

                            </div>
                        </div>
                    </div>

                    <div class="menu__item">
                        <p class="menu__title">FINANCIAMENTO E BOLSAS <b class="seta_desk">></b></p>

                        <div class="menu__content" style="transform: translateY(92.2%)">
                            <div class="menu__boxes menu__boxes--green">

                                <div class="boxes__item">
                                    <p class="boxes__title">Financiamento</p>

                                    <div class="boxes__grid">
                                        <a href="/financiamento?financingForm=fies" class="box box--green">
                                            <p class="box__title">fies</p>
                                        </a>

                                        <!-- a href="/financiamento?financingForm=pravaler" class="box box--green">
                                            <p class="box__title">pra<br class="mobile-only" />valer</p>
                                        </a-->
                                    </div>
                                </div>

                                <div class="boxes__item">
                                    <p class="boxes__title">Bolsas e benefícios</p>

                                    <div class="boxes__grid">
                                        <a href="/bolsa-de-estudos?bagStudy=prouni" class="box box--green" style="background: #29bfcb !important;">
                                            <p class="box__title">prouni</p>

                                        </a>
                                        <a href="/bolsa-de-estudos?bagStudy=programa-de-beneficios" class="box box--green" style="background: #29bfcb !important;">
                                            <p class="box__title">Programa de Benefícios</p>
                                        </a>
                                        <a href="/convenios" class="box box--green" style="background: #29bfcb !important;">
                                            <p class="box__title">Convênios com empresas</p>
                                        </a>
                                    </div>
                                </div>

                                <div class="boxes__item">


                                </div>

                            </div>

                            <div class="menu__buttons">
                                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--newBlue desktop-only">Inscreva-se</a> -->
                                <a id="menuinsccontainer2" onclick="turnDropdownEditalOn2()" class="btn btn--newBlue desktop-only">INSCREVA-SE</a>
                                <div id="menuinscdisplay2">
                                    <ul class="dropdown-edital-medicina">
                                        <li class="dropdown-edital-medicina-li">
                                            <a id="btn-inscreva-se_header_financiamento" href="https://app.unijorge.edu.br/inscricao" style="margin-right: 0;" class="edital-drop-inside">Graduação</a>
                                        </li>
                                        <li class="dropdown-edital-medicina-li">
                                            <a href="https://app.unijorge.edu.br/inscricao-pos/" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                                        </li>
                                    </ul>
                                </div>
                                <a href="/simulador-de-desconto" class="btn btn--blue">Simulador de
                                    desconto</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="header__links">
                    <!--a href="https://eventos.unijorge.edu.br/eventos/" class="header__link">Eventos</a-->
                    <a href="/noticias" class="header__link">Notícias</a>
                    <a href="/atendimento" class="header__link">Atendimento (71) 3206-8000</a>
                    <a href="/high-school" class="header__link">High School</a>
                    <a href="/sedes" class="header__link">Campi/Unidades</a>
                    <div class="dropdown conclua-matricula">
                        <button class="header__link">Conclua sua Matrícula</button>
                        <div class="dropdown-content" style="z-index:99 !important;">
                            <a target='_blank' href="https://app.unijorge.edu.br/inscricao/" id="btn-inscreva-se_header_conclua-sua-matricula" class="header__link">Graduação</a>
                            <a target='_blank' href="https://app.unijorge.edu.br/inscricao-pos" class="header__link">Pós-Graduação</a>
                        </div>
                    </div>
                </div>

                <div class="header__buttons" style="z-index: 9;">
                    <!-- <a href="#inscricao" rel="modal:open" class="header__button header__button--pink">INSCREVA-SE</a> -->
                    <a id="menuinsccontainer" onclick="turnDropdownEditalOn()" class="header__button header__button--pink">INSCREVA-SE</a>
                    <div id="menuinscdisplay">
                        <ul class="dropdown-edital-medicina">
                            <li class="dropdown-edital-medicina-li">
                                <a id="btn-inscreva-se_header" href="https://app.unijorge.edu.br/inscricao" style="margin-right: 0;" class="edital-drop-inside">Graduação</a>
                            </li>
                            <li class="dropdown-edital-medicina-li">
                                <a href="https://app.unijorge.edu.br/inscricao-pos/" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                            </li>
                        </ul>
                    </div>
                    <a href="#informacoes" rel="modal:open" class="header__button header__button--blue">SOLICITE INFORMAÇÕES</a>

                    <script defer>
                        $(document).ready(function() {
                            $("#menuinsccontainer").on("click", function() {
                                turnDropdownEditalOn()
                            });
                        });

                        function turnDropdownEditalOn() {

                            if (document.getElementById('menuinscdisplay').style.display === "block") {
                                document.getElementById('menuinscdisplay').style.display = "none";
                            } else {
                                document.getElementById('menuinscdisplay').style.display = "block";
                            }
                        }
                        window.onclick = function(event) {
                            var myBox = document.getElementById('menuinscdisplay');

                            if (event.target.contains(myBox) && event.target !== myBox) {
                                document.getElementById('menuinscdisplay').style.display = "none";
                            }
                        }

                        function turnDropdownEditalOn2() {

                            if (document.getElementById('menuinscdisplay2').style.display === "block") {
                                document.getElementById('menuinscdisplay2').style.display = "none";
                            } else {
                                document.getElementById('menuinscdisplay2').style.display = "block";
                            }
                        }
                        window.onclick = function(event) {
                            var myBox2 = document.getElementById('menuinscdisplay2');

                            if (event.target.contains(myBox2) && event.target !== myBox) {
                                document.getElementById('menuinscdisplay2').style.display = "none";
                            }
                        }

                        function turnDropdownEditalOn3() {

                            if (document.getElementById('menuinscdisplay3').style.display === "block") {
                                document.getElementById('menuinscdisplay3').style.display = "none";
                            } else {
                                document.getElementById('menuinscdisplay3').style.display = "block";
                            }
                        }
                        window.onclick = function(event) {
                            var myBox3 = document.getElementById('menuinscdisplay3');

                            if (event.target.contains(myBox3) && event.target !== myBox) {
                                document.getElementById('menuinscdisplay3').style.display = "none";
                            }
                        }

                        function turnDropdownEditalOn4() {

                            if (document.getElementById('menuinscdisplay4').style.display === "block") {
                                document.getElementById('menuinscdisplay4').style.display = "none";
                            } else {
                                document.getElementById('menuinscdisplay4').style.display = "block";
                            }
                        }
                        window.onclick = function(event) {
                            var myBox4 = document.getElementById('menuinscdisplay4');

                            if (event.target.contains(myBox4) && event.target !== myBox) {
                                document.getElementById('menuinscdisplay4').style.display = "none";
                            }
                        }

                    </script>

                </div>
                <div class="header__actions">
                    <a class="header__home-alunos" href="/home-alunos/">ÁREA DO ALUNO</a>
                    <div class="dropdown">
                        <button class="login"><img loading="lazy" width="11" height="15" src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu lazyload" alt="bonequinho de login">LOGIN</button>
                        <div class="dropdown-content" style="z-index:99 !important;">
                            <a style="margin-left: 8px !important; margin-right: 0 !important;" target='_blank' href="https://portalaluno.unijorge.edu.br/" class="login-inside">ALUNO</a>
                            <a style="margin-left: 21px !important; margin-right: 0 !important;" target='_blank' href="https://portalprofessor.unijorge.edu.br/Login" class="login-inside">PROFESSOR</a>
                        </div>
                    </div>
                </div>
            </div>
        </div> 

        <script>
        (function(){const u=()=>{document.querySelectorAll('label.about__tab, .about__tab').forEach(e=>{if('Porque a UJ'===e.textContent.trim())e.textContent='Por que a UJ'})};'loading'===document.readyState?document.addEventListener('DOMContentLoaded',u):u();new MutationObserver(u).observe(document.body,{childList:true,subtree:true,characterData:true})})();
        </script>   

    </header>       