import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

/** @type {Lenis | null} */
let lenisInstance = null;

const HEADER_SCROLL_OFFSET = -72;

const normalizePath = (path) => {
    if (!path || path === '/') {
        return '/';
    }

    return path.replace(/\/+$/, '') || '/';
};

export const getLenis = () => lenisInstance;

const scrollToHash = (hash, { immediate = false } = {}) => {
    if (!lenisInstance || !hash) {
        return;
    }

    const target = document.querySelector(hash);

    if (!target) {
        return;
    }

    lenisInstance.scrollTo(target, {
        offset: HEADER_SCROLL_OFFSET,
        immediate,
    });
};

const bindAnchorLinks = () => {
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (!link || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        if (link.origin !== window.location.origin) {
            return;
        }

        const url = new URL(link.href);
        const hash = url.hash;

        if (!hash) {
            return;
        }

        const linkPath = normalizePath(url.pathname);
        const currentPath = normalizePath(window.location.pathname);

        if (linkPath !== currentPath) {
            return;
        }

        const target = document.querySelector(hash);

        if (!target) {
            return;
        }

        event.preventDefault();
        scrollToHash(hash);
    });
};

const bindScrollLockObservers = () => {
    if (!lenisInstance) {
        return;
    }

    const syncLock = () => {
        const locked = document.body.classList.contains('is-work-lightbox-open');

        if (locked) {
            lenisInstance.stop();
        } else {
            lenisInstance.start();
        }
    };

    syncLock();

    const observer = new MutationObserver(syncLock);
    observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
};

export const initSmoothScroll = () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('scroll-smooth-native');

        return null;
    }

    lenisInstance = new Lenis({
        autoRaf: true,
        duration: 1.15,
        smoothWheel: true,
        wheelMultiplier: 0.92,
        touchMultiplier: 1.1,
    });

    bindAnchorLinks();
    bindScrollLockObservers();

    if (window.location.hash) {
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                scrollToHash(window.location.hash);
            });
        });
    }

    return lenisInstance;
};