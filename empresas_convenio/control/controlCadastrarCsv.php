<?php
header('Access-Control-Allow-Origin: *');
date_default_timezone_set("America/Sao_Paulo");

// Carrega WordPress (mesma ideia do simulador)
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');
global $wpdb;

$flag = 0;
$msg  = '';

// === Proteção simples (mantive como vocês já usam) ===
if (!isset($_POST['pwd']) || $_POST['pwd'] !== 'UJ*2020#') {
  $flag = 1;
  $msg = "Senha incorreta!";
}

if (empty($_FILES['arquivo']['tmp_name'])) {
  $flag = 1;
  $msg = "Arquivo não enviado.";
}

// ====== Salvar arquivo importado (mantém últimos 5) ======
$savedFile = '';
$tmpPath   = $_FILES['arquivo']['tmp_name'] ?? '';
$origName  = $_FILES['arquivo']['name'] ?? 'arquivo';
$ext       = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

// /themes/unijorge/empresas-convenio/importados
$importDir = dirname(__DIR__) . '/importados';

if ($flag === 0) {
  if (!is_dir($importDir)) {
    @mkdir($importDir, 0755, true);
    @file_put_contents($importDir . '/index.php', "<?php\n// silence\n");
    // Opcional (Apache): evita listagem
    @file_put_contents($importDir . '/.htaccess', "Options -Indexes\n");
  }

  // move para histórico
  if ($tmpPath && is_dir($importDir) && is_uploaded_file($tmpPath)) {
    $safeOrig = preg_replace('/[^A-Za-z0-9._-]/', '_', $origName);
    $stamp    = date('Ymd_His');

    $safeExt = in_array($ext, ['xlsx', 'csv'], true) ? $ext : 'dat';
    $dest = $importDir . '/' . $stamp . '__' . $safeOrig;

    if (!preg_match('/\.' . preg_quote($safeExt, '/') . '$/i', $dest)) {
      $dest .= '.' . $safeExt;
    }

    if (@move_uploaded_file($tmpPath, $dest)) {
      $savedFile = basename($dest);

      // daqui pra frente SEMPRE ler pelo arquivo salvo
      $tmpPath = $dest;

      // mantém só XLSX/CSV e só os 5 mais recentes
      $files = array_merge(
        glob($importDir . '/*.xlsx') ?: [],
        glob($importDir . '/*.csv') ?: []
      );

      if (count($files) > 5) {
        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
        $toDelete = array_slice($files, 5);
        foreach ($toDelete as $f) {
          @unlink($f);
        }
      }
    }
  }
}
// ====== /Salvar arquivo importado ======


function uj_norm_name($s)
{
  $s = trim((string)$s);
  $s = preg_replace('/\s+/u', ' ', $s);
  return $s;
}

/**
 * Lê a primeira planilha de um XLSX e retorna um array de nomes de empresas.
 * - Prioriza coluna com header "EMPRESAS" (case-insensitive)
 * - Se não achar header, tenta usar a coluna B
 * - Ignora linha de cabeçalho
 * - Remove vazios
 */
function uj_read_xlsx_empresas($xlsxPath)
{
  if (!class_exists('ZipArchive')) {
    throw new Exception('ZipArchive não disponível no PHP.');
  }

  $zip = new ZipArchive();
  if ($zip->open($xlsxPath) !== true) {
    throw new Exception('Não foi possível abrir o XLSX.');
  }

  // sharedStrings
  $sharedStrings = [];
  $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
  if ($sharedXml) {
    $sx = simplexml_load_string($sharedXml);
    if ($sx && isset($sx->si)) {
      foreach ($sx->si as $si) {
        if (isset($si->t)) {
          $sharedStrings[] = (string)$si->t;
        } else {
          $txt = '';
          if (isset($si->r)) {
            foreach ($si->r as $r) {
              $txt .= (string)$r->t;
            }
          }
          $sharedStrings[] = $txt;
        }
      }
    }
  }

  // sheet1 (primeira aba)
  $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
  if (!$sheetXml) {
    for ($i = 1; $i <= 5; $i++) {
      $try = $zip->getFromName("xl/worksheets/sheet{$i}.xml");
      if ($try) {
        $sheetXml = $try;
        break;
      }
    }
    if (!$sheetXml) {
      $zip->close();
      throw new Exception('Não encontrei worksheets (sheet1.xml).');
    }
  }

  $sheet = simplexml_load_string($sheetXml);

  // Helper: pega valor de célula
  $cellValue = function ($c) use ($sharedStrings) {
    $t = isset($c['t']) ? (string)$c['t'] : '';
    if ($t === 'inlineStr' && isset($c->is->t)) {
      return (string)$c->is->t;
    }
    if ($t === 's' && isset($c->v)) {
      $idx = (int)$c->v;
      return $sharedStrings[$idx] ?? '';
    }
    return isset($c->v) ? (string)$c->v : '';
  };

  // Monta matriz por linha/coluna (A,B,C...)
  $rows = [];
  if (!isset($sheet->sheetData->row)) {
    $zip->close();
    throw new Exception('Planilha sem sheetData/row.');
  }

  foreach ($sheet->sheetData->row as $row) {
    $line = [];
    if (isset($row->c)) {
      foreach ($row->c as $c) {
        $ref = (string)$c['r']; // ex: B2
        if (!$ref) continue;
        preg_match('/^([A-Z]+)/', $ref, $m);
        $col = $m[1] ?? '';
        if ($col === '') continue;
        $val = $cellValue($c);
        $line[$col] = $val;
      }
    }
    $rows[] = $line;
  }

  $zip->close();

  if (count($rows) === 0) return [];

  // Descobre qual coluna é "EMPRESAS"
  $headerRow = $rows[0];
  $empresaCol = null;

  foreach ($headerRow as $col => $val) {
    $v = mb_strtoupper(trim((string)$val));
    if ($v === 'EMPRESAS' || $v === 'EMPRESA') {
      $empresaCol = $col;
      break;
    }
  }

  // Se não achou header, assume coluna B
  if (!$empresaCol) {
    $empresaCol = 'B';
  }

  // Extrai nomes (pula header)
  $names = [];
  for ($i = 1; $i < count($rows); $i++) {
    $val = $rows[$i][$empresaCol] ?? '';
    $val = uj_norm_name($val);

    if ($val === '') continue;
    if (mb_strtoupper($val) === 'EMPRESAS' || mb_strtoupper($val) === 'EMPRESA') continue;

    $names[] = $val;
  }

  return $names;
}

