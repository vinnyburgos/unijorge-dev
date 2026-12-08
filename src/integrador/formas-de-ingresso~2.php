<?php
  $wp_load = '../../../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
      require_once( $wp_load );
  }else if ( file_exists( $wp_load_live ) ) {
      require_once( $wp_load_live );
  }else{
      die('no-load');
  }

  header('Content-type: text/plain; charset=utf-8');

  $where = '';
  $modalidade = $_GET['modalidade'];
  $entrada = $_GET['entrada'];
  $data = [];
  $query = '';

  global $wpdb;

  if(!empty($_GET['modalidade']) && !empty($_GET['curso'])) {
    $modalidade = $_GET['modalidade'];
    $course = urldecode($_GET['curso']);
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE MODALIDADE = %s AND CURSO = %s AND ID_LYCEUM regexp '^0' ORDER BY 2", array( $modalidade, $course) );
  } else if($_GET['modalidade'] && empty($_GET['curso'])) {
    $modalidade = $_GET['modalidade'];
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE MODALIDADE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY 2", array( $modalidade) );
  } else if(empty($_GET['modalidade']) && $_GET['curso']) {
    $course = $_GET['curso'];
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all WHERE CURSO LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY 2", array( $course) );
  }else{
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_TIPO_INGRESSO, LABEL_SITE FROM integrador__all ORDER BY 2" );
  }

  $rows = $wpdb->get_results($sql);
  foreach($rows as $row){
    $data[] = $row;
  }

  $data[] = array(
    "ID_TIPO_INGRESSO" => "ProUni",
    "LABEL_SITE" => "ProUni"
);

  echo json_encode($data, JSON_UNESCAPED_UNICODE);

  die;
?>
