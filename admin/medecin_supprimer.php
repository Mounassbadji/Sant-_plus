<?php
// medecin_supprimer.php
require_once '../config/config.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // 1. Supprimer le compte utilisateur associé
    $sql_user = "DELETE FROM users WHERE medecin_id = $id";
    mysqli_query($conn, $sql_user);
    
    // 2. Supprimer le médecin
    $sql_medecin = "DELETE FROM medecins WHERE id = $id";
    
    if (mysqli_query($conn, $sql_medecin)) {
        header("Location: medecins.php");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($conn);
    }
} else {
    header("Location: medecins.php");
}
?>
