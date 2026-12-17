const TRANSITION_KEY = 'site-page-transition';
const LEAVE_MS = 360;
const ENTER_MS = 520;

const normalizePath = (path) => {
    if (!path || path === '/') {
        return '/';
    }

    return path.replace(/\/+$/, '') || '/';
};

const isModifiedClick = (event) =>
    event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0;

const resetPageTransitionState = () => {
    document.documentElement.classList.remove('is-page-leaving', 'is-page-enter-pending', 'is-page-entering');
    document.body.classList.remove('is-page-transition-active');

    document.querySelectorAll('[data-site-page] > *').forEach((child) => {
        child.style.removeProperty('transform');
        child.style.removeProperty('opacity');
        child.style.removeProperty('pointer-events');
    });
};

const restoreBfcachePage = () => {
    resetPageTransitionState();

    document.querySelectorAll('[data-animate-inview]:not(.animate__animated)').forEach((element) => {
        const motion = element.dataset.animate || 'fadeInUp';
        element.classList.add('animate__animated', `animate__${motion}`);
    });
};

export const initPageTransition = () => {
    const homePath = normalizePath(document.body?.dataset.homePath ?? '/');
    const studioPath = normalizePath(document.body?.dataset.studioPath ?? '/studio');
    const worksPath = normalizePath(document.body?.dataset.worksPath ?? '/works');
    const insightPath = normalizePath(document.body?.dataset.insightPath ?? '/insight');
    const expertisePath = normalizePath(document.body?.dataset.expertisePath ?? '/expertise');
    const transitionPaths = new Set([homePath, studioPath, worksPath, insightPath, expertisePath]);
    const currentPath = normalizePath(window.location.pathname);
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const isWorksDetailPath = (path) => {
        const normalized = normalizePath(path);

        return normalized.startsWith(`${worksPath}/`) && normalized.length > worksPath.length + 1;
    };

    const isInsightDetailPath = (path) => {
        const normalized = normalizePath(path);

        return normalized.startsWith(`${insightPath}/`) && normalized.length > insightPath.length + 1;
    };

    const isTransitionDestination = (path) =>
        transitionPaths.has(path) || isWorksDetailPath(path) || isInsightDetailPath(path);

    const canTransitionBetween = (from, to) => {
        if (from === to) {
            return false;
        }

        if (transitionPaths.has(from) && transitionPaths.has(to)) {
            return true;
        }

        if (transitionPaths.has(from) && isWorksDetailPath(to)) {
            return true;
        }

        if (isWorksDetailPath(from) && (to === worksPath || transitionPaths.has(to))) {
            return true;
        }

        if (isWorksDetailPath(from) && isWorksDetailPath(to)) {
            return true;
        }

        if (transitionPaths.has(from) && isInsightDetailPath(to)) {
            return true;
        }

        if (isInsightDetailPath(from) && (to === insightPath || transitionPaths.has(to))) {
            return true;
        }

        return isInsightDetailPath(from) && isInsightDetailPath(to);
    };

    const runPageEnter = () => {
        let targetPath = null;

        try {
            targetPath = sessionStorage.getItem(TRANSITION_KEY);
            if (targetPath) {
                sessionStorage.removeItem(TRANSITION_KEY);
            }
        } catch {
            targetPath = null;
        }

        targetPath = normalizePath(targetPath);

        if (!targetPath || targetPath !== currentPath || !isTransitionDestination(currentPath)) {
            document.documentElement.classList.remove('is-page-enter-pending');

            return;
        }

        if (reduceMotion) {
            document.documentElement.classList.remove('is-page-enter-pending');

            return;
        }

        document.body.classList.add('is-page-transition-active');

        requestAnimationFrame(() => {
            document.documentElement.classList.add('is-page-entering');
        });

        window.setTimeout(() => {
            document.documentElement.classList.remove('is-page-enter-pending', 'is-page-entering');
            document.body.classList.remove('is-page-transition-active');
        }, ENTER_MS);
    };

    const navigateWithTransition = (href, targetPath) => {
        if (reduceMotion) {
            window.location.assign(href);

            return;
        }

        try {
            sessionStorage.setItem(TRANSITION_KEY, normalizePath(targetPath));
        } catch {
            window.location.assign(href);

            return;
        }

        document.documentElement.classList.add('is-page-leaving');
        document.body.classList.add('is-page-transition-active');

        window.setTimeout(() => {
            window.location.assign(href);
        }, LEAVE_MS);
    };

    window.addEventListener('pagehide', resetPageTransitionState);

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            restoreBfcachePage();
        }
    });

    document.addEventListener('click', (event) => {
        if (isModifiedClick(event)) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (!link || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        if (link.origin !== window.location.origin) {
            return;
        }

        const nextUrl = new URL(link.href);
        const nextPath = normalizePath(nextUrl.pathname);

        if (!canTransitionBetween(currentPath, nextPath)) {
            return;
        }

        event.preventDefault();
        navigateWithTransition(link.href, nextPath);
    });

    runPageEnter();
};