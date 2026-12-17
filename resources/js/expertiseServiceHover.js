const HOVER_PREVIEW_QUERY = '(hover: hover) and (pointer: fine) and (min-width: 640px)';
const CURSOR_PREVIEW_GAP_PX = 20;
const HOVER_ROOT_SELECTOR = '[data-expertise-hover]';
const HOVER_PREVIEW_SELECTOR = '[data-expertise-hover-preview]';
const HOVER_ACTIVE_CLASS = 'is-expertise-preview-active';

const clamp = (value, min, max) => Math.max(min, Math.min(value, max));

const bindExpertiseHoverPreview = (host, ease) => {
    const preview = host.querySelector(HOVER_PREVIEW_SELECTOR);

    if (!preview) {
        return;
    }

    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;
    let rafId = null;
    let isActive = false;

    const previewSize = () => ({
        w: preview.offsetWidth || 160,
        h: preview.offsetHeight || 200,
    });

    const render = () => {
        preview.style.left = `${currentX}px`;
        preview.style.top = `${currentY}px`;
    };

    const tick = () => {
        const dx = targetX - currentX;
        const dy = targetY - currentY;

        if (Math.abs(dx) < 0.05 && Math.abs(dy) < 0.05) {
            currentX = targetX;
            currentY = targetY;
            render();
            rafId = null;

            return;
        }

        currentX += dx * ease;
        currentY += dy * ease;
        render();
        rafId = requestAnimationFrame(tick);
    };

    const scheduleTick = () => {
        if (rafId !== null) {
            return;
        }

        rafId = requestAnimationFrame(tick);
    };

    const setTargetFromEvent = (event) => {
        const rect = host.getBoundingClientRect();
        const { w, h } = previewSize();
        const localX = event.clientX - rect.left;
        const localY = event.clientY - rect.top;

        const maxX = Math.max(0, rect.width - w);
        const maxY = Math.max(0, rect.height - h);

        targetX = clamp(localX + CURSOR_PREVIEW_GAP_PX, 0, maxX);
        targetY = clamp(localY + CURSOR_PREVIEW_GAP_PX, 0, maxY);
    };

    const stopTracking = () => {
        isActive = false;
        host.classList.remove(HOVER_ACTIVE_CLASS);

        if (rafId !== null) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
    };

    host.addEventListener('pointerenter', (event) => {
        if (event.pointerType && event.pointerType !== 'mouse') {
            return;
        }

        isActive = true;
        host.classList.add(HOVER_ACTIVE_CLASS);
        setTargetFromEvent(event);
        currentX = targetX;
        currentY = targetY;
        render();
    });

    host.addEventListener('pointermove', (event) => {
        if (!isActive) {
            return;
        }

        setTargetFromEvent(event);
        scheduleTick();
    });

    host.addEventListener('pointerleave', stopTracking);
    host.addEventListener('pointercancel', stopTracking);
};

export const initExpertiseServiceHover = () => {
    if (!window.matchMedia(HOVER_PREVIEW_QUERY).matches) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ease = reduceMotion ? 1 : 0.22;

    document.querySelectorAll(HOVER_ROOT_SELECTOR).forEach((host) => {
        bindExpertiseHoverPreview(host, ease);
    });
};