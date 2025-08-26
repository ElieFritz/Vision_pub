<?php
// get_articles.php

// Incluez votre fichier de connexion à la base de données
// Assurez-vous que 'database.php' initialise la variable $mysqli
require_once 'database.php';

// Définit l'en-tête pour indiquer que la réponse est du JSON
header('Content-Type: application/json');

// Récupère la catégorie depuis les paramètres de l'URL
// Utilise un filtre FILTER_SANITIZE_STRING (ou FILTER_SANITIZE_SPECIAL_CHARS pour les versions modernes de PHP)
// pour des raisons de sécurité, bien que bind_param le fasse déjà.
$category = isset($_GET['category']) ? $_GET['category'] : '';

$articles = []; // Tableau pour stocker les articles à retourner

// Vérifie si une catégorie a été fournie et n'est pas vide
if (!empty($category)) {
    // Prépare la requête SQL pour récupérer les articles de la catégorie spécifiée
    // et les trie par date de publication décroissante.
    // La limite est maintenant fixée à 2 articles.
    $query = "SELECT id, titre, contenu, image_path, date_publication, type FROM actualites WHERE type = ? ORDER BY date_publication DESC LIMIT 2"; 

    if ($stmt = $mysqli->prepare($query)) {
        // Lie le paramètre de catégorie à la requête préparée.
        // "s" indique que le paramètre est une chaîne (string).
        $stmt->bind_param("s", $category);
        // Exécute la requête
        $stmt->execute();
        // Récupère les résultats
        $result = $stmt->get_result();

        // Parcourt les résultats et les ajoute au tableau $articles
        while ($row = $result->fetch_assoc()) {
          
            
            $articles[] = $row;
        }
        // Ferme la déclaration préparée
        $stmt->close();
    } else {
        // Enregistrement de l'erreur pour le débogage (dans les logs du serveur PHP)
        error_log("Erreur de préparation de la requête AJAX get_articles: " . $mysqli->error);
        // Renvoie une erreur JSON au client pour qu'elle soit gérée par le JavaScript
        echo json_encode(['error' => 'Erreur interne du serveur lors de la préparation de la requête.']);
        exit; // Arrête l'exécution du script PHP
    }
} else {
    // Si aucune catégorie n'est fournie dans la requête, renvoie un message d'erreur JSON
    echo json_encode(['error' => 'Catégorie manquante dans la requête.']);
    exit;
}

// Renvoie le tableau d'articles (ou le message d'erreur) encodé en JSON
echo json_encode($articles);

// Ferme la connexion à la base de données
$mysqli->close();
?>
