document.querySelectorAll('[data-site-header]').forEach((header) => {
    const toggle = header.querySelector('[data-nav-toggle]');
    const drawer = header.querySelector('#header-drawer');
    if (!toggle || !drawer) return;
    const setOpen = (open) => {
        header.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
        document.documentElement.classList.toggle('nav-locked', open);
    };
    setOpen(false);
    toggle.addEventListener('click', () => setOpen(!header.classList.contains('is-open')));
    drawer.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && header.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (query) => {
        if (query.matches) setOpen(false);
    });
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
