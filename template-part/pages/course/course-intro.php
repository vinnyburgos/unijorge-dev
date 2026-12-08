<?php
$courseId = get_the_ID();
$pathToImages = get_template_directory_uri() . '/dist/images/';
$args = $args ?? [];

$fieldsPresencial      = $args['fieldsModalityPresential']      ?? [];
$fieldsEad             = $args['fieldsModalityEad']             ?? [];
$fieldsSemiPresential  = $args['fieldsModalitySemiPresential']  ?? [];
$fieldsCourse          = $args['fieldsCourse']                  ?? [];

$discountPhrasePresenital = $fieldsPresencial['texto_de_apoio_inscricoes_abertas'] ?? '';
$categories = get_the_category($courseId);
$categories = is_array($categories) ? $categories : [];
$categoryTypeCourseId = get_cat_ID('Tipos de Cursos');

$titulo_h1_lab = '';


function filterTypeCourseByName($objectCategory)
{
  $categoryTypeCourseId = get_cat_ID('Tipos de Cursos');
  if ($objectCategory->category_parent === $categoryTypeCourseId) {
    return $objectCategory;
  }
}
$filteredTypeCourses = array_values(array_filter($categories ?: [], 'filterTypeCourseByName'));
$typeCourseObj = !empty($filteredTypeCourses) ? array_shift($filteredTypeCourses) : null;
$typeCourse = ($typeCourseObj && isset($typeCourseObj->name)) ? $typeCourseObj->name : '';

$categoryNames = array_map(function ($category) {
  return isset($category->name) ? $category->name : '';
}, $categories);

$isGraduationCourse = ($typeCourse === 'Graduação') || in_array('Graduação', $categoryNames, true);
$introHasCategoryPresential = in_array('Presencial', $categoryNames, true) || in_array('Presencial - Live Learning', $categoryNames, true);
$introHasCategoryEad = in_array('A Distância', $categoryNames, true) || in_array('On-line', $categoryNames, true);
$introHasCategorySemiPresential = in_array('Semipresencial', $categoryNames, true);

// Use WP function if available, otherwise fall back to provided fields/args
if (function_exists('get_the_title')) {
  $courseName = get_the_title();
} else {
  $courseName = $fieldsCourse['titulo'] ?? $fieldsCourse['title'] ?? $args['course_title'] ?? '';
}
$discountPhrasePresenital = $fieldsPresencial['texto_de_apoio_inscricoes_abertas'] ?? '';
$phraseSupport = $fieldsCourse['frase_de_apoio'] ?? '';
$isSubscriptionOpenedPresential = (bool) ($fieldsPresencial['inscricoes_abertas'] ?? false);
$subscriptionOpenedPresentialTextSupport = $fieldsPresencial['texto_de_apoio_inscricoes_abertas'] ?? '';

$isSubscriptionOpenedEad = (bool) ($fieldsEad['inscricoes_abertas'] ?? false);
$subscriptionOpenedEadTextSupport = $fieldsEad['texto_de_apoio_inscricoes_abertas'] ?? '';

$isSubscriptionOpenedSemiPresential = (bool) ($fieldsSemiPresential['inscricoes_abertas'] ?? false);
$subscriptionOpenedSemiPresentialTextSupport = $fieldsSemiPresential['texto_de_apoio_inscricoes_abertas'] ?? '';

$validatorsImagesPresential = $fieldsPresencial['imagens_dos_validadores'] ?? [];
$validatorsImagesEad = $fieldsEad['imagens_dos_validadores'] ?? [];
$validatorsImagesSemiPresential = $fieldsSemiPresential['imagens_dos_validadores'] ?? [];


// -------------------------
// JSON dos menores valores
// -------------------------
// URL do JSON
$jsonUrl = 'https://graduacao.unijorge.edu.br/forms/admissao/controlFront/proxymenorvalor.php';

