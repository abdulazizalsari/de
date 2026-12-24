// Floating WhatsApp widget: toggle, focus management, Escape and outside click.
const widget = document.querySelector('[data-de-whatsapp]');

if (widget && widget.dataset.ready !== 'true') {
    widget.dataset.ready = 'true';

    const toggle = widget.querySelector('[data-wa-toggle]');
    const panel = widget.querySelector('.de-wa-panel');
    const closeButton = widget.querySelector('[data-wa-close]');

    if (toggle && panel && closeButton) {
        let isOpen = false;

        const focusableItems = () => [...panel.querySelectorAll('a[href], button:not([disabled])')]
            .filter(item => item.offsetParent !== null);

        function setOpen(open, restoreFocus = true) {
            if (open === isOpen) return;
            isOpen = open;

            panel.classList.toggle('is-open', open);
            panel.setAttribute('aria-hidden', String(!open));
            toggle.setAttribute('aria-expanded', String(open));

            if (open) {
                panel.removeAttribute('inert');
                const target = panel.querySelector('[data-wa-agent]') || closeButton;
                requestAnimationFrame(() => target.focus({ preventScroll: true }));
            } else {
                panel.setAttribute('inert', '');
                if (restoreFocus) toggle.focus({ preventScroll: true });
            }
        }

        toggle.addEventListener('click', () => setOpen(!isOpen));
        closeButton.addEventListener('click', () => setOpen(false));

        // Close after choosing a contact so the panel is tidy when returning.
        panel.addEventListener('click', event => {
            if (event.target.closest('[data-wa-agent]')) setOpen(false, false);
        });

        document.addEventListener('pointerdown', event => {
            if (isOpen && !widget.contains(event.target)) setOpen(false, false);
        });

        document.addEventListener('keydown', event => {
            if (!isOpen) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                setOpen(false);
                return;
            }

            if (event.key !== 'Tab') return;
            const items = focusableItems();
            if (!items.length) return;
            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && (document.activeElement === first || !panel.contains(document.activeElement))) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && (document.activeElement === last || !panel.contains(document.activeElement))) {
                event.preventDefault();
                first.focus();
            }
        });
    }
}
