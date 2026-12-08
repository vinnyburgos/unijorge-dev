<?php
  require_once 'init.php';
  require_once 'encoding.php';
  use \ForceUTF8\Encoding;

  global $wpdb;

  $csv = $_FILES['csv'];
  $ext = explode(".", $csv['name']);
  $ext = end($ext);

  if($ext != "csv"){
    echo "Favor cadastrar um arquivo com extensão CSV";
    echo "<br /><br /><a href='lyceum.php'>Voltar</a>";
    die;
  }

  if (!file_exists('csvlyceum')) {
    mkdir('csvlyceum', 0777, true);
}

  $nomecsv = "cargalyceum" . date("YmdHis"). "." . $ext;

  $uploadfile = 'csvlyceum/' . basename($nomecsv);

  if(copy($csv["tmp_name"],$uploadfile)){

    chmod($uploadfile, 0777);

    $wpdb->query('TRUNCATE TABLE wp_uj_lyceum');

    $row = 0;

    if (($handle = fopen($uploadfile, "r")) !== FALSE) {
      while (($data = fgetcsv($handle, 3000, ";")) !== FALSE) {
        if ($row > 0){
          $wpdb->insert('wp_uj_lyceum', array(
            'tipo_ingresso_codigo' => Encoding::toUTF8($data[0]),
            'tipo_ingresso_descricao' => Encoding::toUTF8($data[1]),
            'modalidade_codigo' => Encoding::toUTF8($data[2]), 
            'modalidade_descicao' => Encoding::toUTF8($data[3]), 
            'campus_codigo' => Encoding::toUTF8($data[4]), 
            'campus_descricao' => Encoding::toUTF8($data[5]), 
            'curso_codigo' => Encoding::toUTF8($data[6]), 
            'curso_descricao' => Encoding::toUTF8($data[7]), 
            'turno_codigo' => Encoding::toUTF8($data[8]),
            'turno_descricao' => Encoding::toUTF8($data[9]),
            'oferta_de_curso' => Encoding::toUTF8($data[10])
          ));
        }
        $row++;
      }
      fclose($handle);
    }

    echo $row . " registros processados!";
    echo "<br /><br /><a href='lyceum.php'>Voltar</a>";
    die;
  }
  
?>

