import { createIcons } from 'lucide';
import { lucideIconRegistry } from './registry.js';

const DEFAULT_ATTRS = {
    'stroke-width': 1.5,
};

export const refreshLucideIcons = (root = document) => {
    const scope = root instanceof Document ? root : root.ownerDocument ?? document;
    const hasIcons = scope.querySelector('[data-lucide]');

    if (!hasIcons) {
        return;
    }

    if (Object.keys(lucideIconRegistry).length === 0) {
        console.warn(
            '[lucide] Ada elemen [data-lucide] tetapi registry kosong. Tambahkan ikon di resources/js/lucide/registry.js.',
        );

        return;
    }

    createIcons({
        icons: lucideIconRegistry,
        attrs: DEFAULT_ATTRS,
        nameAttr: 'data-lucide',
    });
};

export const initLucideIcons = () => {
    refreshLucideIcons(document);
};