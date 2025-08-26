<?php
// accueil.php

// 1. Incluez votre fichier de connexion à la base de données en premier !
// Assurez-vous que 'database.php' initialise la variable $mysqli
require_once 'database.php';

/**
 * Récupère les articles du blogue en fonction d'une catégorie.
 * Cette fonction est appelée au CHARGEMENT INITIAL de la page par PHP.
 * Les changements de catégorie DYNAMIQUES sont gérés par AJAX (via accueil.js appelant get_articles.php).
 *
 * @param mysqli $mysqli L'objet de connexion MySQLi.
 * @param string $category Le type de catégorie à filtrer (ex: 'technologie', 'marketing').
 * @param int $limit Le nombre maximum d'articles à récupérer.
 * @return array Une liste d'articles, ou un tableau vide en cas d'erreur/aucun résultat.
 */
function getBlogArticles(mysqli $mysqli, string $category, int $limit = 2): array {
    $articles = [];
    // La colonne 'auteur' a été retirée de la sélection ici, conformément à votre structure 'actualites'.
    $query = "SELECT id, titre, contenu, image_path, date_publication, type FROM actualites WHERE type = ? ORDER BY date_publication DESC LIMIT ?";

    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("si", $category, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            // IMPORTANT POUR LES IMAGES :
            // Assurez-vous que le champ 'image_path' dans votre base de données
            // contient le chemin complet et correct (ex: 'images/nom_image.jpg' ou 'https://url_complete.jpg').
            // Si votre colonne 'image_path' dans la base de données contient SEULEMENT 'nom_image.jpg',
            // et que vos images sont dans un dossier 'images/', décommentez la ligne ci-dessous.
            // if (strpos($row['image_path'], 'images/') === false && !filter_var($row['image_path'], FILTER_VALIDATE_URL)) {
            //    $row['image_path'] = 'images/' . $row['image_path'];
            // }
            $articles[] = $row;
        }
        $stmt->close();
    } else {
        // Enregistrement de l'erreur pour le débogage, visible dans les logs du serveur PHP
        error_log("Erreur de préparation de la requête blog articles: " . $mysqli->error);
    }
    return $articles;
}

// Logique PHP pour déterminer la catégorie active du blogue au chargement de la page.
// Par défaut, c'est 'technologie'. Si un paramètre 'category' est présent dans l'URL, il est utilisé.
// Par exemple : accueil.php?category=marketing
$active_blog_category = isset($_GET['category']) ? $_GET['category'] : 'technologie';
$blog_articles = getBlogArticles($mysqli, $active_blog_category, 2); // Récupère 2 articles pour la catégorie active

// Vous pouvez ajouter d'autres fonctions PHP ici pour d'autres sections de votre page si nécessaire.

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision Pub - Accueil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/accueil.css">
</head>
<body>
<div class="top-bar">
        <div class="top-bar-content">
            <a href="https://wa.link/31hsbb">Contactez-nous</a>
            <a href="https://web.facebook.com/VisionPubCamer">Rejoignez-nous</a>
            <span class="phone">📞 +237 695 03 40 25</span>
        </div>
    </div>

    <header class="main-header">
    <div class="logo">
        <img src="images/Fichier 7.png" alt="Logo Vision Pub">
    </div>

    <div class="header-right-elements">
        <button id="evaluationGratuiteBtn" class="cta-button-header" color="#ffff">Notre blog</button>
        <button class="burger-menu-toggle" aria-label="Toggle navigation">
            <span class="burger-icon"></span>
            <span class="burger-icon"></span>
            <span class="burger-icon"></span>
        </button> 
    </div>

    <nav class="nav-links">
    <a href="index.php">Accueil</a>

        <div class="dropdown">
            <button class="dropdown-btn">Forfaits</button>
            <div class="dropdown-content">
                <a href="forfaits.php">Forfaits Social Ads</a>
                <a href="forfaits-medias.php">Forfaits Médias Sociaux</a>
                <a href="forfaits-dev.php">Forfaits developpement web</a>
            </div>
            <button id="button" class="cta-button-heade">Notre média en ligne</button>
        </div>
    </nav>
