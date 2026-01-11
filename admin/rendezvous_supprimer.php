<?php
// rendezvous_supprimer.php
require_once '../config/config.php';
session_start();

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "DELETE FROM rendezvous WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: rendezvous.php");
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
} else {
    header("Location: rendezvous.php");
}
?>
