<?php

defined('ABSPATH') || exit;

$section  = $args['section'] ?? [];
$title    = trim((string) ($section['title'] ?? ''));
$intro    = trim((string) ($section['intro'] ?? ''));
$image_id = (int) ($section['image'] ?? 0);
$people   = is_array($section['people'] ?? null) ? $section['people'] : [];

/**
 * Compatibilidade temporaria com a estrutura V5/V6.
 * Se ainda houver dados no repeater antigo "groups", converte em cards simples.
 */
if (!$people) {
    $legacy_groups = is_array($section['groups'] ?? null) ? $section['groups'] : [];

    foreach ($legacy_groups as $group) {
        $legacy_role  = trim((string) ($group['title'] ?? ''));
        $legacy_image = (int) ($group['image'] ?? 0);
        $legacy_link  = is_array($group['link'] ?? null) ? $group['link'] : [];
        $legacy_names = is_array($group['names'] ?? null) ? $group['names'] : [];
        $legacy_roles = is_array($group['roles'] ?? null) ? $group['roles'] : [];

        if ($legacy_role === '' && $legacy_roles) {
            $legacy_role = trim((string) ($legacy_roles[0]['text'] ?? ''));
        }

        if ($legacy_names) {
            foreach ($legacy_names as $legacy_name) {
                $name = trim((string) ($legacy_name['text'] ?? ''));

                if ($name === '') {
                    continue;
                }

                $people[] = [
                    'role'  => $legacy_role,
                    'name'  => $name,
                    'image' => $legacy_image,
                    'icon'  => '',
                    'link'  => $legacy_link,
                ];
            }
        }
    }
}

$people = array_values(array_filter($people, static function ($person): bool {
    if (!is_array($person)) {
        return false;
    }

    return trim((string) ($person['role'] ?? '')) !== ''
        || trim((string) ($person['name'] ?? '')) !== '';
}));

if ($title === '' && $intro === '' && !$image_id && !$people) {
    return;
}
?>
<section class="institutional-section institutional-section--light institutional-people-groups">
    <div class="institutional-container institutional-people-groups__inner">
        <?php if ($title !== '' || $intro !== '' || $image_id) : ?>
            <div class="institutional-people-groups__intro<?php echo $image_id ? ' has-media' : ''; ?>">
                <div class="institutional-people-groups__intro-copy">
                    <?php if ($title !== '') : ?>
                        <h2 class="institutional-people-groups__heading">
                            <?php echo esc_html($title); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ($intro !== '') : ?>
                        <div class="institutional-people-groups__lead">
                            <?php echo wpautop(wp_kses_post($intro)); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($image_id) : ?>
                    <div class="institutional-people-groups__intro-media">
                        <?php
                        echo wp_get_attachment_image(
                            $image_id,
                            'large',
                            false,
                            [
                                'class'    => 'institutional-people-groups__intro-image',
                                'loading'  => 'lazy',
                                'decoding' => 'async',
                                'sizes'    => '(max-width: 899px) 100vw, 48vw',
                            ]
                        );
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($people) : ?>
            <div class="institutional-people-groups__grid">
                <?php foreach ($people as $person) : ?>
                    <?php
                    $role     = trim((string) ($person['role'] ?? ''));
                    $name     = trim((string) ($person['name'] ?? ''));
                    $photo_id = (int) ($person['image'] ?? 0);
                    $icon     = sanitize_key((string) ($person['icon'] ?? ''));
                    $link     = is_array($person['link'] ?? null) ? $person['link'] : [];
                    $url      = isset($link['url']) ? esc_url($link['url']) : '';
                    $target   = isset($link['target']) && $link['target'] === '_blank' ? '_blank' : '_self';
                    $label    = trim((string) ($link['title'] ?? ''));
                    $tag      = $url !== '' ? 'a' : 'article';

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

                    // Imagem de perfil tem prioridade. O icone e usado apenas quando nao ha foto.
                    if ($photo_id) {
                        $icon = '';
                    }

                    $icon_url = $icon !== ''
                        ? trailingslashit(get_template_directory_uri()) . 'dist/icons/institutional/' . $icon . '.svg'
                        : '';

                    if ($role === '' && $name === '') {
                        continue;
                    }

                    $classes = 'institutional-person-card';
                    $classes .= $photo_id ? ' has-image' : ' no-image';
                    $classes .= $icon !== '' ? ' has-icon' : '';
                    $classes .= $url !== '' ? ' is-clickable' : '';
                    ?>
                    <<?php echo $tag; ?>
                        class="<?php echo esc_attr($classes); ?>"
                        <?php if ($url !== '') : ?>
                            href="<?php echo $url; ?>"
                            target="<?php echo esc_attr($target); ?>"
                            <?php if ($target === '_blank') : ?>rel="noopener noreferrer"<?php endif; ?>
                            <?php if ($label !== '') : ?>aria-label="<?php echo esc_attr($label); ?>"<?php endif; ?>
                        <?php endif; ?>
                    >
                        <?php if ($photo_id) : ?>
                            <span class="institutional-person-card__media" aria-hidden="true">
                                <?php
                                echo wp_get_attachment_image(
                                    $photo_id,
                                    'thumbnail',
                                    false,
                                    [
                                        'class'    => 'institutional-person-card__image',
                                        'loading'  => 'lazy',
                                        'decoding' => 'async',
                                    ]
                                );
                                ?>
                            </span>
                        <?php elseif ($icon !== '') : ?>
                            <span class="institutional-person-card__icon" aria-hidden="true">
                                <img
                                    class="institutional-person-card__icon-svg"
                                    src="<?php echo esc_url($icon_url); ?>"
                                    alt=""
                                    width="30"
                                    height="30"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </span>
                        <?php else : ?>
                            <span class="institutional-person-card__accent" aria-hidden="true"></span>
                        <?php endif; ?>

                        <span class="institutional-person-card__content">
                            <?php if ($role !== '') : ?>
                                <span class="institutional-person-card__role">
                                    <?php echo esc_html($role); ?>
                                </span>
                            <?php endif; ?>

                            <?php if ($name !== '') : ?>
                                <strong class="institutional-person-card__name">
                                    <?php echo esc_html($name); ?>
                                </strong>
                            <?php endif; ?>
                        </span>
                    </<?php echo $tag; ?>>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
