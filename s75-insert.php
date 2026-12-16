<?php
// One-time maintenance script: rewrites the "RAP & EML" indexed-term rows.
// Removed again right after use.
if (!isset($_GET['t']) || !hash_equals('5903f46b8e6ee4549ce1e045', (string) $_GET['t'])) { http_response_code(404); exit; }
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
$G = 'ABAP 7.5 syntax';
$rows = json_decode(file_get_contents(__DIR__ . '/s75-rows.json'), true);
if (!is_array($rows) || count($rows) < 20) { echo '{"error":"rows"}'; exit; }
$r = $db->query("SELECT COUNT(*) FROM $t WHERE grp='" . $db->real_escape_string($G) . "'"); $existing = (int) $r->fetch_row()[0];
if (isset($_GET['dry'])) { echo json_encode(array('dry' => true, 'rows' => count($rows), 'existing' => $existing)); exit; }
if ($existing > 0) { echo json_encode(array('error' => 'group exists', 'existing' => $existing)); exit; }
$db->begin_transaction();
$r = $db->query("SELECT MAX(id) FROM $t"); $id = (int) $r->fetch_row()[0]; $n = 0;
foreach ($rows as $row) {
  $id++;
  $sql = "INSERT INTO $t (id, name, grp, initial, is_example, search_text, html) VALUES ($id, '" . $db->real_escape_string($row['name']) . "', '" . $db->real_escape_string($G) . "', '" . $db->real_escape_string($row['initial']) . "', 1, '" . $db->real_escape_string($row['search_text']) . "', '" . $db->real_escape_string($row['html']) . "')";
  if (!$db->query($sql)) { $db->rollback(); echo json_encode(array('error' => $db->error)); exit; }
  $n++;
}
$db->commit();
$r = $db->query("SELECT COUNT(*) FROM $t");
echo json_encode(array('inserted' => $n, 'all' => (int) $r->fetch_row()[0]));
