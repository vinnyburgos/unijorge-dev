<?php

defined('ABSPATH') || exit;

$banners = uj_institutional_get_banners();

if (!$banners || !is_array($banners)) {
    return;
}

$slides = [];
foreach ($banners as $banner) {
    $desktop_id = (int) ($banner['desktop_image'] ?? 0);
    if (!$desktop_id) {
        continue;
    }

    $mobile_id = (int) ($banner['mobile_image'] ?? 0);
    if (!$mobile_id) {
        $mobile_id = $desktop_id;
    }

    $slides[] = [
        'desktop_id' => $desktop_id,
        'mobile_id'  => $mobile_id,
        'link'       => is_array($banner['link'] ?? null) ? $banner['link'] : null,
    ];
}

if (!$slides) {
    return;
}

$is_carousel = count($slides) > 1;
?>
<section
    class="institutional-hero<?php echo $is_carousel ? ' is-carousel' : ''; ?>"
    <?php if ($is_carousel) : ?>data-institutional-carousel<?php endif; ?>
    aria-label="Destaques institucionais"
>
    <div class="institutional-hero__viewport">
        <div class="institutional-hero__track">
            <?php foreach ($slides as $index => $slide) : ?>
                <?php
                $desktop_url = wp_get_attachment_image_url($slide['desktop_id'], 'full');
                $mobile_url  = wp_get_attachment_image_url($slide['mobile_id'], 'full');
                $alt         = get_post_meta($slide['desktop_id'], '_wp_attachment_image_alt', true);
                $link        = $slide['link'];
                ?>
                <div
                    class="institutional-hero__slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                    data-carousel-slide
                    aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>"
                >
                    <?php if ($link && !empty($link['url'])) : ?>
                        <a
                            class="institutional-hero__link"
                            href="<?php echo esc_url($link['url']); ?>"
                            target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                        >
                    <?php endif; ?>

                    <picture>
                        <?php if ($mobile_url) : ?>
                            <source media="(max-width: 899px)" srcset="<?php echo esc_url($mobile_url); ?>">
                        <?php endif; ?>
                        <?php
                        echo wp_get_attachment_image(
                            $slide['desktop_id'],
                            'full',
                            false,
                            [
                                'class'         => 'institutional-hero__image',
                                'alt'           => esc_attr($alt),
                                'loading'       => $index === 0 ? 'eager' : 'lazy',
                                'fetchpriority' => $index === 0 ? 'high' : 'low',
                                'decoding'      => 'async',
                            ]
                        );
                        ?>
                    </picture>

                    <?php if ($link && !empty($link['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($is_carousel) : ?>
        <button class="institutional-hero__arrow institutional-hero__arrow--prev" type="button" data-carousel-prev aria-label="Banner anterior">
            <span aria-hidden="true">&#8249;</span>
        </button>
        <button class="institutional-hero__arrow institutional-hero__arrow--next" type="button" data-carousel-next aria-label="Proximo banner">
            <span aria-hidden="true">&#8250;</span>
        </button>

        <div class="institutional-hero__dots" aria-label="Selecionar banner">
            <?php foreach ($slides as $index => $slide) : ?>
                <button
                    type="button"
                    class="institutional-hero__dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                    data-carousel-dot="<?php echo esc_attr((string) $index); ?>"
                    aria-label="Ir para banner <?php echo esc_attr((string) ($index + 1)); ?>"
                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                ></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
