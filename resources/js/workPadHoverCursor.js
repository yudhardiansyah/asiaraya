const FINE_POINTER_QUERY = '(hover: hover) and (pointer: fine)';

export const initWorkPadHoverCursor = () => {
    if (!window.matchMedia(FINE_POINTER_QUERY).matches) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ease = reduceMotion ? 1 : 0.22;

    const links = document.querySelectorAll('[data-work-pad-cursor]');

    links.forEach((link) => {
        const cursor = link.querySelector('[data-work-pad-hover-cursor]');

        if (!cursor) {
            return;
        }

        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;
        let rafId = null;
        let isActive = false;

        const render = () => {
            cursor.style.left = `${currentX}px`;
            cursor.style.top = `${currentY}px`;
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
            const rect = link.getBoundingClientRect();
            targetX = event.clientX - rect.left;
            targetY = event.clientY - rect.top;
        };

        const stopTracking = () => {
            isActive = false;

            if (rafId !== null) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        };

        link.addEventListener('pointerenter', (event) => {
            if (event.pointerType && event.pointerType !== 'mouse') {
                return;
            }

            isActive = true;
            setTargetFromEvent(event);
            currentX = targetX;
            currentY = targetY;
            render();
            link.classList.add('is-hover-cursor-active');
        });

        link.addEventListener('pointermove', (event) => {
            if (!isActive) {
                return;
            }

            setTargetFromEvent(event);
            scheduleTick();
        });

        link.addEventListener('pointerleave', () => {
            stopTracking();
            link.classList.remove('is-hover-cursor-active');
        });

        link.addEventListener('pointercancel', () => {
            stopTracking();
            link.classList.remove('is-hover-cursor-active');
        });
    });
};