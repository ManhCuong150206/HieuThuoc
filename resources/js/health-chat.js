const chat = document.querySelector('[data-health-chat]');

if (chat) {
    const launcher = chat.querySelector('[data-chat-open]');
    const panel = chat.querySelector('dialog');
    const triggers = document.querySelectorAll(`[data-chat-open][aria-controls="${panel.id}"]`);
    const closeButton = chat.querySelector('[data-chat-close]');
    const history = chat.querySelector('[data-chat-history]');
    const status = chat.querySelector('[data-chat-status]');
    const form = chat.querySelector('form');
    const input = form.elements.namedItem('message');
    const submitButton = form.querySelector('[type="submit"]');
    const viewport = window.visualViewport;
    const busyMessage = 'Hệ thống đang bận, vui lòng thử lại sau.';
    let returnFocus = launcher;

    const updateViewport = () => {
        panel.style.setProperty('--chat-viewport-height', `${viewport.height}px`);
        panel.style.setProperty('--chat-keyboard-inset', `${Math.max(0, window.innerHeight - viewport.height - viewport.offsetTop)}px`);
    };

    const scrollToLatest = () => {
        history.scrollTop = history.scrollHeight;
    };

    const appendMessage = (text, role, label) => {
        const bubble = document.createElement('p');
        bubble.className = `health-chat-bubble health-chat-bubble--${role}`;

        const speaker = document.createElement('span');
        speaker.className = 'sr-only';
        speaker.textContent = `${label}. `;
        bubble.append(speaker, document.createTextNode(text));
        history.append(bubble);
        scrollToLatest();
    };

    launcher.hidden = false;
    const openChat = (event) => {
        const trigger = event.currentTarget;
        if (panel.open) {
            if (trigger === launcher) panel.close();
            return;
        }

        returnFocus = trigger;
        panel.show();
        triggers.forEach((button) => button.setAttribute('aria-expanded', 'true'));
        if (viewport) {
            updateViewport();
            viewport.addEventListener('resize', updateViewport);
            viewport.addEventListener('scroll', updateViewport);
        }
        scrollToLatest();
    };
    triggers.forEach((trigger) => trigger.addEventListener('click', openChat));

    closeButton.addEventListener('click', () => panel.close());
    panel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !event.isComposing) {
            event.preventDefault();
            panel.close();
        }
    });
    panel.addEventListener('close', () => {
        if (panel.open) return;
        triggers.forEach((button) => button.setAttribute('aria-expanded', 'false'));
        viewport?.removeEventListener('resize', updateViewport);
        viewport?.removeEventListener('scroll', updateViewport);
        const menuToggle = returnFocus.closest('[data-site-header]')?.querySelector('[data-nav-toggle]');
        const focusTarget = menuToggle?.getClientRects().length ? menuToggle : returnFocus;
        focusTarget.focus({ preventScroll: true });
    });

    input.addEventListener('input', () => input.setCustomValidity(''));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submitButton.disabled) return;

        const message = input.value.trim();
        if (!message || message.length > input.maxLength) {
            input.setCustomValidity('Vui lòng nhập câu hỏi có từ 1 đến 500 ký tự.');
            input.reportValidity();
            return;
        }

        input.value = '';
        submitButton.disabled = true;
        status.textContent = 'Đang trả lời…';
        appendMessage(message, 'user', 'Bạn');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': form.elements.namedItem('_token').value,
                },
                body: JSON.stringify({ message }),
            });
            if (response.status === 419) {
                appendMessage('Phiên đã hết hạn. Vui lòng tải lại trang rồi thử lại.', 'notice', 'Thông báo');
                return;
            }

            const data = await response.json();

            if (response.ok && typeof data.reply === 'string') {
                appendMessage(data.reply, 'assistant', 'Trợ lý');
            } else if ([401, 422, 429].includes(response.status) && typeof data.message === 'string') {
                appendMessage(data.message, 'notice', 'Thông báo');
            } else {
                appendMessage(busyMessage, 'notice', 'Thông báo');
            }
        } catch {
            appendMessage(busyMessage, 'notice', 'Thông báo');
        } finally {
            status.textContent = '';
            submitButton.disabled = false;
            scrollToLatest();
        }
    });
}
