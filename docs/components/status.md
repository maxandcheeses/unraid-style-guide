# Status

## Colours with meaning

`mp-ok` (green), `mp-warn` (amber), `mp-bad` (red) on text. Never colour alone: always a word or a number with it.
Values in [tokens](../02-tokens.md).

## Pills

`<span class="mp-pill mp-ok">active</span>`: a small rounded outline in the text's colour, in a card's title.
One per card, lowercase, one or two words.

| State | Class |
|---|---|
| active | `mp-pill mp-ok` |
| running | `mp-pill mp-warn` |
| over limit | `mp-pill mp-warn` |
| failed, needs attention | `mp-pill mp-bad` |
| paused | `mp-pill mp-sub` (grey) |

## Bars

```js
ui.bar(84)                         // 84% full, green
ui.bar(93, null, 'mp-near')        // amber: close to the limit (90% or more)
ui.bar(104, null, 'mp-over')       // red: over it (shown full)
ui.bar(70, 80)                     // with a threshold line at 80%
```

8px high, rounded, on a grey track. Always with the numbers above it: "420 GB of 500 GB (84%)". A threshold mark
(a 2px line) shows where a limit is (keep at least 10% free).

## Results

"Last run" style facts: when (`ui.when(t)`: "12 min ago (date)"), then the result word coloured (OK, Over limit,
Failed) with a grey summary after it.

## Problems

Something wrong with an item's settings or environment goes in a red line at the bottom of its card
(`mp-problem mp-bad`), as a sentence with what to do. The pill says "needs attention" and actions that can't work
are disabled.

## Warnings in the page

A notice about the whole page (the array is stopped): `<div class="mp-warn">…</div>` (amber left border, tinted
background), above the list.
