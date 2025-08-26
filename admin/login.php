<?php
// Fichier: login.php
session_start();
require_once 'database.php'; 

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? ''; 
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT id, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email); 
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $user['email']; 
        $_SESSION['user_id'] = $user['id']; 
        header('Location: dashboard_admin.php');
        exit();
    } else {
        $message = "Email ou mot de passe incorrect.";
    }
}

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard_admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="login.css"> 

</head>
<body>
    <div class="login-container">
        <h2>Connexion Admin</h2>
        <form class="login-form" method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required> </div>
            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Se connecter</button>
        </form>
        <?php if ($message): ?>
            <p class="login-message"><?php echo $message; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>