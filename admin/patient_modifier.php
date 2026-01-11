<?php
// patient_modifier.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

// Récupération de l'ID
if (!isset($_GET['id'])) {
    header("Location: patients.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// Traitement de la mise à jour
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE patients SET nom='$nom', prenom='$prenom', telephone='$telephone', email='$email' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: patients.php");
        exit();
    } else {
        $message = "Erreur : " . mysqli_error($conn);
    }
}

// Récupération des données actuelles
$sql = "SELECT * FROM patients WHERE id = $id";
$result = mysqli_query($conn, $sql);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    echo "Patient introuvable.";
    exit();
}
?>

<h2>Modifier un Patient</h2>
<a href="patients.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($patient['nom']); ?>" required>
    </div>
    <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($patient['prenom']); ?>" required>
    </div>
    <div class="form-group">
        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?php echo htmlspecialchars($patient['telephone']); ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>">
    </div>
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>

<?php require_once '../includes/footer.php'; ?>
