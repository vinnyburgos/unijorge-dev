<?php
  $wp_load = '../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';

  if (file_exists($wp_load)) {
      require_once($wp_load);
  } else if (file_exists($wp_load_live)) {
      require_once($wp_load_live);
  } else {
      die('no-load');
  }

  header('Content-type: text/plain; charset=utf-8');

  global $wpdb;
  $data = [];

  // Verificação segura dos parâmetros GET
  $modalidade = isset($_GET['modalidade']) ? trim($_GET['modalidade']) : null;
  $entrada = isset($_GET['entrada']) ? trim($_GET['entrada']) : null;
  $curso = isset($_GET['curso']) ? urldecode(trim($_GET['curso'])) : null;

  // Construção da query com verificações seguras
  if (!empty($modalidade) && !empty($curso)) {
      $sql = $wpdb->prepare(
          "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE MODALIDADE = %s AND CURSO = %s AND ID_LYCEUM REGEXP '^0' ORDER BY 2",
          $modalidade, 
          $curso
      );
  } else if (!empty($modalidade)) {
      $sql = $wpdb->prepare(
          "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE MODALIDADE = %s AND ID_LYCEUM REGEXP '^0' ORDER BY 2",
          $modalidade
      );
  } else if (!empty($curso)) {
      $sql = $wpdb->prepare(
          "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE CURSO = %s AND ID_LYCEUM REGEXP '^0' ORDER BY 2",
          $curso
      );
  } else {
      $sql = "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all ORDER BY 2";
  }

  // Executando a consulta
  $rows = $wpdb->get_results($sql);
  if ($rows) {
      foreach ($rows as $row) {
          $data[] = $row;
      }
  }

  // Adicionando entrada manualmente
  $data[] = [
      "ID_TIPO_INGRESSO" => "ProUni",
      "LABEL_SITE" => "ProUni"
  ];

  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  die;
?>
