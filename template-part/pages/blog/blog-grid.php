<?php
  $blogData = $args['blogData'];
?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<div class="blog-posts__posts__container">
  <?php foreach($blogData as $blogItem) : ?>
  <div class="blog-posts__card-post">
    <?php
      $blogItemId = $blogItem->ID;
      $thumbnailMobile = get_field('thumbnail_mobile', $blogItemId);
      $thumbnailMobileUrl = $thumbnailMobile['url'];
      $thumbnailMobileAlt = $thumbnailMobile['alt'];
    ?>
    <?php if($thumbnailMobile) : ?>
    <img src="<?php echo $thumbnailMobileUrl;?>" alt="<?php echo $thumbnailMobileAlt;?>"
      class="blog-posts__card-post__image">
    <?php endif;?>
    <?php if(!$thumbnailMobile) : ?>
    <img src="https://hsite.unijorge.edu.br/wp-content/uploads/2021/07/uj_placeholder_artigo.png"
      alt="<?php echo $thumbnailMobileAlt;?>" class="blog-posts__card-post__image">
    <?php endif;?>
    <div class="blog-posts__card-post__content">
      <?php
        $blogDate = get_the_date('d/m/Y', $blogItemId);
      ?>
      <?php
        $blogTime = get_the_time('G:i a', $blogItemId);
      ?>
      <p class="blog-posts__card-post__date">
        <?php echo $blogDate;?>
        <span>|</span>
        <?php echo $blogTime;?>
      </p>
      <?php
        $blogTitle = get_the_title($blogItemId);
      ?>
      <h3 class="blog-posts__card-post__title">
        <?php echo $blogTitle;?>
      </h3>
      <?php
        $blogResume = get_field('resumo', $blogItemId);
      ?>
      <p class="blog-posts__card-post__resume">
        <?php echo substr($blogResume, 0, 127) . '...'; ?>
      </p>
      <?php
        $blogLink = get_permalink($blogItemId);
      ?>
      <a href="<?php echo $blogLink;?>" class="blog-posts__card-post__link btn btn--newBlue2">
        Ver artigo completo
      </a>
    </div>
  </div>
  <?php endforeach;?>
</div>
