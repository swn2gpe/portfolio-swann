document.addEventListener('DOMContentLoaded', function() {
    /* 
       EARTH TRAVEL - Modern 3D Carousel
       Clic sur une carte pour la mettre en Ã©vidence au centre
    */

    const cards = document.querySelectorAll('.carousel-card');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    
    if (cards.length === 0) return;
    
    let currentIndex = 0;
    let autoRotateInterval;
    let isAnimating = false;

    // Fonction pour calculer et positionner les cartes en cercle 3D
    const updateCarousel = () => {
        const totalCards = cards.length;
        const angleStep = 360 / totalCards;
        
        cards.forEach((card, index) => {
            // Calculer l'index relatif par rapport Ã  la carte centrale
            const relativeIndex = (index - currentIndex + totalCards) % totalCards;
            
            // Normaliser pour avoir la carte centrale Ã  0
            let normalizedIndex = relativeIndex;
            if (normalizedIndex > totalCards / 2) {
                normalizedIndex = normalizedIndex - totalCards;
            }
            
            // Calculer la position et les transformations
            const angle = normalizedIndex * 35; // Angle de rotation
            const translateX = normalizedIndex * 380; // DÃ©calage horizontal
            const translateZ = -Math.abs(normalizedIndex) * 250; // Profondeur
            const scale = normalizedIndex === 0 ? 1.15 : 0.75 - Math.abs(normalizedIndex) * 0.1; // Taille
            const opacity = normalizedIndex === 0 ? 1 : Math.max(0.3, 0.7 - Math.abs(normalizedIndex) * 0.15); // OpacitÃ©
            
            // Appliquer les transformations
            card.style.transform = `
                translateX(${translateX}px) 
                translateZ(${translateZ}px) 
                rotateY(${angle}deg) 
                scale(${scale})
            `;
            card.style.opacity = opacity;
            card.style.zIndex = normalizedIndex === 0 ? 50 : 10 - Math.abs(normalizedIndex);
            card.style.filter = normalizedIndex === 0 ? 'brightness(1)' : 'brightness(0.6)';
            card.style.pointerEvents = normalizedIndex === 0 ? 'auto' : 'all';
            
            // Ajouter une classe pour la carte active
            if (normalizedIndex === 0) {
                card.classList.add('active');
            } else {
                card.classList.remove('active');
            }
        });
    };

    // Navigation vers la droite
    const rotateRight = () => {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex = (currentIndex + 1) % cards.length;
        updateCarousel();
        setTimeout(() => { isAnimating = false; }, 600);
    };

    // Navigation vers la gauche
    const rotateLeft = () => {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex = (currentIndex - 1 + cards.length) % cards.length;
        updateCarousel();
        setTimeout(() => { isAnimating = false; }, 600);
    };

    // Clic sur une carte pour la mettre au centre
    cards.forEach((card, index) => {
        card.addEventListener('click', (e) => {
            // Si la carte n'est pas dÃ©jÃ  au centre
            if (index !== currentIndex) {
                e.preventDefault(); // EmpÃªcher le lien de s'activer
                isAnimating = true;
                
                // Calculer la direction la plus courte pour atteindre cette carte
                const totalCards = cards.length;
                let distance = index - currentIndex;
                
                // Normaliser la distance pour prendre le chemin le plus court
                if (distance > totalCards / 2) {
                    distance = distance - totalCards;
                } else if (distance < -totalCards / 2) {
                    distance = distance + totalCards;
                }
                
                currentIndex = index;
                updateCarousel();
                resetAutoRotate();
                
                setTimeout(() => { isAnimating = false; }, 600);
            }
        });
    });

    // Boutons de navigation
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            rotateLeft();
            resetAutoRotate();
        });
        
        prevBtn.addEventListener('mouseenter', stopAutoRotate);
        prevBtn.addEventListener('mouseleave', startAutoRotate);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            rotateRight();
            resetAutoRotate();
        });
        
        nextBtn.addEventListener('mouseenter', stopAutoRotate);
        nextBtn.addEventListener('mouseleave', startAutoRotate);
    }

    // Auto-rotation
    function startAutoRotate() {
        clearInterval(autoRotateInterval);
        autoRotateInterval = setInterval(rotateRight, 3000);
    }

    function stopAutoRotate() {
        clearInterval(autoRotateInterval);
    }

    function resetAutoRotate() {
        stopAutoRotate();
        startAutoRotate();
    }

    // Pause au survol du carrousel
    const carouselContainer = document.querySelector('.modern-carousel-container');
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', stopAutoRotate);
        carouselContainer.addEventListener('mouseleave', startAutoRotate);
    }

    // Effet de hover sur les boutons
    const navButtons = document.querySelectorAll('.carousel-nav-btn');
    navButtons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-50%) scale(1.1)';
            this.style.boxShadow = '0 12px 35px rgba(102, 126, 234, 0.6)';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-50%) scale(1)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.3)';
        });
    });

    // Initialisation
    updateCarousel();
    startAutoRotate();
});
