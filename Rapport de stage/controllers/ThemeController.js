// =============================================
// Controller: ThemeController — Thème, couleur, police, lecture, impression, reset
// =============================================

const ThemeController = {
    /**
     * Applique un thème à l'interface
     */
    applyTheme(theme) {
        document.body.setAttribute('data-theme', theme);
        PreferencesModel.save(CONFIG.STORAGE_KEYS.THEME, theme);
    },

    /**
     * Applique une couleur principale
     */
    applyPrimaryColor(color) {
        document.documentElement.style.setProperty('--primary-color', color);
        const accentColor = PreferencesModel.adjustColorBrightness(color, 20);
        document.documentElement.style.setProperty('--accent-color', accentColor);
        PreferencesModel.save(CONFIG.STORAGE_KEYS.COLOR, color);
    },

    /**
     * Applique une police globale
     */
    applyFont(font) {
        const fontStacks = {
            'DM Sans': "'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
            'Inter': "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
            'Poppins': "'Poppins', 'DM Sans', sans-serif",
            'Lora': "'Lora', 'Georgia', serif",
            'Georgia': "'Georgia', 'Times New Roman', serif"
        };
        const fontStack = fontStacks[font] || fontStacks['DM Sans'];
        document.documentElement.style.setProperty('--font-body', fontStack);

        if (font === 'Georgia' || font === 'Lora') {
            document.documentElement.style.setProperty('--font-display', fontStack);
        } else {
            document.documentElement.style.setProperty('--font-display', "'DM Serif Display', Georgia, serif");
        }
        PreferencesModel.save(CONFIG.STORAGE_KEYS.FONT, font);
    },

    /**
     * Active/désactive le mode lecture
     */
    toggleReadingMode() {
        const isActive = document.body.classList.toggle('reading-mode');
        PreferencesModel.save(CONFIG.STORAGE_KEYS.READING_MODE, isActive ? 'true' : 'false');

        const btn = document.querySelector(CONFIG.SELECTORS.READING_MODE_BTN);
        if (btn) {
            btn.textContent = isActive ? '📖 Désactiver lecture' : '📖 Mode lecture';
            btn.setAttribute('aria-pressed', isActive);
        }
    },

    /**
     * Active le mode impression
     */
    activatePrintMode() {
        document.body.classList.add('print-mode');
        alert('Mode impression activé. Vous pouvez maintenant imprimer (Ctrl+P / Cmd+P) ou exporter en PDF.');
        setTimeout(() => {
            window.print();
            document.body.classList.remove('print-mode');
        }, 500);
    },

    /**
     * Réinitialise tous les styles
     */
    resetStyles() {
        if (!confirm('Voulez-vous réinitialiser tous les styles personnalisés ?')) return;

        const themeSelector = document.querySelector(CONFIG.SELECTORS.THEME_SELECTOR);
        if (themeSelector) { themeSelector.value = CONFIG.DEFAULTS.THEME; this.applyTheme(CONFIG.DEFAULTS.THEME); }

        const fontSelector = document.querySelector(CONFIG.SELECTORS.FONT_SELECTOR);
        if (fontSelector) { fontSelector.value = CONFIG.DEFAULTS.FONT; this.applyFont(CONFIG.DEFAULTS.FONT); }

        document.documentElement.removeAttribute('style');
        if (document.body.classList.contains('reading-mode')) this.toggleReadingMode();

        PreferencesModel.clearAll();
        alert('Tous les styles ont été réinitialisés !');
    },

    /**
     * Initialise tous les contrôles de personnalisation
     */
    init() {
        // Thème
        const themeSelector = document.querySelector(CONFIG.SELECTORS.THEME_SELECTOR);
        if (themeSelector) {
            const savedTheme = PreferencesModel.get(CONFIG.STORAGE_KEYS.THEME, CONFIG.DEFAULTS.THEME);
            themeSelector.value = savedTheme;
            this.applyTheme(savedTheme);
            themeSelector.addEventListener('change', (e) => this.applyTheme(e.target.value));
        }

        // Couleur
        const colorPicker = document.querySelector(CONFIG.SELECTORS.COLOR_PICKER);
        if (colorPicker) {
            const savedColor = PreferencesModel.get(CONFIG.STORAGE_KEYS.COLOR, null);
            if (savedColor) { colorPicker.value = savedColor; this.applyPrimaryColor(savedColor); }
            colorPicker.addEventListener('change', (e) => this.applyPrimaryColor(e.target.value));
        }

        // Police
        const fontSelector = document.querySelector(CONFIG.SELECTORS.FONT_SELECTOR);
        if (fontSelector) {
            const savedFont = PreferencesModel.get(CONFIG.STORAGE_KEYS.FONT, CONFIG.DEFAULTS.FONT);
            fontSelector.value = savedFont;
            if (savedFont !== CONFIG.DEFAULTS.FONT) this.applyFont(savedFont);
            fontSelector.addEventListener('change', (e) => this.applyFont(e.target.value));
        }

        // Mode lecture
        const readingBtn = document.querySelector(CONFIG.SELECTORS.READING_MODE_BTN);
        if (readingBtn) {
            const savedState = PreferencesModel.get(CONFIG.STORAGE_KEYS.READING_MODE, 'false');
            if (savedState === 'true') {
                document.body.classList.add('reading-mode');
                readingBtn.textContent = '📖 Désactiver lecture';
                readingBtn.setAttribute('aria-pressed', 'true');
            }
            readingBtn.addEventListener('click', () => this.toggleReadingMode());
        }

        // Impression
        const printBtn = document.querySelector(CONFIG.SELECTORS.PRINT_MODE_BTN);
        if (printBtn) printBtn.addEventListener('click', () => this.activatePrintMode());

        // Reset
        const resetBtn = document.querySelector(CONFIG.SELECTORS.RESET_BTN);
        if (resetBtn) resetBtn.addEventListener('click', () => this.resetStyles());
    }
};
