<?php
$typeProgramCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
$fieldsOfCourse = get_field('campos_do_curso');
$filterCategoryModalityId = $args['categoryModality'];
$filterCategoryModalitySlug = '';
if($filterCategoryModalityId) {
  $filterCategoryModalitySlug = get_the_category_by_ID($filterCategoryModalityId);
}
$courseId = get_the_ID();
$categoriesCourse = get_the_category();
$hasCategoryPresential = !!array_filter($categoriesCourse, function($objectModality) {
  if($objectModality->name === 'Presencial') {
    return true;
  }
});
$hasCategoryEAD = !!array_filter($categoriesCourse, function($objectModality) {
  if($objectModality->name === 'A Distância' || $objectModality->name === 'On-line') {
    return true;
  }
});
$hasCategorySemiPresential = !!array_filter($categoriesCourse, function($objectModality) {
  if($objectModality->name === 'Semipresencial') {
    return true;
  }
});
$fieldsEad = get_field('campos_modalidade_ead');
?>
<div class="list__course">
  <div class="course__header">
    <h5 class="course__label">
      <?php
        foreach( $categoriesCourse as $category ) :
      ?>
      <?php if($category->category_parent === $typeProgramCategoryId) : ?>
      <?php
        if($category->name === 'Pós-graduação') :
          $isMBA = get_field('mba');
          if($isMBA) :
            echo 'MBA';
          endif;
          if(!$isMBA) :
            echo $category->name;
          endif;
        endif;
      ?>
      <?php if($category->name !== 'Pós-graduação') :
          echo $category->name; ?>
      <?php endif; ?>
      <?php endif; ?>
      <?php endforeach; ?>
      em</h5>
    <h2 class="course__title"><?php the_title(); ?></h2>
  </div>

  <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
  <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
  <?php if($fieldsPresential['validador_de_destaque']) : ?>
  <div class="course__flag">
    <p><?php echo $fieldsPresential['validador_de_destaque'];?></p>
  </div>
  <?php endif;?>
  <?php endif;?>
  <?php if(!$hasCategoryPresential && $hasCategoryEAD || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
  <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
  <?php if($fieldsEad['validador_de_destaque']) : ?>
  <div class="course__flag">
    <p><?php echo $fieldsEad['validador_de_destaque'];?></p>
  </div>
  <?php endif;?>
  <?php endif;?>
  <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential || $filterCategoryModalitySlug === 'Semipresencial') : ?>
  <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
  <?php if($fieldsSemiPresential['validador_de_destaque']) : ?>
  <div class="course__flag">
    <p><?php echo $fieldsSemiPresential['validador_de_destaque'];?></p>
  </div>
  <?php endif;?>
  <?php endif;?>


  <div class="course__info course__info--description">
    <p class="info__text"><?php echo mb_strimwidth($fieldsOfCourse['descricao'], 0, 200, "...");?></p>
  </div>

  <div class="course__infos course__infos--1">
    <div class="course__info">
      <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if($fieldsPresential['proxima_turma']) : ?>
      <p class="info__title">Próxima turma:</p>
      <p class="info__text"><?php echo $fieldsPresential['proxima_turma'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if($fieldsEad['proxima_turma']) : ?>
      <p class="info__title">Próxima turma:</p>
      <p class="info__text"><?php echo $fieldsEad['proxima_turma'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential= get_field('campos_modalidade_semipresencial'); ?>
      <?php if($fieldsSemiPresential['proxima_turma']) : ?>
      <p class="info__title">Próxima turma:</p>
      <p class="info__text"><?php echo $fieldsSemiPresential['proxima_turma'];?></p>
      <?php endif;?>
      <?php endif;?>
    </div>

    <div class="course__info course__info--modality">
      <p class="info__title">Modalidade:</p>

      <p class="info__text">
        <?php
          $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
          foreach( $categoriesCourse as $category ) :
        ?>
        <?php if($category->category_parent === $categorieModalitiesId) : ?>
        <?php echo $category->name . '<br/>'; ?>
        <?php endif; ?>
        <?php endforeach; ?>
      </p>
    </div>
  </div>

  <div class="course__infos course__infos--2">
    <?php if($fieldsOfCourse['habilitacao']) : ?>
    <div class="course__info">
      <p class="info__title">Habilitação:</p>
      <p class="info__text"><?php echo $fieldsOfCourse['habilitacao'];?></p>
    </div>
    <?php endif;?>

    <div class="course__info">
      <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if($fieldsPresential['duracao']) : ?>
      <p class="info__title">Duração:</p>
      <p class="info__text"><?php echo $fieldsPresential['duracao'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if($fieldsEad['duracao']) : ?>
      <p class="info__title">Duração:</p>
      <p class="info__text"><?php echo $fieldsEad['duracao'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential= get_field('campos_modalidade_semipresencial'); ?>
      <?php if($fieldsSemiPresential['duracao']) : ?>
      <p class="info__title">Duração:</p>
      <p class="info__text"><?php echo $fieldsSemiPresential['duracao'];?></p>
      <?php endif;?>
      <?php endif;?>
    </div>

    <div class="course__info">
      <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if($fieldsPresential['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga horária:</p>
      <p class="info__text"><?php echo $fieldsPresential['carga_horaria_das_disciplinas'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if($fieldsEad['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga horária:</p>
      <p class="info__text"><?php echo $fieldsEad['carga_horaria_das_disciplinas'];?></p>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential= get_field('campos_modalidade_semipresencial'); ?>
      <?php if($fieldsSemiPresential['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga horária:</p>
      <p class="info__text"><?php echo $fieldsSemiPresential['carga_horaria_das_disciplinas'];?></p>
      <?php endif;?>
      <?php endif;?>
    </div>
  </div>

  <div class="course__status">
    <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
    <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
    <?php if($fieldsPresential['inscricoes_abertas']) : ?>
    <p class="status__title status__title--open">Inscrições Abertas</p>
    <?php endif;?>
    <?php endif;?>
    <?php if(!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
    <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
    <?php if($fieldsEad['inscricoes_abertas']) : ?>
    <p class="status__title status__title--open">Inscrições Abertas</p>
    <?php endif;?>
    <?php endif;?>
    <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
    <?php $fieldsSemiPresential= get_field('campos_modalidade_semipresencial'); ?>
    <?php if($fieldsSemiPresential['inscricoes_abertas']) : ?>
    <p class="status__title status__title--open">Inscrições Abertas</p>
    <?php endif;?>
    <?php endif;?>
    <!-- course__status--close -->
    <!-- <p class="status__title status__title--open">Inscrições Abertas</p>
            <p class="status__title status__title--close">Inscrições Encerradas</p> -->

    <div class="status__content">
      <?php if($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if($fieldsPresential['inscricoes_abertas']) : ?>
      <?php if($fieldsPresential['texto_de_apoio_inscricoes_abertas']) : ?>
      <p class="status__text status__text--open">
        <?php echo $fieldsPresential['texto_de_apoio_inscricoes_abertas'];?>
      </p>
      <?php endif;?>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if($fieldsEad['inscricoes_abertas']) : ?>
      <?php if($fieldsEad['texto_de_apoio_inscricoes_abertas']) : ?>
      <p class="status__text status__text--open">
        <?php echo $fieldsEad['texto_de_apoio_inscricoes_abertas'];?>
      </p>
      <?php endif; ?>
      <?php endif;?>
      <?php endif;?>
      <?php if(!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential= get_field('campos_modalidade_semipresencial');  ?>
      <?php if($fieldsSemiPresential['inscricoes_abertas']) : ?>
      <?php if($fieldsSemiPresential['texto_de_apoio_inscricoes_abertas']) : ?>
      <p class="status__text status__text--open">
        <?php echo $fieldsSemiPresential['texto_de_apoio_inscricoes_abertas'];?>
      </p>
      <?php endif;?>
      <?php endif;?>
      <?php endif;?>
      <!-- <p class="status__text status__text--open">Matricule-se nesta semana e<br/> garanta até 70% de desconto.</p>
              <p class="status__text status__text--close">Matricule-se antecipadamente<br /> para garantir descontos!</p> -->

      <div class="course__buttons">
        <a href="<?php the_permalink();?>" class="course__button">Conhecer curso</a>
        <a href="#inscricao" rel="modal:open" class="course__button">Inscrição</a>
      </div>
    </div>
  </div>
</div>
