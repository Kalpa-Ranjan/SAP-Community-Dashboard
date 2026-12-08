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
const ATLAS_DATA_VERSION = '2026-12-09';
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
define('SHORTINIT', true);
require dirname(__DIR__) . '/wp-load.php';

global $wpdb;
$table = $wpdb->prefix . 'abap_atlas';

$where = array('1=1');
$args  = array();
$words = preg_split('/\s+/u', str_replace('behaviour', 'behavior', mb_strtolower(trim($q), 'UTF-8')), -1, PREG_SPLIT_NO_EMPTY);
foreach (array_slice($words, 0, 12) as $w) {
    $where[] = 'search_text LIKE %s';
    $args[]  = '%' . $wpdb->esc_like($w) . '%';
}
if ($topic !== '') {
    $where[] = 'grp = %s';
    $args[]  = $topic;
}
if ($initial !== 'All') {
    $where[] = 'initial = %s';
    $args[]  = $initial;
}
$where_sql = implode(' AND ', $where);

$term = mb_strtoupper(trim($q), 'UTF-8');
$rank_sql = $term === ''
    ? ''
    : $wpdb->prepare('CASE WHEN BINARY name = %s THEN 0 WHEN name LIKE BINARY %s THEN 1 ELSE 2 END', $term, $wpdb->esc_like($term) . '%') . ', ';

// One pass over the matching rows gives both the total and the page order.
$ids_sql = "SELECT id FROM $table WHERE $where_sql ORDER BY {$rank_sql}is_example DESC, name, grp, id";
$ids = $wpdb->get_col($args ? $wpdb->prepare($ids_sql, $args) : $ids_sql);
if ($wpdb->last_error) {
    atlas_fail();
}

$total = count($ids);
$pages = (int) ceil($total / ATLAS_PAGE_SIZE);
$page_used = min($page, max(0, $pages - 1));
$slice = array_map('intval', array_slice($ids, $page_used * ATLAS_PAGE_SIZE, ATLAS_PAGE_SIZE));

$items = array();
if ($slice) {
    $rows = $wpdb->get_results("SELECT id, name, is_example, html FROM $table WHERE id IN (" . implode(',', $slice) . ')', OBJECT_K);
    if ($wpdb->last_error) {
        atlas_fail();
    }
    foreach ($slice as $id) {
        if (isset($rows[$id])) {
            $items[] = array('name' => $rows[$id]->name, 'example' => (bool) $rows[$id]->is_example, 'html' => $rows[$id]->html);
        }
    }
}

$all = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
if ($wpdb->last_error || $all === 0) {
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
