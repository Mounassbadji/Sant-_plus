<?php
// includes/header_admin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$nom_user = $_SESSION['user']['username'];
// Le fichier CSS est dans ../assets/style.css par rapport à admin/
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SANTÉ PLUS - Administration</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>🏥 SANTÉ PLUS <small>(Admin)</small></h1>
        <small>Bonjour, <?php echo htmlspecialchars($nom_user); ?></small>
    </div>
    
    <nav>
        <ul>
            <li><a href="patients.php">Patients</a></li>
            <li><a href="medecins.php">Médecins</a></li>
            <li><a href="rendezvous.php">Rendez-vous</a></li>
            <li><a href="../logout.php" class="btn btn-danger" style="margin-left: 10px;">Déconnexion</a></li>
        </ul>
    </nav>
</header>

<div class="container">
