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
  $courseId = get_the_ID();
  $fieldsDistance = get_field('campos_modalidade_ead');
  $fieldsPresential = get_field('campos_modalidade_presencial');
  $fieldsSemiPresential = get_field('campos_modalidade_semipresencial');
  $fieldsCourse = get_field('campos_do_curso');
  $categoriesCourse = get_the_category($courseId);
  $hasCategoryPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Presencial' || $o->name === 'Presencial - Live Learning'; });
  $hasCategoryEADInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'A Distância' || $o->name === 'On-line'; });
  $hasCategorySemiPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Semipresencial'; });
?>
<section class="course">
  <?php
    get_template_part('template-part/course-page/course-page', 'intro',
    array('fieldsCourse' => $fieldsCourse, 'fieldsModalityPresential' => $fieldsPresential,
          'fieldsModalityEad' => $fieldsDistance, 'fieldsModalitySemiPresential' => $fieldsSemiPresential,
          'hasCategoryPresentialInCourse' => $hasCategoryPresentialInCourse, 'hasCategoryEADInCourse'=> $hasCategoryEADInCourse,
          'hasCategorySemiPresentialInCourse' => $hasCategorySemiPresentialInCourse));
  ?>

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

      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-investimento" />
        <label for="presencial-investimento">Admissão e<br /> Investimento</label>
      </div>

      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-diferenciais" />
        <label for="presencial-diferenciais">
          <p class="mobile-only">Diferenciais e<br> Mercado de <br />Trabalho</p>
          <p class="desktop-only">Diferenciais e<br> Mercado de Trabalho</p>
        </label>
      </div>

      <div class="course__tab">
        <input type="radio" name="presencial-tab" id="presencial-coordenadores" />
        <label for="presencial-coordenadores">Coordenadores</label>
      </div>
    </div>

    <div data-tab-content="presencial-apresentacao">
      <?php
        get_template_part('template-part/pages/course/course', 'presentation-presential',
        array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential));
      ?>

      <?php include 'course-about.php'; ?>
      <?php include 'differentials.php'; ?>
      <?php include 'differentials-list.php'; ?>
      <!-- include 'depoiments.php'; -->
      <?php include 'course-methodology.php'; ?>
      <?php include 'modern.php'; ?>
      <?php include 'course-entry.php'; ?>
      <?php include 'course-exchange.php'; ?>
      <!-- include 'campus.php'; -->
      <!-- include 'doubts.php'; -->
      <?php include 'course-suggestions.php'; ?>
    </div>

    <div data-tab-content="presencial-planos">
      <?php include 'course-plans.php'; ?>
      <?php include 'regulation.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="presencial-investimento">
      <?php include 'investment.php'; ?>
      <?php include 'course-steps.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="presencial-diferenciais">
      <?php include 'differentials-diff.php'; ?>
      <?php include 'differentials-list-diff.php'; ?>
      <?php include 'differentials-cta.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="presencial-coordenadores">
      <?php include 'course-coordinators.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>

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

      <div class="course__tab">
        <input type="radio" name="ead-tab" id="ead-investimento" />
        <label for="ead-investimento">Admissão e<br /> Investimento</label>
      </div>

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
      <?php include 'presentation-ead.php'; ?>
      <?php include 'course-about.php'; ?>
      <?php include 'differentials.php'; ?>
      <?php include 'differentials-list.php'; ?>
      <!-- include 'depoiments.php'; -->
      <?php include 'course-methodology.php'; ?>
      <?php include 'modern.php'; ?>
      <?php include 'course-entry.php'; ?>
      <?php include 'course-exchange.php'; ?>
      <!-- include 'campus.php'; -->
      <!-- include 'doubts.php'; -->
      <?php include 'course-suggestions.php'; ?>
    </div>

    <div data-tab-content="ead-planos">
      <?php include 'course-plans.php'; ?>
      <?php include 'regulation.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="ead-investimento">
      <?php include 'investment.php'; ?>
      <?php include 'course-steps.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="ead-diferenciais">
      <?php include 'differentials-diff.php'; ?>
      <?php include 'differentials-list-diff.php'; ?>
      <?php include 'differentials-cta.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="ead-coordenadores">
      <?php include 'course-coordinators.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>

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

      <div class="course__tab">
        <input type="radio" name="semipresencial-tab" id="semipresencial-investimento" />
        <label for="semipresencial-investimento">Admissão e<br /> Investimento</label>
      </div>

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
      <?php include 'presentation-semi.php'; ?>
      <?php include 'course-about.php'; ?>
      <?php include 'differentials.php'; ?>
      <?php include 'differentials-list.php'; ?>
      <!-- include 'depoiments.php'; -->
      <?php include 'course-methodology.php'; ?>
      <?php include 'modern.php'; ?>
      <?php include 'course-entry.php'; ?>
      <?php include 'course-exchange.php'; ?>
      <!-- include 'campus.php'; -->
      <!-- include 'doubts.php'; -->
      <?php include 'course-suggestions.php'; ?>
    </div>

    <div data-tab-content="semipresencial-planos">
      <?php include 'course-plans.php'; ?>
      <?php include 'regulation.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="semipresencial-investimento">
      <?php include 'investment.php'; ?>
      <?php include 'course-steps.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="semipresencial-diferenciais">
      <?php include 'differentials-diff.php'; ?>
      <?php include 'differentials-list-diff.php'; ?>
      <?php include 'differentials-cta.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>

    <div data-tab-content="semipresencial-coordenadores">
      <?php include 'course-coordinators.php'; ?>
      <!-- include 'doubts.php'; -->
    </div>
  </div>
</section>
