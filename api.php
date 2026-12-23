<?php
// SAP ABAP Workbench challenges from MySQL, served from a disk cache with ETag and long-lived browser caching.
const ABAP_VERSION = '69936f08c2'; // change when the challenges in the database change
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
$m = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($m !== 'GET' && $m !== 'HEAD') { header('Allow: GET, HEAD'); http_response_code(405); exit; }
require __DIR__ . '/db.inc.php';
$dir = dirname(__DIR__) . '/wp-content/cache/abap-workbench';
$file = $dir . '/questions-' . ABAP_VERSION . '.json';
if (!is_file($file) || filemtime($file) < time() - 86400) {
  list($db, $t) = abap_db();
  $rows = array();
  if ($db) {
    $r = $db->query("SELECT id, cat, diff, lang, title, prompt, hint, tpl, sol, rules, forbid FROM $t ORDER BY sort, id");
    $arr = function ($s) { $v = json_decode($s, true); return is_array($v) ? $v : array(); };
    if ($r) while ($q = $r->fetch_assoc()) {
      $rows[] = array('id' => (int) $q['id'], 'cat' => $q['cat'], 'diff' => $q['diff'], 'lang' => $q['lang'], 'title' => $q['title'],
        'prompt' => $q['prompt'], 'hint' => $q['hint'], 'tpl' => $q['tpl'], 'sol' => $q['sol'],
        'rules' => $arr($q['rules']), 'forbid' => $arr($q['forbid']));
    }
  }
  if ($rows) {
    $body = json_encode(array('v' => ABAP_VERSION, 'count' => count($rows), 'questions' => $rows), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $tmp = $file . '.' . getmypid();
    if (@file_put_contents($tmp, $body) !== false) { @rename($tmp, $file); @file_put_contents($file . '.gz', gzencode($body, 9)); }
  } elseif (!is_file($file)) {
    http_response_code(503); header('Content-Type: application/json'); header('Cache-Control: no-store');
    echo '{"error":"unavailable"}'; exit;
  }
}
$etag = '"' . ABAP_VERSION . '-' . filemtime($file) . '"';
header('Content-Type: application/json; charset=utf-8');
header('Vary: Accept-Encoding');
header('ETag: ' . $etag);
header(isset($_GET['v']) && $_GET['v'] === ABAP_VERSION ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=300, stale-while-revalidate=86400');
if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) { http_response_code(304); exit; }
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false && is_file($file . '.gz')) {
  header('Content-Encoding: gzip'); header('Content-Length: ' . filesize($file . '.gz')); readfile($file . '.gz'); exit;
}
header('Content-Length: ' . filesize($file)); readfile($file);
