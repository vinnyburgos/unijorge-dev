<?php

defined('ABSPATH') || exit;

$section       = $args['section'] ?? [];
$theme         = $args['theme'] ?? 'light';
$media_type    = $section['media_type'] ?? 'image';
$position      = $section['media_position'] ?? 'right';
$image_id      = (int) ($section['image'] ?? 0);
$video_url     = trim((string) ($section['video_url'] ?? ''));
$title         = trim((string) ($section['title'] ?? ''));
$content       = (string) ($section['content'] ?? '');
$content_after = (string) ($section['content_after'] ?? '');
$link          = is_array($section['link'] ?? null) ? $section['link'] : null;
$media_html    = '';

if ($media_type === 'video' && $video_url !== '') {
    $media_html = wp_oembed_get($video_url, ['width' => 720]);
} elseif ($image_id) {
    $media_html = wp_get_attachment_image(
        $image_id,
        'large',
        false,
        [
            'class'    => 'institutional-media-text__image',
            'loading'  => 'lazy',
            'decoding' => 'async',
            'sizes'    => '(max-width: 899px) 100vw, 42vw',
        ]
    );
}

$has_media   = $media_html !== '';
$has_content = trim(wp_strip_all_tags($content)) !== '';
$has_after   = trim(wp_strip_all_tags($content_after)) !== '';

$grid_classes = [
    'institutional-media-text__grid',
    'institutional-media-text__grid--' . ($position === 'left' ? 'left' : 'right'),
];

if (!$has_media) {
    $grid_classes[] = 'institutional-media-text__grid--without-media';
}
?>
<section class="institutional-section institutional-section--<?php echo esc_attr($theme); ?> institutional-media-text">
    <div class="institutional-container institutional-media-text__container">
        <?php if ($title !== '') : ?>
            <h2 class="institutional-section__title institutional-section__title--center institutional-media-text__title">
                <?php echo esc_html($title); ?>
            </h2>
        <?php endif; ?>

        <?php if ($has_content || $has_media) : ?>
            <div class="<?php echo esc_attr(implode(' ', $grid_classes)); ?>">
                <?php if ($has_content) : ?>
                    <div class="institutional-media-text__content">
                        <div class="institutional-media-text__text">
                            <?php echo wp_kses_post($content); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($has_media) : ?>
                    <div class="institutional-media-text__media">
                        <?php
                        if ($media_type === 'video') {
                            echo wp_kses(
                                $media_html,
                                [
                                    'iframe' => [
                                        'src'             => true,
                                        'width'           => true,
                                        'height'          => true,
                                        'frameborder'     => true,
                                        'allow'           => true,
                                        'allowfullscreen' => true,
                                        'title'           => true,
                                        'loading'         => true,
                                        'class'           => true,
                                        'referrerpolicy'  => true,
                                    ],
                                ]
                            );
                        } else {
                            echo wp_kses_post($media_html);
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_after) : ?>
            <div class="institutional-media-text__continuation">
                <?php echo wp_kses_post($content_after); ?>
            </div>
        <?php endif; ?>

        <?php if ($link && !empty($link['url']) && !empty($link['title'])) : ?>
            <div class="institutional-media-text__actions">
                <a
                    class="institutional-button"
                    href="<?php echo esc_url($link['url']); ?>"
                    target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                >
                    <?php echo esc_html($link['title']); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