</header>

    <main>
        <section class="hero">
            <div class="hero-breadcrumb">
                <a href="#">Accueil</a> >
                <span>Bienvenue dans notre site</span>
            </div>
            <div class="hero-content">
                <h1>Vision Pub l'agence préférée des entrepreneurs </h1>
                <p>Confiez nous vos projets de communication digitale et developpement web</p>
                <a href="https://wa.link/31hsbb" class="btn-contact">Contactez-nous ></a>
            </div>
        </section>

        <section class="logo-carousel-section">
            <div class="logo-carousel-track">
                
                <div class="logo-item">
                    <img src="./images/snap.png" alt="Description Logo 2">
                    <span>Business</span>
                </div>
                <div class="logo-item">
                    <img src="./images/tiktok.png" alt="Description Logo 3">
                    <span>TikTok: For Business</span>
                </div>
                <div class="logo-item">
                    <img src="./images/strackadapt.png" alt="Description Logo 4">
                    <span>StackAdapt</span>
                </div>
                <div class="logo-item">
                    <img src="./images/meta.png" alt="Description Logo 5">
                    <span>Meta</span>
                </div>

                <div class="logo-item">
                    <img src="./images/marketing.png" alt="Description Logo 2">
                    <span>Marketing strategy</span> 
                </div>
                <div class="logo-item">
                    <img src="./images/great.png" alt="Description Logo 3">
                    <span>Great place</span>
                </div>
                <div class="logo-item">
                    <img src="./images/select.png" alt="Description Logo 4">
                    <span>Select Partner</span>
                </div>
                <div class="logo-item">
                    <img src="./images/google.png" alt="Description Logo 5">
                    <span>Google Partner</span>
                </div>
            </div>
        </section>

   <section class="expertises-section">
    <div class="container">
        <h2>Expertises</h2>
        <p class="expertises-intro">
            Vision Pub met à votre service les meilleurs experts en marketing et communication digitale, et développeur web.
        </p>
        <p class="expertises-description">
            Faites décoller votre business grâce à des stratégies marketing créatives comme innovantes et l'usage d'outils actuels dans la conception des sites web et applications mobiles pour la réussite de vos projets.
        </p>

        <div class="expertises-grid">
            <div class="expertise-card">
                <i class="fas fa-bullseye icon-style"></i>
                <h3>STRATÉGIE</h3>
                <p>Bâtissez une stratégie marketing pertinente pour le lancement et/ou la croissance de votre entreprise.</p>
            </div>
            <div class="expertise-card">
                <i class="fas fa-search icon-style"></i>
                <h3>SEO</h3>
                <p>Positionnez votre entreprise dans les premiers résultats de recherches naturels de Google et Bing.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-money-bill-wave icon-style"></i> 
                <h3>SEM</h3>
                <p>Optimisez votre présence dans les résultats de recherches payants de Google et Bing.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-tv icon-style"></i> 
                <h3>DISPLAY / PROG</h3>
                <p>Développez votre visibilité grâce à l'affichage publicitaire sur le web.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-share-alt icon-style"></i> 
                <h3>SOCIAL ADS</h3>
                <p>Optimisez la diffusion de vos publicités sur les médias sociaux.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-store icon-style"></i>
                <h3>MARKETPLACE</h3>
                <p>Développez vos ventes en ligne sur la marketplace comme Amazon.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-paint-brush icon-style"></i>
                <h3>STUDIO</h3>
                <p>Créez du contenu esthétique et efficace pour vos leviers de performance sur le numérique.</p>
            </div>
            <div class="expertise-card cache-sur-mobile">
                <i class="fas fa-chart-bar icon-style"></i>
                <h3>DATA ANALYTICS</h3>
                <p>Optimisez votre performance grâce à la data et aux outils de l'intelligence artificielle.</p>
            </div>
        </div>
        <button id="voirPlusBtn" class="voir-plus-btn">Voir plus</button>
    </div>
