<?php
  
  $slides      = get_field('slides'); 
  $idPageHome  = get_page_by_title('Home')->ID;

  $hero_title = '';
  if (is_array($slides) && !empty($slides)) {
    $first = $slides[0];
    if (!empty($first['titulo_do_slide'])) {
      $hero_title = $first['titulo_do_slide'];
    }
  }
  
?>
<section class="intro" aria-labelledby="hero-title">
  <div class="intro__wrapper">

    
    

    <div class="swiper" role="region" aria-label="Destaques do hero">   
      <div class="swiper-wrapper">
        <?php while (have_rows('slides')) : the_row(); ?>
          <?php
            $typeSlide         = get_sub_field('tipo_de_slide');
            $titleSlide        = get_sub_field('titulo_do_slide');
            $descriptionSlide  = get_sub_field('descricao_do_slide');
            $textButtonSlide   = get_sub_field('texto_do_botao_do_slide');
            $linkButtonSlide   = get_sub_field('link_do_botao_do_slide');
            $imageDesktopArr   = get_sub_field('imagem_do_slide_desktop');
            $imageMobileArr    = get_sub_field('imagem_do_slide_mobile'); 
            $imageSlideDesktop = is_array($imageDesktopArr) ? ($imageDesktopArr['url'] ?? '') : '';
            $imageSlideMobile  = is_array($imageMobileArr)  ? ($imageMobileArr['url']  ?? '') : $imageSlideDesktop;
            $linkSlide         = get_sub_field('link_do_slide');
            $slideAlt          = $titleSlide ? $titleSlide : 'Slide';
          ?>
          <div class="swiper-slide">
            <?php if ($typeSlide === 'Editavel') : ?>
              <div class="intro__content">
                
                <p class="intro__title"><?php echo esc_html($titleSlide); ?></p>
                <?php if (!empty($descriptionSlide)) : ?>
                  <p class="intro__subtitle"><?php echo esc_html($descriptionSlide); ?></p>
                <?php endif; ?>
                <?php if (!empty($textButtonSlide) && !empty($linkButtonSlide)) : ?>
                  <?php if ( !empty($textButtonSlide) && !empty($linkButtonSlide) ) : ?>
  <a target="_blank"
     href="<?php echo esc_url($linkButtonSlide); ?>"
     class="intro__button">
     <?php echo esc_html($textButtonSlide); ?>
  </a>
<?php endif; ?>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php if ($typeSlide === 'Imagem') : ?>
              <a target="_blank" href="<?php echo esc_url($linkSlide); ?>" class="intro__image" aria-label="<?php echo esc_attr($slideAlt); ?>">
                <picture>
                  <source media="(min-width:900px)" srcset="<?php echo esc_url($imageSlideDesktop); ?>">
                  <img src="<?php echo esc_url($imageSlideMobile); ?>" alt="<?php echo esc_attr($slideAlt); ?>">
                </picture>
              </a>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>

      <div class="swiper-pagination" aria-label="Paginação do slider"></div>
    </div>

    <div class="intro__tags">
      
      <div class="tags__wrapper">
        <?php
          
          function uva_img($field_key) {
            $img = get_field($field_key);
            $url = is_array($img) ? ($img['url'] ?? '') : '';
            $alt = is_array($img) ? ($img['alt'] ?? '') : '';
            return [$url, $alt];
          }
          [$d1url, $d1alt] = uva_img('diferencial_1');
          [$d2url, $d2alt] = uva_img('diferencial_2');
          [$d3url, $d3alt] = uva_img('diferencial_3');
          [$d4url, $d4alt] = uva_img('diferencial_4');
        ?>
        <?php if (!empty($d1url)) : ?>
          <div class="tags__item">
            <img src="<?php echo esc_url($d1url); ?>" alt="<?php echo esc_attr($d1alt); ?>">
          </div>
        <?php endif; ?>
        <?php if (!empty($d2url)) : ?>
          <div class="tags__item">
            <img src="<?php echo esc_url($d2url); ?>" alt="<?php echo esc_attr($d2alt); ?>">
          </div>
        <?php endif; ?>
        <?php if (!empty($d3url)) : ?>
          <div class="tags__item">
            <img src="<?php echo esc_url($d3url); ?>" alt="<?php echo esc_attr($d3alt); ?>">
          </div>
        <?php endif; ?>
        <?php if (!empty($d4url)) : ?>
          <div class="tags__item">
            <img src="<?php echo esc_url($d4url); ?>" alt="<?php echo esc_attr($d4alt); ?>">
          </div>
        <?php endif; ?>
      </div>

    </div>

    <div class="intro__banner">
      <?php
        $bannerTopo = get_field('banner_topo');
        $bannerUrl  = is_array($bannerTopo) ? ($bannerTopo['url'] ?? '') : '';
        $bannerAlt  = is_array($bannerTopo) ? ($bannerTopo['alt'] ?? '') : '';
      ?>
      <?php if (!empty($bannerUrl)) : ?>
        <img src="<?php echo esc_url($bannerUrl); ?>" alt="<?php echo esc_attr($bannerAlt); ?>">
      <?php endif; ?>
    </div>

  </div>
</section>