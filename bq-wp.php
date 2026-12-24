<?php
// One-time, token protected: read page content for setting up the Blueprint Quest page. Removed after use.
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
if (!isset($_GET['t']) || !hash_equals('8d976c814c522e2b6fecc83586cfe201', (string) $_GET['t'])) { http_response_code(404); exit; }
define('WP_USE_THEMES', false);
require dirname(__DIR__) . '/wp-load.php';
echo "=== 115 ===\n" . get_post(115)->post_content . "\n=== 104 ===\n" . get_post(104)->post_content . "\n=== slug check ===\n";
$p = get_page_by_path('blueprint-quest'); echo $p ? "exists " . $p->ID : "free";
