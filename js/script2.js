document.addEventListener('DOMContentLoaded', function() {
    initializeEvaluationButton();
   
    const dropdowns = document.querySelectorAll('.dropdown');

    // Crée le bouton burger si votre HTML ne l'inclut pas par défaut
    // Mais dans votre HTML fourni, il n'est pas présent, donc nous devons l'ajouter via JS
    // OU MIEUX, AJOUTEZ-LE MANUELLEMENT DANS VOTRE HTML COMME CECI (RECOMMANDÉ):
    /*
    <div class="header-right-elements"> // Nouveau conteneur
        <button class="burger-menu-toggle" aria-label="Toggle navigation">
            <span class="burger-icon"></span>
            <span class="burger-icon"></span>
            <span class="burger-icon"></span>
        </button>
    </div>
    */
    // Si vous ne pouvez pas modifier le HTML, vous pouvez l'ajouter via JS, mais c'est moins propre.
    // Pour cet exemple, je pars du principe que vous l'ajouterez manuellement.
    // Si vous NE POUVEZ PAS, faites-le moi savoir.

    // Gère l'ouverture/fermeture du menu burger
    

    // Gère l'ouverture/fermeture des dropdowns
    dropdowns.forEach(dropdown => {
        const dropdownBtn = dropdown.querySelector('.dropdown-btn');
        const dropdownContent = dropdown.querySelector('.dropdown-content');

        if (dropdownBtn && dropdownContent) {
            dropdownBtn.addEventListener('click', function(event) {
                event.preventDefault(); // Empêche le comportement par défaut d'un bouton si c'est un lien
                // Ferme les autres dropdowns ouverts
                dropdowns.forEach(otherDropdown => {
                    if (otherDropdown !== dropdown && otherDropdown.classList.contains('active')) {
                        otherDropdown.classList.remove('active');
                    }
                });
                // Ouvre ou ferme le dropdown cliqué
                dropdown.classList.toggle('active');
                event.stopPropagation(); // Empêche l'événement de se propager au document
            });
        }
    });

    // Ferme les dropdowns si on clique en dehors
    document.addEventListener('click', function(event) {
        dropdowns.forEach(dropdown => {
            if (dropdown.classList.contains('active') && !dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    });

    // Fermer le menu burger quand un lien est cliqué (utile sur mobile)
    if (navLinks) {
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (navLinks.classList.contains('open')) {
                    navLinks.classList.remove('open');
                    if (burgerToggle) {
                        burgerToggle.classList.remove('open');
                    }
                    // Ferme les dropdowns aussi
                    dropdowns.forEach(dropdown => {
                        dropdown.classList.remove('active');
                    });
                }
            });
        });
    }
});

