const touch = matchMedia('(any-pointer: coarse) and (prefers-reduced-motion: no-preference)');
function ripple(event) {
    const target = event.target.closest('a,button,.de-solution,.de-card');
    if (event.pointerType !== 'touch' || !target) return;
    const effect = document.createElement('span');
    effect.className = 'de-ripple';
    effect.setAttribute('aria-hidden', 'true');
    effect.style.transform = 'translate3d(' + event.clientX + 'px,' + event.clientY + 'px,0)';
    (target.closest('dialog') || document.body).append(effect);
    effect.addEventListener('animationend', () => effect.remove(), { once: true });
    setTimeout(() => effect.remove(), 500);
}
function sync() {
    document.removeEventListener('pointerdown', ripple);
    if (touch.matches && document.documentElement.dataset.touchfx === 'on') {
        document.addEventListener('pointerdown', ripple, { passive: true });
    }
}
touch.addEventListener('change', sync);
sync();
