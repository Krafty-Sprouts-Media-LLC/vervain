# Findings: Teme's gaps

What Vervain needed from Teme and didn't find, and what it does until that changes.

## Open

| Issue | What | What Vervain does meanwhile | Where |
|---|---|---|---|
| Not filed yet, also in Wari's findings | Teme names a follow link's network, but not Pinterest or Telegram | Reads those two from the link's address | `views/partials/follow.blade.php` |

## Good to know

- **`$alternates` is already the list the owner asked for:** only the languages a page can be read in, and nothing when there is only one.
- **`$page->blocks` leaves out what plugins insert,** such as ads, so the text is read from `$page->bodyHtml`.
- **Markup a plugin inserts may hold a bare `<` inside an attribute,** which is valid HTML. Whatever rewrites the text must not take it for a tag, or harmless words come alive as code. `views/partials/body.blade.php` rewrites only plainly written tags, takes nothing out of the text, and leaves the whole text alone if any of it is oddly written. After any change there, run `tests/body.php`, the attacks it must survive, and `tests/body-random.php`, which found one nobody had thought of.
- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **`teme:theme:check` gives one warning.** It takes the script's Escape key for a menu button of its own; the menu is a popover and works with no script.
- **A region with `minWidth` is fetched by core's script and drawn in a box of its own,** so its space is held by the theme, and a style can't expect the region to be a direct child of the ad.
- **`@regionHasContent` draws the region,** once, and Teme keeps it. Anything its cards need to know, such as the stories already on the page, must be noted on the request before asking.
