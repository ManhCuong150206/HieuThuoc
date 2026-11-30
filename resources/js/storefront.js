document.querySelectorAll('[data-site-header]').forEach((header) => {
    const toggle = header.querySelector('[data-nav-toggle]');
    const drawer = header.querySelector('#header-drawer');
    if (!toggle || !drawer) return;
    const categories = drawer.querySelector('[data-nav-categories]');
    const categoryTrigger = categories?.querySelector('summary');
    const desktop = window.matchMedia('(min-width: 1024px)');
    const setOpen = (open) => {
        header.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
        document.documentElement.classList.toggle('nav-locked', open);
        if (!open && categories) categories.open = false;
    };
    setOpen(false);
    toggle.addEventListener('click', () => setOpen(!header.classList.contains('is-open')));
    drawer.addEventListener('click', (event) => {
        if (event.target.closest('a, [data-chat-open]')) setOpen(false);
    });

    if (categories) {
        categories.addEventListener('pointerenter', (event) => {
            if (desktop.matches && event.pointerType === 'mouse') categories.open = true;
        });
        categories.addEventListener('pointerleave', (event) => {
            if (desktop.matches && event.pointerType === 'mouse' && !categories.querySelector(':focus-visible')) {
                categories.open = false;
            }
        });
        categories.addEventListener('focusout', (event) => {
            if (!categories.contains(event.relatedTarget)) categories.open = false;
        });
        document.addEventListener('pointerdown', (event) => {
            if (categories.open && !categories.contains(event.target)) categories.open = false;
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (categories?.open) {
            if (categories.contains(document.activeElement)) categoryTrigger.focus();
            categories.open = false;
        } else if (header.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    desktop.addEventListener('change', () => setOpen(false));
});

document.addEventListener('error', (event) => {
    const element = event.target;
    if (element instanceof HTMLImageElement && element.matches('[data-product-image]')) {
        element.hidden = true;
        if (element.nextElementSibling) element.nextElementSibling.hidden = false;
    }
}, true);

document.querySelectorAll('[data-product-image]').forEach((image) => {
    if (image.complete && image.naturalWidth === 0) {
        image.hidden = true;
        if (image.nextElementSibling) image.nextElementSibling.hidden = false;
    }
});
