# Plan

What is done, what is next, and what the owner decided.

**The theme is built one stage at a time.** Each stage ends with something to look at, and the next starts only on the owner's yes.

## Stages

| Stage | What | State |
|---|---|---|
| 0 | The design, the name, the folder and these documents | Done, 24/12/2026 |
| 1 | The frame of every page (side menu, phone bar, publisher's line, footer, top ad) and the article page | Done, 24/12/2026 |
| 2 | The front page: lead, newest, a layout for each section, the ad places | Done, 24/12/2026 |
| 3 | Section, all stories, writer, search, plain page and "page not found", with page numbers | Done, 24/12/2026 |
| 4 | Comments, password pages, error pages and the theme's settings | Done, 24/12/2026 |
| 5 | Checks on real content in every language, screenshots and version 0.1.0 | Done. 0.1.0 released 24/12/2026 on the owner's yes |

**Listing it in Teme's directory** (temecms/directory, "Magazine and news") is prepared in 0.1.3, on the owner's yes of 27/12/2026. It waits for the iPhone X check, then the owner's yes to the release, then their yes to the pull request there.

## Decided

The design in `design/` is the fourth, and the one the owner approved. These are the choices behind it.

**Every page**

- A theme of its own. It keeps Wari's side menu and calm, and must not look like a copy of it.
- White pages; the side menu is a deep green.
- The top ad is above everything else in the page's column. The publisher's line is right under it, on every page.
- The publisher's line opens a list of sister sites. It appears nowhere else.
- Follow icons are in the side menu; phones show them in the footer too, because the menu is folded away there.
- Languages are a small list in the side menu. No page shows headlines in another language, or a line or box pointing to translations. On an article the list holds only the languages it can be read in, and disappears when there is only one.

**Front page**

- Every section shows. A section with a single story keeps it for its own place.
- It ends with a button to more stories, not page numbers.
- With nothing set up, the newest stories are grouped under their own sections, in the side menu's order. When the site places Featured posts cards in *Front page sections*, those are the sections instead, in the order placed.
- No story shows twice. A section whose stories are all shown above keeps its newest one, so it never disappears.

**Articles**

- No contents list.
- The picture is as wide as the text, and the side column starts beside it.
- Sharing is Facebook, X and Pinterest icons, and Copy link.
- Notes, numbered headings and questions are found in the writing itself, in English, Spanish, German, Portuguese and French. `tests/body.php` holds the rules.

**Lists**

- A section page opens with one large story, then a list. Its topics, which are its subsections, are buttons under the title.
- Pages are numbered on sections, all stories, writers and search. Long rows shorten: 1 … 11 12 13 … 24.
- A section with one story fills its page with the newest from the others.

**Ads**

| Place | Computers | Phones |
|---|---|---|
| Above every page, except plain pages and "page not found" | 970 × 90 | 320 × 100 |
| Between sections on the front page | 970 × 90 | 320 × 100 |
| Beside the stories, on the front page and lists | 300 × 250 | 300 × 250 |
| Beside the article, staying in view | 300 × 600 | not shown |
| Inside the article | Ad Placr's work, not the theme's | the same |

## Deliberate differences from the design

- **The phone menu is the browser's own popover,** so it opens with no script. It looks and behaves the same.
- **A story with no picture shows the first letter of its title,** or its number. The design shows Salusian's own S, which other sites don't have.
- **A tall or small picture is shown whole.** The design only had wide ones.
- **The word "Advertisement" stands above each ad,** because a real ad covers the grey box the design wrote it in.
- **In a large place, a story with no picture is its title on a tint,** not a big empty block.
- **The button says "More stories"** and leads to the older ones, because the newest are already on the page.
- **Topics are subsections.** The design took them from tags, but Teme tells a theme only a section's subsections.
- **There is no page of its own for all stories** on a site whose front page is its latest stories: the button there leads to the older ones, listed the same way. A site with a separate posts page gets the design's page.
- **"Page not found" has a search field,** and its way home is a quiet button beside it.
- **The comment form is Teme's own, styled:** its fields, order, help and privacy words are core's, so they stay right when Teme changes. The design's was a sketch.
- **The line about medical advice is a setting,** empty until the site writes one.

## Open

- **Dark mode: later, and ready for it.** The owner asked on 24/12/2026 for it to be filed and for the theme to be able to take it at any time. So every colour is named by its job in `teme-theme.json` and nowhere else, which `tests/colours.mjs` holds to. To add it: put `tokens_dark` and `custom_tokens_dark` there (`tests/dark.json` is a trial set, checked on every page by the sweep), a `color_scheme` setting, and `<x-teme::scheme-switch>` in the menu. Until then, never add a dark set without the setting, because Teme would follow each reader's device at once.
- **Nothing is needed from the owner to use the theme.** Follow links are a Teme menu, and pages, writers, bios and the logo are set in Teme; the theme only draws them. With no logo it writes the site's name.
