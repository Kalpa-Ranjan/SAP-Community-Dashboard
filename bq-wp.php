<?php
// One-time, token protected: rename the page to Mission Arcade and move its tile into a new Games section. Removed after use.
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
if (!isset($_GET['t']) || !hash_equals('548d12f8013ed6a07bc31621fd2cd67c', (string) $_GET['t'])) { http_response_code(404); exit; }
define('WP_USE_THEMES', false);
require dirname(__DIR__) . '/wp-load.php';
kses_remove_filters();
function swap1($s, $a, $b) { if (substr_count($s, $a) !== 1) { echo "ANCHOR NOT UNIQUE (" . substr_count($s, $a) . "): " . substr($a, 0, 90) . "\n"; exit; } return str_replace($a, $b, $s); }
$apply = isset($_GET['apply']) && $_GET['apply'] === '1';
$pg = get_post(159);
$new = swap1($pg->post_content, 'title="SAP Blueprint Quest: client mission arcade and MCQ suite"', 'title="SAP Mission Arcade: client missions, action games and MCQs"');
$sap = get_post(104)->post_content;
$pad = '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%2$s" stroke-linecap="round" stroke-linejoin="round"%3$s><rect x="2" y="7" width="20" height="11" rx="5"/><path d="M7 10.5v4M5 12.5h4"/><circle cx="15.5" cy="11.5" r="1"/><circle cx="18" cy="13.5" r="1"/></svg>';
$oldTile = '      <a class="wz-tile" href="/blueprint-quest/" aria-label="Blueprint Quest: Games and client mission MCQs on SAP end-to-end processes">
        <span class="wz-tile-t">Blueprint Quest</span>
        <span class="wz-tile-s">Games and client mission MCQs on end-to-end processes</span>
        <span class="wz-tile-i" aria-hidden="true">' . sprintf($pad, 32, '1.8', '') . '</span>
      </a>
';
$newTile = '      <a class="wz-tile" href="/mission-arcade/" aria-label="Mission Arcade: Action games and client mission MCQs on SAP end-to-end processes">
        <span class="wz-tile-t">Mission Arcade</span>
        <span class="wz-tile-s">Action games and client mission MCQs on end-to-end processes</span>
        <span class="wz-tile-i" aria-hidden="true">' . sprintf($pad, 32, '1.8', '') . '</span>
      </a>
';
$sap2 = swap1($sap, $oldTile, '');
$sap2 = swap1($sap2, '    <h2 class="wz-sec" id="sec-insights">', '    <h2 class="wz-sec" id="sec-games">Games</h2>
    <div class="wz-grid">
' . $newTile . '    </div>
    <h2 class="wz-sec" id="sec-insights">');
$sap2 = swap1($sap2, '<li><a class="wz-side-item" href="/blueprint-quest/">Blueprint Quest</a></li>', '');
$sap2 = swap1($sap2, '<li class="wz-side-grp"><a class="wz-side-sec" href="#sec-insights"',
  '<li class="wz-side-grp"><a class="wz-side-sec" href="#sec-games" data-sec="sec-games">' . sprintf($pad, 18, '2', ' aria-hidden="true"') . '<span>Games</span></a><ul><li><a class="wz-side-item" href="/mission-arcade/">Mission Arcade</a></li></ul></li><li class="wz-side-grp"><a class="wz-side-sec" href="#sec-insights"');
echo "anchors ok; slug free: " . (get_page_by_path('mission-arcade') ? 'NO' : 'yes') . "\n";
if (!$apply) exit("DRY RUN\n");
$r0 = wp_update_post(wp_slash(array('ID' => 159, 'post_title' => 'Mission Arcade', 'post_name' => 'mission-arcade', 'post_content' => $new)), true);
$r1 = wp_update_post(wp_slash(array('ID' => 104, 'post_content' => $sap2)), true);
echo "APPLIED: " . (is_wp_error($r0) ? 'page ERR ' . $r0->get_error_message() : 'page -> ' . get_permalink(159)) . " | SAP page " . (is_wp_error($r1) ? 'ERR' : 'updated') . "\n";
echo "old slug redirect kept: " . implode(',', get_post_meta(159, '_wp_old_slug')) . "\n";
echo "content intact: " . (strpos(get_post(104)->post_content, '<script>') !== false && strpos(get_post(159)->post_content, '<style>') !== false ? 'yes' : 'NO') . "\n";
