<?php
  $slides = get_field('slides');
  $idPageHome = get_page_by_title('Home')->ID;
?>
<section class="intro">
  <div class="intro__wrapper">
    <div class="swiper">   
      <div class="swiper-wrapper">
        <?php while(have_rows('slides')) : the_row(); ?>
        <?php
          $typeSlide = get_sub_field('tipo_de_slide');
          $titleSlide = get_sub_field('titulo_do_slide');
          $descriptionSlide = get_sub_field('descricao_do_slide');
          $textButtonSlide = get_sub_field('texto_do_botao_do_slide');
          $linkButtonSlide = get_sub_field('link_do_botao_do_slide');
          $imageSlideDesktop = get_sub_field('imagem_do_slide_desktop')['url'];
          $imageSlideMobile = get_sub_field('imagem_do_slide_desktop')['url'];
          $linkSlide = get_sub_field('link_do_slide');
        ?>
        <div class="swiper-slide">
          <?php if($typeSlide === 'Editavel') : ?>
          <div class="intro__content">
            <h1 class="intro__title"><?php echo $titleSlide;?></h1>
            <p class="intro__subtitle"><?php echo $descriptionSlide;?></p>
            <a target="_blank" href="<?php echo $linkButtonSlide;?>"
              class="intro__button"><?php echo $textButtonSlide;?></a>
          </div>
          <?php endif;?>
          <?php if($typeSlide === 'Imagem') : ?>
          <a target="_blank" href="<?php echo $linkSlide;?>" class="intro__image">
            <picture>
              <source media="(min-width:900px)" srcset="<?php echo $imageSlideDesktop;?>">
              <img src="<?php echo $imageSlideMobile;?>">
            </picture>
          </a>
          <?php endif;?>
        </div>
        <?php endwhile; ?>
      </div>

      <div class="swiper-pagination"></div>
    </div>

    <div class="intro__tags">

      <!-- div class="tags__wrapper">
        <?php //if( have_rows('conquistas', $idPageHome) ): ?>
        <?php //while( have_rows('conquistas', $idPageHome) ): the_row();
            //$conquestImage = get_sub_field('conquista_imagem')['url'];
            //$conquestImageAltText = get_sub_field('conquista_imagem')['alt'];
          ?>
        <div class="tags__item">
          <img src="<?php //echo $conquestImage;?>" alt="<?php //echo $conquestImageAltText;?>">
        </div>
        <?php //endwhile;?>
        <?php //endif;?>
      </div -->

      <div class="tags__wrapper">
        <div class="tags__item">
          <img src="https://wwwdev.unijorge.edu.br/wp-content/uploads/2021/05/OQR_1710490_Grandes_numeros_UJ_145x75px_04.png" alt="">
        </div>
        <div class="tags__item">
          <img src="https://wwwdev.unijorge.edu.br/wp-content/uploads/2021/05/OQR_1710490_Grandes_numeros_UJ_145x75px_03.png" alt="">
        </div>
        <div class="tags__item">
          <img src="http://wwwdev.unijorge.edu.br/wp-content/uploads/2023/05/ORQ_SN_Grandes_numeros_UJ_145x75px_145x75px_01.png" alt="">
        </div>
        <div class="tags__item">
          <img src="http://wwwdev.unijorge.edu.br/wp-content/uploads/2023/02/OQR_1710490_Grandes_numeros_UJ_145x75px_01-1.png" alt="">
        </div>
      </div>

    </div>

    <div class="intro__banner">
      <img src="<?php echo get_field('banner_topo')['url'];?>" alt="<?php echo get_field('banner_topo')['alt'];?>">
    </div>
  </div>
</section>