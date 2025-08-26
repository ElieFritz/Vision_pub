<?php

define('DB_SERVER', 'localhost'); 
define('DB_USERNAME', 'root');    
define('DB_PASSWORD', '');        
define('DB_NAME', 'publication');

$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD);

if ($mysqli->connect_error) {
    die("Erreur de connexion à MySQL: " . $mysqli->connect_error);
}

$createDbSql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (!$mysqli->query($createDbSql)) {
    die("Erreur lors de la création de la base de données: " . $mysqli->error);
}

$mysqli->select_db(DB_NAME);

$createUsersTableSql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    );
";
if (!$mysqli->query($createUsersTableSql)) {
    die("Erreur lors de la création de la table users: " . $mysqli->error);
}

$createActualitesTableSql = "
    CREATE TABLE IF NOT EXISTS actualites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        image_path VARCHAR(255),
        tags TEXT,
        contenu LONGTEXT,
        type VARCHAR(50) NOT NULL,
        date_publication DATETIME DEFAULT CURRENT_TIMESTAMP
    );
";
if (!$mysqli->query($createActualitesTableSql)) {
    die("Erreur lors de la création de la table actualites: " . $mysqli->error);
}

$stmt_check_user = $mysqli->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
$admin_email = 'root@gmail.com';
$stmt_check_user->bind_param("s", $admin_email);
$stmt_check_user->execute();
$stmt_check_user->bind_result($userCount);
$stmt_check_user->fetch();
$stmt_check_user->close();

if ($userCount == 0) {
    $default_password = 'Root123';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

    $stmt_insert_user = $mysqli->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt_insert_user->bind_param("ss", $admin_email, $hashed_password);

    if (!$stmt_insert_user->execute()) {
        die("Erreur lors de l'insertion de l'utilisateur admin par défaut: " . $stmt_insert_user->error);
    }
    $stmt_insert_user->close();
}

?>