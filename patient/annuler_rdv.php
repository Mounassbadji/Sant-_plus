<?php
// patient/annuler_rdv.php
require_once '../config/config.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'patient') {
    header("Location: ../index.php");
    exit();
}

// Récupérer l'ID du patient
$user_id = $_SESSION['user']['id'];
$sql_patient = "SELECT id FROM patients WHERE user_id = $user_id";
$result_patient = mysqli_query($conn, $sql_patient);
$patient = mysqli_fetch_assoc($result_patient);
$patient_id = $patient['id'];

// Récupérer l'ID du rendez-vous
$rdv_id = intval($_GET['id']);

// Vérifier que le RDV appartient bien au patient
$sql_check = "SELECT * FROM rendezvous WHERE id = $rdv_id AND patient_id = $patient_id";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) === 0) {
    die("Erreur : Ce rendez-vous ne vous appartient pas.");
}

// Mettre à jour le statut à "annulé"
$sql_update = "UPDATE rendezvous SET statut = 'annulé' WHERE id = $rdv_id";

if (mysqli_query($conn, $sql_update)) {
    header("Location: mes_rendezvous.php?msg=annule");
} else {
    die("Erreur : " . mysqli_error($conn));
}
?>
