document.addEventListener('DOMContentLoaded', function() {
    // Variables
    const carousel = document.getElementById('carousel');
    const slides = document.querySelectorAll('.carousel-slide');
    const prevButton = document.querySelector('.prev-slide');
    const nextButton = document.querySelector('.next-slide');
    const indicators = document.getElementById('carousel-indicators');
    
    let currentIndex = 0;
    let slideWidth = carousel.clientWidth;
    let interval;
    
    // CrÃ©er les indicateurs
    slides.forEach((_, index) => {
        const indicator = document.createElement('div');
        indicator.classList.add('carousel-indicator');
        if (index === 0) indicator.classList.add('active');
        indicator.addEventListener('click', () => goToSlide(index));
        indicators.appendChild(indicator);
    });
    
    // Fonction pour aller Ã  un slide spÃ©cifique
    function goToSlide(index) {
        if (index < 0) {
            index = slides.length - 1;
        } else if (index >= slides.length) {
            index = 0;
        }
        
        currentIndex = index;
        carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        // Mettre Ã  jour les indicateurs
        document.querySelectorAll('.carousel-indicator').forEach((ind, i) => {
            if (i === currentIndex) {
                ind.classList.add('active');
            } else {
                ind.classList.remove('active');
            }
        });
        
        // RÃ©initialiser l'intervalle automatique
        resetInterval();
    }
    
    // Fonctions pour les boutons suivant/prÃ©cÃ©dent
    prevButton.addEventListener('click', () => {
        goToSlide(currentIndex - 1);
    });
    
    nextButton.addEventListener('click', () => {
        goToSlide(currentIndex + 1);
    });
    
    // DÃ©filement automatique
    function startInterval() {
        interval = setInterval(() => {
            goToSlide(currentIndex + 1);
        }, 5000); // Change de slide toutes les 5 secondes
    }
    
    function resetInterval() {
        clearInterval(interval);
        startInterval();
    }
    
    // Gestion du redimensionnement de la fenÃªtre
    window.addEventListener('resize', () => {
        slideWidth = carousel.clientWidth;
        goToSlide(currentIndex);
    });
    
    // DÃ©marrer le dÃ©filement automatique
    startInterval();
});