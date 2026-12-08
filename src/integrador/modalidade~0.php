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
  $modalidade = '';
  $entrada = '';
  $data = [];
  $query = '';
  $wayForm = '';
  global $wpdb;

  if (isset($_GET['forma-de-ingresso']) && !empty($_GET['forma-de-ingresso'])) {
    $wayForm = $_GET['forma-de-ingresso'];
    $sql = $wpdb->prepare( "SELECT DISTINCT(MODALIDADE) FROM integrador__all WHERE LABEL_SITE LIKE %s", array( $wayForm) );
  }else if (isset($_GET['entrada']) && !empty($_GET['entrada'])) {
    $entrada = $_GET['entrada'];
    $sql = $wpdb->prepare( "SELECT DISTINCT(MODALIDADE) from integrador__all WHERE TIPO_INGRESSO LIKE %s", array( $entrada) );
  } else {
    $sql = $wpdb->prepare( "SELECT DISTINCT(MODALIDADE) from integrador__all" );
  }

  $rows = $wpdb->get_results($sql);
  foreach($rows as $row){
    $data[] = $row;
  }
  echo json_encode($data, JSON_UNESCAPED_UNICODE);

?>
