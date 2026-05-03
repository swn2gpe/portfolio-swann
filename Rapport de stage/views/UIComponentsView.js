// =============================================
// View: UIComponentsView — Accordéons, panneaux, notifications, barre de progression
// =============================================

const UIComponentsView = {
    /**
     * Toggle un élément d'accordéon
     */
    toggleAccordion(header) {
        const content = header.nextElementSibling;
        const isExpanded = header.getAttribute('aria-expanded') === 'true';
        header.setAttribute('aria-expanded', !isExpanded);
        content.classList.toggle('active');
    },

    /**
     * Initialise les accordéons
     */
    initAccordions() {
        document.querySelectorAll(CONFIG.SELECTORS.ACCORDION_HEADERS).forEach(header => {
            header.addEventListener('click', () => this.toggleAccordion(header));
            header.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleAccordion(header);
                }
            });
        });
    },

    /**
     * Initialise les panneaux marque-pages latéraux
     */
    initBookmarkPanels() {
        const panels = document.querySelectorAll('.bookmark-panel');

        panels.forEach(panel => {
            const tab = panel.querySelector('.bookmark-tab');
            if (!tab) return;

            tab.addEventListener('click', (e) => {
                e.stopPropagation();
                if (panel.classList.contains('active')) {
                    panel.classList.remove('active');
                } else {
                    panels.forEach(p => p.classList.remove('active'));
                    panel.classList.add('active');
                }
            });
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.bookmark-panel')) {
                panels.forEach(p => p.classList.remove('active'));
            }
        });
    },

    /**
     * Met à jour la barre de progression de lecture
     */
    updateProgressBar() {
        const progressBar = document.querySelector(CONFIG.SELECTORS.PROGRESS_BAR);
        if (!progressBar) return;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollTop = window.scrollY;
        const progress = (scrollTop / (documentHeight - windowHeight)) * 100;
        progressBar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
    },

    /**
     * Affiche une notification temporaire
     */
    showYearNotification(year) {
        const existingNotif = document.querySelector('.year-notification');
        if (existingNotif) existingNotif.remove();

        const notification = document.createElement('div');
        notification.className = 'year-notification';
        notification.innerHTML = `
            <span class="notif-icon">✓</span>
            <span class="notif-text">Rapport de stage ${year}${year === '1' ? 'ère' : 'e'} année sélectionné</span>
        `;
        document.body.appendChild(notification);
        setTimeout(() => notification.classList.add('show'), 10);
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    },

    /**
     * Initialise tous les composants UI
     */
    init() {
        this.initAccordions();
        this.initBookmarkPanels();
    }
};
