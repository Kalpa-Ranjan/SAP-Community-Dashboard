<?php
/**
 * ABAP Keyword Atlas – read-only entry API.
 * Reads from the {prefix}abap_atlas table in the WordPress database.
 * Credentials come from wp-config.php; nothing secret lives in this repo.
 *
 * GET api.php?q=select&topic=Database%20access&initial=S&page=0
 */
define('SHORTINIT', true);
require dirname(__DIR__) . '/wp-load.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

global $wpdb;
$table = $wpdb->prefix . 'abap_atlas';
$page_size = 18;

$q       = isset($_GET['q']) ? (string) $_GET['q'] : '';
$topic   = isset($_GET['topic']) ? (string) $_GET['topic'] : '';
$initial = isset($_GET['initial']) ? (string) $_GET['initial'] : 'All';
$page    = isset($_GET['page']) ? max(0, (int) $_GET['page']) : 0;

$q = mb_substr($q, 0, 200);
$topic = mb_substr($topic, 0, 200);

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
if ($initial !== 'All' && preg_match('/^[A-Z#]$/', $initial)) {
    $where[] = 'initial = %s';
    $args[]  = $initial;
}
$where_sql = implode(' AND ', $where);

$count_sql = "SELECT COUNT(*) FROM $table WHERE $where_sql";
$total = (int) $wpdb->get_var($args ? $wpdb->prepare($count_sql, $args) : $count_sql);

if ($wpdb->last_error) {
    http_response_code(500);
    echo json_encode(array('error' => 'database'));
    exit;
}

$pages = (int) ceil($total / $page_size);
$page  = min($page, max(0, $pages - 1));

$term = mb_strtoupper(trim($q), 'UTF-8');
$rank_sql = $term === ''
    ? ''
    : $wpdb->prepare('CASE WHEN BINARY name = %s THEN 0 WHEN name LIKE BINARY %s THEN 1 ELSE 2 END', $term, $wpdb->esc_like($term) . '%') . ', ';

$list_sql = "SELECT name, is_example, html FROM $table WHERE $where_sql
             ORDER BY {$rank_sql}is_example DESC, name, grp, id
             LIMIT " . (int) $page_size . ' OFFSET ' . (int) ($page * $page_size);
$items = $wpdb->get_results($args ? $wpdb->prepare($list_sql, $args) : $list_sql, ARRAY_A);
if ($wpdb->last_error) {
    http_response_code(500);
    echo json_encode(array('error' => 'database'));
    exit;
}

$all = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");

header('Cache-Control: public, max-age=300');
echo json_encode(array(
    'total' => $total,
    'all'   => $all,
    'page'  => $page,
    'pages' => $pages,
    'items' => array_map(function ($r) {
        return array('name' => $r['name'], 'example' => (bool) $r['is_example'], 'html' => $r['html']);
    }, $items ?: array()),
));
