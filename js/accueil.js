document.addEventListener('DOMContentLoaded', () => {
    // Initialise toutes les fonctionnalités de la page une fois le DOM chargé.
    console.log('DOM entièrement chargé. Initialisation des fonctionnalités...');
    initializeBurgerMenu();
    initializeDropdowns();
    initializeEvaluationButton(); // Assurez-vous que cette fonction est définie quelque part si elle est appelée
    initializeDemarcheTabs();
    initializeBlogCategories(); // Cette fonction a été mise à jour pour utiliser AJAX
    initializeVideoModals(); // NOUVELLE FONCTIONNALITÉ : Initialise les modaux vidéo
});

/**
 * Initialise la fonctionnalité du menu burger pour la navigation mobile.
 */
function initializeBurgerMenu() {
    const burgerToggle = document.querySelector('.burger-menu-toggle');
    const navLinks = document.querySelector('.nav-links'); // Assurez-vous que c'est bien la classe de votre menu de navigation

    if (burgerToggle && navLinks) {
        burgerToggle.addEventListener('click', () => {
            console.log('Clic sur le menu burger.');
            navLinks.classList.toggle('active'); // Active/désactive l'affichage du menu
            burgerToggle.classList.toggle('open'); // Anime l'icône du burger
        });

        // Ferme le menu de navigation lorsque l'on clique sur un lien (utile pour mobile)
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (navLinks.classList.contains('active')) {
                    console.log('Clic sur un lien de navigation, fermeture du menu.');
                    navLinks.classList.remove('active');
                    burgerToggle.classList.remove('open');
                }
            });
        });
    } else {
        console.warn("Éléments du menu burger ('.burger-menu-toggle' ou '.nav-links') introuvables. La fonctionnalité ne sera pas initialisée.");
    }
}

/**
 * Initialise la fonctionnalité des menus déroulants dans l'en-tête.
 * Gère l'ouverture/fermeture des dropdowns au clic et la fermeture au clic en dehors.
 */
function initializeDropdowns() {
    // Sélectionne tous les conteneurs de menu déroulant
    const dropdowns = document.querySelectorAll('.dropdown');

    if (dropdowns.length === 0) {
        console.warn("Aucun élément '.dropdown' trouvé. La fonctionnalité des menus déroulants ne sera pas initialisée.");
        return;
    }

    // Gère l'ouverture/fermeture des dropdowns
    dropdowns.forEach(dropdown => {
        const dropdownBtn = dropdown.querySelector('.dropdown-btn');
        // Pas besoin de sélectionner dropdownContent ici car on manipule directement la classe 'active' sur le parent .dropdown

        if (dropdownBtn) {
            dropdownBtn.addEventListener('click', function(event) {
                event.preventDefault(); // Empêche le comportement par défaut d'un lien/bouton
                event.stopPropagation(); // Empêche l'événement de se propager au document (pour éviter la fermeture immédiate)

                console.log('Clic sur un bouton de menu déroulant.');

                // Ferme les autres dropdowns ouverts
                document.querySelectorAll('.dropdown.active').forEach(otherDropdown => {
                    if (otherDropdown !== dropdown) { // Si ce n'est pas le dropdown actuel
                        otherDropdown.classList.remove('active');
                    }
                });
                // Ouvre ou ferme le dropdown cliqué
                dropdown.classList.toggle('active');
            });
        } else {
            console.warn("Bouton de menu déroulant ('.dropdown-btn') introuvable dans un '.dropdown'.");
        }
    });

    // Ferme tous les menus déroulants lorsque l'on clique en dehors
    document.addEventListener('click', (event) => {
        document.querySelectorAll('.dropdown.active').forEach(openDropdown => {
            // Si le clic n'est pas à l'intérieur du menu déroulant ouvert, le ferme
            if (!openDropdown.contains(event.target)) {
                openDropdown.classList.remove('active');
            }
        });
    });
}


/**
 * Initialise la navigation par onglets et le carrousel dans la section "Notre démarche".
 */
