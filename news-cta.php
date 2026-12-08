<?php
  $relatedNews = $args['relatedNews'];
?>
<?php if($relatedNews) : ?>
<section class="news-cta">
  <h2 class="news-cta__title">Notícias</h2>

  <div class="news-cta__items">
    <?php foreach($relatedNews as $relatedNewsItem) : ?>
    <div class="news-cta__item">
      <?php
        $imageNews = get_field('noticia_imagem_destaque', $relatedNewsItem->ID);
      ?>
      <img src="<?php echo $imageNews;?>" alt="<?php echo $relatedNewsItem->post_title;?>">

      <div class="item__content">
        <p class="item__date"><?php echo get_the_date('d/m/Y', $relatedNewsItem->ID);?></p>
        <p class="item__text"><?php echo $relatedNewsItem->post_title;?></p>
        <h4 style="display: none;"><?php echo $relatedNewsItem->post_title;?></h4>
        <?php
          $linkNotice = get_permalink($relatedNewsItem->ID);
        ?>
        <a href="<?php echo $linkNotice;?>" class="item__link">Ver notícia completa</a>
      </div>
    </div>
    <?php endforeach;?>
  </div>
  <?php
    $noticePageData = get_page_by_path('lista-de-noticias');
    $linkPageNotice = get_permalink($noticePageData->ID);
  ?>
  <a href="/noticias/" class="btn btn--newBlue">Ver todas as notícias</a>
</section>
<?php endif;?>
