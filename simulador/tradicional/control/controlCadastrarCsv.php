<?php
// # Informa qual o conjunto de caracteres será usado.
header('Access-Control-Allow-Origin: *');

// Define a hora do servidor
date_default_timezone_set("America/Sao_Paulo");

include '../persistence/conexao.php';

$flag = 0;
$msg = "";

if (!isset($_FILES['csv']) || $_FILES['csv']['error'] != 0) {
    $flag = 1;
    $msg = "Nenhum arquivo enviado ou erro no upload.";
} else {
    $csv = $_FILES['csv'];
    $ext = strtolower(pathinfo($csv['name'], PATHINFO_EXTENSION));

    if ($ext != "csv") {
        $flag = 1;
        $msg = "Favor cadastrar um arquivo com extensão CSV";
    }

    if (!isset($_POST['pwd']) || $_POST['pwd'] != "UJ*2020#") {
        $flag = 1;
        $msg = "Senha Incorreta!";
    }
}

if ($flag == 0) {
    $nomecsv = "csvsimulador" . date("dmY") . "." . $ext;
    $uploaddir = '../base/';
    $uploadfile = $uploaddir . basename($nomecsv);

    if (move_uploaded_file($csv["tmp_name"], $uploadfile)) {
        chmod($uploadfile, 0777);
          
        // DELETANDO LINHAS EXISTENTES NA TABELA
        $sql_delete = 'DELETE FROM descontosimulador WHERE id >= 1';
        $wpdb->query($sql_delete);
          
        // LENDO O ARQUIVO CSV CORRETAMENTE COM fgetcsv
        if (($arquivo = fopen($uploadfile, 'r')) !== FALSE) {
            
            while (($dados = fgetcsv($arquivo, 10000, ';')) !== FALSE) {
                // Remove espaços em branco dos dados
                $dados = array_map('trim', $dados);
                
                // Verifica se a linha não está vazia e possui o primeiro índice preenchido
                if (!empty($dados[0])) {
                    $curso         = utf8_encode($dados[2] ?? '');
                    $textoCupom    = utf8_encode($dados[25] ?? '');
                    
                    // Tratamento seguro para campos que não podem ser nulos no banco
                    $carta         = $dados[14] ?? '';
                    $valorcarta    = $dados[15] ?? '';
                    
                    // Montagem correta dos campos conforme a sua tabela MySQL
                    $sql_insert = $wpdb->prepare(
                        "INSERT INTO descontosimulador 
                        (tipo, tipoOp, curso, modal, campus, turno, agendado, valoragendado, transferencia, valortransferencia, portador, valorportador, enem, valorenem, b2b, valorb2b, idsistema, carta, valorcarta, forma_ingresso, total_parcelas, ri, valorreingresso, texto_cupom, nome_cupom, valor_cupom) 
                        VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                        $dados[0] ?? '', 
                        $dados[1] ?? '', 
                        $curso, 
                        $dados[3] ?? '', 
                        $dados[4] ?? '', 
                        $dados[5] ?? '', 
                        $dados[6] ?? '', 
                        $dados[7] ?? '', 
                        $dados[8] ?? '', 
                        $dados[9] ?? '', 
                        $dados[10] ?? '', 
                        $dados[11] ?? '', 
                        $dados[12] ?? '', 
                        $dados[13] ?? '', 
                        $dados[16] ?? '', 
                        $dados[17] ?? '', 
                        $dados[18] ?? '', 
                        $carta, 
                        $valorcarta, 
                        $dados[22] ?? '', 
                        (isset($dados[20]) ? $dados[20] : '') . "#" . (isset($dados[21]) ? $dados[21] : ''), 
                        $dados[23] ?? '', 
                        $dados[24] ?? '', 
                        $textoCupom, 
                        $dados[26] ?? '', 
                        $dados[27] ?? ''
                    );

                    if ($wpdb->query($sql_insert) !== FALSE) {
                        $msg = "Cadastrado na base de dados com sucesso";
                    } else {
                        $msg = "Erro ao cadastrar na base";
                    }
                }
            }
            fclose($arquivo);
        } else {
            $msg = "Erro ao abrir o arquivo CSV.";
        }
          
    } else {
        $msg = "Erro ao gravar o arquivo no servidor.";
    }
}
?>

<script type="text/javascript">
alert('<?php echo addslashes($msg); ?>');
</script>