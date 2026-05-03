// =============================================
// View: GalleryView — Lightbox et galerie interactive
// =============================================

const GalleryView = {
    /**
     * Ouvre la lightbox avec le contenu d'un élément
     */
    openLightbox(item) {
        const lightbox = document.querySelector(CONFIG.SELECTORS.LIGHTBOX);
        const lightboxContent = document.querySelector(CONFIG.SELECTORS.LIGHTBOX_CONTENT);
        if (!lightbox || !lightboxContent) return;

        const clone = item.cloneNode(true);
        clone.style.cursor = 'default';

        lightboxContent.innerHTML = '';
        lightboxContent.appendChild(clone);

        lightbox.classList.add('active');
        lightbox.setAttribute('aria-hidden', 'false');
        lightbox.focus();
    },

    /**
     * Ferme la lightbox
     */
    closeLightbox() {
        const lightbox = document.querySelector(CONFIG.SELECTORS.LIGHTBOX);
        if (!lightbox) return;
        lightbox.classList.remove('active');
        lightbox.setAttribute('aria-hidden', 'true');
    },

    /**
     * Initialise les événements de la galerie
     */
    init() {
        const galleryItems = document.querySelectorAll(CONFIG.SELECTORS.GALLERY_ITEMS);
        const lightbox = document.querySelector(CONFIG.SELECTORS.LIGHTBOX);

        galleryItems.forEach(item => {
            item.addEventListener('click', () => this.openLightbox(item));
            item.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.openLightbox(item);
                }
            });
        });

        if (lightbox) {
            const closeBtn = lightbox.querySelector('.lightbox-close');
            if (closeBtn) closeBtn.addEventListener('click', () => this.closeLightbox());
            lightbox.addEventListener('click', (e) => { if (e.target === lightbox) this.closeLightbox(); });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && lightbox.classList.contains('active')) this.closeLightbox();
            });
        }
    }
};
