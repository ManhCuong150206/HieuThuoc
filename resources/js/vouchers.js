import { formatMoney } from './money';

async function checkoutRequest(url, options) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            redirect: 'error',
            ...options,
            headers: { Accept: 'application/json', ...options.headers },
        });
        if (response.status === 401 || response.status === 419) {
            return { errors: { form: ['Phiên làm việc đã thay đổi. Vui lòng tải lại trang.'] } };
        }
        const data = await response.json();
        if (response.ok) return { data };
        if (response.status === 422 && data.errors) return { errors: data.errors };
        if (response.status === 429) return { errors: { form: ['Bạn đã thử quá nhiều lần. Vui lòng đợi một chút rồi thử lại.'] } };
    } catch {
        // A failed request leaves the controls available for another attempt.
    }
    return { errors: { form: ['Chưa nhận được kết quả. Vui lòng thử lại.'] } };
}

export function setupCheckoutSubmit(form, button, label, render, showErrors) {
    const originalLabel = button.textContent;
    const stop = () => {
        form.removeAttribute('aria-busy');
        button.textContent = originalLabel;
        render();
    };
    window.addEventListener('pageshow', stop);
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled || form.hasAttribute('aria-busy')) return;

        showErrors({});
        const body = new FormData(form);
        form.setAttribute('aria-busy', 'true');
        button.textContent = label;
        render();
        const { data, errors } = await checkoutRequest(form.action, { body });
        if (data?.url) {
            window.location.assign(data.url);
            return;
        }
        showErrors(errors ?? { form: ['Chưa nhận được kết quả. Vui lòng thử lại.'] });
        stop();
    });
}

