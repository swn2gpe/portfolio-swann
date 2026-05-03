<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Swann Phibel | Développeur Web' ?></title>
    <!-- Polices modernes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Space+Grotesk:wght@500;700&family=Permanent+Marker&display=swap" rel="stylesheet">
    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Styles -->
    <link rel="stylesheet" href="style.css">
    <?php if (!empty($customStyles)): ?>
    <style><?= $customStyles ?></style>
    <?php endif; ?>
</head>
<body>
    <div class="noise-overlay"></div>

    <nav class="navbar">
        <div class="logo">Swann<span class="dot">.</span></div>
        <div class="menu-toggle"><i class="fa-solid fa-bars"></i></div>
        <ul class="nav-links">
            <li><a href="<?= url('home') ?>" class="<?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">Accueil</a></li>
            <li><a href="<?= url('about') ?>" class="<?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>">À Propos</a></li>
            <li><a href="<?= url('portfolio') ?>" class="<?= ($currentPage ?? '') === 'portfolio' ? 'active' : '' ?>">Réalisations</a></li>
            <li><a href="<?= url('experience') ?>" class="<?= ($currentPage ?? '') === 'experience' ? 'active' : '' ?>">Expériences</a></li>
            <li><a href="<?= url('certification') ?>" class="<?= ($currentPage ?? '') === 'certification' ? 'active' : '' ?>">Certifications</a></li>
            <li><a href="<?= url('veille') ?>" class="<?= ($currentPage ?? '') === 'veille' ? 'active' : '' ?>">Veille Technologique</a></li>
            <li><a href="<?= url('competences') ?>" class="<?= ($currentPage ?? '') === 'competences' ? 'active' : '' ?>">Compétences</a></li>
            <li><a href="<?= url('contact') ?>" class="<?= ($currentPage ?? '') === 'contact' ? 'active' : '' ?>">Contact</a></li>
            <?php if (!empty($_SESSION['admin_logged_in'])): ?>
            <li><a href="<?= url('admin') ?>" class="nav-admin-link <?= ($currentPage ?? '') === 'admin' ? 'active' : '' ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Page Transition Overlay -->
    <div class="page-transition-overlay" id="pageTransition">
        <div class="spray-layer"></div>
        <div class="spray-layer"></div>
        <div class="spray-layer"></div>
        <span class="spray-text">Swann.</span>
    </div>
    <script>
        // Instant check - before DOMContentLoaded to prevent flash
        (function() {
            if (sessionStorage.getItem('page-transitioning')) {
                document.getElementById('pageTransition').classList.add('active', 'pre-reveal');
            }
        })();
    </script>

    <main>
