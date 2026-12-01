document.querySelectorAll('[data-home-carousel]').forEach((carousel) => {
    const scenes = Array.from(carousel.querySelectorAll(':scope > [data-carousel-slide]'));
    const arrows = carousel.querySelector(':scope > [data-carousel-arrows]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = Number(carousel.dataset.homeCarousel);
    const sceneLoads = new Map();
    let active = 0;
    let requested = 0;
    let timer;
    let preloadTimer;

    function loadScene(index) {
        if (!sceneLoads.has(index)) {
            const scene = scenes[index];
            const template = scene.querySelector(':scope > template');
            if (template) {
                template.content.querySelectorAll('img').forEach((image) => {
                    image.loading = 'eager';
                });
                template.replaceWith(template.content);
            }
            sceneLoads.set(index, Promise.all(
                Array.from(scene.querySelectorAll('img'), (image) => image.decode().catch(() => {})),
            ));
        }
        return sceneLoads.get(index);
    }

    function schedule() {
        window.clearTimeout(timer);
        window.clearTimeout(preloadTimer);
        if (requested === active && !reducedMotion.matches && !document.hidden && !scenes[active].contains(document.activeElement)) {
            preloadTimer = window.setTimeout(() => loadScene((active + 1) % scenes.length), interval - 1000);
            timer = window.setTimeout(() => showScene(active + 1), interval);
        }
    }

    async function showScene(index) {
        const next = (index + scenes.length) % scenes.length;
        requested = next;
        if (next !== active) {
            schedule();
            await loadScene(next);
            if (requested !== next || active === next) return;
        }

        active = next;
        scenes.forEach((scene, position) => {
            const current = position === active;
            scene.classList.toggle('is-active', current);
            scene.inert = !current;
            if (current) {
                scene.removeAttribute('aria-hidden');
            } else {
                scene.setAttribute('aria-hidden', 'true');
            }
        });
        schedule();
    }

    arrows.querySelector('[data-carousel-previous]').addEventListener('click', () => showScene(requested - 1));
    arrows.querySelector('[data-carousel-next]').addEventListener('click', () => showScene(requested + 1));
    reducedMotion.addEventListener('change', schedule);
    document.addEventListener('visibilitychange', schedule);
    scenes.forEach((scene) => {
        scene.addEventListener('focusin', schedule);
        scene.addEventListener('focusout', () => queueMicrotask(schedule));
    });

    loadScene(active).then(schedule);
});
