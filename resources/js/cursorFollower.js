const FINE_POINTER_QUERY = '(hover: hover) and (pointer: fine)';

export const initCursorFollower = () => {
    const finePointer = window.matchMedia(FINE_POINTER_QUERY);

    if (!finePointer.matches) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ease = reduceMotion ? 1 : 0.22;

    const cursor = document.createElement('div');
    cursor.className = 'site-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);

    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 2;
    let currentX = targetX;
    let currentY = targetY;
    let isVisible = false;
    let rafId = null;

    const render = () => {
        cursor.style.transform = `translate3d(${currentX}px, ${currentY}px, 0) translate(-50%, -50%)`;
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

    const show = () => {
        if (isVisible) {
            return;
        }

        isVisible = true;
        cursor.classList.add('is-visible');
    };

    const hide = () => {
        if (!isVisible) {
            return;
        }

        isVisible = false;
        cursor.classList.remove('is-visible');
    };

    const onPointerMove = (event) => {
        if (event.pointerType && event.pointerType !== 'mouse') {
            return;
        }

        targetX = event.clientX;
        targetY = event.clientY;

        if (!isVisible) {
            currentX = targetX;
            currentY = targetY;
            render();
            show();
        }

        scheduleTick();
    };

    const onPointerLeaveWindow = (event) => {
        if (event.relatedTarget === null) {
            hide();
        }
    };

    render();
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    document.documentElement.addEventListener('mouseleave', onPointerLeaveWindow);
    document.documentElement.addEventListener('mouseenter', show);
    window.addEventListener('blur', hide);

    finePointer.addEventListener('change', (event) => {
        if (!event.matches) {
            cursor.remove();

            if (rafId !== null) {
                cancelAnimationFrame(rafId);
            }
        }
    });
};