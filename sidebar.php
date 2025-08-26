<?php


$articles_a_lire_aussi = [];
// Récupérer 3 articles aléatoires pour la section "À lire aussi"
$stmt_rand = $mysqli->prepare("SELECT * FROM actualites ORDER BY RAND() LIMIT 3");
$stmt_rand->execute();
$result_rand = $stmt_rand->get_result();
if ($result_rand) {
    while ($row_rand = $result_rand->fetch_assoc()) {
        $articles_a_lire_aussi[] = $row_rand;
    }
    $result_rand->close();
}
$stmt_rand->close();
?>

<aside class="sidebar">
    <div class="podcast-section">
        <h3>Écoutez notre podcast <br>Culture Numérique</h3>
        <div class="podcast-player-card">
            <div class="podcast-header">
                <img src="https://via.placeholder.com/60x60/d82b79/ffffff?text=Podcast" alt="Podcast Cover" class="podcast-cover">
                <div class="podcast-info">
                    <span class="podcast-title">Culture Numérique</span>
                    <span class="podcast-episode-title">Apple se réinvente, Amazon mise sur les robots et Google fait plonger le...</span>
                </div>
            </div>
            <div class="podcast-controls">
                <div class="podcast-play-button">
                    <i class="fas fa-play"></i>
                </div>
                <div class="podcast-progress">
                    <span class="podcast-date">13 juin 2025</span>
                    <span class="podcast-duration">8 min</span>
                    <a href="#" class="podcast-listen-later">Écouter plus tard</a>
                </div>
            </div>
            <p class="podcast-terms">Conditions d'utilisation</p>
            <div class="podcast-sharing">
                <i class="fas fa-share-alt"></i>
                <i class="fas fa-plus"></i>
                <span class="podcast-platform">Acast</span>
            </div>
        </div>
    </div>

    <div class="a-lire-aussi-section">
        <h3>À lire aussi</h3>
        <?php if (count($articles_a_lire_aussi) > 0): ?>
            <?php foreach ($articles_a_lire_aussi as $article_alt): ?>
                <div class="mini-article-card">
                    <img src="<?php echo !empty($article_alt['image_path']) && file_exists($article_alt['image_path']) ? htmlspecialchars($article_alt['image_path']) : 'https://via.placeholder.com/100x70/cccccc/ffffff?text=Image'; ?>" alt="Image de l'article" class="mini-article-image">
                    <div class="mini-article-content">
                        <h4><?php echo htmlspecialchars($article_alt['titre']); ?></h4>
                        <a href="#" class="read-more-link">LIRE L'ARTICLE</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun autre article à lire pour le moment.</p>
        <?php endif; ?>
    </div>
</aside>