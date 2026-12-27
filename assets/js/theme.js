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

// A browser with no popovers, such as Safari on an iPhone X: the same buttons open and close the same menu.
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
    // Turned sideways or made wider, the menu stands beside the page and holds nothing back.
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
