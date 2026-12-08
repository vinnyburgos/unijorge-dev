<?php include 'header-students.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Home alunos ?>
<div class="main-slider__wrapper">
  <?php include 'slider.php'; ?>
</div>
<?php include 'stats-students.php'; ?>
<?php include 'tradition-home-students.php'; ?>
<?php include 'problems-questions.php'; ?>
<?php include 'internships.php'; ?>
<?php include 'events.php'; ?>
<section class="our-network mb-2">
  <div class="our-network__container">
    <div class="our-network__content-left">
      <header class="our-network__content-left__header">
        <h2 class="our-network__content-left__header__title title-section circle-title circle-title--yellow">
          Faça parte <br class="desktop-only"> da nossa rede
        </h2>
        <div class="our-network__content-left__header__socials">
          <p class="our-network__content-left__header__socials__text">
            Fique por dentro de todas as novidades, campanhas e anuncios em
            nossas redes sociais.
          </p>
          <ul class="our-network__content-left__header__socials__list">
            <li class="our-network__content-left__header__socials__list__item">
              <a href="https://www.facebook.com/Unijorge" target="_blank"
                class="our-network__content-left__header__socials__list__link" href="">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'facebook-ciano.svg'; ?>" alt="Facebook Unijorge">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a href="https://twitter.com/UNIJORGE" target="_blank"
                class="our-network__content-left__header__socials__list__link" href="">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'twitter-ciano.svg'; ?>" alt="Twitter Unijorge">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a href="https://www.youtube.com/channel/UCnlUy7-ybRG6flOopnE2pyA" target="_blank"
                class="our-network__content-left__header__socials__list__link" href="">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'youtube-ciano.svg'; ?>" alt="Youtube Unijorge">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a href="https://www.linkedin.com/school/unijorge" target="_blank"
                class="our-network__content-left__header__socials__list__link" href="">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'linkedin-ciano.svg'; ?>" alt="Linkedin Unijorge">
              </a>
            </li>
            <li class="our-network__content-left__header__socials__list__item">
              <a href="https://www.instagram.com/Unijorge_Oficial" target="_blank"
                class="our-network__content-left__header__socials__list__link" href="">
                <img class="our-network__content-left__header__socials__list__link__image"
                  src="<?php echo $pathToImages . 'instagram-ciano.svg'; ?>" alt="Instagram Unijorge">
              </a>
            </li>
          </ul>
        </div>
      </header>
      <div class="our-network__content-left__instagram">
        <?php echo do_shortcode('[instagram-feed]');?>
      </div>
    </div>
    <div class="our-network__content-right">
      <h2 class="our-network__content-right__title title-section circle-title circle-title--yellow">
        Blog Unijorge
      </h2>
      <?php if(have_rows('blog_uj')) : ?> <ul class="our-network__content-right__posts-list">
        <?php $blogUvaList = get_field('blog_uj'); ?>
        <?php foreach($blogUvaList as $blogUvaListItem) : ?>
        <?php
          $imageNoticie = get_field('thumbnail_mobile', $blogUvaListItem->ID);
          $imageNoticieUrl = $imageNoticie['url'];
          $imageNoticieAlt = $imageNoticie['alt'];
          $descriptionNoticie = get_field('resumo', $blogUvaListItem->ID);
          $linkNoticie = get_permalink($blogUvaListItem->ID);
          $titleNotice = $blogUvaListItem->post_title;
        ?>
        <li class="our-network__content-right__posts-list__post">
          <!-- <img class="our-network__content-right__posts-list__post__image"
            src="<?php echo $pathToImages . 'posts-mock/noticia-imagem-1.png'; ?>" alt="Notícia"> -->
          <img class="our-network__content-right__posts-list__post__image" src="<?php echo $imageNoticieUrl;?>"
            alt="<?php echo $imageNoticieAlt;?>">
          <div class="our-network__content-right__posts-list__post__content">
            <p class="our-network__content-right__posts-list__post__content__short-description">
              <?php echo $titleNotice;?>
            </p>
            <a class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent"
              href="<?php echo $linkNoticie;?>">
              Ver artigo completo
            </a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <a href="/blog/"
        class="our-network__content-right__view-all-content btn btn--blue">
        Ver todos os artigos
      </a>
    </div>
  </div>
</section>

<?php include 'tutorials.php'; ?>
<?php include 'common-questions.php'; ?>
<?php include 'modais.php'; ?>
<?php get_footer(); ?>
