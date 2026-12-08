<?php
defined('ABSPATH') || exit;

$slides = [];

if (have_rows('institutional_banners')) {
    while (have_rows('institutional_banners')) {
        the_row();

        $desktop_id = (int) get_sub_field('desktop_image');
        $mobile_id  = (int) get_sub_field('mobile_image');

        if (!$desktop_id) {
            continue;
        }

        if (!$mobile_id) {
            $mobile_id = $desktop_id;
        }

        $slides[] = [
            'desktop_id' => $desktop_id,
            'mobile_id'  => $mobile_id,
        ];
    }
}

if (!$slides) {
    return;
}

$slide_count = count($slides);
$is_carousel = $slide_count > 1;
$carousel_id = 'institutional-carousel-' . get_the_ID();
?>

<section
    id="<?php echo esc_attr($carousel_id); ?>"
    class="institutional-banner<?php echo $is_carousel ? ' is-carousel' : ' is-single'; ?>"
    data-institutional-carousel
    data-slide-count="<?php echo esc_attr((string) $slide_count); ?>"
    aria-roledescription="carousel"
    aria-label="Banners da página <?php echo esc_attr(get_the_title()); ?>"
>
    <div class="institutional-banner__viewport">
        <div class="institutional-banner__track" data-carousel-track>
            <?php foreach ($slides as $index => $slide) : ?>
                <?php
                $desktop_id = $slide['desktop_id'];
                $mobile_id  = $slide['mobile_id'];

                $mobile_srcset = wp_get_attachment_image_srcset($mobile_id, 'large');
                $mobile_sizes  = wp_get_attachment_image_sizes($mobile_id, 'large');
                $alt           = trim((string) get_post_meta($desktop_id, '_wp_attachment_image_alt', true));

                $image_attributes = [
                    'class'    => 'institutional-banner__image',
                    'alt'      => $alt,
                    'decoding' => 'async',
                ];

                if ($index === 0) {
                    $image_attributes['loading']       = 'eager';
                    $image_attributes['fetchpriority'] = 'high';
                } else {
                    $image_attributes['loading']       = 'lazy';
                    $image_attributes['fetchpriority'] = 'low';
                }
                ?>

                <article
                    class="institutional-banner__slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                    data-carousel-slide
                    aria-roledescription="slide"
                    aria-label="<?php echo esc_attr(sprintf('%d de %d', $index + 1, $slide_count)); ?>"
                    aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>"
                >
                    <picture>
                        <?php if ($mobile_srcset) : ?>
                            <source
                                media="(max-width: 899px)"
                                srcset="<?php echo esc_attr($mobile_srcset); ?>"
                                <?php if ($mobile_sizes) : ?>
                                    sizes="<?php echo esc_attr($mobile_sizes); ?>"
                                <?php endif; ?>
                            >
                        <?php endif; ?>

                        <?php
                        echo wp_get_attachment_image(
                            $desktop_id,
                            'full',
                            false,
                            $image_attributes
                        );
                        ?>
                    </picture>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($is_carousel) : ?>
        <button
            class="institutional-banner__arrow institutional-banner__arrow--prev"
            type="button"
            data-carousel-prev
            aria-label="Exibir banner anterior"
            aria-controls="<?php echo esc_attr($carousel_id); ?>"
        >
            <span aria-hidden="true">&#10094;</span>
        </button>

        <button
            class="institutional-banner__arrow institutional-banner__arrow--next"
            type="button"
            data-carousel-next
            aria-label="Exibir próximo banner"
            aria-controls="<?php echo esc_attr($carousel_id); ?>"
        >
            <span aria-hidden="true">&#10095;</span>
        </button>

        <p class="screen-reader-text" aria-live="polite" data-carousel-status>
            Banner 1 de <?php echo esc_html((string) $slide_count); ?>
        </p>
    <?php endif; ?>
</section>
