<?php
// config.php
// Ce fichier contient les informations de connexion à la base de données.

$serveur = "localhost";
$utilisateur = "root"; // Par défaut sur XAMPP/WAMP
$mot_de_passe = ""; // Vide par défaut
$base_de_donnees = "sante_plus";

// Création de la connexion avec MySQLi
$conn = mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

// Vérification de la connexion
if (!$conn) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die("Échec de la connexion : " . mysqli_connect_error());
}

// On définit l'encodage en UTF-8 pour éviter les problèmes d'accents
mysqli_set_charset($conn, "utf8");
?>
