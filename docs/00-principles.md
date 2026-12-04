# Principles

Five rules that settle most design questions. Each component doc follows from these.

## 1. Look like Unraid, not like a website

A plugin page lives inside Unraid's webGUI, between its header and footer, under its theme. Use Unraid's own
elements as they are styled: `<dl><dt>Label:</dt><dd>field</dd></dl>` rows, `input type="button"` buttons,
plain `select`s, Font Awesome 4.7 icons, SweetAlert for prompts, jquery.filetree for folder pickers. Add only what
Unraid lacks (cards, menus, status bars), and draw those in neutral greys so they sit on any theme.

Why: users switch between Unraid's own pages and yours. Anything that looks foreign reads as broken or untrusted.

## 2. Work on every theme

Unraid has white, black, azure and gray themes, and users pick. Never set a text or background colour of your own
for ordinary content. Greys are `rgba(128,128,128,a)` (they darken a light theme and lighten a dark one), surfaces
that must be opaque use `var(--background-color)`, and accents come from the small palette in
[tokens](02-tokens.md).

## 3. Never lose what someone is doing

The page polls for status. A refresh must not overwrite a field someone is changing, move the form they are typing
in, close their menu, or reorder the card they are dragging. Unsaved changes are visible (Apply and Reset turn on)
and undoable (undoing turns them off again). Destructive actions ask first and say exactly what will go.

## 4. Say what happens, in the user's words

Labels, help, errors and confirmations describe the effect for the user ("Footage older than this is deleted"), not
the mechanism ("Sets MAX_AGE_DAYS"). Errors appear next to the field they are about, in red, and say how to fix it.
See [writing](04-writing.md).

## 5. Safe by construction

Everything inserted as HTML is escaped. Every change is a POST with Unraid's CSRF token. Config files are parsed as
data, never executed. Paths are checked against the folder they must stay in. Shell arguments are escaped. What the
page and the backend accept is validated the same way on both sides. See [backend](07-backend.md).
