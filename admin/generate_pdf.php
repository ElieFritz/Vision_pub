<?php
require_once 'vendor/autoload.php'; // Inclure l'autoloader de Composer

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Détails de connexion à la base de données
    $servername = "localhost"; // Remplacez par votre hôte de base de données
    $username = "root"; // Remplacez par votre nom d'utilisateur de base de données
    $password = ""; // Remplacez par votre mot de passe de base de données
    $dbname = "publication"; // Remplacez par le nom de votre base de données

    // Créer la connexion
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Vérifier la connexion
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Récupérer les données du formulaire
    $recu_de = htmlspecialchars($_POST['recu'] ?? '');
    $somme = htmlspecialchars($_POST['somme'] ?? '');
    $pour_options = $_POST['pourRadio'] ?? []; // Tableau des options sélectionnées
    $mode_paiement_options = $_POST['paiementRadio'] ?? []; // Tableau des options sélectionnées
    $autre_reglements = htmlspecialchars($_POST['autre'] ?? '');
    $avance = htmlspecialchars($_POST['avance'] ?? '');
    $reste_a_payer = htmlspecialchars($_POST['reste'] ?? '');
    $date = htmlspecialchars($_POST['date'] ?? '');

    // Convertir les tableaux d'options en chaînes lisibles
    $pour_text = implode(', ', $pour_options);
    $mode_paiement_text = implode(', ', $mode_paiement_options);

    // Générer un nom de fichier unique pour le PDF
    $filename = "recu_versement_" . date('Ymd_His') . ".pdf";
    $filepath = 'receipts/' . $filename; // Répertoire pour enregistrer les PDFs

    // S'assurer que le répertoire 'receipts' existe
    if (!is_dir('receipts')) {
        mkdir('receipts', 0777, true);
    }

    // Contenu HTML du PDF (votre formulaire HTML)
    // Nous allons intégrer les données dynamiquement ici
    $html = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reçu de Versement</title>
        <style>
            /* Copiez/collez votre CSS directement ici ou utilisez un lien si Dompdf peut y accéder */
            body {
                font-family: \'Segoe UI\', sans-serif;
                padding: 0;
                margin: 0;
            }

            form {
                max-width: 700px;
                background-color: #ffff;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.414);
                margin: 20px auto;
            }

            form p {
                text-align: center;
                margin-bottom: 5px;
                line-height: 1.2;
            }

            .header-info {
                font-size: 10px;
            }

            .receipt-title {
                font-size: 16px;
                font-weight: bold;
                margin-top: 15px;
                margin-bottom: 15px;
            }

            input[type="text"], input[type="date"] {
                width: 100%;
                height: 30px;
                border: 1px solid #016be523;
                border-radius: 5px;
                margin-bottom: 10px;
                padding: 5px;
                box-sizing: border-box;
            }

            .form-field {
                margin-bottom: 10px;
            }

            .form-field label {
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
            }

            .form-field img {
                text-align: center;
                margin-left: 40%;
            }

            .checkbox-group {
                margin-bottom: 10px;
            }

            .checkbox-group label {
                font-weight: bold;
                display: inline-block;
                margin-right: 10px;
            }

            .checkbox-item {
                display: inline-block;
                margin-right: 15px;
            }

            img {
                display: block;
                margin: 0 auto 10px auto;
            }

            hr {
                border: 0;
                border-top: 1px solid #eee;
                margin: 20px 0;
            }

            .footer-text {
                font-size: 10px;
                text-align: center;
            }

            .note-text {
                font-size: 12px;
                font-weight: bold;
                margin-top: 20px;
                text-align: center;
            }

            .location-text {
                font-size: 12px;
                font-weight: bold;
                margin-top: 10px;
                text-align: center;
            }
            .data-display {
                border-bottom: 1px dotted #000;
                padding-bottom: 2px;
                margin-bottom: 10px;
                display: block;
            }

            footer {
              background-color: #016ae5;
              width: 100%;
              height:20px;
            }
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

    // Instancier Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Enregistrer le PDF dans un fichier
    file_put_contents($filepath, $dompdf->output());

    // Insérer les données dans la base de données
    $stmt = $conn->prepare("INSERT INTO receipts (recu_de, somme, pour, mode_paiement, autre_reglements, avance, reste_a_payer, date_facture, pdf_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $recu_de, $somme, $pour_text, $mode_paiement_text, $autre_reglements, $avance, $reste_a_payer, $date, $filepath);

    if ($stmt->execute()) {
        // PDF enregistré et base de données mise à jour avec succès
        // Envoyer le PDF au navigateur pour le téléchargement
        $dompdf->stream($filename, array("Attachment" => true));
        exit(0);
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    // Rediriger ou afficher un message si la requête n'est pas POST
    echo "Accès non autorisé.";
}
?>