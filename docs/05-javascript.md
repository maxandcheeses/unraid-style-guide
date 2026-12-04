# JavaScript

## Structure

One IIFE per page, `'use strict'`, plain functions. No framework, no build step: the .page is served as is, and
Unraid ships jQuery, SweetAlert 1 and Font Awesome, nothing more to rely on.

```js
(function () {
  'use strict';
  var root = document.getElementById('my-plugin');
  var ui = MyPluginUI(root, { url: '/plugins/my-plugin/include/exec.php', csrf: <?= json_encode($mpCsrf) ?>, title: 'My Plugin' });
  var $ = ui.$, esc = ui.esc, state = { items: [], settings: null };
  ...
})();
```

`ui` is the kit's helper object ([`js/unraid-plugin.js`](../js/unraid-plugin.js)); each component doc names the
helper it uses.

## State and rendering

- One `state` object holds the last status from the backend. `render()` draws everything from it.
- Build HTML as strings and set `innerHTML` once per list. **Every** value from the backend or the user goes
  through `esc()` first; text that needs no markup goes in with `textContent`.
- Event handlers are delegated: one listener on the list, `ev.target.closest('[data-act]')` to find what was
  clicked. Then redrawing the list never loses handlers.

## Polling without clobbering

```js
function refresh() { return ui.api('status', null, true).then(function (s) { state = s; render(); }); }
setInterval(function () { if (!document.hidden) refresh(); }, 30000);
```

`render()` must leave alone anything someone is using:
- a settings section with unsaved changes (`if (!section.dirty) section.load();`);
- the editor: it is never re-created or moved; the cards are drawn around it ([editor](components/editor.md));
- a card being dragged (`if (!root.querySelector('.mp-card.mp-dragging')) drawItems();`);
- open menus are closed by scrolling or resizing, not by a refresh.

Poll faster (every 2 s or so) only while something is running, and stop when it ends.

## The API helper

```js
ui.api('status', null, true)                    // GET exec.php?action=status
ui.api('save-item', { NAME: 'Garage' })         // POST, with csrf_token added
  .then(function (r) { ... })
  .catch(function (e) { ui.alertBox(e.message); });
```

It rejects with the backend's `{error}` message, or "bad response (500)" when the reply isn't JSON. Show that message
to the user (it's written for them, [backend](07-backend.md)).

## Remembering view choices

Choices about how the page looks in this browser (a folded block, a sort order in a dialog) go in `localStorage`,
wrapped in `try` (it throws in some private modes). Choices that affect how the plugin works go to the backend.

## Keyboard shortcuts

Shortcuts belong to the thing that has focus or is open (a dialog, a player), never the whole page: Unraid and the
browser have their own. Check `ev.target` isn't a text field, ignore events with Ctrl, Cmd or Alt, and show each
shortcut in its button's title ("Play (Space)"). If there are many, let users change them in a compact settings row.
