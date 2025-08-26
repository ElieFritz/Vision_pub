<?php

session_start();
require_once 'database.php'; // Ensure this file correctly sets up the $mysqli connection

// --- 1. Security: Authentication and Authorization ---
// Check if the user is logged in. If not, redirect to login page.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Optional: Add role-based access control here if you have different user roles
// For example: if ($_SESSION['user_role'] !== 'admin') { header('Location: access_denied.php'); exit(); }

// --- 2. Initialize Variables for State and Messages ---
$message = ''; // To display success or error messages to the user
$message_type = ''; // 'success' or 'error' for CSS styling
$edit_mode = false; // Flag to indicate if we are in edit mode
$current_publicite = null; // Stores data of the publicite being edited
$filter_type = $_GET['filter'] ?? 'all'; // Default filter to 'all'

// Define upload directory for images
const UPLOAD_DIR = 'uploads/publicites/';

// --- 3. Handle Logout Request ---
if (isset($_GET['logout'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header('Location: login.php');
    exit();
}

// --- 4. Process POST Requests (Add, Update, Delete) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'add_publicite':
            $texte_publicite = trim($_POST['texte_publicite'] ?? '');
            $type_carousel = $_POST['type_carousel'] ?? 'horizontal';
            $image_path = '';

            // Validate required fields
            if (empty($type_carousel)) {
                $message = "Le type de carrousel est requis.";
                $message_type = 'error';
                break; // Stop processing this action
            }

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Ensure upload directory exists
                if (!is_dir(UPLOAD_DIR)) {
                    // Use error suppression (@) and check if mkdir was successful
                    if (!@mkdir(UPLOAD_DIR, 0777, true)) {
                        $message = "Erreur: Impossible de créer le répertoire d'upload. Vérifiez les permissions du dossier `uploads/`.";
                        $message_type = 'error';
                        break;
                    }
                }

                $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
                $image_path = UPLOAD_DIR . $image_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                    $message = "Erreur lors de l'upload de l'image. Vérifiez les permissions du dossier `" . UPLOAD_DIR . "`.";
                    $message_type = 'error';
                    $image_path = ''; // Reset path on failure
                }
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Handle specific upload errors other than no file selected
                $message = "Erreur lors de l'upload de l'image (code: " . $_FILES['image']['error'] . "). Veuillez réessayer.";
                $message_type = 'error';
            } else {
                // If no file was uploaded and it's an add operation, image is required.
                $message = "Veuillez sélectionner une image pour la nouvelle publicité.";
                $message_type = 'error';
            }

            // Proceed with database insertion only if image upload was successful or not strictly required (which it is here)
            if ($message_type !== 'error') { // Only proceed if no error occurred with image
                $stmt = $mysqli->prepare("INSERT INTO publicites (image_path, texte_publicite, type_carousel) VALUES (?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sss", $image_path, $texte_publicite, $type_carousel);
                    if ($stmt->execute()) {
                        $message = "Publicité ajoutée avec succès !";
                        $message_type = 'success';
                        // Clear form fields after successful addition (optional, handled by JS refresh)
                    } else {
                        $message = "Erreur lors de l'ajout en base de données: " . $stmt->error;
                        $message_type = 'error';
                    }
                    $stmt->close();
                } else {
                    $message = "Erreur de préparation de la requête d'ajout: " . $mysqli->error;
                    $message_type = 'error';
                }
            }
            break;

        case 'update_publicite':
            $id = $_POST['id'] ?? null;
            $texte_publicite = trim($_POST['texte_publicite'] ?? '');
            $type_carousel = $_POST['type_carousel'] ?? 'horizontal';
            $old_image_path = $_POST['old_image_path'] ?? '';

            // Validate ID and required fields
            if (!$id || empty($type_carousel)) {
                $message = "ID de publicité manquant ou type de carrousel non spécifié pour la modification.";
                $message_type = 'error';
                break;
            }

            $image_path = $old_image_path; // Default to old image path

            // Handle new image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                if (!is_dir(UPLOAD_DIR)) {
                    if (!@mkdir(UPLOAD_DIR, 0777, true)) {
                        $message = "Erreur: Impossible de créer le répertoire d'upload pour la nouvelle image. L'ancienne image est conservée.";
                        $message_type = 'error';
                        break;
                    }
                }
                $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
                $new_image_path = UPLOAD_DIR . $image_name;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $new_image_path)) {
                    // Successfully uploaded new image, set it as the current image_path
                    $image_path = $new_image_path;
                    // Delete old image if it exists and is different from the new one
                    if (!empty($old_image_path) && file_exists($old_image_path) && $old_image_path !== $image_path) {
                        unlink($old_image_path);
                    }
                } else {
                    $message = "Erreur lors de l'upload de la nouvelle image. L'ancienne image est conservée. Vérifiez les permissions.";
                    $message_type = 'error';
                    // $image_path remains $old_image_path in this case
                }
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Handle other upload errors without replacing the old image
                $message = "Erreur d'upload de la nouvelle image (code: " . $_FILES['image']['error'] . "). L'ancienne image est conservée.";
                $message_type = 'error';
            }

            // Update database
            $stmt = $mysqli->prepare("UPDATE publicites SET image_path = ?, texte_publicite = ?, type_carousel = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("sssi", $image_path, $texte_publicite, $type_carousel, $id);
                if ($stmt->execute()) {
                    $message = "Publicité modifiée avec succès !";
                    $message_type = 'success';
                } else {
                    $message = "Erreur lors de la modification en base de données: " . $stmt->error;
                    $message_type = 'error';
                }
                $stmt->close();
            } else {
                $message = "Erreur de préparation de la requête de modification: " . $mysqli->error;
                $message_type = 'error';
            }
            break;

        case 'delete_publicite':
            $id = $_POST['id'] ?? null;

            if (!$id) {
                $message = "ID de publicité manquant pour la suppression.";
                $message_type = 'error';
                break;
            }

            // Fetch image path before deleting the record
            $image_to_delete_path = '';
            $stmt_select_img = $mysqli->prepare("SELECT image_path FROM publicites WHERE id = ?");
            if ($stmt_select_img) {
                $stmt_select_img->bind_param("i", $id);
                $stmt_select_img->execute();
                $result_img = $stmt_select_img->get_result();
                if ($publicite_row = $result_img->fetch_assoc()) {
                    $image_to_delete_path = $publicite_row['image_path'];
                }
                $stmt_select_img->close();
            } else {
                error_log("Failed to prepare statement for fetching image path for deletion: " . $mysqli->error);
            }

            // Delete record from database
            $stmt = $mysqli->prepare("DELETE FROM publicites WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $message = "Publicité supprimée avec succès !";
                    $message_type = 'success';
                    // Delete image file from server if it exists and is not a placeholder/default
                    if (!empty($image_to_delete_path) && file_exists($image_to_delete_path)) {
                        unlink($image_to_delete_path);
                    }
                } else {
                    $message = "Erreur lors de la suppression de la publicité: " . $stmt->error;
                    $message_type = 'error';
                }
                $stmt->close();
            } else {
                $message = "Erreur de préparation de la requête de suppression: " . $mysqli->error;
                $message_type = 'error';
            }
            break;
    }
    // After any POST action, redirect to clear POST data and show message
    // This prevents form resubmission on refresh and allows message display
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $message_type;
    header('Location: publicite.php' . (!empty($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''));
    exit();
}