export function setupVoucher(section, form, { selectedItems, initialQuote, changed }) {
    const toggle = section.querySelector('[data-voucher-toggle]');
    const selectedCode = section.querySelector('[data-voucher-selected]');
    const panel = section.querySelector('[data-voucher-options]');
    const list = section.querySelector('[data-voucher-list]');
    const listStatus = section.querySelector('[data-voucher-list-status]');
    const applied = section.querySelector('[data-voucher-code]');
    const remove = section.querySelector('[data-voucher-remove]');
    const feedback = section.querySelector('[data-voucher-feedback]');
    const key = section.dataset.voucherKey;
    const saved = window.history.state?.voucher;
    let code = saved?.key === key ? saved.code : applied.value;
    let quote = initialQuote?.code === code.toUpperCase() ? initialQuote : null;
    let request = null;
    let selectionKey = quote ? JSON.stringify(selectedItems?.()) : null;
    let listRequest = null;
    let listKey;
    let message = quote ? 'Đã áp dụng ' + quote.code + '.' : '';
    let invalid = false;

    const remember = (value) => {
        window.history.replaceState({ ...window.history.state, voucher: { key, code: value } }, '');
    };

    const paint = () => {
        const locked = form.hasAttribute('aria-busy');
        const choicesDisabled = locked || request !== null || selectedItems?.() === null;
        applied.value = quote?.code ?? '';
        selectedCode.textContent = applied.value;
        selectedCode.hidden = applied.value === '';
        toggle.disabled = locked;
        remove.disabled = locked || request !== null;
        remove.hidden = !code;
        for (const choice of list.querySelectorAll('button')) {
            choice.disabled = choicesDisabled;
            choice.setAttribute('aria-pressed', String(choice.dataset.voucherChoice === applied.value));
        }
        feedback.hidden = !message && request === null;
        feedback.textContent = request ? 'Đang kiểm tra mã…' : message;
        feedback.classList.toggle('auth-field-error', invalid);
        changed(quote, request !== null);
    };

    const requestVoucher = (selection, payload, signal) => checkoutRequest(section.dataset.voucherUrl, {
        signal,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value },
        body: JSON.stringify({
            ...payload,
            ...(selectedItems ? { items: (selection ?? []).map(([id]) => id) } : {}),
        }),
    });

    const refreshList = async (force = false) => {
        const selection = selectedItems?.();
        const currentKey = JSON.stringify(selection);
        if (panel.hidden || (!force && listKey === currentKey)) return;
        listKey = currentKey;
        listRequest?.abort();
        const pending = new AbortController();
        listRequest = pending;
        list.replaceChildren();
        listStatus.classList.remove('auth-field-error');
        listStatus.hidden = false;
        listStatus.textContent = 'Đang tải mã giảm giá…';

        const { data, errors } = await requestVoucher(selection, { list_vouchers: true }, pending.signal);
        if (listRequest !== pending) return;
        listRequest = null;
        if (errors) {
            listStatus.textContent = Object.values(errors).flat()[0];
            listStatus.classList.add('auth-field-error');
            return;
        }

        listStatus.textContent = 'Không có mã nào.';
        listStatus.hidden = data.vouchers.length !== 0;
        for (const option of data.vouchers) {
            const item = document.createElement('li');
            const choice = document.createElement('button');
            choice.type = 'button';
            choice.className = 'order-voucher-choice';
            choice.dataset.voucherChoice = option.code;
            const label = document.createElement('strong');
            label.textContent = option.code;
            const description = document.createElement('span');
            description.className = 'checkout-note';
            description.textContent = option.label + (option.minimum_subtotal ? ' · Đơn từ ' + formatMoney(option.minimum_subtotal) : '');
            choice.append(label, description);
            item.append(choice);
            list.append(item);
        }
        paint();
    };

    const setExpanded = (expanded) => {
        toggle.setAttribute('aria-expanded', String(expanded));
        panel.hidden = !expanded;
        if (expanded) {
            refreshList(true);
        } else {
            listRequest?.abort();
            listRequest = null;
        }
    };

    const preview = async (candidate) => {
        const selection = selectedItems ? selectedItems() : undefined;
        if (candidate && selection === null) return;
        request?.abort();
        const pending = new AbortController();
        request = pending;
        selectionKey = JSON.stringify(selection);
        message = '';
        invalid = false;
        paint();

        const { data, errors } = await requestVoucher(selection, { voucher_code: candidate || null }, pending.signal);
        if (request !== pending) return;
        request = null;
        if (errors) {
            if (candidate) quote = null;
            message = Object.values(errors).flat()[0];
            invalid = true;
        } else {
            quote = data;
            code = data.code ?? '';
            message = code ? 'Đã áp dụng ' + code + '.' : 'Đã bỏ mã giảm giá.';
            remember(code);
        }
        paint();
    };

    toggle.addEventListener('click', () => setExpanded(panel.hidden));
    list.addEventListener('click', (event) => {
        const choice = event.target.closest('[data-voucher-choice]');
        if (!choice || choice.disabled) return;
        toggle.focus();
        setExpanded(false);
        if (choice.dataset.voucherChoice === quote?.code) return;
        code = choice.dataset.voucherChoice;
        quote = null;
        preview(code);
    });
    section.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || panel.hidden) return;
        event.preventDefault();
        toggle.focus();
        setExpanded(false);
    });
    remove.addEventListener('click', () => {
        code = '';
        quote = null;
        remember('');
        toggle.focus();
        preview('');
    });

    return {
        sync(force = false) {
            const selection = selectedItems ? selectedItems() : undefined;
            refreshList(force);
            if (selection === null) {
                request?.abort();
                request = null;
                quote = null;
                selectionKey = null;
                message = '';
                invalid = false;
            } else if (code && (force || selectionKey !== JSON.stringify(selection))) {
                quote = null;
                preview(code);
                return;
            }
            paint();
        },
        reject(error) {
            request?.abort();
            request = null;
            quote = null;
            code = '';
            remember('');
            message = error;
            invalid = true;
            paint();
            toggle.focus();
        },
        paint,
    };
}

export function showCheckoutErrors(label, errors, voucher) {
    if (errors.voucher_code) voucher.reject(errors.voucher_code[0]);
    const messages = Object.entries(errors).filter(([name]) => name !== 'voucher_code').flatMap(([, values]) => values);
    label.hidden = messages.length === 0;
    label.textContent = messages.join(' ');
    if (messages.length) label.focus();
}
