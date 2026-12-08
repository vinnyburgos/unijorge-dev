<?php

header('Content-type: text/html; charset=utf-8', true);
header('Access-Control-Allow-Origin: *');

// Se necessário carregar o ambiente do WordPress, certifique-se de que o wp-load.php está acessível, 
// ou mantenha o include se o seu arquivo já rodar dentro do ecossistema do WP.
include '../persistence/conexao.php'; // Se o seu conexao.php inicializar o WordPress/wpdb

$modal  = isset($_GET['modal']) ? $_GET['modal'] : '';
$campus = isset($_GET['campus']) ? $_GET['campus'] : '';
$turno  = isset($_GET['turno']) ? $_GET['turno'] : '';
$curso  = isset($_REQUEST['curso']) ? $_REQUEST['curso'] : '';

// Garante que a variável global $wpdb existe
global $wpdb;

if (isset($wpdb)) {
    // Prepara a consulta usando o padrão do WordPress
    $statement = $wpdb->prepare(
        "SELECT texto_cupom, nome_cupom, valor_cupom 
         FROM descontosimulador 
         WHERE modal = %s AND campus = %s AND turno = %s AND idsistema = %s",
        array($modal, $campus, $turno, $curso)
    );
    
    $row = $wpdb->get_row($statement, ARRAY_A);

    if ($row) {
        $texto = trim($row['texto_cupom'] ?? '');
        $nome  = trim($row['nome_cupom'] ?? '');
        $valor = trim($row['valor_cupom'] ?? '');

        if ($texto !== '') {
            // Formata o nome e o valor com elementos de classe para estilização via CSS
            $nomeHtml  = '<span class="cupom-nome">' . $nome . '</span>';
            $valorHtml = '<span class="cupom-valor">' . $valor . '</span>';

            $texto = str_replace('[nomecupom]', $nomeHtml, $texto);
            $texto = str_replace('[valorcupom]', $valorHtml, $texto);

            // Retorna o texto formatado
            echo '<div id="cupom-box"><h4 style="margin-top: -28px;"><img src="https://wwwdev.unijorge.edu.br/wp-content/themes/unijorge/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4><h2 style="background-color: #ffe5c5;color: #000;font-size: 20px;"><span class="so-hoje">SÓ HOJE</span><br>' . $texto . '</h2></div><style>.so-hoje{font-size:25pt!important;font-weight: 700;}.cupom-nome{font-weight: 700;font-size: 18pt!important;border: 2px dashed;padding: 3px 7px;margin:2px;border-radius: 25px;}.cupom-valor{font-size: 20pt!important;font-weight: 700;line-height: 200%!important;}</style>';
        }
    }
}
?>