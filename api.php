<?php
// CPI Groovy challenges from MySQL, served from a disk cache with ETag and long-lived browser caching.
const CPI_VERSION = '29feb73b93'; // change when the challenges in the database change
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
$m = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($m !== 'GET' && $m !== 'HEAD') { header('Allow: GET, HEAD'); http_response_code(405); exit; }
require __DIR__ . '/db.inc.php';
$dir = dirname(__DIR__) . '/wp-content/cache/cpi-groovy';
$file = $dir . '/problems-' . CPI_VERSION . '.json';
if (!is_file($file) || filemtime($file) < time() - 86400) {
  list($db, $t) = cpi_db();
  $rows = array();
  if ($db) {
    $r = $db->query("SELECT id, slug, title, category, difficulty, xp, tags, iflow_steps, entry_mode, summary, constraints_list, hints, starter_code, solution, explanation, complexity, tests FROM $t ORDER BY sort, id");
    if ($r) while ($q = $r->fetch_assoc()) {
      $p = array(
        'id' => (int) $q['id'], 'slug' => $q['slug'], 'title' => $q['title'], 'category' => $q['category'],
        'difficulty' => $q['difficulty'], 'xp' => (int) $q['xp'], 'tags' => json_decode($q['tags'], true) ?: array(),
      );
      if ($q['entry_mode'] !== null && $q['entry_mode'] !== '') $p['entryMode'] = $q['entry_mode'];
      $p['iflowSteps'] = json_decode($q['iflow_steps'], true) ?: array();
      $p['summary'] = $q['summary'];
      $p['constraints'] = json_decode($q['constraints_list'], true) ?: array();
      $p['hints'] = json_decode($q['hints'], true) ?: array();
      $p['starterCode'] = $q['starter_code'];
      $p['solution'] = $q['solution'];
      $p['explanation'] = $q['explanation'];
      $p['complexity'] = $q['complexity'];
      $p['tests'] = json_decode($q['tests']) ?: array(); // objects stay objects ({} must not become [])
      $rows[] = $p;
    }
  }
  if ($rows) {
    $body = json_encode(array('v' => CPI_VERSION, 'count' => count($rows), 'problems' => $rows), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $tmp = $file . '.' . getmypid();
    if (@file_put_contents($tmp, $body) !== false) { @rename($tmp, $file); @file_put_contents($file . '.gz', gzencode($body, 9)); }
  } elseif (!is_file($file)) {
    http_response_code(503); header('Content-Type: application/json'); header('Cache-Control: no-store');
    echo '{"error":"unavailable"}'; exit;
  }
}
$etag = '"' . CPI_VERSION . '-' . filemtime($file) . '"';
header('Content-Type: application/json; charset=utf-8');
header('Vary: Accept-Encoding');
header('ETag: ' . $etag);
header(isset($_GET['v']) && $_GET['v'] === CPI_VERSION ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=300, stale-while-revalidate=86400');
if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) { http_response_code(304); exit; }
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false && is_file($file . '.gz')) {
  header('Content-Encoding: gzip'); header('Content-Length: ' . filesize($file . '.gz')); readfile($file . '.gz'); exit;
}
header('Content-Length: ' . filesize($file)); readfile($file);
