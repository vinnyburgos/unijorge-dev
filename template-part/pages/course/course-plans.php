<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsCourse = $args['fieldsCourse'];
  $fieldPlanStudyDescription = $fieldsModality['plano_de_estudos']['descricao'];
  $fieldCurriculumGrid = $fieldsModality['plano_de_estudos']['grade'];
  $fieldDurationCourse = $fieldsModality['duracao'];
  $fieldCourseLoad = $fieldsModality['carga_horaria_das_disciplinas'];
  $fieldComplementaryActivityTime = $fieldsModality['tempo_atividades_complementares'];
  $fieldInternshipTime = $fieldsModality['tempo_de_estagio'];
  $fieldCourseLoadTotal = $fieldsModality['carga_horaria_total_das_disciplinas'];
  $fieldAdditionalInfo = $fieldsModality['informacoes_adicionais'];
?>
<div class="course-plans">
  <p class="course-plans__title">disciplinas do curso</p>
  <p class="course-plans__description"><?php echo $fieldPlanStudyDescription;?></p>

  <div class="course-plans__infos">
    <?php if($fieldDurationCourse) : ?>
    <div class="course-plans__info">
      <p class="info__title">Duração estimada:</p>
      <p class="info__text"><?php echo $fieldDurationCourse;?></p>
    </div>
    <?php endif; ?>
    <?php if($fieldCourseLoad) : ?>
    <div class="course-plans__info">
      <p class="info__title">Carga horária das disciplinas:</p>
      <p class="info__text"><?php echo $fieldCourseLoad;?></p>
    </div>
    <?php endif; ?>
    <?php if($fieldComplementaryActivityTime) : ?>
    <div class="course-plans__info">
      <p class="info__title">Atividades complementares:</p>
      <p class="info__text"><?php echo $fieldComplementaryActivityTime;?></p>
    </div>
    <?php endif; ?>
    <?php if($fieldInternshipTime) : ?>
    <div class="course-plans__info">
      <p class="info__title">Estágio:</p>
      <p class="info__text"><?php echo $fieldInternshipTime;?></p>
    </div>
    <?php endif; ?>
    <?php if($fieldCourseLoadTotal) : ?>
    <div class="course-plans__info">
      <p class="info__title">Carga horária total:</p>
      <p class="info__text"><?php echo $fieldCourseLoadTotal;?></p>
    </div>
    <?php endif;?>
    <?php if($fieldAdditionalInfo) : ?>
    <div class="course-plans__info">
      <p class="info__title">Informações adicionais:</p>
      <p class="info__text"><?php echo $fieldAdditionalInfo;?></p>
    </div>
    <?php endif;?>
  </div>

  <div class="course-plans__grid">
    <?php if($fieldCurriculumGrid) : ?>
    <?php foreach ($fieldCurriculumGrid as $fieldCurriculum) : ?>
    <?php
      $subjects = $fieldCurriculum['materias'];
    ?>
    <div class="course-plans__period">
      <?php
        $categoriesCourse = get_the_category();
        $categoryPostGraduate = get_category_by_slug('pos-graduacao');
        $categoryPostGraduateId = $categoryPostGraduate->term_id;
        $isCategoryPostGraduateIsExistInCourse = in_category($categoryPostGraduateId);
      ?>
      <?php if($isCategoryPostGraduateIsExistInCourse) : ?>
      <p class="period__title">disciplinas</p>
      <?php endif;?>
      <?php if(!$isCategoryPostGraduateIsExistInCourse) : ?>
      <p class="period__title">semestre</p>
      <?php endif;?>

      <ul class="period__list">
        <?php foreach($subjects as $subject) : ?>
        <?php
          $subjectName = $subject['titulo_da_materia'];
          $subjectTime = $subject['carga_horaria'];
        ?>
        <li>
          <p><?php echo $subjectName;?></p>
          <span><?php echo $subjectTime;?></span>
        </li>
        <?php endforeach;?>
      </ul>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>