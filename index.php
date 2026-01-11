<?php
// index.php
session_start();
require_once 'config/config.php';

// Si l'utilisateur est déjà connecté, on le redirige
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: admin/patients.php");
    } elseif ($_SESSION['user']['role'] == 'patient') {
        header("Location: patient/index.php");
    } else {
        header("Location: medecin/planning.php");
    }
    exit();
}

$message = "";

// Traitement du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Requête pour récupérer l'utilisateur
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Vérification du mot de passe
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            // Connexion réussie
            $_SESSION['user'] = $user;
            
            // Redirection selon le rôle
            if ($user['role'] == 'admin') {
                header("Location: admin/patients.php");
            } elseif ($user['role'] == 'patient') {
                header("Location: patient/index.php");
            } else {
                header("Location: medecin/planning.php");
            }
            exit();
        } else {
            $message = "Mot de passe incorrect.";
        }
    } else {
        $message = "Nom d'utilisateur inconnu.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SANTÉ PLUS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">

<div class="login-container">
    <div class="login-box">
        <div class="logo">🏥</div>
        <h2>Connexion</h2>
        
        <?php if ($message != ""): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" required placeholder="Ex: admin" autocomplete="username">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required placeholder="Ex: admin123" autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px; color: #6c757d;">
            <small>Demo: admin / admin123</small>
        </p>
    </div>
</div>

</body>
</html>
