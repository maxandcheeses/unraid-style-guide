<?php
/* Shared by the plugin's PHP endpoints: paths, defaults, and the config reader and writer. Sends no output.
 * Rename my-plugin. See docs/07-backend.md. */

const PLUGIN   = 'my-plugin';
const CFG_DIR  = '/boot/config/plugins/' . PLUGIN;          // the flash drive: survives reboots, keep writes rare
const CFG_FILE = CFG_DIR . '/' . PLUGIN . '.cfg';
const SCRIPT   = '/usr/local/emhttp/plugins/' . PLUGIN . '/scripts/' . PLUGIN;   // the engine, if there is one
const RUN_DIR  = '/var/run/' . PLUGIN;                       // RAM: locks, pids, output of background runs
const LOG      = '/var/log/' . PLUGIN . '.log';              // RAM too: cleared on reboot

/* Every setting with its default. Only these keys are ever read or written. */
const DEFAULTS = [
    'LOG_LEVEL'  => 'warnings',
    'BROWSE_SORT' => 'oldest',
    'ORDER'      => '',          // item IDs, comma-separated: the order of the cards (drag to reorder)
];

/* One file per item (a job, a share rule, ...): ITEM_DIR/<id>.cfg, with these keys. The ID is the file name and never
 * changes; NAME is what people see and can edit. */
const ITEM_DIR = CFG_DIR . '/items';
const ITEM_DEFAULTS = [
    'NAME'     => '',
    'ENABLED'  => 'yes',
    'FOLDER'   => '',
    'SCHEDULE' => 'global',
    'KEEP'     => '7',
];

/* KEY="value" lines, parsed as data: never include, source or eval a config file. Unknown keys are ignored. The
 * shell side parses the same format with the same rule (docs/07-backend.md). */
function read_conf($file, $defaults) {
    $c = $defaults;
    foreach (@file($file, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
        if (!preg_match('/^\s*([A-Z_]+)=(.*)$/', $line, $m) || !array_key_exists($m[1], $defaults)) continue;
        $v = $m[2];
        if (preg_match('/^"(.*)"$/', $v, $q) || preg_match("/^'(.*)'$/", $v, $q)) $v = $q[1];
        $c[$m[1]] = $v;
    }
    return $c;
}

/* Written whole, to a temporary file then renamed, so a reader never sees half a file. Values may not hold a quote
 * or a line break (then the format would break), so refuse them rather than escape them. */
function write_conf($file, $c, $defaults) {
    @mkdir(dirname($file), 0755, true);
    $out = '';
    foreach ($defaults as $k => $_) {
        $v = (string)($c[$k] ?? $defaults[$k]);
        if (preg_match('/["\n\r]/', $v)) fail("Invalid character in $k");
        $out .= $k . '="' . $v . "\"\n";
    }
    $tmp = $file . '.tmp';
    if (file_put_contents($tmp, $out) === false || !rename($tmp, $file)) fail('could not write ' . $file, 500);
}

/* An error the page shows as is: write it as a sentence for people ("Invalid schedule '...'"), not a code. */
function fail($msg, $code = 400) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['error' => $msg]);
    exit;
}

/* Run the engine with arguments, each one escaped. Never build a command line from unescaped input. */
function script($args) {
    exec(escapeshellarg(SCRIPT) . ' ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>&1', $out, $rc);
    return ['ok' => $rc === 0, 'output' => implode("\n", $out)];
}

/* Validators that match the engine's exactly (keep a parity test). Patterns that check a whole value end in $/D, so a
 * trailing newline can't slip past $. */
const RE_ID   = '/^[a-z0-9][a-z0-9_-]{0,63}$/D';
const RE_CRON = '/^(disabled|[0-9*\/,-]+(\s+[0-9*\/,-]+){4})$/D';
function valid_int($v, $min, $max) { return is_string($v) && preg_match('/^\d{1,9}$/D', $v) && (int)$v >= $min && (int)$v <= $max; }
/* A display name: what people type, shown everywhere; the ID (file names, URLs, the command line) never changes. */
function valid_label($s) {
    return is_string($s) && $s !== '' && strlen($s) <= 80 && $s === trim($s) && !preg_match('/[\x00-\x1f\x7f"\\\\`$]/', $s);
}
/* A path relative to a folder: no absolute paths, no . or .. parts, no empty parts. Also resolve it with realpath()
 * and check the result is still inside the folder before touching it. */
function valid_item($p) {
    return is_string($p) && $p !== '' && $p[0] !== '/' && !preg_match('/[\n\0]/', $p)
        && strpos("/$p/", '/../') === false && strpos("/$p/", '/./') === false && strpos($p, '//') === false;
}
