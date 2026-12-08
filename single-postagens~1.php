<?php get_header(); ?>
<?php // Template Name: Single Blog 
?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
$postData = get_post();
$postId = $postData->ID;
?>
<main>
  <div class="post-banner">
    <?php
    $groupBanner = get_field('banner', $postId);
    $bannerDesktop = $groupBanner['banner_desktop'];
    $bannerMobile = $groupBanner['banner_mobile'];
    $bannerDesktopUrl = $bannerDesktop['url'];
    $bannerDesktopAlt = $bannerDesktop['alt'];
    $bannerMobileUrl = $bannerMobile['url'];
    ?>
    <picture>
      <source media="(max-width: 899px)" srcset="<?php echo $bannerMobileUrl; ?>">
      <source media="(min-width: 900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerDesktopUrl; ?>" alt="<?php echo $bannerDesktopAlt; ?>">
    </picture>
  </div>
  <section class="post-blog">
    <div class="post-blog__container">
      <header class="post-blog__header <?php echo !$bannerDesktopUrl ? 'mt-0' : ''; ?>">
        <div class="post-blog__content">

          <ul class="post-blog__tags-list">
            <?php
            $tags = get_the_tags($postId);
            if ($tags) :
              foreach ($tags as $tag) : ?>
                <li class="post-blog__tags-item"><?php echo esc_html($tag->name); ?></li>
              <?php endforeach; ?>
            <?php endif;
            ?>
          </ul>
          <div class="post-blog__date-hour">
            <?php
            $postDate = get_the_date('d/m/Y', $postId);
            ?>
            <span class="post-blog__date"><?php echo $postDate; ?></span>
            <span class="post-blog__separator">|</span>
            <?php
            $postHour = get_the_time('G:i a', $postId);
            ?>
            <span class="post-blog__hour"><?php echo $postHour; ?></span>
          </div>
          <?php
          $titlePost = get_the_title($postId);
          ?>
          <h1 class="post-blog__title">
            <?php echo $titlePost; ?>
          </h1>
          <div class="post-blog__share">
            <p class="post-blog__share__text">Compartilhe</p>
            <?php
            $currentUrlPost = get_permalink();
            ?>
            <ul class="post-blog__share__social-list">
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on Facebook">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/facebook-icon.svg'; ?>" alt="Facebook">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link" href="">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/instagram-icon.svg'; ?>" alt="Instagram">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://twitter.com/intent/tweet/?text=<?php echo strtoupper(urlencode($titlePost)); ?>&amp;url=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on Twitter">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/twitter-icon.svg'; ?>" alt="Twitter">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>&title=<?php echo strtoupper(urlencode($titlePost)); ?>&summary=<?php echo strtoupper(urlencode($titlePost)); ?>&source=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/linkedin-icon.svg'; ?>" alt="Linkedin">
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="post-blog__featured-image">
          <?php
          $thumbnailDesktop = get_field('thumbnail_desktop', $postId);
          $thumbnailDesktopUrl = $thumbnailDesktop['url'];
          $thumbnailDesktopAlt = $thumbnailDesktop['alt'];
          $thumbnailMobile = get_field('thumbnail_mobile', $postId);
          $thumbnailMobileUrl = $thumbnailMobile['url'];
          $thumbnailMobileAlt = $thumbnailMobile['alt'];
          ?>
          <img class="desktop-only" src="<?php echo $thumbnailDesktopUrl; ?>" alt="<?php echo $thumbnailDesktopAlt; ?>">
          <img class="mobile-only" src="<?php echo $thumbnailMobileUrl; ?>" alt="<?php echo $thumbnailMobileAlt; ?>">
        </div>
      </header>
      <?php
      $postContent = get_field('conteudo', $postId);
      ?>
      <div class="post-blog__content post-blog__wisiwig">
        <?php echo $postContent; ?>
      </div>
    </div>
  </section>
  <div class="gallery">
    <?php
    $galleryImagesList = get_field('galeria', get_post()->ID);
    ?>
    <?php if ($galleryImagesList) : ?>
      <div class="news-item__gallery">
        <?php
        $numberOfSliders = count($galleryImagesList);
        ?>
        <div
          class="news-item__gallery__sliders <?php echo $numberOfSliders >= 5 ? 'news-item__gallery__sliders--fade' : '' ?> <?php echo wp_is_mobile() ? '' : 'swiper'; ?>">
          <ul class="news-item__gallery__sliders__list swiper-wrapper">
            <?php foreach ($galleryImagesList as $galleryImageItem) : ?>
              <li class=" news-item__gallery__sliders__item swiper-slide">
                <img src="<?php echo $galleryImageItem['url']; ?>" alt="<? echo $galleryImageItem['alt']; ?>"
                  class="news-item__gallery__sliders__image">
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__next swiper-button-next">
          </div>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__prev swiper-button-prev">
          </div>
        </div>
      </div>
    <?php endif; ?>
    <a class="news-item--content__goback" href="javascript:history.go(-1)">Voltar para o blog</a>
  </div>

  <?php
  $relatedArticles = get_field('artigos_relacionados', $postId);
  ?>
  <?php if ($relatedArticles) : ?>
    <section class="blog-cta mt-2">
      <h1 class="blog-cta__title">Blog unijorge</h1>
      <div class="blog-cta__items">
        <?php foreach ($relatedArticles as $article) : ?>
          <?php
          $articleId = $article->ID;
          $thumbnailMobile = get_field('thumbnail_mobile', $articleId);
          $thumbnailMobileUrl = $thumbnailMobile['url'];
          $thumbnailMobileAlt = $thumbnailMobile['alt'];
          ?>
          <article class="blog-cta__item">
            <img src="<?php echo $thumbnailMobileUrl; ?>" alt="<?php echo $thumbnailMobileAlt; ?>">
            <div class="item__content">
              <?php
              $postDate = get_the_date('d/m/Y', $articleId);
              ?>
              <p class="item__date"><?php echo $postDate; ?> <span>|</span> <?php
                                                                            $latestPostTime = get_the_time('G:i a', $articleId);
                                                                            echo $latestPostTime;
                                                                            ?></p>
              <?php
              $titlePost = get_the_title($articleId);
              ?>
              <p class="item__title"><?php echo $titlePost; ?></p>
              <?php
              $resumePost = get_field('resumo', $articleId);
              ?>
              <p class="item__text"><?php echo substr($resumePost, 0, 127) . '...'; ?></p>
              <?php
              $linkArticle = get_permalink($articleId);
              ?>
              <a href="<?php echo $linkArticle; ?>" class="item__link">Ver artigo completo</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php
      $blogPageData = get_page_by_path('blog');
      $blogPageUrl = get_permalink($blogPageData->ID);
      ?>
      <a href="<?php echo $blogPageUrl; ?>" class="btn btn--newBlue">Ver todos os artigos</a>
      </div>
    </section>
  <?php endif; ?>
  <?php
  $relatedNews = get_field('noticias_relacionadas', $postId);
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews)); ?>
  <?php
  $relatedEvents = get_field('eventos_relacionados', $postId);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents)); ?>
  <?php
  $listCourseSuggestions = get_field('cursos_relacionados', $postId);
  ?>
  <?php get_template_part('components/course', 'suggestions', array('listCourse' => $listCourseSuggestions)); ?>
</main>
<?php include 'modais.php'; ?>

<?php get_footer(); ?>

<style>
  header.post-blog__header {
    height: auto;
  }

  @media (min-width: 900px) {
    .post-blog__content {
      margin-left: auto;
    }
  }
</style>