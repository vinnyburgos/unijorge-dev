<section class="intro">
  <div class="intro__wrapper">
    <div class="swiper">
      <div class="swiper-wrapper">
        <!-- simulação de conteúdo -->
        <?php for ($i=1; $i <= 2 ; $i++) { ?>
          <div class="swiper-slide">
            <div class="intro__content">
              <p class="intro__title">formatos flexíveis e preço justo para transformar sua carreira</p>
              <p class="intro__subtitle">A Unijorge tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país.</p>
              <a href="#" class="intro__button">Ainda tem dúvida, solicite informações</a>
            </div>
          </div>
        <?php } ?>

        <!-- simulação de imagem -->
        <?php for ($i=1; $i <= 2 ; $i++) { ?>
          <div class="swiper-slide">
            <div class="intro__image">
              <picture>
                <source media="(min-width:900px)" srcset="https://picsum.photos/831/475?grayscale.jpg?grayscale">
                <img src="https://picsum.photos/375/470?grayscalee" alt="Intro Imagem">
              </picture>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="swiper-pagination"></div>
    </div>

    <div class="intro__tags">
      <div class="tags__wrapper">
        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-1.png'?>" alt="tag">
        </div>

        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-2.png'?>" alt="tag">
        </div>

        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-3.png'?>" alt="tag">
        </div>

        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-4.png'?>" alt="tag">
        </div>

        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-5.png'?>" alt="tag">
        </div>

        <div class="tags__item">
          <img src="<?php echo $pathToImages . 'stats-mock/stats-6.png'?>" alt="tag">
        </div>
      </div>
    </div>

    <div class="intro__banner">
      <img src="<?php echo $pathToImages . 'intro-banner.png'?>" alt="Unijorge">
    </div>
  </div>
</section>
