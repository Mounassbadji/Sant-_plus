<?php
// planning_modifier.php
require_once '../config/config.php';
require_once '../includes/header_medecin.php';

if ($_SESSION['user']['role'] != 'medecin') {
    die("Accès réservé aux médecins.");
}

if (!isset($_GET['id'])) {
    header("Location: planning.php");
    exit();
}

$id = intval($_GET['id']);
$medecin_id = $_SESSION['user']['medecin_id'];
$message = "";

// Vérifier que le RDV appartient bien au médecin connecté
$sql_check = "SELECT * FROM rendezvous WHERE id = $id AND medecin_id = $medecin_id";
$result_check = mysqli_query($conn, $sql_check);
$rdv = mysqli_fetch_assoc($result_check);

if (!$rdv) {
    die("Rendez-vous introuvable ou accès interdit.");
}

// Mise à jour du statut
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nouveau_statut = mysqli_real_escape_string($conn, $_POST['statut']);
    
    $sql_update = "UPDATE rendezvous SET statut = '$nouveau_statut' WHERE id = $id";
    
    if (mysqli_query($conn, $sql_update)) {
        header("Location: planning.php");
        exit();
    } else {
        $message = "Erreur : " . mysqli_error($conn);
    }
}
?>

<h2>Mettre à jour le statut du RDV</h2>
<a href="planning.php" class="btn btn-primary" style="background-color: #6c757d;">Retour au planning</a>
<br><br>

<div class="container" style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px;">
    <p><strong>Date :</strong> <?php echo date("d/m/Y", strtotime($rdv['date_rdv'])); ?> à <?php echo date("H:i", strtotime($rdv['heure_rdv'])); ?></p>
    <p><strong>Motif :</strong> <?php echo htmlspecialchars($rdv['motif']); ?></p>

    <?php if ($message != ""): ?>
        <div class="alert alert-danger"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label>Nouveau Statut :</label>
            <select name="statut" required>
                <option value="programmé" <?php if($rdv['statut'] == 'programmé') echo 'selected'; ?>>Programmé</option>
                <option value="effectué" <?php if($rdv['statut'] == 'effectué') echo 'selected'; ?>>Effectué</option>
                <option value="annulé" <?php if($rdv['statut'] == 'annulé') echo 'selected'; ?>>Annulé</option>
                <option value="absent" <?php if($rdv['statut'] == 'absent') echo 'selected'; ?>>Absent</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
