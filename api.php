<?php
/**
 * ABAP Keyword Atlas – read-only entry API.
 * Reads from the {prefix}abap_atlas table in the WordPress database.
 * Credentials come from wp-config.php; nothing secret lives in this repo.
 *
 * GET api.php?q=select&topic=Database%20access&initial=S&page=0
 *
 * Responses are cached as files in wp-content/cache/abap-atlas/. A cache hit
 * is served without loading WordPress or touching MySQL.
 * After re-importing the table, bump ATLAS_DATA_VERSION so old answers are ignored.
 */
const ATLAS_DATA_VERSION = '2026-12-16b';
const ATLAS_PAGE_SIZE = 18;
const ATLAS_CACHE_MAX_FILES = 20000;

$q       = isset($_GET['q']) ? mb_substr((string) $_GET['q'], 0, 200) : '';
$topic   = isset($_GET['topic']) ? mb_substr((string) $_GET['topic'], 0, 200) : '';
$initial = isset($_GET['initial']) ? (string) $_GET['initial'] : 'All';
$page    = isset($_GET['page']) ? max(0, min(10000, (int) $_GET['page'])) : 0;
if (!preg_match('/^[A-Z#]$/', $initial)) {
    $initial = 'All';
}

function atlas_send($json, $hit)
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600');
    header('X-Atlas-Cache: ' . ($hit ? 'HIT' : 'MISS'));
    echo $json;
    exit;
}

function atlas_fail()
{
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('Retry-After: 1');
    echo '{"error":"database"}';
    exit;
}

// ---- 1. Cache lookup (no WordPress, no database) -------------------------
$cache_root = dirname(__DIR__) . '/wp-content/cache/abap-atlas';
$searching  = trim($q) !== '';
$key  = hash('sha256', json_encode(array(ATLAS_DATA_VERSION, $q, $topic, $initial, $page)));
$dir  = $cache_root . '/' . ($searching ? 's/' . substr($key, 0, 2) : 'b');
$file = $dir . '/' . $key . '.json';

if (is_file($file)) {
    $json = @file_get_contents($file);
    if ($json !== false && $json !== '') {
        atlas_send($json, true);
    }
}

// ---- 2. Cache miss: query MySQL -------------------------------------------
// Connection details are read from wp-config.php (not stored in this repo).
// WordPress itself is not loaded, which keeps misses fast.
$config = @file_get_contents(dirname(__DIR__) . '/wp-config.php');
$cfg = array();
foreach (array('DB_NAME', 'DB_USER', 'DB_PASSWORD', 'DB_HOST') as $c) {
    if (!preg_match('/define\(\s*[\'"]' . $c . '[\'"]\s*,\s*([\'"])((?:\\\\.|(?!\1).)*)\1\s*\)/s', (string) $config, $m)) {
        atlas_fail();
    }
    $cfg[$c] = $m[1] === "'" ? strtr($m[2], array("\\'" => "'", '\\\\' => '\\')) : stripcslashes($m[2]);
}
$prefix = preg_match('/\$table_prefix\s*=\s*[\'"]([A-Za-z0-9_]+)[\'"]/', (string) $config, $m) ? $m[1] : 'wp_';
$table = $prefix . 'abap_atlas';

$host = $cfg['DB_HOST'];
$port = null;
$socket = null;
if (strpos($host, ':') !== false) {
    list($host, $rest) = explode(':', $host, 2);
    if (ctype_digit($rest)) {
        $port = (int) $rest;
    } else {
        $socket = $rest;
    }
}

mysqli_report(MYSQLI_REPORT_OFF);
$db = null;
for ($attempt = 0; $attempt < 4; $attempt++) {
    $db = mysqli_init();
    $db->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
    if (@$db->real_connect($host, $cfg['DB_USER'], $cfg['DB_PASSWORD'], $cfg['DB_NAME'], $port, $socket)) {
        break;
    }
    $db = null;
    usleep((150 + mt_rand(0, 150)) * ($attempt + 1) * 1000);
}
if (!$db) {
    atlas_fail();
}
$db->set_charset('utf8mb4');

function atlas_str($db, $s)
{
    return "'" . $db->real_escape_string($s) . "'";
}

$where = array('1=1');
$words = preg_split('/\s+/u', str_replace('behaviour', 'behavior', mb_strtolower(trim($q), 'UTF-8')), -1, PREG_SPLIT_NO_EMPTY);
foreach (array_slice($words, 0, 12) as $w) {
    $where[] = "search_text LIKE '%" . $db->real_escape_string(addcslashes($w, '_%\\')) . "%'";
}
if ($topic !== '') {
    $where[] = 'grp = ' . atlas_str($db, $topic);
}
if ($initial !== 'All') {
    $where[] = 'initial = ' . atlas_str($db, $initial);
}
$where_sql = implode(' AND ', $where);

$term = mb_strtoupper(trim($q), 'UTF-8');
$rank_sql = $term === ''
    ? ''
    : 'CASE WHEN BINARY name = ' . atlas_str($db, $term) . ' THEN 0'
      . " WHEN name LIKE BINARY '" . $db->real_escape_string(addcslashes($term, '_%\\')) . "%' THEN 1 ELSE 2 END, ";

// One pass over the matching rows gives both the total and the page order.
$res = $db->query("SELECT id FROM $table WHERE $where_sql ORDER BY {$rank_sql}is_example DESC, name, grp, id");
if (!$res) {
    atlas_fail();
}
$ids = array();
while ($r = $res->fetch_row()) {
    $ids[] = (int) $r[0];
}
$res->free();

$total = count($ids);
$pages = (int) ceil($total / ATLAS_PAGE_SIZE);
$page_used = min($page, max(0, $pages - 1));
$slice = array_slice($ids, $page_used * ATLAS_PAGE_SIZE, ATLAS_PAGE_SIZE);

$items = array();
if ($slice) {
    $res = $db->query("SELECT id, name, is_example, html FROM $table WHERE id IN (" . implode(',', $slice) . ')');
    if (!$res) {
        atlas_fail();
    }
    $rows = array();
    while ($r = $res->fetch_assoc()) {
        $rows[(int) $r['id']] = $r;
    }
    $res->free();
    foreach ($slice as $id) {
        if (isset($rows[$id])) {
            $items[] = array('name' => $rows[$id]['name'], 'example' => (bool) $rows[$id]['is_example'], 'html' => $rows[$id]['html']);
        }
    }
}

$res = $db->query("SELECT COUNT(*) FROM $table");
$all = $res ? (int) $res->fetch_row()[0] : 0;
$db->close();
if ($all === 0) {
    atlas_fail();
}

$json = json_encode(array(
    'total' => $total,
    'all'   => $all,
    'page'  => $page_used,
    'pages' => $pages,
    'items' => $items,
), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// ---- 3. Store the answer (atomic write; bounded size) ---------------------
if ($json !== false) {
    if ($searching && mt_rand(1, 200) === 1) {
        $count = 0;
        foreach (glob($cache_root . '/s/*', GLOB_ONLYDIR) ?: array() as $sub) {
            $count += count(glob($sub . '/*.json') ?: array());
        }
        if ($count > ATLAS_CACHE_MAX_FILES) {
            foreach (glob($cache_root . '/s/*/*.json') ?: array() as $old) {
                @unlink($old);
            }
        }
    }
    if (is_dir($dir) || @mkdir($dir, 0755, true)) {
        $tmp = $file . '.' . getmypid() . '.tmp';
        if (@file_put_contents($tmp, $json, LOCK_EX) !== false) {
            @rename($tmp, $file);
        }
    }
    atlas_send($json, false);
}
atlas_fail();
