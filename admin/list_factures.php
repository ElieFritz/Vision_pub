
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Factures</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="facturation.css"> <style>
        /* Styles spécifiques pour cette page */
        .main-content {
            flex-grow: 1;
            padding: 20px 40px;
            background-color: #F0F0F3;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
            box-shadow: inset 8px 8px 16px var(--shadow-dark), inset -8px -8px 16px var(--shadow-light);
            overflow-y: auto;
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: var(--shadow-neumorphic);
            border-radius: 15px;
            overflow: hidden; /* Pour que le border-radius s'applique aux cellules */
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--bg-color-dark);
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: var(--bg-color-light);
        }

        tr:hover {
            background-color: var(--bg-color-dark);
        }

        .action-buttons a {
            display: inline-block;
            padding: 8px 12px;
            margin-right: 5px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.2s ease-in-out;
            box-shadow: 2px 2px 5px var(--shadow-dark), -2px -2px 5px var(--shadow-light);
        }

        .action-buttons a.view-btn {
            background-color: #2196F3; 
            color: white;
        }

        .action-buttons a.edit-btn {
            background-color: #FFC107; 
            color: #333;
        }

        .action-buttons a.delete-btn {
            background-color: #F44336;
            color: white;
        }

        .action-buttons a:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .no-records {
            text-align: center;
            padding: 20px;
            font-size: 1.2em;
            color: var(--text-color);
            background-color: var(--bg-color-light);
            border-radius: 15px;
            box-shadow: var(--shadow-neumorphic-inset);
            margin-top: 20px;
        }
    </style>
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
                <li><a href="facturation.php"><i class="fas fa-file-alt"></i><span>Facturation</span></a></li>
                <li class="active"><a href="list_factures.php"><i class="fas fa-list"></i><span>Liste Factures</span></a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i><span>Statistics</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-content">
        <h2>Liste des Factures Générées</h2>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "publication"; 

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Récupérer toutes les factures de la base de données
        $sql = "SELECT id, recu_de, somme, date_facture, pdf_path FROM receipts ORDER BY created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead><tr><th>ID</th><th>Reçu de</th><th>Somme</th><th>Date</th><th>Actions</th></tr></thead>";
            echo "<tbody>";
            // Afficher chaque facture dans une ligne de tableau
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"]. "</td>";
                echo "<td>" . $row["recu_de"]. "</td>";
                echo "<td>" . $row["somme"]. "</td>";
                echo "<td>" . $row["date_facture"]. "</td>";
                echo "<td class='action-buttons'>";
                echo "<a href='" . $row["pdf_path"] . "' target='_blank' class='view-btn'><i class='fas fa-eye'></i> Voir PDF</a>";
                echo "<a href='edit_facture.php?id=" . $row["id"] . "' class='edit-btn'><i class='fas fa-edit'></i> Modifier</a>";
                echo "<a href='delete_facture.php?id=" . $row["id"] . "' class='delete-btn' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette facture ?\");'><i class='fas fa-trash'></i> Supprimer</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p class='no-records'>Aucune facture générée pour le moment.</p>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>