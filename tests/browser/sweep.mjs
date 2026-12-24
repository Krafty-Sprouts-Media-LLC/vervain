// Every kind of page, in every language, at nine widths, in the colours it has and in the trial dark ones:
//   node tests/browser/sweep.mjs            all of it, in a minute or two
//   node tests/browser/sweep.mjs --draw     only draws the pages and keeps them in .saved
//   node tests/browser/sweep.mjs --draw --missing   only those it could not draw the last time
//   node tests/browser/sweep.mjs --kept     only looks at the pages kept, for a change to the styles alone
// It looks for pages that scroll sideways, titles cut off, words too small or too faint, targets too small for a
// thumb, English left in another language, and anything but one main title. It draws balafama's pages through
// preview.php, and with design/texts.json there (see AGENTS.md) it gives them real articles in each language.
import { spawn } from 'node:child_process';
import { existsSync, mkdirSync, readFileSync, readdirSync, rmSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const theme = fileURLToPath(new URL('../../', import.meta.url));
const root = resolve(process.env.TEME_ROOT ?? join(theme, '../../..'));
const saved = join(theme, 'tests/browser/.saved');
const texts = join(theme, 'design/texts.json');
const real = existsSync(texts) ? JSON.parse(readFileSync(texts, 'utf8')) : [];
const boots = '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/';
const talk = '/startimes-customer-service-contact-and-simple-error-fixes/';
const widths = [320, 360, 390, 681, 820, 961, 1181, 1366, 1920];

const pages = {
    front: '/?sections=health,news',
    section: '/category/news/?topics',
    story: '/?one',
    article: boots,
    writers: `${boots}?bio`,
    talk,
    search: '/?s=fear',
    nothing: '/?s=zzqqx',
    writer: 'writer',
    'de writer': 'writer',
    page: '/about/',
    missing: '/no-such-page/',
    password: '/_try/wrong',
    refused: '/_try/refused',
    thread: '/_try/thread',
    error: '/_try/error',
};
for (const lang of ['es', 'de', 'pt_BR', 'fr']) {
    const own = real.filter((text) => text.lang === lang).sort((a, b) => b.title.length - a.title.length)[0];
    pages[`${lang} front`] = `/?sections=health,news&lang=${lang}`;
    pages[`${lang} section`] = `/category/news/?topics&lang=${lang}`;
    pages[`${lang} article`] = `${talk}?lang=${lang}${own ? `&text=${own.slug}` : ''}`;
    pages[`${lang} search`] = `/?s=fear&lang=${lang}`;
    pages[`${lang} missing`] = `/no-such-page/?lang=${lang}`;
    pages[`${lang} refused`] = `/_try/refused?lang=${lang}`;
}
const file = (name) => join(saved, `${name.replace(' ', '-')}.html`);
// An article has its own language, and Teme words its dates in it. Balafama's are all English, so both are set here.
const dated = (name, html) => {
    if (!name.includes(' ')) return html;
    const words = new Intl.DateTimeFormat(name.split(' ')[0].replace('_', '-'), { dateStyle: 'long' });
    return html
        .replace('<html lang="en"', `<html lang="${name.split(' ')[0].replace('_', '-')}"`)
        .replace(
            /(<time [^>]*datetime="([^"]+)"[^>]*>)\w+ \d+, \d{4}/g,
            (_, tag, at) => tag + words.format(new Date(at)),
        );
};
const problems = new Map();
const note = (what, where) => problems.set(what, [...(problems.get(what) ?? []), where]);

