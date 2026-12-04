# Settings sections

Settings that apply to the whole plugin live in the folding **Settings** block, one section per topic. Each section
has its own **Apply** and **Reset**, so a change takes effect only when the user says so, and one section's
unsaved change doesn't hold up another's.

```html
<div class="mp-section mp-head"><span class="mp-grow">Browse</span></div>
<div class="mp-intro">How Browse lists files, for all items.</div>
<dl><dt>Sort by default:</dt><dd><select id="mp-sort"><option value="oldest">Oldest first</option><option value="newest">Newest first</option></select>
  <span class="mp-help">the order Browse opens in</span></dd></dl>
<dl><dt>&nbsp;</dt><dd><div class="mp-nbtns"><input type="button" id="mp-br-apply" value="Apply" disabled><input type="button" id="mp-br-reset" value="Reset" disabled></div></dd></dl>
```
```js
var browse = ui.section({
  id: 'mp-br',                                         // finds #mp-br-apply and #mp-br-reset
  fields: [['#mp-sort', 'BROWSE_SORT', function (g) { return g.BROWSE_SORT || 'oldest'; }]],
  settings: function () { return state.settings; },   // what is saved
  save: function (data) { return ui.api('save-settings', data); },
  saved: refresh                                       // after a successful Apply
});
// in render(): if (!browse.dirty) browse.load();
```

## Behaviour

- Apply and Reset start disabled. They turn on when any field differs from what is saved, and **off again when the
  user changes it back**: compare with the saved value, don't just set a flag on change.
- Apply saves the section's fields only, then marks them saved. Reset puts the saved values back.
- A status refresh fills a section's fields only while it isn't dirty, so it never overwrites a change in progress.
- Each field's `saved(settings)` function returns exactly the string the field would hold (normalised), so a
  default the backend leaves empty still compares equal.
- A custom widget (a key-binding grid, checkboxes that make one value) writes its value into a hidden
  `<input type="hidden">` listed in `fields`, and dispatches `change` on it. Pass `draw` to redraw the widget from
  the hidden input on load and Reset.
- If applying a setting must do more than save it (rewrite a schedule), the backend does it in the same request.

## Layout

- Every section has an intro sentence.
- A section with a list (formats, rules) shows it as a [table](tables.md) in a `dl` row, with **Add …** before Apply
  and Reset.
- A section that many items can use (a global schedule) says how many use it: "Now 3 items use the global schedule."
- Many small options (keyboard shortcuts) fold into one row: `<details><summary><i class="fa fa-chevron-right"></i> Show (2 changed)</summary>…</details>`.
