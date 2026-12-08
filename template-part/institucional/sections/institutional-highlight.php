<?php

defined('ABSPATH') || exit;

$section = $args['section'] ?? [];
$title   = trim((string) ($section['title'] ?? ''));
$text    = trim((string) ($section['text'] ?? ''));
$icon    = sanitize_key((string) ($section['icon'] ?? ''));
$link    = is_array($section['link'] ?? null) ? $section['link'] : [];

$allowed_icons = [
    'graduation-cap',
    'megaphone',
    'book-open',
    'laptop',
    'users',
    'document',
    'lightbulb',
    'gear',
];

if (!in_array($icon, $allowed_icons, true)) {
    $icon = '';
}

$url    = isset($link['url']) ? esc_url($link['url']) : '';
$target = isset($link['target']) && $link['target'] === '_blank' ? '_blank' : '_self';
$label  = trim((string) ($link['title'] ?? ''));
$tag    = $url !== '' ? 'a' : 'article';

if ($title === '' && $text === '' && $icon === '' && $url === '') {
    return;
}

$classes = 'institutional-highlight__card';
$classes .= $icon !== '' ? ' has-icon' : ' no-icon';
$classes .= $url !== '' ? ' is-clickable' : '';

$icon_url = $icon !== ''
    ? trailingslashit(get_template_directory_uri()) . 'dist/icons/institutional/' . $icon . '.svg'
    : '';
?>
<section class="institutional-section institutional-section--light institutional-highlight">
    <div class="institutional-container institutional-highlight__inner">
        <<?php echo $tag; ?>
            class="<?php echo esc_attr($classes); ?>"
            <?php if ($url !== '') : ?>
                href="<?php echo $url; ?>"
                target="<?php echo esc_attr($target); ?>"
                <?php if ($target === '_blank') : ?>rel="noopener noreferrer"<?php endif; ?>
                aria-label="<?php echo esc_attr($label !== '' ? $label : $title); ?>"
            <?php endif; ?>
        >
            <?php if ($icon !== '') : ?>
                <span class="institutional-highlight__icon" aria-hidden="true">
                    <img
                        class="institutional-highlight__icon-svg"
                        src="<?php echo esc_url($icon_url); ?>"
                        alt=""
                        width="34"
                        height="34"
                        loading="lazy"
                        decoding="async"
                    >
                </span>
            <?php endif; ?>

            <span class="institutional-highlight__content">
                <?php if ($title !== '') : ?>
                    <strong class="institutional-highlight__title">
                        <?php echo esc_html($title); ?>
                    </strong>
                <?php endif; ?>

                <?php if ($text !== '') : ?>
                    <span class="institutional-highlight__text">
                        <?php echo wp_kses_post(nl2br(esc_html($text))); ?>
                    </span>
                <?php endif; ?>
            </span>
        </<?php echo $tag; ?>>
    </div>
</section>
