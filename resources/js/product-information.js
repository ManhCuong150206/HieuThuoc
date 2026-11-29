document.querySelectorAll('[data-product-information]').forEach((information) => {
    const sizeControls = information.querySelector('[data-information-size]');
    const sizeButtons = sizeControls.querySelectorAll('[data-text-size]');

    sizeControls.hidden = false;
    sizeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            information.dataset.textSize = button.dataset.textSize;
            sizeButtons.forEach((option) => option.setAttribute('aria-pressed', String(option === button)));
        });
    });

    const toggle = information.querySelector('[data-information-toggle]');
    if (!toggle) return;

    const topics = information.querySelector('#product-information-topics');
    const toggleLabel = toggle.querySelector('[data-information-toggle-label]');
    const [descriptionLink, ...topicLinks] = information.querySelectorAll('.product-information-nav a');
    const firstTopic = topics.querySelector('h3');
    const currentTopicLink = () => topicLinks.find((link) => link.hash === window.location.hash);

    const setExpanded = (expanded) => {
        topics.hidden = !expanded;
        information.classList.toggle('is-collapsed', !expanded);
        toggle.setAttribute('aria-expanded', String(expanded));
        toggleLabel.textContent = expanded ? 'Thu gọn' : 'Xem thêm';
    };

    const setCurrent = (currentLink) => {
        information.querySelector('.product-information-nav [aria-current]')?.removeAttribute('aria-current');
        currentLink.setAttribute('aria-current', 'location');
    };

    const initialTopicLink = currentTopicLink();
    toggle.hidden = false;
    setExpanded(Boolean(initialTopicLink));
    setCurrent(initialTopicLink ?? descriptionLink);

    topicLinks.forEach((link) => {
        link.addEventListener('click', () => setExpanded(true));
    });

    window.addEventListener('hashchange', () => {
        const link = currentTopicLink();
        if (link && topics.hidden) {
            setExpanded(true);
            information.querySelector(link.hash).scrollIntoView();
        }
        setCurrent(link ?? descriptionLink);
    });

    toggle.addEventListener('click', () => {
        const expanded = topics.hidden;
        setExpanded(expanded);
        if (expanded) {
            setCurrent(topicLinks[0]);
            firstTopic.focus({ preventScroll: true });
            firstTopic.scrollIntoView();
        } else {
            if (currentTopicLink()) {
                const url = new URL(window.location.href);
                url.hash = '';
                window.history.replaceState(window.history.state, '', url);
            }
            setCurrent(descriptionLink);
            toggle.scrollIntoView({ block: 'nearest' });
        }
    });
});
