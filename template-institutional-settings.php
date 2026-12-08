<?php
/**
 * Template Name: Institucional - Configuracoes
 * Template Post Type: page
 *
 * Esta pagina existe apenas para armazenar os campos compartilhados da familia
 * Institucional. Nao deve possuir uma pagina publica navegavel.
 */

defined('ABSPATH') || exit;

global $wp_query;
$wp_query->set_404();
status_header(404);
nocache_headers();

$not_found = get_404_template();
if ($not_found) {
    include $not_found;
} else {
    get_header();
    echo '<main><h1>Pagina nao encontrada.</h1></main>';
    get_footer();
}
exit;
