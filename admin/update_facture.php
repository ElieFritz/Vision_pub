
<?php
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Détails de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "publication"; // Assurez-vous que c'est le bon nom de votre BDD

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $recu_de = htmlspecialchars($_POST['recu'] ?? '');
    $somme = htmlspecialchars($_POST['somme'] ?? '');
    $pour_options = $_POST['pourRadio'] ?? [];
    $mode_paiement_options = $_POST['paiementRadio'] ?? [];
    $autre_reglements = htmlspecialchars($_POST['autre'] ?? '');
    $avance = htmlspecialchars($_POST['avance'] ?? '');
    $reste_a_payer = htmlspecialchars($_POST['reste'] ?? '');
    $date = htmlspecialchars($_POST['date'] ?? '');

    $pour_text = implode(', ', $pour_options);
    $mode_paiement_text = implode(', ', $mode_paiement_options);

    if ($id) {
        // Récupérer le chemin du PDF existant pour le supprimer après la mise à jour
        $sql_get_path = "SELECT pdf_path FROM receipts WHERE id = ?";
        $stmt_get_path = $conn->prepare($sql_get_path);
        $stmt_get_path->bind_param("i", $id);
        $stmt_get_path->execute();
        $result_path = $stmt_get_path->get_result();
        $old_pdf_path = '';
        if ($row_path = $result_path->fetch_assoc()) {
            $old_pdf_path = $row_path['pdf_path'];
        }
        $stmt_get_path->close();

        // Mettre à jour les données dans la base de données
        $sql = "UPDATE receipts SET recu_de=?, somme=?, pour=?, mode_paiement=?, autre_reglements=?, avance=?, reste_a_payer=?, date_facture=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $recu_de, $somme, $pour_text, $mode_paiement_text, $autre_reglements, $avance, $reste_a_payer, $date, $id);

        if ($stmt->execute()) {
            // Regénérer le PDF avec les nouvelles données
            $filename = "recu_versement_" . $id . "_" . date('Ymd_His') . ".pdf";
            $filepath = 'receipts/' . $filename;

            // Supprimer l'ancien PDF s'il existe
            if (file_exists($old_pdf_path) && $old_pdf_path != $filepath) {
                unlink($old_pdf_path);
            }

            // Contenu HTML du PDF (similaire à generate_pdf.php)
            $html = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Reçu de Versement</title>
                <style>
                    body { font-family: \'Segoe UI\', sans-serif; padding: 0; margin: 0; }
                    form { max-width: 700px; background-color: #ffff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.414); margin: 20px auto; }
                    form p { text-align: center; margin-bottom: 5px; line-height: 1.2; }
                    .header-info { font-size: 10px; }
                    .receipt-title { font-size: 16px; font-weight: bold; margin-top: 15px; margin-bottom: 15px; }
                    .form-field { margin-bottom: 10px; }
                    .form-field label { font-weight: bold; display: block; margin-bottom: 5px; }
                    img { display: block; margin: 0 auto 10px auto; }
                    hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
                    .note-text { font-size: 12px; font-weight: bold; margin-top: 20px; text-align: center; }
                    .location-text { font-size: 12px; font-weight: bold; margin-top: 10px; text-align: center; }
                    .data-display { border-bottom: 1px dotted #000; padding-bottom: 2px; margin-bottom: 10px; display: block; }
                    footer { background-color: #016ae5; width: 100%; height:20px; }
                </style>
            </head>
            <body>
                <div style="text-align: center;">
                    <img src="data:image/png;base64,' . base64_encode(file_get_contents('images/Fichier 7.png')) . '" alt="" width="180px" height="70px"><br>
                    <p class="header-info">RCCM:PC/DLN/2023/A/16B</p>
                    <p class="header-info"><b>Tel: + 237 656 476 235/ +237 691756934 Email: contact@agencevisionpub.com</b></p>
                    <p class="header-info">ARRETE/ORDER N°177 MINEFOP/SG/DFOP/SDGSF/SACD du/or 23 juin 2017</p>
                    <p class="receipt-title"><b>RECU DE VERSEMENT/REMITTANCE RECEIPT</b></p>
                </div>
                <div class="form-field">
                    <label>Reçu de :</label>
                    <span class="data-display">' . $recu_de . '</span>
                </div>
                <div class="form-field">
                    <label>La somme de :</label>
                    <span class="data-display">' . $somme . '</span>
                </div>
                <div class="checkbox-group">
                    <label>Pour/For :</label>
                    <span class="data-display">' . (!empty($pour_text) ? $pour_text : 'Non spécifié') . '</span>
                </div>
                <div class="checkbox-group">
                    <label>Mode de paiement :</label>
                    <span class="data-display">' . (!empty($mode_paiement_text) ? $mode_paiement_text : 'Non spécifié') . '</span>
                </div>
                <div class="form-field">
                    <label>Autres règlements : </label>
                    <span class="data-display">' . $autre_reglements . '</span>
                </div>
                <div class="form-field">
                    <label>Avance :</label>
                    <span class="data-display">' . $avance . '</span>
                </div>
                <div class="form-field">
                    <label>Reste à payer :</label>
                    <span class="data-display">' . $reste_a_payer . '</span>
                </div>
                <div class="form-field">
                    <label>Cachet et signature :</label>
                    <img src="data:image/png;base64,' . base64_encode(file_get_contents('images/photo.jpg')) . '" alt="" width="200px" height="190px" style="margin-top: 10px;">
                </div>
                <div class="form-field">
                    <label>Le :</label>
                    <span class="data-display">' . $date . '</span>
                </div>
                <p class="note-text"><b>NB:</b> Les frais versés ne sont pas remboursables</p>
                <hr>
                <p class="location-text"><b>Localisation: Douala (PK8 en face Eva hotel) ..... Yaounde (Carrefour AWAE en face de la pharmacie)</b></p>
                <footer></footer>
            </body>
            </html>';

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            file_put_contents($filepath, $dompdf->output());

            // Mettre à jour le chemin du PDF dans la base de données
            $sql_update_path = "UPDATE receipts SET pdf_path=? WHERE id=?";
            $stmt_update_path = $conn->prepare($sql_update_path);
            $stmt_update_path->bind_param("si", $filepath, $id);
            $stmt_update_path->execute();
            $stmt_update_path->close();

            header("Location: list_factures.php?status=success_update");
            exit();
        } else {
            echo "Erreur lors de la mise à jour des données : " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "ID de facture non spécifié.";
    }
} else {
    echo "Accès non autorisé.";
}
$conn->close();
?>