<?php
// medecin_modifier.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

if (!isset($_GET['id'])) {
    header("Location: medecins.php");
    exit();
}

$id = $_GET['id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $specialite = mysqli_real_escape_string($conn, $_POST['specialite']);

    $sql = "UPDATE medecins SET nom='$nom', prenom='$prenom', specialite='$specialite' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: medecins.php");
        exit();
    } else {
        $message = "Erreur : " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM medecins WHERE id = $id";
$result = mysqli_query($conn, $sql);
$medecin = mysqli_fetch_assoc($result);

if (!$medecin) {
    echo "Médecin introuvable.";
    exit();
}
?>

<h2>Modifier un Médecin</h2>
<a href="medecins.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($medecin['nom']); ?>" required>
    </div>
    <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($medecin['prenom']); ?>" required>
    </div>
    <div class="form-group">
        <label>Spécialité</label>
        <input type="text" name="specialite" value="<?php echo htmlspecialchars($medecin['specialite']); ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>

<?php require_once '../includes/footer.php'; ?>