/**
 * Lê CSV simples e retorna array de nomes (1 coluna ou QNT;EMPRESAS)
 */
function uj_read_csv_empresas($csvPath)
{
  $content = file_get_contents($csvPath);
  if ($content === false) return [];

  $content = preg_replace("/\r\n|\r/", "\n", $content);
  $lines = array_filter(array_map('trim', explode("\n", $content)));
  if (!$lines) return [];

  $firstLine = $lines[0];
  $delimiter = (substr_count($firstLine, ';') >= substr_count($firstLine, ',')) ? ';' : ',';

  $names = [];
  foreach ($lines as $idx => $line) {
    if ($idx === 0 && preg_match('/empresa|empresas|qnt/i', $line)) {
      continue; // header
    }
    $cols = str_getcsv($line, $delimiter);
    $name = (count($cols) >= 2) ? $cols[1] : ($cols[0] ?? '');
    $name = uj_norm_name($name);
    if ($name === '') continue;
    $names[] = $name;
  }
  return $names;
}


// ==== valida extensão ====
if ($flag === 0) {
  $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
  if (!in_array($ext, ['xlsx', 'csv'], true)) {
    $flag = 1;
    $msg = "Envie um arquivo .xlsx ou .csv";
  }
}

// ==== lê arquivo (sempre pelo $tmpPath que pode ser o salvo em /importados) ====
if ($flag === 0) {
  try {
    if ($ext === 'xlsx') {
      $names = uj_read_xlsx_empresas($tmpPath);
    } else {
      $names = uj_read_csv_empresas($tmpPath);
    }
  } catch (Exception $e) {
    $flag = 1;
    $msg = "Erro ao ler arquivo: " . $e->getMessage();
  }
}

// ==== normaliza / remove duplicados ====
if ($flag === 0) {
  $seen = [];
  $unique = [];
  $empty = 0;
  $duplicates = 0;

  foreach ($names as $n) {
    $n = uj_norm_name($n);
    if ($n === '') {
      $empty++;
      continue;
    }
    $key = mb_strtolower($n);
    if (isset($seen[$key])) {
      $duplicates++;
      continue;
    }
    $seen[$key] = true;
    $unique[] = $n;
  }

  if (empty($unique)) {
    $flag = 1;
    $msg = "Nenhuma empresa válida encontrada no arquivo.";
  } else {
    sort($unique, SORT_NATURAL | SORT_FLAG_CASE);

    $table = 'empresas_convenio';
    $backup_table = $table . '_backup_' . gmdate('Ymd_His');

    // Backup
    $wpdb->query("CREATE TABLE {$backup_table} AS SELECT * FROM {$table}");

    // Importação
    if (!empty($_POST['truncate_first'])) {
      $wpdb->query("TRUNCATE TABLE {$table}");
      $cod = 1;
    } else {
      // se não truncar, evita repetir cod_empresa
      $max = (int) $wpdb->get_var("SELECT MAX(cod_empresa) FROM {$table}");
      $cod = $max > 0 ? $max + 1 : 1;
    }

    $inserted = 0;

    foreach ($unique as $name) {
      $ok = $wpdb->insert(
        $table,
        ['Nome' => $name, 'cod_empresa' => $cod],
        ['%s', '%d']
      );
      if ($ok) {
        $inserted++;
        $cod++;
      }
    }

    $msg = "Importação OK. Inseridas: {$inserted} | Duplicadas no arquivo removidas: {$duplicates} | Vazias ignoradas: {$empty} | Backup: {$backup_table}";
    if ($savedFile) {
      $msg .= " | Arquivo salvo: {$savedFile}";
    }
  }
}

// ==== redirect final (UI/UX) ====
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$redirectUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/convenios/?tab=simulator';
?>
<script>
  alert(<?php echo json_encode($msg); ?>);
  window.location.href = <?php echo json_encode($redirectUrl); ?>;
</script>
