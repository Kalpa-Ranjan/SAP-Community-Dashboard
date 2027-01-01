<?php
/**
 * Plugin Name: SAP OData Errors – Data and API
 * Description: Stores the OData Errors guide (errors, DevTools scenarios, T-codes, console snippets) in the WordPress database, serves it at /wp-json/sap/v1/odata-errors and adds an editor under wp-admin > OData Errors.
 * Version: 1.0.1
 * Author: Kalpa Ranjan Behera
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) {
    exit;
}

final class SAP_OData_Errors
{
    const DB_VERSION = '1';
    const OPT_DB = 'sap_odata_errors_db';
    const CACHE = 'sap_odata_errors_payload';
    const CAP = 'manage_options';
    const SLUG = 'sap-odata-errors';

    const CATEGORIES = array('Client & Payload', 'Auth & Security', 'Routing & Service', 'Server & Backend', 'Network & CORS', 'Batch & Metadata', 'UI5 / RAP / CAP');
    const VERSIONS = array('Both', 'V2', 'V4');
    const SEVERITIES = array('Critical', 'High', 'Medium', 'Low');

    public static function init()
    {
        register_activation_hook(__FILE__, array(__CLASS__, 'install'));
        add_action('plugins_loaded', array(__CLASS__, 'maybe_install'));
        add_action('rest_api_init', array(__CLASS__, 'routes'));
        add_action('admin_menu', array(__CLASS__, 'menu'));
        foreach (array('save_error', 'delete_error', 'save_tcode', 'delete_tcode', 'save_snippet', 'delete_snippet', 'save_scenario', 'delete_scenario') as $a) {
            add_action('admin_post_sapoe_' . $a, array(__CLASS__, 'handle_' . $a));
        }
    }

    // ------------------------------------------------------------ tables

    private static function t($name)
    {
        global $wpdb;
        return $wpdb->prefix . 'odata_' . $name;
    }

    public static function maybe_install()
    {
        if (get_option(self::OPT_DB) !== self::DB_VERSION) {
            self::install();
        }
    }

    public static function install()
    {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $c = $wpdb->get_charset_collate();
        dbDelta("CREATE TABLE " . self::t('errors') . " (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  code varchar(40) NOT NULL DEFAULT '',
  title varchar(255) NOT NULL DEFAULT '',
  category varchar(60) NOT NULL DEFAULT '',
  version varchar(10) NOT NULL DEFAULT 'Both',
  severity varchar(20) NOT NULL DEFAULT 'Medium',
  symptom text NOT NULL,
  console_log text NOT NULL,
  network_steps longtext NOT NULL,
  root_causes longtext NOT NULL,
  resolution longtext NOT NULL,
  tcodes longtext NOT NULL,
  sample_request text NOT NULL,
  sort_order int(11) NOT NULL DEFAULT 0,
  updated_at datetime NOT NULL DEFAULT '2000-01-01 00:00:00',
  PRIMARY KEY  (id)
) $c;");
        dbDelta("CREATE TABLE " . self::t('scenarios') . " (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  slug varchar(40) NOT NULL DEFAULT '',
  data longtext NOT NULL,
  sort_order int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY  (id),
  UNIQUE KEY slug (slug)
) $c;");
        dbDelta("CREATE TABLE " . self::t('tcodes') . " (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  code varchar(60) NOT NULL DEFAULT '',
  area varchar(60) NOT NULL DEFAULT '',
  description text NOT NULL,
  sort_order int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY  (id)
) $c;");
        dbDelta("CREATE TABLE " . self::t('snippets') . " (
  id int(10) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(255) NOT NULL DEFAULT '',
  code longtext NOT NULL,
  sort_order int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY  (id)
) $c;");
        self::seed_if_empty();
        update_option(self::OPT_DB, self::DB_VERSION, true);
        delete_transient(self::CACHE);
    }

    /** First install only: loads seed-data.json. Never overwrites edited data. */
    private static function seed_if_empty()
    {
        global $wpdb;
        if ((int) $wpdb->get_var('SELECT COUNT(*) FROM ' . self::t('errors')) > 0) {
            return;
        }
        $d = json_decode((string) @file_get_contents(__DIR__ . '/seed-data.json'), true);
        if (!is_array($d)) {
            return;
        }
        $now = current_time('mysql');
        foreach ($d['errors'] as $i => $e) {
            $wpdb->insert(self::t('errors'), array(
                'id' => (int) $e['id'], 'code' => $e['code'], 'title' => $e['title'], 'category' => $e['category'],
                'version' => $e['version'], 'severity' => $e['severity'], 'symptom' => $e['symptom'],
                'console_log' => $e['consoleLog'], 'network_steps' => wp_json_encode($e['networkSteps']),
                'root_causes' => wp_json_encode($e['rootCauses']), 'resolution' => wp_json_encode($e['resolution']),
                'tcodes' => wp_json_encode($e['tcodes']), 'sample_request' => $e['sampleRequest'],
                'sort_order' => ($i + 1) * 10, 'updated_at' => $now,
            ));
        }
        foreach ($d['devtoolsSim'] as $i => $s) {
            $wpdb->insert(self::t('scenarios'), array('slug' => $s['id'], 'data' => wp_json_encode($s), 'sort_order' => ($i + 1) * 10));
        }
        foreach ($d['tcodes'] as $i => $t) {
            $wpdb->insert(self::t('tcodes'), array('code' => $t['code'], 'area' => $t['area'], 'description' => $t['desc'], 'sort_order' => ($i + 1) * 10));
        }
        foreach ($d['snippets'] as $i => $s) {
            $wpdb->insert(self::t('snippets'), array('title' => $s['title'], 'code' => $s['code'], 'sort_order' => ($i + 1) * 10));
        }
    }

    // --------------------------------------------------------------- API

    public static function routes()
    {
        register_rest_route('sap/v1', '/odata-errors', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'api'),
            'permission_callback' => '__return_true',
        ));
    }

    private static function list_field($json)
    {
        $v = json_decode((string) $json, true);
        return is_array($v) ? array_values($v) : array();
    }

    public static function payload()
    {
        $cached = get_transient(self::CACHE);
        if (is_array($cached)) {
            return $cached;
        }
        global $wpdb;
        $errors = array();
        foreach ($wpdb->get_results('SELECT * FROM ' . self::t('errors') . ' ORDER BY sort_order, id', ARRAY_A) ?: array() as $r) {
            $errors[] = array(
                'id' => (int) $r['id'], 'code' => $r['code'], 'title' => $r['title'], 'category' => $r['category'],
                'version' => $r['version'], 'severity' => $r['severity'], 'symptom' => $r['symptom'],
                'consoleLog' => $r['console_log'], 'networkSteps' => self::list_field($r['network_steps']),
                'rootCauses' => self::list_field($r['root_causes']), 'resolution' => self::list_field($r['resolution']),
                'tcodes' => self::list_field($r['tcodes']), 'sampleRequest' => $r['sample_request'],
            );
        }
        $sims = array();
        foreach ($wpdb->get_results('SELECT data FROM ' . self::t('scenarios') . ' ORDER BY sort_order, id', ARRAY_A) ?: array() as $r) {
            $s = json_decode($r['data'], true);
            if (is_array($s)) {
                $sims[] = $s;
            }
        }
        $tcodes = array();
        foreach ($wpdb->get_results('SELECT code, area, description FROM ' . self::t('tcodes') . ' ORDER BY sort_order, id', ARRAY_A) ?: array() as $r) {
            $tcodes[] = array('code' => $r['code'], 'area' => $r['area'], 'desc' => $r['description']);
        }
        $snips = array();
        foreach ($wpdb->get_results('SELECT title, code FROM ' . self::t('snippets') . ' ORDER BY sort_order, id', ARRAY_A) ?: array() as $r) {
            $snips[] = array('title' => $r['title'], 'code' => $r['code']);
        }
        if ($wpdb->last_error) {
            return new WP_Error('sap_odata_db', 'The OData errors could not be read.', array('status' => 503));
        }
        $out = array('errors' => $errors, 'devtoolsSim' => $sims, 'tcodes' => $tcodes, 'snippets' => $snips);
        set_transient(self::CACHE, $out, 12 * HOUR_IN_SECONDS);
        return $out;
    }

    public static function api()
    {
        $p = self::payload();
        if (is_wp_error($p)) {
            return $p;
        }
        $res = new WP_REST_Response($p, 200);
        $res->header('Cache-Control', 'public, max-age=60');
        return $res;
    }

    // ------------------------------------------------------------- admin

    public static function menu()
    {
        add_menu_page('OData Errors', 'OData Errors', self::CAP, self::SLUG, array(__CLASS__, 'page'), 'dashicons-warning', 58);
    }

    private static function url($args = array())
    {
        return add_query_arg(array_merge(array('page' => self::SLUG), $args), admin_url('admin.php'));
    }

    private static function back($tab, $msg)
    {
        delete_transient(self::CACHE);
        wp_safe_redirect(self::url(array('tab' => $tab, 'msg' => $msg)));
        exit;
    }

    private static function guard($action)
    {
        if (!current_user_can(self::CAP)) {
            wp_die('Not allowed.', 403);
        }
        check_admin_referer($action);
    }

    private static function in($key)
    {
        // Browsers send line breaks from text boxes as \r\n: store plain \n.
        return isset($_POST[$key]) ? trim(str_replace(array("\r\n", "\r"), "\n", (string) wp_unslash($_POST[$key]))) : '';
    }

    private static function lines($key)
    {
        $out = array();
        foreach (preg_split('/\R/u', self::in($key)) as $l) {
            $l = trim($l);
            if ($l !== '') {
                $out[] = $l;
            }
        }
        return wp_json_encode($out);
    }

    private static function pick($value, array $allowed, $default)
    {
        return in_array($value, $allowed, true) ? $value : $default;
    }

    public static function handle_save_error()
    {
        self::guard('sapoe_save_error');
        global $wpdb;
        $id = (int) self::in('id');
        $row = array(
            'code' => mb_substr(self::in('code'), 0, 40), 'title' => mb_substr(self::in('title'), 0, 255),
            'category' => self::pick(self::in('category'), self::CATEGORIES, 'Client & Payload'),
            'version' => self::pick(self::in('version'), self::VERSIONS, 'Both'),
            'severity' => self::pick(self::in('severity'), self::SEVERITIES, 'Medium'),
            'symptom' => self::in('symptom'), 'console_log' => self::in('console_log'),
            'network_steps' => self::lines('network_steps'), 'root_causes' => self::lines('root_causes'),
            'resolution' => self::lines('resolution'), 'tcodes' => self::lines('tcodes'),
            'sample_request' => self::in('sample_request'), 'sort_order' => (int) self::in('sort_order'),
            'updated_at' => current_time('mysql'),
        );
        if ($row['code'] === '' || $row['title'] === '') {
            self::back('errors', 'missing');
        }
        if ($id > 0) {
            $wpdb->update(self::t('errors'), $row, array('id' => $id));
        } else {
            $wpdb->insert(self::t('errors'), $row);
        }
        self::back('errors', $wpdb->last_error ? 'dberror' : 'saved');
    }

    public static function handle_delete_error()
    {
        self::guard('sapoe_delete_error');
        global $wpdb;
        $wpdb->delete(self::t('errors'), array('id' => (int) self::in('id')));
        self::back('errors', 'deleted');
    }

    public static function handle_save_tcode()
    {
        self::guard('sapoe_save_tcode');
        global $wpdb;
        $row = array('code' => mb_substr(self::in('code'), 0, 60), 'area' => mb_substr(self::in('area'), 0, 60), 'description' => self::in('description'), 'sort_order' => (int) self::in('sort_order'));
        if ($row['code'] === '') {
            self::back('tcodes', 'missing');
        }
        $id = (int) self::in('id');
        $id > 0 ? $wpdb->update(self::t('tcodes'), $row, array('id' => $id)) : $wpdb->insert(self::t('tcodes'), $row);
        self::back('tcodes', $wpdb->last_error ? 'dberror' : 'saved');
    }

    public static function handle_delete_tcode()
    {
        self::guard('sapoe_delete_tcode');
        global $wpdb;
        $wpdb->delete(self::t('tcodes'), array('id' => (int) self::in('id')));
        self::back('tcodes', 'deleted');
    }

    public static function handle_save_snippet()
    {
        self::guard('sapoe_save_snippet');
        global $wpdb;
        $row = array('title' => mb_substr(self::in('title'), 0, 255), 'code' => self::in('code'), 'sort_order' => (int) self::in('sort_order'));
        if ($row['title'] === '' || $row['code'] === '') {
            self::back('snippets', 'missing');
        }
        $id = (int) self::in('id');
        $id > 0 ? $wpdb->update(self::t('snippets'), $row, array('id' => $id)) : $wpdb->insert(self::t('snippets'), $row);
        self::back('snippets', $wpdb->last_error ? 'dberror' : 'saved');
    }

    public static function handle_delete_snippet()
    {
        self::guard('sapoe_delete_snippet');
        global $wpdb;
        $wpdb->delete(self::t('snippets'), array('id' => (int) self::in('id')));
        self::back('snippets', 'deleted');
    }

    public static function handle_save_scenario()
    {
        self::guard('sapoe_save_scenario');
        global $wpdb;
        $data = json_decode(self::in('data'), true);
        $need = array('id', 'label', 'method', 'status', 'console', 'reqHeaders', 'resHeaders', 'payload', 'response', 'timing', 'initiator', 'verdict');
        if (!is_array($data) || array_diff($need, array_keys($data)) || !preg_match('/^[a-z0-9_-]{1,40}$/', (string) $data['id'])) {
            self::back('scenarios', 'badjson');
        }
        $row = array('slug' => $data['id'], 'data' => wp_json_encode($data), 'sort_order' => (int) self::in('sort_order'));
        $id = (int) self::in('rowid');
        $id > 0 ? $wpdb->update(self::t('scenarios'), $row, array('id' => $id)) : $wpdb->insert(self::t('scenarios'), $row);
        self::back('scenarios', $wpdb->last_error ? 'dberror' : 'saved');
    }

    public static function handle_delete_scenario()
    {
        self::guard('sapoe_delete_scenario');
        global $wpdb;
        $wpdb->delete(self::t('scenarios'), array('id' => (int) self::in('rowid')));
        self::back('scenarios', 'deleted');
    }

    private static function lines_out($json)
    {
        return esc_textarea(implode("\n", self::list_field($json)));
    }

    private static function select($name, array $opts, $cur)
    {
        $h = '<select name="' . esc_attr($name) . '">';
        foreach ($opts as $o) {
            $h .= '<option value="' . esc_attr($o) . '"' . selected($cur, $o, false) . '>' . esc_html($o) . '</option>';
        }
        return $h . '</select>';
    }

    private static function delete_button($action, $field, $id, $label)
    {
        return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline" onsubmit="return confirm(\'Delete ' . esc_js($label) . '?\')">'
            . wp_nonce_field('sapoe_' . $action, '_wpnonce', true, false)
            . '<input type="hidden" name="action" value="sapoe_' . esc_attr($action) . '"><input type="hidden" name="' . esc_attr($field) . '" value="' . (int) $id . '">'
            . '<button class="button-link button-link-delete">Delete</button></form>';
    }

    public static function page()
    {
        if (!current_user_can(self::CAP)) {
            return;
        }
        global $wpdb;
        $tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'errors';
        $msgs = array('saved' => array('success', 'Saved. The page shows the change within a minute.'), 'deleted' => array('success', 'Deleted.'),
            'missing' => array('error', 'Fill in the required fields.'), 'badjson' => array('error', 'Not saved: the scenario must be valid JSON with id, label, method, status, console, reqHeaders, resHeaders, payload, response, timing, initiator and verdict.'),
            'dberror' => array('error', 'The database refused the change.'));
        echo '<div class="wrap"><h1>OData Errors</h1>';
        echo '<p>Data for <a href="' . esc_url(home_url('/odata-errors/')) . '" target="_blank">the OData Errors page</a>. Public, read-only API: <code>' . esc_html(rest_url('sap/v1/odata-errors')) . '</code></p>';
        $m = isset($_GET['msg']) ? sanitize_key($_GET['msg']) : '';
        if (isset($msgs[$m])) {
            echo '<div class="notice notice-' . $msgs[$m][0] . ' is-dismissible"><p>' . esc_html($msgs[$m][1]) . '</p></div>';
        }
        echo '<nav class="nav-tab-wrapper">';
        foreach (array('errors' => 'Errors', 'tcodes' => 'T-codes', 'snippets' => 'Console snippets', 'scenarios' => 'DevTools scenarios') as $k => $l) {
            echo '<a class="nav-tab' . ($tab === $k ? ' nav-tab-active' : '') . '" href="' . esc_url(self::url(array('tab' => $k))) . '">' . esc_html($l) . '</a>';
        }
        echo '</nav><div style="margin-top:16px">';
        $post = esc_url(admin_url('admin-post.php'));

        if ($tab === 'errors') {
            $edit = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
            if ($edit !== null) {
                $e = $edit > 0 ? $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . self::t('errors') . ' WHERE id = %d', $edit), ARRAY_A) : null;
                $e = $e ?: array('id' => 0, 'code' => '', 'title' => '', 'category' => 'Client & Payload', 'version' => 'Both', 'severity' => 'Medium', 'symptom' => '', 'console_log' => '', 'network_steps' => '[]', 'root_causes' => '[]', 'resolution' => '[]', 'tcodes' => '[]', 'sample_request' => '', 'sort_order' => (int) $wpdb->get_var('SELECT COALESCE(MAX(sort_order),0)+10 FROM ' . self::t('errors')));
                echo '<h2>' . ($e['id'] ? 'Edit error #' . (int) $e['id'] : 'Add an error') . '</h2>';
                echo '<form method="post" action="' . $post . '">' . wp_nonce_field('sapoe_save_error', '_wpnonce', true, false);
                echo '<input type="hidden" name="action" value="sapoe_save_error"><input type="hidden" name="id" value="' . (int) $e['id'] . '"><table class="form-table">';
                $txt = function ($label, $name, $val, $hint = '') { echo '<tr><th><label>' . esc_html($label) . '</label></th><td><input class="regular-text" name="' . esc_attr($name) . '" value="' . esc_attr($val) . '">' . ($hint ? '<p class="description">' . esc_html($hint) . '</p>' : '') . '</td></tr>'; };
                $area = function ($label, $name, $val, $rows, $hint = '') { echo '<tr><th><label>' . esc_html($label) . '</label></th><td><textarea class="large-text code" rows="' . (int) $rows . '" name="' . esc_attr($name) . '">' . $val . '</textarea>' . ($hint ? '<p class="description">' . esc_html($hint) . '</p>' : '') . '</td></tr>'; };
                $txt('Status / code *', 'code', $e['code'], 'For example HTTP 403, CORS, $batch');
                $txt('Title *', 'title', $e['title']);
                echo '<tr><th>Category</th><td>' . self::select('category', self::CATEGORIES, $e['category']) . '</td></tr>';
                echo '<tr><th>Severity</th><td>' . self::select('severity', self::SEVERITIES, $e['severity']) . '</td></tr>';
                echo '<tr><th>OData version</th><td>' . self::select('version', self::VERSIONS, $e['version']) . '</td></tr>';
                $area('Symptom', 'symptom', esc_textarea($e['symptom']), 2);
                $area('Console output', 'console_log', esc_textarea($e['console_log']), 3);
                $area('Network tab checks', 'network_steps', self::lines_out($e['network_steps']), 5, 'One check per line.');
                $area('Root causes', 'root_causes', self::lines_out($e['root_causes']), 4, 'One per line.');
                $area('Resolution steps', 'resolution', self::lines_out($e['resolution']), 5, 'One step per line.');
                $area('T-codes and tools', 'tcodes', self::lines_out($e['tcodes']), 3, 'One per line.');
                $area('Sample request', 'sample_request', esc_textarea($e['sample_request']), 4);
                $txt('Order', 'sort_order', $e['sort_order'], 'Lower numbers come first.');
                echo '</table>';
                submit_button($e['id'] ? 'Save changes' : 'Add error');
                echo ' <a href="' . esc_url(self::url(array('tab' => 'errors'))) . '">Cancel</a></form>';
            } else {
                $rows = $wpdb->get_results('SELECT id, code, title, category, severity, version, updated_at FROM ' . self::t('errors') . ' ORDER BY sort_order, id', ARRAY_A) ?: array();
                echo '<p><a class="button button-primary" href="' . esc_url(self::url(array('tab' => 'errors', 'edit' => 0))) . '">Add an error</a> ' . count($rows) . ' errors</p>';
                echo '<table class="widefat striped"><thead><tr><th>#</th><th>Code</th><th>Title</th><th>Category</th><th>Severity</th><th>Version</th><th>Updated</th><th></th></tr></thead><tbody>';
                foreach ($rows as $r) {
                    echo '<tr><td>' . (int) $r['id'] . '</td><td><code>' . esc_html($r['code']) . '</code></td><td><a href="' . esc_url(self::url(array('tab' => 'errors', 'edit' => (int) $r['id']))) . '"><strong>' . esc_html($r['title']) . '</strong></a></td><td>' . esc_html($r['category']) . '</td><td>' . esc_html($r['severity']) . '</td><td>' . esc_html($r['version']) . '</td><td>' . esc_html($r['updated_at']) . '</td><td>' . self::delete_button('delete_error', 'id', $r['id'], $r['title']) . '</td></tr>';
                }
                echo '</tbody></table>';
            }
        } elseif ($tab === 'tcodes' || $tab === 'snippets') {
            $isT = $tab === 'tcodes';
            $rows = $wpdb->get_results('SELECT * FROM ' . self::t($tab) . ' ORDER BY sort_order, id', ARRAY_A) ?: array();
            $next = (int) $wpdb->get_var('SELECT COALESCE(MAX(sort_order),0)+10 FROM ' . self::t($tab));
            $form = function ($r) use ($isT, $post) {
                $h = '<form method="post" action="' . $post . '">' . wp_nonce_field($isT ? 'sapoe_save_tcode' : 'sapoe_save_snippet', '_wpnonce', true, false)
                    . '<input type="hidden" name="action" value="' . ($isT ? 'sapoe_save_tcode' : 'sapoe_save_snippet') . '"><input type="hidden" name="id" value="' . (int) $r['id'] . '">';
                if ($isT) {
                    $h .= '<input name="code" placeholder="T-code *" value="' . esc_attr($r['code']) . '" style="width:14em"> <input name="area" placeholder="Area" value="' . esc_attr($r['area']) . '" style="width:10em"> '
                        . '<input name="description" placeholder="What it is for" value="' . esc_attr($r['description']) . '" style="width:40em"> ';
                } else {
                    $h .= '<input name="title" placeholder="Title *" value="' . esc_attr($r['title']) . '" style="width:40em"><br><textarea class="large-text code" rows="3" name="code" placeholder="Code *">' . esc_textarea($r['code']) . '</textarea><br>';
                }
                return $h . 'Order <input name="sort_order" value="' . (int) $r['sort_order'] . '" style="width:5em"> <button class="button">' . ($r['id'] ? 'Save' : 'Add') . '</button></form>';
            };
            echo '<table class="widefat striped"><tbody>';
            foreach ($rows as $r) {
                echo '<tr><td>' . $form($r) . '</td><td style="width:6em">' . self::delete_button($isT ? 'delete_tcode' : 'delete_snippet', 'id', $r['id'], $isT ? $r['code'] : $r['title']) . '</td></tr>';
            }
            echo '</tbody></table><h2>' . ($isT ? 'Add a T-code' : 'Add a snippet') . '</h2>';
            echo $form($isT ? array('id' => 0, 'code' => '', 'area' => '', 'description' => '', 'sort_order' => $next) : array('id' => 0, 'title' => '', 'code' => '', 'sort_order' => $next));
        } elseif ($tab === 'scenarios') {
            $rows = $wpdb->get_results('SELECT * FROM ' . self::t('scenarios') . ' ORDER BY sort_order, id', ARRAY_A) ?: array();
            $next = (int) $wpdb->get_var('SELECT COALESCE(MAX(sort_order),0)+10 FROM ' . self::t('scenarios'));
            echo '<p>Each scenario is edited as JSON. <code>linkedErrorId</code> is the # of the error its button opens.</p>';
            $form = function ($r) use ($post) {
                $pretty = $r['data'] ? wp_json_encode(json_decode($r['data'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
                return '<form method="post" action="' . $post . '">' . wp_nonce_field('sapoe_save_scenario', '_wpnonce', true, false)
                    . '<input type="hidden" name="action" value="sapoe_save_scenario"><input type="hidden" name="rowid" value="' . (int) $r['id'] . '">'
                    . '<textarea class="large-text code" rows="12" name="data">' . esc_textarea($pretty) . '</textarea><br>Order <input name="sort_order" value="' . (int) $r['sort_order'] . '" style="width:5em"> <button class="button">' . ($r['id'] ? 'Save' : 'Add') . '</button></form>';
            };
            foreach ($rows as $r) {
                echo '<h3>' . esc_html($r['slug']) . ' ' . self::delete_button('delete_scenario', 'rowid', $r['id'], $r['slug']) . '</h3>' . $form($r);
            }
            echo '<h2>Add a scenario</h2>' . $form(array('id' => 0, 'data' => '', 'sort_order' => $next));
        }
        echo '</div></div>';
    }
}

SAP_OData_Errors::init();
