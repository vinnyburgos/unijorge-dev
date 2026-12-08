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

  $data = [];
  global $wpdb;

  if(!empty($_GET['modalidade']) && !empty($_GET['tipo-ingresso'])) {
    $wayForm = $_GET['tipo-ingresso'];
    $modality = $_GET['modalidade'];
    if ($wayForm == "MatriculaEspecial"){
      $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE (ID_TIPO_INGRESSO = 'MatriculaEspecial' OR ID_TIPO_INGRESSO = 'Segunda Licenciatura') AND MODALIDADE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY CURSO ASC", array( $modality) );
    }else{
      $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE ID_TIPO_INGRESSO LIKE %s AND MODALIDADE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY CURSO ASC", array( $wayForm, $modality) );
    }
  } else if(!empty($_GET['modalidade']) && !empty($_GET['forma-de-ingresso'])) {
    $wayForm = $_GET['forma-de-ingresso'];
    $modality = $_GET['modalidade'];
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE LABEL_SITE LIKE %s AND MODALIDADE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY CURSO ASC", array( $wayForm, $modality) );
  } else if($_GET['modalidade'] && empty($_GET['forma-de-ingresso'])) {
    $modalidade = $_GET['modalidade'];
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE MODALIDADE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY CURSO ASC", array( $modalidade) );
  } else if(empty($_GET['modalidade']) && $_GET['forma-de-ingresso']) {
    $wayForm = $_GET['forma-de-ingresso'];
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE LABEL_SITE LIKE %s AND ID_LYCEUM regexp '^0' ORDER BY CURSO ASC", array( $wayForm) );
  }else{
    $sql = $wpdb->prepare( "SELECT DISTINCT ID_LYCEUM, CURSO, GRAU FROM integrador__all ORDER BY CURSO ASC" );
  }

  $rows = $wpdb->get_results($sql);
  foreach($rows as $row){
    $data[$row->GRAU][] = array(
      'grau' => $row->GRAU,
      'curso' => $row->CURSO,
      'id' => $row->ID_LYCEUM
    );
  }

  echo json_encode($data, JSON_UNESCAPED_UNICODE);

  die;
?>