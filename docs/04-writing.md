# Writing

Words are most of the interface. Write for someone who knows their server but not your code.

## Voice

- Plain words, short sentences. "Deletes the oldest recordings first", not "Implements FIFO eviction".
- Describe the effect, not the setting: "footage older than this is deleted even when there is room", not
  "maximum retention period in days".
- Sentence case everywhere: "Keep the last", "Recording time formats". Not Title Case.
- Name things by what people call them, consistently: if the card says "item", the menu, dialogs and errors say
  "item" too. Show people's own names for things (an item's display name), never internal IDs, except where they
  need the ID (the command line).
- Numbers with units: "5 minutes", "1.4 TB", "84%". Plural correctly ("1 file", "2 files").

## Labels

- A label is a noun phrase ending in a colon: "Folder:", "Keep the last:", "Sort by default:".
- A checkbox label says what ticking it does: "Use the global schedule", "Remove folders left empty for".
- Dropdown options are full phrases: "Every 15 minutes", "Never (only Run)", "Errors and warnings".

## Help text

Under the field, lowercase start, no full stop at the end, one line if possible. Give the consequence, a default, an
example or a limit: "0 = no protection", "up to 80 characters; not \" \\ \` or $", "how often it runs on its own".

## Section intros

One or two sentences: what the section is for and what it affects. Reference material (format codes, syntax,
examples) goes in help text under the field it's about, not in the intro, so the intro stays readable and the
reference sits where people use it.

## Errors

- Say what is wrong and how to fix it: "Choose a folder inside a disk or pool: /mnt/&lt;disk or pool&gt;/&lt;folder&gt;".
- Show it in red under the field it is about ([editor](components/editor.md)); anything else beside the Save button.
- The backend writes errors as sentences for people, so the page can show them as they are. Name the field in the
  message ("Invalid schedule '…'") so the page can put it under the right field.

## Confirmations

- The title asks the question: "Delete item?". The text says exactly what goes and what stays: "Delete Front cameras?
  Its settings are removed; its files are not touched."
- The button repeats the verb: "Delete (Y)", "Cancel (N)". Never "OK".
- Only ask for what can't be undone. Don't confirm things that are easy to reverse.

## Empty and loading states

Say what to do next: "No items yet. Add item to create one." Loading: "loading...". Never a blank area.

## Release notes and CHANGES

Users read them in the Plugins tab before updating. Lead with what they'll notice, in their words; one bullet per
change; no internal names. In the .plg, never write a literal `<` or `&` in CHANGES (it must stay valid XML).
