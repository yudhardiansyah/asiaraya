const CLOSE_MS = 320;

const createModal = () => {
    const modal = document.createElement('div');
    modal.className = 'work-lightbox';
    modal.dataset.workLightboxModal = '';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-hidden', 'true');
    modal.hidden = true;

    modal.innerHTML = `
        <button type="button" class="work-lightbox__backdrop" aria-label="Tutup"></button>
        <div class="work-lightbox__panel">
            <figure class="work-lightbox__figure">
                <img class="work-lightbox__img" src="" alt="">
            </figure>
        </div>
    `;

    document.body.appendChild(modal);

    return modal;
};

const isClickInsideVisibleImage = (image, event) => {
    if (!image || event.target !== image) {
        return false;
    }

    const rect = image.getBoundingClientRect();

    if (rect.width === 0 || rect.height === 0) {
        return true;
    }

    const naturalWidth = image.naturalWidth;
    const naturalHeight = image.naturalHeight;

    if (!naturalWidth || !naturalHeight) {
        return true;
    }

    const { clientX, clientY } = event;

    if (
        clientX < rect.left ||
        clientX > rect.right ||
        clientY < rect.top ||
        clientY > rect.bottom
    ) {
        return false;
    }

    const elementRatio = rect.width / rect.height;
    const imageRatio = naturalWidth / naturalHeight;

    let renderedWidth;
    let renderedHeight;
    let offsetX;
    let offsetY;

    if (imageRatio > elementRatio) {
        renderedWidth = rect.width;
        renderedHeight = rect.width / imageRatio;
        offsetX = 0;
        offsetY = (rect.height - renderedHeight) / 2;
    } else {
        renderedHeight = rect.height;
        renderedWidth = rect.height * imageRatio;
        offsetX = (rect.width - renderedWidth) / 2;
        offsetY = 0;
    }

    const x = clientX - rect.left - offsetX;
    const y = clientY - rect.top - offsetY;

    return x >= 0 && x <= renderedWidth && y >= 0 && y <= renderedHeight;
};

export const initWorkDetailLightbox = () => {
    const root = document.querySelector('[data-work-detail]');

    if (!root) {
        return;
    }

    const triggers = [...root.querySelectorAll('[data-work-lightbox]')];

    if (triggers.length === 0) {
        return;
    }

    document.querySelector('[data-work-lightbox-modal]')?.remove();

    const modal = createModal();
    const image = modal.querySelector('.work-lightbox__img');
    let closeTimer = null;
    let lastActive = null;

    const close = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('is-work-lightbox-open');

        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
        }

        closeTimer = window.setTimeout(() => {
            modal.hidden = true;
            if (image) {
                image.removeAttribute('src');
            }

            lastActive?.focus();
            lastActive = null;
            closeTimer = null;
        }, CLOSE_MS);
    };

    const open = (src, trigger) => {
        if (!image || !src) {
            return;
        }

        lastActive = trigger;

        image.src = src;
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('is-work-lightbox-open');

        requestAnimationFrame(() => {
            modal.classList.add('is-open');
        });
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const src = trigger.dataset.workLightboxSrc ?? trigger.querySelector('img')?.getAttribute('src');

            open(src, trigger);
        });
    });

    modal.addEventListener('click', (event) => {
        if (!modal.classList.contains('is-open')) {
            return;
        }

        if (isClickInsideVisibleImage(image, event)) {
            return;
        }

        close();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            close();
        }
    });
};