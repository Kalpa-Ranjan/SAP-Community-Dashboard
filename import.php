<?php
// One-time import of the RAP Lab challenges into MySQL. Removed right after use.
if (!isset($_GET['t']) || !hash_equals('eb9c8b6cc35e10e48fe17c14', (string) $_GET['t'])) { http_response_code(404); exit; }
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
require __DIR__ . '/db.inc.php';
list($db, $t) = lab_db(); if (!$db) { echo '{"error":"db"}'; exit; }
$ok = $db->query("CREATE TABLE IF NOT EXISTS $t (
  id INT UNSIGNED NOT NULL, sort INT UNSIGNED NOT NULL, cat VARCHAR(32) NOT NULL, diff VARCHAR(16) NOT NULL, lang VARCHAR(40) NOT NULL,
  title VARCHAR(255) NOT NULL, prompt TEXT NOT NULL, hint TEXT NOT NULL, tpl MEDIUMTEXT NOT NULL, sol MEDIUMTEXT NOT NULL,
  rules MEDIUMTEXT NOT NULL, forbid MEDIUMTEXT NOT NULL, updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY cat (cat), KEY sort (sort)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci");
if (!$ok) { echo json_encode(array('error' => $db->error)); exit; }
$r = $db->query("SELECT COUNT(*) FROM $t"); $existing = (int) $r->fetch_row()[0];
$data = json_decode(file_get_contents(__DIR__ . '/questions.json'), true);
if (isset($_GET['dry'])) { echo json_encode(array('dry' => true, 'existing' => $existing, 'file' => count($data))); exit; }
if ($existing > 0) { echo json_encode(array('error' => 'table not empty', 'existing' => $existing)); exit; }
$st = $db->prepare("INSERT INTO $t (id, sort, cat, diff, lang, title, prompt, hint, tpl, sol, rules, forbid) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
$db->begin_transaction(); $n = 0;
foreach ($data as $i => $q) {
  $rules = json_encode($q[9], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); $forbid = json_encode($q[10], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  $id = (int) $q[0]; $sort = $i + 1;
  $st->bind_param('iissssssssss', $id, $sort, $q[1], $q[2], $q[3], $q[4], $q[5], $q[6], $q[7], $q[8], $rules, $forbid);
  if (!$st->execute()) { $db->rollback(); echo json_encode(array('error' => $st->error, 'at' => $id)); exit; }
  $n++;
}
$db->commit();
$r = $db->query("SELECT COUNT(*), MIN(id), MAX(id) FROM $t");
echo json_encode(array('inserted' => $n, 'table' => $r->fetch_row()));
