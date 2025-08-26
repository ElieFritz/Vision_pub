// Variable pour stocker l'instance Swiper
let pricingSwiper;

// Fonction pour initialiser ou détruire Swiper en fonction de la largeur de l'écran
function initPricingSwiper() {
    // Si l'écran est mobile (<= 992px) et que Swiper n'est pas encore initialisé
    // J'utilise 992px ici pour correspondre au breakpoint où votre menu burger apparaît et les cartes passent en 1 colonne.
    if (window.innerWidth <= 992 && !pricingSwiper) {
        pricingSwiper = new Swiper('.pricing-cards-wrapper', {
            slidesPerView: 'auto', // Permet à Swiper de déterminer le nombre de slides visibles
            spaceBetween: 20, // Espace entre les slides
            centeredSlides: true, // Centre la slide active
            loop: false, // Pas de boucle infinie
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            // Ajoutez d'autres options Swiper si nécessaire
        });
    }
    // Si l'écran est desktop (> 992px) et que Swiper est initialisé, détruisez-le
    else if (window.innerWidth > 992 && pricingSwiper) {
        pricingSwiper.destroy(true, true); // Détruit l'instance Swiper et supprime les événements/éléments
        pricingSwiper = undefined; // Réinitialise la variable
    }
}

// Initialise Swiper au chargement de la page
window.addEventListener('load', initPricingSwiper);

// Réinitialise/détruit Swiper lors du redimensionnement de la fenêtre pour s'adapter aux changements
window.addEventListener('resize', initPricingSwiper);