<?php
function array_search_modality_is_exists(array $array, callable $comparitor) {
  return array_filter(
      $array,
      function ($element) use ($comparitor) {
          if ($comparitor($element)) {
              return $element;
          }
      }
  );
}
function filterSudyAreaCategoryName($objectCategory) {
  $parentCategoryStudysAreaId = get_cat_ID('Áreas de Estudo');
  if($objectCategory->category_parent === $parentCategoryStudysAreaId) {
    return $objectCategory;
  }
}

require_once get_template_directory() . '/inc/course-enrollment.php';
  $courseId = get_the_ID();
  $fieldsDistance = get_field('campos_modalidade_ead');
  $fieldsPresential = get_field('campos_modalidade_presencial');
  $fieldsSemiPresential = get_field('campos_modalidade_semipresencial');
  $fieldsCourse = get_field('campos_do_curso');
  $categoriesCourse = get_the_category($courseId);
  $hasCategoryPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Presencial' || $o->name === 'Presencial - Live Learning'; });
  $hasCategoryEADInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'A Distância' || $o->name === 'On-line'; });
  $hasCategorySemiPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Semipresencial'; });
  $hasCategoryLiveLearningInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Presencial - Live Learning'; });

  // URL de inscricao: override do curso > padrao do Tipo de Curso (ACF na categoria).
  $enrollmentBaseUrl = UJ_Course_Enrollment::get_base_url($courseId, (array) $fieldsCourse);
  $enrollmentUrls = [
    'presential' => UJ_Course_Enrollment::build_url($enrollmentBaseUrl, 'UJ | Site | Curso | GP'),
    'ead' => UJ_Course_Enrollment::build_url($enrollmentBaseUrl, 'UJ | Site | Curso | EAD'),
    'semi' => UJ_Course_Enrollment::build_url($enrollmentBaseUrl, 'UJ | Site | Curso | GSP'),
    'about' => UJ_Course_Enrollment::build_url($enrollmentBaseUrl, 'UJ | Site | Curso | Sobre'),
  ];