function initializeDemarcheTabs() {
    const tabButtons = document.querySelectorAll('.demarche-tabs .tab-button');
    const tabPanels = document.querySelectorAll('.demarche-content .tab-panel');

    if (tabButtons.length === 0 || tabPanels.length === 0) {
        console.warn("Éléments des onglets de démarche ('.demarche-tabs .tab-button' ou '.demarche-content .tab-panel') introuvables. La fonctionnalité ne sera pas initialisée.");
        return;
    }

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            console.log('Clic sur un onglet de démarche:', button.dataset.tab);
            // Supprime la classe active de tous les boutons et panneaux
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));

            // Ajoute la classe active au bouton cliqué
            button.classList.add('active');

            // Affiche le panneau correspondant
            const targetTabId = button.dataset.tab;
            const targetPanel = document.getElementById(targetTabId);
            if (targetPanel) {
                targetPanel.classList.add('active');
                // Réinitialise la position de défilement du carrousel lors du changement d'onglet
                const carousel = targetPanel.querySelector('.demarche-carousel');
                if (carousel) {
                    carousel.scrollLeft = 0;
                    // Déclenche l'événement scroll pour mettre à jour l'état des flèches
                    carousel.dispatchEvent(new Event('scroll'));
                }
            }
        });
    });

    // Initialise la navigation du carrousel pour chaque panneau
    tabPanels.forEach(panel => {
        const carousel = panel.querySelector('.demarche-carousel');
        const prevArrow = panel.querySelector('.carousel-nav.prev-arrow');
        const nextArrow = panel.querySelector('.carousel-nav.next-arrow');

        if (carousel && prevArrow && nextArrow) {
            const scrollAmount = 330; // Ajuster en fonction de la largeur de la carte + l'écart

            nextArrow.addEventListener('click', () => {
                carousel.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });

            prevArrow.addEventListener('click', () => {
                carousel.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            });

            // Gère l'affichage/masquage des flèches en fonction de la position de défilement
            carousel.addEventListener('scroll', () => {
                if (carousel.scrollLeft <= 0) {
                    prevArrow.style.opacity = '0.5';
                    prevArrow.style.cursor = 'default';
                } else {
                    prevArrow.style.opacity = '1';
                    prevArrow.style.cursor = 'pointer';
                }

                // Vérifie si le défilement est à la fin (avec une petite tolérance pour les imprécisions)
                if (carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - 1) { // -1 pour la tolérance
                    nextArrow.style.opacity = '0.5';
                    nextArrow.style.cursor = 'default';
                } else {
                    nextArrow.style.opacity = '1';
                    nextArrow.style.cursor = 'pointer';
                }
            });
            // Déclenche une vérification initiale pour définir l'état des flèches au chargement
            carousel.dispatchEvent(new Event('scroll'));
        }
    });

    // Déclenche le clic sur le premier onglet au chargement pour s'assurer qu'il est actif
    const initialDemarcheTab = document.querySelector('.demarche-tabs .tab-button.active');
    if (initialDemarcheTab) {
        initialDemarcheTab.click();
    } else {
        // Fallback si aucune catégorie n'a la classe 'active' au départ (peu probable avec votre PHP)
        const defaultCategoryButton = document.querySelector('.demarche-tabs [data-tab="strategie-content"]');
        if (defaultCategoryButton) {
            console.warn("Aucun onglet actif trouvé, forçage de 'stratégie'.");
            defaultCategoryButton.click();
        } else {
            console.error("Aucun bouton d'onglet 'stratégie' trouvé ou actif par défaut. La démarche ne s'affichera pas.");
        }
    }
}

/**
 * Initialise le filtrage des catégories du blogue en utilisant AJAX pour récupérer les données.
 */
