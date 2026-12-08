<div class="modern">
  <div class="modern__wrapper">
    <h2 class="modern__title">Sempre em<br /> busca do mais<br /> moderno</h2>

    <div class="modern__slide">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php for ($i=1; $i <= 2 ; $i++) { ?>
            <div class="swiper-slide">
              <img src="<?php echo $pathToImages . 'course-mock/modern1.png'?>" alt="Modernidade Imagem">
            </div>

            <div class="swiper-slide">
              <img src="<?php echo $pathToImages . 'course-mock/modern2.png'?>" alt="Modernidade Imagem">
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="swiper-button-next"></div>
    </div>

    <p class="modern__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore Lorem ipsum dolor sit amet</p>

    <a href="#" class="modern__button">Conhecer curso</a>
  </div>
</div>