const find = document.querySelector('.find input');
for (const field of document.querySelectorAll('.find input, .ask input'))
field.placeholder = field.labels[0]?.textContent ?? '';
const menu = document.getElementById('menu');
let toSearch = false;
document.querySelector('[data-find]')?.addEventListener('click', () => (toSearch = true));
menu?.addEventListener('toggle', (e) => {
if (e.newState === 'open' && toSearch) find?.focus();
toSearch = false;
});
if (menu && !('popover' in HTMLElement.prototype)) {
const behind = document.querySelectorAll('.bar, .page');
let opener = null;
const set = (open) => {
menu.classList.toggle('open', open);
document.documentElement.classList.toggle('held', open);
for (const part of behind) part.inert = open;
};
const shut = () => {
if (!menu.classList.contains('open')) return;
set(false);
opener?.focus();
};
for (const button of document.querySelectorAll('.bar button'))
button.addEventListener('click', (e) => {
e.stopPropagation();
opener = button;
set(true);
(toSearch ? find : menu.querySelector('.menu-close'))?.focus();
toSearch = false;
});
menu.querySelector('.menu-close').addEventListener('click', shut);
addEventListener('click', (e) => !menu.contains(e.target) && shut());
addEventListener('keydown', (e) => e.key === 'Escape' && shut());
matchMedia('(min-width: 961px)').addEventListener('change', (e) => e.matches && set(false));
}
const sisters = document.querySelector('.publisher details');
if (sisters) {
addEventListener('click', (e) => {
if (!sisters.contains(e.target)) sisters.open = false;
});
addEventListener('keydown', (e) => {
if (e.key !== 'Escape' || !sisters.open) return;
sisters.open = false;
sisters.firstElementChild.focus();
});
}
const copy = document.querySelector('[data-copy]');
if (copy && navigator.clipboard?.writeText) {
const words = copy.textContent;
const status = copy.parentElement.querySelector('[role=status]');
let timer;
copy.hidden = false;
copy.addEventListener('click', async () => {
try {
await navigator.clipboard.writeText(copy.dataset.copy);
} catch {
return;
}
copy.textContent = status.textContent = copy.dataset.done;
clearTimeout(timer);
timer = setTimeout(() => {
copy.textContent = words;
status.textContent = '';
}, 2500);
});
}
