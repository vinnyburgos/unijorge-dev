<?php
  $relatedArticles = $args['relatedArticles'];
?>
<?php if($relatedArticles) : ?>
<section class="blog-cta mt-2">
  <h1 class="blog-cta__title">Blog unijorge</h1>
  <div class="blog-cta__items">
    <?php foreach($relatedArticles as $article) : ?>
    <?php
        $articleId = $article->ID;
        $thumbnailMobile = get_field('thumbnail_mobile', $articleId);
        $thumbnailMobileUrl = $thumbnailMobile['url'];
        $thumbnailMobileAlt = $thumbnailMobile['alt'];
      ?>
    <article class="blog-cta__item">
      <img src="<?php echo $thumbnailMobileUrl;?>" alt="<?php echo $thumbnailMobileAlt;?>">
      <div class="item__content">
        <?php
              $postDate = get_the_date('d/m/Y', $articleId);
            ?>
        <p class="item__date"><?php echo $postDate;?> <span>|</span> <?php
                $latestPostTime = get_the_time('G:i a', $articleId);
                echo $latestPostTime;
              ?></p>
        <?php
              $titlePost = get_the_title($articleId);
            ?>
        <p class="item__title"><?php echo $titlePost;?></p>
        <?php
              $resumePost = get_field('resumo', $articleId);
            ?>
        <p class="item__text"><?php echo substr($resumePost, 0, 127) . '...'; ?></p>
        <?php
              $linkArticle = get_permalink($articleId);
            ?>
        <a href="<?php echo $linkArticle;?>" class="item__link">Ver artigo completo</a>
      </div>
    </article>
    <?php endforeach;?>
  </div>
  <?php
        $blogPageData = get_page_by_path('blog');
        $blogPageUrl = get_permalink($blogPageData->ID);
      ?>
  <a href="<?php echo $blogPageUrl;?>" class="btn btn--newBlue">Ver todos os artigos</a>
  </div>
</section>
<?php endif;?>