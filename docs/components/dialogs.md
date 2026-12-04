# Dialogs

## Yes / no and alerts: SweetAlert

Unraid ships SweetAlert 1 (`swal`). Use it for questions and errors so they look like Unraid's own.

```js
ui.confirmBox('Delete item?', 'Delete Front cameras? Its settings are removed; its files are not touched.', 'Delete', function () { … });
ui.alertBox(e.message);
```

- The confirm button says the verb with its key, the cancel button says Cancel with its key: "Delete (Y)",
  "Cancel (N)". Y or Enter says yes, N or Esc says no (Enter on a focused Cancel means no). The helper wires this.
- Ask only before what can't be undone, and say exactly what goes and what stays ([writing](../04-writing.md)).
- Both helpers fall back to the browser's own boxes if SweetAlert isn't there.

## Windows: the modal dialog

For a task that needs room (browsing files, a player, a long result):

```html
<div class="mp-modal" id="mp-browse" role="dialog" aria-modal="true" aria-labelledby="mp-b-title">
  <div class="mp-dialog">
    <div class="mp-dlg-head"><h3 id="mp-b-title">Browse Front cameras <span class="mp-sub mp-path">/mnt/pool/cameras</span></h3>
      <button type="button" class="mp-dlg-x" title="Close (Esc)" aria-label="Close">&times;</button></div>
    <div class="mp-dlg-tools"> toolbar: small buttons, a sort dropdown, filters </div>
    <div class="mp-dlg-body"> the content: scrolls </div>
    <div class="mp-dlg-foot"><span class="mp-grow mp-sub">3 selected: 1.2 GB</span>
      <input type="button" value="Delete selected"><input type="button" value="Close"></div>
  </div>
</div>
```

Open with `classList.add('open')`, close with `remove('open')`.

- Up to 1000px wide (94% of the window) and 88% of its height; the body scrolls, the head and foot stay.
- The background is `var(--background-color)`, the theme's own, so it reads on every theme.
- Esc closes it (unless a menu or a yes/no prompt inside it is open: close that first). The × closes it. A click on
  the dark backdrop doesn't: it's too easy to lose work by accident.
- The footer: status on the left (`mp-grow`), actions on the right, Close last.
- A second dialog over the first (a player opened from a browser) uses the next layer (z-index 9001).
- On a phone it fills the screen, and footer buttons go two by two.

## Kit

CSS: `mp-modal`, `mp-dialog`, `mp-dlg-head`, `mp-dlg-x`, `mp-dlg-tools`, `mp-dlg-body`, `mp-dlg-foot`. JS:
`ui.confirmBox`, `ui.alertBox`.
