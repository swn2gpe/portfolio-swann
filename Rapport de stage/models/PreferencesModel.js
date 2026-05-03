// =============================================
// Model: PreferencesModel — Configuration & stockage localStorage
// =============================================

const CONFIG = {
    STORAGE_KEYS: {
        THEME: 'rapport-theme',
        COLOR: 'rapport-primary-color',
        FONT: 'rapport-font',
        READING_MODE: 'rapport-reading-mode'
    },
    DEFAULTS: {
        THEME: 'light',
        FONT: 'DM Sans'
    },
    SELECTORS: {
        THEME_SELECTOR: '#themeSelector',
        COLOR_PICKER: '#colorPicker',
        FONT_SELECTOR: '#fontSelector',
        READING_MODE_BTN: '#readingMode',
        PRINT_MODE_BTN: '#printMode',
        RESET_BTN: '#resetStyles',
        PANEL: '#customPanel',
        PANEL_TOGGLE: '#panelToggle',
        PROGRESS_BAR: '#progressBar',
        NAV_LINKS: '.nav-link',
        FADE_ELEMENTS: '.fade-in',
        ACCORDION_HEADERS: '.accordion-header',
        GALLERY_ITEMS: '.gallery-item',
        LIGHTBOX: '#lightbox',
        LIGHTBOX_CONTENT: '#lightboxContent'
    }
};

const PreferencesModel = {
    /**
     * Sauvegarde une préférence dans le localStorage
     */
    save(key, value) {
        try {
            localStorage.setItem(key, value);
        } catch (e) {
            console.warn('LocalStorage non disponible:', e);
        }
    },

    /**
     * Récupère une préférence depuis le localStorage
     */
    get(key, defaultValue) {
        try {
            return localStorage.getItem(key) || defaultValue;
        } catch (e) {
            console.warn('LocalStorage non disponible:', e);
            return defaultValue;
        }
    },

    /**
     * Réinitialise toutes les préférences
     */
    clearAll() {
        try {
            Object.values(CONFIG.STORAGE_KEYS).forEach(key => localStorage.removeItem(key));
        } catch (e) {
            console.warn('Impossible de vider le localStorage:', e);
        }
    },

    /**
     * Ajuste la luminosité d'une couleur hexadécimale
     */
    adjustColorBrightness(color, amount) {
        const num = parseInt(color.replace('#', ''), 16);
        let r = Math.max(0, Math.min(255, (num >> 16) + amount));
        let g = Math.max(0, Math.min(255, ((num >> 8) & 0x00FF) + amount));
        let b = Math.max(0, Math.min(255, (num & 0x0000FF) + amount));
        return `#${((r << 16) | (g << 8) | b).toString(16).padStart(6, '0')}`;
    }
};
