<?php
// install_db.php
// Script d'installation automatique pour débutants
$serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";

// 1. Connexion au serveur MySQL (sans base de données)
$conn = mysqli_connect($serveur, $utilisateur, $mot_de_passe);

if (!$conn) {
    die("Impossible de se connecter à localhost. Vérifiez que WAMP/XAMPP est lancé.");
}

// 2. Création de la base de données
$sql = "CREATE DATABASE IF NOT EXISTS sante_plus";
if (mysqli_query($conn, $sql)) {
    echo "Base de données 'sante_plus' vérifiée.<br>";
} else {
    die("Erreur création BDD : " . mysqli_error($conn));
}

// 3. Sélection de la base
mysqli_select_db($conn, "sante_plus");

// 4. Lecture du fichier SQL
$sql_file = file_get_contents("config/database.sql");

// On sépare les requêtes par point-virgule
$queries = explode(';', $sql_file);

// Exécution de chaque requête
foreach ($queries as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            // Requête réussie
        } else {
            // On affiche l'erreur sauf si c'est "déjà existant" (optionnel)
            echo "Erreur sur une requête : " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "<h3>Installation terminée avec succès !</h3>";
echo "<p><a href='index.php'>Aller à la page de connexion</a></p>";
echo "<p>Login Admin : <strong>admin</strong> / <strong>admin123</strong></p>";
?>
