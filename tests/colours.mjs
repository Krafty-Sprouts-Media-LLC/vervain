// Every colour is named once, in teme-theme.json, and each pair used together can be read: node tests/colours.mjs
// Naming them by their job is what lets a dark set be added there at any time. dark.json is a trial one, held to the
// same rules; the theme does not ship it until the owner asks for dark mode.
import { readdirSync, readFileSync } from 'node:fs';

const read = (path) => readFileSync(new URL(`../${path}`, import.meta.url), 'utf8');
const problems = [];
const theme = JSON.parse(read('teme-theme.json'));
const trial = JSON.parse(read('tests/dark.json'));

const loose =
    /#[0-9a-f]{3,8}\b(?![^{};]*\{)|\b(?:rgb|hsl|hwb|lab|lch|oklab|oklch|color)a?\(|:\s*(?:white|black)\b/i;
const files = [
    'assets/css/theme.css',
    ...readdirSync(new URL('../views/', import.meta.url), { recursive: true })
        .filter((name) => name.endsWith('.php'))
        .map((name) => `views/${name.replaceAll('\\', '/')}`),
];
for (const file of files)
    read(file)
        .split('\n')
        .forEach((line, i) => {
            if (
                loose.test(
                    file.endsWith('.css')
                        ? line
                        : (line.match(/style="[^"]*"|(?:fill|stroke)="[^"]*"/g) ?? []).join(' '),
                )
            )
                problems.push(`${file}:${i + 1} writes a colour of its own: ${line.trim()}`);
        });

// Words need 4.5 to 1 on what is behind them; the edge of a box to type in needs 3 to 1.
const pairs = [
    ['contrast', 'base'],
    ['contrast', 'tint'],
    ['contrast', 'tint-deep'],
    ['muted', 'base'],
    ['muted', 'tint'],
    ['accent', 'base'],
    ['accent', 'tint'],
    ['wrong', 'base'],
    ['on-menu', 'menu'],
    ['on-menu', 'menu-lift'],
    ['menu-soft', 'menu'],
    ['menu-soft', 'menu-lift'],
    ['menu', 'on-menu'],
    ['on-button', 'button'],
    ['on-button', 'button-over'],
    ['edge', 'base', 3],
    ['menu-edge', 'menu', 3],
];
const light = (hex) =>
    [1, 3, 5]
        .map((at) => parseInt(hex.slice(at, at + 2), 16) / 255)
        .map((v) => (v <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4))
        .reduce((sum, v, i) => sum + v * [0.2126, 0.7152, 0.0722][i], 0);
function readable(name, colours) {
    for (const [words, ground, least = 4.5] of pairs) {
        const [a, b] = [light(colours[words]), light(colours[ground])].sort((x, y) => y - x);
        const contrast = (a + 0.05) / (b + 0.05);
        if (contrast < least)
            problems.push(
                `${name}: ${words} on ${ground} is ${contrast.toFixed(2)} to 1; it needs ${least}.`,
            );
    }
}
readable('light', { ...theme.tokens, ...theme.custom_tokens });

const core = Object.keys(theme.tokens).filter((name) => !name.startsWith('font-'));
const dark = [['the trial dark set', trial], ...(theme.custom_tokens_dark ? [['dark', theme]] : [])];
for (const [name, set] of dark) {
    const missing = [
        ...core.filter((key) => !(key in set.tokens_dark)),
        ...Object.keys(theme.custom_tokens).filter((key) => !(key in set.custom_tokens_dark)),
    ];
    if (missing.length) problems.push(`${name} has no ${missing.join(', ')}.`);
    else readable(name, { ...set.tokens_dark, ...set.custom_tokens_dark });
}

if (problems.length) {
    console.error(problems.join('\n'));
    process.exit(1);
}
console.log(
    `${files.length} files write no colour of their own; ${pairs.length} pairs can be read, light and dark.`,
);