</section>

        <section class="demarche-section">
            <div class="container">
                <h2>Notre démarche</h2>
                <p class="demarche-intro">
                    Une agence web qui répond à 100% de vos besoins numériques? C'est possible!
                </p>

                <div class="demarche-tabs">
                    <button class="tab-button active" data-tab="strategie-content">BÂTIR MA STRATÉGIE</button>
                    <button class="tab-button" data-tab="notoriete-content">AUGMENTER MA NOTORIÉTÉ</button>
                    <button class="tab-button" data-tab="leads-content">GENERER DES LEADS </button>
                    <button class="tab-button" data-tab="ventes-content">FAIRE DES VENTES</button>
                    <button class="tab-button" data-tab="resultats-content">ANALYSER MES RÉSULTATS</button>
                </div>

                <div id="demarche-content" class="demarche-content">
                    <div class="tab-panel active" id="strategie-content">
                        <div class="carousel-nav prev-arrow"><i class="fas fa-chevron-left"></i></div>
                        <div class="demarche-carousel">
                            <div class="demarche-card">
                                <img src="./images/affaires.jpg" alt="Recommandation strategique & Campagne 360">
                                <div class="card-tag strategy-tag">STRATÉGIE</div>
                                <h4>Recommandation strategique &<br>campagne 360</h4>
                                <p>Maximiser l'impact de vos campagnes publicitaire en bâtissant un plan cohérent avec vos objectifs stratégiques, cibles et budget.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/portable.jpg" alt="Autre Stratégie">
                                <div class="card-tag strategy-tag">STRATÉGIE</div>
                                <h4>Optimisation de<br>vos leviers</h4>
                                <p>Affinez vos outils et stratégies pour une performance maximale et une meilleure portée.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/design.jpeg" alt="Brand Strategy">
                                <div class="card-tag strategy-tag">STRATÉGIE</div>
                                <h4>Développement<br>de Marque</h4>
                                <p>Construisez une identité de marque forte et cohérente pour vous démarquer de la concurrence.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                        </div>
                        <div class="carousel-nav next-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <div class="tab-panel" id="notoriete-content">
                        <div class="carousel-nav prev-arrow"><i class="fas fa-chevron-left"></i></div>
                        <div class="demarche-carousel">
                            <div class="demarche-card">
                                <img src="./images/seo.jpeg" alt="Stratégie SEO">
                                <div class="card-tag seo-tag">SEO</div>
                                <h4>Stratégie SEO</h4>
                                <p>Identifiez, priorisez et planifiez les actions de référencement naturel qui permettront d'augmenter durablement le trafic organique de votre site web.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/branding.jpeg" alt="Social Media">
                                <div class="card-tag social-tag">Social</div>
                                <h4>Réseaux Sociaux<br>et Branding</h4>
                                <p>Créez une présence forte sur les médias sociaux pour augmenter votre visibilité et votre marque.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/marketingCont.jpeg" alt="Marketing de Contenu">
                                <div class="card-tag strategy-tag">Contenu</div>
                                <h4>Marketing de<br>Contenu</h4>
                                <p>Développez une stratégie de contenu pertinente pour attirer et engager votre audience cible.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                        </div>
                        <div class="carousel-nav next-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <div class="tab-panel" id="leads-content">
                        <div class="carousel-nav prev-arrow"><i class="fas fa-chevron-left"></i></div>
                        <div class="demarche-carousel">
                            <div class="demarche-card">
                                <img src="./images/sem.jpeg" alt="Stratégie SEM">
                                <div class="card-tag sem-tag">SEM</div>
                                <h4>Stratégie SEM</h4>
                                <p>Bénéficiez d'une visibilité immédiate auprès de prospects qualifiés grâce à la publicité en ligne et propulsez votre entreprise sur le devant de la scène.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/media.jpeg" alt="Social Ads">
                                <div class="card-tag social-tag">SOCIAL ADS</div>
                                <h4>Publicité sur<br>les Médias Sociaux</h4>
                                <p>Optimisez la diffusion de vos publicités sur les médias sociaux pour cibler efficacement vos futurs clients.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/automatisation.jpg" alt="Lead Nurturing">
                                <div class="card-tag strategy-tag">Marketing Automation</div>
                                <h4>Automatisation<br>Marketing</h4>
                                <p>Mettez en place des processus automatisés pour qualifier et convertir vos prospects en clients.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                        </div>
                        <div class="carousel-nav next-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <div class="tab-panel" id="ventes-content">
                        <div class="carousel-nav prev-arrow"><i class="fas fa-chevron-left"></i></div>
                        <div class="demarche-carousel">
                            <div class="demarche-card">
                                <img src="./images/commerce.jpeg" alt="E-commerce">
                                <div class="card-tag sales-tag">VENTES</div>
                                <h4>Optimisation<br>E-commerce</h4>
                                <p>Boostez vos ventes en ligne avec des stratégies e-commerce éprouvées et des optimisations de conversion.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/amazon.jpeg" alt="Marketplace">
                                <div class="card-tag sales-tag">MARKETPLACE</div>
                                <h4>Présence sur<br>Marketplaces</h4>
                                <p>Développez vos ventes en ligne en optimisant votre présence et vos produits sur les marketplaces comme Amazon.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                        </div>
                        <div class="carousel-nav next-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <div class="tab-panel" id="resultats-content">
                        <div class="carousel-nav prev-arrow"><i class="fas fa-chevron-left"></i></div>
                        <div class="demarche-carousel">
                            <div class="demarche-card">
                                <img src="./images/analyse.jpeg" alt="Analytics">
                                <div class="card-tag analytics-tag">ANALYTICS</div>
                                <h4>Rapports &<br>Analyse de Données</h4>
                                <p>Comprenez vos performances grâce à des rapports détaillés et des analyses de données pour des décisions éclairées.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                            <div class="demarche-card">
                                <img src="./images/ia.jpeg" alt="Optimisation AI">
                                <div class="card-tag analytics-tag">OPTIMISATION</div>
                                <h4>Optimisation par<br>l'IA</h4>
                                <p>Utilisez des outils d'intelligence artificielle pour analyser de vastes ensembles de données et identifier les meilleures opportunités d'optimisation.</p>
                                <a href="#" class="btn-learn-more">En savoir plus ></a>
                            </div>
                        </div>
                        <div class="carousel-nav next-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="success-section">
            <div class="container">
                <div class="success-content">
                    <div class="success-text-col">
                        <h2>Vos succès sont nos<br>reussites.</h2>
                        <p>
                            Depuis 2019, nous collaborons avec les plus belles entreprises africaines. Une chose ne change pas: la passion et l'énergie que notre equipe investit au quotidien pour atteindre vos objectifs de croissance.
                        </p>
                        <a href="https://wa.link/31hsbb" class="btn-contact-us">Contactez-nous ></a>
                        <div class="google-review">
                        <img src="images/Fichier 7.png" alt="Témoignage Samuel Grandin" data-video-src="videos/Underworld 3.mp4">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span>Google <strong>4.8 / 5</strong> sur 259 avis</span>
                        </div>
                    </div>
                    <div class="success-videos-col">
                        <div class="video-card">
                            <!-- Ajout de data-video-src pour la source de la vidéo -->
                            <img src="images/Fichier 7.png" alt="Témoignage Samuel Grandin" data-video-src="videos/Underworld 3.mp4">
                            <div class="video-play-icon"><i class="fas fa-play"></i></div>
                            
                        </div>
                        <div class="video-card">
                        <img src="images/Fichier 7.png" alt="Témoignage Samuel Grandin" data-video-src="videos/Underworld 3.mp4">
                        <div class="video-play-icon"><i class="fas fa-play"></i></div>
                            
                        </div>
                        <div class="video-card">
                        <img src="images/Fichier 7.png" alt="Témoignage Samuel Grandin" data-video-src="videos/Underworld 3.mp4">
                        <div class="video-play-icon"><i class="fas fa-play"></i></div>
                            
                    </div>

                    <div class="video-modal-overlay" id="videoModal">
    <div class="video-modal-content">
        <span class="close-modal">&times;</span>
        <video id="modalVideoPlayer" controls autoplay></video>
    </div>
