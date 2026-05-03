// =============================================
// View: AnimationView — Animations au scroll (fade-in)
// =============================================

const AnimationView = {
    /**
     * Initialise l'observation des éléments fade-in
     */
    init() {
        const fadeElements = document.querySelectorAll(CONFIG.SELECTORS.FADE_ELEMENTS);
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion) {
            fadeElements.forEach(el => el.classList.add('visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        fadeElements.forEach(el => observer.observe(el));
    }
};