?>
<section class="course">
  <?php
    get_template_part('template-part/pages/course/course', 'intro',
    array('fieldsCourse' => $fieldsCourse, 'fieldsModalityPresential' => $fieldsPresential,
          'fieldsModalityEad' => $fieldsDistance, 'fieldsModalitySemiPresential' => $fieldsSemiPresential,
          'hasCategoryPresentialInCourse' => $hasCategoryPresentialInCourse, 'hasCategoryEADInCourse'=> $hasCategoryEADInCourse,
          'hasCategorySemiPresentialInCourse' => $hasCategorySemiPresentialInCourse));
  ?>
  <?php if($hasCategoryPresentialInCourse) : ?>
  <div data-tab-content="presencial">
    <div class="course__tabs" data-active-tab="presencial-apresentacao">
      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-apresentacao" checked />
        <label for="presencial-apresentacao">Apresentação</label>
      </div>

      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-planos" />
        <label for="presencial-planos">Grade<br /> Curricular</label>
      </div>
      <?php if($fieldsPresential['inscricoes_abertas']) : ?>
      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-investimento" />
        <label for="presencial-investimento">Admissão e<br /> Investimento</label>
      </div>
      <?php endif;?>

      <?php if(!$hasCategoryLiveLearningInCourse) : ?>
      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-diferenciais" />
        <label for="presencial-diferenciais">
          <p class="mobile-only">Diferenciais e<br> Mercado de <br />Trabalho</p>
          <p class="desktop-only">Diferenciais e<br> Mercado de Trabalho</p>
        </label>
      </div>
      <?php endif; ?>

      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-coordenadores" />
        <label for="presencial-coordenadores">Coordenadores</label>
      </div>
    </div>

    <div data-tab-content="presencial-apresentacao">
      <?php
        get_template_part('template-part/pages/course/course', 'presentation-presential',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'enrollmentUrl' => $enrollmentUrls['presential']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'about',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'enrollmentUrl' => $enrollmentUrls['about']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'who-course',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
      <?php get_template_part('template-part/sections/sections', 'depoiments', null); ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'methodology',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'modern',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'entry',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'exchange',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_campus']) : ?>
      <?php
        get_template_part('template-part/sections/sections', 'campus-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php endif; ?>
      <?php
        get_template_part('template-part/pages/course/course', 'suggestions',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId));
      ?>
    </div>

    <div data-tab-content="presencial-planos">
      <?php
        get_template_part('template-part/pages/course/course', 'plans',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'regulation',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php if($fieldsPresential['inscricoes_abertas']) : ?>
    <div data-tab-content="presencial-investimento">
      <?php
        get_template_part('template-part/pages/course/course', 'investment',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'steps',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId));
      ?>
      <?php // include 'course-steps.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php endif;?>

    <div data-tab-content="presencial-diferenciais">
      <?php
        get_template_part('template-part/pages/course/course', 'who-course-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-cta',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <?php // include 'differentials-cta.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="presencial-coordenadores">
      <?php
        get_template_part('template-part/pages/course/course', 'coordinators',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>
  <?php endif; ?>
  <?php if($hasCategoryEADInCourse) : ?>
  <div data-tab-content="ead">
    <div class="course__tabs" data-active-tab="ead-apresentacao">
      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-apresentacao" checked />
        <label for="ead-apresentacao">Apresentação</label>
      </div>

      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-planos" />
        <label for="ead-planos">Grade<br /> Curricular</label>
      </div>
      <?php if($fieldsDistance['inscricoes_abertas']) : ?>
      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-investimento" />
        <label for="ead-investimento">Admissão e<br /> Investimento</label>
      </div>
      <?php endif;?>

      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-diferenciais" />
        <label for="ead-diferenciais">
          <p class="mobile-only">Diferenciais e<br> Mercado de <br />Trabalho</p>
          <p class="desktop-only">Diferenciais e<br> Mercado de Trabalho</p>
        </label>
      </div>

      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-coordenadores" />
        <label for="ead-coordenadores">Coordenadores</label>
      </div>
    </div>

    <div data-tab-content="ead-apresentacao">
      <?php
        get_template_part('template-part/pages/course/course', 'presentation-ead',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'enrollmentUrl' => $enrollmentUrls['ead']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'about',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'enrollmentUrl' => $enrollmentUrls['about']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'who-course',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
      <?php get_template_part('template-part/sections/sections', 'depoiments', null); ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'methodology',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'modern',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'entry',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'exchange',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_campus']) : ?>
      <?php
        get_template_part('template-part/sections/sections', 'campus-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php endif; ?>
      <?php
        get_template_part('template-part/pages/course/course', 'suggestions',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId));
      ?>
    </div>

    <div data-tab-content="ead-planos">
      <?php
        get_template_part('template-part/pages/course/course', 'plans',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'regulation',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php if($fieldsDistance['inscricoes_abertas']) : ?>
    <div data-tab-content="ead-investimento">
      <?php
        get_template_part('template-part/pages/course/course', 'investment',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'steps',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php endif;?>

    <div data-tab-content="ead-diferenciais">
      <?php
        get_template_part('template-part/pages/course/course', 'who-course-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-cta',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="ead-coordenadores">
      <?php
        get_template_part('template-part/pages/course/course', 'coordinators',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>
  <?php endif; ?>
  <?php if($hasCategorySemiPresentialInCourse) : ?>
  <div data-tab-content="semipresencial">
    <div class="course__tabs" data-active-tab="semipresencial-apresentacao">
      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-apresentacao" checked />
        <label for="semipresencial-apresentacao">Apresentação</label>
      </div>

      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-planos" />
        <label for="semipresencial-planos">Grade<br /> Curricular</label>
      </div>
      <?php if($fieldsSemiPresential['inscricoes_abertas']) : ?>

      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-investimento" />
        <label for="semipresencial-investimento">Admissão e<br /> Investimento</label>
      </div>
      <?php endif;?>

      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-diferenciais" />
        <label for="semipresencial-diferenciais">
          <p class="mobile-only">Diferenciais e<br> Mercado de <br />Trabalho</p>
          <p class="desktop-only">Diferenciais e<br> Mercado de Trabalho</p>
        </label>
      </div>

      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-coordenadores" />
        <label for="semipresencial-coordenadores">Coordenadores</label>
      </div>
    </div>

    <div data-tab-content="semipresencial-apresentacao">
      <?php
        get_template_part('template-part/pages/course/course', 'presentation-semi',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'enrollmentUrl' => $enrollmentUrls['semi']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'about',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'enrollmentUrl' => $enrollmentUrls['about']));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'who-course',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
      <?php get_template_part('template-part/sections/sections', 'depoiments', null); ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'methodology',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'modern',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'entry',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
      <?php
        get_template_part('template-part/pages/course/course', 'exchange',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php endif; ?>
      <?php if($fieldsCourse['secoes_adicionais']['secao_campus']) : ?>
      <?php
        get_template_part('template-part/sections/sections', 'campus-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php endif; ?>
      <?php
        get_template_part('template-part/pages/course/course', 'suggestions',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId));
      ?>
    </div>
    <div data-tab-content="semipresencial-planos">
      <?php
        get_template_part('template-part/pages/course/course', 'plans',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'regulation',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php if($fieldsSemiPresential['inscricoes_abertas']) : ?>
    <div data-tab-content="semipresencial-investimento">
      <?php
        get_template_part('template-part/pages/course/course', 'investment',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'steps',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
    <?php endif;?>

    <div data-tab-content="semipresencial-diferenciais">
      <?php
        get_template_part('template-part/pages/course/course', 'who-course-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-list-diff',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <?php
        get_template_part('template-part/pages/course/course', 'differentials-cta',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="semipresencial-coordenadores">
      <?php
        get_template_part('template-part/pages/course/course', 'coordinators',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential));
      ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>
  <?php endif;?>
</section>

<script>
  (function () {
    /**
     * Regra de Pós-graduação: o conteúdo do .course-intro__label é "Pós-graduação".
     * Quando for, nas tabs do EAD:
     * - o label de #ead-planos passa a ser "Plano de Estudos";
     * - os .course__tab pais de #ead-investimento, #ead-diferenciais e
     *   #ead-coordenadores são removidos.
     */
    function normalize(text) {
      var value = (text || '').replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();

      if (typeof value.normalize === 'function') {
        value = value.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
      }

      return value;
    }

    function isPostGraduationCourse() {
      var target = normalize('Pós-graduação');
      var labels = document.querySelectorAll('.course-intro__label');

      for (var i = 0; i < labels.length; i++) {
        if (normalize(labels[i].textContent).indexOf(target) !== -1) {
          return true;
        }
      }

      return false;
    }

    // Acha o .course__tab que é pai do input com o id informado.
    function findTabByInputId(root, id) {
      var element = root.querySelector('#' + id);

      while (element && element !== root) {
        if (element.classList && element.classList.contains('course__tab')) {
          return element;
        }

        element = element.parentNode;
      }

      return null;
    }

    function applyPostGraduationRule() {
      if (!isPostGraduationCourse()) {
        return;
      }

      var eadTabContent = document.querySelector('[data-tab-content="ead"]');

      if (!eadTabContent) {
        return;
      }

      var plansLabel = eadTabContent.querySelector('label[for="ead-planos"]');

      if (plansLabel) {
        plansLabel.textContent = 'Plano de Estudos';
      }

      ['ead-investimento', 'ead-diferenciais', 'ead-coordenadores'].forEach(function (id) {
        var tab = findTabByInputId(eadTabContent, id);

        if (tab && tab.parentNode) {
          tab.parentNode.removeChild(tab);
        }
      });
    }

    // Quando sobram apenas 2 tabs no container, elas ficam metade/metade.
    function harmonizeTwoTabs() {
      var tabsContainers = document.querySelectorAll('.course__tabs');

      for (var i = 0; i < tabsContainers.length; i++) {
        var container = tabsContainers[i];
        var tabs = [];

        for (var j = 0; j < container.children.length; j++) {
          var child = container.children[j];

          if (child.classList && child.classList.contains('course__tab')) {
            tabs.push(child);
          }
        }

        if (tabs.length !== 2) {
          continue;
        }

        container.style.display = 'flex';
        container.style.flexWrap = 'nowrap';

        for (var k = 0; k < tabs.length; k++) {
          tabs[k].style.flex = '1 1 50%';
          tabs[k].style.width = '50%';
          tabs[k].style.maxWidth = '50%';
          tabs[k].style.minWidth = '0';
        }
      }
    }

    function run() {
      applyPostGraduationRule();
      harmonizeTwoTabs();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', run);
    } else {
      run();
    }

    // Reexecuta depois do load, caso algum script do tema recrie as tabs.
    window.addEventListener('load', run);
  })();
</script>
