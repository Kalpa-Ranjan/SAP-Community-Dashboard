<?php
// One-time maintenance script: rewrites the "RAP & EML" indexed-term rows.
// Removed again right after use.
if (!isset($_GET['t']) || !hash_equals('66bfb0d3608562e1129c7de2', (string) $_GET['t'])) { http_response_code(404); exit; }
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$config = file_get_contents(dirname(__DIR__) . '/wp-config.php'); $cfg = array();
foreach (array('DB_NAME','DB_USER','DB_PASSWORD','DB_HOST') as $c) {
  preg_match('/define\(\s*[\'"]' . $c . '[\'"]\s*,\s*([\'"])((?:\\\\.|(?!\1).)*)\1\s*\)/s', $config, $m);
  $cfg[$c] = $m[1] === "'" ? strtr($m[2], array("\\'" => "'", '\\\\' => '\\')) : stripcslashes($m[2]);
}
$prefix = preg_match('/\$table_prefix\s*=\s*[\'"]([A-Za-z0-9_]+)[\'"]/', $config, $m) ? $m[1] : 'wp_';
$t = $prefix . 'abap_atlas';
$host = $cfg['DB_HOST']; $port = null; $sock = null;
if (strpos($host, ':') !== false) { list($host, $r) = explode(':', $host, 2); if (ctype_digit($r)) $port = (int) $r; else $sock = $r; }
$db = new mysqli($host, $cfg['DB_USER'], $cfg['DB_PASSWORD'], $cfg['DB_NAME'], $port, $sock); $db->set_charset('utf8mb4');
$g = 'RAP & EML'; $out = array();
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'schema';
if ($mode === 'schema') {
  $r = $db->query("SHOW CREATE TABLE $t"); $out['create'] = $r->fetch_row()[1];
  $r = $db->query("SELECT grp, is_example, COUNT(*) FROM $t WHERE grp='RAP & EML' GROUP BY grp, is_example"); $out['counts'] = $r->fetch_all();
  $r = $db->query("SELECT * FROM $t WHERE grp='RAP & EML' AND is_example=0 LIMIT 1"); $row = $r->fetch_assoc(); foreach ($row as $k => $v) $row[$k] = mb_substr((string) $v, 0, 300); $out['sample'] = $row;
  $r = $db->query("SELECT * FROM $t WHERE grp='RAP & EML' AND is_example=1 LIMIT 1"); $row = $r->fetch_assoc(); foreach ($row as $k => $v) $row[$k] = mb_substr((string) $v, 0, 300); $out['sample_ex'] = $row;
  $r = $db->query("SELECT COUNT(*) FROM $t"); $out['all'] = $r->fetch_row()[0];
} elseif ($mode === 'apply') {
  $rows = json_decode(file_get_contents(__DIR__ . '/rap-eml-rows.json'), true);
  if (!is_array($rows) || count($rows) < 50) { echo '{"error":"rows"}'; exit; }
  $bdir = dirname(__DIR__) . '/wp-content/abap-atlas-backup'; @mkdir($bdir, 0755, true);
  $r = $db->query("SELECT * FROM $t WHERE grp='RAP & EML' AND is_example=0"); $old = $r->fetch_all(MYSQLI_ASSOC);
  $bf = $bdir . '/rap-eml-terms-' . date('Ymd-His') . '.json';
  if (file_put_contents($bf, json_encode($old, JSON_UNESCAPED_UNICODE)) === false) { echo '{"error":"backup"}'; exit; }
  $db->begin_transaction();
  $db->query("DELETE FROM $t WHERE grp='RAP & EML' AND is_example=0"); $out['deleted'] = $db->affected_rows;
  $cols = array_keys($rows[0]); $n = 0;
  foreach ($rows as $row) {
    $vals = array(); foreach ($cols as $c) $vals[] = is_int($row[$c]) ? $row[$c] : "'" . $db->real_escape_string((string) $row[$c]) . "'";
    if (!$db->query("INSERT INTO $t (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")")) { $db->rollback(); echo json_encode(array('error' => $db->error)); exit; }
    $n++;
  }
  $db->commit(); $out['inserted'] = $n; $out['backup'] = basename($bf);
  $r = $db->query("SELECT is_example, COUNT(*) FROM $t WHERE grp='RAP & EML' GROUP BY is_example"); $out['counts'] = $r->fetch_all();
  $r = $db->query("SELECT COUNT(*) FROM $t"); $out['all'] = $r->fetch_row()[0];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
