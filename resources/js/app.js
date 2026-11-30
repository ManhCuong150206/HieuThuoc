import './shopping';
import './cart';
import './checkout';
import './qr-payment';
import './admin-forms';
import './password-reset';
import './reviews';
import './discussion';
import './storefront';
import './product-information';
import './home-hero';
import './home-offers';
import './cart-redesign';
import './health-chat';

const backToTop = document.querySelector('[data-back-to-top]');
if (backToTop) {
    const updateBackToTop = () => {
        backToTop.hidden = window.scrollY <= 0;
    };

    updateBackToTop();
    window.addEventListener('scroll', updateBackToTop, { passive: true });
    window.addEventListener('pageshow', updateBackToTop);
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
