document.addEventListener('DOMContentLoaded', function() {
   

    let pricingSwiper; 

    function isMobile() {
        return window.matchMedia("(max-width: 768px)").matches;
    }

    // Fonction d'initialisation et de destruction du carrousel Swiper
    function initPricingSwiper() {
        // Si l'écran est mobile
        if (isMobile()) {
            // Si Swiper n'est PAS déjà initialisé pour les prix, l'initialiser
            if (!pricingSwiper) {
                pricingSwiper = new Swiper('.pricing-cards-wrapper', {
                    slidesPerView: 1.2, // Affiche une carte complète et un peu de la suivante
                    spaceBetween: 20,   // Espace entre les cartes
                    centeredSlides: true, // Centre la carte active
                    loop: false,        // Ne boucle pas à l'infini (les 3 cartes sont vues en glissant)
                    pagination: {
                        el: '.swiper-pagination', // L'élément HTML pour les points de pagination
                        clickable: true,          // Les points sont cliquables
                    },
                    // Vous pouvez ajouter la navigation (flèches) si vous voulez les afficher sur mobile
                    // navigation: {
                    //     nextEl: '.swiper-button-next',
                    //     prevEl: '.swiper-button-prev',
                    // },
                    // Breakpoints (facultatif mais utile pour une logique plus fine, mais notre isMobile suffit ici)
                    // breakpoints: {
                    //     769: { // Quand l'écran est >= 769px, désactiver Swiper
                    //         enabled: false,
                    //         slidesPerView: 'auto',
                    //         spaceBetween: 30, // Revenir à l'espacement de la grille
                    //     }
                    // }
                });
            }
        } else {
            // Si l'écran n'est PAS mobile (desktop)
            // Si Swiper a été initialisé, le détruire pour revenir à la mise en page CSS de grille
            if (pricingSwiper) {
                pricingSwiper.destroy(true, true); // Détruit l'instance Swiper et nettoie le DOM
                pricingSwiper = undefined;         // Réinitialise la variable pour indiquer qu'il n'est plus actif
            }
        }
    }

    // --- Exécution des fonctions ---

    // Exécute la fonction d'initialisation de Swiper au chargement de la page
    initPricingSwiper();

    // Ajoute un écouteur d'événement pour le redimensionnement de la fenêtre.
    // Cela permet de réinitialiser/détruire Swiper si l'utilisateur passe d'un écran mobile à un écran desktop et vice-versa.
    window.addEventListener('resize', initPricingSwiper);

});