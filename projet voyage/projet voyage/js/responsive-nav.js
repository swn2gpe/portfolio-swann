/**
 * Responsive Navigation â€” Earth Travel
 * Injects hamburger menu button and handles mobile nav toggle.
 * Auto-loads on all pages that include this script.
 */
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelector('.nav-links');
    if (!navbar || !navLinks) return;

    // Create hamburger button
    const menuBtn = document.createElement('button');
    menuBtn.className = 'mobile-menu-btn';
    menuBtn.setAttribute('aria-label', 'Menu');
    menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';

    // Insert before nav-actions or at end of navbar
    const navActions = navbar.querySelector('.nav-actions');
    if (navActions) {
        navbar.insertBefore(menuBtn, navActions);
    } else {
        navbar.appendChild(menuBtn);
    }

    // Toggle menu
    menuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        navLinks.classList.toggle('mobile-open');
        const icon = menuBtn.querySelector('i');
        if (navLinks.classList.contains('mobile-open')) {
            icon.className = 'fa-solid fa-xmark';
        } else {
            icon.className = 'fa-solid fa-bars';
        }
    });

    // Close on nav link click
    navLinks.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            navLinks.classList.remove('mobile-open');
            menuBtn.querySelector('i').className = 'fa-solid fa-bars';
        });
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
        if (!navbar.contains(e.target) && navLinks.classList.contains('mobile-open')) {
            navLinks.classList.remove('mobile-open');
            menuBtn.querySelector('i').className = 'fa-solid fa-bars';
        }
    });
});
