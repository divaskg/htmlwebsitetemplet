// Vanilla JS for the public site: mega menu and mobile menu.

const megaToggle = document.querySelector('[data-mega-toggle]');
const mega = document.getElementById('mega-products');

function setMega(open) {
    if (!megaToggle || !mega) return;
    megaToggle.setAttribute('aria-expanded', String(open));
    mega.dataset.open = String(open);
}

if (megaToggle && mega) {
    megaToggle.addEventListener('click', () => setMega(megaToggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', (e) => {
        if (!mega.contains(e.target) && !megaToggle.contains(e.target)) setMega(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && megaToggle.getAttribute('aria-expanded') === 'true') {
            setMega(false);
            megaToggle.focus();
        }
    });
}

const menuBtn = document.querySelector('[data-menu-btn]');
const mobileNav = document.getElementById('mobile-nav');

if (menuBtn && mobileNav) {
    menuBtn.addEventListener('click', () => {
        const open = menuBtn.getAttribute('aria-expanded') !== 'true';
        menuBtn.setAttribute('aria-expanded', String(open));
        mobileNav.dataset.open = String(open);
    });
}
