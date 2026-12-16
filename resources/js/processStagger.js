const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

/**
 * Scroll down through Process → progress naik → tangga penuh (seperti referensi).
 * Scroll up / section baru masuk → lebih rapat mendatar.
 */
export const initProcessStagger = () => {
    const section = document.querySelector('[data-process]');
    const grid = section?.querySelector('[data-process-stagger]') ?? section?.querySelector('.process-grid');

    if (!section || !grid) {
        return;
    }

    const desktopQuery = window.matchMedia('(min-width: 1024px)');
    const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    let staggerCurrent = 0.08;
    let frameScheduled = false;

    const minStagger = 0.08;

    const computeTargetStagger = () => {
        const rect = grid.getBoundingClientRect();
        const viewportHeight = window.innerHeight;

        const rangeStart = viewportHeight * 0.88;
        const rangeEnd = viewportHeight * 0.12;
        const progress = clamp((rangeStart - rect.top) / (rangeStart - rangeEnd), 0, 1);

        return minStagger + (1 - minStagger) * progress;
    };

    const applyStagger = (value) => {
        section.style.setProperty('--process-stagger', value.toFixed(4));
    };

    const tick = () => {
        frameScheduled = false;

        if (!desktopQuery.matches) {
            applyStagger(1);

            return;
        }

        if (reduceMotionQuery.matches) {
            applyStagger(1);

            return;
        }

        const target = computeTargetStagger();
        staggerCurrent += (target - staggerCurrent) * 0.12;

        if (Math.abs(target - staggerCurrent) < 0.002) {
            staggerCurrent = target;
        }

        applyStagger(staggerCurrent);

        if (Math.abs(target - staggerCurrent) >= 0.002) {
            frameScheduled = true;
            requestAnimationFrame(tick);
        }
    };

    const scheduleTick = () => {
        if (frameScheduled) {
            return;
        }

        frameScheduled = true;
        requestAnimationFrame(tick);
    };

    const syncStatic = () => {
        staggerCurrent = desktopQuery.matches && !reduceMotionQuery.matches ? computeTargetStagger() : 1;
        applyStagger(staggerCurrent);
    };

    desktopQuery.addEventListener('change', syncStatic);
    reduceMotionQuery.addEventListener('change', syncStatic);
    window.addEventListener('scroll', scheduleTick, { passive: true });
    window.addEventListener('resize', syncStatic, { passive: true });

    syncStatic();
    scheduleTick();
};
