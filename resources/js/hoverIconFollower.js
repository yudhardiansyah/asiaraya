const FINE_POINTER_QUERY = '(hover: hover) and (pointer: fine)';

const clamp = (value, min, max) => Math.max(min, Math.min(value, max));

export const initHoverIconFollower = () => {
    if (!window.matchMedia(FINE_POINTER_QUERY).matches) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ease = reduceMotion ? 1 : 0.22;

    document.querySelectorAll('[data-hover-icon-root]').forEach((root) => {
        const icon = root.querySelector('[data-hover-icon]');
        const bounds = root.querySelector('[data-hover-icon-bounds]') ?? icon?.parentElement;

        if (!icon || !bounds) {
            return;
        }

        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;
        let restX = 0;
        let restY = 0;
        let rafId = null;
        let isActive = false;
        let isReturning = false;

        const iconSize = () => ({
            w: icon.offsetWidth || 20,
            h: icon.offsetHeight || 20,
        });

        const measureRest = () => {
            const rootRect = root.getBoundingClientRect();
            const iconRect = icon.getBoundingClientRect();

            restX = iconRect.left - rootRect.left + iconRect.width / 2;
            restY = iconRect.top - rootRect.top + iconRect.height / 2;
        };

        const render = () => {
            icon.style.left = `${currentX}px`;
            icon.style.top = `${currentY}px`;
        };

        const tick = () => {
            const dx = targetX - currentX;
            const dy = targetY - currentY;

            if (Math.abs(dx) < 0.05 && Math.abs(dy) < 0.05) {
                currentX = targetX;
                currentY = targetY;
                render();

                if (isReturning && !isActive) {
                    root.classList.remove('is-hover-icon-active');
                    icon.style.left = '';
                    icon.style.top = '';
                    isReturning = false;
                }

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
            const rootRect = root.getBoundingClientRect();
            const boundsRect = bounds.getBoundingClientRect();
            const { w, h } = iconSize();
            const halfW = w / 2;
            const halfH = h / 2;

            const slotLeft = boundsRect.left - rootRect.left;
            const slotTop = boundsRect.top - rootRect.top;
            const slotRight = slotLeft + boundsRect.width;
            const slotBottom = slotTop + boundsRect.height;

            const localX = event.clientX - rootRect.left;
            const localY = event.clientY - rootRect.top;

            targetX = clamp(localX, slotLeft + halfW, slotRight - halfW);
            targetY = clamp(localY, slotTop + halfH, slotBottom - halfH);
        };

        root.addEventListener('pointerenter', (event) => {
            if (event.pointerType && event.pointerType !== 'mouse') {
                return;
            }

            isReturning = false;
            isActive = true;
            measureRest();
            setTargetFromEvent(event);
            currentX = targetX;
            currentY = targetY;
            render();
            root.classList.add('is-hover-icon-active');
        });

        root.addEventListener('pointermove', (event) => {
            if (!isActive) {
                return;
            }

            isReturning = false;
            setTargetFromEvent(event);
            scheduleTick();
        });

        root.addEventListener('pointerleave', () => {
            isActive = false;
            isReturning = true;
            targetX = restX;
            targetY = restY;
            scheduleTick();
        });

        root.addEventListener('pointercancel', () => {
            isActive = false;
            isReturning = true;
            targetX = restX;
            targetY = restY;
            scheduleTick();
        });
    });
};