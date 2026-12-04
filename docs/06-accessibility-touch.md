# Accessibility and touch

## Keyboard

- Everything clickable is a `button` or `input type="button"`, or has `tabindex="0"` and `role="button"` and
  answers Enter and Space (the folding heading, the drag grip).
- Menus: focus moves to the first item when they open; Up and Down move; Esc or Tab closes ([menus](components/menus.md)).
- Yes/no prompts: Y or Enter says yes, N or Esc says no, and the buttons say so ([dialogs](components/dialogs.md)).
- Reordering works with Up and Down on a focused grip ([reordering](components/reorder.md)).
- When the DOM changes under the focus, keep it: move the neighbour, not the focused element.

## Labels for screen readers

- Icon-only buttons have `title` and `aria-label` ("More", "Move Front cameras").
- A kebab button has `aria-haspopup="menu"`; the menu `role="menu"`, its items `role="menuitem"`; greyed-out items
  `aria-disabled="true"`.
- A folding heading has `aria-expanded` and `aria-controls`.
- Field errors are inserted with `role="alert"`.
- Tooltips are `role="tooltip"`; but anything essential is in visible help text, not only in a tooltip.

## Colour

Never colour alone: pills have words, bars have numbers, errors have text. The accent colours are readable on the
white and black themes; check both.

## Touch

- `@media (hover: none)`: what hover reveals on desktop (a row's extra button) is always shown, and menu items get
  more padding (10px 16px) to be easy to tap.
- Right-click menus also open on press and hold (`ui.longPress`, 550 ms; moving more than 12px cancels). iOS sends no
  `contextmenu` event; Android does, so the helper opens the menu once and swallows the click that follows.
- Use `pointerdown`, not `mousedown`, to close menus on an outside tap: lifting a finger after a long press can send a
  `mousedown` that would close the menu again.
- Draggable handles have `touch-action: none` so dragging doesn't scroll the page.
- Rows meant to be pressed and held: `-webkit-touch-callout: none; user-select: none;` (no text selection popup).

## Phones (`max-width: 640px`)

Dialogs fill the screen (`100dvh`), card cells stack, footer buttons go two by two, and long names wrap instead of
being cut off. Check at 375px wide.
