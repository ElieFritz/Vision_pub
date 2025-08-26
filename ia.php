<?php

session_start();
require_once 'database.php'; // Assurez-vous que ce fichier gère correctement la connexion $mysqli

// --- Configuration de la Catégorie Actuelle ---
$category_title = "Intelligence artificielle"; // Reviens au titre IA
$category_type = "ia"; // Reviens au type IA

// --- Paramètres de Pagination ---
$articles_per_page = 15;
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// --- Fonctions Utilitaires ---
// (Ces fonctions sont les mêmes que dans marketing.php, car elles sont génériques)

/**
 * Récupère le nombre total d'articles pour une catégorie donnée.
 * @param mysqli $mysqli La connexion à la base de données.
 * @param string $category_type Le type de catégorie à compter.
 * @return int Le nombre total d'articles.
 */
function getTotalArticles(mysqli $mysqli, string $category_type): int {
    $stmt = $mysqli->prepare("SELECT COUNT(*) AS total FROM actualites WHERE type = ?");
    if (!$stmt) {
        error_log("Erreur de préparation du comptage des articles: " . $mysqli->error);
        return 0;
    }
    $stmt->bind_param("s", $category_type);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : ['total' => 0];
    $stmt->close();
    return (int)$row['total'];
}

/**
 * Récupère les articles pour une catégorie et une page données, incluant le lien d'article.
 * @param mysqli $mysqli La connexion à la base de données.
 * @param string $category_type Le type de catégorie.
 * @param int $limit Le nombre d'articles à récupérer.
 * @param int $offset L'offset pour la pagination.
 * @return array Une liste d'articles.
 */
function getCategoryArticles(mysqli $mysqli, string $category_type, int $limit, int $offset): array {
    $articles = [];
    // NOUVELLE FONCTIONNALITÉ : Sélectionner article_link
    $stmt = $mysqli->prepare("SELECT id, titre, contenu, date_publication, image_path, tags, article_link FROM actualites WHERE type = ? ORDER BY date_publication DESC LIMIT ? OFFSET ?");
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération des articles de catégorie: " . $mysqli->error);
        return [];
    }
    $stmt->bind_param("sii", $category_type, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
        $result->close();
    } else {
        error_log("Erreur lors de la récupération des actualités pour " . $category_type . ": " . $mysqli->error);
    }
    $stmt->close();
    return $articles;
}

/**
 * Récupère les publicités filtrées par type de carrousel.
 * @param mysqli $mysqli La connexion à la base de données.
 * @return array Un tableau associatif avec 'horizontal' et 'vertical'.
 */
function getAdvertisements(mysqli $mysqli): array {
    $publicites = ['horizontal' => [], 'vertical' => []];
    $stmt = $mysqli->prepare("SELECT image_path, texte_publicite, type_carousel FROM publicites ORDER BY date_creation DESC");
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération des publicités: " . $mysqli->error);
        return $publicites;
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($pub = $result->fetch_assoc()) {
            if ($pub['type_carousel'] === 'horizontal') {
                $publicites['horizontal'][] = $pub;
            } elseif ($pub['type_carousel'] === 'vertical') {
                $publicites['vertical'][] = $pub;
            }
        }
        $result->close();
    } else {
        error_log("Erreur lors de la récupération des publicités: " . $mysqli->error);
    }
    $stmt->close();
    return $publicites;
}

/**
 * Récupère un nombre donné d'articles aléatoires d'autres catégories.
 * @param mysqli $mysqli La connexion à la base de données.
 * @param string $exclude_category_type Le type de catégorie à exclure.
 * @param int $num_articles Le nombre d'articles à récupérer.
 * @return array Une liste d'articles "À lire aussi".
 */
