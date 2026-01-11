<?php
// patient_supprimer.php
require_once '../config/config.php';
session_start();

// Vérification admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Suppression
    $sql = "DELETE FROM patients WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: patients.php");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($conn);
    }
} else {
    header("Location: patients.php");
}
?>
