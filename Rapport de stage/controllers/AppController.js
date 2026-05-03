// =============================================
// Controller: AppController — Initialisation globale
// =============================================

function initApp() {
    // Models : chargés via PreferencesModel (global)

    // Controllers
    ThemeController.init();
    NavigationController.init();

    // Views
    AnimationView.init();
    GalleryView.init();
    UIComponentsView.init();
}

// Démarrage
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