if (!process.argv.includes('--kept')) {
    if (!process.argv.includes('--missing')) rmSync(saved, { recursive: true, force: true });
    mkdirSync(saved, { recursive: true });
    const ports = [8201, 8202];
    const servers = ports.map((port) =>
        spawn(process.execPath, [join(theme, 'tests/browser/preview.mjs')], {
            env: { ...process.env, VERVAIN_PORT: String(port), VERVAIN_SWEEP: '1' },
            stdio: ['pipe', 'ignore', 'ignore'],
        }),
    );
    try {
        const waiting = Object.entries(pages).filter(([name]) => !existsSync(file(name)));
        await Promise.all(
            ports.map(async (port) => {
                const site = `http://127.0.0.1:${port}`;
                for (let tries = 0; tries < 50; tries++) {
                    if (await fetch(`${site}/themes/vervain/build/manifest.json`).catch(() => null)) break;
                    await new Promise((done) => setTimeout(done, 100));
                }
                for (let next = waiting.shift(); next; next = waiting.shift()) {
                    const get = (path) => fetch(site + path);
                    const writer = async () =>
                        (await (await get(talk)).text()).match(/href="[^"]*(\/author\/[^"/]+\/)"/)?.[1];
                    const asked =
                        next[1] === 'writer'
                            ? `${await writer()}${next[0] === 'writer' ? '?bio' : '?lang=de'}`
                            : next[1];
                    const answer = await get(asked);
                    const html = await answer.text();
                    if ((answer.status === 404) !== next[0].includes('missing')) {
                        note(`not the page asked for, ${answer.status}`, next[0]);
                        continue;
                    }
                    if (html.includes('</main>'))
                        writeFileSync(
                            file(next[0]),
                            dated(next[0], html.replaceAll(site, 'http://saved.test')),
                        );
                    else note('the page did not draw', next[0]);
                }
            }),
        );
    } finally {
        servers.forEach((server) => server.stdin.end());
    }
}

if (process.argv.includes('--draw')) {
    for (const [what, where] of problems) console.log(`${what}: ${where.join(', ')}`);
    console.log(`${readdirSync(saved).length} of ${Object.keys(pages).length} pages drawn.`);
    process.exit(problems.size === 0 ? 0 : 1);
}

const { tokens_dark, custom_tokens_dark } = JSON.parse(readFileSync(join(theme, 'tests/dark.json'), 'utf8'));
const dark = `:root{${Object.entries({ ...tokens_dark, ...custom_tokens_dark })
    .map(([name, value]) => `--teme-${name}:${value}`)
    .join(';')}}`;
const english = Object.keys(JSON.parse(readFileSync(join(theme, 'lang/de.json'), 'utf8'))).filter(
    (w) => /[a-z]{3}.* /i.test(w) && !w.includes(':'),
);
const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const chrome = await chromium.launch({ channel: 'chrome' });
const list = Object.keys(pages).filter((name) => existsSync(file(name)));
let looks = 0;
await Promise.all(
    [0, 1, 2, 3].map(async (nth) => {
        const page = await chrome.newPage();
        page.on('pageerror', (error) => note(`script error: ${error.message}`, ''));
        await page.route('**/*', (route) => {
            const path = decodeURIComponent(new URL(route.request().url()).pathname);
            if (path.startsWith('/_saved/'))
                return route.fulfill({
                    contentType: 'text/html; charset=utf-8',
                    body: readFileSync(file(path.slice(8))),
                });
            const places = [
                ['/themes/vervain/', 'public'],
                ['/storage/', join(root, 'storage/app/public')],
                ['/', join(root, 'public')],
            ];
            const [start, folder] = places.find(([prefix]) => path.startsWith(prefix));
            let from = resolve(theme, folder, path.slice(start.length));
            if (start === '/themes/vervain/' && /\.(css|js)$/.test(path) && !existsSync(from))
                from = join(
                    theme,
                    'public/build/assets',
                    readdirSync(join(theme, 'public/build/assets')).find((name) =>
                        name.endsWith(path.slice(path.lastIndexOf('.'))),
                    ),
                );
            return existsSync(from) && !/\.php$|[\\/]$/.test(from)
                ? route.fulfill({ path: from })
                : route.fulfill({ status: 404, body: '' });
        });
        for (const name of list.filter((_, i) => i % 4 === nth)) {
            await page.goto(`http://saved.test/_saved/${name}`);
            await page.evaluate(() => document.fonts.ready);
            const lang = name.includes(' ') ? name.split(' ')[0] : 'en';
            for (const scheme of ['light', 'dark']) {
                if (scheme === 'dark') await page.addStyleTag({ content: dark });
                for (const width of scheme === 'dark' ? [390, 1366] : widths) {
                    await page.setViewportSize({ width, height: 900 });
                    for (const found of await page.evaluate(look, {
                        english: lang === 'en' ? [] : english,
                        lang,
                    }))
                        note(found, `${name} ${width} ${scheme}`);
                    looks++;
                }
            }
        }
    }),
);
await chrome.close();
for (const [what, where] of problems)
    console.log(`${what}\n    ${where.length} times: ${where.slice(0, 5).join(', ')}`);
console.log(
    `${list.length} of ${Object.keys(pages).length} pages, ${looks} looks, ${problems.size} problems.`,
);
process.exitCode = problems.size === 0 && list.length === Object.keys(pages).length ? 0 : 1;

function look({ english, lang }) {
    const out = [];
    const shows = (e) => {
        const box = e.getBoundingClientRect();
        return box.width > 1 && box.height > 1 && e.checkVisibility({ visibilityProperty: true });
    };
    const say = (e) => `${e.tagName.toLowerCase()}.${e.className} "${e.textContent.trim().slice(0, 30)}"`;
    const said = document.documentElement.lang.replace('-', '_');
    if (said !== lang) out.push(`the page says it is in ${said}`);
    if (document.querySelectorAll('h1').length !== 1)
        out.push(`${document.querySelectorAll('h1').length} main titles`);
    if (document.documentElement.scrollWidth > innerWidth) {
        const wide = [...document.querySelectorAll('body *')].find(
            (e) => e.getBoundingClientRect().right > innerWidth + 1 && !e.closest('.table-scroll'),
        );
        out.push(`scrolls sideways: ${wide ? say(wide) : '?'}`);
    }
    document
        .querySelectorAll('h1, h2, h3, .places a, .tongues a, .pick, .pages a, button, summary, label')
        .forEach((e) => {
            if (
                shows(e) &&
                !e.closest('.sr-only, .table-scroll') &&
                !e.matches('.sr-only') &&
                e.scrollWidth > e.clientWidth + 4 &&
                getComputedStyle(e).display !== 'inline'
            )
                out.push(`cut off: ${say(e)}`);
        });

    const canvas = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const colour = (c) => {
        canvas.clearRect(0, 0, 1, 1);
        canvas.fillStyle = c;
        canvas.fillRect(0, 0, 1, 1);
        return [...canvas.getImageData(0, 0, 1, 1).data];
    };
    const light = (c) =>
        c
            .slice(0, 3)
            .map((v) => ((v /= 255) <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4))
            .reduce((sum, v, i) => sum + v * [0.2126, 0.7152, 0.0722][i], 0);
    const behind = (e) => {
        for (; e; e = e.parentElement) {
            const c = colour(getComputedStyle(e).backgroundColor);
            if (c[3] > 240) return c;
        }
        return [255, 255, 255];
    };
    const words = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    for (let node = words.nextNode(); node; node = words.nextNode()) {
        const e = node.parentElement;
        const text = node.data.trim();
        if (!text || e.closest('script, style, svg, .teme-hp')) continue;
        if (english.includes(text)) out.push(`still English: "${text}"`);
        if (
            e.closest('.sr-only, .teme-sr-only, .teme-skip-link, .skip, .ad, [aria-hidden="true"]') ||
            !shows(e)
        )
            continue;
        const style = getComputedStyle(e);
        // Words made see-through stand under an icon that says the same.
        if (colour(style.color)[3] === 0) continue;
        const [a, b] = [light(colour(style.color)), light(behind(e))].sort((x, y) => y - x);
        const contrast = (a + 0.05) / (b + 0.05);
        const size = parseFloat(style.fontSize);
        if (contrast < (size >= 24 ? 3 : 4.5)) out.push(`too faint, ${contrast.toFixed(1)}: ${say(e)}`);
        if (size < 12) out.push(`${size}px words: ${say(e)}`);
    }
    if (innerWidth < 500)
        document
            .querySelectorAll('main a, .bar a, .bar button, .foot a, main button, summary')
            .forEach((e) => {
                const inWords =
                    '.prose p, .prose li, .prose td, .teme-comment-body, .signed, .trail, .under, h1, h2, h3, .ad, .teme-privacy, .quiet, .say, .teme-errors, .top-say, .standfirst, .sr-only';
                if (shows(e) && e.getBoundingClientRect().height < 24 && !e.closest(inWords))
                    out.push(`small target: ${say(e)}`);
            });
    return [...new Set(out)];
}
