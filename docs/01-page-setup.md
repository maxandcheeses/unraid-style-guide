# Page setup

## The .page file

A plugin's page is a `.page` file under `/usr/local/emhttp/plugins/<plugin>/`: a header, a `---` line, then PHP and
HTML. Under Settings, User Utilities:

```
Menu="Utilities"
Title="My Plugin"
Icon="puzzle-piece"
Markdown="false"
---
<?php $mpCsrf = $var['csrf_token'] ?? ''; ?>
```

- The file name sets the URL: `MyPlugin.page` is `/Settings/MyPlugin`. Changing it breaks bookmarks and the .plg's
  `launch` attribute, so pick it once.
- `Icon` is a Font Awesome 4.7 name without `fa-`. Use the same icon in the .plg's `icon` attribute.
- `Markdown="false"`: otherwise Unraid runs the page through Markdown and mangles indented HTML.
- `$var['csrf_token']` is Unraid's token for this session. Every POST must send it ([backend](07-backend.md)).

## Scope everything

Everything goes inside one root element whose id is the plugin's name:

```html
<div id="my-plugin"> ... the whole page ... </div>
```

- Every CSS rule starts with `#my-plugin` so nothing restyles Unraid's own page (or another plugin's), and so your
  rules win over the theme's without `!important`.
- Every class has a short prefix (`mp-`), so two plugins on one page can't collide.
- All JavaScript lives in one IIFE (`(function () { 'use strict'; ... })();`) and finds elements inside the root
  (`root.querySelector`), never with global ids alone.

## Load the kit

Ship the CSS and JS as files in the package and load them with `autov`, which adds the file's modification time to
the URL so browsers don't keep an old copy after an update:

```html
<link type="text/css" rel="stylesheet" href="<?autov('/plugins/my-plugin/css/unraid-plugin.css')?>">
<script src="<?autov('/plugins/my-plugin/js/unraid-plugin.js')?>"></script>
```

Inline `<style>` and `<script>` in the .page work too (simpler for a small plugin). Either way, rename:

```bash
sed -i -e 's/#my-plugin/#your-plugin/g' -e 's/\.mp-/.yp-/g' -e 's/"mp-/"yp-/g' -e "s/'mp-/'yp-/g" \
       -e 's/ mp-/ yp-/g' -e 's/MyPluginUI/YourPluginUI/g' css/unraid-plugin.css js/unraid-plugin.js
```

Then check nothing with the old prefix is left: `grep -rn 'mp-\|my-plugin' .`

## What Unraid already provides

Available on every webGUI page, so don't bundle your own copies:

| What | Use it for |
|---|---|
| jQuery | Unraid's own widgets need it. Your code can use plain DOM. |
| SweetAlert 1 (`swal`) | yes/no prompts and alerts ([dialogs](components/dialogs.md)) |
| Font Awesome 4.7 (`fa fa-...`) | every icon |
| jquery.filetree (`fileTreeAttach`) | folder pickers ([forms](components/forms.md)); load `/webGui/styles/jquery.filetree.css` and `/webGui/javascript/jquery.filetree.js` with `autov` |
| The theme's styles for `dl/dt/dd`, inputs, selects, buttons | all form layout ([layout](03-layout.md)) |

## Starting a new plugin

Copy `templates/MyPlugin.page`, `css/`, `js/` and `php/` (as `include/`) into
`source/<plugin>/usr/local/emhttp/plugins/<plugin>/`, rename, and package it ([packaging](08-packaging.md)).
