// The phone menu in a browser that has no popovers, such as Safari 16 on an iPhone X: node tests/browser/old.mjs
// It reads a page sweep.mjs saved, with every trace of popovers taken out of the page, the styles and the browser.
// That is an imitation in Chrome. A real old iPhone is still worth a look.
import { existsSync, readFileSync, readdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const theme = fileURLToPath(new URL('../../', import.meta.url));
const root = resolve(process.env.TEME_ROOT ?? join(theme, '../../..'));
const built = join(theme, 'public/build/assets');
const asset = (end) =>
    readFileSync(
        join(
            built,
            readdirSync(built).find((name) => name.endsWith(end)),
        ),
        'utf8',
    );
const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const chrome = await chromium.launch({ channel: 'chrome' });
const wrong = [];
const ok = (what, right) => {
    console.log(`${right ? 'ok   ' : 'WRONG'} ${what}`);
    if (!right) wrong.push(what);
};

for (const script of [true, false]) {
    const page = await (
        await chrome.newContext({ viewport: { width: 375, height: 812 }, javaScriptEnabled: script })
    ).newPage();
    page.setDefaultTimeout(5000);
    page.on('pageerror', (error) => ok(`no script error: ${error.message}`, false));
    await page.addInitScript(() => delete HTMLElement.prototype.popover);
    await page.route('**/*', (route) => {
        const path = new URL(route.request().url()).pathname;
        if (path === '/_old') {
            const html = readFileSync(join(theme, 'tests/browser/.saved/front.html'), 'utf8');
            return route.fulfill({
                contentType: 'text/html; charset=utf-8',
                body: html.replace(/ popover(target|targetaction)?(="[^"]*")?(?=[ >])/g, ''),
            });
        }
        if (path.endsWith('.css'))
            return route.fulfill({
                contentType: 'text/css',
                body: asset('.css').replaceAll(':popover-open', ':not-known-here'),
            });
        if (path.startsWith('/themes/vervain/build/') && path.endsWith('.js'))
            return route.fulfill({ contentType: 'text/javascript', body: asset('.js') });
        const file = join(theme, 'public', path.replace('/themes/vervain/', ''));
        return existsSync(file) && /\.woff2$/.test(file)
            ? route.fulfill({ path: file })
            : route.fulfill({ status: 404, body: '' });
    });
    await page.goto('http://saved.test/_old');
    const menu = page.locator('#menu');
    const [open, search] = [page.locator('.bar button').first(), page.locator('.bar [data-find]')];
    const shot = (name) =>
        process.env.SHOTS && page.screenshot({ path: join(process.env.SHOTS, `${name}.png`) });
    ok('the menu starts closed', !(await menu.isVisible()));
    ok('the bar is at the very top', (await page.locator('.bar').boundingBox()).y === 0);
    if (!script) {
        await page.locator('.bar noscript a, .bar a[href="#menu"]').first().click();
        ok('with no script, the link shows the menu', await menu.isVisible());
        continue;
    }
    await shot('old-closed');
    ok('both buttons show', (await open.isVisible()) && (await search.isVisible()));
    await open.click();
    ok('Menu opens it', await menu.isVisible());
    ok('it holds the focus', await menu.evaluate((e) => e.contains(document.activeElement)));
    await shot('old-open');
    await page.locator('.menu-close').click();
    ok('its cross closes it', !(await menu.isVisible()));
    ok('the focus goes back to Menu', await open.evaluate((e) => e === document.activeElement));
    await search.click();
    ok(
        'Search opens it, ready to type',
        await page.locator('.find input').evaluate((e) => e === document.activeElement),
    );
    await page.keyboard.press('Escape');
    ok('Escape closes it', !(await menu.isVisible()));
    await open.click();
    await page.mouse.click(365, 500);
    ok('a tap beside it closes it', !(await menu.isVisible()));
    ok(
        'and the page is free again',
        await page.evaluate(
            () =>
                !document.querySelector('[inert]') &&
                getComputedStyle(document.documentElement).overflow !== 'hidden',
        ),
    );
    await open.click();
    await page.setViewportSize({ width: 1200, height: 800 });
    ok(
        'made wide, the menu stands beside a free page',
        (await menu.isVisible()) && (await page.evaluate(() => !document.querySelector('[inert]'))),
    );
}
await chrome.close();
process.exitCode = wrong.length ? 1 : 0;
