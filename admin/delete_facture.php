<?php
// Détails de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "publication"; // Assurez-vous que c'est le bon nom de votre BDD

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer le chemin du fichier PDF avant de supprimer l'enregistrement
    $sql_get_path = "SELECT pdf_path FROM receipts WHERE id = ?";
    $stmt_get_path = $conn->prepare($sql_get_path);
    $stmt_get_path->bind_param("i", $id);
    $stmt_get_path->execute();
    $result = $stmt_get_path->get_result();
    $pdf_path = '';
    if ($row = $result->fetch_assoc()) {
        $pdf_path = $row['pdf_path'];
    }
    $stmt_get_path->close();

    // Supprimer l'enregistrement de la base de données
    $sql_delete_db = "DELETE FROM receipts WHERE id = ?";
    $stmt_delete_db = $conn->prepare($sql_delete_db);
    $stmt_delete_db->bind_param("i", $id);

    if ($stmt_delete_db->execute()) {
        // Supprimer le fichier PDF du serveur si le chemin est valide
        if (!empty($pdf_path) && file_exists($pdf_path)) {
            unlink($pdf_path);
        }
        header("Location: list_factures.php?status=success_delete");
        exit();
    } else {
        echo "Erreur lors de la suppression de la facture : " . $stmt_delete_db->error;
    }
    $stmt_delete_db->close();
} else {
    echo "ID de facture non spécifié.";
}

$conn->close();
?>