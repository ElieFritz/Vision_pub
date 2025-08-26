<?php

session_start();
require_once __DIR__ . '/../database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$types = ['technologie', 'marketing', 'ia', 'cyber', 'it', 'medias', 'reseaux-sociaux'];
$message = '';
$edit_mode = false;
$current_article = null;

$upload_dir_physical = __DIR__ . '/../uploads/';
$upload_dir_public = 'uploads/';

if (!is_dir($upload_dir_physical)) {
    if (!mkdir($upload_dir_physical, 0755, true)) {
        error_log("Erreur: Impossible de créer le répertoire d'upload à " . $upload_dir_physical);
        $message = "Erreur interne du serveur: impossible de préparer le dossier d'upload.";
    }
}

function deleteImageFile($imagePathFromDb, $basePhysicalPath) {
    if (!empty($imagePathFromDb) && strpos($imagePathFromDb, $GLOBALS['upload_dir_public']) === 0) {
        $filename = substr($imagePathFromDb, strlen($GLOBALS['upload_dir_public']));
        $fullPhysicalPath = $basePhysicalPath . $filename;

        if (file_exists($fullPhysicalPath) && is_file($fullPhysicalPath)) {
            if (!unlink($fullPhysicalPath)) {
                error_log("Erreur: Impossible de supprimer le fichier image: " . $fullPhysicalPath);
                return false;
            }
        }
    }
    return true;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_article':
                $titre = trim($_POST['titre'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');
                $type = $_POST['type'] ?? '';
                $tags_input = trim($_POST['tags'] ?? '');
                $article_link = trim($_POST['article_link'] ?? ''); // NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE
                $image_path_for_db = '';

                if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                    $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
                    $full_physical_path = $upload_dir_physical . $image_name;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $full_physical_path)) {
                        $image_path_for_db = $upload_dir_public . $image_name;
                    } else {
                        $message = "Erreur lors de l'upload de l'image.";
                    }
                }

                if (!empty($titre) && !empty($contenu) && in_array($type, $types)) {
                    if (empty($message)) {
                        // NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE
                        $stmt = $mysqli->prepare("INSERT INTO actualites (titre, contenu, type, image_path, tags, article_link) VALUES (?, ?, ?, ?, ?, ?)");
                        if ($stmt) {
                            $stmt->bind_param("ssssss", $titre, $contenu, $type, $image_path_for_db, $tags_input, $article_link); // Ajout de 's' pour article_link
                            if ($stmt->execute()) {
                                $message = "Actualité ajoutée avec succès !";
                                $titre = $contenu = $type = $tags_input = $image_path_for_db = $article_link = ''; // Réinitialisation
                            } else {
                                $message = "Erreur lors de l'ajout de l'actualité: " . $stmt->error;
                                deleteImageFile($image_path_for_db, $upload_dir_physical);
                            }
                            $stmt->close();
                        } else {
                            $message = "Erreur de préparation de la requête d'ajout: " . $mysqli->error;
                            deleteImageFile($image_path_for_db, $upload_dir_physical);
                        }
                    }
                } else {
                    $message = "Veuillez remplir tous les champs obligatoires pour l'ajout.";
                }
                break;

            case 'update_article':
                $id = $_POST['id'] ?? null;
                $titre = trim($_POST['titre'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');
                $type = $_POST['type'] ?? '';
                $tags_input = trim($_POST['tags'] ?? '');
                $article_link = trim($_POST['article_link'] ?? ''); // NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE
                $old_image_path_from_db = $_POST['old_image_path'] ?? '';

                $image_path_for_db = $old_image_path_from_db;

                if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                    $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
                    $full_physical_path = $upload_dir_physical . $image_name;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $full_physical_path)) {
                        $image_path_for_db = $upload_dir_public . $image_name;
                        if (!empty($old_image_path_from_db) && $old_image_path_from_db !== $image_path_for_db) {
                            deleteImageFile($old_image_path_from_db, $upload_dir_physical);
                        }
                    } else {
                        $message = "Erreur lors de l'upload de la nouvelle image. L'ancienne image est conservée.";
                        $image_path_for_db = $old_image_path_from_db;
                    }
                }

                if ($id && !empty($titre) && !empty($contenu) && in_array($type, $types)) {
                    if (empty($message) || strpos($message, 'Erreur lors de l\'upload') !== false) {
                        // NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE
                        $stmt = $mysqli->prepare("UPDATE actualites SET titre = ?, contenu = ?, type = ?, image_path = ?, tags = ?, article_link = ? WHERE id = ?");
                        if ($stmt) {
                            $stmt->bind_param("ssssssi", $titre, $contenu, $type, $image_path_for_db, $tags_input, $article_link, $id); // Ajout de 's' pour article_link
                            if ($stmt->execute()) {
                                $message = "Actualité modifiée avec succès !";
                                $edit_mode = false;
                                $current_article = null;
                            } else {
                                $message = "Erreur lors de la modification de l'actualité: " . $stmt->error;
                                if ($image_path_for_db !== $old_image_path_from_db) {
                                    deleteImageFile($image_path_for_db, $upload_dir_physical);
                                }
                            }
                            $stmt->close();
                        } else {
                            $message = "Erreur de préparation de la requête de modification: " . $mysqli->error;
                            if ($image_path_for_db !== $old_image_path_from_db) {
                                deleteImageFile($image_path_for_db, $upload_dir_physical);
                            }
                        }
                    }
                } else {
                    $message = "Veuillez remplir tous les champs obligatoires pour la modification.";
                }
                break;

            case 'delete_article':
                $id = $_POST['id'] ?? null;
                if ($id) {
                    $stmt_select_img = $mysqli->prepare("SELECT image_path FROM actualites WHERE id = ?");
                    if ($stmt_select_img) {
                        $stmt_select_img->bind_param("i", $id);
                        $stmt_select_img->execute();
                        $result_img = $stmt_select_img->get_result();
                        $article_to_delete = $result_img->fetch_assoc();
                        $stmt_select_img->close();
                    } else {
                        $message = "Erreur de préparation pour récupérer l'image à supprimer: " . $mysqli->error;
                    }

                    $stmt = $mysqli->prepare("DELETE FROM actualites WHERE id = ?");
                    if ($stmt) {
                        $stmt->bind_param("i", $id);
                        if ($stmt->execute()) {
                            $message = "Actualité supprimée avec succès !";
                            if ($article_to_delete && !empty($article_to_delete['image_path'])) {
                                deleteImageFile($article_to_delete['image_path'], $upload_dir_physical);
                            }
                        } else {
                            $message = "Erreur lors de la suppression de l'actualité: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $message = "Erreur de préparation de la requête de suppression: " . $mysqli->error;
                    }
                } else {
                    $message = "ID d'actualité non fourni pour la suppression.";
                }
                break;
        }
    }
}

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    // NOUVELLE FONCTIONNALITÉ : Sélectionner article_link pour l'édition
    $stmt = $mysqli->prepare("SELECT id, titre, contenu, type, image_path, tags, article_link FROM actualites WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $current_article = $result->fetch_assoc();
        $stmt->close();

        if ($current_article) {
            $edit_mode = true;
        } else {
            $message = "Actualité non trouvée pour édition.";
        }
    } else {
        $message = "Erreur de préparation pour l'édition: " . $mysqli->error;
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}

