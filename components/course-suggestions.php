<?php
  $listCourse = $args['listCourse'];
?>
<?php if($listCourse) : ?>
<div class="course-suggestions">
  <h3 class="course-suggestions__title">cursos que<br /> podem interessar</h3>

  <div class="course-suggestions__slider">
    <div class="swiper">
      <div class="swiper-wrapper">
        <?php foreach($listCourse as $course) : ?>
        <?php
          $courseName = $course->post_title;
          $courseLink = get_permalink($course->ID);
          $groupFieldsCourse = get_field('campos_do_curso', $course->ID);
          $courseThumbnail = $groupFieldsCourse['thumbnail_do_curso']['url'];
          $isCourseActive = $groupFieldsCourse['curso_ativo'];
        ?>
        <?php if($isCourseActive) : ?>
        <div class="swiper-slide">
          <a href="<?php echo $courseLink; ?>" class="course-suggestions__course">
            <div class="course__image">
              <img src="<?php echo $courseThumbnail; ?>" alt="<?php echo $courseName;?>">
            </div>
            <h4 class="course__name"><?php echo $courseName;?></h4>
          </a>
        </div>
        <?php endif;?>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="swiper-button-next"></div>
  </div>
  <?php
    $listCoursePage = get_page_by_title('Listagem de Cursos');
    $listCoursePageLink = get_permalink($listCoursePage->ID);
  ?>
  <div class="course-suggestions__links">
    <a href="<?php echo $listCoursePageLink;?>" class="course-suggestions__link">Ver todos os cursos</a>
  </div>
</div>
<?php endif;?>
