<?php
header('Content-type: text/plain; charset=utf-8');

$where = '';
$modalidade = '';
$entrada = '';
$data = [];
$query = '';
if (isset($_GET['modalidade']) && !empty($_GET['modalidade'])) {
  $modalidade = $_GET['modalidade'];
  $query = "SELECT DISTINCT(MODALIDADE) from integrador__all";
}

if (isset($_GET['entrada']) && !empty($_GET['entrada'])) {
  $entrada = $_GET['entrada'];
  $where = " TIPO_INGRESSO LIKE \"$entrada\" AND ";
  $query = "SELECT DISTINCT(TIPO_INGRESSO) from integrador__all";
}
$conn = new PDO("mysql:host=34.229.92.110; dbname=bitnami_wordpress", "siteuj_user", "n[#2!CY;V-25DpZE");
//$query = "SELECT CURSO, GRAU, ID_LYCEUM FROM integrador__all WHERE $where MODALIDADE like \"$modalidade\" GROUP BY 1,2,3 ORDER BY GRAU, CURSO";
$query = "SELECT DISTINCT(TIPO_INGRESSO) from integrador__all";
// $query = "SELECT DISTINCT(MODALIDADE) from integrador__all";
$statement = $conn->prepare($query);
$statement->execute();
while($row = $statement->fetch(PDO::FETCH_ASSOC)) {
  // $data[$row['GRAU']][] = array(
  //   'curso' => $row['CURSO'],
  //   'grau' => $row['GRAU'],
  //   'id' => $row['ID_LYCEUM']
  // );
  $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);

?>
