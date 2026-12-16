const ENTER_MS = 520;

export const initInsightDetail = () => {
    const root = document.querySelector('[data-insight-detail]');

    if (!root) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.remove('is-entering');

        return;
    }

    window.setTimeout(() => {
        root.classList.remove('is-entering');
    }, ENTER_MS);
};