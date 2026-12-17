export const initWorkDetailCarousel = () => {
    const root = document.querySelector('[data-work-detail-carousel]');

    if (!root) {
        return;
    }

    const viewport = root.querySelector('[data-work-carousel-viewport]');
    const track = root.querySelector('[data-work-carousel-track]');
    const prevBtn = root.querySelector('[data-work-carousel-prev]');
    const nextBtn = root.querySelector('[data-work-carousel-next]');

    if (!viewport || !track) {
        return;
    }

    const scrollStep = () => {
        const firstItem = track.querySelector('.work-detail__carousel-item');

        if (!firstItem) {
            return viewport.clientWidth;
        }

        const trackStyles = window.getComputedStyle(track);
        const gap = Number.parseFloat(trackStyles.columnGap || trackStyles.gap || '0') || 0;

        return firstItem.offsetWidth + gap;
    };

    const updateNavState = () => {
        const maxScroll = viewport.scrollWidth - viewport.clientWidth;
        const left = viewport.scrollLeft;

        if (prevBtn) {
            prevBtn.disabled = left <= 1;
        }

        if (nextBtn) {
            nextBtn.disabled = left >= maxScroll - 1;
        }
    };

    const scrollByStep = (direction) => {
        viewport.scrollBy({
            left: direction * scrollStep(),
            behavior: 'smooth',
        });
    };

    prevBtn?.addEventListener('click', () => scrollByStep(-1));
    nextBtn?.addEventListener('click', () => scrollByStep(1));

    viewport.addEventListener('scroll', updateNavState, { passive: true });
    window.addEventListener('resize', updateNavState);

    updateNavState();
};