</div>
                </div>
            </div>
        </section>

        <section class="about-us-hero">
            <div class="about-us-background">
                <img src="images/PhotoEns.jpg" onerror="this.onerror=null;this.src='https://placehold.co/1920x600/cccccc/333333?text=Team+Image';" alt="Notre équipe d'experts">
            </div>

            <div class="container">
                <div class="about-us-overlay-content">
                    <div class="stats-box">
                        <p class="stat-number">80+</p>
                        <p class="stat-description">EXPERTS MARKETING <br>PASSIONNÉS ET CERTIFIÉS</p>
                    </div>

                    <div class="bottom-left-stack">
                        <div class="video-preview-box">
                        <img src="images/Fichier 7.png" alt="Témoignage Samuel Grandin" data-video-src="videos/Underworld 3.mp4">
                        <div class="video-play-icon"><i class="fas fa-play"></i></div>
                     </div>
                     <div class="video-modal-overlay" id="videoModal">
    <div class="video-modal-content">
        <span class="close-modal">&times;</span>
        <video id="modalVideoPlayer" controls autoplay></video>
    </div>
</div>

                        <div id="about-text-box" class="about-text-box">
                            <h3>À propos</h3>
                            <p>
                                Nous formons votre département marketing externalisé. Composée de spécialistes chevronnés, notre équipe allie sa fine connaissance technique avec une forte dose d'humanité. Vous êtes entre de bonnes mains.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-digitad-section">
    <div class="container">
        <h2>Pourquoi Vision Pub ?</h2>

        <div class="why-digitad-grid">
            <div class="reason-block">
                <div class="image-wrapper">
                    <img src="./images/account.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=Un+seul+contact';" alt="Un seul point de contact">
                </div>
                <h3>Un seul et unique<br>point de contact</h3>
                <p>
                    En souscrivant à plusieurs services vous disposerez d'un point de contact unique et dédié. En plus d'expert spécialisé dans chaque domaine.
                </p>
            </div>

            <div class="reason-block">
                <div class="image-wrapper">
                    <img src="./images/edit.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=Sans+engagement';" alt="Aucun engagement exigé">
                </div>
                <h3>Aucun engagement<br>exigé</h3>
                <p>
                    Contrat ou pas, c'est votre choix! Vous pourrez toujours opter pour une formule avec ou sans engagement, pour un maximum de flexibilité.
                </p>
            </div>

            <div class="reason-block cache-sur-mobile">
                <div class="image-wrapper">
                    <img src="./images/graph.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=Ecosystème';" alt="Écosystème numérique">
                </div>
                <h3>Écosystème<br>numérique</h3>
                <p>
                    Vision pub, La Fusée, Frank et Osmose forment le collectif intégral, un écosystème unique couvrant 100% de vos besoins numériques.
                </p>
            </div>

            <div class="reason-block cache-sur-mobile">
                <div class="image-wrapper">
                    <img src="./images/search.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=IA';" alt="Propulsés par l'intelligence artificielle">
                </div>
                <h3>Propulsés par<br>l'intelligence artificielle</h3>
                <p>
                    Nous employons les meilleurs outils du marché et optimisons le travail de nos humains avec la puissance de l'IA pour vous délivrer encore plus de résultats.
                </p>
            </div>

            <div class="reason-block cache-sur-mobile">
                <div class="image-wrapper">
                    <img src="./images/workspace.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=Certifié';" alt="Experts certifiés">
                </div>
                <h3>Experts<br>certifiés</h3>
                <p>
                    Nos experts sont formés et certifiés par les leaders de l'industrie et restent toujours à la pointe de l'industrie du marketing web.
                </p>
            </div>

            <div class="reason-block cache-sur-mobile">
                <div class="image-wrapper">
                    <img src="./images/mindfulness.png" onerror="this.onerror=null;this.src='https://via.placeholder.com/100x100?text=Propriété';" alt="Propriété intellectuelle conservée">
                </div>
                <h3>Propriété intellectuelle<br>conservée</h3>
                <p>
                    Vous resterez propriétaires de l'ensemble des outils et travaux réalisés dans le cadre de notre collaboration. Aucune mauvaise surprise à l'horizon.
                </p>
            </div>
        </div>
        <button id="voirPlusBtn2" class="voir-plus-btn">Voir plus</button>
    </div>
