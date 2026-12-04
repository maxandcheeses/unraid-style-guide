# Reordering

Cards can be put in the user's own order: drag a card by its grip (mouse or finger), or focus the grip and press Up
or Down.

```html
<i class="fa fa-bars mp-grip" tabindex="0" role="button" title="Drag to reorder (or focus it and press Up or Down)" aria-label="Move Front cameras"></i>
```
```js
ui.reorder($('#mp-items'), function (ids) {
  ui.api('save-settings', { ORDER: ids.join(',') });
}, function () { return !editorOpen && state.items.length > 1; });
```

## Rules

- The grip (☰) is the first thing in the card's title; only it starts a drag, so clicks elsewhere still work and
  text can still be selected. `touch-action: none` on it, so a finger drag doesn't scroll the page.
- While dragging, the card lifts (shadow, above the others) and follows the pointer; it swaps with a neighbour when
  its middle passes the neighbour's middle.
- **Move the neighbour, never the dragged card.** Taking the dragged element out of the DOM (even to re-insert it)
  ends pointer capture, so the drag stops; and a focused element taken out loses focus, so the keyboard reorder
  stops after one step. The helper always moves the other card.
- Save the order once, when the drag ends and only if it changed. The backend stores it as a list of IDs; items not
  in the list (new ones) go at the bottom.
- Off while it can't work: one card only (hide the grip with `mp-hidden`), or while the editor sits between the cards.
- Status refreshes don't redraw the list while a card is being dragged.

## Rows in a table

The same works for the user's own rows in a [table](tables.md) (their formats, say): the grip goes first in the
row's first cell, and only those rows move (built-in rows stay where they are). A row you drag needs a background
while it is lifted, or the rows under it show through. In a settings section the new order is a change like any
other: it enables Apply and Reset rather than saving at once. Where the list feeds a dropdown, the dropdown follows
that order, and new rows are added after the user's own rows, not at the very bottom.
With a single own row, keep its grip but greyed and inert (`opacity: 0.35`, default cursor, `tabindex="-1"`,
`aria-disabled`, a title saying to add another): hiding it leaves a gap that makes the row look misaligned.

## Kit

CSS: `mp-grip`, `mp-hidden`, `mp-dragging`. JS: `ui.reorder`.
