import './bootstrap';

const root = document.documentElement;
const themeButton = document.querySelector('[data-theme-toggle]');
const menuButton = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

if (localStorage.getItem('de-theme') === 'dark' || (!localStorage.getItem('de-theme') && matchMedia('(prefers-color-scheme: dark)').matches)) {
    root.classList.add('dark');
}

themeButton?.addEventListener('click', () => {
    root.classList.toggle('dark');
    localStorage.setItem('de-theme', root.classList.contains('dark') ? 'dark' : 'light');
});

menuButton?.addEventListener('click', () => mobileMenu?.classList.toggle('hidden'));
