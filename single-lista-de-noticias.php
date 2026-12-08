<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $currentPost = get_post();
?>
<main class="page page--news-item">
  <section class="banner banner--simple">
    <div class="banner__wrapper">
      <!-- <ul class="banner__breadcrumb">
        <li><a href="#">breadcrumbs</a></li>
      </ul> -->
    </div>
    <?php
      $bannerNotice = get_field('noticia_imagem_destaque', $currentPost->ID);
    ?>
    <!--<img class="banner__image desktop-only" src="<?php echo $bannerNotice;?>" alt="Noticias" />
    <img class="banner__image mobile-only" src="<?php echo $bannerNotice;?>" alt="Noticias" />-->
  </section>
  <div class="news-item__wrapper">
    <?php while ( have_posts() ) : the_post(); ?>
    <div class="news-item__header">
      <section class="news-item news-item--about">
        <ul class="news-item--about__tags">
          <?php
          $tags = get_the_tags(get_post()->ID);
          if ( $tags ) :
            foreach ( $tags as $tag ) : ?>
          <li><?php echo esc_html( $tag->name ); ?></li>
          <?php endforeach; ?>
          <?php endif; ?>
        </ul>
        <p class="news-item--about__author-name">
          Por <?php the_author(); ?> | <span class="date"><?php the_date( 'd/m/Y' ); ?></span>
        </p>
        <h1 class="news-item__title">
          <?php single_post_title(); ?>
        </h1>
        <div class="news-item__share">

          <div class="news-item__share">
            <p class="news-item__share__text">Compartilhe</p>
            <?php
              $currentUrlPost = get_permalink();
            ?>
            <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on Facebook"><img
                src="<?php echo $pathToImages . '/noticies-mock/facebook-icon.svg'?>" alt=""></a>
            <a href=""><img src="<?php echo $pathToImages . '/noticies-mock/instagram-icon.svg'?>" alt=""></a>
            <a href="https://twitter.com/intent/tweet/?text=<?php echo strtoupper(urlencode($eventName));?>&amp;url=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on Twitter"><img
                src="<?php echo $pathToImages . '/noticies-mock/twitter-icon.svg'?>" alt=""></a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(utf8_encode($currentUrlPost));?>&title=<?php echo strtoupper(urlencode($eventName));?>&summary=<?php echo strtoupper(urlencode($eventName));?>&source=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on LinkedIn">
              <img src="<?php echo $pathToImages . '/noticies-mock/linkedin-icon.svg'?>" alt=""></a>
          </div>
        </div>
        <p class="news-item--about__resume desktop-only"><?php the_field('noticia_resumo'); ?></p>
      </section>
      <?php
        $typeMedia = get_field('tipo_de_midia_interna');
      ?>
      <?php if($typeMedia === 'image') : ?>
      <section class="news-item news-item--featured-image">
        <img class="banner__image" src="<?php the_field('noticia_imagem_destaque_interna'); ?>" alt="Imagem destaque" />
        <p><?php the_field('legenda_da_midia'); ?></p>
      </section>
      <?php endif;?>
      <?php if($typeMedia === 'video') : ?>
      <?php
        $thumbnailVideo = get_field('capa_do_video');
        $thumbnailVideoUrl = $thumbnailVideo['url'];
        $thumbnailVideoAlt = $thumbnailVideo['alt'];
        $phraseVideo = get_field('frase_do_video');
      ?>
      <section class="news-item news-item--featured-video">
        <div class="news-item--featured-video__thumbnail">
          <img class="banner__image" src="<?php echo $thumbnailVideoUrl; ?>" alt="<?php echo $thumbnailVideoAlt;?>" />
          <div class="news-item--featured-video__call-to-video">
            <img src="<?php echo $pathToImages . 'news-mock/play-icon.svg';?>" alt="Player Ícone">
            <span class="projects-uva__call-to-video__text"><?php echo $phraseVideo;?></span>
          </div>
        </div>
        <p class="news-item--featured-video__caption"><?php the_field('legenda_da_midia'); ?></p>
      </section>
      <?php endif;?>
    </div>
    <section class="news-item news-item--content">
      <?php echo get_field('conteudo'); ?>
      <?php
          $galleryImagesList = get_field('noticia_galeria_de_imagens', get_post()->ID);
        ?>
      <?php if($galleryImagesList) : ?>
      <div class="news-item__gallery">
        <?php
          $numberOfSliders = count($galleryImagesList);
        ?>
        <div
          class="news-item__gallery__sliders <?php echo $numberOfSliders >= 5 ? 'news-item__gallery__sliders--fade' : ''?> <?php echo wp_is_mobile() ? '' : 'swiper';?>">
          <ul class="news-item__gallery__sliders__list swiper-wrapper">
            <?php foreach($galleryImagesList as $galleryImageItem) : ?>
            <li class=" news-item__gallery__sliders__item swiper-slide">
              <img src="<?php echo $galleryImageItem['url'];?>" alt="<? echo $galleryImageItem['alt'];?>"
                class="news-item__gallery__sliders__image">
            </li>
            <?php endforeach; ?>
          </ul>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__next swiper-button-next">
          </div>
          <!-- <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__prev swiper-button-prev">
          </div> -->
        </div>
      </div>
      <?php endif;?>
      <?php
        $noticesPageData = get_page_by_title('Notícias UJ');
        $noticesPageUrl = get_permalink($noticesPageData->ID);
      ?>
      <a class="news-item--content__goback" href="<?php echo $noticesPageUrl;?>">Voltar para notícias</a>
    </section>
    <?php endwhile; ?>
  </div>
  <?php if($typeMedia === 'video') : ?>
  <?php
    $urlVideo = get_field('url_do_video');
  ?>
  <div class="news-item__video__modal modal-video" data-video-modal="data-video-news-item">
    <div class="news-item__video__modal__header modal-video__header">
      <p class="news-item__video__modal__header__name"></p>
      <button type="button" class="news-item__video__modal__header__close modal-video__header__close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="news-item__video__modal__body modal-video__body">
      <iframe class="news-item__video__modal__video modal-video__body__video" src="<?php echo $urlVideo;?>">
      </iframe>
    </div>
  </div>
  <?php endif;?>
  <?php
    $relatedEvents = get_field('eventos_relacionados', $currentPost->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php
    $relatedNews = get_field('noticias_relacionadas', $currentPost->ID);
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews));?>
  <?php
    $listCourseSuggestions = get_field('cursos_relacionados', $currentPost->ID);
  ?>
<?php get_template_part('components/course', 'suggestions', array('listCourse' => $listCourseSuggestions)); ?>
  <?php include 'chat.php'; ?>
  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
