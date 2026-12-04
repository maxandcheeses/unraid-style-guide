# Checklist

Go through this before calling a plugin page change done.

## Look

- [ ] Every setting is a `dl` row: label right-aligned with a colon, field in the centre column, help under it.
- [ ] Every section has a heading and a one-sentence intro.
- [ ] Buttons for a block sit under its fields, in the field column.
- [ ] Every `select` has room for its arrow (22px right padding).
- [ ] Checked on the **white and black** themes: no text or background colour of our own; greys are rgba.
- [ ] Checked at 1500px+ (stays centred), about 1100px (cells 2 by 2) and 375px (phone).

## Behaviour

- [ ] A status refresh doesn't overwrite a field being changed, move the editor, or break a drag.
- [ ] Apply / Reset and Save are disabled until something changed, and disabled again when a change is undone.
- [ ] Errors show in red under the field they are about, and clear when the field changes.
- [ ] Destructive actions ask, saying what goes and what stays; Y / N work.
- [ ] Menus open with focus on the first item; arrows, Esc, an outside click, scroll and resize behave.
- [ ] Empty states say what to do next.

## Safety

- [ ] Everything inserted with `innerHTML` is escaped.
- [ ] Every state change is a POST with the CSRF token; nothing changes on a GET.
- [ ] Config files are parsed, never included or sourced; values are validated on save.
- [ ] Shell arguments go through `escapeshellarg`; paths from the page are resolved and kept inside their folder.
- [ ] Served files have a fixed type, `nosniff` and a sandboxing CSP.

## Words

- [ ] Labels, help and errors describe the effect in the user's words ([writing](04-writing.md)).
- [ ] People see names, not IDs.

## On a real server

- [ ] Built, installed with `plugin install`, page opened, the changed parts tried by hand.
- [ ] No errors in the browser console.
- [ ] Nothing of the user's own data was changed while testing (use throwaway items and folders).

## The guide

- [ ] Anything new and reusable you built is added to this guide ([AGENTS.md](../AGENTS.md)).
