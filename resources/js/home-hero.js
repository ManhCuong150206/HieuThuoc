document.querySelectorAll('[data-home-carousel]').forEach(async (carousel) => {
    const scenes = Array.from(carousel.querySelectorAll(':scope > [data-carousel-slide]'));
    const arrows = carousel.querySelector(':scope > [data-carousel-arrows]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = Number(carousel.dataset.homeCarousel);
    let active = 0;
    let timer;

    function schedule() {
        window.clearTimeout(timer);
        if (!reducedMotion.matches && !document.hidden && !scenes[active].contains(document.activeElement)) {
            timer = window.setTimeout(() => showScene(active + 1), interval);
        }
    }

    function showScene(index) {
        active = (index + scenes.length) % scenes.length;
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

    arrows.querySelector('[data-carousel-previous]').addEventListener('click', () => showScene(active - 1));
    arrows.querySelector('[data-carousel-next]').addEventListener('click', () => showScene(active + 1));
    reducedMotion.addEventListener('change', schedule);
    document.addEventListener('visibilitychange', schedule);
    scenes.forEach((scene) => {
        scene.addEventListener('focusin', schedule);
        scene.addEventListener('focusout', () => queueMicrotask(schedule));
    });

    await Promise.all(scenes.flatMap((scene) => Array.from(scene.querySelectorAll('img'), (image) => image.decode().catch(() => {}))));
    schedule();
});
