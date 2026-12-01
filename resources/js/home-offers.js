const rails = Array.from(document.querySelectorAll('[data-home-product-rail]'), (rail) => ({
    list: rail.querySelector('[data-product-rail-list]'),
    previous: rail.querySelector('[data-product-rail-scroll="-1"]'),
    next: rail.querySelector('[data-product-rail-scroll="1"]'),
}));

function setArrow(button, hidden, disabled) {
    if (button.hidden !== hidden) button.hidden = hidden;
    const value = String(disabled);
    if (button.getAttribute('aria-disabled') !== value) button.setAttribute('aria-disabled', value);
}

// Read every rail's geometry first, then write, so one rail's update never forces layout for the next.
function updateArrows(targets) {
    const states = targets.map(({ list }) => {
        const scrollLimit = list.scrollWidth - list.clientWidth;
        return { scrollLimit, scrollLeft: list.scrollLeft };
    });
    targets.forEach(({ previous, next }, index) => {
        const { scrollLimit, scrollLeft } = states[index];
        setArrow(previous, scrollLimit <= 1, scrollLeft <= 1);
        setArrow(next, scrollLimit <= 1, scrollLeft >= scrollLimit - 1);
    });
}

rails.forEach((rail) => {
    const { list } = rail;
    [rail.previous, rail.next].forEach((button) => {
        button.addEventListener('click', () => {
            if (button.getAttribute('aria-disabled') === 'true') return;

            const gap = parseFloat(getComputedStyle(list).columnGap);
            const step = list.firstElementChild.getBoundingClientRect().width + gap;
            list.scrollBy({ left: Number(button.dataset.productRailScroll) * step });
        });
    });

    list.addEventListener('scroll', () => updateArrows([rail]), { passive: true });
});

// One observer for both rails: its first notification sets the initial arrow state after layout.
const railByList = new Map(rails.map((rail) => [rail.list, rail]));
const resizeObserver = new ResizeObserver((entries) => {
    updateArrows(entries.map((entry) => railByList.get(entry.target)));
});
rails.forEach(({ list }) => resizeObserver.observe(list));
