<?php
// includes/header_patient.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'patient') {
    header("Location: ../index.php");
    exit();
}

$nom_user = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'Patient';

// Fonction simple pour détecter la page active
function isActive($page) {
    return basename($_SERVER['PHP_SELF']) == $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SANTÉ PLUS - Espace Patient</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>🏥 SANTÉ PLUS</h1>
        <small>Espace Patient</small>
    </div>
    
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo isActive('index.php'); ?>">Dashboard</a></li>
            <li><a href="mes_rendezvous.php" class="<?php echo isActive('mes_rendezvous.php'); ?>">Mes Rendez-vous</a></li>
            <li><a href="prendre_rdv.php" class="<?php echo isActive('prendre_rdv.php'); ?>">Prendre RDV</a></li>
             <!-- Ajout d'un séparateur visuel ou espace si désiré -->
            <li><a href="../logout.php" class="btn btn-danger" style="padding: 5px 15px; font-size: 0.9rem;">Déconnexion</a></li>
        </ul>
    </nav>
</header>

<div class="container">
