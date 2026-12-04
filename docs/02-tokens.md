# Tokens

The values the kit uses. Use these rather than new ones; if a new one is needed, add it here with its use.

## Colours

Neutral greys are always `rgba(128,128,128,a)`: on a light theme they darken, on a dark theme they lighten, so one
rule works everywhere.

| Use | Value |
|---|---|
| Section and card borders | `rgba(128,128,128,0.3)` |
| Lighter dividers (between cells, rows) | `rgba(128,128,128,0.15)` to `0.2` |
| Card header and code background | `rgba(128,128,128,0.06)` / `0.08` |
| Hover background (rows, icon buttons, menu items) | `rgba(128,128,128,0.12)` to `0.18` |
| Bar track | `rgba(128,128,128,0.25)` |
| Secondary text (help, labels, meta) | `#888` |
| Opaque surfaces (menus, dialogs) | `var(--background-color, #f2f2f2)`: the theme's own background |

Accents, used sparingly and always with a meaning:

| Meaning | Value | Where |
|---|---|---|
| OK, healthy, passed | `#3c3` (text), `#3c9` (bar fill) | `mp-ok`, bars under their limit |
| Warning, close to a limit, running | `#e0a000` | `mp-warn`, `mp-near`, folder icons, "on" toggles, the player's progress |
| Error, over a limit, destructive | `#e05d44` | `mp-bad`, `mp-over`, field errors, the hover colour of Delete |
| Selected, editing | `#e68a00` | the border of the card being edited and its editor |
| Information, links, kept items | `#3c8dbc` | `mp-link`, the row a menu is open for (at 0.18 alpha) |

Never use colour alone: a pill also has a word ("failed"), a bar also has a number ("84%").

## Type

Inherit Unraid's font and size (don't set `font-family` except `monospace` for paths and code).

| Use | Size |
|---|---|
| Body | inherited |
| Card title | `1.05em`, bold |
| Section heading | inherited, bold |
| Dialog title (`h3`) | `1.15em` |
| Help text, intros, secondary text | `0.9em`, `#888` |
| Cell labels (FOLDER, SPACE) | `0.8em`, uppercase, `letter-spacing: 0.04em`, `#888` |
| Pills | `0.75em` |
| Tooltips | `12px`, line-height 1.45 |
| Numbers that line up (sizes, times) | `font-variant-numeric: tabular-nums` |

## Spacing and shape

| Use | Value |
|---|---|
| Card radius / dialog radius | `6px` |
| Menu radius | `5px` |
| Small controls (bars, code, icon buttons) | `3px`–`4px` |
| Pill radius | `10px` |
| Card padding (head and cells) | `8px 12px` |
| Gap between cards | `12px` |
| Gap between buttons in a row | `6px`–`8px` |
| Section spacing | `margin-top: 1.5em; padding-top: 0.5em` with a top border |
| Page width | at most `1500px`, centred |

## Shadows

| Use | Value |
|---|---|
| Popups: menus, tooltips, the folder picker | `0 4px 16px` to `0 6px 24px rgba(0,0,0,0.25–0.4)` |
| Dialogs | `0 10px 40px rgba(0,0,0,0.5)` |
| A card being dragged | `0 8px 28px rgba(0,0,0,0.35)` |

## Layers (z-index)

Unraid's header sits around 100. Fixed layers above it:

| Layer | z-index |
|---|---|
| A card being dragged | 5 (within the page) |
| Dialog (modal) | 9000 |
| A second dialog over the first (e.g. a player over a browser) | 9001 |
| Hover previews | 9002 |
| Menus | 9004 |
| Tooltips | 9005 |
| Full-screen video (above Unraid's header and footer) | 2147483000 |

## Motion

Short and functional only: `0.15s` for rotating chevrons and moving cards, `0.3s` for fading controls, `0.5s` for
bar widths. No decorative animation.

## Breakpoints

| Width | What changes |
|---|---|
| `max-width: 1100px` | card cells go from 4 columns to 2 |
| `max-width: 640px` | phones: cells stack, dialogs fill the screen, dialog footer buttons go two by two |
| `hover: none` | touch: what hover reveals is always shown, menu items are taller, press and hold opens menus |
