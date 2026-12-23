<?php
// SAP Business Processes Catalog from MySQL, served from a disk cache with ETag and long-lived browser caching.
const BP_VERSION = '045f4b0587'; // change when the catalog in the database changes
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
$m = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($m !== 'GET' && $m !== 'HEAD') { header('Allow: GET, HEAD'); http_response_code(405); exit; }
require __DIR__ . '/db.inc.php';
$dir = dirname(__DIR__) . '/wp-content/cache/sap-bp';
$file = $dir . '/catalog-' . BP_VERSION . '.json';
if (!is_file($file) || filemtime($file) < time() - 86400) {
  list($db, $p) = bp_db();
  $out = null;
  if ($db) {
    $mods = array(); $procs = array(); $e2e = array();
    $r = $db->query("SELECT sort_order, code, name, domain FROM {$p}modules ORDER BY sort_order");
    if ($r) while ($q = $r->fetch_assoc()) $mods[] = array('order' => (int) $q['sort_order'], 'code' => $q['code'], 'name' => $q['name'], 'domain' => $q['domain']);
    $r = $db->query("SELECT id, domain, module_code, module_name, sub_module, business_process, sub_process, e2e, notes FROM {$p}processes ORDER BY id");
    if ($r) while ($q = $r->fetch_assoc()) $procs[] = array('id' => (int) $q['id'], 'domain' => $q['domain'], 'moduleCode' => $q['module_code'],
      'moduleName' => $q['module_name'], 'subModule' => $q['sub_module'], 'businessProcess' => $q['business_process'],
      'subProcess' => $q['sub_process'], 'e2e' => $q['e2e'], 'notes' => $q['notes']);
    $r = $db->query("SELECT id, name, code, modules_flow, steps, docs FROM {$p}e2e ORDER BY id");
    if ($r) while ($q = $r->fetch_assoc()) $e2e[] = array('id' => (int) $q['id'], 'name' => $q['name'], 'code' => $q['code'],
      'modulesFlow' => $q['modules_flow'], 'steps' => $q['steps'], 'docs' => $q['docs']);
    if ($mods && $procs && $e2e) $out = array('v' => BP_VERSION, 'title' => 'SAP Business Processes Catalog',
      'subtitle' => 'Comprehensive reference of SAP S/4HANA / ECC & Cloud modules, business processes, sub-processes, and E2E scenarios',
      'modules' => $mods, 'processes' => $procs, 'e2e' => $e2e);
  }
  if ($out) {
    $body = json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $tmp = $file . '.' . getmypid();
    if (@file_put_contents($tmp, $body) !== false) { @rename($tmp, $file); @file_put_contents($file . '.gz', gzencode($body, 9)); }
  } elseif (!is_file($file)) {
    http_response_code(503); header('Content-Type: application/json'); header('Cache-Control: no-store');
    echo '{"error":"unavailable"}'; exit;
  }
}
$etag = '"' . BP_VERSION . '-' . filemtime($file) . '"';
header('Content-Type: application/json; charset=utf-8');
header('Vary: Accept-Encoding');
header('ETag: ' . $etag);
header(isset($_GET['v']) && $_GET['v'] === BP_VERSION ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=300, stale-while-revalidate=86400');
if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) { http_response_code(304); exit; }
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false && is_file($file . '.gz')) {
  header('Content-Encoding: gzip'); header('Content-Length: ' . filesize($file . '.gz')); readfile($file . '.gz'); exit;
}
header('Content-Length: ' . filesize($file)); readfile($file);