function getAlsoReadArticles(mysqli $mysqli, string $exclude_category_type, int $num_articles = 5): array {
    $a_lire_aussi = [];
    $stmt = $mysqli->prepare("SELECT id, titre, image_path FROM actualites WHERE type != ? ORDER BY RAND() LIMIT ?");
    if (!$stmt) {
        error_log("Erreur de préparation de la récupération des articles 'À lire aussi': " . $mysqli->error);
        return [];
    }
    $stmt->bind_param("si", $exclude_category_type, $num_articles);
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

$total_articles = getTotalArticles($mysqli, $category_type);
$total_pages = ceil($total_articles / $articles_per_page);

// Ajustement de la page actuelle si elle est hors limites
if ($current_page < 1) {
    $current_page = 1;
} elseif ($total_pages > 0 && $current_page > $total_pages) {
    $current_page = $total_pages;
} elseif ($total_pages == 0) { // Pas d'articles, donc pas de pages
    $current_page = 1;
}

$offset = ($current_page - 1) * $articles_per_page;

$category_actualites = getCategoryArticles($mysqli, $category_type, $articles_per_page, $offset);
$publicites = getAdvertisements($mysqli);
$a_lire_aussi = getAlsoReadArticles($mysqli, $category_type, 5); // Récupère 5 articles aléatoires

$nav_active_page = $category_type; // Pour la classe 'active' dans la navigation

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_title; ?> - Vision Pub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">
    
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

    <main style="padding: 5px; text-align: center; background-color:#ffff;">
        <h1 class="Titre">Vision pub</h1>
    </main>

    <nav class="nav-links1">
        <div class="nav-links1-content">
            <a href="index.php">Accueil</a>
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
                <li><a href="index.php">Accueil</a></li>
                <li><a href="technologie.php">Technologie</a></li>
                <li><a href="marketing.php">Marketing</a></li>
                <li><a href="ia.php">Intelligence artificielle</a></li>
                <li><a href="cyber.php">Cybersécurité</a></li>
                <li><a href="it.php">IT</a></li>
                <li><a href="medias.php">Médias</a></li>
                <li><a href="reseaux-sociaux.php">Réseaux sociaux</a></li>
          
            </ul>
        </div>
    </div>


    <section class="technology-intro-section" >
        <h1><?php echo htmlspecialchars($category_title); ?></h1>
        <div class="intro-card">
            <?php if (!empty($publicites['horizontal'])): ?>
                <div class="carousel-container horizontal-carousel" id="horizontalCarousel">
                    <div class="carousel-content">
                        <?php foreach ($publicites['horizontal'] as $pub): ?>
                            <div class="carousel-item">
                                <img src="<?php echo !empty($pub['image_path']) && file_exists($pub['image_path']) ? htmlspecialchars($pub['image_path']) : 'https://via.placeholder.com/600x300?text=Publicité'; ?>" alt="Publicité">
                                <?php if (!empty($pub['texte_publicite'])): ?>
                                    <p class="carousel-text"><?php echo htmlspecialchars($pub['texte_publicite']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-nav-btn prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="carousel-nav-btn next"><i class="fas fa-chevron-right"></i></button>
                </div>
            <?php else: ?>
                <p>Plongez dans l'univers de l'Intelligence Artificielle et découvrez ses dernières avancées, ses applications révolutionnaires et son impact sur notre quotidien. De l'apprentissage automatique au traitement du langage naturel, explorez comment l'IA façonne l'avenir de la technologie et de l'innovation.</p>
                <a href="#" class="voir-plus-button">VOIR PLUS</a>
            <?php endif; ?>
        </div>
    </section>

    <div class="main-content-wrapper">
        <section class="actualites-section">
            <h2>Les dernières actualités en <?php echo htmlspecialchars($category_title); ?></h2>
            <?php if (count($category_actualites) > 0): ?>
                <?php foreach ($category_actualites as $article): ?>
                    <div class="article-card">
                        <a href="article.php?id=<?php echo htmlspecialchars($article['id']); ?>">
                           <img src="<?php echo !empty($article['image_path']) && file_exists($article['image_path']) ? htmlspecialchars($article['image_path']) : 'https://via.placeholder.com/300x200/cccccc/ffffff?text=Image'; ?>" alt="Image d'illustration de l'article" class="article-card-image">
                        </a>
                        <div class="article-card-content">
                            <h3><a href="article.php?id=<?php echo htmlspecialchars($article['id']); ?>"><?php echo htmlspecialchars($article['titre']); ?></a></h3>
                            <p class="article-date">Publié le: <?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></p>
                            <p class="article-excerpt"><?php echo nl2br(htmlspecialchars(substr($article['contenu'], 0, 150))) . '...'; ?></p>
                            <div class="article-tags">
                                <?php
                                $tags_array = explode(',', $article['tags']);
                                // NOUVELLE FONCTIONNALITÉ : Récupérer article_link
                                $article_external_link = !empty($article['article_link']) ? htmlspecialchars($article['article_link']) : null;

                                foreach ($tags_array as $tag):
                                    $trimmed_tag = trim($tag);
                                    if (!empty($trimmed_tag)):
                                ?>
                                        <?php if ($article_external_link): ?>
                                            <a href="<?php echo $article_external_link; ?>" target="_blank" class="tag-button" title="Lire l'article externe">
                                                <?php echo htmlspecialchars(mb_strtoupper($trimmed_tag)); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="tag-label">
                                                <?php echo htmlspecialchars(mb_strtoupper($trimmed_tag)); ?>
                                            </span>
                                        <?php endif; ?>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center;">Aucune actualité n'est disponible pour la catégorie "<?php echo htmlspecialchars($category_title); ?>" pour le moment.</p>
            <?php endif; ?>

            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php
                    $base_url = basename($_SERVER['PHP_SELF']) . '?';
                    $query_params = $_GET;
                    unset($query_params['page']);

                    $query_string = http_build_query($query_params);
                    $separator = empty($query_string) ? '' : '&';

                    $range = 2; // Nombre de pages affichées de chaque côté de la page actuelle

                    // Lien "Précédent"
                    if ($current_page > 1) {
                        echo '<a href="' . $base_url . $query_string . $separator . 'page=' . ($current_page - 1) . '">Précédent</a>';
                    }

                    // Première page (toujours affichée si > 0)
                    if ($total_pages > 0) {
                        echo '<a href="' . $base_url . $query_string . $separator . 'page=1" class="' . ($current_page == 1 ? 'current-page' : '') . '">1</a>';
                    }

                    // Points de suspension si la première page n'est pas adjacente
                    if ($current_page - $range > 2 && $total_pages > 1) {
                        echo '<span class="dots">...</span>';
                    }

                    // Pages du milieu
                    for ($i = max(2, $current_page - $range); $i <= min($total_pages - 1, $current_page + $range); $i++) {
                        echo '<a href="' . $base_url . $query_string . $separator . 'page=' . $i . '" class="' . ($current_page == $i ? 'current-page' : '') . '">' . $i . '</a>';
                    }

                    // Points de suspension si la dernière page n'est pas adjacente
                    if ($current_page + $range < $total_pages - 1 && $total_pages > 1) {
                        echo '<span class="dots">...</span>';
                    }

                    // Dernière page (toujours affichée si > 1)
                    if ($total_pages > 1) {
                        echo '<a href="' . $base_url . $query_string . $separator . 'page=' . $total_pages . '" class="' . ($current_page == $total_pages ? 'current-page' : '') . '">' . $total_pages . '</a>';
                    }

                    // Lien "Suivant"
                    if ($current_page < $total_pages) {
                        echo '<a href="' . $base_url . $query_string . $separator . 'page=' . ($current_page + 1) . '">Suivant</a>';
                    }
                    ?>
                </div>
            <?php endif; ?>
        </section>

        <aside class="sidebar">
            <div class="podcast-section">
                <h2>Écoutez notre podcast <br>Culture Numérique</h2>
                <?php if (!empty($publicites['vertical'])): ?>
                    <div class="carousel-container vertical-carousel-container" id="verticalCarousel">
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

    <?php include
        'footer.php'; ?>
        

    <script src="js/ia.js">
    </script>
</body>
</html>