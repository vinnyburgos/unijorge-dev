<?php
header('Content-type: text/plain; charset=utf-8');

$where = '';
$modalidade = '';
$entrada = '';
$data = [];

if (isset($_GET['modalidade']) && !empty($_GET['modalidade'])) {
  $modalidade = $_GET['modalidade'];
  $query = "SELECT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE MODALIDADE LIKE \"$modalidade\"";
}

if (isset($_GET['entrada']) && !empty($_GET['entrada'])) {
  $entrada = $_GET['entrada'];
  $where = " TIPO_INGRESSO LIKE \"$entrada\" AND ";
  $query = "SELECT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE TIPO_INGRESSO LIKE \"$entrada\"";
}

if(isset($_GET['modalidade']) && !empty($_GET['modalidade']) && isset($_GET['forma-de-ingresso']) && !empty($_GET['forma-de-ingresso'])) {
  $wayForm = $_GET['forma-de-ingresso'];
  $modality = $_GET['modalidade'];
  $query = "SELECT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE TIPO_INGRESSO LIKE \"$wayForm\" AND MODALIDADE LIKE \"$modality\"";
}

if(isset($_GET['modalidade']) && !empty($_GET['modalidade'])) {
  $modality = $_GET['modalidade'];
  $query = "SELECT ID_LYCEUM, CURSO, GRAU FROM integrador__all WHERE MODALIDADE LIKE \"$modality\"";
}

$conn = new PDO("mysql:host=localhost; dbname=local; port=10047", "root", "root");
// $query = "SELECT CURSO, GRAU, ID_LYCEUM FROM integrador__all WHERE $where MODALIDADE like \"$modalidade\" GROUP BY 1,2,3 ORDER BY GRAU, CURSO";

$statement = $conn->prepare($query);
$statement->execute();
while($row = $statement->fetch(PDO::FETCH_ASSOC)) {
  $data[$row['GRAU']][] = array(
    'grau' => $row['GRAU'],
    'curso' => $row['CURSO'],
    'id' => $row['ID_LYCEUM']
  );
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
