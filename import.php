<?php
/**
 * One-time importer: loads atlas-data.json.gz into {prefix}abap_atlas.
 * Only a logged-in WordPress administrator can run it. Safe to re-run
 * (it replaces the table contents). Removed from the branch after import.
 */
require dirname(__DIR__) . '/wp-load.php';

header('Content-Type: text/plain; charset=utf-8');
if (!current_user_can('manage_options')) {
    http_response_code(403);
    exit("Administrators only.\n");
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !wp_verify_nonce($_POST['_wpnonce'] ?? '', 'abap_atlas_import')) {
    $nonce = wp_create_nonce('abap_atlas_import');
    header('Content-Type: text/html; charset=utf-8');
    exit('<form method="post"><input type="hidden" name="_wpnonce" value="' . esc_attr($nonce) . '"><button>Import ABAP Atlas entries</button></form>');
}

@set_time_limit(300);
global $wpdb;
$table = $wpdb->prefix . 'abap_atlas';
$charset = $wpdb->get_charset_collate();

$rows = json_decode(gzdecode(file_get_contents(__DIR__ . '/atlas-data.json.gz')), true);
if (!is_array($rows)) {
    exit("Could not read data file.\n");
}

$wpdb->query("CREATE TABLE IF NOT EXISTS $table (
  id INT UNSIGNED NOT NULL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  grp VARCHAR(255) NOT NULL,
  initial CHAR(1) NOT NULL,
  is_example TINYINT(1) NOT NULL DEFAULT 0,
  search_text MEDIUMTEXT NOT NULL,
  html MEDIUMTEXT NOT NULL,
  KEY grp (grp(100)),
  KEY initial (initial),
  KEY name (name(100))
) $charset");
if ($wpdb->last_error) {
    exit('Create failed: ' . $wpdb->last_error . "\n");
}

$wpdb->query('START TRANSACTION');
$wpdb->query("DELETE FROM $table");
foreach (array_chunk($rows, 200) as $chunk) {
    $ph = array();
    $vals = array();
    foreach ($chunk as $r) {
        $ph[] = '(%d,%s,%s,%s,%d,%s,%s)';
        array_push($vals, $r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6]);
    }
    $wpdb->query($wpdb->prepare("INSERT INTO $table (id,name,grp,initial,is_example,search_text,html) VALUES " . implode(',', $ph), $vals));
    if ($wpdb->last_error) {
        $wpdb->query('ROLLBACK');
        exit('Insert failed: ' . $wpdb->last_error . "\n");
    }
}
$wpdb->query('COMMIT');
$n = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
echo "Imported $n of " . count($rows) . " entries into $table.\n";
