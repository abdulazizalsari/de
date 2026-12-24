import './bootstrap';
import './whatsapp';

const root = document.documentElement;
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const desktop = matchMedia('(min-width: 1024px)');
const header = document.querySelector('.de-header');
const bar = header.querySelector('.de-progress');
const topButton = document.querySelector('#back-top');
const opener = header.querySelector('[data-menu-toggle]');
const drawer = document.querySelector('#mobile-menu');
const theme = header.querySelector('[data-theme-toggle]');

try {
    const preference = localStorage.getItem('de-theme');
    root.classList.toggle('dark', preference ? preference === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
} catch {}
theme.addEventListener('click', () => {
    const dark = root.classList.toggle('dark');
    try { localStorage.setItem('de-theme', dark ? 'dark' : 'light'); } catch {}
});

// The native modal keeps the document outside the menu inert and handles Escape.
opener.addEventListener('click', () => {
    drawer.showModal();
    opener.setAttribute('aria-expanded', 'true');
    root.classList.add('menu-open');
});
drawer.addEventListener('close', () => {
    root.classList.remove('menu-open');
    opener.setAttribute('aria-expanded', 'false');
    opener.focus({ preventScroll: true });
});
drawer.addEventListener('click', e => {
    if (e.target === drawer || e.target.closest('a,[data-close]')) drawer.close();
});
drawer.addEventListener('keydown', e => {
    if (e.key !== 'Tab') return;
    const first = drawer.querySelector('button');
    const last = drawer.querySelector('.de-primary');
    if ((e.shiftKey && document.activeElement === first) || (!e.shiftKey && document.activeElement === last)) {
        e.preventDefault();
        (e.shiftKey ? last : first).focus();
    }
});
desktop.addEventListener('change', () => { if (desktop.matches && drawer.open) drawer.close(); });

let frame;
let lastY = Math.max(0, scrollY);
function updateScroll() {
    if (frame) return;
    frame = requestAnimationFrame(() => {
        frame = 0;
        const y = Math.max(0, scrollY);
        const limit = Math.max(1, root.scrollHeight - innerHeight);
        header.classList.toggle('is-scrolled', y > 24);
        if (!root.classList.contains('menu-open')) {
            if (y > lastY + 2 && y > 160) header.classList.add('is-hidden');
            else if (y < lastY - 2 || y <= 160) header.classList.remove('is-hidden');
        }
        lastY = y;
        bar.style.transform = 'scaleX(' + Math.max(0, Math.min(1, y / limit)) + ')';
        topButton.hidden = y <= 600;
    });
}
window.addEventListener('scroll', updateScroll, { passive: true });
window.addEventListener('resize', updateScroll);
window.addEventListener('pageshow', updateScroll);
updateScroll();
topButton.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: reduced.matches ? 'instant' : 'smooth' });
    header.querySelector('a').focus({ preventScroll: true });
});

if (!reduced.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const {target, isIntersecting} of entries) {
            if (!isIntersecting) continue;
            target.classList.add('is-visible');
            observer.unobserve(target);
        }
    }, { threshold: 0.04 });
    document.querySelectorAll('.de-reveal').forEach(element => {
        if (element.getBoundingClientRect().top < innerHeight) return;
        const siblings = element.parentElement.querySelectorAll(':scope > .de-reveal');
        const index = Math.max(0, [...siblings].indexOf(element));
        element.style.setProperty('--delay', Math.min(index, 5) * 60 + 'ms');
        element.classList.add('will-reveal');
        element.addEventListener('animationend', () => element.classList.remove('will-reveal'), { once: true });
        observer.observe(element);
    });
}
