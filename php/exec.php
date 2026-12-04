<?php
/* my-plugin webGUI backend: one JSON endpoint the page calls with ui.api(action, data, get). See docs/07-backend.md.
 *   GET  action=status            everything the page draws: settings, items, log tail
 *   POST action=save-settings     any subset of DEFAULTS' keys; each validated
 *   POST action=...               one action per thing the page can do
 * Replies: {...} on success, {"error": "a sentence for people"} with a 4xx/5xx status on failure.
 * POSTs need csrf_token: Unraid's local_prepend.php checks it before this file runs, so a POST without it never
 * reaches here. Anything that changes state must be a POST. */
header('Content-Type: application/json');
require_once __DIR__ . '/common.php';

const LOG_TAIL = 200;

$action = $_REQUEST['action'] ?? '';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if (in_array($action, ['save-settings', 'save-item', 'delete-item', 'clear-log'], true) && !$post) fail('POST required', 405);

function item_ids() {
    $ids = array_map(function ($f) { return basename($f, '.cfg'); }, glob(ITEM_DIR . '/*.cfg') ?: []);
    $ids = array_values(array_filter($ids, function ($i) { return preg_match(RE_ID, $i); }));
    // The saved order first, then any not in it (new ones go to the bottom), by ID.
    $rank = array_flip(array_filter(explode(',', read_conf(CFG_FILE, DEFAULTS)['ORDER'])));
    usort($ids, function ($a, $b) use ($rank) {
        $ra = $rank[$a] ?? PHP_INT_MAX; $rb = $rank[$b] ?? PHP_INT_MAX;
        return $ra === $rb ? strcmp($a, $b) : $ra <=> $rb;
    });
    return $ids;
}
function set_order($ids) { $g = read_conf(CFG_FILE, DEFAULTS); $g['ORDER'] = implode(',', $ids); write_conf(CFG_FILE, $g, DEFAULTS); }
/* What is wrong with an item's settings, as a sentence ('' = nothing). The page shows it under the field it names. */
function item_problem($c) {
    if (!valid_label($c['NAME'])) return 'Invalid name: up to 80 characters, without quotes, \\, ` or $';
    if (!in_array($c['ENABLED'], ['yes', 'no'], true)) return 'Invalid enabled value';
    if ($c['FOLDER'] === '' || !preg_match('#^/mnt/[^/]+/.+#', $c['FOLDER'])) return 'Choose a folder inside a disk or pool: /mnt/<disk or pool>/<folder>';
    if ($c['SCHEDULE'] !== 'global' && !preg_match(RE_CRON, $c['SCHEDULE'])) return "Invalid schedule '{$c['SCHEDULE']}'";
    if (!valid_int($c['KEEP'], 0, 3650)) return 'Keep must be a number of days from 0 to 3650';
    return '';
}

switch ($action) {
case 'status':
    $log = @file(LOG, FILE_IGNORE_NEW_LINES) ?: [];
    echo json_encode([
        'now' => time(),
        'settings' => read_conf(CFG_FILE, DEFAULTS),
        'items' => array_map(function ($id) {
            $c = read_conf(ITEM_DIR . "/$id.cfg", ITEM_DEFAULTS);
            return ['id' => $id, 'cfg' => $c, 'problem' => item_problem($c)];
        }, item_ids()),
        'log' => implode("\n", array_slice($log, -LOG_TAIL)),
    ]);
    break;

case 'save-settings':
    $g = read_conf(CFG_FILE, DEFAULTS);
    foreach (DEFAULTS as $k => $_) if (isset($_POST[$k])) $g[$k] = (string)$_POST[$k];
    // Validate every key, whether posted or not: a bad value on disk is refused too, never silently kept.
    if (!in_array($g['LOG_LEVEL'], ['errors', 'warnings', 'all'], true)) fail('Invalid log level');
    if (!in_array($g['BROWSE_SORT'], ['oldest', 'newest'], true)) fail('Invalid sort order');
    if (strlen($g['ORDER']) > 4000 || ($g['ORDER'] !== '' && !preg_match('/^[a-z0-9_-]+(,[a-z0-9_-]+)*$/D', $g['ORDER']))) fail('Invalid order');
    write_conf(CFG_FILE, $g, DEFAULTS);
    echo json_encode(['ok' => true]);
    break;

case 'save-item':
    $new = ($_POST['NEW'] ?? '') === '1';
    $id = (string)($_POST['ID'] ?? '');
    $c = $new ? ITEM_DEFAULTS : null;
    if (!$new) {
        if (!preg_match(RE_ID, $id) || !is_file(ITEM_DIR . "/$id.cfg")) fail('No such item', 404);
        $c = read_conf(ITEM_DIR . "/$id.cfg", ITEM_DEFAULTS);
    }
    foreach (ITEM_DEFAULTS as $k => $_) if (isset($_POST[$k])) $c[$k] = (string)$_POST[$k];
    if (($p = item_problem($c)) !== '') fail(ucfirst($p));
    foreach (item_ids() as $other)   // names are unique, ignoring case
        if ($other !== $id && strcasecmp(read_conf(ITEM_DIR . "/$other.cfg", ITEM_DEFAULTS)['NAME'], $c['NAME']) === 0) fail("Another item is already named {$c['NAME']}");
    if ($new) {   // the ID: the name as a slug, made unique with -2, -3, ...
        $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($c['NAME'])), '-') ?: 'item';
        $base = substr($base, 0, 56); $id = $base;
        for ($n = 2; is_file(ITEM_DIR . "/$id.cfg"); $n++) $id = "$base-$n";
    }
    write_conf(ITEM_DIR . "/$id.cfg", $c, ITEM_DEFAULTS);
    if ($new) { $ids = item_ids(); set_order(array_merge(array_diff($ids, [$id]), [$id])); }   // new ones go to the bottom
    echo json_encode(['ok' => true, 'id' => $id]);
    break;

case 'delete-item':
    $id = (string)($_POST['ID'] ?? '');
    if (!preg_match(RE_ID, $id) || !is_file(ITEM_DIR . "/$id.cfg")) fail('No such item', 404);
    @unlink(ITEM_DIR . "/$id.cfg");
    set_order(array_values(array_diff(item_ids(), [$id])));
    echo json_encode(['ok' => true]);
    break;

case 'clear-log':
    @file_put_contents(LOG, '');
    echo json_encode(['ok' => true]);
    break;

default:
    fail('unknown action');
}
