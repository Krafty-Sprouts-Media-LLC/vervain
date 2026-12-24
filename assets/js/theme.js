// Vervain's script. Every page works without it: it names the search fields, moves Search to it, folds the
// publisher's list and copies a story's link.
const find = document.querySelector('.find input');
for (const field of document.querySelectorAll('.find input, .ask input'))
    field.placeholder = field.labels[0]?.textContent ?? '';

// The phone bar's Search opens the menu by itself; this puts the reader in its field.
const menu = document.getElementById('menu');
let toSearch = false;
document.querySelector('[data-find]')?.addEventListener('click', () => (toSearch = true));
menu?.addEventListener('toggle', (e) => {
    if (e.newState === 'open' && toSearch) find?.focus();
    toSearch = false;
});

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
