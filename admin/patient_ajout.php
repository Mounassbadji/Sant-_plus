<?php
// patient_ajout.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Insertion du patient
    $sql = "INSERT INTO patients (nom, prenom, telephone, email) VALUES ('$nom', '$prenom', '$telephone', '$email')";

    if (mysqli_query($conn, $sql)) {
        $patient_id = mysqli_insert_id($conn);
        
        // Création optionnelle du compte utilisateur
        if (isset($_POST['creer_compte']) && $_POST['creer_compte'] == '1') {
            $username = strtolower(str_replace(' ', '', $nom)) . "_" . $patient_id;
            $password_plain = "1234";
            $password = password_hash($password_plain, PASSWORD_DEFAULT);
            
            $sql_user = "INSERT INTO users (username, password, role, medecin_id) 
                         VALUES ('$username', '$password', 'patient', NULL)";
            
            if (mysqli_query($conn, $sql_user)) {
                $user_id = mysqli_insert_id($conn);
                $sql_link = "UPDATE patients SET user_id = $user_id WHERE id = $patient_id";
                mysqli_query($conn, $sql_link);
                // On pourrait ajouter un message de succès spécifique ici
            }
        }

        header("Location: patients.php");
        exit();
    } else {
        $message = "Erreur : " . mysqli_error($conn);
    }
}
?>

<h2>Ajouter un Patient</h2>
<a href="patients.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" required>
    </div>
    <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" required>
    </div>
    <div class="form-group">
        <label>Téléphone</label>
        <input type="text" name="telephone" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email">
    </div>
    
    <div class="form-group" style="margin-top: 15px; margin-bottom: 20px; background: #f8f9fa; padding: 10px; border-radius: 5px;">
        <label style="display: flex; align-items: center; cursor: pointer;">
            <input type="checkbox" name="creer_compte" value="1" style="width: auto; margin-right: 10px;">
            <div>
                <strong>Créer un compte utilisateur</strong><br>
                <small class="text-muted">Génère automatiquement un accès (Login: nom_id / Pass: 1234)</small>
            </div>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<?php require_once '../includes/footer.php'; ?>
