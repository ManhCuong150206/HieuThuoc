document.querySelectorAll('[data-home-product-rail]').forEach((rail) => {
    const list = rail.querySelector('[data-product-rail-list]');
    const previous = rail.querySelector('[data-product-rail-scroll="-1"]');
    const next = rail.querySelector('[data-product-rail-scroll="1"]');

    function updateArrows() {
        const scrollLimit = list.scrollWidth - list.clientWidth;
        previous.hidden = next.hidden = scrollLimit <= 1;
        previous.setAttribute('aria-disabled', String(list.scrollLeft <= 1));
        next.setAttribute('aria-disabled', String(list.scrollLeft >= scrollLimit - 1));
    }

    [previous, next].forEach((button) => {
        button.addEventListener('click', () => {
            if (button.getAttribute('aria-disabled') === 'true') return;

            const gap = parseFloat(getComputedStyle(list).columnGap);
            const step = list.firstElementChild.getBoundingClientRect().width + gap;
            list.scrollBy({ left: Number(button.dataset.productRailScroll) * step });
        });
    });

    list.addEventListener('scroll', updateArrows, { passive: true });
    new ResizeObserver(updateArrows).observe(list);
    updateArrows();
});