$articles = [];
$filter_type = $_GET['filter_type'] ?? 'all';
$search_query = $_GET['search_query'] ?? '';

// NOUVELLE FONCTIONNALITÉ : Sélectionner article_link pour l'affichage
$sql = "SELECT id, titre, contenu, type, image_path, tags, date_publication, article_link FROM actualites";
$params = [];
$types_bind = "";
$where_clauses = [];

if ($filter_type !== 'all') {
    $where_clauses[] = "type = ?";
    $params[] = $filter_type;
    $types_bind .= "s";
}

if (!empty($search_query)) {
    $where_clauses[] = "titre LIKE ?";
    $params[] = '%' . $search_query . '%';
    $types_bind .= "s";
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql .= " ORDER BY date_publication DESC";

$result = null;
if (!empty($params)) {
    $stmt = $mysqli->prepare($sql);
    if ($stmt) {
        $stmt->bind_param($types_bind, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        if (empty($message)) {
            $message = "Erreur de préparation de la requête de récupération: " . $mysqli->error;
        }
    }
} else {
    $result = $mysqli->query($sql);
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
    if (is_a($result, 'mysqli_result')) {
        $result->close();
    }
} else {
    if (empty($message)) {
        $message = "Erreur lors de la récupération des actualités: " . $mysqli->error;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Actualités</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 20px;
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        /* Styles pour les messages */
        .message {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            opacity: 0; /* Caché par défaut */
            animation: fadeInOut 5s forwards; /* Animation d'apparition et disparition */
        }
        .message.error {
            background-color: #fdd;
            color: #d8000c;
            border: 1px solid #d8000c;
        }
        .message:not(.error) { /* Pour les messages de succès */
            background-color: #dff0d8;
            color: #4CAF50;
            border: 1px solid #d6e9c6;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(-10px); }
            10% { opacity: 1; transform: translateY(0); }
            90% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-10px); }
        }

        /* NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE - Styles pour le bouton de tags */
        .tag-button {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f0f0f0;
            color: #333;
            text-decoration: none;
            font-size: 0.8em;
            transition: background-color 0.3s ease;
        }
        .tag-button:hover {
            background-color: #e0e0e0;
            color: #000;
        }
        /* Si l'article n'a pas de lien, juste afficher le texte */
        .no-link-tag {
            font-size: 0.8em;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
              <img src="../images/fichier 7.png" width="110" height="40" class="logo" alt="Logo">
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="dashboard_admin.php"><i class="fas fa-newspaper"></i><span>Actualités</span></a></li>
                    <li><a href="../publicite.php"><i class="fas fa-store"></i><span>Publicités</span></a></li>
                    <li><a href="facturation.php"><i class="fas fa-file-alt"></i><span>Facturation</span></a></li>
                    <li><a href="list_factures.php"><i class="fas fa-list"></i><span>Liste Factures</span></a></li>
                    <li><a href="#"><i class="fas fa-chart-line"></i><span>Statistics</span></a></li>
                    <li><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <div class="search-bar">
                        <form method="GET" action="dashboard_admin.php" id="search-form">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Rechercher Actualité par titre..." name="search_query" id="article-search" value="<?php echo htmlspecialchars($search_query); ?>">
                            <input type="hidden" name="filter_type" value="<?php echo htmlspecialchars($filter_type); ?>">
                        </form>
                    </div>
                </div>

                <div class="header-center">
                    <button class="btn-filter" id="show-form-btn"><i class="fas fa-plus"></i> NOUVELLE ACTUALITÉ</button>
                    <button class="btn-primary" id="show-list-btn" style="display: none;"><i class="fas fa-list"></i> VOIR LES ACTUALITÉS</button>
                </div>

                <div class="header-right">
                    <nav class="header-nav">
                        <a href="#">Bienvenue, <?php echo htmlspecialchars($_SESSION['user_email']); ?> !</a>
                        <a href="dashboard_admin.php?logout=true" class="icon-link" title="Déconnexion"><i class="fas fa-sign-out-alt"></i></a>
                    </nav>
                </div>
            </header>

            <?php if ($message): ?>
                <p class="message <?php echo strpos($message, 'succès') !== false ? '' : 'error'; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <section class="form-section" id="form-section" style="<?php echo $edit_mode || (isset($_POST['action']) && (strpos($message, 'succès') === false || empty($message))) ? 'display: block;' : 'display: none;'; ?>">
                <h2><?php echo $edit_mode ? 'Modifier l\'Actualité' : 'Ajouter une Nouvelle Actualité'; ?></h2>
                <form method="POST" action="dashboard_admin.php" enctype="multipart/form-data">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="action" value="update_article">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($current_article['id']); ?>">
                        <input type="hidden" name="old_image_path" value="<?php echo htmlspecialchars($current_article['image_path']); ?>">
                    <?php else: ?>
                        <input type="hidden" name="action" value="add_article">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="titre">Titre :</label>
                        <input type="text" id="titre" name="titre" value="<?php echo $edit_mode ? htmlspecialchars($current_article['titre']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="contenu">Contenu :</label>
                        <textarea id="contenu" name="contenu" required><?php echo $edit_mode ? htmlspecialchars($current_article['contenu']) : ''; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="type">Type d'Actualité :</label>
                        <select id="type" name="type" required>
                            <option value="">Sélectionner un type</option>
                            <?php foreach ($types as $type_option): ?>
                                <option value="<?php echo $type_option; ?>" <?php echo ($edit_mode && $current_article['type'] === $type_option) ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($type_option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image">Image d'illustration :</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <?php if ($edit_mode && !empty($current_article['image_path'])): ?>
                            <p style="margin-top: 10px;">Image actuelle : <img src="<?php echo htmlspecialchars($current_article['image_path']); ?>" alt="Image actuelle" style="max-width: 150px; vertical-align: middle;"></p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="tags">Tags (séparés par des virgules, ex: RÉSEAUX SOCIAUX, FACEBOOK) :</label>
                        <input type="text" id="tags" name="tags" value="<?php echo $edit_mode ? htmlspecialchars($current_article['tags']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="article_link">Lien de l'article (URL complète) :</label>
                        <input type="url" id="article_link" name="article_link" value="<?php echo $edit_mode ? htmlspecialchars($current_article['article_link']) : ''; ?>" placeholder="Ex: https://votresite.com/article-titre">
                    </div>
                    <div class="form-buttons">
                        <?php if ($edit_mode): ?>
                            <button type="submit" class="btn-primary">Mettre à jour l'Actualité</button>
                            <a href="dashboard_admin.php" class="btn-filter">Annuler</a>
                        <?php else: ?>
                            <button type="submit" class="btn-primary">Ajouter l'Actualité</button>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="client-list" id="list-section" style="<?php echo $edit_mode || (isset($_POST['action']) && (strpos($message, 'succès') === false || empty($message))) ? 'display: none;' : 'display: block;'; ?>">
                <div class="client-list-header">
                    <h2>Liste des Actualités</h2>
                    <form method="GET" action="dashboard_admin.php" style="display: inline-flex; align-items: center; margin-left: auto;">
                        <label for="filter_type" style="margin-right: 10px; color: var(--text-color-light); font-weight: 500;">Filtrer par type :</label>
                        <select id="filter_type" name="filter_type" class="filter-select" onchange="this.form.submit()">
                            <option value="all" <?php echo ($filter_type === 'all') ? 'selected' : ''; ?>>Toutes</option>
                            <?php foreach ($types as $type_option): ?>
                                <option value="<?php echo $type_option; ?>" <?php echo ($filter_type === $type_option) ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($type_option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="search_query" value="<?php echo htmlspecialchars($search_query); ?>">
                    </form>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th><b>Titre de l'Actualité</b></th>
                            <th><b>Type</b></th>
                            <th><b>Tags</b></th>
                            <th><b>Date de Publication</b></th>
                            <th><b>Actions</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($articles) > 0): ?>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo !empty($article['image_path']) ? htmlspecialchars($article['image_path']) : 'https://via.placeholder.com/35x35?text=No+Img'; ?>" alt="Image" class="client-logo">
                                        <?php echo htmlspecialchars($article['titre']); ?>
                                    </td>
                                    <td><?php echo ucfirst(htmlspecialchars($article['type'])); ?></td>
                                    <td>
                                        <?php // NOUVELLE FONCTIONNALITÉ : LIEN D'ARTICLE sur le bouton des tags ?>
                                        <?php if (!empty($article['article_link'])): ?>
                                            <a href="<?php echo htmlspecialchars($article['article_link']); ?>" target="_blank" class="tag-button" title="Lire l'article">
                                                <?php echo htmlspecialchars($article['tags']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="no-link-tag"><?php echo htmlspecialchars($article['tags']); ?></span>
                                        <?php endif; ?>
                                        </td>
                                    <td><?php echo date('d M Y H:i', strtotime($article['date_publication'])); ?></td>
                                    <td>
                                        <a href="dashboard_admin.php?edit_id=<?php echo $article['id']; ?>" class="action-btn" title="Modifier"><i class="fas fa-pencil-alt"></i></a>
                                        <form method="POST" action="dashboard_admin.php" style="display: inline-block;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?');">
                                            <input type="hidden" name="action" value="delete_article">
                                            <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                                            <button type="submit" class="action-btn" title="Supprimer"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">Aucune actualité trouvée.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formSection = document.getElementById('form-section');
            const listSection = document.getElementById('list-section');
            const showFormBtn = document.getElementById('show-form-btn');
            const showListBtn = document.getElementById('show-list-btn');
            const articleSearchInput = document.getElementById('article-search');
            const filterTypeSelect = document.getElementById('filter_type');

            const isEditMode = <?php echo $edit_mode ? 'true' : 'false'; ?>;
            const message = "<?php echo addslashes($message); ?>";
            const isPostRequest = <?php echo $_SERVER['REQUEST_METHOD'] === 'POST' ? 'true' : 'false'; ?>;
            const hasError = message && !message.includes('succès');

            if (isEditMode || (isPostRequest && hasError)) {
                formSection.style.display = 'block';
                listSection.style.display = 'none';
                showListBtn.style.display = 'inline-flex';
                showFormBtn.style.display = 'none';
            } else {
                formSection.style.display = 'none';
                listSection.style.display = 'block';
                showListBtn.style.display = 'none';
                showFormBtn.style.display = 'inline-flex';
            }

            showFormBtn.addEventListener('click', function() {
                formSection.style.display = 'block';
                listSection.style.display = 'none';
                showListBtn.style.display = 'inline-flex';
                showFormBtn.style.display = 'none';
            });

            showListBtn.addEventListener('click', function() {
                formSection.style.display = 'none';
                listSection.style.display = 'block';
                showListBtn.style.display = 'none';
                showFormBtn.style.display = 'inline-flex';
            });

            if (articleSearchInput) {
                articleSearchInput.addEventListener('keypress', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        document.getElementById('search-form').submit();
                    }
                });
            }

            if (filterTypeSelect) {
                filterTypeSelect.addEventListener('change', function() {
                    const currentSearchQuery = articleSearchInput.value;
                    const form = this.form;

                    let searchQueryHiddenInput = form.querySelector('input[name="search_query"]');
                    if (!searchQueryHiddenInput) {
                        searchQueryHiddenInput = document.createElement('input');
                        searchQueryHiddenInput.type = 'hidden';
                        searchQueryHiddenInput.name = 'search_query';
                        form.appendChild(searchQueryHiddenInput);
                    }
                    searchQueryHiddenInput.value = currentSearchQuery;

                    form.submit();
                });
            }
        });
    </script>
</body>
</html>