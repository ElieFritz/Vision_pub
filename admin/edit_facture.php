
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Facture</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="facturation.css"> </head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="../images/fichier 7.png" width="110" height="40" class="logo" alt="Logo">
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard_admin.php"><i class="fas fa-newspaper"></i><span>Actualités</span></a></li>
                <li><a href="../publicite.php"><i class="fas fa-store"></i><span>Publicités</span></a></li>
                <li class="active"><a href="facturation.php"><i class="fas fa-file-alt"></i><span>Facturation</span></a></li>
                <li><a href="list_factures.php"><i class="fas fa-list"></i><span>Liste Factures</span></a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i><span>Statistics</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-content">
        <h2>Modifier une Facture</h2>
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

        $facture_id = $_GET['id'] ?? 0; // Récupérer l'ID de la facture depuis l'URL

        if ($facture_id) {
            $sql = "SELECT * FROM receipts WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $facture_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $facture = $result->fetch_assoc();
                // Décodez les chaînes des options en tableaux pour les cases à cocher
                $pour_options_selected = explode(', ', $facture['pour']);
                $mode_paiement_options_selected = explode(', ', $facture['mode_paiement']);
                ?>
                <form action="update_facture.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $facture['id']; ?>">

                    <label for="recu">Reçu de :</label>
                    <input type="text" id="recu" name="recu" value="<?php echo htmlspecialchars($facture['recu_de']); ?>" required><br>

                    <label for="somme">La somme de :</label>
                    <input type="text" id="somme" name="somme" value="<?php echo htmlspecialchars($facture['somme']); ?>" required><br>

                    <div class="radio">
                        <label for="pour">Pour :</label>
                        <input type="checkbox" name="pourRadio[]" value="Formation" <?php if (in_array('Formation', $pour_options_selected)) echo 'checked'; ?>>Formation
                        <input type="checkbox" name="pourRadio[]" value="Gestion de communauté" <?php if (in_array('Gestion de communauté', $pour_options_selected)) echo 'checked'; ?>>Gestion de communauté
                        <input type="checkbox" name="pourRadio[]" value="Campagne publicitaire" <?php if (in_array('Campagne publicitaire', $pour_options_selected)) echo 'checked'; ?>>Campagne publicitaire
                        <input type="checkbox" name="pourRadio[]" value="Déblocage et achat du business" <?php if (in_array('Déblocage et achat du business', $pour_options_selected)) echo 'checked'; ?>>Déblocage et achat du business
                        <br>
                    </div>

                    <div class="radio">
                        <label for="paiement">Mode de paiement :</label>
                        <input type="checkbox" name="paiementRadio[]" value="Espèce" <?php if (in_array('Espèce', $mode_paiement_options_selected)) echo 'checked'; ?>>Espèce
                        <input type="checkbox" name="paiementRadio[]" value="Transfert Bancaire" <?php if (in_array('Transfert Bancaire', $mode_paiement_options_selected)) echo 'checked'; ?>>Transfert Bancaire
                        <input type="checkbox" name="paiementRadio[]" value="Transfert Mobile" <?php if (in_array('Transfert Mobile', $mode_paiement_options_selected)) echo 'checked'; ?>>Transfert Mobile
                        <br>
                    </div>

                    <label for="autre">Autres règlements : </label>
                    <input type="text" name="autre" id="autre" value="<?php echo htmlspecialchars($facture['autre_reglements']); ?>" required><br>

                    <label for="avance">Avance :</label>
                    <input type="text" name="avance" id="avance" value="<?php echo htmlspecialchars($facture['avance']); ?>" required><br>

                    <label for="reste">Reste à payer :</label>
                    <input type="text" name="reste" id="reste" value="<?php echo htmlspecialchars($facture['reste_a_payer']); ?>" required><br>
                    
                    <label for="date">Le :</label>
                    <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($facture['date_facture']); ?>"><br>

                    <button type="submit">Mettre à jour la facture</button>
                    <a class="button" href="list_factures.php">Annuler</a>
                </form>
                <?php
            } else {
                echo "<p class='no-records'>Facture introuvable.</p>";
            }
            $stmt->close();
        } else {
            echo "<p class='no-records'>ID de facture non spécifié.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>