function initializeBlogCategories() {
    const blogCategoryItems = document.querySelectorAll('.blog-categories .category-item');
    const blogArticlesList = document.querySelector('.blog-articles-list');

    // Vérifie si la liste d'articles existe
    if (!blogArticlesList) {
        console.error("Élément .blog-articles-list introuvable. Le chargement des articles ne peut pas être initialisé.");
        return;
    }

    /**
     * Affiche les articles pour une catégorie donnée en effectuant une requête AJAX.
     * @param {string} category La catégorie à afficher.
     */
    function displayArticles(category) {
        console.log(`Tentative de chargement des articles pour la catégorie: ${category}`);
        // Affiche un indicateur de chargement
        blogArticlesList.innerHTML = '<p style="text-align: center; padding: 20px; width: 100%;">Chargement des articles...</p>';

        // --- VRAIE REQUÊTE AJAX ---
        // Appelle le script PHP qui interroge la base de données
        fetch(`get_articles.php?category=${encodeURIComponent(category)}`)
            .then(response => {
                console.log('Réponse reçue de get_articles.php:', response);
                if (!response.ok) {
                    throw new Error(`Erreur HTTP: ${response.status} - ${response.statusText}`);
                }
                return response.json(); // Analyse la réponse comme du JSON
            })
            .then(data => {
                console.log('Données d\'articles reçues:', data);
                blogArticlesList.innerHTML = ''; // Vide la liste actuelle

                if (data.error) {
                    // Gère les erreurs renvoyées par le script PHP
                    blogArticlesList.innerHTML = `<p style="text-align: center; padding: 20px; width: 100%; color: red;">Erreur: ${data.error}</p>`;
                } else if (Array.isArray(data) && data.length > 0) {
                    // Si des articles sont reçus, les affiche
                    data.forEach(article => {
                        const articleCardHtml = createArticleCard(article);
                        blogArticlesList.insertAdjacentHTML('beforeend', articleCardHtml);
                    });
                } else {
                    // Si aucun article n'est trouvé ou si la réponse n'est pas un tableau valide
                    blogArticlesList.innerHTML = '<p style="text-align: center; padding: 20px; width: 100%;">Aucun article disponible pour cette catégorie pour le moment.</p>';
                }
            })
            .catch(error => {
                // Gère les erreurs de la requête réseau elle-même
                console.error('Erreur lors de la récupération des articles:', error);
                blogArticlesList.innerHTML = '<p style="text-align: center; padding: 20px; width: 100%; color: red;">Erreur de chargement des articles. Veuillez réessayer ou vérifier la console pour plus de détails.</p>';
            });
        // --- Fin de la VRAIE REQUÊTE AJAX ---
    }

    /**
     * Crée la chaîne HTML pour une carte d'article de blogue.
     * @param {Object} article L'objet article contenant les propriétés id, titre, contenu, image_path, date_publication.
     * @returns {string} La chaîne HTML de la carte d'article.
     */
    function createArticleCard(article) {
        // Formate la date pour un affichage lisible
        const articleDate = new Date(article.date_publication);
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const formattedDate = articleDate.toLocaleDateString('fr-FR', options).toUpperCase();

        // Gère les chemins d'image manquants ou invalides côté client
        let imageUrl = article.image_path || 'https://via.placeholder.com/300x180?text=Image+Manquante';

        return `
            <div class="blog-article-card">
                <div class="article-image-wrapper">
                    <img src="${imageUrl}" alt="${article.titre}">
                    <div class="play-icon-overlay"><i class="fas fa-play"></i></div>
                </div>
                <div class="article-info">
                    <span class="article-date">${formattedDate}</span>
                    <h3>
                        <a href="article.php?id=${article.id}">
                            ${article.titre}
                        </a>
                    </h3>
                    <p>
                        ${article.contenu.substring(0, 150)}...
                    </p>
                    <div class="article-meta">
                        <a href="article.php?id=${article.id}" class="read-more">Lire l'article <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        `;
    }

    blogCategoryItems.forEach(categoryItem => {
        categoryItem.addEventListener('click', () => {
            const selectedCategory = categoryItem.dataset.category;
            console.log(`Catégorie cliquée: ${selectedCategory}`);

            // Supprime la classe 'active' de tous les éléments de catégorie
            blogCategoryItems.forEach(item => item.classList.remove('active'));
            // Ajoute la classe 'active' à l'élément cliqué
            categoryItem.classList.add('active');

            // Appelle la fonction pour afficher les articles via AJAX
            displayArticles(selectedCategory);
        });
    });

    // Déclenche le clic sur la catégorie "technologie" (ou celle par défaut) au chargement initial
    // pour s'assurer que les articles s'affichent bien dès l'ouverture de la page.
    const initialCategoryButton = document.querySelector('.blog-categories .category-item.active');
    if (initialCategoryButton) {
        console.log('Catégorie active initiale trouvée, déclenchement du clic.');
        initialCategoryButton.click();
    } else {
        // Fallback si aucune catégorie n'a la classe 'active' au départ (peu probable avec votre PHP)
        const defaultCategoryButton = document.querySelector('.blog-categories [data-category="technologie"]');
        if (defaultCategoryButton) {
            console.warn("Aucune catégorie active trouvée, forçage de 'technologie'.");
            defaultCategoryButton.click();
        } else {
            console.error("Aucun bouton de catégorie 'technologie' trouvé ou actif par défaut. Le blogue ne s'affichera pas.");
        }
    }
}

/**
 * NOUVELLE FONCTIONNALITÉ : Initialise les modaux vidéo.
 * Attache des écouteurs d'événements aux cartes vidéo pour ouvrir un modal avec la vidéo.
 */
