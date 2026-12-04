# Buttons

## Text buttons

Use Unraid's own: `<input type="button" value="Save">`. The theme styles them (on Unraid 7: orange outline,
uppercase, letter-spaced) and greys them when `disabled`. Don't restyle their colours.

- The label is a verb: Run, Save, Apply, Delete, Add item. Not OK or Submit.
- A disabled button explains itself in `title` when it isn't obvious ("No changes to save").
- In a card's header or a dialog toolbar, buttons are compact: `margin: 0; min-width: 0; padding: 4px 12px`
  (the kit does this for `mp-actions` and `mp-dlg-tools`).

## Button rows

| Where | Markup |
|---|---|
| Under an editor's fields | `<dl><dt>&nbsp;</dt><dd><div class="mp-buttons"><input type="button" value="Save"><input type="button" value="Cancel"><span class="mp-sub" id="mp-saved"></span></div></dd></dl>` |
| A settings section | `<dl><dt>&nbsp;</dt><dd><div class="mp-nbtns"><input type="button" value="Apply" disabled><input type="button" value="Reset" disabled></div></dd></dl>` |
| A section heading's action | inside `.mp-head`, after the `mp-grow` title |
| A dialog | in `.mp-dlg-foot`: status text in `mp-grow` on the left, actions on the right, Close last |

The primary action comes first (Save, Apply), then the way out (Cancel, Reset). A span after the buttons shows
progress ("saving...") or an error that belongs to no field.

## Kebab (⋮)

`<button type="button" class="mp-kebab" data-act="menu" title="More" aria-label="More" aria-haspopup="menu"><i class="fa fa-ellipsis-v"></i></button>`:
borderless, a grey hover. Opens a [menu](menus.md) under itself, right-aligned.

## Icon buttons

For toolbars with many small actions (a player): `<button type="button" class="mp-ib" title="Play (Space)"><i class="fa fa-play"></i></button>`.
32px square, borderless, grey hover; `mp-on` for a toggle that is on (accent colour); `mp-danger` turns red on hover.
Always a `title` with the shortcut, if any.

## Link buttons

An action inside text ("Use the defaults"): `<button type="button" class="mp-link">Use the defaults</button>`.
A real `button` (keyboard, focus), styled as a link.

## Destructive actions

Delete goes last, after a divider in menus, with `mp-danger` (red on hover), and always asks first
([dialogs](dialogs.md)).
