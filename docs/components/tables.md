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
- Buttons in rows are small (`2px 10px`, `0.85em`). A button that runs a check shows its result in its own label
  and colour ("Passed" green, "Failed" red) until something changes.
- Editable rows: text inputs inside cells; built-in rows read-only with a grey "built in" note; **Add …** in the
  section's buttons, before Apply and Reset.
- When the table is read-only because of another choice (using Unraid's settings), dim it (`opacity: 0.55`) and
  say why under it.

## Kit

CSS: `mp-table`, `mp-c`, `mp-scrollx`.