// --- 5. Display Messages after Redirect ---
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'] ?? '';
    unset($_SESSION['message']); // Clear message after displaying
    unset($_SESSION['message_type']);
}

// --- 6. Edit Mode Logic (if 'edit_id' is present in URL) ---
if (isset($_GET['edit_id'])) {
    $edit_id = filter_var($_GET['edit_id'], FILTER_VALIDATE_INT); // Sanitize input
    if ($edit_id) {
        $stmt = $mysqli->prepare("SELECT * FROM publicites WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $edit_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $current_publicite = $result->fetch_assoc();
            $stmt->close();

            if ($current_publicite) {
                $edit_mode = true;
            } else {
                $message = "Publicité non trouvée pour édition (ID: " . htmlspecialchars($edit_id) . ").";
                $message_type = 'error';
                // Clear edit_id from URL if not found, to revert to list view
                header('Location: publicite.php' . (!empty($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''));
                exit();
            }
        } else {
            $message = "Erreur de préparation pour l'édition: " . $mysqli->error;
            $message_type = 'error';
        }
    } else {
        $message = "ID d'édition invalide.";
        $message_type = 'error';
    }
}

// --- 7. Fetch Advertisements for Display with Filter ---
$publicites = [];
$sql = "SELECT id, image_path, texte_publicite, type_carousel, date_creation FROM publicites ";
$params = [];
$types = '';

if ($filter_type !== 'all') {
    $sql .= "WHERE type_carousel = ? ";
    $params[] = $filter_type;
    $types .= 's';
}
$sql .= "ORDER BY date_creation DESC";

$stmt = $mysqli->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $publicites[] = $row;
        }
        $result->close();
    } else {
        $message = "Erreur lors de la récupération des publicités: " . $mysqli->error;
        $message_type = 'error';
    }
    $stmt->close();
} else {
    $message = "Erreur de préparation de la requête de récupération des publicités: " . $mysqli->error;
    $message_type = 'error';
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Publicités</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="./admin/admin.css">
    <link rel="stylesheet" href="css/publicite.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="images/fichier 7.png" width="110" height="40" class="logo" alt="Logo Vision Pub">
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="./admin/dashboard_admin.php"><i class="fas fa-newspaper"></i><span>Actualités</span></a></li>
                    <li class="active"><a href="publicite.php"><i class="fas fa-store"></i><span>Publicités</span></a></li>
                    <li><a href="./admin/facturation.php"><i class="fas fa-file-alt"></i><span>Facturation</span></a></li>
                    <li><a href="./admin/list_factures.php"><i class="fas fa-list"></i><span>Liste Factures</span></a></li>
                    <li><a href="#"><i class="fas fa-chart-line"></i><span>Statistics</span></a></li>
                    <li><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <div class="search-bar">
                        </div>
                </div>

                <div class="header-center">
                    <button class="btn-filter" id="show-form-btn"><i class="fas fa-plus"></i> NOUVELLE PUBLICITÉ</button>
                    <button class="btn-primary" id="show-list-btn" style="display: none;"><i class="fas fa-list"></i> VOIR LES PUBLICITÉS</button>
                </div>

                <div class="header-right">
                    <nav class="header-nav">
                        <a href="#">Bienvenue, <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Utilisateur'); ?> !</a>
                        <a href="publicite.php?logout=true" class="icon-link" title="Déconnexion"><i class="fas fa-sign-out-alt"></i></a>
                    </nav>
                </div>
            </header>

            <?php if ($message): ?>
                <p class="message <?php echo htmlspecialchars($message_type); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <section class="form-section" id="form-section">
                <h2><?php echo $edit_mode ? 'Modifier la Publicité' : 'Ajouter une Nouvelle Publicité'; ?></h2>
                <form method="POST" action="publicite.php<?php echo (!empty($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''); ?>" enctype="multipart/form-data">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="action" value="update_publicite">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($current_publicite['id']); ?>">
                        <input type="hidden" name="old_image_path" value="<?php echo htmlspecialchars($current_publicite['image_path']); ?>">
                    <?php else: ?>
                        <input type="hidden" name="action" value="add_publicite">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="image">Image de la Publicité :</label>
                        <input type="file" id="image" name="image" accept="image/*" <?php echo !$edit_mode ? 'required' : ''; ?>>
                        <?php if ($edit_mode && !empty($current_publicite['image_path'])): ?>
                            <p style="margin-top: 10px;">
                                Image actuelle :
                                <?php if (file_exists($current_publicite['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($current_publicite['image_path']); ?>" alt="Image actuelle de la publicité" style="max-width: 150px; vertical-align: middle; border-radius: 5px;">
                                <?php else: ?>
                                    <span style="color: #c00;">(Image non trouvée sur le serveur. Veuillez en télécharger une nouvelle.)</span>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="texte_publicite">Texte de la Publicité (optionnel) :</label>
                        <textarea id="texte_publicite" name="texte_publicite" rows="4"><?php echo $edit_mode ? htmlspecialchars($current_publicite['texte_publicite']) : ''; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="type_carousel">Type de Carrousel :</label>
                        <select id="type_carousel" name="type_carousel" required>
                            <option value="horizontal" <?php echo ($edit_mode && $current_publicite['type_carousel'] === 'horizontal') ? 'selected' : ''; ?>>Horizontal</option>
                            <option value="vertical" <?php echo ($edit_mode && $current_publicite['type_carousel'] === 'vertical') ? 'selected' : ''; ?>>Vertical</option>
                        </select>
                    </div>
                    <div class="form-buttons">
                        <?php if ($edit_mode): ?>
                            <button type="submit" class="btn-primary"><i class="fas fa-sync-alt"></i> Mettre à jour la Publicité</button>
                            <a href="publicite.php<?php echo (!empty($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''); ?>" class="btn-secondary"><i class="fas fa-times-circle"></i> Annuler</a>
                        <?php else: ?>
                            <button type="submit" class="btn-primary"><i class="fas fa-plus-circle"></i> Ajouter la Publicité</button>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="client-list" id="list-section">
                <div class="client-list-header">
                    <h2>Liste des Publicités</h2>
                </div>

                <div class="filter-buttons">
                    <a href="publicite.php?filter=all" class="btn-filter <?php echo ($filter_type === 'all' ? 'active' : ''); ?>">Toutes les publicités</a>
                    <a href="publicite.php?filter=horizontal" class="btn-filter <?php echo ($filter_type === 'horizontal' ? 'active' : ''); ?>">Carrousel Horizontal</a>
                    <a href="publicite.php?filter=vertical" class="btn-filter <?php echo ($filter_type === 'vertical' ? 'active' : ''); ?>">Carrousel Vertical</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Texte de la Publicité</th>
                            <th>Type de Carrousel</th>
                            <th>Date d'ajout</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($publicites) > 0): ?>
                            <?php foreach ($publicites as $publicite): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo !empty($publicite['image_path']) && file_exists($publicite['image_path']) ? htmlspecialchars($publicite['image_path']) : 'https://via.placeholder.com/80x80?text=No+Img'; ?>" alt="Image Publicité" class="publicite-image">
                                    </td>
                                    <td><?php echo htmlspecialchars($publicite['texte_publicite']); ?></td>
                                    <td><?php echo ucfirst(htmlspecialchars($publicite['type_carousel'])); ?></td>
                                    <td><?php echo date('d M Y H:i', strtotime($publicite['date_creation'])); ?></td>
                                    <td class="actions-column">
                                        <a href="publicite.php?edit_id=<?php echo htmlspecialchars($publicite['id']); ?>&filter=<?php echo htmlspecialchars($filter_type); ?>" class="action-btn edit-btn" title="Modifier"><i class="fas fa-pencil-alt"></i></a>
                                        <form method="POST" action="publicite.php<?php echo (!empty($_GET['filter']) ? '?filter=' . urlencode($_GET['filter']) : ''); ?>" style="display: inline-block;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publicité ? Cette action est irréversible.');">
                                            <input type="hidden" name="action" value="delete_publicite">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($publicite['id']); ?>">
                                            <button type="submit" class="action-btn delete-btn" title="Supprimer"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">Aucune publicité trouvée pour ce filtre.</td>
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

            // PHP variables passed to JavaScript
            const isEditMode = <?php echo $edit_mode ? 'true' : 'false'; ?>;
            const messageType = "<?php echo addslashes($message_type); ?>"; // 'success' or 'error'
            const isPostRequest = <?php echo $_SERVER['REQUEST_METHOD'] === 'POST' ? 'true' : 'false'; ?>;

            /**
             * Updates the visibility of the form and list sections and button states.
             * @param {boolean} showForm - True to show the form, false to show the list.
             * @param {boolean} isInitialLoad - True if called on initial page load (to handle POST redirects).
             */
            function updateSectionVisibility(showForm, isInitialLoad = false) {
                if (showForm) {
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

                // If it's an initial load after a POST request, and there was a success message,
                // ensure we are in list view, and if there's an error, stay on the form.
                if (isInitialLoad && isPostRequest) {
                    if (messageType === 'success') {
                        updateSectionVisibility(false); // Go to list view on success
                    } else if (messageType === 'error') {
                        updateSectionVisibility(true); // Stay on form view on error
                    }
                }
            }

            // Initial state based on PHP variables
            if (isEditMode || (isPostRequest && messageType === 'error')) {
                updateSectionVisibility(true, true); // Show form if in edit mode or POST error
            } else {
                updateSectionVisibility(false, true); // Show list by default or on POST success
            }

            // Event listener for "NOUVELLE PUBLICITÉ" button
            showFormBtn.addEventListener('click', function() {
                updateSectionVisibility(true);
                // Reset form fields when opening for a new advertisement
                const form = formSection.querySelector('form');
                form.reset();
                form.querySelector('input[name="action"]').value = 'add_publicite';

                // Remove hidden input fields that are only for update mode
                const idInput = form.querySelector('input[name="id"]');
                if (idInput) idInput.remove();
                const oldImagePathInput = form.querySelector('input[name="old_image_path"]');
                if (oldImagePathInput) oldImagePathInput.remove();

                // Update form title and ensure image input is required for new entries
                form.querySelector('h2').textContent = 'Ajouter une Nouvelle Publicité';
                const currentImageP = form.querySelector('p:has(img)'); // Selects <p> that contains an <img>
                if (currentImageP) currentImageP.remove(); // Remove current image preview

                const imageInput = form.querySelector('#image');
                if (imageInput) imageInput.required = true;
            });

            // Event listener for "VOIR LES PUBLICITÉS" button
            showListBtn.addEventListener('click', function() {
                // Redirect to the same page, preserving the filter, to ensure a clean list view
                // and clear any form data/messages.
                window.location.href = 'publicite.php?filter=<?php echo htmlspecialchars($filter_type); ?>';
            });
        });
    </script>
</body>
</html>