# Form fields

All fields sit in `dl` rows ([layout](../03-layout.md)) and use Unraid's own styling. The kit adds only sizes and
spacing.

## Dropdowns

```html
<select name="ENABLED"><option value="yes">Yes</option><option value="no">No (paused)</option></select>
```

- `#my-plugin select:not([multiple]) { padding-right: 22px !important; }`: Unraid's theme draws the arrow 4px from
  the right edge, over the text, unless there is room. The `!important` beats the theme's own padding. Keep it.
- `width: auto`: a dropdown is as wide as its longest option, not stretched.
- Options are full phrases ("Every 15 minutes"). Put a "Custom (…)" option last when free input is allowed, and show
  a text box beside it only while it is chosen:
  `<span class="mp-row"><select>…<option value="custom">Custom (cron)</option></select><input type="text" style="display:none"></span>`.
- Yes / No dropdowns rather than lone checkboxes for on/off settings in a settings section: they line up with the
  other dropdowns.

## Text and numbers

- Text: `class="mp-wide"` (340px, never wider than the column), `spellcheck="false"` for paths and codes, a
  `placeholder` with an example ("e.g. Front cameras"), `maxlength` matching the backend's limit.
- Numbers: `<span class="mp-row"><input type="number" min="0"> days</span>` (7em wide, unit after it). An empty number
  means 0: the kit fills in `0` when the field loses focus (`ui.watchFieldErrs`), so a saved value is never blank.
- Paths and code in monospace only where they are shown, not in inputs.

## Checkboxes and radios

- A group of checkboxes on one line: `<span class="mp-checks"><label><input type="checkbox"> Errors</label> …</span>`.
- Radios as a row of choices: `<div class="mp-radios"><label><input type="radio" name="R" value="a"> …</label> …</div>`.
- Label text after the box, inside the `label`, so the text is clickable.
- A checkbox that enables a row goes in the `dt`; the row's field greys out (`mp-off`) and is disabled while
  unticked.
- A setting that only applies when another is on (hours, after "Remove empty folders") is disabled while it's off.

## "Use the global …"

When items can share a global setting (one schedule for all, one set of notifications):

```html
<dl><dt>Check:</dt><dd><label class="mp-useglobal"><input type="checkbox" id="mp-sched-global"> Use the global schedule</label>
  <span class="mp-row"><select id="mp-sched">…</select></span>
  <span class="mp-help">how often it runs on its own</span></dd></dl>
```
```js
var sync = ui.useGlobal($('#mp-sched-global'), function () { return [$('#mp-sched')]; },
  function () { $('#mp-sched').value = state.settings.GLOBAL_SCHEDULE; });
// after filling the form: sync();
```

While ticked, the fields show the global value, greyed out; unticked, they unlock starting from it. Save
`global` as the value, not a copy, so changing the global setting changes every item using it. New items use the
global setting by default. The global setting itself lives in its own [settings section](settings-sections.md),
which says how many items use it.

## Folder pickers

Unraid's jquery.filetree, attached to a text box:

```html
<div class="mp-pathbox"><input type="text" name="FOLDER" class="mp-wide" autocomplete="off" spellcheck="false"
  placeholder="click to browse, or type a path" data-pickfilter="HIDE_FILES_FILTER" data-pickroot="/mnt" data-pickfolders="true"></div>
```
```js
if (window.jQuery && jQuery.fn.fileTreeAttach) jQuery(input).fileTreeAttach();
```

- Load `/webGui/styles/jquery.filetree.css` and `/webGui/javascript/jquery.filetree.js` with `autov` ([page setup](../01-page-setup.md)).
- The `div.mp-pathbox` wrapper matters: the tree is positioned where it falls, and a block wrapper puts it under the
  box. The kit sizes it (340px, scrolls after 300px) and gives it a shadow.
- The picker sets the value with jQuery's `.change()`, which plain `addEventListener('change')` doesn't see. Listen
  with jQuery too (`ui.dirtyForm` does).
- Help under it confirms what was chosen ("free space is measured on pool").

## Long text

`textarea.mp-wide` with `rows="3"`, one entry per line, a placeholder showing the format (`*.mp4&#10;*.jpg`).
