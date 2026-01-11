<?php
// medecin_ajout.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $specialite = mysqli_real_escape_string($conn, $_POST['specialite']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // 1. Vérifier si le nom d'utilisateur existe déjà
    $check_sql = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $message = "Ce nom d'utilisateur est déjà pris.";
    } else {
        // 2. Créer le médecin
        $sql_medecin = "INSERT INTO medecins (nom, prenom, specialite) VALUES ('$nom', '$prenom', '$specialite')";
        
        if (mysqli_query($conn, $sql_medecin)) {
            // Récupérer l'ID du médecin créé
            $medecin_id = mysqli_insert_id($conn);
            
            // 3. Créer le compte utilisateur associé
            // On hache le mot de passe pour la sécurité
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql_user = "INSERT INTO users (username, password, role, medecin_id) VALUES ('$username', '$hashed_password', 'medecin', $medecin_id)";
            
            if (mysqli_query($conn, $sql_user)) {
                header("Location: medecins.php");
                exit();
            } else {
                $message = "Erreur création utilisateur : " . mysqli_error($conn);
                // Idéalement, on devrait supprimer le médecin créé juste avant pour éviter les orphelins
            }
        } else {
            $message = "Erreur création médecin : " . mysqli_error($conn);
        }
    }
}
?>

<h2>Ajouter un Médecin</h2>
<a href="medecins.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <h3 style="border-bottom: 1px solid #ccc; padding-bottom: 10px;">Informations Personnelles</h3>
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" required>
    </div>
    <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" required>
    </div>
    <div class="form-group">
        <label>Spécialité</label>
        <input type="text" name="specialite" required placeholder="Ex: Généraliste, Dentiste...">
    </div>

    <h3 style="border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-top: 20px;">Compte de Connexion</h3>
    <div class="form-group">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" required>
    </div>
    <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Enregistrer le médecin</button>
</form>

<?php require_once '../includes/footer.php'; ?>
