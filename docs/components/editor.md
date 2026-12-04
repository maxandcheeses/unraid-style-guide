# Editor

One form adds, edits and duplicates items. It opens **attached under the card it edits**, so it's clear which item
it belongs to, or under the list for a new item.

```html
<form id="mp-editor" class="mp-editor" onsubmit="return false">
  <div class="mp-section" id="mp-editor-title">Add item</div>
  <input type="hidden" name="NEW"><input type="hidden" name="ID">
  <dl><dt>Name:</dt><dd><input type="text" name="NAME" class="mp-wide" maxlength="80"><span class="mp-help">up to 80 characters; not " \ ` or $</span></dd></dl>
  …
  <details class="mp-adv"><summary>Advanced</summary> … </details>
  <dl><dt>&nbsp;</dt><dd><div class="mp-buttons"><input type="button" id="mp-save" value="Save"><input type="button" id="mp-cancel" value="Cancel"><span id="mp-saved" class="mp-sub"></span></div></dd></dl>
</form>
<div id="mp-items-after"></div>
```

## Attached under its card

The cards are drawn in two lists, `#mp-items` (up to and including the card being edited) and `#mp-items-after`
(the rest), with the form between them. The form itself is never moved or re-created, so a status refresh doesn't
disturb typing. While attached, the card gets `mp-editing` and the form `mp-attached`: the two share an orange
border, with a dashed line between them, and the card's bottom corners square off. See `drawItems()` in
[templates/MyPlugin.page](../../templates/MyPlugin.page).

- The kebab menu's **Edit** becomes **Cancel edit** for the item being edited.
- Reordering is off while the editor is open (the form sits between the cards).
- The title says what is happening: "Edit Front cameras", "Add item", "Add item (a copy of Front cameras)".

## Save

- **Disabled until something changes**, and disabled again if the change is undone: `ui.dirtyForm` compares a
  snapshot of the form's values with how it opened. A new item's Save is always on.
- Check what can be checked in the page first (empty name, bad characters, duplicate name) using the same rules as
  the backend, so the error shows without a round trip.
- On success: close the form and refresh. For a new item, show its effect straight away if there is a safe way (a
  preview that changes nothing).

## Errors

In red, under the field they are about, above its help text, with the field outlined red; the page scrolls to it
and focuses it. If it's inside Advanced, Advanced opens. Changing the field clears its error.

```js
ui.fieldErr(f('NAME'), 'Another item is already named Garage');
```

The backend's errors are matched to a field by what they say (`fieldFor()` in the template): its messages name the
field ("Invalid schedule …"). An error that matches no field shows beside Save, in red.

## Duplicate

Opens Add with the other item's settings, except what must be unique (the name, the folder) and what belongs to
that item alone (its state, kept files). The cursor starts in the name.

## Defaults

New items use the global settings where they exist ("Use the global schedule" ticked). Empty number fields become 0.
Advanced opens by itself when one of its fields isn't at its default.
