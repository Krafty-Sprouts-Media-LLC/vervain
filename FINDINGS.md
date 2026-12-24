# Findings: Teme's gaps

What Vervain needed from Teme and didn't find, and what it does until that changes.

## Open

| Issue | What | What Vervain does meanwhile | Where |
|---|---|---|---|
| Not filed yet, also in Wari's findings | Teme names a follow link's network, but not Pinterest or Telegram | Reads those two from the link's address | `views/partials/follow.blade.php` |

## Good to know

- **`$alternates` is already the list the owner asked for:** only the languages a page can be read in, and nothing when there is only one.
- **`$page->blocks` leaves out what plugins insert,** such as ads, so the text is read from `$page->bodyHtml`.
- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **`teme:theme:check` gives two warnings.** One is about plugins placing content between a list's items, which stage 3 settles. The other takes the script's Escape key for a menu button of its own; the menu is a popover and works with no script.
- **A region with `minWidth` is fetched by core's script,** so its space is held by the theme.
