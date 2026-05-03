document.addEventListener('DOMContentLoaded', () => {

    // 0. Page Transition - Graffiti Spray Effect
    const overlay = document.getElementById('pageTransition');

    // On page load: play exit animation to reveal page
    if (overlay) {
        document.body.classList.add('page-loaded');
        // If we came from a transition, play the leaving animation
        if (sessionStorage.getItem('page-transitioning')) {
            const transitionName = sessionStorage.getItem('page-transition-name');
            sessionStorage.removeItem('page-transitioning');
            sessionStorage.removeItem('page-transition-name');

            // Show the page name during reveal
            const sprayText = overlay.querySelector('.spray-text');
            if (sprayText && transitionName) {
                sprayText.textContent = transitionName;
            }

            // Remove pre-reveal state and start animated reveal
            overlay.classList.remove('pre-reveal');
            overlay.classList.add('active', 'leaving');
            setTimeout(() => {
                overlay.classList.remove('active', 'leaving');
                overlay.querySelectorAll('.spray-layer').forEach(l => l.style.transform = '');
                if (sprayText) sprayText.style.opacity = '';
            }, 900);
        }
    }

    // Intercept internal links for transition
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            // Skip non-navigable links
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('javascript:')) return;
            // Skip external links and _blank targets (no transition needed)
            if (href.startsWith('http') || link.target === '_blank') return;
            // Only intercept internal .php and .html links (including query strings)
            if (!/\.(php|html)(\?.*)?$/.test(href)) return;

            e.preventDefault();

            if (overlay) {
                // Map page parameter to display name
                const pageNames = {
                    'home':          'Accueil',
                    'about':         'À Propos',
                    'portfolio':     'Réalisations',
                    'experience':    'Expérience',
                    'certification': 'Certifications',
                    'veille':        'Veille Technologique',
                    'competences':   'Compétences',
                    'contact':       'Contact',
                    'admin':         'Admin'
                };

                // Extract page param from query string (index.php?page=about)
                const projectName = link.getAttribute('data-project');
                let pageName = 'Swann.';
                try {
                    const url = new URL(href, window.location.origin);
                    const pageParam = url.searchParams.get('page');
                    if (projectName) {
                        pageName = projectName;
                    } else if (pageParam && pageNames[pageParam]) {
                        pageName = pageNames[pageParam];
                    }
                } catch (e) {
                    // Fallback for relative URLs
                    const match = href.match(/[?&]page=([^&]+)/);
                    if (projectName) {
                        pageName = projectName;
                    } else if (match && pageNames[match[1]]) {
                        pageName = pageNames[match[1]];
                    }
                }

                const sprayText = overlay.querySelector('.spray-text');
                if (sprayText) {
                    sprayText.textContent = pageName;
                }

                sessionStorage.setItem('page-transitioning', 'true');
                sessionStorage.setItem('page-transition-name', pageName);

                // Force repaint before animation
                overlay.offsetHeight;
                requestAnimationFrame(() => {
                    overlay.classList.add('active', 'entering');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 800);
                });
            } else {
                window.location.href = href;
            }
        });
    });

    // 1. Navigation Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = this.getAttribute('href');
            if (!target || target === '#') return;
            e.preventDefault();
            const el = document.querySelector(target);
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // 2. Form Pills Interaction (déjà géré par CSS :checked, mais ajout effet sonore ou log)
    const pills = document.querySelectorAll('.pills-selection label');
    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            // Optionnel : ajouter une classe active via JS si besoin d'animations complexe
            // Ici le CSS input:checked + label suffit
        });
    });

    // 3. Simple Counter Animation for Stats
    const counters = document.querySelectorAll('.counter');
    
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const speed = 200; // Plus c'est bas, plus c'est rapide
            
            const updateCount = () => {
                const count = +counter.innerText.replace('+', ''); // Enlever le + pour le calcul
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc) + "+";
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target + "+";
                }
            };
            updateCount();
        });
    };

    // Intersection Observer pour déclencher l'animation des stats quand visible
    const statsSection = document.querySelector('.stats-row');
    if(statsSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(statsSection);
    }

    // 4. Parallax soft sur les éléments flottants du hero
    document.addEventListener('mousemove', (e) => {
        const cards = document.querySelectorAll('.floating-card');
        const x = (window.innerWidth - e.pageX * 2) / 100;
        const y = (window.innerHeight - e.pageY * 2) / 100;
        
        cards.forEach((card, index) => {
            const speed = index + 1;
            card.style.transform = `translateX(${x * speed}px) translateY(${y * speed}px)`;
        });
    });

    // 5. Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            
            // Icon rotation animation
            const icon = menuToggle.querySelector('i');
            if(navLinks.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            } else {
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        });

        // Close menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                // Don't close menu during page transition — overlay will cover it
                if (sessionStorage.getItem('page-transitioning')) return;
                navLinks.classList.remove('active');
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            });
        });
    }

    // 6. Portfolio Filter Functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    
    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Retirer la classe active de tous les boutons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Ajouter la classe active au bouton cliqué
                button.classList.add('active');
                
                const filterText = button.textContent.trim();
                
                projectCards.forEach(card => {
                    // Si "Tous" est sélectionné, afficher toutes les cartes
                    if (filterText === 'Tous') {
                        card.style.display = 'grid';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        // Mapper le texte du bouton vers les catégories
                        let category = '';
                        if (filterText === 'Développement Web') category = 'developpement-web';
                        else if (filterText === 'Applications') category = 'applications';
                        else if (filterText === 'Design') category = 'design';
                        else if (filterText === 'Formation') category = 'formation';
                        
                        const cardCategory = card.getAttribute('data-category');
                        
                        if (cardCategory === category) {
                            card.style.display = 'grid';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 10);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    }
                });
            });
        });
    }

    // 7. Gestion des notifications de formulaire (Toast)
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const msg = urlParams.get('msg');

    if (status) {
        // Création dynamique du conteneur de toast
        const toast = document.createElement('div');
        toast.style.position = 'fixed';
        toast.style.bottom = '30px';
        toast.style.right = '30px';
        toast.style.padding = '15px 25px';
        toast.style.borderRadius = '8px';
        toast.style.color = '#fff';
        toast.style.fontWeight = '500';
        toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.3)';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '10px';
        toast.style.zIndex = '9999';
        toast.style.transform = 'translateY(100px)'; // Départ hors écran
        toast.style.opacity = '0';
        toast.style.transition = 'all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';

        if (status === 'success') {
            toast.style.background = 'linear-gradient(135deg, #00b09b, #96c93d)';
            toast.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>Message envoyé avec succès !</span>';
            // Cas du debug local
            if (urlParams.get('local_debug')) {
                 toast.innerHTML += "<br><span style='font-size:0.8em; opacity:0.8'>(Mode Local : Email non envoyé réellement)</span>";
            }
        } else {
            toast.style.background = 'linear-gradient(135deg, #ff5f6d, #ffc371)';
            toast.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>' + (msg ? decodeURIComponent(msg) : 'Une erreur est survenue.') + '</span>';
        }

        document.body.appendChild(toast);

        // Animation d'entrée
        setTimeout(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        }, 100);

        // Disparition automatique après 5s
        setTimeout(() => {
            toast.style.transform = 'translateY(100px)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }, 5000);

        // Nettoyage de l'URL pour ne pas réafficher le toast au refresh
        window.history.replaceState({}, document.title, window.location.pathname);
    }

});
