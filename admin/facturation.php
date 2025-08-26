<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="facturation.css">
    <title>Formulaire de Reçu</title>
</head>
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
    <form action="generate_pdf.php" method="POST">
        <center>
            <img src="images/Fichier 7.png" alt="" width="250px" height="100px"><br>
        </center>
        <p>RCCM:PC/DLN/2023/A/16B</p>
        <P><b>Tel: + 237 656 476 235/ +237 691756934 Email: contact@agencevisionpub.com</b></P>
        <p>ARRETE/ORDER N°177 MINEFOP/SG/DFOP/SDGSF/SACD du/or 23 juin 2017</p>
        <p><b>RECU DE VERSEMENT/REMITTANCE RECEIPT</b></p>

        <label for="recu">Reçu de :</label>
        <input type="text" id="recu" name="recu" required><br>

        <label for="somme"> La somme de :</label>
        <input type="text" id="somme" name="somme" required><br>

        <div class="radio"> <label for="pour">Pour :</label>
            <input type="checkbox" name="pourRadio[]" value="Formation">Formation
            <input type="checkbox" name="pourRadio[]" value="Gestion de communauté">Gestion de communauté
            <input type="checkbox" name="pourRadio[]" value="Campagne publicitaire">Campagne publicitaire 
            <input type="checkbox" name="pourRadio[]" value="Déblocage et achat du business">Déblocage et achat du business 
            <br>
        </div>

        <div class="radio">
            <label for="paiement">Mode de paiement :</label>
            <input type="checkbox" name="paiementRadio[]" value="Espèce">Espèce
            <input type="checkbox" name="paiementRadio[]" value="Transfert Bancaire">Transfert Bancaire
            <input type="checkbox" name="paiementRadio[]" value="Transfert Mobile">Transfert Mobile
            <br>
        </div>

        <label for="autre">Autres règlements : </label>
        <input type="text" name="autre" id="autre" required><br>

        <label for="avance">Avance :</label>
        <input type="text" name="avance" id="avance" required><br>

        <label for="reste">Reste à payer :</label>
        <input type="text" name="reste" id="reste" required><br>

        <label for="cachet">Cachet et signature :</label>
        <img src="images/photo.jpg" alt="" width="250px" height="240px"><br>
        
        <label for="date">Le :</label>
        <input type="date" name="date" id="date">

        <p><b>NB:</b> Les frais versés ne sont pas remboursables</p>
        <hr>
        <b>Localisation: Douala (PK8 en face Eva hotel) ..... Yaounde (Carrefour AWAE en face de la pharmacie)</b>

        <button type="submit">Enregistrer </button>
        <a class="button" href="dashboard_admin.php">Retour</a>
    </form>
</body>
</html>