<?php
/**
 * Plugin Name: SAP Released APIs – REST API
 * Description: Read-only REST API for the SAP released objects shown on the Released APIs page (Public and Private Edition). Endpoints under /wp-json/sap/v1/.
 * Version: 1.0.0
 * Author: Kalpa Ranjan Behera
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) {
    exit;
}

final class SAP_Released_APIs_REST
{
    const NS = 'sap/v1';
    const MAX_PER_PAGE = 1000;

    /** Plain-language hints, kept in step with the dashboard's descriptions. */
    const HINT = array(
        'Interface view' => 'reusable CDS view of the virtual data model', 'Consumption view' => 'CDS view built for a specific app or service',
        'Remote API view' => 'CDS view exposed for remote APIs', 'Abstract entity' => 'CDS structure for action parameters or business events',
        'Extension include' => 'CDS include for adding custom fields', 'Reuse view' => 'restricted CDS reuse view', 'Private view' => 'internal helper CDS view',
        'Custom entity' => 'CDS entity with ABAP-implemented query', 'Text view' => 'language-dependent texts', 'Value help' => 'CDS value help',
        'Transactional (RAP) interface view' => 'CDS view of a RAP business object', 'Analytical cube' => 'CDS cube for analytics',
        'Analytical query' => 'CDS query for analytics', 'Data extraction view' => 'CDS view for data extraction', 'CDS entity' => 'CDS entity',
        'RAP behaviour definition' => 'behaviour of a RAP business object, usable with EML', 'RAP behaviour definition (abstract entity)' => 'typed structure for RAP action parameters or events',
        'Class' => 'ABAP class', 'Exception class' => 'ABAP exception class', 'Interface' => 'ABAP interface', 'BAdI interface' => 'interface for implementing a BAdI',
        'BAdI definition' => 'extension point for custom logic', 'Structure or table' => 'ABAP Dictionary structure or table', 'Table type' => 'ABAP Dictionary table type',
        'Data element' => 'ABAP Dictionary field type', 'Domain' => 'value range of a field', 'Function module' => 'remote or local function module',
        'Authorisation object' => 'authorisation check object', 'ATC check' => 'ABAP Test Cockpit check', 'ATC check category' => 'ABAP Test Cockpit check category',
        'ATC check variant' => 'ABAP Test Cockpit check variant', 'Email template' => 'template for outgoing emails', 'Message class' => 'collection of system messages', 'Transformation' => 'XSLT or simple transformation',
    );

    public static function init()
    {
        add_action('rest_api_init', array(__CLASS__, 'routes'));
        add_filter('rest_post_dispatch', array(__CLASS__, 'cors_on_errors'), 10, 3);
    }

    /** Lets browsers on other sites read error responses (400/404/503) too. */
    public static function cors_on_errors($result, $server, $request)
    {
        if ($result instanceof WP_HTTP_Response && strpos($request->get_route(), '/' . self::NS . '/') === 0) {
            $result->header('Access-Control-Allow-Origin', '*');
        }
        return $result;
    }

    public static function routes()
    {
        $edition = array(
            'description' => 'SAP S/4HANA Cloud edition: public or private.',
            'type' => 'string', 'enum' => array('public', 'private'), 'default' => 'public',
        );
        $public = '__return_true';

        register_rest_route(self::NS, '/released-apis', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'list_items'),
            'permission_callback' => $public,
            'args' => array(
                'edition'   => $edition,
                'search'    => array('type' => 'string', 'description' => 'Text in the name, application component or title.', 'default' => ''),
                'type'      => array('type' => 'string', 'description' => 'Object type code, e.g. CDS_STOB, CLAS, INTF, BDEF, API_ODATAV4.', 'default' => ''),
                'module'    => array('type' => 'string', 'description' => 'SAP module, e.g. SD, MM, FI.', 'default' => ''),
                'area'      => array('type' => 'string', 'description' => 'Module area, e.g. Finance.', 'default' => ''),
                'component' => array('type' => 'string', 'description' => 'Application component or its start, e.g. SD-SLS or SD-SLS-SO.', 'default' => ''),
                'state'     => array('type' => 'string', 'description' => 'Released, Deprecated, Not to be released, Not to be released (stable).', 'default' => ''),
                'source'    => array('type' => 'string', 'description' => 'Released for ABAP Cloud, Remote API, Business event, Key user and analytics.', 'default' => ''),
                'orderby'   => array('type' => 'string', 'enum' => array('name', 'type', 'module', 'component', 'state', 'source'), 'default' => 'name'),
                'order'     => array('type' => 'string', 'enum' => array('asc', 'desc'), 'default' => 'asc'),
                'page'      => array('type' => 'integer', 'minimum' => 1, 'default' => 1),
                'per_page'  => array('type' => 'integer', 'minimum' => 1, 'maximum' => self::MAX_PER_PAGE, 'default' => 50),
            ),
        ));

        register_rest_route(self::NS, '/released-apis/facets', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'facets'),
            'permission_callback' => $public,
            'args' => array('edition' => $edition),
        ));

        register_rest_route(self::NS, '/released-apis/export', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'export'),
            'permission_callback' => $public,
            'args' => array('edition' => $edition),
        ));

        register_rest_route(self::NS, '/released-apis/(?P<name>.+)', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'single'),
            'permission_callback' => $public,
            'args' => array(
                'edition' => $edition,
                'name' => array('type' => 'string', 'description' => 'Exact object name, any case.'),
            ),
        ));
    }

    // ---------------------------------------------------------------- data

    private static function source_file($edition)
    {
        return ABSPATH . 'released-apis-dashboard/data-' . ($edition === 'private' ? 'private' : 'public') . '.json';
    }

    /**
     * Loads one edition. A prepared copy (search text, name index and name
     * order added) is cached as JSON under wp-content/cache and rebuilt
     * whenever the dashboard's data file changes.
     */
    private static function data($edition)
    {
        static $memo = array();
        if (isset($memo[$edition])) {
            return $memo[$edition];
        }
        $src = self::source_file($edition);
        if (!is_readable($src)) {
            return new WP_Error('sap_data_missing', 'Released API data is not available.', array('status' => 503));
        }
        $dir = WP_CONTENT_DIR . '/cache/sap-released-apis';
        $cache = $dir . '/' . $edition . '-' . filemtime($src) . '-' . filesize($src) . '.json';

        if (is_readable($cache)) {
            $d = json_decode((string) file_get_contents($cache), true);
            if (is_array($d) && isset($d['rows'], $d['order'])) {
                return $memo[$edition] = $d;
            }
        }

        $d = json_decode((string) file_get_contents($src), true);
        if (!is_array($d) || empty($d['rows'])) {
            return new WP_Error('sap_data_invalid', 'Released API data could not be read.', array('status' => 503));
        }
        $lc = array();
        $byName = array();
        foreach ($d['rows'] as $i => $r) {
            $lc[$i] = strtolower($r[0] . ' ' . $d['comps'][$r[2]] . ' ' . (isset($r[7]) ? $r[7] : ''));
            $byName[strtoupper($r[0])][] = $i;
        }
        $order = array_keys($d['rows']);
        usort($order, function ($a, $b) use ($d) {
            return strcmp($d['rows'][$a][0], $d['rows'][$b][0]) ?: strcmp($d['types'][$d['rows'][$a][1]], $d['types'][$d['rows'][$b][1]]);
        });
        $d['lc'] = $lc;
        $d['byName'] = $byName;
        $d['order'] = $order;

        if (is_dir($dir) || wp_mkdir_p($dir)) {
            foreach (glob($dir . '/' . $edition . '-*.json') ?: array() as $old) {
                @unlink($old);
            }
            $tmp = $cache . '.' . getmypid() . '.tmp';
            if (@file_put_contents($tmp, wp_json_encode($d), LOCK_EX) !== false) {
                @rename($tmp, $cache);
            }
        }
        return $memo[$edition] = $d;
    }

    private static function item(array $d, array $r)
    {
        $type = $d['types'][$r[1]];
        $typeLabel = isset($d['typeLabels'][$type]) ? $d['typeLabels'][$type] : $type;
        $role = isset($d['roles'][$r[6]]) ? $d['roles'][$r[6]] : '';
        $title = isset($r[7]) ? (string) $r[7] : '';
        $comp = $d['comps'][$r[2]];
        $module = explode('-', $comp)[0];
        $kind = $role !== '' ? $role : preg_replace('/s$/', '', $typeLabel);
        if ($title !== '') {
            $desc = $role !== '' ? $kind . ': ' . $title : $title;
        } else {
            $desc = $kind . ' – ' . (isset(self::HINT[$role]) ? self::HINT[$role] : 'released ABAP object');
        }
        $src = isset($r[8]) ? (int) $r[8] : 0;
        return array(
            'name'               => $r[0],
            'type'               => $type,
            'type_label'         => $typeLabel,
            'role'               => $role,
            'title'              => $title,
            'description'        => $desc,
            'module'             => $module,
            'module_name'        => isset($d['modules'][$module]) ? $d['modules'][$module] : $module,
            'module_area'        => isset($d['groupOf'][$module]) ? $d['groupOf'][$module] : 'Not assigned',
            'component'          => $comp,
            'software_component' => $d['swcs'][$r[3]],
            'state'              => $d['states'][$r[4]],
            'successor'          => isset($r[5]) && $r[5] !== '' ? $r[5] : null,
            'source'             => $d['sources'][$src],
        );
    }

    private static function index_of(array $list, $value)
    {
        foreach ($list as $i => $v) {
            if (strcasecmp($v, $value) === 0) {
                return $i;
            }
        }
        return -1;
    }

    private static function meta(array $d, $edition)
    {
        return array(
            'edition'             => $edition,
            'edition_label'       => $edition === 'private' ? 'SAP S/4HANA Cloud Private Edition' : 'SAP S/4HANA Cloud Public Edition',
            'released_objects_as_of' => $d['asOf'],
            'hub_catalogue_as_of' => $d['hubAsOf'],
            'source_page'         => home_url('/released-apis/'),
        );
    }

    private static function respond($body, $status = 200, array $headers = array())
    {
        $res = new WP_REST_Response($body, $status);
        $res->header('Cache-Control', 'public, max-age=3600');
        $res->header('Access-Control-Allow-Origin', '*');
        foreach ($headers as $k => $v) {
            $res->header($k, $v);
        }
        return $res;
    }

    // ----------------------------------------------------------- endpoints

    public static function list_items(WP_REST_Request $req)
    {
        $edition = $req['edition'];
        $d = self::data($edition);
        if (is_wp_error($d)) {
            return $d;
        }

        $q = strtolower(trim((string) $req['search']));
        $type = trim((string) $req['type']);
        $module = strtoupper(trim((string) $req['module']));
        $area = trim((string) $req['area']);
        $comp = strtoupper(trim((string) $req['component']));
        $state = trim((string) $req['state']);
        $source = trim((string) $req['source']);

        $typeIdx = $type !== '' ? self::index_of($d['types'], $type) : null;
        $stateIdx = $state !== '' ? self::index_of($d['states'], $state) : null;
        $sourceIdx = $source !== '' ? self::index_of($d['sources'], $source) : null;
        foreach (array('type' => $typeIdx, 'state' => $stateIdx, 'source' => $sourceIdx) as $k => $v) {
            if ($v === -1) {
                return new WP_Error('sap_bad_filter', sprintf('Unknown %s. See /wp-json/sap/v1/released-apis/facets for valid values.', $k), array('status' => 400));
            }
        }

        $compMatch = array();
        foreach ($d['comps'] as $ci => $c) {
            $m = explode('-', $c)[0];
            if ($module !== '' && $m !== $module) {
                continue;
            }
            if ($area !== '' && strcasecmp(isset($d['groupOf'][$m]) ? $d['groupOf'][$m] : 'Not assigned', $area) !== 0) {
                continue;
            }
            if ($comp !== '' && $c !== $comp && strpos($c, $comp . '-') !== 0) {
                continue;
            }
            $compMatch[$ci] = true;
        }
        $filterComp = $module !== '' || $area !== '' || $comp !== '';

        $hits = array();
        foreach ($d['order'] as $i) {
            $r = $d['rows'][$i];
            if ($filterComp && !isset($compMatch[$r[2]])) continue;
            if ($typeIdx !== null && $r[1] !== $typeIdx) continue;
            if ($stateIdx !== null && $r[4] !== $stateIdx) continue;
            if ($sourceIdx !== null && (isset($r[8]) ? (int) $r[8] : 0) !== $sourceIdx) continue;
            if ($q !== '' && strpos($d['lc'][$i], $q) === false) continue;
            $hits[] = $i;
        }

        $orderby = $req['orderby'];
        $dir = $req['order'] === 'desc' ? -1 : 1;
        if ($orderby !== 'name') {
        $key = function ($i) use ($d, $orderby) {
            $r = $d['rows'][$i];
            switch ($orderby) {
                case 'type':      return $d['types'][$r[1]];
                case 'module':
                case 'component': return $d['comps'][$r[2]];
                case 'state':     return sprintf('%02d', $r[4]);
                case 'source':    return sprintf('%02d', isset($r[8]) ? $r[8] : 0);
                default:          return '';
            }
        };
        usort($hits, function ($a, $b) use ($d, $key, $dir) {
            $c = strcmp($key($a), $key($b));
            if ($c === 0) {
                $c = strcmp($d['rows'][$a][0], $d['rows'][$b][0]);
            }
            return $c * $dir;
        });
        } elseif ($dir === -1) {
            $hits = array_reverse($hits);
        }

        $total = count($hits);
        $per = (int) $req['per_page'];
        $pages = max(1, (int) ceil($total / $per));
        $page = (int) $req['page'];
        $items = array();
        foreach (array_slice($hits, ($page - 1) * $per, $per) as $i) {
            $items[] = self::item($d, $d['rows'][$i]);
        }

        return self::respond(array(
            'meta'  => self::meta($d, $edition) + array('total' => $total, 'page' => $page, 'per_page' => $per, 'total_pages' => $pages),
            'items' => $items,
        ), 200, array('X-WP-Total' => $total, 'X-WP-TotalPages' => $pages));
    }

    public static function single(WP_REST_Request $req)
    {
        $edition = $req['edition'];
        $d = self::data($edition);
        if (is_wp_error($d)) {
            return $d;
        }
        $name = strtoupper(rawurldecode((string) $req['name']));
        if (empty($d['byName'][$name])) {
            return new WP_Error('sap_not_found', 'No released object with this name in the ' . $edition . ' edition.', array('status' => 404));
        }
        $items = array();
        foreach ($d['byName'][$name] as $i) {
            $items[] = self::item($d, $d['rows'][$i]);
        }
        return self::respond(array('meta' => self::meta($d, $edition), 'items' => $items));
    }

    public static function facets(WP_REST_Request $req)
    {
        $edition = $req['edition'];
        $d = self::data($edition);
        if (is_wp_error($d)) {
            return $d;
        }
        $types = $modules = $areas = $states = $sources = array();
        foreach ($d['rows'] as $r) {
            $t = $d['types'][$r[1]];
            $m = explode('-', $d['comps'][$r[2]])[0];
            $a = isset($d['groupOf'][$m]) ? $d['groupOf'][$m] : 'Not assigned';
            $types[$t] = (isset($types[$t]) ? $types[$t] : 0) + 1;
            $modules[$m] = (isset($modules[$m]) ? $modules[$m] : 0) + 1;
            $areas[$a] = (isset($areas[$a]) ? $areas[$a] : 0) + 1;
            $st = $d['states'][$r[4]];
            $states[$st] = (isset($states[$st]) ? $states[$st] : 0) + 1;
            $so = $d['sources'][isset($r[8]) ? (int) $r[8] : 0];
            $sources[$so] = (isset($sources[$so]) ? $sources[$so] : 0) + 1;
        }
        arsort($types);
        arsort($modules);
        arsort($areas);
        $out = function ($counts, $labels = null) {
            $list = array();
            foreach ($counts as $k => $n) {
                $row = array('value' => (string) $k, 'count' => $n);
                if ($labels !== null) {
                    $row['label'] = isset($labels[$k]) ? $labels[$k] : (string) $k;
                }
                $list[] = $row;
            }
            return $list;
        };
        return self::respond(array(
            'meta'    => self::meta($d, $edition) + array('total' => count($d['rows']), 'components' => count($d['comps'])),
            'types'   => $out($types, $d['typeLabels']),
            'modules' => $out($modules, $d['modules']),
            'areas'   => $out($areas),
            'states'  => $out($states),
            'sources' => $out($sources),
        ));
    }

    public static function export(WP_REST_Request $req)
    {
        $edition = $req['edition'];
        $d = self::data($edition);
        if (is_wp_error($d)) {
            return $d;
        }
        $items = array();
        foreach ($d['order'] as $i) {
            $items[] = self::item($d, $d['rows'][$i]);
        }
        return self::respond(array('meta' => self::meta($d, $edition) + array('total' => count($items)), 'items' => $items));
    }
}

SAP_Released_APIs_REST::init();
