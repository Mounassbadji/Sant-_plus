<?php
// includes/header_medecin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$nom_user = $_SESSION['user']['username'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SANTÉ PLUS - Espace Médecin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>🏥 SANTÉ PLUS <small>(Médecin)</small></h1>
        <small>Bonjour, Dr. <?php echo htmlspecialchars($nom_user); ?></small>
    </div>
    
    <nav>
        <ul>
            <li><a href="planning.php">Mon Planning</a></li>
            <li><a href="../logout.php" class="btn btn-danger" style="margin-left: 10px;">Déconnexion</a></li>
        </ul>
    </nav>
</header>

<div class="container">
