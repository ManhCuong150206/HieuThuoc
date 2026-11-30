const cart = document.querySelector('[data-cart-selection]');
if (cart) {
    // "Chọn tất cả" checkbox sync
    const selectAll = cart.querySelector('[data-cart-select-all]');
    const getItems = () => Array.from(cart.querySelectorAll('[data-cart-item]:not(:disabled)'));

    const syncSelectAll = () => {
        if (!selectAll) return;
        const items = getItems();
        const checkedCount = items.filter((item) => item.checked).length;
        selectAll.disabled = items.length === 0;
        selectAll.checked = items.length > 0 && checkedCount === items.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < items.length;
    };

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            getItems().forEach((item) => {
                item.checked = selectAll.checked;
            });
            cart.dispatchEvent(new Event('change', { bubbles: true }));
            getItems()[0]?.dispatchEvent(new Event('change', { bubbles: true }));
        });
        cart.addEventListener('change', (event) => {
            if (event.target.matches('[data-cart-item]')) syncSelectAll();
        });
        cart.addEventListener('cart:updated', syncSelectAll);
        syncSelectAll();
    }

    // Quantity -/+ steppers that drive the existing .quantity-form input
    cart.querySelectorAll('[data-cart-stepper]').forEach((stepper) => {
        const input = stepper.querySelector('input[name="quantity"]');
        const dec = stepper.querySelector('[data-cart-step="-1"]');
        const inc = stepper.querySelector('[data-cart-step="1"]');
        if (!input || !dec || !inc) return;

        const min = Number(input.min) || 1;
        const max = Number(input.max) || 999;

        const syncButtons = () => {
            const val = Number(input.value) || min;
            dec.disabled = val <= min;
            inc.disabled = val >= max;
        };

        dec.addEventListener('click', () => {
            const val = Number(input.value) || min;
            if (val > min) {
                input.value = String(val - 1);
                syncButtons();
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });

        inc.addEventListener('click', () => {
            const val = Number(input.value) || min;
            if (val < max) {
                input.value = String(val + 1);
                syncButtons();
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });

        input.addEventListener('input', syncButtons);
        syncButtons();
    });
}
