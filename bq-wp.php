<?php
// One-time, token protected: create the Blueprint Quest page and its SAP page tile. Removed after use.
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
if (!isset($_GET['t']) || !hash_equals('8d976c814c522e2b6fecc83586cfe201', (string) $_GET['t'])) { http_response_code(404); exit; }
define('WP_USE_THEMES', false);
require dirname(__DIR__) . '/wp-load.php';
kses_remove_filters();
function swap1($s, $a, $b) { if (substr_count($s, $a) !== 1) { echo "ANCHOR NOT UNIQUE: " . substr($a, 0, 80) . "\n"; exit; } return str_replace($a, $b, $s); }
$apply = isset($_GET['apply']) && $_GET['apply'] === '1';
// 1. new page, from the Business Processes page layout
$src = get_post(115)->post_content;
$new = swap1($src, '<iframe src="/bp-app/" title="SAP SAP Business Processes Catalog Workbench: 30 challenges"', '<iframe src="/bq-app/" title="SAP Blueprint Quest: client mission arcade and MCQ suite"');
$new = str_replace('background:#f5f6f7', 'background:#0b1322', $new);
// 2. SAP page: tile + side navigation item in Functional
$sap = get_post(104)->post_content;
$tile = '      <a class="wz-tile" href="/blueprint-quest/" aria-label="Blueprint Quest: Games and client mission MCQs on SAP end-to-end processes">
        <span class="wz-tile-t">Blueprint Quest</span>
        <span class="wz-tile-s">Games and client mission MCQs on end-to-end processes</span>
        <span class="wz-tile-i" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="11" rx="5"/><path d="M7 10.5v4M5 12.5h4"/><circle cx="15.5" cy="11.5" r="1"/><circle cx="18" cy="13.5" r="1"/></svg></span>
      </a>
';
$bpEnd = '<path d="M6 9v3h12V9"/><path d="M12 12v3"/></svg></span>
      </a>
';
$sap2 = swap1($sap, $bpEnd . '    </div>
    <h2 class="wz-sec" id="sec-insights">', $bpEnd . $tile . '    </div>
    <h2 class="wz-sec" id="sec-insights">');
$sap2 = swap1($sap2, '<li><a class="wz-side-item" href="/business-processes/">Business Processes</a></li>', '<li><a class="wz-side-item" href="/business-processes/">Business Processes</a></li><li><a class="wz-side-item" href="/blueprint-quest/">Blueprint Quest</a></li>');
$src2 = swap1($src, 'title="SAP SAP Business Processes Catalog Workbench: 30 challenges"', 'title="SAP Business Processes Catalog"');
echo "anchors ok; new page " . strlen($new) . " bytes; SAP page +" . (strlen($sap2) - strlen($sap)) . " bytes\n";
if (!$apply) exit("DRY RUN\n");
if (get_page_by_path('blueprint-quest')) exit("page exists already\n");
$id = wp_insert_post(wp_slash(array('post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Blueprint Quest', 'post_name' => 'blueprint-quest', 'post_content' => $new, 'comment_status' => 'closed', 'ping_status' => 'closed')), true);
if (is_wp_error($id)) exit("insert failed: " . $id->get_error_message() . "\n");
$tpl = get_post_meta(115, '_wp_page_template', true); if ($tpl) update_post_meta($id, '_wp_page_template', $tpl);
$r1 = wp_update_post(wp_slash(array('ID' => 104, 'post_content' => $sap2)), true);
$r2 = wp_update_post(wp_slash(array('ID' => 115, 'post_content' => $src2)), true);
echo "APPLIED: page $id " . get_permalink($id) . " | SAP page " . (is_wp_error($r1) ? 'ERR' : 'updated') . " | BP iframe title " . (is_wp_error($r2) ? 'ERR' : 'fixed') . "\n";
echo "content intact: " . (strpos(get_post($id)->post_content, '<style>') !== false && strpos(get_post(104)->post_content, '<script>') !== false ? 'yes' : 'NO') . "\n";
