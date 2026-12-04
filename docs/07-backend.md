# Backend

The page talks to one JSON endpoint, `include/exec.php` ([`php/exec.php`](../php/exec.php)), with shared code in
`include/common.php` ([`php/common.php`](../php/common.php)).

## The endpoint

- `GET exec.php?action=status` returns everything the page draws, in one reply.
- One `action` per thing the page can do; anything that changes state is a **POST**.
- Success: a JSON object (`{"ok": true, ...}`). Failure: `{"error": "a sentence for people"}` with a 4xx or 5xx
  status, via `fail()`. The page shows the message as is, so write it for the user and name the field
  ([writing](04-writing.md)).
- Document every action and its parameters in a comment at the top of exec.php.

## CSRF

Unraid's `local_prepend.php` checks `csrf_token` on every POST to the webGUI before your PHP runs, and rejects a
POST without a valid one. So: send it with every POST (the `ui.api` helper does), and never change state on a GET.
The page gets the token from `$var['csrf_token']`.

## Where files go

| Path | What |
|---|---|
| `/boot/config/plugins/<plugin>/` | settings and anything that must survive a reboot. It is the USB flash drive: write only when something changes, never on a timer |
| `/usr/local/emhttp/plugins/<plugin>/` | the installed code (from the package). Rebuilt on every boot: never write here |
| `/var/run/<plugin>/` | locks, pids, output of background runs (RAM) |
| `/var/log/<plugin>.log` | the plugin's log (RAM, cleared on reboot) |

## Config files

`KEY="value"`, one per line, read by `read_conf()` and written by `write_conf()`:

- **Parse, never execute.** Don't `include` a config in PHP or `source` it in a shell script: a value with `$(...)`
  in it would run. The shell side parses the same format with a regex too, accepting only known keys.
- Only keys in the defaults array are read or written; unknown keys are ignored.
- Values can't contain `"` or line breaks: `write_conf` refuses them rather than escaping.
- Write to a temporary file and rename it, so a reader never sees half a file.

## Validation

- Validate every value on save, posted or not (a bad value already on disk is refused too).
- When a shell script reads the same settings, its validators must match the PHP ones exactly: keep both regexes
  side by side and test them against the same list of good and bad values (a parity test).
- PHP patterns that check a whole value end in `$/D`, so a trailing newline doesn't pass `$`.
- Items have an **ID** (file name, URL parameter, command-line argument: `^[a-z0-9][a-z0-9_-]*$`, never changes)
  and a **name** (what people see, editable). Make a new ID from the name as a slug, unique with `-2`, `-3`.
  Check names are unique, ignoring case.

## Running commands

```php
exec(escapeshellarg(SCRIPT) . ' ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>&1', $out, $rc);
```

Every argument through `escapeshellarg`. Long jobs run in the background
(`setsid nohup … > /var/run/<plugin>/<id>.out 2>&1 < /dev/null &`) and the page polls their output; take a lock
(`flock`) so the same job can't run twice.

## Paths from the page

A path the page sends (a file to delete or serve) is relative to a folder the item owns:
1. reject absolute paths, `.` and `..` parts and empty parts (`valid_item`);
2. join it to the folder, refuse it if it is a symlink, `realpath()` it, and check the result is still inside the
   folder (`strpos($real, "$dir/") === 0`);
3. only then touch it.

Never accept a whole path from the page for something destructive.

## Serving files to the browser

To show a picture or play a video from the array, stream it from a PHP file (with byte ranges, so seeking works),
read-only, after the path checks above. Send:

- a fixed `Content-Type` per allowed extension (a list of video and image types; no SVG, which can hold scripts);
- `X-Content-Type-Options: nosniff`, so the browser never guesses a type;
- `Content-Security-Policy: default-src 'none'; sandbox`, so even opened on its own the file can't run a script;
- `session_write_close()` before streaming, or every other request from the page waits for the stream to finish.

## Schedules

Write cron lines to `/boot/config/plugins/<plugin>/<plugin>.cron` and run `update_cron`. Unraid merges the cron
files of installed plugins (those listed in `/var/log/plugins`). If many items run on one schedule, write one line
that runs them all, each as its own process, so one failing can't stop the rest.

## Notifications

Send through Unraid's own notifier
(`/usr/local/emhttp/webGui/scripts/notify -e <plugin> -s <subject> -d <description> -i normal|warning|alert`), so
they reach the browser, email and agents the user set up. Let users choose which kinds they get.
