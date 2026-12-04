# Layout

## Page width

```css
#my-plugin { max-width: 1500px; margin-left: auto; margin-right: auto; }
```

On a wide monitor the page stops growing at 1500px and stays centred. Fixed layers (dialogs, menus) are unaffected.
Unraid's own header and footer stay full width: that's Unraid's layout, not ours.

## The label / field grid

Every setting is a row in Unraid's own `dl` grid: the label right-aligned in the left column (35% on Unraid 7), the
field in the centre column, help text under the field. Use it everywhere a value is set, in editors and settings
alike, so every field on the page starts at the same x.

```html
<dl><dt>Keep the last:</dt><dd><span class="mp-row"><input type="number" name="KEEP" min="0"> days</span>
  <span class="mp-help">recordings this recent are never deleted; 0 = no protection</span></dd></dl>
```

- The label ends with a colon.
- Help text is a `span.mp-help` inside the `dd`, after the field: always visible, not a tooltip. An empty one
  hides itself.
- Several controls on one line (a number and its unit, a dropdown and a custom box): wrap them in `span.mp-row`.
- Buttons for a block of fields go in a row with an empty label, so they line up with the fields:
  `<dl><dt>&nbsp;</dt><dd><div class="mp-buttons">...</div></dd></dl>`.
- `#my-plugin dl > dd { min-width: 0; }` lets a wide field (a table, a grid) wrap or scroll instead of pushing
  the page wider. Put tables in `div.mp-scrollx`.
- A checkbox that turns a row on goes in the `dt` (`<dt><label><input type="checkbox"> Folder size:</label></dt>`),
  and its field greys out (`mp-off`) while it's unticked.

Full width, not in the grid: section headings, intro paragraphs, cards, logs (`pre`), and wide tables that read
better across the page.

## Sections

```html
<div class="mp-section mp-head"><span class="mp-grow">Browse</span><input type="button" value="Optional action"></div>
<div class="mp-intro">One sentence on what this section is for, for all items.</div>
... rows ...
```

- A section is a bold heading with a line above it. `mp-head` makes it a flex row: the title grows, an optional
  action button (Clear log, Add item) sits on the right.
- Every section has an intro (`mp-intro`): one or two short sentences, grey, at most 60em wide, left-aligned. Say
  what the settings affect, not how; put reference detail (codes, syntax) in help text under its field.
- Inside an editor, sections have no line above the first one and a lighter line between them.

## Folding a block away

Rarely used blocks (Settings) fold behind a heading that remembers its state in `localStorage`:

```html
<div class="mp-section mp-head mp-coll" id="mp-set-head" role="button" tabindex="0" aria-expanded="false" aria-controls="mp-settings">
  <span class="mp-grow"><i class="fa fa-chevron-right mp-chev"></i> Settings</span></div>
<div id="mp-settings" class="mp-setbody" hidden> ... sections ... </div>
```
```js
ui.collapsible($('#mp-set-head'), $('#mp-settings'), 'my-plugin-settings-open', false);
```

Inside an editor, rarely changed fields go in `<details class="mp-adv"><summary>Advanced</summary>…</details>`.
Open it by itself when one of its fields isn't at its default, so a changed setting is never hidden.

## Page order

1. The main list: a heading with **Add …** on the right, an intro, then the cards ([cards](components/cards.md)).
2. The editor, attached under the card it edits, or under the list for a new item ([editor](components/editor.md)).
3. Settings, folded: one section per topic, each with its own Apply and Reset
   ([settings sections](components/settings-sections.md)).
4. The log, last.

## Phones

Cards collapse to one column, dialogs fill the screen, and button rows wrap. Test at 375px wide. See
[accessibility and touch](06-accessibility-touch.md).
