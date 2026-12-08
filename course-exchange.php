<div class="course-exchange">
  <div class="course-exchange__wrapper">
    <p class="course-exchange__title">intercâmbio em mais de 30 universidades no mundo</p>

    <div class="course-exchange__slider">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php for ($i=1; $i <= 5 ; $i++) { ?>
            <div class="swiper-slide">
              <div class="course-exchange__image">
                <picture>
                  <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/exchange.png'?>">
                  <img src="<?php echo $pathToImages . 'course-mock/exchange-mobile.png'?>" alt="Intercâmbio Imagem">
                </picture>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="swiper-button-next"></div>
    </div>

    <p class="course-exchange__text">O Programa de Intercâmbio Acadêmica oferece a todos os estudantes da UNIJORGE (alunos de graduação, licenciatura, curso tecnológico, pós-graduação, das modalidades presencial e EAD) a oportunidade de realizar estudos em programas acadêmicos de instituições parceiras no exterior, o reconhecimento das disciplinas cursadas em outro país poderá ser conferido quando do retorno dos estudantes à nossa Instituição, a depender do desempenho deste durante o período de intercâmbio e do cumprimento adequado das cláusulas do Regulamento do Programa de Intercâmbio Acadêmico.</p>
  </div>
</div>
