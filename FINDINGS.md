# Findings: Teme's gaps

What Vervain needed from Teme and didn't find, and what it does until that changes.

## Open

Checked against Teme 4.12.2 on 29/12/2026. Views are under `views/`.

Filed for Vervain:

| Issue | What | What Vervain does meanwhile | Where |
|---|---|---|---|
| [1980](https://github.com/temecms/teme/issues/1980) | The search field takes no placeholder and no icon | Sets the placeholder by script, lays the icon over it | `assets/js/theme.js`, `partials/menu` |
| [1981](https://github.com/temecms/teme/issues/1981) | GitHub's own ZIP can't be uploaded, because `composer.json` has no version | A second ZIP is made for upload | `dist/`, not in the repository |
| [1982](https://github.com/temecms/teme/issues/1982) | `teme:theme:check` reads folders that aren't part of the theme | Ignore its menu warning here; a clean copy has none |  |
| [1983](https://github.com/temecms/teme/issues/1983) | The check passes an SVG icon, which the directory refuses | The icon is a PNG | `icon.png` |
| [1984](https://github.com/temecms/teme/issues/1984) | A category's most used tags aren't given | Left out: topics are subsections | `partials/topics` |
| [1985](https://github.com/temecms/teme/issues/1985) | No page lists every story while the front page shows the latest | Left out: "More stories" leads to page 2 | `templates/latest` |
| [1986](https://github.com/temecms/teme/issues/1986) | A network's icon can't be asked for by its name | Carries its own seven | `partials/mark` |
| [1988](https://github.com/temecms/teme/issues/1988) | The reference doesn't say if an article's address is the full one | Checks, and adds the site's address | `partials/share` |
| [1989](https://github.com/temecms/teme/issues/1989) | The rare kinds of page can't be seen while building | A preview script that uses Teme's own classes | `tests/browser/preview.php` |

Already filed by others, and needed here too:

| Issue | What | What Vervain does meanwhile | Where |
|---|---|---|---|
| [1943](https://github.com/temecms/teme/issues/1943) | The finished text isn't given in parts with what plugins add | Reads the HTML itself, carefully | `partials/body` |
| [1910](https://github.com/temecms/teme/issues/1910), [1413](https://github.com/temecms/teme/issues/1413) | A list can't leave out stories already on the page | Notes what was shown and drops repeats, so a list may be short | `templates/latest`, `cards/featured-posts`, `partials/others` |
| [1888](https://github.com/temecms/teme/issues/1888) | A theme can't list a chosen category's stories | Groups the newest stories by section | `templates/latest` |
| [1940](https://github.com/temecms/teme/issues/1940) | A theme's settings can't differ by language | The publisher and the line at the foot are the same in every language |  |
| [1941](https://github.com/temecms/teme/issues/1941) | Search, "not found" and writers' pages have no language links | No language list there | `partials/menu` |
| [1942](https://github.com/temecms/teme/issues/1942) | A writer's page isn't given their picture | Shows none until Teme gives it | `templates/author` |
| [1414](https://github.com/temecms/teme/issues/1414) | A subcategory's siblings aren't given | Shows only the way back up | `partials/topics` |
| [1759](https://github.com/temecms/teme/issues/1759) | No Most read list | The site places a Featured posts card | `cards/featured-posts` |
| [1945](https://github.com/temecms/teme/issues/1945) | A menu item isn't marked when the page being read is under it | Compares the menu's addresses with the breadcrumbs | `partials/menu` |
| [1950](https://github.com/temecms/teme/issues/1950) | A picture's width and height aren't given | Reads them back out of the drawn picture | `templates/single` |
| [1946](https://github.com/temecms/teme/issues/1946) | The publisher typed under Search and social isn't given | A setting of its own | `partials/publisher`, `partials/foot` |
| [1952](https://github.com/temecms/teme/issues/1952) | `@regionHasContent` takes one region | A flag set in one block for each region | `partials/beside`, `templates/single` |
| [1965](https://github.com/temecms/teme/issues/1965) | A region has one size, and its space isn't held | Holds each ad's space in its own styles, one size for phones and one for computers | `assets/css/theme.css` |
| [1964](https://github.com/temecms/teme/issues/1964) | Common words such as Next and Reply are translated only in the default theme | Translates them itself | `lang/` |
| [1968](https://github.com/temecms/teme/issues/1968) | Several writers' names aren't joined as the page's language does | Joins them the English way | `partials/authors` |
| [1971](https://github.com/temecms/teme/issues/1971) | Nothing draws a field by its type | Draws each kind itself | `partials/fields` |

## Teme has it now, Vervain doesn't use it yet

- **Pinterest and Telegram** are named by Teme, so `partials/follow` needn't read them from the address.
- **`$site->social`** holds the follow links typed under Settings › General, with their icons. Vervain still asks for a menu.
- **`$term`** tells a Featured posts card which category it lists. Vervain still works it out from the stories.

## Good to know

- **`$alternates` is already the list the owner asked for:** only the languages a page can be read in, and nothing when there is only one.
- **`$page->blocks` leaves out what plugins insert,** such as ads, so the text is read from `$page->bodyHtml`.
- **Markup a plugin inserts may hold a bare `<` inside an attribute,** which is valid HTML. Whatever rewrites the text must not take it for a tag, or harmless words come alive as code. `views/partials/body.blade.php` rewrites only plainly written tags, takes nothing out of the text, and leaves the whole text alone if any of it is oddly written. After any change there, run `tests/body.php`, the attacks it must survive, and `tests/body-random.php`, which found one nobody had thought of.
- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **A region with `minWidth` is fetched by core's script and drawn in a box of its own,** so its space is held by the theme, and a style can't expect the region to be a direct child of the ad.
- **`@regionHasContent` draws the region,** once, and Teme keeps it. Anything its cards need to know, such as the stories already on the page, must be noted on the request before asking.
