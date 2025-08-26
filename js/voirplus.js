document.addEventListener('DOMContentLoaded', function() {
    const voirPlusBtn = document.getElementById('voirPlusBtn');
    // Sélectionnez toutes les cartes qui *pourraient* être cachées sur mobile
    const cartesAToggler = document.querySelectorAll('.expertise-card.cache-sur-mobile');
    const numCartesInitialementVisiblesSurMobile = 2; // Vous avez choisi de garder les 2 premières visibles

    // Fonction pour vérifier la largeur de l'écran
    function isMobile() {
        return window.matchMedia("(max-width: 768px)").matches;
    }

    // Fonction pour initialiser l'affichage des cartes en fonction de la taille de l'écran
    function initialiserExpertises() {
        if (isMobile()) {
            // Sur mobile : masquer toutes les cartes qui doivent être basculées
            cartesAToggler.forEach(card => {
                card.classList.remove('affiche-sur-mobile'); // Supprimer la classe d'affichage si elle était présente
                card.style.display = 'none'; // Les masquer directement ou s'appuyer sur le CSS .cache-sur-mobile
            });

            // S'assurer que le bouton "Voir plus" est visible
            if (voirPlusBtn) {
                voirPlusBtn.style.display = 'block';
                voirPlusBtn.textContent = 'Voir plus';
            }
        } else {
            // Sur ordinateur : s'assurer que toutes les cartes sont visibles
            cartesAToggler.forEach(card => {
                card.style.display = 'block'; // Ou quel que soit votre affichage par défaut pour les cartes (par exemple, flex)
                card.classList.remove('affiche-sur-mobile');
            });

            // Masquer le bouton "Voir plus" sur ordinateur
            if (voirPlusBtn) {
                voirPlusBtn.style.display = 'none';
            }
        }
    }

    // Gérer le clic sur le bouton "Voir plus"
    if (voirPlusBtn) {
        voirPlusBtn.addEventListener('click', function() {
            if (isMobile()) {
                cartesAToggler.forEach(card => {
                    card.style.display = 'block'; // Afficher toutes les cartes masquées
                });
                voirPlusBtn.style.display = 'none'; // Masquer le bouton une fois toutes les cartes affichées
            }
        });
    }

    // Exécuter l'initialisation au chargement de la page
    initialiserExpertises();

    // Gérer les changements de taille de fenêtre
    window.addEventListener('resize', initialiserExpertises);
});

document.addEventListener('DOMContentLoaded', function() {
    // Sélectionnez le bouton spécifique à cette section
    const voirPlusWhyDigitadBtn = document.getElementById('voirPlusBtn2'); // Gardons le même ID pour l'exemple, mais pensez à le rendre unique si vous avez plusieurs boutons "Voir plus"

    // Sélectionnez tous les blocs de raison qui *pourraient* être cachés
    const cartesWhyDigitadAToggler = document.querySelectorAll('.why-digitad-section .reason-block.cache-sur-mobile');

    // Fonction pour vérifier la largeur de l'écran
    function isMobile() {
        return window.matchMedia("(max-width: 768px)").matches;
    }

    // Fonction pour initialiser l'affichage des cartes en fonction de la taille de l'écran
    function initialiserWhyDigitad() {
        if (isMobile()) {
            // Sur mobile : Masquer toutes les cartes qui doivent être basculées
            cartesWhyDigitadAToggler.forEach(card => {
                card.style.display = 'none'; // Les masquer directement
            });

            // Assurer que le bouton "Voir plus" est visible
            if (voirPlusWhyDigitadBtn) {
                voirPlusWhyDigitadBtn.style.display = 'block';
                voirPlusWhyDigitadBtn.textContent = 'Voir plus';
            }
        } else {
            // Sur ordinateur : S'assurer que toutes les cartes sont visibles
            cartesWhyDigitadAToggler.forEach(card => {
                card.style.display = 'block'; // Ou le display par défaut de votre mise en page (ex: flex)
            });

            // Masquer le bouton "Voir plus" sur ordinateur
            if (voirPlusWhyDigitadBtn) {
                voirPlusWhyDigitadBtn.style.display = 'none';
            }
        }
    }

    // Gérer le clic sur le bouton "Voir plus"
    if (voirPlusWhyDigitadBtn) {
        voirPlusWhyDigitadBtn.addEventListener('click', function() {
            if (isMobile()) {
                cartesWhyDigitadAToggler.forEach(card => {
                    card.style.display = 'block'; // Afficher toutes les cartes masquées
                });
                voirPlusWhyDigitadBtn.style.display = 'none'; // Masquer le bouton une fois toutes les cartes affichées
            }
        });
    }

    // Exécuter l'initialisation au chargement de la page
    initialiserWhyDigitad();

    // Re-exécuter l'initialisation au redimensionnement de la fenêtre
    window.addEventListener('resize', initialiserWhyDigitad);
});

document.addEventListener('DOMContentLoaded', function() {
    // Sélectionnez le bouton spécifique à cette section
    const voirPlusWhyDigitadBtn = document.getElementById('voirPlusBtn3'); // Gardons le même ID pour l'exemple, mais pensez à le rendre unique si vous avez plusieurs boutons "Voir plus"

    // Sélectionnez tous les blocs de raison qui *pourraient* être cachés
    const cartesWhyDigitadAToggler = document.querySelectorAll('.trust-section .logo-item.cache-sur-mobile');

    // Fonction pour vérifier la largeur de l'écran
    function isMobile() {
        return window.matchMedia("(max-width: 768px)").matches;
    }

    // Fonction pour initialiser l'affichage des cartes en fonction de la taille de l'écran
    function initialiserWhyDigitad() {
        if (isMobile()) {
            // Sur mobile : Masquer toutes les cartes qui doivent être basculées
            cartesWhyDigitadAToggler.forEach(card => {
                card.style.display = 'none'; // Les masquer directement
            });

            // Assurer que le bouton "Voir plus" est visible
            if (voirPlusWhyDigitadBtn) {
                voirPlusWhyDigitadBtn.style.display = 'block';
                voirPlusWhyDigitadBtn.textContent = 'Voir plus';
            }
        } else {
            // Sur ordinateur : S'assurer que toutes les cartes sont visibles
            cartesWhyDigitadAToggler.forEach(card => {
                card.style.display = 'block'; // Ou le display par défaut de votre mise en page (ex: flex)
            });

            // Masquer le bouton "Voir plus" sur ordinateur
            if (voirPlusWhyDigitadBtn) {
                voirPlusWhyDigitadBtn.style.display = 'none';
            }
        }
    }

    // Gérer le clic sur le bouton "Voir plus"
    if (voirPlusWhyDigitadBtn) {
        voirPlusWhyDigitadBtn.addEventListener('click', function() {
            if (isMobile()) {
                cartesWhyDigitadAToggler.forEach(card => {
                    card.style.display = 'block'; // Afficher toutes les cartes masquées
                });
            }
        });
    }

    // Exécuter l'initialisation au chargement de la page
    initialiserWhyDigitad();

    // Re-exécuter l'initialisation au redimensionnement de la fenêtre
    window.addEventListener('resize', initialiserWhyDigitad);
});

