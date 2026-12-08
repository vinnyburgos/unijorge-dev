<?php

defined('ABSPATH') || exit;

$menu = wp_get_nav_menu_object('institucional-uj');
if (!$menu) {
    return;
}
?>
<nav class="institutional-navigation" aria-label="Navegacao institucional">
    <div class="institutional-container institutional-navigation__inner">
        <?php
        wp_nav_menu([
            'menu'            => $menu,
            'container'       => false,
            'menu_class'      => 'institutional-navigation__list',
            'fallback_cb'     => false,
            'depth'           => 1,
            'item_spacing'    => 'discard',
        ]);
        ?>
    </div>
</nav>
