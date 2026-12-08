<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="our-network">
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
                                <img class="lazyload" loading="lazy" class="our-network__content-left__header__socials__list__link__image"
                                    width="45" height="45" src="<?php echo $pathToImages . 'facebook-ciano.svg'; ?>" alt="Facebook Unijorge">
                            </a>
                        </li>
                        <li class="our-network__content-left__header__socials__list__item">
                            <a href="https://twitter.com/UNIJORGE" target="_blank"
                                class="our-network__content-left__header__socials__list__link" href="">
                                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                                    width="45" height="45" src="<?php echo $pathToImages . 'twitter-ciano.svg'; ?>" alt="Twitter Unijorge">
                            </a>
                        </li>
                        <li class="our-network__content-left__header__socials__list__item">
                            <a href="https://www.youtube.com/channel/UCnlUy7-ybRG6flOopnE2pyA" target="_blank"
                                class="our-network__content-left__header__socials__list__link" href="">
                                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                                    width="45" height="45" src="<?php echo $pathToImages . 'youtube-ciano.svg'; ?>" alt="Youtube Unijorge">
                            </a>
                        </li>
                        <li class="our-network__content-left__header__socials__list__item">
                            <a href="https://www.linkedin.com/school/unijorge" target="_blank"
                                class="our-network__content-left__header__socials__list__link" href="">
                                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                                    width="45" height="45" src="<?php echo $pathToImages . 'linkedin-ciano.svg'; ?>" alt="Linkedin Unijorge">
                            </a>
                        </li>
                        <li class="our-network__content-left__header__socials__list__item">
                            <a href="https://www.instagram.com/Unijorge_Oficial" target="_blank"
                                class="our-network__content-left__header__socials__list__link" href="">
                                <img class="our-network__content-left__header__socials__list__link__image lazyload"
                                    width="45" height="45" src="<?php echo $pathToImages . 'instagram-ciano.svg'; ?>" alt="Instagram Unijorge">
                            </a>
                        </li>
                    </ul>
                </div>
            </header>

        </div>
        <div class="our-network__content-right">
            <h2 class="our-network__content-right__title title-section circle-title circle-title--yellow">
                Blog Unijorge
            </h2>

            <?php
            /**
             * Helper: retorna URL da imagem a partir de um campo ACF (array | ID | URL)
             */
            function uj_acf_image_url($value, $size = 'large')
            {
                if (empty($value)) return '';
                // ACF como array
                if (is_array($value)) {
                    // prioriza o size pedido, depois 'url' cheia
                    if (!empty($value['sizes'][$size])) {
                        return $value['sizes'][$size];
                    }
                    if (!empty($value['url'])) {
                        return $value['url'];
                    }
                    if (!empty($value['ID'])) {
                        $u = wp_get_attachment_image_url((int) $value['ID'], $size);
                        return $u ? $u : '';
                    }
                    return '';
                }
                // ACF como ID
                if (is_numeric($value)) {
                    $u = wp_get_attachment_image_url((int) $value, $size);
                    return $u ? $u : '';
                }
                // ACF como URL (string)
                if (is_string($value)) {
                    return esc_url($value);
                }
                return '';
            }

            $blog_posts = get_field('blog_uj'); // Relationship (retorna na ordem definida pelo usuário)

            if ($blog_posts && is_array($blog_posts)) : ?>
                <ul class="our-network__content-right__posts-list">
                    <?php foreach ($blog_posts as $p):
                        $post_id = is_object($p) ? $p->ID : (int) $p;

                        // Recupera imagens dos campos personalizados
                        $thumb_desktop = get_field('thumbnail_desktop', $post_id);
                        $thumb_mobile  = get_field('thumbnail_mobile',  $post_id);

                        // Escolhe a imagem correta
                        if (!empty($thumb_desktop['url'])) {
                            $img_url = $thumb_desktop['url'];
                        } elseif (!empty($thumb_mobile['url'])) {
                            $img_url = $thumb_mobile['url'];
                        } else {
                            $img_url = get_the_post_thumbnail_url($post_id, 'large');
                        }

                        // Evita imagem quebrada
                        if (!$img_url) {
                            $img_url = get_template_directory_uri() . '/assets/img/placeholder.png';
                        }

                        $title = get_the_title($post_id);
                        $link  = get_permalink($post_id);
                    ?>
                        <li class="our-network__content-right__posts-list__post">

                            <picture class="our-network__content-right__posts-list__post__image">
                                <source media="(max-width: 768px)" srcset="<?php echo esc_url(uj_acf_image_url($thumb_mobile, 'medium')); ?>">
                                <source media="(min-width: 769px)" srcset="<?php echo esc_url(uj_acf_image_url($thumb_desktop, 'large')); ?>">
                                <img
                                    src="<?php echo esc_url($img_url); ?>"
                                    alt="<?php echo esc_attr($title); ?>"
                                    class="our-network__content-right__posts-list__post__image lazyload entered lazyloaded" />
                            </picture>

                            <div class="our-network__content-right__posts-list__post__content">
                                <p class="our-network__content-right__posts-list__post__content__short-description">
                                    <?php echo esc_html($title); ?>
                                </p>

                                <a href="<?php echo esc_url($link); ?>"
                                    class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent">
                                    Ver mais
                                </a>
                            </div>
                        </li>
                    <?php endforeach; ?>

                </ul>
            <?php endif; ?>
            <?php
            $link_field = get_field('link_para_todas_as_noticias', 'option');
            $url = home_url('/blog');

            // ACF campo do tipo "Link" retorna array('url'=>..., 'title'=>..., 'target'=>...)
            // Pode também ser uma string com URL
            if (is_array($link_field) && !empty($link_field['url'])) {
                $url = $link_field['url'];
            } elseif (is_string($link_field) && $link_field !== '') {
                $url = $link_field;
            }
            ?>
            <a href="<?php echo esc_url($url); ?>"
                class="our-network__content-right__view-all-content btn btn--blue">
                VER TODOS OS CONTEÚDOS
            </a>
        </div>
    </div>
