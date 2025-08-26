<?php

session_start();
require_once 'database.php'; // Assurez-vous que le chemin est correct et que database.php fonctionne

$article_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

$article_detail = null;

// --- Fonctions Utilitaires (Idéalement dans un fichier 'functions.php' et requis une seule fois) ---

/**
 * Récupère un article spécifique par son ID.
 * @param mysqli $mysqli La connexion à la base de données.
 * @param int $id L'ID de l'article.
 * @return array|null Les détails de l'article ou null si non trouvé.
 */
function getArticleById(mysqli $mysqli, int $id): ?array {
    $stmt = $mysqli->prepare("SELECT * FROM actualites WHERE id = ?");
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération de l'article: " . $mysqli->error);
        return null;
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
    $stmt->close();
    return $article;
}

/**
 * Récupère les publicités filtrées par type de carrousel.
 * Pour la page article, nous nous concentrons uniquement sur le carrousel vertical.
 * @param mysqli $mysqli La connexion à la base de données.
 * @return array Un tableau d'objets publicité pour le carrousel vertical.
 */
function getAdvertisements(mysqli $mysqli): array {
    $publicites = [];
    $stmt = $mysqli->prepare("SELECT image_path, texte_publicite FROM publicites WHERE type_carousel = 'vertical' ORDER BY date_creation DESC");
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération des publicités: " . $mysqli->error);
        return [];
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($pub = $result->fetch_assoc()) {
            $publicites[] = $pub;
        }
        $result->close();
    } else {
        error_log("Erreur lors de la récupération des publicités: " . $mysqli->error);
    }
    $stmt->close();
    return $publicites;
}

/**
 * Récupère un nombre donné d'articles aléatoires d'autres catégories pour la section "À lire aussi".
 * Exclut l'article actuellement affiché si possible.
 * @param mysqli $mysqli La connexion à la base de datos.
 * @param int $exclude_article_id L'ID de l'article à exclure.
 * @param int $num_articles Le nombre d'articles à récupérer.
 * @return array Une liste d'articles "À lire aussi".
 */
function getAlsoReadArticles(mysqli $mysqli, int $exclude_article_id, int $num_articles = 5): array {
    $a_lire_aussi = [];
    // Récupérer le type de l'article actuel pour ne pas inclure des articles de la même catégorie dans "À lire aussi"
    $article_type = '';
    $stmt_type = $mysqli->prepare("SELECT type FROM actualites WHERE id = ?");
    if ($stmt_type) {
        $stmt_type->bind_param("i", $exclude_article_id);
        $stmt_type->execute();
        $result_type = $stmt_type->get_result();
        if ($result_type && $row_type = $result_type->fetch_assoc()) {
            $article_type = $row_type['type'];
        }
        $stmt_type->close();
    }

    $sql = "SELECT id, titre, image_path FROM actualites WHERE id != ?";
    $params = [$exclude_article_id];
    $types = "i";

    if (!empty($article_type)) {
        $sql .= " AND type != ?";
        $params[] = $article_type;
        $types .= "s";
    }

    $sql .= " ORDER BY RAND() LIMIT ?";
    $params[] = $num_articles;
    $types .= "i";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération des articles 'À lire aussi': " . $mysqli->error);
        return [];
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($article = $result->fetch_assoc()) {
            $a_lire_aussi[] = [
                'image' => !empty($article['image_path']) && file_exists($article['image_path']) ? htmlspecialchars($article['image_path']) : 'https://via.placeholder.com/300x200/cccccc/ffffff?text=Image',
                'titre' => htmlspecialchars($article['titre']),
                'lien' => 'article.php?id=' . htmlspecialchars($article['id'])
            ];
        }
        $result->close();
    } else {
        error_log("Erreur lors de la récupération des articles 'À lire aussi': " . $mysqli->error);
    }
    $stmt->close();
    return $a_lire_aussi;
}

// --- Traitement des Données ---
if ($article_id > 0) {
    $article_detail = getArticleById($mysqli, $article_id);
} else {
    // Si aucun ID n'est fourni ou si l'ID est invalide, rediriger ou afficher une erreur
    header("Location: index.php"); // Redirection simple vers la page d'accueil
    exit();
}

$publicites_vertical = getAdvertisements($mysqli);
// Passer l'ID de l'article actuel pour l'exclure des suggestions "À lire aussi"
$a_lire_aussi = getAlsoReadArticles($mysqli, $article_id, 5);