</section>

 <section id="trust-section" class="trust-section">
    <div class="container">
    <h2>Les entreprises nous font confiance, <br>petites et grandes!</h2>

    <div class="logos-grid">
    <div class="logo-item">
        <img src="./images/de reve.png" alt="Nice Car Collection">
    </div>
    <div class="logo-item">
        <img src="./images/dolskinn.png" alt="Construction Bon-Air">
    </div>
    <div class="logo-item">
        <img src="./images/dreamss.png" alt="April Marine">
    </div>
    <div class="logo-item">
        <img src="./images/Hublots.png" alt="Code Bleu">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/LNFOOT.png" alt="Béton Surface">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/mad con.png" alt="Bellon">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/partner1.png" alt="Toiture Unix">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/partner2.png" alt="CHU Sainte-Justine">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/partner3.png" alt="Alpha Tango">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/partner4.png" alt="Brioche Dorée">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/partner5.png" alt="Functionalab">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/lary beauty.jpg" alt="Bixi">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/english center.jpg" alt="Cirque du Soleil">
    </div>
    <div class="logo-item cache-sur-mobile">
        <img src="./images/the glow pro.jpg" alt="Cascades">
    </div>
</div>
                    
<button id="voirPlusBtn3" class="voir-plus-btn">Voir plus</button>
</div>
</section>

        <section id="blog-section" class="blog-section">
            <div class="container">
                <div class="blog-header">
                    <div>
                        <h2>Notre blog</h2>
                        <p>
                            Plus de 300 articles accessibles et illustrés couvrant l'ensemble des thématiques du marketing web.
                        </p>
                    </div>
                    <a href="technologie.php" class="button-primary">Tous nos articles <i class="fas fa-chevron-right"></i></a>
                </div>

                <div class="blog-content">
                    <div class="blog-categories">
                        <!-- Les catégories sont rendues avec la classe 'active' si elles correspondent à $active_blog_category -->
                        <div class="category-item <?php echo ($active_blog_category == 'technologie') ? 'active' : ''; ?>" data-category="technologie">Technologie</div>
                        <div class="category-item <?php echo ($active_blog_category == 'marketing') ? 'active' : ''; ?>" data-category="marketing">Marketing</div>
                        <div class="category-item <?php echo ($active_blog_category == 'ia') ? 'active' : ''; ?>" data-category="ia">Intelligence artificielle</div>
                        <div class="category-item <?php echo ($active_blog_category == 'cyber') ? 'active' : ''; ?>" data-category="cyber">Cybersécurité</div>
                        <div class="category-item <?php echo ($active_blog_category == 'it') ? 'active' : ''; ?>" data-category="it">It</div>
                        <div class="category-item <?php echo ($active_blog_category == 'medias') ? 'active' : ''; ?>" data-category="medias">Medias</div>
                        <div class="category-item <?php echo ($active_blog_category == 'reseaux-sociaux') ? 'active' : ''; ?>" data-category="reseaux-sociaux">Reseaux-sociaux</div>
                    </div>

                    <div class="blog-articles-list">
                        <?php if (!empty($blog_articles)): ?>
                            <?php foreach ($blog_articles as $article): ?>
                                <div class="blog-article-card">
                                    <div class="article-image-wrapper">
                                        <?php
                                        // Le chemin de l'image est déjà préparé dans getBlogArticles
                                        $imagePath = htmlspecialchars($article['image_path']); 
                                        
                                        // Ce bloc PHP vérifie si l'image existe physiquement sur le serveur
                                        // ou si le chemin est une URL valide. Sinon, utilise un placeholder.
                                        // Notez que file_exists() ne fonctionne que pour les chemins locaux.
                                        if (empty($article['image_path']) || (!filter_var($imagePath, FILTER_VALIDATE_URL) && !file_exists($imagePath))) {
                                            $imagePath = 'https://via.placeholder.com/300x180?text=Image+Manquante'; 
                                        }
                                        ?>
                                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($article['titre']); ?>">
                                        
                                    </div>
                                    <div class="article-info">
                                        <span class="article-date"><?php echo strtoupper(date('j F Y', strtotime($article['date_publication']))); ?></span>
                                        <h3>
                                            <a href="article.php?id=<?php echo htmlspecialchars($article['id']); ?>">
                                                <?php echo htmlspecialchars($article['titre']); ?>
                                            </a>
                                        </h3>
                                        <p>
                                            <?php echo nl2br(htmlspecialchars(substr($article['contenu'], 0, 150) . '...')); ?>
                                        </p>
                                        <div class="article-meta">
                                            <a href="article.php?id=<?php echo htmlspecialchars($article['id']); ?>" class="read-more">Lire l'article </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="text-align: center; padding: 20px; width: 100%;">Aucun article disponible pour cette catégorie pour le moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

       <?php include 
       'footer.php'; ?>

        <div id="videoModal" class="video-modal-overlay">
            <div class="video-modal-content">
                <span class="close-modal">&times;</span>
                <video id="modalVideoPlayer" controls width="100%" height="auto"></video>
            </div>
        </div>


        <script src="js/accueil.js"></script>
        <script src="js/script1.js"></script>
        <script src="js/script2.js"></script>
        <script src="js/route.js"></script>
        <script src="js/route2.js"></script>
        <script src="js/voirplus.js"></script>

        
    </body>
</html>
