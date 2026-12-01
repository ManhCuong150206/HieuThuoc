const backToTop = document.querySelector('[data-back-to-top]');
if (backToTop) {
    const updateBackToTop = () => {
        backToTop.hidden = window.scrollY <= 0;
    };

    window.addEventListener('scroll', updateBackToTop, { passive: true });
    // The button starts hidden. A page can still open scrolled (hash, reload, history), so check once
    // after the next frame is laid out instead of forcing a synchronous layout inside pageshow.
    window.addEventListener('pageshow', () => {
        requestAnimationFrame(() => setTimeout(updateBackToTop));
    });
    backToTop.addEventListener('click', () => {
        document.getElementById('main-content').focus({ preventScroll: true });
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reducedMotion ? 'instant' : 'smooth' });
    });
}

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
