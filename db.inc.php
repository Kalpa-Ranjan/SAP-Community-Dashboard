<?php
// Opens the WordPress database using the credentials in wp-config.php (never stored in this repository).
if (!defined('LAB_DB')) { define('LAB_DB', 1); }
function lab_db() {
  $config = @file_get_contents(dirname(__DIR__) . '/wp-config.php');
  if ($config === false) return array(null, null);
  $cfg = array();
  foreach (array('DB_NAME', 'DB_USER', 'DB_PASSWORD', 'DB_HOST') as $c) {
    if (!preg_match('/define\(\s*[\'"]' . $c . '[\'"]\s*,\s*([\'"])((?:\\\\.|(?!\1).)*)\1\s*\)/s', $config, $m)) return array(null, null);
    $cfg[$c] = $m[1] === "'" ? strtr($m[2], array("\\'" => "'", '\\\\' => '\\')) : stripcslashes($m[2]);
  }
  $prefix = preg_match('/\$table_prefix\s*=\s*[\'"]([A-Za-z0-9_]+)[\'"]/', $config, $m) ? $m[1] : 'wp_';
  $host = $cfg['DB_HOST']; $port = null; $sock = null;
  if (strpos($host, ':') !== false) { list($host, $r) = explode(':', $host, 2); if (ctype_digit($r)) $port = (int) $r; else $sock = $r; }
  mysqli_report(MYSQLI_REPORT_OFF);
  $db = @new mysqli($host, $cfg['DB_USER'], $cfg['DB_PASSWORD'], $cfg['DB_NAME'], $port, $sock);
  if ($db->connect_errno) return array(null, null);
  $db->set_charset('utf8mb4');
  return array($db, $prefix . 'rap_lab_questions');
}
