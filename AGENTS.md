# AGENTS.md

Guidance for AI coding agents. This repository is a **style guide for Unraid plugins**: docs, plus a kit (CSS, JS,
PHP, a starter page) that plugins copy. Use it when building or changing any Unraid plugin page, and update it when
you learn something a future plugin should know.

## Using the guide in a plugin

- Before writing or restyling a plugin page, read [docs/00-principles.md](docs/00-principles.md) and the docs for
  the components you are about to touch. Prefer copying from the kit over writing new styles.
- Copy `css/unraid-plugin.css` and `js/unraid-plugin.js` into the plugin, then rename `#my-plugin`, `mp-` and
  `MyPluginUI` (docs/01-page-setup.md). Don't link to this repository from a plugin: plugins must work offline and
  on their own.
- If the plugin needs something the guide doesn't cover, build it in the guide's style (tokens, layout, writing), then
  add it here (below).
- Finish with [docs/09-checklist.md](docs/09-checklist.md), including checking the real page on an Unraid server
  when one is available.

## Updating the guide

Update it when, while working on a plugin, you:
- find a pattern that worked well and is reusable (a component, a behaviour, a backend rule);
- fix a bug in something the kit provides (fix it here too, so the next plugin doesn't copy the bug);
- learn a fact about Unraid's webGUI that a plugin author needs (how its theme styles an element, what it ships,
  what it checks).

How:
1. Keep it generic. No plugin names, server names, share names, paths from someone's server, emails, tokens or
   screenshots of real data. Use `my-plugin`, `mp-`, "item", `/mnt/pool/...`.
2. Change the kit and the docs together. A component's doc shows its markup and names the CSS classes and JS helper
   it uses; when you change one, change the other. If the starter page should show it, add it to
   `templates/MyPlugin.page` and run `python3 tools/build-preview.py`.
3. Say why. Every rule in the docs gives its reason in a sentence ("…because Unraid's theme draws the arrow over the
   text otherwise"). Rules without reasons get broken.
4. Record facts only when checked. Write what you saw on a real server (and which Unraid version), not what you
   assume. Mark anything unverified as such.
5. Don't break plugins that already copied the kit: keep class names and helper signatures. If one must change, say
   so in CHANGELOG.md under **Breaking**, with how to update.
6. Add a line to `CHANGELOG.md` (newest first, dated `YYYY-MM-DD`).
7. Run `bash tools/check.sh` and fix what it reports.

Keep docs short: a rule, its reason, the markup, the classes, the helper. No essays.

## Rules for the kit itself

- CSS: every selector starts with `#my-plugin` (check.sh enforces it). Neutral colours are `rgba(128,128,128,a)` so
  they work on every theme; accents only from docs/02-tokens.md. Every `select` keeps 22px right padding.
- JS: plain ES5-style functions, no build step, no dependencies beyond what Unraid ships (jQuery, SweetAlert 1, Font
  Awesome 4.7). Everything inserted with `innerHTML` goes through `esc()`.
- PHP: config files are parsed as data, never included or sourced; every state change is a POST (Unraid checks the
  CSRF token); shell arguments go through `escapeshellarg`.

## Checks before finishing

```bash
bash tools/check.sh          # scoping, syntax (JS; PHP via php or Docker), preview up to date, doc links, no emails
python3 tools/build-preview.py   # after changing templates/MyPlugin.page
```

Look at `examples/preview.html` in a browser after visual changes, in light and dark (`python3 -m http.server`).
