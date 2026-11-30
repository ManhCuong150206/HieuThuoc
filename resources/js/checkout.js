import { formatMoney } from './money';
import { setupCheckoutSubmit, setupVoucher, showCheckoutErrors } from './vouchers';

document.querySelectorAll('[data-checkout]').forEach((form) => {
    const promotion = form.querySelector('[data-promotion]');
    const button = form.querySelector('[data-place-order]');
    const errors = form.querySelector('[data-checkout-errors]');
    const subtotalLabel = form.querySelector('[data-checkout-subtotal]');
    const shippingLabel = form.querySelector('[data-checkout-shipping]');
    const discountRow = form.querySelector('[data-checkout-discount]');
    const discountLabel = form.querySelector('[data-checkout-discount-label]');
    const discountValue = form.querySelector('[data-discount]');
    const totalLabel = form.querySelector('[data-total]');
    const voucher = setupVoucher(form.querySelector('[data-voucher-url]'), form, {
        initialQuote: JSON.parse(form.dataset.voucherQuote ?? 'null'),
        changed(quote, pending) {
            const busy = form.hasAttribute('aria-busy');
            if (promotion) {
                if (quote?.code) promotion.value = '';
                promotion.disabled = busy || pending || Boolean(quote?.code);
            }
            const subtotal = quote?.subtotal ?? Number(form.dataset.subtotal);
            const shipping = quote?.shipping_fee ?? Number(form.dataset.shipping);
            const discount = quote?.code ? quote.discount_amount : Number(promotion?.selectedOptions[0]?.dataset.amount || 0);
            subtotalLabel.textContent = formatMoney(subtotal);
            shippingLabel.textContent = quote?.shipping_discount ? 'Miễn phí' : formatMoney(shipping);
            discountRow.hidden = discount === 0;
            discountLabel.textContent = quote?.code ? 'Giảm giá voucher' : 'Giảm thêm cho đơn';
            discountValue.textContent = '−' + formatMoney(discount);
            totalLabel.textContent = formatMoney(subtotal - discount + shipping);
            button.disabled = busy || pending;
        },
    });
    promotion?.addEventListener('change', voucher.paint);
    setupCheckoutSubmit(form, button, 'Đang lưu đơn hàng…', voucher.paint,
        (messages) => showCheckoutErrors(errors, messages, voucher));
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) voucher.sync(true);
    });
    voucher.sync();
});
