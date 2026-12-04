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

## Kit

CSS: `mp-grip`, `mp-hidden`, `mp-dragging`. JS: `ui.reorder`.
