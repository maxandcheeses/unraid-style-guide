# Cards

One card per item (a job, a rule, a container): a header with the name, a status pill and the actions, then a grid
of cells with the facts that matter, then a problem line if something is wrong.

```html
<div class="mp-card" data-id="front">
  <div class="mp-card-head">
    <div class="mp-card-title">
      <i class="fa fa-bars mp-grip" tabindex="0" role="button" title="Drag to reorder (or focus it and press Up or Down)" aria-label="Move Front cameras"></i>
      <b>Front cameras</b><span class="mp-pill mp-ok">active</span>
    </div>
    <div class="mp-actions">
      <input type="button" data-act="run" value="Run">
      <input type="button" data-act="browse" value="Browse">
      <button type="button" class="mp-kebab" data-act="menu" title="More" aria-label="More" aria-haspopup="menu"><i class="fa fa-ellipsis-v"></i></button>
    </div>
  </div>
  <div class="mp-grid">
    <div class="mp-cell"><div class="mp-label">Folder</div><div class="mp-path">/mnt/pool/cameras</div><div class="mp-sub">Every 15 minutes</div></div>
    <div class="mp-cell"><div class="mp-label">Space</div><div>420 GB of 500 GB <span class="mp-sub">(84%)</span></div><!-- ui.bar(84) --></div>
    <div class="mp-cell">…</div>
    <div class="mp-cell">…</div>
  </div>
  <div class="mp-problem mp-bad">The folder is not there. Edit the item to fix it.</div>
</div>
```

## Rules

- **Title**: the item's display name, bold. Put the ID in the title's `title` attribute only if users need it
  (the command line).
- **Pill**: one word or two for the state, coloured by meaning ([status](status.md)). Pick one, in priority order:
  running, needs attention, paused, failed, over limit, active.
- **Actions**: at most two or three text buttons for what people do most (Run, Browse), then a kebab (⋮) menu for
  the rest (Preview, Edit, Duplicate, a divider, Delete). Disable a button that can't apply now (Run while running)
  rather than hiding it, so the layout doesn't jump.
- **Cells**: four across (`mp-grid`), two at 1100px, one on a phone. Each starts with an uppercase `mp-label`,
  then the main fact, then grey detail (`mp-sub`). Paths in `mp-path` (monospace, wraps anywhere).
- **Problem line**: a sentence that says what's wrong and what to do ("Edit the item to fix it").
- **Empty list**: `<div class="mp-sub">No items yet. Add item to create one.</div>`.
- **Order**: the user's, by dragging the grip ([reordering](reorder.md)); new items go to the bottom. Hide the
  grip (`mp-hidden`, keeps its space) when there is only one card.
- Clicks are delegated from the list: `ev.target.closest('[data-act]')` and the card's `data-id`.

## Kit

CSS: `mp-card`, `mp-card-head`, `mp-card-title`, `mp-actions`, `mp-kebab`, `mp-grid`, `mp-cell`, `mp-label`,
`mp-problem`, `mp-grip`. JS: `ui.menu` for the kebab, `ui.reorder` for the grip, `ui.bar` for bars. Example:
`card()` in [templates/MyPlugin.page](../../templates/MyPlugin.page).
