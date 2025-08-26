/**
         * Initialise un carrousel horizontal ou vertical.
         * @param {string} containerId L'ID du conteneur du carrousel.
         * @param {boolean} isVertical Définit si le carrousel est vertical (true) ou horizontal (false).
         */
        function initializeCarousel(containerId, isVertical = false) {
            const container = document.getElementById(containerId);
            if (!container) {
                console.warn(`Carrousel container with ID '${containerId}' not found.`);
                return;
            }

            const content = container.querySelector(`.${isVertical ? 'vertical-carousel-content' : 'carousel-content'}`);
            // Modifié : 'carousel-content' pour les carrousels horizontaux et 'vertical-carousel-content' pour les verticaux
            const items = content.querySelectorAll(`.${isVertical ? 'vertical-carousel-item' : 'carousel-item'}`);
            const prevBtn = container.querySelector('.prev');
            const nextBtn = container.querySelector('.next');

            let currentIndex = 0;
            const totalItems = items.length;

            // Masque les boutons si pas assez d'éléments pour défiler
            if (totalItems <= 1) {
                if (prevBtn) prevBtn.style.display = 'none';
                if (nextBtn) nextBtn.style.display = 'none';
                return;
            }

            /** Met à jour la position du carrousel */
            function updateCarousel() {
                if (isVertical) {
                    // Pour le carrousel vertical, assurez-vous que le CSS définit 'height' pour .vertical-carousel-container
                    // et que .vertical-carousel-content est un flexbox ou utilise un positionnement absolu pour le défilement.
                    // Le 100% ici est basé sur la hauteur d'un item.
                    content.style.transform = `translateY(-${currentIndex * 100}%)`;
                } else {
                    // Pour le carrousel horizontal, assurez-vous que le CSS définit 'width' pour .carousel-container
                    // et que .carousel-content est un flexbox ou utilise un positionnement absolu pour le défilement.
                    // Le 100% ici est basé sur la largeur d'un item.
                    content.style.transform = `translateX(-${currentIndex * 100}%)`;
                }
            }

            /** Affiche l'élément suivant */
            function showNext() {
                currentIndex = (currentIndex + 1) % totalItems;
                updateCarousel();
            }

            /** Affiche l'élément précédent */
            function showPrev() {
                currentIndex = (currentIndex - 1 + totalItems) % totalItems;
                updateCarousel();
            }

            // Ajout des écouteurs d'événements pour les boutons
            if (prevBtn) prevBtn.addEventListener('click', showPrev);
            if (nextBtn) nextBtn.addEventListener('click', showNext);

            // Intervalle de défilement automatique
            let slideInterval = setInterval(showNext, 5000); // Défile toutes les 5 secondes

            // Pause le défilement au survol de la souris
            container.addEventListener('mouseenter', () => clearInterval(slideInterval));
            // Reprend le défilement quand la souris quitte le carrousel
            container.addEventListener('mouseleave', () => {
                slideInterval = setInterval(showNext, 5000);
            });

            // Initialise la position du carrousel au chargement
            updateCarousel();
        }

        // Appelle les fonctions d'initialisation des carrousels au chargement du DOM
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des carrousels
            initializeCarousel('horizontalCarousel', false);
            initializeCarousel('verticalCarousel', true);

            // --- Logique du menu burger ---
            const burgerToggle = document.querySelector('.burger-menu-toggle');
            const burgerOverlay = document.getElementById('burgerMenuOverlay');
            const burgerClose = document.querySelector('.burger-menu-close');
            const navLinks1Content = document.querySelector('.nav-links1-content'); // La navigation de bureau

            // Gérer l'affichage/masquage du bouton burger et de la nav principale
            function handleMediaQueryChange(mediaQuery) {
                if (mediaQuery.matches) { // Écran petit (mobile/tablette), correspondant à max-width: 992px
                    if (burgerToggle) burgerToggle.style.display = 'block'; // Affiche le bouton burger
                    if (navLinks1Content) navLinks1Content.style.display = 'none'; // Cache la nav normale
                } else { // Écran grand (desktop)
                    if (burgerToggle) burgerToggle.style.display = 'none'; // Cache le bouton burger
                    if (navLinks1Content) navLinks1Content.style.display = 'flex'; // Affiche la nav normale
                    if (burgerOverlay) {
                        burgerOverlay.classList.remove('open'); // Ferme l'overlay si ouvert
                        burgerOverlay.style.display = 'none'; // Cache complètement l'overlay après l'animation
                    }
                }
            }

            // Écoute les changements de taille d'écran
            const mediaQuery = window.matchMedia('(max-width: 992px)');
            handleMediaQueryChange(mediaQuery); // Applique les styles initiaux
            mediaQuery.addEventListener('change', handleMediaQueryChange); // Écoute les changements de taille

            // Gestionnaire d'événements pour le bouton burger
            if (burgerToggle) {
                burgerToggle.addEventListener('click', function() {
                    if (burgerOverlay) {
                        burgerOverlay.style.display = 'flex'; // Rend l'overlay visible (pour que la transition CSS fonctionne)
                        setTimeout(() => {
                            burgerOverlay.classList.add('open'); // Déclenche la transition pour ouvrir
                        }, 10); // Petit délai pour permettre au navigateur de rendre le 'display: flex' avant d'ajouter 'open'
                    }
                });
            }

            // Gestionnaire d'événements pour le bouton de fermeture
            if (burgerClose) {
                burgerClose.addEventListener('click', function() {
                    if (burgerOverlay) {
                        burgerOverlay.classList.remove('open'); // Déclenche la transition pour fermer
                        // Attend la fin de la transition avant de masquer complètement l'overlay
                        burgerOverlay.addEventListener('transitionend', function handler() {
                            burgerOverlay.style.display = 'none';
                            burgerOverlay.removeEventListener('transitionend', handler);
                        }, { once: true }); // Exécute le gestionnaire une seule fois
                    }
                });
            }

            // Fermer le menu si l'utilisateur clique en dehors du contenu du menu (sur l'overlay)
            if (burgerOverlay) {
                burgerOverlay.addEventListener('click', function(event) {
                    if (event.target === burgerOverlay) { // Si le clic est directement sur l'overlay
                        burgerOverlay.classList.remove('open');
                        burgerOverlay.addEventListener('transitionend', function handler() {
                            burgerOverlay.style.display = 'none';
                            burgerOverlay.removeEventListener('transitionend', handler);
                        }, { once: true });
                    }
                });
            }
        });