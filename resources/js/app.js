import 'animate.css';
import { initHeroImageTrail } from './heroImageTrail.js';
import { initProcessStagger } from './processStagger.js';
import { initClientsCount } from './clientsCount.js';
import { initFooterBrandFit } from './footerBrandFit.js';
import { initPageTransition } from './pageTransition.js';
import { initWorksCatalog } from './worksCatalog.js';
import { initWorkDetail } from './workDetail.js';
import { initWorkDetailLightbox } from './workDetailLightbox.js';
import { initWorkDetailCarousel } from './workDetailCarousel.js';
import { initInsightDetail } from './insightDetail.js';
import { initCursorFollower } from './cursorFollower.js';
import { initSmoothScroll } from './smoothScroll.js';
import { initLucideIcons } from './lucide/initLucideIcons.js';
import { initWorkPadHoverCursor } from './workPadHoverCursor.js';
import { initHoverIconFollower } from './hoverIconFollower.js';
import { initExpertiseServiceHover } from './expertiseServiceHover.js';

const initSiteHeaderScroll = () => {
    const header = document.querySelector('[data-site-header]');

    if (!header) {
        return;
    }

    const threshold = 12;
    let ticking = false;

    const update = () => {
        header.classList.toggle('is-scrolled', window.scrollY > threshold);
        ticking = false;
    };

    const onScroll = () => {
        if (ticking) {
            return;
        }

        ticking = true;
        requestAnimationFrame(update);
    };

    update();
    window.addEventListener('scroll', onScroll, { passive: true });
};

const initSiteMenu = () => {
    const root = document.querySelector('[data-menu-root]');

    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-menu-panel]');
    const toggleBtn = root.querySelector('[data-menu-toggle]');
    const clock = root.querySelector('[data-menu-clock]');

    let clockTimer = null;

    const pad = (value) => String(value).padStart(2, '0');

    const updateClock = () => {
        if (!clock) {
            return;
        }

        const now = new Date();
        clock.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} LN`;
    };

    const setOpen = (isOpen) => {
        toggleBtn?.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        toggleBtn?.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        panel?.setAttribute('aria-hidden', isOpen ? 'false' : 'true');

        if (isOpen) {
            root.classList.add('is-open');
            panel?.removeAttribute('inert');
            panel?.classList.remove('pointer-events-none', 'opacity-0');
            panel?.classList.add('pointer-events-auto', 'is-open');
            updateClock();
            clockTimer = window.setInterval(updateClock, 1000);
        } else {
            root.classList.remove('is-open');
            panel?.classList.remove('pointer-events-auto', 'is-open');
            panel?.classList.add('pointer-events-none');

            if (clockTimer !== null) {
                window.clearInterval(clockTimer);
                clockTimer = null;
            }

            window.setTimeout(() => {
                if (panel?.classList.contains('is-open')) {
                    return;
                }

                panel?.setAttribute('inert', '');
                panel?.classList.add('opacity-0');
            }, 520);
        }
    };

    toggleBtn?.addEventListener('click', () => {
        setOpen(!root.classList.contains('is-open'));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel?.classList.contains('is-open')) {
            setOpen(false);
        }
    });
};

const initAnimateInView = () => {
    const elements = document.querySelectorAll('[data-animate-inview]');

    if (!elements.length) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const el = entry.target;
                const motion = el.dataset.animate || 'fadeInUp';
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                observer.unobserve(el);

                if (reduceMotion) {
                    el.classList.add('animate__animated', `animate__${motion}`);

                    return;
                }

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        el.classList.add('animate__animated', `animate__${motion}`);
                    });
                });
            });
        },
        { root: null, threshold: 0.12, rootMargin: '0px 0px 0px 0px' },
    );

    elements.forEach((el) => observer.observe(el));
};

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initCursorFollower();
    initPageTransition();
    initSiteHeaderScroll();
    initSiteMenu();
    initHeroImageTrail();
    initAnimateInView();
    initProcessStagger();
    initClientsCount();
    initFooterBrandFit();
    initWorksCatalog();
    initWorkDetail();
    initWorkDetailLightbox();
    initWorkDetailCarousel();
    initInsightDetail();
    initLucideIcons();
    initWorkPadHoverCursor();
    initHoverIconFollower();
    initExpertiseServiceHover();
});
