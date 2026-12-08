<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

global $wpdb;

$q = isset($_POST['q']) ? sanitize_text_field(wp_unslash($_POST['q'])) : '';
$q = trim($q);

if ($q === '' || mb_strlen($q) < 2) {
  exit; // evita carga com 0-1 caracteres
}

$names = $wpdb->get_col(
  $wpdb->prepare(
    "SELECT DISTINCT Nome
     FROM empresas_convenio
     WHERE Nome LIKE %s
     ORDER BY Nome ASC
     LIMIT 60",
    '%' . $wpdb->esc_like($q) . '%'
  )
);

$names = array_values(array_unique(array_map(function($n){
  return preg_replace('/\s+/u', ' ', trim($n));
}, $names)));

if (!empty($names)) {
  $chunks = array_chunk($names, ceil(count($names) / 3));

  echo '<div class="columns">';
  for ($i = 0; $i < 3; $i++) {
    echo "<div class='column'>";
    if (!empty($chunks[$i])) {
      foreach ($chunks[$i] as $nome) {
        $nome = preg_replace('/\s+/u', ' ', trim($nome));
        echo "<div class='card'><p>" . esc_html($nome) . "</p></div>";      
      }
    }
    echo "</div>";
  }
  echo '</div>';
} else {
  echo "<p style='text-align:center;'>Nenhum resultado encontrado.</p>";
}