$nav_active_page = ''; // Cette page n'est pas une catégorie principale, donc pas de classe 'active'

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_title; ?> - Vision Pub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="article.css">
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <header class="banner">
        <div class="social-icons">
            <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://www.instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        </div>
        <nav class="nav-links">
            <a href="#webinaires"><i class="far fa-play-circle"></i> Webinaires</a>
            <a href="#newsletter"><i class="far fa-envelope"></i> Newsletter</a>
        </nav>
    </header>

    <main style="padding: 5px; text-align: center; background-color:#002de1;">
        <h1 class="Titre">Vision pub</h1>
    </main>

    <nav class="nav-links1">
        <div class="nav-links1-content">
            <a href="accueil.php">Accueil</a>
            <a href="technologie.php" class="<?php echo ($nav_active_page === 'technologie') ? 'active' : ''; ?>">Technologie</a>
            <a href="marketing.php" class="<?php echo ($nav_active_page === 'marketing') ? 'active' : ''; ?>">Marketing</a>
            <a href="ia.php" class="<?php echo ($nav_active_page === 'ia') ? 'active' : ''; ?>">Intelligence artificielle</a>
            <a href="cyber.php" class="<?php echo ($nav_active_page === 'cyber') ? 'active' : ''; ?>">Cybersécurité</a>
            <a href="it.php" class="<?php echo ($nav_active_page === 'it') ? 'active' : ''; ?>">IT</a>
            <a href="medias.php" class="<?php echo ($nav_active_page === 'medias') ? 'active' : ''; ?>">Médias</a>
            <a href="reseaux-sociaux.php" class="<?php echo ($nav_active_page === 'reseaux-sociaux') ? 'active' : ''; ?>">Réseaux sociaux</a>
        </div>
        <a href="#" class="recherche" aria-label="Rechercher"><i class="fas fa-search"></i></a>
        <button class="burger-menu-toggle" aria-label="Ouvrir le menu">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
    <div class="burger-menu-overlay" id="burgerMenuOverlay">
        <div class="burger-menu-content">
            <button class="burger-menu-close" aria-label="Fermer le menu">
                <i class="fas fa-times"></i>
            </button>
            <ul>
                <li><a href="technologie.php">Technologie</a></li>
                <li><a href="marketing.php">Marketing</a></li>
                <li><a href="ia.php">Intelligence artificielle</a></li>
                <li><a href="cyber.php">Cybersécurité</a></li>
                <li><a href="it.php">IT</a></li>
                <li><a href="medias.php">Médias</a></li>
                <li><a href="reseaux-sociaux.php">Réseaux sociaux</a></li>
                <li><a href="#webinaires">Webinaires</a></li>
                <li><a href="#newsletter">Newsletter</a></li>
            </ul>
        </div>
    </div>
    <div class="main-content-wrapper">
        <section class="article-detail-section">
            <?php if ($article_detail): ?>
                <h1 class="article-full-title"><?php echo htmlspecialchars($article_detail['titre']); ?></h1>
                <p class="article-meta">Publié le: <?php echo date('d/m/Y', strtotime($article_detail['date_publication'])); ?> </p>

                <?php if (!empty($article_detail['image_path']) && file_exists($article_detail['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars($article_detail['image_path']); ?>" alt="Image d'illustration de l'article" class="article-full-image">
                <?php else: ?>
                    <img src="https://via.placeholder.com/800x450/cccccc/ffffff?text=Image+Article" alt="Image d'illustration par défaut" class="article-full-image">
                <?php endif; ?>

                <div class="article-full-content">
                    <?php echo nl2br(htmlspecialchars($article_detail['contenu'])); ?>
                </div>

                <div class="article-tags article-full-tags">
                    <?php
                    $tags_array = explode(',', $article_detail['tags']);
                    foreach ($tags_array as $tag):
                        $trimmed_tag = trim($tag);
                        if (!empty($trimmed_tag)):
                    ?>
                            <a href="#<?php echo urlencode($trimmed_tag); ?>"><?php echo htmlspecialchars(mb_strtoupper($trimmed_tag)); ?></a>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>

            <?php else: ?>
                <p style="text-align: center; font-size: 1.2em; margin-top: 50px;">L'article que vous recherchez n'a pas été trouvé.</p>
                <p style="text-align: center;"><a href="index.php">Retour à la page d'accueil</a></p>
            <?php endif; ?>
        </section>
   

        <aside class="sidebar">
            <div class="podcast-section">
                <h2>Écoutez notre podcast <br>Culture Numérique</h2>
                <?php if (!empty($publicites['vertical'])): ?>
                    <div class="vertical-carousel-container" id="verticalCarousel">
                        <div class="vertical-carousel-content">
                            <?php foreach ($publicites['vertical'] as $pub): ?>
                                <div class="vertical-carousel-item">
                                    <img src="<?php echo !empty($pub['image_path']) && file_exists($pub['image_path']) ? htmlspecialchars($pub['image_path']) : 'https://via.placeholder.com/300x200?text=Publicité'; ?>" alt="Publicité">
                                    <?php if (!empty($pub['texte_publicite'])): ?>
                                        <p class="carousel-text"><?php echo htmlspecialchars($pub['texte_publicite']); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="vertical-carousel-nav-btn prev"><i class="fas fa-chevron-up"></i></button>
                        <button class="vertical-carousel-nav-btn next"><i class="fas fa-chevron-down"></i></button>
                    </div>
                <?php else: ?>
                    <iframe style="border-radius:12px" src="https://player.acast.com/p/642c67f002b6d50011a68132/e/6487e4528d22ef0011116c4f?v=5" width="100%" height="250" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>
                <?php endif; ?>
            </div>

            <div class="a-lire-aussi-section">
                <h2>À lire aussi</h2>
                <?php if (!empty($a_lire_aussi)): ?>
                    <?php foreach ($a_lire_aussi as $item): ?>
                        <div class="a-lire-aussi-card">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Image de l'article" class="a-lire-aussi-image">
                            <div class="a-lire-aussi-content">
                                <h3><a href="<?php echo htmlspecialchars($item['lien']); ?>"><?php echo htmlspecialchars($item['titre']); ?></a></h3>
                                <a href="<?php echo htmlspecialchars($item['lien']); ?>" class="lire-l-article">LIRE L'ARTICLE</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center;">Aucun article à lire aussi pour le moment.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-section footer-logo-social">
                <div class="footer-logo">
                    <span class="logo-text">Vision pub</span>
                </div>
                <div class="footer-social-icons">
                    <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-section footer-links">
                <h3>Pratique</h3>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Votre publicité sur Vision Pub</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">Politique de cookies</a></li>
                    <li><a href="#">Politique de protection des données personnelles</a></li>
                </ul>
            </div>

            <div class="footer-section footer-links">
                <h3>Ressources</h3>
                <ul>
                    <li><a href="#">Webinaires</a></li>
                    <li><a href="#">Livres blancs</a></li>
                    <li><a href="#">Podcasts</a></li>
                    <li><a href="#">Newsletter</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Tous droits réservés - Vision pub 2025-<?php echo date("Y"); ?></p>
        </div>
    </footer>

    <script>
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
                    content.style.transform = `translateY(-${currentIndex * 100}%)`;
                } else {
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
            initializeCarousel('horizontalCarousel', false);
            initializeCarousel('verticalCarousel', true);

            // --- Logique du menu burger ---
            const burgerToggle = document.querySelector('.burger-menu-toggle');
            const burgerOverlay = document.getElementById('burgerMenuOverlay');
            const burgerClose = document.querySelector('.burger-menu-close');
            const navLinks1Content = document.querySelector('.nav-links1-content');

            // Gérer l'affichage/masquage du bouton burger et de la nav principale
            function handleMediaQueryChange(mediaQuery) {
                if (mediaQuery.matches) { // Écran petit (mobile/tablette)
                    burgerToggle.style.display = 'block'; // Affiche le bouton burger
                    navLinks1Content.style.display = 'none'; // Cache la nav normale
                } else { // Écran grand (desktop)
                    burgerToggle.style.display = 'none'; // Cache le bouton burger
                    navLinks1Content.style.display = 'flex'; // Affiche la nav normale
                    burgerOverlay.classList.remove('open'); // Ferme l'overlay si ouvert
                    burgerOverlay.style.display = 'none'; // Cache complètement l'overlay
                }
            }

            const mediaQuery = window.matchMedia('(max-width: 992px)');
            handleMediaQueryChange(mediaQuery); // Applique les styles initiaux
            mediaQuery.addEventListener('change', handleMediaQueryChange); // Écoute les changements de taille

            if (burgerToggle) {
                burgerToggle.addEventListener('click', function() {
                    burgerOverlay.style.display = 'flex'; // Rend l'overlay visible
                    // Petit délai pour permettre l'affichage avant l'animation
                    setTimeout(() => {
                        burgerOverlay.classList.add('open');
                    }, 10);
                });
            }

            if (burgerClose) {
                burgerClose.addEventListener('click', function() {
                    burgerOverlay.classList.remove('open');
                    // Attend la fin de l'animation pour masquer complètement
                    burgerOverlay.addEventListener('transitionend', function handler() {
                        burgerOverlay.style.display = 'none';
                        burgerOverlay.removeEventListener('transitionend', handler);
                    }, { once: true }); // Utilise { once: true } pour ne l'exécuter qu'une fois
                });
            }

            // Fermer le menu si l'utilisateur clique en dehors du contenu du menu
            if (burgerOverlay) {
                burgerOverlay.addEventListener('click', function(event) {
                    if (event.target === burgerOverlay) {
                        burgerOverlay.classList.remove('open');
                        burgerOverlay.addEventListener('transitionend', function handler() {
                            burgerOverlay.style.display = 'none';
                            burgerOverlay.removeEventListener('transitionend', handler);
                        }, { once: true }); // Utilise { once: true }
                    }
                });
            }
        });
    </script>
</body>
</html>