// Carrega o JSON via cURL
$ch = curl_init($jsonUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$jsonData = curl_exec($ch);
curl_close($ch);

// Decodifica o JSON em array; se falhar, usa array vazio
$valoresCursos = json_decode($jsonData, true) ?: [];
if (!is_array($valoresCursos)) {
  $valoresCursos = [];
}

// Função para normalizar arrays
if (!function_exists('uj_normalize_array')) {
  function uj_normalize_array($value): array
  {
    if (is_array($value)) return $value;
    if (is_object($value)) return (array) $value;

    if (is_string($value) && $value !== '') {
      // tenta JSON
      $json = json_decode($value, true);
      if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
        return $json;
      }

      // tenta serialized (caso venha de meta)
      $unser = maybe_unserialize($value);
      if (is_array($unser)) {
        return $unser;
      }
    }

    return [];
  }
}

// Função para pegar o menor valor por ID
function getMenorValorCurso($cursoId, $valoresCursos)
{
  if (empty($cursoId)) return null;

  $valores = uj_normalize_array($valoresCursos);

  if (isset($valores['valores'])) {
    $valores = uj_normalize_array($valores['valores']);
  }

  if (!is_array($valores) || empty($valores)) return null;

  foreach ($valores as $v) {
    $v = uj_normalize_array($v);

    if (($v['id'] ?? null) == $cursoId) {
      return $v['menor_valor'] ?? null;
    }
  }

  return null;
}
?>
<div class="course-intro course-intro--tabs">

  <!-- BOX BRANCO COM ABAS -->
  <div id="box-branco-course-tab" class="course-tabs" role="tablist" aria-label="Modalidades do curso">
    <div class="course-tabs__nav">
      <button class="tab-link" role="tab" aria-selected="true" aria-controls="tab-presential" id="tabbtn-presential" data-target="presential">
        Presencial
      </button>
      <button class="tab-link" role="tab" aria-selected="false" aria-controls="tab-ead" id="tabbtn-ead" data-target="ead">
        A Distância
      </button>
      <button class="tab-link" role="tab" aria-selected="false" aria-controls="tab-semipresential" id="tabbtn-semipresential" data-target="semipresential">
        Semipresencial
      </button>
    </div>

    <div class="course-tabs__content">
      <!-- ----------------- -->
      <!-- DIVS COM VALORES -->
      <!-- ----------------- -->
      <?php
      $camposEad = get_field('campos_modalidade_ead') ?: [];
      $eadId = $camposEad['id_curso_ead'] ?? null;
      $valorEad = $eadId ? getMenorValorCurso($eadId, $valoresCursos) : null;

      $camposPresencial = get_field('campos_modalidade_presencial') ?: [];
      $presId = $camposPresencial['id_curso_presencial'] ?? null;
      $valorGP = $presId ? getMenorValorCurso($presId, $valoresCursos) : null;

      $camposSemi = get_field('campos_modalidade_semipresencial') ?: [];
      $semiId = $camposSemi['id_curso_semipresencial'] ?? null;
      $valorGSP = $semiId ? getMenorValorCurso($semiId, $valoresCursos) : null;
      ?>

      <?php if ($valorEad !== null && $introHasCategoryEad): ?>
        <div id="id-curso-ead-<?php echo $camposEad['id_curso_ead']; ?>" style="display:none;">
          Valor do curso EAD nas demais mensalidades: R$ <?php echo number_format($valorEad, 2, ',', '.'); ?>
        </div>
      <?php endif; ?>

      <?php if ($valorGP !== null && $presId && $introHasCategoryPresential): ?>
        <div id="id-curso-gp-<?php echo esc_attr($presId); ?>" style="display:none;">
          Valor do curso GP nas demais mensalidades: R$ <?php echo number_format($valorGP, 2, ',', '.'); ?>
        </div>
      <?php endif; ?>

      <?php if ($valorGSP !== null && $semiId && $introHasCategorySemiPresential): ?>
        <div id="id-curso-gsp-<?php echo esc_attr($semiId); ?>" style="display:none;">
          Valor do curso GSP nas demais mensalidades: R$ <?php echo number_format($valorGSP, 2, ',', '.'); ?>
        </div>
      <?php endif; ?>

      <!-- Presencial -->
      <section id="tab-presential" class="tab-content is-active" role="tabpanel" aria-labelledby="tabbtn-presential">
        <?php if ($isSubscriptionOpenedPresential): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorGP, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <div class="tab-actions">
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoPresential); ?>">SIMULE SEU DESCONTO</a>
          </div>
          <?php if ($subscriptionOpenedPresentialTextSupport): ?>
            <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedPresentialTextSupport); ?></div>
          <?php endif; ?>
        <?php elseif ($isGraduationCourse && $introHasCategoryPresential): ?>
          <div class="course-waitlist" data-course-waitlist="gp">
            <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
            <a href="#informacoes"
               rel="modal:open"
               class="tab-button tab-button--primary js-course-waitlist"
               data-lead-origin="UJ | Site | Avise-me">QUERO SER AVISADO</a>
          </div>
        <?php elseif (!$isGraduationCourse): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorGP, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoPresential); ?>">SIMULE SEU DESCONTO</a>
          <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
        <?php endif; ?>
      </section>

      <!-- EAD (idêntico à primeira aba) -->
      <section id="tab-ead" class="tab-content" role="tabpanel" aria-labelledby="tabbtn-ead" hidden>
        <?php if ($isSubscriptionOpenedEad): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorEad, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <div class="tab-actions">
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoEad); ?>">SIMULE SEU DESCONTO</a>
          </div>
          <?php if ($subscriptionOpenedEadTextSupport): ?>
            <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedEadTextSupport); ?></div>
          <?php endif; ?>
        <?php elseif ($isGraduationCourse && $introHasCategoryEad): ?>
          <div class="course-waitlist" data-course-waitlist="ead">
            <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
            <a href="#informacoes"
               rel="modal:open"
               class="tab-button tab-button--primary js-course-waitlist"
               data-lead-origin="UJ | Site | Avise-me">QUERO SER AVISADO</a>
          </div>
        <?php elseif (!$isGraduationCourse): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorEad, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoEad); ?>">SIMULE SEU DESCONTO</a>
          <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
        <?php endif; ?>
      </section>

      <!-- Semipresencial (idêntico à primeira aba) -->
      <section id="tab-semipresential" class="tab-content" role="tabpanel" aria-labelledby="tabbtn-semipresential" hidden>
        <?php if ($isSubscriptionOpenedSemiPresential): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorGSP, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <div class="tab-actions">
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoSemiPresential); ?>">SIMULE SEU DESCONTO</a>
          </div>
          <?php if ($subscriptionOpenedSemiPresentialTextSupport): ?>
            <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedSemiPresentialTextSupport); ?></div>
          <?php endif; ?>
        <?php elseif ($isGraduationCourse && $introHasCategorySemiPresential): ?>
          <div class="course-waitlist" data-course-waitlist="gsp">
            <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
            <a href="#informacoes"
               rel="modal:open"
               class="tab-button tab-button--primary js-course-waitlist"
               data-lead-origin="UJ | Site | Avise-me">QUERO SER AVISADO</a>
          </div>
        <?php elseif (!$isGraduationCourse): ?>
          <div class="preco-container">
            <p class="preco-legenda">A partir de</p>
            <div class="preco-linha">
              <p class="preco-valor">R$<?php echo number_format($valorGSP, 2, ',', '.'); ?></p>
              <p class="preco-mes">/mês</p>
            </div>
          </div>
          <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaInscricaoSemiPresential); ?>">SIMULE SEU DESCONTO</a>
          <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
        <?php endif; ?>
      </section>
    </div>
  </div>
  <style>
    .course-intro__discount {
      width: 100%;
      height: auto;
      background: #FFEFDC;
      color: #000;
      z-index: 9999;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-pack: center;
      -ms-flex-pack: center;
      justify-content: center;
      -webkit-box-align: center;
      -ms-flex-align: center;
      align-items: center;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      -webkit-box-orient: vertical;
      -ms-flex-direction: column;
      flex-direction: column;
      padding: 10px 35px;
      font-weight: 600;
    }

    @media (min-width: 900px) {
      .course-intro__discount {
        position: absolute;
        top: 0;
        right: 0;
        display: inline !important;
        width: 330px;
        padding: 20px 30px;
      }
    }

    a .course-intro__discount {
      color: #000 !important;
    }
  </style>
  <style>
    /* ====== INTRO TABS (novo layout) ====== */
    .course-intro--tabs {
      position: relative;
    }

    .course-intro__banner {
      position: relative;
    }

    .course-intro__image img {
      display: block;
      width: 100%;
      height: auto;
    }

    .course-intro__content {
      position: absolute;
      left: 24px;
      bottom: auto;
      color: #fff;
      max-width: min(60vw, 720px);
      top: 20px;
    }

    .course-intro__label {
      display: block;
      font-size: 1rem;
      opacity: .95;
    }

    .course-intro__title {
      font-size: clamp(24px, 3.5vw, 48px);
      line-height: 1.1;
      margin: 4px 0 6px 0;
    }

    .course-intro__subtitle {
      font-size: 1rem;
      opacity: .95;
    }

    /* BOX branco (tabs)  */
    .course-tabs {
      position: absolute;
      right: 24px;
      bottom: 13px;
      width: min(440px, 92vw);
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 12px 28px rgba(0, 0, 0, .14);
      padding: 20px;
      z-index: 5;
    }

    @media (max-width: 980px) {
      .course-tabs {
        position: static;
        margin: 16px auto 0 auto;
        width: 100%;
      }

      .course-intro__content {
        position: static;
        color: #0f172a;
        padding: 16px 12px 0;
      }
    }

    .course-tabs__nav {
      display: flex;
      gap: 8px;
      margin-bottom: 20px;
    }

    .course-tabs__nav .tab-link {
      flex: 1;
      background: rgba(162, 205, 255, 0.2);
      border: 1px solid #014c84;
      color: #014c84;
      border-radius: 0;
      padding: 10px 12px;
      font-weight: 700;
      font-size: 11px;
      cursor: pointer;
      transition: all .2s ease;
    }

    .course-tabs__nav .tab-link.is-active {
      background: #014c84;
      color: #fff;
      border-color: #014c84;
    }

    .tab-content {
      display: block;
    }

    .tab-content[hidden] {
      display: none !important;
    }

    .tab-price {
      font-size: 1rem;
      font-weight: 400;
      color: #014c84;
      margin: 8px 0 0 0;
      text-align: center;
    }

    .tab-price a span {
      color: #219ED3 !important;
    }

    .tab-help {
      font-size: .9rem;
      color: #334155;
      margin-bottom: 14px;
    }

    .tab-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .tab-button {
      display: inline-block;
      text-decoration: none;
      padding: 10px 96px;
      border: 1px solid transparent;
      font-family: Neutro !important;
      font-size: 17px;
    }

    .tab-button--primary {
      background: #00b3d3;
      color: #fff;
      font-weight: 600;
      width: 100%;
      text-align: center;
    }

    .tab-button--ghost {
      background: #fff;
      color: #014c84;
      border-color: #014c84;
    }

    .tab-closed {
      color: #7c8795;
      font-style: italic;
    }

    .course-waitlist {
      border-top: 1px solid rgba(41, 75, 114, 0.5);
      padding-top: 18px;
      text-align: center;
    }

    .course-waitlist__title {
      color: #014c84;
      font-family: 'Neutro';
      font-size: 24px;
      font-weight: 700;
      line-height: 1.15;
      margin: 4px 0 20px;
    }

    .preco-container {
      text-align: left;
      font-family: Arial, sans-serif;
      border-top: 1px solid rgba(41, 75, 114, 0.5);
      padding-top: 10px;
      display: inline-block;
      width: 398px;
    }

    .preco-legenda {
      color: #014c84;
      font-size: 14px;
      margin: 5px 0 -6px 0;
      font-family: 'Neutro';
      font-weight: 600;
    }

    .preco-linha {
      display: flex;
      align-items: flex-end;
      gap: 4px;
    }

    .preco-valor {
      color: #014c84;
      font-size: 32px;
      font-weight: bold;
      margin: 10px 0 20px;
      font-family: 'Neutro';
    }

    .preco-mes {
      color: #35597b;
      font-size: 16px;
      margin: 0 0 24px 0;
      font-family: 'Neutro';
      font-weight: 600;
    }

    .course-intro__image picture::before {
      background: linear-gradient(90deg, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.4));
    }

    @media (min-width: 900px) {
      .course-intro {
        margin: 0 auto 100px;
      }
    }

    @media (max-width: 980px) {
      .tab-button {
        padding: 10px 64px;
        width: 100%;
        text-align: center;
      }

      .course-tabs {
        margin-bottom: -89px !important;
      }

      .course-intro__banner {
        padding: 0px 41px;
      }

      .course-types--pills {
        display: none !important;
      }

      .preco-container {
        width: 100%;
      }

      .preco-valor {
        margin-bottom: 10px;
        font-size: 40px;
      }

      .preco-mes {
        margin-bottom: 10px;
        font-size: 22px;
      }

      .preco-legenda {
        margin-top: 10px;
        font-size: 18px;
      }

      .course-tabs {
        padding: 25px 35px;
      }

      .course-intro__status {
        justify-content: center;
      }
    }

    @media (max-width: 900px) {
      .course__tabs {
        margin-top: 150px;
      }
    }
  </style>
  <div class="course-intro__banner">
    <div class="course-intro__image">
      <picture>
        <?php
        $bannerDesktop = $fieldsCourse['banner_desktop']['url'];
        $bannerMobile = $fieldsCourse['banner_mobile']['url'];
        ?>
        <?php if ($bannerDesktop) : ?>
          <source media="(min-width:900px)" srcset="<?php echo $bannerDesktop; ?>">
        <?php endif; ?>
        <?php if ($bannerMobile) : ?>
          <img src="<?php echo $bannerMobile; ?>'?>" alt="tag">
        <?php endif; ?>
        <?php if (!$bannerDesktop) : ?>
          <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'placeholder-images/1440x363.png'; ?>"">
        <?php endif; ?>
        <?php if (!$bannerMobile) : ?>
        <img src=" <?php echo $pathToImages . 'placeholder-images/375x326.png'; ?>" alt="<?php echo $courseName; ?>">
        <?php endif; ?>
      </picture>
    </div>

    <?php if ($isSubscriptionOpenedPresential) : ?>
      <h2 data-intro-info-modality="presential" class="course-intro__status course-intro__status--open">Inscrições Abertas
      </h2>
    <?php endif; ?>
    <?php if ($isSubscriptionOpenedEad) : ?>
      <p data-intro-info-modality="ead" class="course-intro__status course-intro__status--open">Inscrições Abertas</p>
    <?php endif; ?>
    <?php if ($isSubscriptionOpenedSemiPresential) : ?>
      <p data-intro-info-modality="semipresential" class="course-intro__status course-intro__status--open">Inscrições
        Abertas</p>
    <?php endif; ?>
    <?php if ($typeCourse === 'Pós-graduação') : ?>
      <?php $isMBA = get_field('mba');
      if ($isMBA) : ?>
        <span class="course-intro__label" aria-labelledby="titulo-curso-intro"> MBA em</span>
        <?php /*LAB!*/ $titulo_h1_lab .= 'MBA em ' ?>
      <?php endif; ?>
      <?php if (!$isMBA) : ?>
        <span class="course-intro__label" aria-labelledby="titulo-curso-intro"><?php echo $typeCourse; ?> em</span>
        <?php /*LAB!*/ $titulo_h1_lab .= $typeCourse . ' em ' ?>
      <?php endif; ?>
    <?php endif; ?>
    <?php if ($typeCourse !== 'Pós-graduação') : ?>
      <span class="course-intro__label" aria-labelledby="titulo-curso-intro"><?php echo $typeCourse; ?> em</span>
      <?php /*LAB!*/ $titulo_h1_lab .= $typeCourse . ' em ' ?>
    <?php endif; ?>
    <?php if ($courseName) : ?>
      <h1 class="course-intro__title" aria-labelledby="titulo-curso"><?php echo $courseName; ?></h1>
      <?php /*LAB!*/ $titulo_h1_lab .= $courseName . ' ';
      echo '<p style="display: none;">' . $titulo_h1_lab . '</p>' ?>
    <?php endif; ?>
    <?php if ($phraseSupport) : ?>
      <p class="course-intro__subtitle"><?php echo $phraseSupport; ?></p>
    <?php endif; ?>
  </div>

  <?php get_template_part('template-part/pages/course/course', 'types'); ?>

  <p class="course-intro__text">Toda a qualidade com a experiência que<br /> a convivência nos Campi possibilita.</p>

  <div data-intro-info-modality="presential" class="course-intro__tags">
    <?php if ($validatorsImagesPresential) : ?>
      <?php foreach ($validatorsImagesPresential as $validatorImagePresential) : ?>
        <?php
        $validatorImageDesktop = $validatorImagePresential['imagem_desktop']['url'];
        $validatorImageMobile = $validatorImagePresential['imagem_mobile']['url'];
        // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
        ?>
        <div class="course-intro__tag">
          <picture>
            <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop; ?>">
            <img src="<?php echo $validatorImageMobile; ?>" alt="<?php echo $validatorImageAltText; ?>">
          </picture>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div data-intro-info-modality="ead" class="course-intro__tags">
    <?php if ($validatorsImagesEad) : ?>
      <?php foreach ($validatorsImagesEad as $validatorImageEad) : ?>
        <?php
        $validatorImageDesktop = $validatorImageEad['imagem_desktop']['url'];
        $validatorImageMobile = $validatorImageEad['imagem_mobile']['url'];
        // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
        ?>
        <div class="course-intro__tag">
          <picture>
            <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop; ?>">
            <img src="<?php echo $validatorImageMobile; ?>" alt="<?php echo $validatorImageAltText; ?>">
          </picture>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div data-intro-info-modality="semipresential" class="course-intro__tags">
    <?php if ($validatorsImagesSemiPresential) : ?>
      <?php foreach ($validatorsImagesSemiPresential as $validatorImageSemiPresential) : ?>
        <?php
        $validatorImageDesktop = $validatorImageSemiPresential['imagem_desktop']['url'];
        $validatorImageMobile = $validatorImageSemiPresential['imagem_mobile']['url'];
        // $validatorImageAltText = $validatorImageMobile['imagem_mobile']['alt'];
        ?>
        <div class="course-intro__tag">
          <picture>
            <source media="(min-width:900px)" srcset="<?php echo $validatorImageDesktop; ?>">
            <img src="<?php echo $validatorImageMobile; ?>" alt="<?php echo $validatorImageAltText; ?>">
          </picture>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.course-tabs');
    if (!container) return;

    const buttons = container.querySelectorAll('.tab-link');
    const panels = container.querySelectorAll('.tab-content');

    function activate(target) {
      buttons.forEach(btn => {
        const isActive = btn.dataset.target === target;
        btn.classList.toggle('is-active', isActive);
        btn.setAttribute('aria-selected', String(isActive));
      });

      panels.forEach(panel => {
        const id = panel.id.replace('tab-', '');
        const show = id === target;
        if (show) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', 'hidden');
        }
      });
    }

    buttons.forEach(btn => {
      btn.addEventListener('click', () => activate(btn.dataset.target));
    });

    // pega o cat da URL
    const params = new URLSearchParams(window.location.search);
    const cat = params.get('cat');
    const modalidadeParam = params.get('modalidade');

    // ativa a aba correta conforme o parâmetro cat
    if (cat === '16') {
      activate('presential');
    } else if (cat === '17') {
      activate('ead');
    } else if (cat === '18') {
      activate('semipresential');
    } else if (modalidadeParam === 'Presencial') {
      activate('presential');
      const url = new URL(window.location.href);
      if (url.searchParams.get('cat') !== '16') {
        url.searchParams.set('cat', '16');
        window.location.href = url.toString();
      }
    } else if (modalidadeParam === 'A Distância') {
      activate('ead');
      if (url.searchParams.get('cat') !== '17') {
        url.searchParams.set('cat', '17');
        window.location.href = url.toString();
      }
    } else if (modalidadeParam === 'On-line') {
      activate('ead');
      if (url.searchParams.get('cat') !== '17') {
        url.searchParams.set('cat', '17');
        window.location.href = url.toString();
      }
    } else if (modalidadeParam === 'Semipresencial') {
      activate('semipresential');
      if (url.searchParams.get('cat') !== '18') {
        url.searchParams.set('cat', '18');
        window.location.href = url.toString();
      }
    }

  });
</script>