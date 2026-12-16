const SAFETY_PX = 8;

const getBrandContentWidth = (parent) => {
    const rect = parent.getBoundingClientRect();
    const style = getComputedStyle(parent);
    const padL = parseFloat(style.paddingLeft) || 0;
    const padR = parseFloat(style.paddingRight) || 0;
    const viewport = document.documentElement.clientWidth;

    const innerLeft = rect.left + padL;
    const innerRight = Math.min(rect.right - padR, viewport);
    const viewportContent = Math.max(0, innerRight - innerLeft);

    return Math.max(1, Math.min(parent.clientWidth, viewportContent) - SAFETY_PX);
};

const shrinkUntilFits = (brand, maxWidth, fontSize) => {
    const viewport = document.documentElement.clientWidth;
    let size = fontSize;

    while (size > 12) {
        brand.style.fontSize = `${size}px`;

        const overflowsBox = brand.scrollWidth > maxWidth + 0.5;
        const overflowsViewport = brand.getBoundingClientRect().right > viewport - 2;

        if (!overflowsBox && !overflowsViewport) {
            return size;
        }

        size -= 0.35;
    }

    return 12;
};

const fitBrand = (brand) => {
    const parent = brand.parentElement;

    if (!parent) {
        return;
    }

    const maxWidth = getBrandContentWidth(parent);

    if (maxWidth <= 0) {
        return;
    }

    brand.style.whiteSpace = 'nowrap';
    brand.style.display = 'inline-block';
    brand.style.width = 'auto';
    brand.style.maxWidth = 'none';
    brand.style.verticalAlign = 'top';

    let low = 12;
    let high = 800;

    while (high - low > 0.2) {
        const mid = (low + high) / 2;
        brand.style.fontSize = `${mid}px`;

        if (brand.scrollWidth <= maxWidth) {
            low = mid;
        } else {
            high = mid;
        }
    }

    const fitted = shrinkUntilFits(brand, maxWidth, low);
    brand.style.fontSize = `${fitted}px`;
};

export const initFooterBrandFit = () => {
    const brand = document.querySelector('[data-footer-brand]');

    if (!brand) {
        return;
    }

    let frame = 0;

    const scheduleFit = () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => fitBrand(brand));
    };

    scheduleFit();

    if (document.fonts?.ready) {
        document.fonts.ready.then(scheduleFit).catch(() => {});
    }

    document.fonts?.addEventListener?.('loadingdone', scheduleFit);

    window.addEventListener('resize', scheduleFit, { passive: true });
    window.addEventListener('orientationchange', scheduleFit, { passive: true });

    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(scheduleFit);
        observer.observe(brand.parentElement ?? brand);
    }
};
