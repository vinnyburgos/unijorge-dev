<?php

defined('ABSPATH') || exit;

$intro = uj_institutional_shared_field('institutional_intro');
$intro = is_array($intro) ? $intro : [];

$title       = trim((string) ($intro['title'] ?? ''));
$description = trim((string) ($intro['description'] ?? ''));
$raw_badges  = $intro['badges'] ?? [];
$badges      = [];

if (is_array($raw_badges)) {
    foreach ($raw_badges as $badge) {
        if (!is_array($badge)) {
            continue;
        }

        $value    = trim((string) ($badge['value'] ?? ''));
        $label    = trim((string) ($badge['label'] ?? ''));
        $image_id = (int) ($badge['image'] ?? 0);

        if ($value === '' && $label === '' && !$image_id) {
            continue;
        }

        $badges[] = [
            'value'    => $value,
            'label'    => $label,
            'image_id' => $image_id,
        ];
    }
}

if ($title === '' && $description === '' && empty($badges)) {
    return;
}

$badge_count = count($badges);
$badge_count_class = $badge_count > 0 && $badge_count <= 4
    ? ' institutional-intro__badges--count-' . $badge_count
    : ($badge_count > 4 ? ' institutional-intro__badges--many' : '');
?>
<section class="institutional-intro" aria-label="Apresentacao institucional">
    <div class="institutional-container institutional-intro__grid">
        <div class="institutional-intro__content">
            <?php if ($title !== '') : ?>
                <p class="institutional-intro__title"><?php echo esc_html($title); ?></p>
            <?php endif; ?>

            <?php if ($description !== '') : ?>
                <div class="institutional-intro__description">
                    <?php echo wpautop(wp_kses_post($description)); ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($badge_count > 0) : ?>
            <div
                class="institutional-intro__badges<?php echo esc_attr($badge_count_class); ?>"
                aria-label="Destaques institucionais"
                data-badge-count="<?php echo esc_attr((string) $badge_count); ?>"
            >
                <?php foreach ($badges as $badge) : ?>
                    <?php
                    $value    = $badge['value'];
                    $label    = $badge['label'];
                    $image_id = $badge['image_id'];
                    $is_metric = ($value !== '' || $label !== '');
                    ?>
                    <div class="institutional-intro__badge<?php echo $is_metric ? ' is-metric' : ' is-image'; ?>">
                        <?php if ($is_metric) : ?>
                            <?php if ($value !== '') : ?>
                                <strong class="institutional-intro__badge-value"><?php echo esc_html($value); ?></strong>
                            <?php endif; ?>

                            <?php if ($label !== '') : ?>
                                <span class="institutional-intro__badge-label"><?php echo esc_html($label); ?></span>
                            <?php endif; ?>
                        <?php elseif ($image_id) : ?>
                            <?php
                            echo wp_get_attachment_image(
                                $image_id,
                                'medium',
                                false,
                                [
                                    'class'    => 'institutional-intro__badge-image',
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                            ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
