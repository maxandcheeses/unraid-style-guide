# Menus

One look and one behaviour for both kinds: the **kebab** menu on a card (opens under the ⋮ button), and the
**right-click** menu on a row (opens at the pointer, or on press and hold).

```html
<div class="mp-menu" id="mp-menu" role="menu"></div>   <!-- once, inside the root -->
```
```js
var menu = ui.menu($('#mp-menu'));
// kebab
menu.openAt(button, menu.item('edit', 'fa-pencil', 'Edit') + menu.item('duplicate', 'fa-clone', 'Duplicate') + '<hr>' +
  menu.item('delete', 'fa-trash', 'Delete', running, running ? 'Stop it first' : '', 'mp-danger'),
  function (act) { itemAction(id, act); });
// right-click
list.addEventListener('contextmenu', function (ev) {
  var row = ev.target.closest('[data-path]'); if (!row) return;
  ev.preventDefault(); openRowMenu(row, ev.clientX, ev.clientY);     // calls menu.openPoint(x, y, html, onPick)
});
ui.longPress(list, '[data-path]', openRowMenu);                      // touch: press and hold
```

## Rules

- Items: an icon (Font Awesome, fixed width) and a verb phrase. Groups separated by `<hr>`; the destructive item last,
  after a divider, with `mp-danger` (red on hover).
- Show items that can't apply now **greyed out with the reason as a tooltip** (`menu.item(act, icon, label, true, why)`),
  rather than hiding them: people learn what exists and why it's off. Greyed-out items use the class `mp-off`
  and `aria-disabled`, not `disabled`, so their tooltip still shows.
- A right-click menu may start with a grey heading naming the row (`<div class="mp-menu-head">name</div>`), and
  highlights the row it's for (`mp-menu-on`) while open.
- Placement: a kebab menu right-aligns under its button and flips above it near the bottom of the window; a
  right-click menu opens at the pointer and flips to stay on screen.
- An on/off state is one item whose label says what choosing it does now: **Disable** while on, **Enable** while
  off (`fa-pause` / `fa-play`), never both. It changes only that one setting, keeps any open editor in step, and is
  greyed (with the reason) when turning on would be refused.
- An item that works but won't do what people may expect (enabling a job that still can't run): keep it enabled,
  colour it red, and put an info icon at the right end (`fa-info-circle`, pushed right with `margin-left: auto`) with
  the explanation as the item's tooltip. Use the same icon, uncoloured, on an item with a side effect worth knowing
  (disabling a broken job also silences its error notifications).
- Keyboard: the first enabled item is focused on open; Up and Down move (wrapping); Esc or Tab closes.
- Closes on: choosing an item, a pointer press outside, scrolling, resizing, the window losing focus. Clicking the
  kebab again closes it.
- The handler runs after the menu closes, so it can open a dialog.

## Kit

CSS: `mp-menu`, `mp-menu-head`, `mp-off`, `mp-danger`, `mp-menu-on`. JS: `ui.menu`, `ui.longPress`.
