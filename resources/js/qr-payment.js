const page = document.querySelector('[data-qr-payment]');

if (page) {
    const details = page.querySelector('[data-qr-details]');
    const image = page.querySelector('[data-qr-image]');
    const timer = page.querySelector('[data-qr-timer]');
    const status = page.querySelector('[data-qr-status]');
    const code = page.querySelector('[data-qr-code]');
    const copyStatus = page.querySelector('[data-qr-copy-status]');
    const expiredMessage = 'Mã QR đã hết hạn. Đơn hàng đã được hủy.';
    let deadline = performance.now() + Number(page.dataset.remainingMs);
    let countdown;
    let polling;
    let request;
    let active = false;
    let finished = false;

    const showImageError = () => {
        image.hidden = true;
        page.querySelector('[data-qr-image-error]').hidden = false;
    };
    image?.addEventListener('error', showImageError);
    if (image?.complete && !image.naturalWidth) showImageError();

    page.querySelector('[data-qr-copy]').addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(code.value);
            copyStatus.textContent = 'Đã sao chép nội dung chuyển khoản.';
        } catch {
            code.focus();
            code.select();
            copyStatus.textContent = 'Nội dung đã được chọn để bạn sao chép.';
        }
        copyStatus.hidden = false;
    });

    function stop() {
        active = false;
        window.clearInterval(countdown);
        window.clearInterval(polling);
        request?.abort();
        request = null;
    }

    function finish(message) {
        finished = true;
        details.hidden = true;
        status.textContent = message;
        stop();
    }

    async function check(finalCheck = false) {
        if (!active || (request && !finalCheck)) return;

        request?.abort();
        const controller = new AbortController();
        request = controller;
        const timeout = window.setTimeout(() => controller.abort(), 7000);

        try {
            const response = await fetch(page.dataset.statusUrl, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': page.dataset.csrf },
                signal: controller.signal,
            });
            if (!active || request !== controller) return;
            if (response.status === 401 || response.status === 419) {
                finish('Phiên đăng nhập đã hết. Hãy đăng nhập lại để kiểm tra đơn hàng.');
                return;
            }
            if (!response.ok) return;

            const payment = await response.json();
            if (!active || request !== controller) return;
            if (payment.status === 'SUCCESS') {
                finish('Thanh toán thành công!');
                window.location.replace(payment.url);
            } else if (payment.status === 'EXPIRED') {
                finish(expiredMessage);
            } else if (payment.status === 'FAILED') {
                finish('Đơn hàng đã được hủy.');
            } else if (payment.status === 'PENDING' && Number.isFinite(payment.remaining_ms)) {
                deadline = Math.min(deadline, performance.now() + payment.remaining_ms);
            }
        } catch {
            // The next poll can recover from a temporary connection error.
        } finally {
            window.clearTimeout(timeout);
            if (request === controller) {
                request = null;
                if (finalCheck && active) finish('Mã QR đã hết hạn. Hãy kiểm tra trạng thái trong Đơn hàng.');
            }
        }
    }

    function updateTimer() {
        const seconds = Math.max(0, Math.ceil((deadline - performance.now()) / 1000));
        const value = [Math.floor(seconds / 60), seconds % 60].map((part) => String(part).padStart(2, '0')).join(':');
        if (timer.textContent !== value) timer.textContent = value;
        if (seconds === 0) {
            window.clearInterval(countdown);
            window.clearInterval(polling);
            details.hidden = true;
            status.textContent = 'Mã QR đã hết hạn. Đang kiểm tra trạng thái đơn hàng…';
            check(true);
        }
    }

    function start() {
        if (active || finished) return;
        active = true;
        polling = window.setInterval(() => check(), 4000);
        countdown = window.setInterval(updateTimer, 250);
        updateTimer();
        if (performance.now() < deadline) check();
    }

    window.addEventListener('pagehide', stop);
    window.addEventListener('pageshow', start);
    start();
}