</section>
<section class="our-network our-ebooks">
    <div class="our-network__container">
        <div class="our-network__content-left"></div>
        <div class="our-network__content-right">
            <h2 class="our-network__content-right__title title-section circle-title circle-title--yellow">
                E-BOOKS GRATUITOS DA UNIJORGE
            </h2>

            <?php if (have_rows('ebooks_uj')) : ?>
                <ul class="our-network__content-right__posts-list">
                    <?php while (have_rows('ebooks_uj')) : the_row();
                        $titulo = get_sub_field('titulo');
                        $capa = get_sub_field('capa_do_ebook');
                        $link = get_sub_field('link_do_ebook');

                        // Garante URL da imagem
                        $img_url = !empty($capa['url']) ? $capa['url'] : get_template_directory_uri() . '/assets/img/placeholder.png';
                        $img_alt = !empty($capa['alt']) ? $capa['alt'] : esc_attr($titulo);
                    ?>
                        <li class="our-network__content-right__posts-list__post">
                            <picture class="our-network__content-right__posts-list__post__image lazyload">
                                <img
                                    width="176"
                                    height="112"
                                    class="our-network__content-right__posts-list__post__image ebook lazyload"
                                    src="<?php echo esc_url($img_url); ?>"
                                    alt="<?php echo esc_attr($img_alt); ?>">
                            </picture>

                            <div class="our-network__content-right__posts-list__post__content">
                                <p class="our-network__content-right__posts-list__post__content__short-description ebook">
                                    <?php echo esc_html($titulo); ?>
                                </p>
                                <?php if ($link) : ?>
                                    <a class="our-network__content-right__posts-list__post__content__link btn btn--blue-transparent ebook"
                                        href="<?php echo esc_url($link); ?>"
                                        target="_blank" rel="noopener noreferrer">
                                        Baixar E-Book
                                    </a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>

            <a href="https://graduacao.unijorge.edu.br/ebooks" target="_blank" rel="noopener noreferrer"
                class="our-network__content-right__view-all-content btn btn--blue">
                VER TODOS OS E-BOOKS
            </a>
        </div>
    </div>
</section>

<?php $texto_legal = get_field('texto_legal'); ?>

<?php if (!empty($texto_legal)) : ?>
  <div style="display:block; width:100%; text-align:center; margin-top: 77px;margin-bottom: -103px;">
    <?php echo wp_kses_post($texto_legal); ?>
  </div>
<?php endif; ?>

<style>
    .our-network__content-right__title {
        color: #004b78;
        font-size: 45px;
        margin-top: 0;
    }

    .our-network__content-left {
        max-width: 25%;
        margin-right: 25px;
    }

    .our-network__content-left__header {
        width: 100%;
        display: block;
    }

    .our-network__content-left__header__title.circle-title--yellow {
        text-align: left;
        text-transform: uppercase;
        color: #004b78;
        width: 25%;
        margin-left: 0;
    }

    .our-network__content-left__header__socials {
        margin-left: 0;
    }

    .our-network__content-left__header__socials__text {
        color: #004b78;
    }

    .our-network__content-right__posts-list {
        display: flex;
        margin-top: 0;
    }

    .our-network__content-right__posts-list__post__content {
        width: 100%;
    }

    .our-network__content-right__posts-list__post {
        border: none;
        width: 33%;
        margin-top: 0;
        display: block;
    }

    .our-network__content-right__posts-list__post__content__short-description {
        color: #004b78;
        font-size: 15px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 4;
        overflow: hidden;
    }

    li.our-network__content-right__posts-list__post img,
    li.our-network__content-right__posts-list__post picture,
    li.our-network__content-right__posts-list__post source {
        height: auto;
        width: 100%;
        object-fit: cover;
        max-width: 255px;
        max-height: 170px;
        margin: 0;
        display: block;
    }

    .our-network__content-right__posts-list__post__content__link:after {
        border: none;
    }

    .our-network__content-right__view-all-content {
        background-color: #29bfcb;
        max-width: 100%;
        width: fit-content;
    }

    .our-ebooks {
        margin-top: 90px;
    }

    @media (max-width: 900px) {
        .our-network__content-left__header__title.circle-title--yellow {
            margin-top: 50px;
            margin-left: 3rem;
            font-size: 35px;
        }

        .events-happens-at-unijorge-right__last-noticies-list__view-all-noticies {
            margin-top: 16px;
        }

        .our-network__content-left__header__title.circle-title--yellow {
            width: 100%;
        }

        .our-network__content-left {
            max-width: 100%;
        }

        .our-network__content-left__header {
            max-width: 100%;
            margin-bottom: 150px;
            padding: 0 35px;
        }

        .our-network__content-right__posts-list {
            display: block;
        }

        .our-network__content-right__posts-list__post {
            width: 100%;
            display: flex;
            padding: 25px;
            margin-bottom: 25px;
        }

        .our-network__content-right__posts-list__post__content {
            padding: 5px;
        }

        .our-network__content-right__posts-list__post__content__short-description {
            font-size: 18px;
            font-weight: 700;
        }

        .our-network__content-right__title {
            margin-left: 25px;
            padding-right: 25px;
        }

        .our-network {
            margin-top: 0;
        }
    }

    @media (min-width: 900px) {
        section .our-network {
            margin-top: 80px;
        }

        .our-network {
            margin-top: 80px;
        }
    }
</style>