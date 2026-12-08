<?php

defined('ABSPATH') || exit;

$show_title = uj_institutional_should_show_page_title();
?>
<?php if ($show_title) : ?>
    <header class="institutional-page-header">
        <div class="institutional-container">
            <h1 class="institutional-page-header__title"><?php the_title(); ?></h1>
        </div>
    </header>
<?php else : ?>
    <h1 class="institutional-visually-hidden"><?php the_title(); ?></h1>
<?php endif; ?>
