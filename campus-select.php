<?php
$connect = new PDO("mysql:host=34.229.92.110; dbname=bitnami_wordpress", "siteuj_user", "n[#2!CY;V-25DpZE");
$data = array();
$field = $_GET['field'];
$selectObject = (object) [
  'campus' => 'integrador_campi',
  'courses' => 'integrador_courses',
  'entrancy' => 'integrador_entranceWays',
  'modalities' => 'integrador_modalities',
  'course-types' => 'integrador_courseTypes',
  'entrance' => 'integrador_entranceWays'
];
$query = '';
if($selectObject->$field === 'integrador_courses') {
  $query = "SELECT DISTINCT(code), name FROM " . $selectObject->$field;
} else {
  $query = "SELECT * FROM " . $selectObject->$field;
}
$statement = $connect->prepare($query);
$statement->execute();
while($row = $statement->fetch(PDO::FETCH_ASSOC)) {
  $data[] = $row;
}
echo json_encode($data);
?>