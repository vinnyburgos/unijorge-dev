<?php
    
    header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST');

header("Access-Control-Allow-Headers: *");

  $wp_load = '../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
      require_once( $wp_load );
  }else if ( file_exists( $wp_load_live ) ) {
      require_once( $wp_load_live );
  }else{
      die('no-load');
  }

  global $wpdb;

  $_POST = json_decode(file_get_contents("php://input"), true);
  $entryCode = $_POST['entryCode'] ?? '';
  $modalityCode = $_POST['modalityCode'] ?? '';
  $campiCode = $_POST['campiCode'] ?? '';
  $courseCode = $_POST['courseCode'] ?? '';
  $turnCode = $_POST['turnCode'] ?? '';

  $statement = $wpdb->prepare("SELECT oferta_de_curso FROM wp_uj_lyceum WHERE tipo_ingresso_codigo = %s AND modalidade_codigo = %s AND campus_codigo = %s AND curso_codigo = %s and turno_codigo = %s LIMIT 1", array( $entryCode, $modalityCode, $campiCode, $courseCode, $turnCode)) ;

  $rows = $wpdb->get_results($statement);

  foreach( $rows as $row ) {
    $result->rows = 1;
    $result->oferta = $row->oferta_de_curso;
    echo json_encode($result);
    die;
  }

  $result->rows = 0;
  echo json_encode($result);
?>