<?php get_header(); ?>
<?php // Template Name: Blog_2 
?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
$titleBlog = get_field('titulo');
?>
<main class="blog">
  <?php get_template_part('components/header', 'page', array('titleHeader' => $titleBlog, 'color' => 'blue')); ?>
  <div class="blog-filters">
    <div class="blog-filters__container">
      <div class="blog-filters__filter input-container">
        <label for="study-area">Área de estudo</label>
        <select name="study-area" id="study-area">
          <option class="" value="">Todos os resultados</option>
          <?php
          $studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
          $categories = get_categories(array(
            'orderby' => 'name',
            'order'   => 'ASC',
            'parent' => $studyAreaCategoryId,
          ));
          ?>
          <?php foreach ($categories as $category) : ?>
            <?php
            $categoryParentId = get_category($category->parent)->term_id;
            ?>
            <option value="<?php echo $category->term_id; ?>">
              <?php echo $category->name; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="blog-filters__filter input-container">
        <label for="order-by">Ordernar por</label>
        <select name="order-by" id="order-by">
          <option value="">Ordernar por</option>
          <option value="recents">Recentes</option>
          <option value="relevants">Relevantes</option>
        </select>
      </div>
      <div class="blog-filters__filter input-container">
        <label for="per-date">Por Data</label>
        <select name="per-date" id="per-date">
          <option value="">Em qualquer data</option>
          <option value="latest-24hours">Nas últimas 24 horas</option>
          <option value="latest-week">Na última semana</option>
          <option value="latest-month">No último mês</option>
          <option value="latest-year">No último ano</option>
        </select>
      </div>
      <div class="blog-filters__filter blog-filters__filter--input-search input-container input-container--search">
        <input name="blog-search" id="blog-search" type="text" class="input-search" placeholder="Busque por um termo">
        <div class="input-container__button input-container__button--search input-container__button--search-active">
        </div>
        <div class="input-container__button input-container__button--clear input-container__button--clear">
        </div>
      </div>
    </div>
  </div>

  <section class="blog-post-featureds">
    <div class="blog-post-featureds__container">
      <div class="blog-post-featureds__main">
        <?php
        $argsLatestPost = array(
          'numberposts' => 1,
          'post_type' => 'postagens',
        );
        $latestPost = get_posts($argsLatestPost);
        $latestPostId = $latestPost[0]->ID;
        ?>
        <div class="blog-post-featureds__main__content">
          <h2 class="blog-post-featureds__main__title">
            <?php echo get_the_title($latestPostId); ?>
          </h2>
          <div class="blog-post-featureds__main__date-hour">
            <p class="blog-post-featureds__main__date">
              <?php echo get_the_date('d/m/Y', $latestPostId); ?>
            </p>
            <span class="blog-post-featureds__main__separator">|</span>
            <p class="blog-post-featureds__main__hour">
              <?php
              $latestPostTime = get_the_time('G:i a', $latestPostId);
              echo $latestPostTime;
              ?>
            </p>
          </div>
          <?php
          $latestPostResume = get_field('resumo', $latestPostId);
          ?>
          <p class="blog-post-featureds__main__resume">
            <?php echo $latestPostResume; ?>
          </p>
          <?php
          $latestPostLink = get_permalink($latestPostId);
          ?>
          <a class="blog-post-featureds__main__link btn btn--white-2" href="<?php echo $latestPostLink; ?>">
            Ver artigo completo
          </a>
        </div>
        <div class="blog-post-featureds__main__featured-photo">
          <?php
          $thumbnailDesktop = get_field('thumbnail_desktop', $latestPostId);
          $thumbnailDesktopUrl = $thumbnailDesktop['url'];
          $thumbnailDesktopAlt = $thumbnailDesktop['alt'];
          ?>
          <img src="<?php echo $thumbnailDesktopUrl; ?>" alt="<?php echo $thumbnailDesktopAlt; ?>">
        </div>
      </div>
      <div class="blog-post-featureds__others">
        <div id="most-accessed" class="blog-post-featureds__others__tabcontent blog-post-featureds__others__tabcontent--active">
          <div class="blog-post-featureds__others__tabs">
            <h2 class="blog-post-featureds__others__title blog-post-featureds__others__tab blog-post-featureds__others__tab--active">Mais Acessadas</h2>
          </div>
          <?php
          $argsMostViewedPosts = array(
            'meta_key' => 'wpb_post_views_count',
            'orderby' => 'meta_value_num',
            'numberposts' => 2,
            'post_type' => 'postagens',
          );
          $mostViewedPosts = get_posts($argsMostViewedPosts);
          ?>
          <?php foreach ($mostViewedPosts as $mostViewedPostItem) : ?>
            <?php
            $mostViewedPostId = $mostViewedPostItem->ID;
            ?>
            <div class="blog-post-featureds__others__card-notice">
              <?php
              $thumbnailMobileMostViewdPost = get_field('thumbnail_mobile', $mostViewedPostId);
              $thumbnailMobileMostViewdPostUrl = $thumbnailMobileMostViewdPost['url'];
              $thumbnailMobileMostViewdPostAlt = $thumbnailMobileMostViewdPost['alt'];
              ?>
              <img src="<?php echo $thumbnailMobileMostViewdPostUrl; ?>"
                alt="<?php echo $thumbnailMobileMostViewdPostAlt; ?>"
                class="blog-post-featureds__others__card-notice__image">
              <div class="blog-post-featureds__others__card-notice__content">
                <?php
                $titleMostViewdPost = get_the_title($mostViewedPostId);
                ?>
                <p class="blog-post-featureds__others__card-notice__resume">
                  <?php echo $titleMostViewdPost; ?>
                </p>
                <?php
                $linkMostViewdPost = get_permalink($mostViewedPostId);
                ?>
                <a class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent"
                  href="<?php echo $linkMostViewdPost; ?>">Ver
                  artigo completo</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="blog-post-featureds__others__spotify">
          <?php
          $linkPlaylist = get_field('link_playlist');
          ?>
          <a target="_blank" href="<?php echo $linkPlaylist; ?>">
            <picture>
              <source media="(max-width: 799px)" srcset="<?php echo $pathToImages . 'blog-mock/spotify.png'; ?>">
              <source media="(min-width: 800px)" srcset="<?php echo $pathToImages . 'blog-mock/spotify.png'; ?>">
              <img src="<?php echo $pathToImages . 'blog-mock/spotify.png'; ?>" alt="Playlist Unijorge">
            </picture>
          </a>
        </div>
      </div>
    </div>
  </section>
  <section class="blog-posts">
    <div class="blog-posts__container">
      <div class="blog-posts__posts">
        <div class="first-ajax-result-blog">
          <div class="blog-loader loader loader--hide"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="blog-result">
    <div class="blog-result__loader loader loader--hide"></div>
    <div class="blog-result__grid"></div>
  </section>

  <?php
  $relatedNews = get_field('noticias_relacionadas');
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews)); ?>
  <!--?php
    $relatedEvents = get_field('eventos_relacionados');
  ?-->
  <!--?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?-->
</main>
<?php include 'modais.php'; ?>
<?php get_footer(); ?>

<style>
  .blog-post-featureds__others__card-notice__image,
  .blog-post-featureds__others__card-notice__image img {
    max-width: 146px;
    height: 95px;
    -o-object-fit: cover;
    object-fit: cover;
  }
</style>