<div class="course-suggestions">
  <h3 class="course-suggestions__title">cursos que<br /> podem interessar</h3>

  <div class="course-suggestions__slider">
    <div class="swiper">
      <div class="swiper-wrapper">
        <?php for ($i=1; $i <= 3 ; $i++) { ?>
          <div class="swiper-slide">
            <a href="#" class="course-suggestions__course">
              <div class="course__image">
                <img src="<?php echo $pathToImages . 'course-mock/suggestions1.png'?>" alt="Curso Imagem">
              </div>
              <p class="course__name">Engenharia Mecânica</p>
            </a>
          </div>

          <div class="swiper-slide">
            <a href="#" class="course-suggestions__course">
              <div class="course__image">
                <img src="<?php echo $pathToImages . 'course-mock/suggestions2.png'?>" alt="Curso Imagem">
              </div>
              <h4 class="course__name">Engenharia elétrica</h4>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>

    <div class="swiper-button-next"></div>
  </div>

  <div class="course-suggestions__links">
    <a href="#" class="course-suggestions__link">Ver outros cursos de Engenharia,<br /> Produção e Construção</a>
    <a href="#" class="course-suggestions__link">Ver todos os cursos</a>
  </div>
</div>
