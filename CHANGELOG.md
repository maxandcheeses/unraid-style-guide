# Changelog

Newest first. Note anything that changes a class name or a helper's signature under **Breaking**, with how to update a
plugin that copied the old version.

## 2026-12-04

- Tables: **Add …** at the top of the list, in the header row, not with Apply and Reset.

- Menus: red item with an info icon for actions that won't do what people may expect; info icon for side effects.

- Menus: an on/off state is one item (Disable / Enable) labelled with what it does now.

- Reordering: table rows (the user's own entries) by grip, saved with the section's Apply.

- Dropdowns: no tool entries among real choices; an "Add …" shortcut after a divider for lists managed elsewhere
  on the page.

- Folder pickers: `mp-pathbox` is `position: relative`, so the tree opens under its box in a table cell too; in a
  scrolling box it opens in the flow. Buttons that need the folder stay disabled until one is chosen.
- Tables: `mp-tool` sets a catch-all or tool row apart at the bottom with a dashed line.
- Dropdowns: long lists scan-ordered, the default first, a catch-all last after a disabled divider.

- Tables: `mp-wrap` for long values in cells, because Unraid's theme sets `white-space: nowrap` on table cells.

- Writing and layout: section intros stay to one or two sentences, left-aligned; reference detail (format codes,
  syntax) goes in help text under the field it belongs to.

- First version, from the patterns of a plugin built and tested on Unraid 7: principles, tokens, layout, writing,
  JavaScript, accessibility, backend, packaging and a checklist; components for cards, buttons, form fields,
  settings sections with Apply and Reset, the attached editor, menus, dialogs, tooltips, status, tables, trees and
  drag-to-reorder. The kit: `css/unraid-plugin.css`, `js/unraid-plugin.js`, `php/common.php`, `php/exec.php`,
  `templates/MyPlugin.page`, and a browser preview built from the template.
