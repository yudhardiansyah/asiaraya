/**
 * Image trail adapted from Codrops "Image Trail Effects" demo 2 (MIT).
 * @see https://tympanus.net/Development/ImageTrailEffects/index2.html
 */

const MathUtils = {
    lerp: (a, b, n) => (1 - n) * a + n * b,
    distance: (x1, y1, x2, y2) => Math.hypot(x2 - x1, y2 - y1),
};

const easeOutExpo = (t) => (t >= 1 ? 1 : 1 - 2 ** (-10 * t));
const easeOutQuad = (t) => 1 - (1 - t) * (1 - t);

const trailFilter = (blurPx) => `grayscale(100%) blur(${blurPx}px)`;

export const initHeroImageTrail = () => {
    const hero = document.querySelector('[data-hero]');
    const trail = hero?.querySelector('[data-hero-trail]');

    if (!hero || !trail || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    const images = [...trail.querySelectorAll('.hero-trail__img')];

    if (images.length === 0) {
        return;
    }

    const states = images.map((el) => ({
        el,
        width: 0,
        height: 0,
        rafId: null,
    }));

    const measure = () => {
        states.forEach((state) => {
            state.width = state.el.offsetWidth || state.el.getBoundingClientRect().width;
            state.height = state.el.offsetHeight || state.el.getBoundingClientRect().height;
        });
    };

    const resetImage = (state) => {
        if (state.rafId !== null) {
            window.cancelAnimationFrame(state.rafId);
            state.rafId = null;
        }

        state.el.style.opacity = '0';
        state.el.style.transform = 'translate3d(0, 0, 0)';
        state.el.style.filter = trailFilter(0);
        state.el.style.zIndex = '1';
    };

    const isActive = (state) => state.rafId !== null || Number(state.el.style.opacity) > 0;

    let mousePos = { x: 0, y: 0 };
    let cacheMousePos = { x: 0, y: 0 };
    let lastMousePos = { x: 0, y: 0 };
    let pointerInside = false;

    let imgPosition = 0;
    let zIndexVal = 1;
    const threshold = 100;

    const getLocalPointer = (clientX, clientY) => {
        const rect = hero.getBoundingClientRect();

        return {
            x: clientX - rect.left,
            y: clientY - rect.top,
        };
    };

    const showNextImage = () => {
        const state = states[imgPosition];
        const img = state.el;

        resetImage(state);

        const startX = cacheMousePos.x - state.width / 2;
        const startY = cacheMousePos.y - state.height / 2;
        const endX = mousePos.x - state.width / 2;
        const endY = mousePos.y - state.height / 2;

        img.style.opacity = '1';
        img.style.zIndex = String(zIndexVal);
        img.style.filter = trailFilter(0);
        img.style.transform = `translate3d(${startX}px, ${startY}px, 0)`;

        const moveDuration = 700;
        const fadeDelay = 550;
        const fadeDuration = 900;
        const totalDuration = Math.max(moveDuration, fadeDelay + fadeDuration);
        const startedAt = performance.now();

        const tick = (now) => {
            const elapsed = now - startedAt;
            const moveT = Math.min(elapsed / moveDuration, 1);
            const x = MathUtils.lerp(startX, endX, easeOutExpo(moveT));
            const y = MathUtils.lerp(startY, endY, easeOutExpo(moveT));

            let opacity = 1;
            let blur = 0;

            if (elapsed >= fadeDelay) {
                const fadeT = Math.min((elapsed - fadeDelay) / fadeDuration, 1);
                opacity = 1 - easeOutQuad(fadeT);
                blur = easeOutQuad(fadeT) * 18;
            }

            img.style.opacity = String(opacity);
            img.style.filter = trailFilter(blur);
            img.style.transform = `translate3d(${x}px, ${y}px, 0)`;

            if (elapsed < totalDuration) {
                state.rafId = window.requestAnimationFrame(tick);
            } else {
                img.style.opacity = '0';
                img.style.filter = trailFilter(0);
                img.style.transform = 'translate3d(0, 0, 0)';
                state.rafId = null;
            }
        };

        state.rafId = window.requestAnimationFrame(tick);
    };

    const render = () => {
        if (pointerInside) {
            cacheMousePos.x = MathUtils.lerp(cacheMousePos.x || mousePos.x, mousePos.x, 0.1);
            cacheMousePos.y = MathUtils.lerp(cacheMousePos.y || mousePos.y, mousePos.y, 0.1);

            const distance = MathUtils.distance(mousePos.x, mousePos.y, lastMousePos.x, lastMousePos.y);

            if (distance > threshold) {
                showNextImage();

                zIndexVal += 1;
                imgPosition = imgPosition < states.length - 1 ? imgPosition + 1 : 0;
                lastMousePos = { ...mousePos };
            }

            let idle = true;

            for (const state of states) {
                if (isActive(state)) {
                    idle = false;
                    break;
                }
            }

            if (idle && zIndexVal !== 1) {
                zIndexVal = 1;
            }
        }

        window.requestAnimationFrame(render);
    };

    const waitForImages = () =>
        Promise.all(
            images.map(
                (img) =>
                    img.complete
                        ? Promise.resolve()
                        : new Promise((resolve) => {
                              img.addEventListener('load', resolve, { once: true });
                              img.addEventListener('error', resolve, { once: true });
                          }),
            ),
        ).then(() => {
            measure();
        });

    hero.addEventListener('pointerenter', (event) => {
        pointerInside = true;
        hero.classList.add('is-active');
        mousePos = getLocalPointer(event.clientX, event.clientY);
        cacheMousePos = { ...mousePos };
        lastMousePos = { ...mousePos };
    });

    hero.addEventListener('pointerleave', () => {
        pointerInside = false;
        hero.classList.remove('is-active');
        states.forEach(resetImage);
        zIndexVal = 1;
    });

    hero.addEventListener('pointermove', (event) => {
        mousePos = getLocalPointer(event.clientX, event.clientY);
    });

    window.addEventListener('resize', measure);

    waitForImages().then(() => {
        window.requestAnimationFrame(render);
    });
};
