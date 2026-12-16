const easeOutCubic = (progress) => 1 - (1 - progress) ** 3;

const formatCount = (value, decimals) =>
    decimals > 0 ? value.toFixed(decimals) : String(Math.round(value));

const runCountUp = (element, { to, suffix, decimals = 0, duration = 1650 }) => {
    const from = 0;
    const startedAt = performance.now();

    const tick = (now) => {
        const rawProgress = Math.min(1, (now - startedAt) / duration);
        const progress = easeOutCubic(rawProgress);
        const current = from + (to - from) * progress;

        element.textContent = `${formatCount(current, decimals)}${suffix}`;

        if (rawProgress < 1) {
            requestAnimationFrame(tick);

            return;
        }

        element.textContent = `${formatCount(to, decimals)}${suffix}`;
        element.dataset.countDone = 'true';
    };

    requestAnimationFrame(tick);
};

export const initClientsCount = () => {
    const block = document.querySelector('[data-clients-count]');

    if (!block) {
        return;
    }

    const counters = [...block.querySelectorAll('[data-count]')];

    if (!counters.length) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const play = () => {
        counters.forEach((element) => {
            if (element.dataset.countDone === 'true') {
                return;
            }

            const to = Number.parseFloat(element.dataset.countTo ?? '0');
            const suffix = element.dataset.countSuffix ?? '';
            const decimals = Number.parseInt(element.dataset.countDecimals ?? '0', 10);

            if (reduceMotion || Number.isNaN(to)) {
                element.textContent = `${formatCount(to, decimals)}${suffix}`;
                element.dataset.countDone = 'true';

                return;
            }

            runCountUp(element, { to, suffix, decimals });
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                play();
                observer.disconnect();
            });
        },
        { root: null, threshold: 0.35, rootMargin: '0px 0px -5% 0px' },
    );

    observer.observe(block);
};
