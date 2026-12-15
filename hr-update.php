<?php
// One-time maintenance script: rewrites the "RAP & EML" indexed-term rows.
// Removed again right after use.
if (!isset($_GET['t']) || !hash_equals('a02b3a340df28438900bce0c', (string) $_GET['t'])) { http_response_code(404); exit; }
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
$out = array();
$data = json_decode(file_get_contents(__DIR__ . '/hr-rows.json'), true);
if (!is_array($data) || count($data['hr']) !== 34 || count($data['new']) < 10) { echo '{"error":"rows"}'; exit; }
$G = 'Everyday HR function modules & classes';
$r = $db->query("SELECT * FROM $t WHERE grp='Extensions & HR' AND is_example=0 ORDER BY name, grp, id"); $old = $r->fetch_all(MYSQLI_ASSOC);
if (count($old) !== 34) { echo json_encode(array('error' => 'count', 'found' => count($old))); exit; }
foreach ($old as $i => $o) { if ($o['name'] !== $data['hr'][$i]['name']) { echo json_encode(array('error' => 'order', 'at' => $i, 'db' => $o['name'], 'file' => $data['hr'][$i]['name'])); exit; } }
$r = $db->query("SELECT COUNT(*) FROM $t WHERE grp='" . $db->real_escape_string($G) . "'"); $existing = (int) $r->fetch_row()[0];
$bdir = dirname(__DIR__) . '/wp-content/abap-atlas-backup'; if (!is_dir($bdir)) mkdir($bdir, 0755, true);
$bf = $bdir . '/extensions-hr-terms-' . date('Ymd-His') . '.json';
if (file_put_contents($bf, json_encode($old, JSON_UNESCAPED_UNICODE)) === false) { echo '{"error":"backup"}'; exit; }
if (isset($_GET['dry'])) { echo json_encode(array('dry' => true, 'matched' => 34, 'new_group_rows_now' => $existing, 'backup' => basename($bf))); exit; }
$db->begin_transaction(); $n = 0;
foreach ($old as $i => $o) {
  if (!$db->query("UPDATE $t SET html='" . $db->real_escape_string($data['hr'][$i]['html']) . "', search_text='" . $db->real_escape_string($data['hr'][$i]['search_text']) . "' WHERE id=" . (int) $o['id'])) { $db->rollback(); echo json_encode(array('error' => $db->error)); exit; }
  $n++;
}
$ins = 0;
if ($existing === 0) {
  $r = $db->query("SELECT MAX(id) FROM $t"); $id = (int) $r->fetch_row()[0];
  foreach ($data['new'] as $row) {
    $id++;
    $sql = "INSERT INTO $t (id, name, grp, initial, is_example, search_text, html) VALUES ($id, '" . $db->real_escape_string($row['name']) . "', '" . $db->real_escape_string($G) . "', '" . $db->real_escape_string($row['initial']) . "', 1, '" . $db->real_escape_string($row['search_text']) . "', '" . $db->real_escape_string($row['html']) . "')";
    if (!$db->query($sql)) { $db->rollback(); echo json_encode(array('error' => $db->error)); exit; }
    $ins++;
  }
}
$db->commit();
$r = $db->query("SELECT COUNT(*) FROM $t"); 
echo json_encode(array('updated' => $n, 'inserted' => $ins, 'all' => (int) $r->fetch_row()[0], 'backup' => basename($bf)));
