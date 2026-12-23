<?php
// SAP CAPM Workbench challenges from MySQL, served from a disk cache with ETag and long-lived browser caching.
const CAPM_VERSION = '96cd79e0ef'; // change when the challenges in the database change
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
$m = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($m !== 'GET' && $m !== 'HEAD') { header('Allow: GET, HEAD'); http_response_code(405); exit; }
require __DIR__ . '/db.inc.php';
$dir = dirname(__DIR__) . '/wp-content/cache/capm';
$file = $dir . '/problems-' . CAPM_VERSION . '.json';
if (!is_file($file) || filemtime($file) < time() - 86400) {
  list($db, $t) = capm_db();
  $rows = array();
  if ($db) {
    $r = $db->query("SELECT id, slug, title, category, difficulty, layer, file, tags, pipeline, entities, summary, constraints_list, hints, starter_code, solution, explanation, complexity, tests, cap_topic, e2e, sub_module, process, sub_process, why_capm, task, java FROM $t ORDER BY sort, id");
    $arr = function ($s) { $v = json_decode($s, true); return is_array($v) ? $v : array(); };
    if ($r) while ($q = $r->fetch_assoc()) {
      $rows[] = array(
        'id' => (int) $q['id'], 'slug' => $q['slug'], 'title' => $q['title'], 'category' => $q['category'],
        'difficulty' => $q['difficulty'], 'layer' => $q['layer'], 'file' => $q['file'],
        'tags' => $arr($q['tags']), 'pipeline' => $arr($q['pipeline']), 'entities' => $arr($q['entities']),
        'summary' => $q['summary'], 'constraints' => $arr($q['constraints_list']), 'hints' => $arr($q['hints']),
        'starterCode' => $q['starter_code'], 'solution' => $q['solution'], 'explanation' => $q['explanation'],
        'complexity' => $q['complexity'],
        'tests' => json_decode($q['tests']) ?: array(), // objects stay objects ({} must not become [])
        'capTopic' => $q['cap_topic'], 'e2e' => $q['e2e'], 'subModule' => $q['sub_module'], 'process' => $q['process'],
        'subProcess' => $q['sub_process'], 'whyCapm' => $q['why_capm'], 'task' => $q['task'],
        'java' => json_decode($q['java']) ?: new stdClass(),
      );
    }
  }
  if ($rows) {
    $body = json_encode(array('v' => CAPM_VERSION, 'count' => count($rows), 'problems' => $rows), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $tmp = $file . '.' . getmypid();
    if (@file_put_contents($tmp, $body) !== false) { @rename($tmp, $file); @file_put_contents($file . '.gz', gzencode($body, 9)); }
  } elseif (!is_file($file)) {
    http_response_code(503); header('Content-Type: application/json'); header('Cache-Control: no-store');
    echo '{"error":"unavailable"}'; exit;
  }
}
$etag = '"' . CAPM_VERSION . '-' . filemtime($file) . '"';
header('Content-Type: application/json; charset=utf-8');
header('Vary: Accept-Encoding');
header('ETag: ' . $etag);
header(isset($_GET['v']) && $_GET['v'] === CAPM_VERSION ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=300, stale-while-revalidate=86400');
if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) { http_response_code(304); exit; }
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false && is_file($file . '.gz')) {
  header('Content-Encoding: gzip'); header('Content-Length: ' . filesize($file . '.gz')); readfile($file . '.gz'); exit;
}
header('Content-Length: ' . filesize($file)); readfile($file);
