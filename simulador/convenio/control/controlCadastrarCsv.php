<?php
// # Informa qual o conjunto de caracteres será usado.
// header('Content-type: application/json; charset="ISO-8859-1"', true);
header('Access-Control-Allow-Origin: *');

//define a hora do servidor
date_default_timezone_set("America/Sao_Paulo");
// $con = mysqli_connect('localhost', 'usulab', '#lab#2018prd', 'db_lab');

include '../persistence/conexao.php';

$flag = 0;
$csv = $_FILES['csv'];
$ext = explode(".", $csv['name']);
$ext = end($ext);

//echo $ext;
//exit();

// SÓ SALVA SE FOR EM csv
if($ext != "csv"){
  $flag = 1;
  $msg = "Favor cadastrar um arquivo com extensão CSV";
}

if($_POST['pwd'] != "UJ*2020#"){
  $flag = 1;
  $msg = "Senha Incorreta!";
}

if($flag == 0){

  // POSSO GRAVAR

  // DEFININDO NOME DO ARQUIVO 
  $nomecsv = "csvsimulador" . date("dmY"). "." . $ext;
  // var_dump($csv);
  // die();

    $uploaddir = '../base/';
    $uploadfile = $uploaddir . basename($nomecsv);

     /*var_dump($csv["tmp_name"]);
     var_dump($csv["name"]);
     die();*/

  if(copy($csv["tmp_name"],$uploadfile)){

    chmod($uploadfile, 0777);
    
    // DELETANDO LINHAS EXISTENTES NA TABELA
    $sql_delete = 'delete from descontosimuladorconvenios where id >= 1';
    
    $wpdb->query($sql_delete);
      
    // SE O ARQUIVO FOI GRAVADO NA PASTA BASE ATUALIZAR TABELA
    $arquivo = fopen($uploadfile, 'r');
      
    while(!feof($arquivo)){

      $linha = fgets($arquivo);
      $dados = explode(';', $linha);
      $limite = count($dados);
	
	  // ESTIPULANDO LIMITE DE LINHAS PARA A TABELA
      if($limite > 270){
        $msg = "Arquivo contém mais de 18 colunas, favor revisar";
      }else{
         
        if(!empty($linha)){
            
          $curso = utf8_encode($dados[2]);
          $texto_cupom = utf8_encode($dados[25]);
          $nome_cupom  = $dados[26];
          $valor_cupom = $dados[27];

          $sql_insert = "INSERT INTO descontosimuladorconvenios (
              tipo, tipoOp, curso, modal, campus, turno, 
              agendado, valoragendado, transferencia, valortransferencia, 
              portador, valorportador, enem, valorenem, 
              idsistema, carta, valorcarta, forma_ingresso, 
              total_parcelas, texto_cupom, nome_cupom, valor_cupom
          ) VALUES (
              '".$dados[0]."', '".$dados[1]."', '".$curso."', '".$dados[3]."', '".$dados[4]."', '".$dados[5]."', 
              '".$dados[6]."', '".$dados[7]."', '".$dados[8]."', '".$dados[9]."', 
              '".$dados[10]."', '".$dados[11]."', '".$dados[12]."', '".$dados[13]."', 
              '".$dados[18]."', '".$dados[14]."', '".$dados[15]."', '".$dados[22]."', 
              '".$dados[21]."', '".$texto_cupom."', '".$nome_cupom."', '".$valor_cupom."'
          )";
            
        }
        //var_dump($sql_insert);
        if($result_insert = $wpdb->query($sql_insert)){
          $msg = "Cadastrado na base de dados com sucesso";
        }else{
          $msg = "Erro ao cadastrar na base";
            
        }
      }

    }
    fclose($arquivo);
    
  }else{
    //var_dump(copy($csv["tmp_name"],$uploadfile));
    $msg = "Erro ao gravar";
  }
}
?>

<script type="text/javascript">
alert('<?php echo $msg?>');
</script> 
