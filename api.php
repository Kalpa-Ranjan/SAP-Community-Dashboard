<?php
// SAP Blueprint Quest content from MySQL (catalog from the Business Processes tables, missions and arcade
// content from the sap_bq_ tables), served from a disk cache with ETag and long-lived browser caching.
const BQ_VERSION = '60780f46dc'; // change when the content in the database changes
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
$m = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($m !== 'GET' && $m !== 'HEAD') { header('Allow: GET, HEAD'); http_response_code(405); exit; }
require __DIR__ . '/db.inc.php';
$dir = dirname(__DIR__) . '/wp-content/cache/sap-bq';
$file = $dir . '/content-' . BQ_VERSION . '.json';
if (!is_file($file) || filemtime($file) < time() - 86400) {
  list($db, $p) = bq_db();
  $out = null;
  if ($db) {
    $cat = array(); $missions = array(); $byCode = array(); $drops = array(); $flows = array(); $good = array(); $bad = array();
    $r = $db->query("SELECT id, domain, module_code, module_name, sub_module, business_process, sub_process, e2e, notes FROM {$p}sap_bp_processes ORDER BY id");
    if ($r) while ($q = $r->fetch_assoc()) $cat[] = array('id' => (int) $q['id'], 'd' => $q['domain'], 'm' => $q['module_code'], 'mn' => $q['module_name'],
      'sm' => $q['sub_module'], 'bp' => $q['business_process'], 'sp' => $q['sub_process'], 'e' => $q['e2e'], 'n' => $q['notes']);
    $r = $db->query("SELECT code, client, industry, color, icon, title, requirement, clues, e2e_name, e2e_sub, e2e_why, bonus_q, bonus_opts, bonus_answer, bonus_why FROM {$p}sap_bq_missions ORDER BY sort_order");
    if ($r) while ($q = $r->fetch_assoc()) {
      $byCode[$q['code']] = count($missions);
      $missions[] = array('id' => $q['code'], 'client' => $q['client'], 'industry' => $q['industry'], 'col' => $q['color'], 'icon' => $q['icon'],
        'title' => $q['title'], 'req' => $q['requirement'], 'clues' => json_decode($q['clues'], true), 'e2eName' => $q['e2e_name'],
        'e2eSub' => $q['e2e_sub'], 'e2eWhy' => $q['e2e_why'], 'steps' => array(),
        'bonus' => array('q' => $q['bonus_q'], 'opts' => json_decode($q['bonus_opts'], true), 'a' => (int) $q['bonus_answer'], 'why' => $q['bonus_why']));
    }
    $r = $db->query("SELECT mission_code, ask, answer, module, doc, why, wrongs FROM {$p}sap_bq_steps ORDER BY mission_code, step_no");
    if ($r) while ($q = $r->fetch_assoc()) if (isset($byCode[$q['mission_code']])) $missions[$byCode[$q['mission_code']]]['steps'][] = array(
      'ask' => $q['ask'], 'ans' => $q['answer'], 'mod' => $q['module'], 'doc' => $q['doc'], 'why' => $q['why'], 'wrongs' => json_decode($q['wrongs'], true));
    $r = $db->query("SELECT kind, label, value FROM {$p}sap_bq_arcade ORDER BY kind, sort_order");
    if ($r) while ($q = $r->fetch_assoc()) {
      if ($q['kind'] === 'drop') $drops[] = array('txt' => $q['label'], 'ans' => $q['value']);
      elseif ($q['kind'] === 'flow') { $v = json_decode($q['value'], true); $flows[] = array('name' => $q['label'], 'client' => $v['client'], 'steps' => $v['steps']); }
      elseif ($q['kind'] === 'good') $good[] = $q['label'];
      elseif ($q['kind'] === 'bad') $bad[] = $q['label'];
    }
    $complete = $cat && $missions && $drops && $flows && $good && $bad;
    foreach ($missions as $mi) if (count($mi['steps']) !== 6) $complete = false;
    if ($complete) $out = array('v' => BQ_VERSION, 'catalog' => $cat, 'missions' => $missions, 'drops' => $drops, 'flows' => $flows, 'good' => $good, 'bad' => $bad);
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
$etag = '"' . BQ_VERSION . '-' . filemtime($file) . '"';
header('Content-Type: application/json; charset=utf-8');
header('Vary: Accept-Encoding');
header('ETag: ' . $etag);
header(isset($_GET['v']) && $_GET['v'] === BQ_VERSION ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=300, stale-while-revalidate=86400');
if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) { http_response_code(304); exit; }
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false && is_file($file . '.gz')) {
  header('Content-Encoding: gzip'); header('Content-Length: ' . filesize($file . '.gz')); readfile($file . '.gz'); exit;
}
header('Content-Length: ' . filesize($file)); readfile($file);
