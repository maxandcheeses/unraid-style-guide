# Trees and lists

Browsing a folder (or any long nested list) happens in a [dialog](dialogs.md): a toolbar, a tree that loads each
level when it's opened, and a footer with the selection and its actions.

```html
<ul class="mp-tree">
  <li class="mp-dir" data-path="2026-12-01">
    <div class="mp-node"><input type="checkbox"><i class="fa fa-caret-right"></i><i class="fa fa-folder mp-icon"></i>
      <span class="mp-name">2026-12-01</span>
      <span class="mp-meta">Dec 1, 2026 <span class="mp-num">12.4 GB</span></span></div>
    <ul class="mp-tree"> … loaded when opened … </ul>
  </li>
</ul>
```

## Rules

- One row = `mp-node`: a checkbox, a twisty for folders, an icon (folders amber), the name (cut with an ellipsis,
  full name in `title`), and grey meta on the right (date, then size in `mp-num`, right-aligned with tabular
  numbers so sizes line up).
- Load each level from the backend when it's opened, and cap how many entries one reply returns (say 5000), with
  "and N more" at the end.
- A click on the row selects it; a click on the name of a folder opens it. Ticking a folder selects everything in it;
  a partly selected folder shows the checkbox's indeterminate state.
- The footer says what is selected in total ("3 selected: 1,204 files, 1.2 GB") and holds the actions.
- Right-click (or press and hold) opens a [menu](menus.md) for that row.
- Sort and filters live in the toolbar (`mp-dlg-tools`), as small dropdowns. Remember a sort choice per session; its
  default is a [setting](settings-sections.md).
- Escape every name: file names can contain anything, including markup.
- On a phone each row shows its whole name, wrapping, with the meta on a second line.

## Kit

CSS: `mp-tree`, `mp-node`, `mp-name`, `mp-meta`, `mp-num`, `mp-icon`, `mp-menu-on`.
