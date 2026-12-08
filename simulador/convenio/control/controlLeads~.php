<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

# Informa qual o conjunto de caracteres será usado.
header('Content-Type: text/html; charset=utf-8');
header('Content-Type: application/json; charset=utf-8');


set_include_path(
  get_include_path() . PATH_SEPARATOR .
  realpath(__DIR__) . "/../model" . PATH_SEPARATOR .
  realpath(__DIR__) . "/../persistence" . PATH_SEPARATOR
);


/*function __autoload($classe) {
  include_once $classe . ".php";
}*/

include '../model/Crm.php';
include '../model/Leads.php';
//include '../persistence/Dao.php';
//include '../persistence/LeadsDao.php';
include 'controlWebcallback.php';
/////////////////////////////////inicio/////////////////////////////

//$_POST['celular'] = "55".$_POST['celular'];

if($_POST['modal'] == "MIX"){
$_POST['modal'] = "SEMI";
}



/* HERE LIVE EXT */
if($_POST['tipo']=="exten"){
  $_POST['tipo'] = "pos";
}

/* HERE LIVE PRES */
if($_POST['modal']=="live learning"){
  $_POST['modal'] = "presencial";
}



$leads = new Leads();
//$leadsDao = new LeadsDao();

$data = date("Y-m-d");

$leads->setNome($_POST['nome']);
$leads->setSobrenome($_POST['nome']);
$leads->setTipoDoc("CPF");
$leads->setCpf($_POST['cpf']);
$leads->setEmail($_POST['email']);
$leads->setCodPais("BR");
$leads->setdddCel($_POST['celular']);
$leads->setCel($_POST['celular']);
$leads->setOportunidade($_POST['tipo']);
$leads->setUniversidade("UJA");
$leads->setTipoPrograma($_POST['tipoOp']);
$leads->setPrograma($_POST['curso']);
$leads->setModal($_POST['modal']);
$leads->setOrigem($_POST['origem']);
$leads->setServico("");
$leads->setCarga("");
$leads->setTurno($_POST['turno']);
$leads->setCampus($_POST['campus']);
$leads->setCampanha($_POST['campanha']);
$leads->setFormaIngresso($_POST['forma']);
$leads->setDataCadastro($data);
//$leads->setEmpresa($_POST['empresa']);

$obj = json_encode($leads);
//echo $obj;
//die();


// ANALYTICS
$leads->landingSource = $_POST['landingSource'];
$leads->landingMedium = $_POST['landingMedium'];
$leads->landingTerm = $_POST['landingTerm'];
$leads->landingContent = $_POST['landingContent'];
$leads->landingIP = $_POST['landingIP'];

// enviando para o webcallback / CRM
sendWebcallback($leads);

// gravando na base
//$leadsDao->gravar($leads);

// $obj = json_encode($leads);
// echo $obj;
// die();


?>
