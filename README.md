# Unraid plugin style guide

How Unraid plugin pages should look and behave, so a plugin feels like part of Unraid's own webGUI: layout, cards,
dropdowns, buttons, settings sections, editors, menus, dialogs, tooltips, status, and the PHP and packaging that go
with them. It is written for people and for AI coding agents building Unraid plugins, and agents are expected to
keep it up to date (see [AGENTS.md](AGENTS.md)).

Everything here was first built and checked in a real plugin running on Unraid 7 (Settings, User Utilities), on the
white and black themes, on desktop and phone. The patterns are generic: no names from that plugin are required.

## Start here

1. Read [Principles](docs/00-principles.md): five rules that decide most questions.
2. Copy the kit into your plugin (see [Page setup](docs/01-page-setup.md)):
   - [`css/unraid-plugin.css`](css/unraid-plugin.css): every style, scoped under one id
   - [`js/unraid-plugin.js`](js/unraid-plugin.js): the behaviour (API calls, menus, Apply/Reset, field errors, reorder, ...)
   - [`php/common.php`](php/common.php) and [`php/exec.php`](php/exec.php): the JSON backend the page talks to
   - [`templates/MyPlugin.page`](templates/MyPlugin.page): a working page that uses all of it
3. Rename the placeholders: `my-plugin` (your plugin's name), `mp-` (a short class prefix), `MyPluginUI`.
4. Before calling a change done, go through the [checklist](docs/09-checklist.md).

To see the kit without a server: `python3 -m http.server` in this folder, then open
<http://localhost:8000/examples/preview.html>. It runs the starter page against a fake backend, with an
approximation of Unraid's theme (Light / dark at the top right). It is only an approximation: always check on a
real server too.

## Contents

Foundations

- [Principles](docs/00-principles.md)
- [Page setup](docs/01-page-setup.md): the .page file, scoping, loading the kit, CSRF
- [Tokens](docs/02-tokens.md): colours, greys, spacing, radii, shadows, layers
- [Layout](docs/03-layout.md): the page width, sections, the label/field grid, help text, buttons, folding blocks
- [Writing](docs/04-writing.md): labels, help, errors, confirmations, release notes
- [JavaScript](docs/05-javascript.md): one IIFE, state, polling without clobbering edits, the API helper
- [Accessibility and touch](docs/06-accessibility-touch.md)
- [Backend](docs/07-backend.md): exec.php, config files, validation, running scripts, serving files
- [Packaging](docs/08-packaging.md): the .plg, building, MD5s, Community Applications, releases
- [Checklist](docs/09-checklist.md)

Components

- [Cards](docs/components/cards.md): one card per item, with status, actions and a kebab menu
- [Buttons](docs/components/buttons.md): text buttons, icon buttons, link buttons, button rows
- [Form fields](docs/components/forms.md): dropdowns, numbers, checkboxes, radios, folder pickers, "use the global ..."
- [Settings sections](docs/components/settings-sections.md): Apply and Reset per section
- [Editor](docs/components/editor.md): add, edit and duplicate, attached under the card it edits
- [Menus](docs/components/menus.md): kebab menus and right-click menus
- [Dialogs](docs/components/dialogs.md): modal windows, yes/no prompts, alerts
- [Tooltips](docs/components/tooltips.md)
- [Status](docs/components/status.md): pills, colours, bars, problems
- [Tables](docs/components/tables.md): compact tables inside a field column
- [Trees and lists](docs/components/tree.md): file browsers and long lists in a dialog
- [Reordering](docs/components/reorder.md): drag and drop, and the keyboard

## Repository layout

```
css/unraid-plugin.css      the stylesheet (copy into a plugin)
js/unraid-plugin.js        the helpers (copy into a plugin)
php/                       backend templates: common.php, exec.php
templates/MyPlugin.page    a complete starter page using all of the above
examples/                  preview.html (generated), unraid-shim.css (theme approximation), mock-api.js (fake backend)
tools/check.sh             consistency checks: run before finishing a change
tools/build-preview.py     rebuilds examples/preview.html from the template
docs/                      the guide
CHANGELOG.md               what changed in the guide, newest first
```
