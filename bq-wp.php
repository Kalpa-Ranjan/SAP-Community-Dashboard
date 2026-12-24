<?php
// One-time, token protected: rename Mission Arcade to Process Rush (page, tile, side panel). Removed after use.
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
if (!isset($_GET['t']) || !hash_equals('8eabed36a8a820606926eb1892fe1553', (string) $_GET['t'])) { http_response_code(404); exit; }
define('WP_USE_THEMES', false);
require dirname(__DIR__) . '/wp-load.php';
kses_remove_filters();
function swap1($s, $a, $b) { if (substr_count($s, $a) !== 1) { echo "ANCHOR NOT UNIQUE (" . substr_count($s, $a) . "): " . substr($a, 0, 90) . "\n"; exit; } return str_replace($a, $b, $s); }
$apply = isset($_GET['apply']) && $_GET['apply'] === '1';
$new = swap1(get_post(159)->post_content, 'title="SAP Mission Arcade: client missions, action games and MCQs"', 'title="Process Rush: SAP end-to-end process games and client mission MCQs"');
$sap = get_post(104)->post_content;
$sap2 = swap1($sap, '<a class="wz-tile" href="/mission-arcade/" aria-label="Mission Arcade: Action games and client mission MCQs on SAP end-to-end processes">
        <span class="wz-tile-t">Mission Arcade</span>', '<a class="wz-tile" href="/process-rush/" aria-label="Process Rush: Action games and client mission MCQs on SAP end-to-end processes">
        <span class="wz-tile-t">Process Rush</span>');
$sap2 = swap1($sap2, '<li><a class="wz-side-item" href="/mission-arcade/">Mission Arcade</a></li>', '<li><a class="wz-side-item" href="/process-rush/">Process Rush</a></li>');
echo "anchors ok; slug free: " . (get_page_by_path('process-rush') ? 'NO' : 'yes') . "\n";
if (!$apply) exit("DRY RUN\n");
$r0 = wp_update_post(wp_slash(array('ID' => 159, 'post_title' => 'Process Rush', 'post_name' => 'process-rush', 'post_content' => $new)), true);
$r1 = wp_update_post(wp_slash(array('ID' => 104, 'post_content' => $sap2)), true);
echo "APPLIED: " . (is_wp_error($r0) ? 'page ERR' : 'page -> ' . get_permalink(159)) . " | SAP page " . (is_wp_error($r1) ? 'ERR' : 'updated') . "\n";
echo "content intact: " . (strpos(get_post(104)->post_content, '<script>') !== false && strpos(get_post(159)->post_content, '<style>') !== false ? 'yes' : 'NO') . "\n";
