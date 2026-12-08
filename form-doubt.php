<?php
$curso = $_POST['Curso'];
$celular = $_POST['Celular'];
$dddcelular = $_POST['DDDCelular'];
$telefone = $_POST['Telefone'];
$dddtelefone = $_POST['DDDTelefone'];
$email = $_POST['Email'];
$cpf = $_POST['CPF'];
$sobrenome = $_POST['SobreNome'];
$nome = $_POST['Nome'];
$CmpId= $_POST['CmpId'];
$codigoOrigem = $_POST['codigoOrigem'];
$url = "https://web.unijorge.edu.br/Formulario/api/Form";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
   "Accept: application/json",
   "Content-Type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

$data = <<<DATA
{
  "Nome": "{$nome}",
  "SobreNome": "{$sobrenome}",
  "CPF": "{$cpf}",
  "Email": "{$email}",
  "DDDTelefone": "{$dddtelefone}",
  "Telefone": "{$telefone}",
  "DDDCelular": "{$dddcelular}",
  "Celular": "{$celular}",
  "Curso": "{$curso}",
  "UnidadeFisica": "001",
  "AlunoUnijorge": "N",
  "IdFormulario": "9",
  "EnderecoSite": "",
  "CmpId": "{$CmpId}",
  "codigoestado": "5",
  "codigocidade": "998",
  "codigoOrigem": "{$codigoOrigem}",
}
DATA;
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$resp = curl_exec($curl);
curl_close($curl);
echo $resp;
?>
