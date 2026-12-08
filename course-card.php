<?php
require_once get_template_directory() . '/inc/course-enrollment.php';

$typeProgramCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
$fieldsOfCourse = get_field('campos_do_curso');
$filterCategoryModalityId = $args['categoryModality'];
$filterCategoryModalitySlug = '';
if ($filterCategoryModalityId) {
  $filterCategoryModalitySlug = get_the_category_by_ID($filterCategoryModalityId);
}
$courseId = get_the_ID();
$categoriesCourse = get_the_category();
$courseTypeTerm = UJ_Course_Enrollment::get_course_type_term($courseId);
$enrollmentBaseUrl = UJ_Course_Enrollment::get_base_url($courseId, (array) $fieldsOfCourse);

// Mantem o parametro legado usado hoje pela listagem de Pos, sem usar
// essa condicao para decidir a plataforma de destino.
$listExtraArgs = [];
if ($courseTypeTerm instanceof WP_Term && $courseTypeTerm->slug === 'pos-graduacao') {
  $listExtraArgs['button_id'] = 'pagina_de_cursos_site';
}

$linkButtonSubscription = UJ_Course_Enrollment::build_url(
  $enrollmentBaseUrl,
  'UJ | Site | Listagem de Cursos',
  $listExtraArgs
);
$courseLinkTarget = ($courseTypeTerm instanceof WP_Term && $courseTypeTerm->slug === 'pos-graduacao') ? '_blank' : '_self';
$enrollmentLinkTarget = '_blank';
$hasCategoryPresential = !!array_filter($categoriesCourse, function ($objectModality) {
  if ($objectModality->name === 'Presencial') {
    return true;
  }
});
$hasCategoryEAD = !!array_filter($categoriesCourse, function ($objectModality) {
  if ($objectModality->name === 'A Distância' || $objectModality->name === 'On-line') {
    return true;
  }
});
$hasCategorySemiPresential = !!array_filter($categoriesCourse, function ($objectModality) {
  if ($objectModality->name === 'Semipresencial') {
    return true;
  }
});
$fieldsEad = get_field('campos_modalidade_ead');
?>
<div class="list__course">
  <div>
    <div class="course__header">
      <h5
        class="course__label
          <?php foreach ($categoriesCourse as $category) : ?>
          <?php if ($category->category_parent === $typeProgramCategoryId) : ?>
          <?php
              if ($category->name === 'Pós-graduação') :
                $isMBA = get_field('mba');
                if ($isMBA) :
                  echo 'pos-mba';
                endif;
                if (!$isMBA) :
                  echo 'pos-graduacao';
                endif;
              endif;
          ?>
          <?php if ($category->name !== 'Pós-graduação') :
                echo $category->name; ?>
          <?php endif; ?>
          <?php endif; ?>
          <?php endforeach; ?>
        ">
        <?php
        foreach ($categoriesCourse as $category) :
        ?>
          <?php if ($category->category_parent === $typeProgramCategoryId) : ?>
            <?php
            if ($category->name === 'Pós-graduação') :
              $isMBA = get_field('mba');
              if ($isMBA) :
                echo 'Pós-Graduação / MBA';
              endif;
              if (!$isMBA) :
                echo $category->name;
              endif;
            endif;
            ?>
            <?php if ($category->name !== 'Pós-graduação') :
              echo $category->name; ?>
            <?php endif; ?>
          <?php endif; ?>
        <?php endforeach; ?>
      </h5>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if ($fieldsPresential['inscricoes_abertas'] && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
        <?php if ($fieldsPresential['inscricoes_abertas']) : ?>
          <p class="status__title status__title--open">Inscrições Abertas</p>
        <?php endif; ?>
      <?php endif; ?>
      <?php if (!$fieldsPresential['inscricoes_abertas'] && $fieldsEad['inscricoes_abertas'] && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
        <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
        <?php if ($fieldsEad['inscricoes_abertas']) : ?>
          <p class="status__title status__title--open">Inscrições Abertas</p>
        <?php endif; ?>
      <?php endif; ?>
      <?php if (!$fieldsPresential['inscricoes_abertas'] && !$fieldsEad['inscricoes_abertas'] && $fieldsSemiPresential['inscricoes_abertas'] && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
        <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
        <?php if ($fieldsSemiPresential['inscricoes_abertas']) : ?>
          <p class="status__title status__title--open">Inscrições Abertas</p>
        <?php endif; ?>
      <?php endif; ?>
      <div class="course-title-card">
        <h2 class="course__title"><a style="text-decoration: none;color:#515151!important;" class="course__title" href="<?php the_permalink(); ?><?php echo strlen($filterCategoryModalitySlug) > 0 ? '?modalidade=' . $filterCategoryModalitySlug : ''; ?>"><?php the_title(); ?></a></h2>
        
        <?php 
        $tag_novo = get_field('tag_novos_cursos');

        if ($tag_novo == 'Ativo') : ?>
            <span class="tag-novo">NOVO CURSO</span>
        <?php endif; ?>
      </div>

    </div>

    <div class="course__info course__info--description">
      <p class="info__text"><?php echo mb_strimwidth($fieldsOfCourse['descricao'], 0, 150, "..."); ?></p>
    </div>

    <div class="course__infos course__infos--1">

      <div class="course__info course__info--modality">
        <ul>
          <li>
            <span class="Presencial"></span>
            <?php
            $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
            foreach ($categoriesCourse as $category) :
            ?>
              <?php if ($category->category_parent === $categorieModalitiesId) : ?>
                <!--?php echo '<span class="'.$category->name.'"></span>' .  $category->name . '<br>'; ?-->
                <?php
                if (!isset($categoriesCourse[$index + 1])) {
                  $modalidades_t .= $category->name;
                } else {
                  $modalidades_t .= $category->name . ', ';
                }
                ?>
              <?php endif; ?>
            <?php endforeach; ?>
            <?php
            echo rtrim($modalidades_t, ', ');
            ?>
          </li>
          <li>
            <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
              <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
              <?php if ($fieldsPresential['duracao']) : ?>
                <?php echo '<span class="duracao"></span>' .  $fieldsPresential['duracao']; ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
              <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
              <?php if ($fieldsEad['duracao']) : ?>
                <?php echo '<span class="duracao"></span>' .  $fieldsEad['duracao']; ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
              <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
              <?php if ($fieldsSemiPresential['duracao']) : ?>
                <?php echo '<span class="duracao"></span>' .  $fieldsSemiPresential['duracao']; ?>
              <?php endif; ?>
            <?php endif; ?>
          </li>
        </ul>
        <ul>
          <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
            <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
            <?php if ($fieldsPresential['proxima_turma']) : ?>
              <?php echo '<li><span class="proximaturma"></span><p>Próxima Turma:</p>' .  $fieldsPresential['proxima_turma'] . '</li>'; ?>
            <?php endif; ?>
          <?php endif; ?>
          <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
            <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
            <?php if ($fieldsEad['proxima_turma']) : ?>
              <?php echo '<li><span class="proximaturma"></span><p>Próxima Turma:</p>' .  $fieldsEad['proxima_turma'] . '</li>'; ?>
            <?php endif; ?>
          <?php endif; ?>
          <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
            <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
            <?php if ($fieldsSemiPresential['proxima_turma']) : ?>
              <?php echo '<li><span class="proximaturma"></span><p>Próxima Turma:</p>' .  $fieldsSemiPresential['proxima_turma'] . '</li>'; ?>
            <?php endif; ?>
          <?php endif; ?>

          <!--li>
              <!-?php if($fieldsOfCourse['habilitacao']) : ?>
              <!-?php echo '<span class="habilitacao"></span>' .  $fieldsOfCourse['habilitacao'];?>
              <!-?php endif;?>
            </li-->
        </ul>
      </div>
    </div>
  </div>

  <!--
  <div class="course__infos course__infos--2">

    <div class="course__info">
      <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if ($fieldsPresential['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga horária:</p>
      <p class="info__text"><?php echo $fieldsPresential['carga_horaria_das_disciplinas']; ?></p>
      <?php endif; ?>
      <?php endif; ?>
      <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if ($fieldsEad['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga horária:</p>
      <p class="info__text"><?php echo $fieldsEad['carga_horaria_das_disciplinas']; ?></p>
      <?php endif; ?>
      <?php endif; ?>
      <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
      <?php if ($fieldsSemiPresential['carga_horaria_das_disciplinas']) : ?>
      <p class="info__title">Carga hprária:</p>
      <p class="info__text"><?php echo $fieldsSemiPresential['carga_horaria_das_disciplinas']; ?></p>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  -->

  <div class="course__status">

    <div class="status__content">
      <?php
      if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') :
      ?>
        <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
        <?php if ($fieldsPresential['validador_de_destaque']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsPresential['validador_de_destaque']; ?>
            </p>
          </div>
        <?php endif; ?>
        <?php if ($fieldsPresential['validador_de_destaque_2']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsPresential['validador_de_destaque_2']; ?>
            </p>
          </div>
        <?php endif; ?>
      <?php endif; ?>
      <?php
      if ($hasCategoryEAD || $filterCategoryModalitySlug === 'A Distância' || $filterCategoryModalitySlug === 'On-line') :
      ?>
        <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
        <?php if ($fieldsEad['validador_de_destaque']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsEad['validador_de_destaque']; ?>
            </p>
          </div>
        <?php endif; ?>
        <?php if ($fieldsEad['validador_de_destaque_2']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsEad['validador_de_destaque_2']; ?>
            </p>
          </div>
        <?php endif; ?>
      <?php endif; ?>
      <?php
      if ($hasCategorySemiPresential || $filterCategoryModalitySlug === 'Semipresencial') :
      ?>
        <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
        <?php if ($fieldsSemiPresential['validador_de_destaque']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsSemiPresential['validador_de_destaque']; ?>
            </p>
          </div>
        <?php endif; ?>
        <?php if ($fieldsSemiPresential['validador_de_destaque_2']) : ?>
          <div class="status__content__enade">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1914_883)">
                <path d="M2.84611 2.77775H6.17945C6.79278 2.77775 7.22222 2.71997 7.22222 3.33331V2.2222C7.22222 1.60886 6.79278 1.11108 6.17945 1.11108H1.735C0.623891 1.11108 -0.255554 2.29164 0.0683351 3.88886C0.0683351 3.88886 1.06334 9.09719 1.13334 9.42108C1.31834 10.2778 2.31333 11.1111 3.37833 11.1111H7.24389C7.85778 11.1111 7.22222 10.0577 7.22222 9.44442V8.33331C7.22222 8.94664 6.79278 9.44442 6.17945 9.44442H3.95722C3.34389 9.44442 2.93889 8.86553 2.84611 8.33331C2.75333 7.80108 1.96611 4.25942 1.96611 4.25942C1.78111 3.19442 2.23222 2.77775 2.84611 2.77775ZM17.1861 2.77775H13.8528C13.2394 2.77775 12.2222 2.71997 12.2222 3.33331V2.2222C12.2222 1.60886 13.2394 1.11108 13.8528 1.11108H18.2972C19.4083 1.11108 20.2883 2.29164 19.9639 3.88886C19.9639 3.88886 19.0567 9.12164 18.98 9.44442C18.7833 10.2778 17.8456 11.1111 16.7578 11.1111H12.7878C12.1744 11.1111 12.2222 10.0577 12.2222 9.44442V8.33331C12.2222 8.94664 13.2394 9.44442 13.8528 9.44442H16.075C16.6883 9.44442 17.0939 8.86553 17.1861 8.33331C17.2783 7.80108 18.0661 4.25942 18.0661 4.25942C18.2506 3.19442 17.8 2.77775 17.1861 2.77775ZM11.5733 12.2222C11.5733 8.35664 10.0683 12.2222 10.0683 12.2222C10.0683 12.2222 8.40167 8.35664 8.40167 12.2222C8.40167 16.0877 6.57333 17.7778 6.57333 17.7778H13.4022C13.4017 17.7778 11.5733 16.0877 11.5733 12.2222Z" fill="#FFAC33" />
                <path d="M16.1795 3.65392C16.1795 7.41781 12.4183 13.7606 10.0683 13.7606C7.71778 13.7606 3.95723 7.41781 3.95723 3.65392C3.95723 0.767808 4.51279 0.143364 5.6239 0.143364C6.38723 0.143364 8.97112 0.128364 10.0683 0.128364L13.9572 0.127808C15.5778 0.127253 16.1795 0.507808 16.1795 3.65392Z" fill="#FFCC4D" />
                <path d="M15 18.3334C15 18.9467 15.1261 19.4445 14.5128 19.4445H5.62389C5.01 19.4445 5 18.9467 5 18.3334V17.7778C5 17.1645 5.64667 16.6667 6.22556 16.6667H13.9572C14.5361 16.6667 15 17.1645 15 17.7778V18.3334Z" fill="#C1694F" />
                <path d="M16.1111 19.2361C16.1111 19.6583 16.2028 20 15.4156 20H4.72111C4.00333 20 3.88889 19.6583 3.88889 19.2361V19.0972C3.88889 18.675 4.29889 18.3333 4.72111 18.3333H15.4156C15.8372 18.3333 16.1111 18.675 16.1111 19.0972V19.2361Z" fill="#C1694F" />
              </g>
              <defs>
                <clipPath id="clip0_1914_883">
                  <rect width="20" height="20" fill="white" />
                </clipPath>
              </defs>
            </svg>
            <p>
              <?php echo $fieldsSemiPresential['validador_de_destaque_2']; ?>
            </p>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- <p class="status__text status__text--open">Matricule-se nesta semana e<br/> garanta até 70% de desconto.</p>
              <p class="status__text status__text--close">Matricule-se antecipadamente<br /> para garantir descontos!</p> -->

      <div class="course__buttons">
        <?php
        $linkButtonAboutCourse = $fieldsOfCourse['link_do_botao_conhecer_o_curso'];
        ?>
        <?php if ($linkButtonAboutCourse) : ?>
          <a target="<?php echo esc_attr($courseLinkTarget); ?>" href="<?php echo esc_url($linkButtonAboutCourse); ?>" class="course__button about">Conheça o Curso</a>
        <?php endif; ?>
        <?php if (!$linkButtonAboutCourse) : ?>
          <a target="<?php echo esc_attr($courseLinkTarget); ?>" href="<?php the_permalink(); ?><?php echo strlen($filterCategoryModalitySlug) > 0 ? '?modalidade=' . $filterCategoryModalitySlug : ''; ?>" class="course__button about">Conheça o Curso</a>
        <?php endif; ?>

        <?php if ($linkButtonSubscription) : ?>
          <a target="<?php echo esc_attr($enrollmentLinkTarget); ?>" rel="noopener noreferrer" href="<?php echo esc_url($linkButtonSubscription); ?>" class="course__button" id="btn_inscreva-se_lista-de-cursos">Inscreva-se</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<style>
  .courses__list .list__course .course__header .status__title {
    display: none !important;
  }

  .courses__list .list__course {
    min-height: 380px !important;
  }

  .courses__list .list__course .course__title {
    padding-top: 0 !important;
    width: fit-content;
    text-wrap: auto;
  }

  .courses__list .list__course .course__label {
    font-size: 13px;
    padding: 8px 20px;
  }

  .courses__list .list__course .course__buttons {
    display: flex;
  }

  .courses__list .list__course .course__button {
    font-size: 13px;
  }

  .courses__list .list__course .course__button.about {
    margin-right: 5px;
  }

  .courses__list .list__course .course__info--modality ul li {
    font-size: 15px;
  }

  .courses__list .list__course .course__status .status__content__enade {
    background-color: transparent;
  }

  .courses__list .list__course .course__status .status__content__enade svg {
    width: 18px;
    height: 18px;
  }

  .courses__list .list__course .course__status .status__content__enade p {
    font-size: 14px;
    line-height: 19px;
  }

  .courses__list .list__course .course__header {
    margin-bottom: 15px;
  }

  .courses__list .list__course .course__status .status__content__enade {
    margin-top: 5px;
  }

  div.course-title-card {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    justify-content: space-between;
    align-items: flex-start;
    padding-top: 15px !important;
  }

  span.tag-novo {
    display: flex;
    align-items: center;
    text-wrap: nowrap;
    color: #014c84;
    font-weight: bolder;
    background: #ffe5c5;
    padding: 6px 8px;
    border-radius: 5px;
    width: max-content;
    font-weight: 600;
    font-size: 12px;
    font-family: inherit !important;
  }

  @media (min-width: 1440px) {
    .courses__list .list__course {
      width: calc(33% - 18px) !important;
    }
  }

  @media (min-width: 900px) {
    .courses__list .list__course .course__info .info__text {
      margin-bottom: 15px;
    }
  }
</style>