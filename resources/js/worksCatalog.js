const ENTER_MS = 520;

export const initWorksCatalog = () => {
    const root = document.querySelector('[data-works-catalog]');

    if (!root) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const tabs = [...root.querySelectorAll('[data-works-tab]')];
    const panels = [...root.querySelectorAll('[data-works-panel]')];
    let enterTimer = null;

    const playEnter = (panel) => {
        if (reduceMotion) {
            return;
        }

        panel.classList.remove('is-entering');
        void panel.offsetWidth;
        panel.classList.add('is-entering');

        if (enterTimer !== null) {
            window.clearTimeout(enterTimer);
        }

        enterTimer = window.setTimeout(() => {
            panel.classList.remove('is-entering');
            enterTimer = null;
        }, ENTER_MS);
    };

    const activatePanel = (slug) => {
        panels.forEach((panel) => {
            const isActive = panel.dataset.worksPanel === slug;

            panel.classList.toggle('is-active', isActive);
            panel.hidden = !isActive;

            if (isActive) {
                playEnter(panel);
            } else {
                panel.classList.remove('is-entering');
            }
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const slug = tab.dataset.worksTab;

            if (!slug || tab.classList.contains('is-active')) {
                return;
            }

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('is-active', isActive);
                item.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            activatePanel(slug);
        });
    });

    const initial = panels.find((panel) => panel.classList.contains('is-active'));

    if (initial && !reduceMotion) {
        window.setTimeout(() => {
            initial.classList.remove('is-entering');
        }, ENTER_MS);
    }
};