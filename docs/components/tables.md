# Tables

Compact tables for small lists inside a section: formats, notification channels, rules. No borders, no stripes:
just aligned columns with grey headings.

```html
<dl><dt>Formats:</dt><dd><div class="mp-scrollx">
  <table class="mp-table">
    <thead><tr><th>Name</th><th>Format</th><th>Example</th><th></th></tr></thead>
    <tbody><tr><td>ISO 8601</td><td><code>{YYYY}-{MM}-{DD}</code></td><td class="mp-sub">2026-12-02</td>
      <td><input type="button" value="Test"></td></tr></tbody>
  </table></div></dd></dl>
```

## Rules

- In a `dl` row, so it starts at the field column like everything else. Wrap it in `div.mp-scrollx`, so on a narrow
  screen it scrolls sideways instead of pushing the page wider.
- Headings grey and small (`0.9em`), cells padded `3px 14px 3px 0`, vertically centred.
- A grid of checkboxes (kinds × channels): first column left-aligned (the row's name), the rest centred
  (`mp-c` on `th` and `td`).
- Unraid's theme sets `white-space: nowrap` on table cells (seen on Unraid 7), and `max-width` on a cell is ignored,
  so a long value (a file name, a path) pushes the table wide and runs into the next column. Wrap the value in
  `<span class="mp-wrap">…</span>` (an inline block, 17em at most, wrapping anywhere).
- A catch-all or tool row (a "test on this folder" field, an "any of the above" entry) goes at the bottom, after the
  editable rows, set apart by a dashed line above it (`mp-tool` on the `tr`). Put those rows in their own fixed
  `tbody` so redrawing the list doesn't wipe what was typed in them.
- Buttons in rows are small (`2px 10px`, `0.85em`). A button that runs a check shows its result in its own label
  and colour ("Passed" green, "Failed" red) until something changes.
- Editable rows: text inputs inside cells; built-in rows read-only with a grey "built in" note. **Add …** goes at
  the top of the list, in the header row's last cell (over the row buttons, small like them), and new rows appear
  just under it; Apply and Reset stay in the section's buttons below.
- When the table is read-only because of another choice (using Unraid's settings), dim it (`opacity: 0.55`) and
  say why under it.

## Kit

CSS: `mp-table`, `mp-c`, `mp-wrap`, `mp-tool`, `mp-scrollx`.
