const ENTER_MS = 520;

export const initWorkDetail = () => {
    const root = document.querySelector('[data-work-detail]');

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