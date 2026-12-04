# Tooltips

The page's own tooltip, because the browser's `title` tooltip waits a second or more and can't show line breaks.

```html
<div class="mp-tipbox" role="tooltip"></div>   <!-- once, inside the root -->
<label data-tip="Errors: something couldn't be done.&#10;Examples:&#10;• the folder is missing"><input type="checkbox"> Errors</label>
```
```js
ui.tip(element, 'Text set from code,\nwith line breaks.');
```

## Rules

- Shows after 150 ms; moving straight from one tooltip to the next shows it at once. Hides on mouse out and scroll.
- Dark box, light text, 12px, up to 380px wide, line breaks kept. Placed under the element, flipped above near the
  bottom, kept on screen.
- Elements with a tooltip get a dotted underline and the help cursor, so people know there is more to read
  (not on buttons and menu items).
- Use them for explanations with examples (what each notification kind means), and for why a menu item is off.
- Never for anything essential: the main explanation of a field is help text under it. Touch screens have no hover.
- Plain `title` is still right for icon buttons' names and shortcuts ("Play (Space)").

## Kit

CSS: `mp-tipbox`, `[data-tip]`. JS: `ui.tip`, `ui.hideTip`; the menu helper uses it for greyed-out items.
