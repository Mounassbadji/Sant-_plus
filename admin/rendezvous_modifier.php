<?php
// rendezvous_modifier.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

if (!isset($_GET['id'])) {
    header("Location: rendezvous.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// 1. Récupérer le RDV
$sql = "SELECT * FROM rendezvous WHERE id = $id";
$result = mysqli_query($conn, $sql);
$rdv = mysqli_fetch_assoc($result);

if (!$rdv) {
    die("Rendez-vous introuvable.");
}

// Listes pour les sélecteurs
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY nom");
$medecins = mysqli_query($conn, "SELECT * FROM medecins ORDER BY nom");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medecin_id = intval($_POST['medecin_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $heure = mysqli_real_escape_string($conn, $_POST['heure']);
    $motif = mysqli_real_escape_string($conn, $_POST['motif']);
    $statut = mysqli_real_escape_string($conn, $_POST['statut']);
    
    // Vérification conflit seulement si ce n'est pas "annulé"
    if ($statut != 'annulé') {
        // On vérifie s'il existe UN AUTRE rdv (id != $id) pour le même médecin, même jour, même heure
        $check_sql = "SELECT * FROM rendezvous 
                      WHERE medecin_id = $medecin_id 
                      AND date_rdv = '$date' 
                      AND heure_rdv = '$heure' 
                      AND statut != 'annulé' 
                      AND id != $id";
        
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $message = "Conflit : Le médecin a déjà un RDV à cette heure.";
        } else {
            // Pas de conflit, on met à jour
            // Note: On ne change pas le patient_id ici pour simplifier, mais on pourrait.
            $sql_update = "UPDATE rendezvous SET 
                           medecin_id='$medecin_id', 
                           date_rdv='$date', 
                           heure_rdv='$heure', 
                           motif='$motif', 
                           statut='$statut' 
                           WHERE id=$id";
                           
            if (mysqli_query($conn, $sql_update)) {
                header("Location: rendezvous.php");
                exit();
            } else {
                $message = "Erreur : " . mysqli_error($conn);
            }
        }
    } else {
        // Si on annule, pas besoin de vérifier le conflit
         $sql_update = "UPDATE rendezvous SET statut='annulé' WHERE id=$id";
         mysqli_query($conn, $sql_update);
         header("Location: rendezvous.php");
         exit();
    }
}
?>

<h2>Modifier le Rendez-vous</h2>
<a href="rendezvous.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-group">
        <label>Médecin</label>
        <select name="medecin_id" required>
            <?php while ($m = mysqli_fetch_assoc($medecins)): ?>
                <option value="<?php echo $m['id']; ?>" <?php if($m['id'] == $rdv['medecin_id']) echo 'selected'; ?>>
                    Dr. <?php echo htmlspecialchars($m['nom']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" value="<?php echo $rdv['date_rdv']; ?>" required>
    </div>

    <div class="form-group">
        <label>Heure</label>
        <input type="time" name="heure" value="<?php echo $rdv['heure_rdv']; ?>" required>
    </div>

    <div class="form-group">
        <label>Motif</label>
        <textarea name="motif" required style="width: 100%; height: 80px; padding: 8px;"><?php echo htmlspecialchars($rdv['motif']); ?></textarea>
    </div>
    
    <div class="form-group">
        <label>Statut</label>
        <select name="statut">
            <option value="programmé" <?php if($rdv['statut'] == 'programmé') echo 'selected'; ?>>Programmé</option>
            <option value="effectué" <?php if($rdv['statut'] == 'effectué') echo 'selected'; ?>>Effectué</option>
            <option value="annulé" <?php if($rdv['statut'] == 'annulé') echo 'selected'; ?>>Annulé</option>
            <option value="absent" <?php if($rdv['statut'] == 'absent') echo 'selected'; ?>>Absent</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>

<?php require_once '../includes/footer.php'; ?>
