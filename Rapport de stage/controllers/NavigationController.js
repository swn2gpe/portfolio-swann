// =============================================
// Controller: NavigationController — Navigation active, scroll, sidebar
// =============================================

const NavigationController = {
    /**
     * Met à jour la navigation active selon la section visible
     */
    updateActiveNavigation() {
        const sections = document.querySelectorAll('article[id], section[id]');
        const navLinks = document.querySelectorAll(CONFIG.SELECTORS.NAV_LINKS);
        const scrollPosition = window.scrollY + 100;

        let currentSection = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + section.offsetHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSection}`) {
                link.classList.add('active');
            }
        });
    },

    /**
     * Initialise le menu latéral gauche pour sélection d'année
     */
    initLeftSidebar() {
        document.querySelectorAll('.year-link').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href && href !== '#') {
                    e.preventDefault();
                    e.stopPropagation();
                    window.location.href = href;
                }
            });
        });
    },

    /**
     * Initialise la navigation : scroll tracking + sidebar
     */
    init() {
        let scrollTimeout;
        window.addEventListener('scroll', () => {
            if (scrollTimeout) clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                this.updateActiveNavigation();
                UIComponentsView.updateProgressBar();
            }, 50);
        });

        this.updateActiveNavigation();
        UIComponentsView.updateProgressBar();
        this.initLeftSidebar();
    }
};
