# AGENTS.md: Vervain

Read this before changing the theme. The workshop's own rules are in `../../AGENTS.md`.

## What this is

A magazine theme for Teme (`krafty-sprouts/vervain`, code `vervain`), designed for salusian.com and meant for any Teme site.

`PLAN.md` says what is done, what is next and what the owner decided. `README.md` is for the people who run a site.

## Where things are

| Path | What |
|---|---|
| `PLAN.md` | The stages, the owner's decisions and the open questions |
| `CHANGELOG.md` | What changed, for the people who run a site |
| `teme-theme.json` | The manifest: menus, regions, settings, colours, version |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/` | One file for each kind of page |
| `views/partials/` | The pieces. Each opens with a comment saying what it is given. `tale` is a story, `dept` a section of the front page, `listing` every other list |
| `lang/` | The theme's words in Spanish, German, Portuguese and French. A new word goes in all four |
| `assets/` | The sources of the stylesheet and the script |
| `public/build/` | What `node build.mjs` writes. Committed, never edited by hand |
| `tests/` | The checks, below. `dark.json` is a trial dark set, not part of the theme |
| `screenshots/`, `icon.png` | What Teme's directory and Settings › Design show. The directory takes no SVG, so the icon is drawn from `icon.svg`, at 512 by 512 |
| `FINDINGS.md` | Teme's gaps, and things worth knowing |
| `design/` | The approved design as working pages. Open `design/index.html` in a browser. **Not in the repository:** it holds a site's own articles, so git ignores it |

In `design/`, `css/salusian.css` is the whole look, `js/site.js` draws the pages, `js/words.js` holds the words in five languages, and `js/stories.js` and `articles/` hold the sample content. Add `?noads` to a page to see it with its ad places empty, and `?pages=24&page=12` to `section.html` to see a long archive.

## Rules

1. **One stage at a time.** Build only the stage the owner said yes to, show it, and stop.
2. **The design and the theme match.** A change the owner asks for goes into both, or into `PLAN.md` with the reason.
3. **It is not Wari in green.** Vervain shares Wari's calm and its side menu and nothing else. Never copy Wari's layouts or styles into it.
4. **A new version of the design goes in new files.** Never build one over another.
5. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`. Never Teme's own `App\` classes.
6. **No Tailwind, no Alpine, no libraries, no inline scripts.** Pages work with no script; the script only adds to them. Follow Livery (`../livery`), which is built this way.
7. **Ads belong to no network.** The places are regions, and an empty one shows nothing.
8. **Menus and categories are the owner's.** Draw what they give and change neither.
9. **Invent no words for the site:** no slogans, no made-up counts or claims, no "medically reviewed" unless the site says who did it.
10. **Never show a headline in a language other than the page's.**
11. **Every printed word goes through `__()`,** in plain English.
12. **Never commit a site's articles, people or pictures.** This repository is public. The screenshots use made-up stories and drawn pictures.
13. **Never run Teme's tests on balafama.** They empty its database.
14. **A release waits for the owner's yes, every time.** Pushing a version tag is the release: GitHub then publishes it, and sites can install it.
15. **Every colour is named by its job in `teme-theme.json`,** never written in a stylesheet or a view. That keeps dark mode possible at any time (`PLAN.md`).

A gap in Teme goes on temecms/teme's issues and into a `FINDINGS.md` here, never worked around in silence.

## Change and check

```bash
../../../node_modules/.bin/oxfmt -c .oxfmtrc.json assets/css/theme.css assets/js/theme.js tests/browser/*.mjs
node build.mjs                      # after any change to assets/
node tests/colours.mjs              # every colour has one home, and words can be read on what is behind them
node tests/version.mjs              # one version, within Teme's size limits
php tests/body.php                  # what is read from an article's text
php tests/body-random.php           # and that hostile text can't use it to bring code to life
node tests/browser/preview.mjs      # balafama wearing Vervain, read-only, at 127.0.0.1:8197. Stop it when done. /?sections=health,news tries chosen sections; ?topics and ?one on a section try its subsections and a single story; ?off=show_share switches a setting off; ?bio gives writers a bio; /_try/ holds the rare pages (see preview.php)
```

And from `balafama/`: `TEME_THEME_PATHS=workshop/themes/vervain php artisan teme:theme:check vervain`.

Then every kind of page, in five languages, at nine widths, light and in the trial dark set:

```bash
node tests/browser/sweep.mjs --draw   # draws 40 pages into tests/browser/.saved; slow on a busy PC, so run it in the background
node tests/browser/sweep.mjs --kept   # looks at them, in under a minute; enough after a change to the styles
```

Then `node tests/browser/old.mjs`: the phone menu in a browser with no popovers, such as Safari 16 on an iPhone X. A phone-sized window in a new Chrome is not an old phone, and a selector an old browser doesn't know drops its whole rule, so give a new one a rule of its own.

Balafama's articles are all English. With `design/texts.json` there (a list of `lang`, `slug`, `title` and `html`, never committed), the preview gives them real articles: `?lang=de` for the page and its titles, `?text=the-slug` for one article.

When a preview should have stopped, look for its port. A page can take longer than a quick request waits, so a request that fails proves nothing.

Look at the changed pages yourself too, on a phone and a computer.

## Talking to the owner

Plain words, no jargon, short. Say what was not checked.
