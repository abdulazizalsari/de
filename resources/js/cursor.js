const root = document.documentElement;
const eligible = matchMedia('(hover: hover) and (pointer: fine) and (min-width: 1024px) and (prefers-reduced-motion: no-preference)');
let cleanup;

function initialize() {
    cleanup?.();
    if (!eligible.matches || root.dataset.cursor !== 'on') return;
    const controller = new AbortController();
    const listen = (target, type, fn) => target.addEventListener(type, fn, { signal: controller.signal, passive: true });
    const layer = document.createElement('div');
    layer.id = 'de-pointer';
    layer.setAttribute('aria-hidden', 'true');
    const dot = layer.appendChild(document.createElement('i'));
    const ring = layer.appendChild(document.createElement('span'));
    document.body.append(layer);
    let x, y, rx, ry, frame, last;
    const move = (element, a, b) => {
        element.style.transform = 'translate3d(' + a + 'px,' + b + 'px,0)';
    };
    function follow() {
        rx += (x - rx) * 0.15;
        ry += (y - ry) * 0.15;
        move(ring, rx, ry);
        frame = Math.abs(x - rx) + Math.abs(y - ry) > 0.25 ? requestAnimationFrame(follow) : 0;
    }
    function hide() {
        root.classList.remove('custom-cursor');
        layer.className = '';
        cancelAnimationFrame(frame);
        last = frame = null;
    }
    function handle(event) {
        const target = event.target;
        if (event.pointerType !== 'mouse' || !target.closest || target.closest('input, textarea, select, [contenteditable], iframe, embed, object, dialog')) return hide();
        x = event.clientX;
        y = event.clientY;
        if (!last) {
            rx = x;
            ry = y;
            move(ring, x, y);
        }
        if (last !== target) {
            layer.classList.toggle('over', Boolean(target.closest('a,button,.de-card,.de-solution,[role=button]')));
            layer.classList.toggle('light', Boolean(target.closest('[data-deep],footer,.de-solution-featured,.de-metrics,.de-primary,.de-growth a')));
            last = target;
        }
        move(dot, x, y);
        root.classList.add('custom-cursor');
        if (!frame) frame = requestAnimationFrame(follow);
    }
    listen(window, 'pointermove', handle);
    listen(window, 'pointerover', handle);
    listen(window, 'pointerdown', e => e.pointerType === 'mouse' ? layer.classList.add('pressed') : hide());
    listen(window, 'pointerup', () => layer.classList.remove('pressed'));
    listen(document.documentElement, 'pointerleave', hide);
    listen(window, 'blur', hide);
    listen(window, 'pointercancel', hide);
    cleanup = () => { hide(); controller.abort(); layer.remove(); cleanup = null; };
}
eligible.addEventListener('change', initialize);
initialize();
