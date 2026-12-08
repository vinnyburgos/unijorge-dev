<?php
header('Content-type: text/plain; charset=utf-8');

$where = '';
$modalidade = '';
$entrada = '';
$data = [];
$query = '';
$wayForm = '';
if (isset($_GET['forma-de-ingresso']) && !empty($_GET['forma-de-ingresso'])) {
  $wayForm = $_GET['forma-de-ingresso'];
  $query = "SELECT DISTINCT(MODALIDADE) FROM integrador__all WHERE LABEL_SITE LIKE \"$wayForm\"";
}else if (isset($_GET['entrada']) && !empty($_GET['entrada'])) {
  $entrada = $_GET['entrada'];
  $where = " TIPO_INGRESSO LIKE \"$entrada\" AND ";
  $query = "SELECT DISTINCT(LABEL_SITE) from integrador__all";
} else {
  $query = "SELECT DISTINCT(MODALIDADE) from integrador__all";
}
$conn = new PDO("mysql:host=localhost; dbname=local; port=10047", "root", "root");
//$query = "SELECT CURSO, GRAU, ID_LYCEUM FROM integrador__all WHERE $where MODALIDADE like \"$modalidade\" GROUP BY 1,2,3 ORDER BY GRAU, CURSO";
// $query = "SELECT DISTINCT(TIPO_INGRESSO) from integrador__all";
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