function initializeVideoModals() {
    // Sélectionnez tous les éléments qui peuvent déclencher l'ouverture du modal vidéo
    // Incluez les deux types de cartes si elles ont des classes différentes pour le déclenchement
    const videoTriggerElements = document.querySelectorAll('.success-videos-col .video-card, .bottom-left-stack .video-preview-box');

    // Vérification de l'existence des éléments du modal
    const videoModal = document.getElementById('videoModal');
    const modalVideoPlayer = document.getElementById('modalVideoPlayer');
    const closeModalBtn = document.querySelector('.close-modal');

    if (!videoModal || !modalVideoPlayer || !closeModalBtn) {
        console.error("Éléments du modal vidéo (videoModal, modalVideoPlayer, close-modal) introuvables. La fonctionnalité ne peut pas être initialisée. Vérifiez les ID et classes HTML.");
        return;
    }

    videoTriggerElements.forEach(triggerElement => {
        triggerElement.addEventListener('click', () => {
            // Cherche l'élément img dans le déclencheur pour récupérer la source vidéo
            const imgElement = triggerElement.querySelector('img');
            const videoSrc = imgElement ? imgElement.dataset.videoSrc : null;

            if (videoSrc) {
                // Arrête, réinitialise et vide la source du lecteur vidéo précédent
                modalVideoPlayer.pause();
                modalVideoPlayer.currentTime = 0;
                modalVideoPlayer.src = '';
                modalVideoPlayer.load();

                // Définit la nouvelle source vidéo et l'affiche
                modalVideoPlayer.src = videoSrc;
                console.log(`Tentative de chargement et lecture de la vidéo : ${videoSrc}`);
                videoModal.style.display = 'flex'; // Affiche le modal

                const attemptPlay = () => {
                    modalVideoPlayer.removeEventListener('canplaythrough', attemptPlay); // Retire l'écouteur après le premier appel
                    modalVideoPlayer.play()
                        .then(() => {
                            console.log(`Vidéo ${videoSrc} lancée avec succès.`);
                        })
                        .catch(error => {
                            console.error(`Erreur lors de la lecture de la vidéo ${videoSrc}:`, error);

                            if (error.name === "NotAllowedError" && !modalVideoPlayer.muted) {
                                console.warn("La lecture automatique a été bloquée. Tentative de lecture en mode muet.");
                                modalVideoPlayer.muted = true; // Mettre en sourdine
                                modalVideoPlayer.play() // Tenter de rejouer
                                    .then(() => console.log("Vidéo lancée en mode muet."))
                                    .catch(err => console.error("Échec de la lecture même en mode muet:", err));
                            } else {
                                console.error("La vidéo n'a pas pu être lue pour une raison inconnue ou irrécupérable.");
                            }
                        });
                };

                // Attache l'écouteur 'canplaythrough' pour s'assurer que la vidéo est prête
                modalVideoPlayer.addEventListener('canplaythrough', attemptPlay);

                // Si la vidéo est déjà prête (par ex. depuis le cache), tente de la jouer immédiatement
                if (modalVideoPlayer.readyState >= 4) { // HAVE_ENOUGH_DATA
                    attemptPlay();
                }

            } else {
                console.warn("Source vidéo introuvable pour l'élément déclencheur cliqué. Assurez-vous que l'image a un attribut data-video-src.");
            }
        });
    });

    // Gère la fermeture du modal via le bouton de fermeture
    closeModalBtn.addEventListener('click', () => {
        modalVideoPlayer.pause();
        modalVideoPlayer.currentTime = 0; // Réinitialise la lecture au début
        videoModal.style.display = 'none'; // Cache le modal
        console.log("Modal vidéo fermé via le bouton.");
    });

    // Gère la fermeture du modal en cliquant en dehors de la vidéo
    videoModal.addEventListener('click', (event) => {
        if (event.target === videoModal) { // Vérifie si le clic est directement sur l'arrière-plan du modal
            modalVideoPlayer.pause();
            modalVideoPlayer.currentTime = 0;
            videoModal.style.display = 'none';
            console.log("Modal vidéo fermé par clic extérieur.");
        }
    });
}

// Assurez-vous de définir initializeEvaluationButton() si elle est appelée
function initializeEvaluationButton() {
    // Exemple de code pour un bouton d'évaluation si vous en avez un
    const evalButton = document.querySelector('.evaluation-button');
    if (evalButton) {
        evalButton.addEventListener('click', () => {
            console.log("Bouton d'évaluation cliqué !");
            // Ajoutez ici la logique pour le bouton d'évaluation (ex: ouvrir un formulaire)
        });
    } else {
        console.warn("Bouton d'évaluation non trouvé. La fonctionnalité ne sera pas initialisée.");
    }
}


