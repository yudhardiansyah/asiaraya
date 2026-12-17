const CLOSE_MS = 320;

const createGalleryModal = () => {
    const modal = document.createElement('div');
    modal.className = 'work-gallery-lightbox';
    modal.dataset.workLightboxModal = '';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-hidden', 'true');
    modal.setAttribute('aria-label', 'Galeri proyek');
    modal.hidden = true;

    modal.innerHTML = `
        <button type="button" class="work-gallery-lightbox__backdrop" tabindex="-1" aria-hidden="true"></button>
        <button type="button" class="work-gallery-lightbox__close" aria-label="Tutup galeri">&times;</button>
        <p class="work-gallery-lightbox__count" data-gallery-count>1 / 1</p>
        <button type="button" class="work-gallery-lightbox__nav work-gallery-lightbox__nav--prev" aria-label="Gambar sebelumnya">
            <span aria-hidden="true">&lsaquo;</span>
        </button>
        <button type="button" class="work-gallery-lightbox__nav work-gallery-lightbox__nav--next" aria-label="Gambar berikutnya">
            <span aria-hidden="true">&rsaquo;</span>
        </button>
        <div class="work-gallery-lightbox__stage" data-gallery-stage>
            <div class="work-gallery-lightbox__track" data-gallery-track></div>
        </div>
        <div class="work-gallery-lightbox__thumbs" data-gallery-thumbs role="tablist" aria-label="Thumbnail galeri"></div>
    `;

    document.body.appendChild(modal);

    return modal;
};

export const initWorkDetailLightbox = () => {
    const root = document.querySelector('[data-work-detail]');

    if (!root) {
        return;
    }

    const triggers = [...root.querySelectorAll('[data-work-carousel-open]')];

    if (triggers.length === 0) {
        return;
    }

    const images = triggers.map(
        (trigger) => trigger.dataset.workLightboxSrc ?? trigger.querySelector('img')?.getAttribute('src') ?? '',
    ).filter(Boolean);

    if (images.length === 0) {
        return;
    }

    document.querySelector('[data-work-lightbox-modal]')?.remove();

    const modal = createGalleryModal();
    const track = modal.querySelector('[data-gallery-track]');
    const thumbsWrap = modal.querySelector('[data-gallery-thumbs]');
    const countEl = modal.querySelector('[data-gallery-count]');
    const stage = modal.querySelector('[data-gallery-stage]');
    const prevBtn = modal.querySelector('.work-gallery-lightbox__nav--prev');
    const nextBtn = modal.querySelector('.work-gallery-lightbox__nav--next');
    const closeBtn = modal.querySelector('.work-gallery-lightbox__close');
    const backdrop = modal.querySelector('.work-gallery-lightbox__backdrop');

    track.innerHTML = images
        .map(
            (src, index) => `
            <figure class="work-gallery-lightbox__slide" data-gallery-slide="${index}">
                <img class="work-gallery-lightbox__slide-img" src="${src}" alt="" loading="lazy" decoding="async">
            </figure>
        `,
        )
        .join('');

    thumbsWrap.innerHTML = images
        .map(
            (src, index) => `
            <button type="button" class="work-gallery-lightbox__thumb" data-gallery-thumb="${index}"
                role="tab" aria-label="Gambar ${index + 1}">
                <img src="${src}" alt="" loading="lazy" decoding="async">
            </button>
        `,
        )
        .join('');

    const slides = [...track.querySelectorAll('[data-gallery-slide]')];
    const thumbs = [...thumbsWrap.querySelectorAll('[data-gallery-thumb]')];

    let currentIndex = 0;
    let closeTimer = null;
    let lastActive = null;
    let isOpen = false;

    const updateCount = () => {
        if (countEl) {
            countEl.textContent = `${currentIndex + 1} / ${images.length}`;
        }
    };

    const updateSlides = () => {
        slides.forEach((slide, index) => {
            slide.classList.toggle('is-active', index === currentIndex);
        });

        thumbs.forEach((thumb, index) => {
            const isActive = index === currentIndex;
            thumb.classList.toggle('is-active', isActive);
            thumb.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        updateCount();

        const activeSlide = slides[currentIndex];

        if (!activeSlide || !stage) {
            return;
        }

        const stageWidth = stage.clientWidth;
        const slideWidth = activeSlide.offsetWidth;
        const slideLeft = activeSlide.offsetLeft;
        const offset = stageWidth / 2 - slideLeft - slideWidth / 2;

        track.style.transform = `translate3d(${offset}px, 0, 0)`;
    };

    const setIndex = (index) => {
        currentIndex = (index + images.length) % images.length;
        updateSlides();
    };

    const close = () => {
        if (!isOpen) {
            return;
        }

        isOpen = false;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('is-work-lightbox-open');

        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
        }

        closeTimer = window.setTimeout(() => {
            modal.hidden = true;
            lastActive?.focus();
            lastActive = null;
            closeTimer = null;
        }, CLOSE_MS);
    };

    const open = (index, trigger) => {
        lastActive = trigger ?? null;
        currentIndex = index;
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('is-work-lightbox-open');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                updateSlides();
                modal.classList.add('is-open');
                closeBtn?.focus();
            });
        });

        isOpen = true;
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const index = Number.parseInt(trigger.dataset.workCarouselIndex ?? '0', 10);

            open(Number.isFinite(index) ? index : 0, trigger);
        });
    });

    prevBtn?.addEventListener('click', () => setIndex(currentIndex - 1));
    nextBtn?.addEventListener('click', () => setIndex(currentIndex + 1));

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const index = Number.parseInt(thumb.dataset.galleryThumb ?? '0', 10);

            if (Number.isFinite(index)) {
                setIndex(index);
            }
        });
    });

    closeBtn?.addEventListener('click', close);
    backdrop?.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (!isOpen) {
            return;
        }

        if (event.key === 'Escape') {
            close();
        }

        if (event.key === 'ArrowLeft') {
            setIndex(currentIndex - 1);
        }

        if (event.key === 'ArrowRight') {
            setIndex(currentIndex + 1);
        }
    });

    window.addEventListener('resize', () => {
        if (isOpen) {
            updateSlides();
        }
    });
};