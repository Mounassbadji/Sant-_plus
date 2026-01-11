<?php
// rendezvous_ajout.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

// Récupérer la liste des patients et médecins pour les menus déroulants
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY nom");
$medecins = mysqli_query($conn, "SELECT * FROM medecins ORDER BY nom");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = intval($_POST['patient_id']);
    $medecin_id = intval($_POST['medecin_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $heure = mysqli_real_escape_string($conn, $_POST['heure']);
    $motif = mysqli_real_escape_string($conn, $_POST['motif']);

    // Règle : Vérifier si le médecin est déjà occupé à cette date et heure
    // On ne compte pas les RDV annulés
    $check_sql = "SELECT * FROM rendezvous 
                  WHERE medecin_id = $medecin_id 
                  AND date_rdv = '$date' 
                  AND heure_rdv = '$heure' 
                  AND statut != 'annulé'";
    
    $check_result = mysqli_query($conn, $check_sql);

    // Si on trouve un résultat, c'est qu'il y a conflit
    if (mysqli_num_rows($check_result) > 0) {
        $message = "Ce médecin a déjà un rendez-vous à ce moment-là !";
    } else {
        // Insertion
        $sql = "INSERT INTO rendezvous (patient_id, medecin_id, date_rdv, heure_rdv, motif, statut) 
                VALUES ($patient_id, $medecin_id, '$date', '$heure', '$motif', 'programmé')";

        if (mysqli_query($conn, $sql)) {
            header("Location: rendezvous.php");
            exit();
        } else {
            $message = "Erreur : " . mysqli_error($conn);
        }
    }
}
?>

<h2>Nouveau Rendez-vous</h2>
<a href="rendezvous.php" class="btn btn-primary" style="background-color: #6c757d;">Retour</a>
<br><br>

<?php if ($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-group">
        <label>Patient</label>
        <select name="patient_id" required>
            <option value="">-- Choisir un patient --</option>
            <?php while ($p = mysqli_fetch_assoc($patients)): ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo htmlspecialchars($p['nom'] . ' ' . $p['prenom']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Médecin</label>
        <select name="medecin_id" required>
            <option value="">-- Choisir un médecin --</option>
            <?php 
            // On remet le pointeur au début si besoin ou on refait la requête ? 
            // Ici c'est une nouvelle requête $medecins, donc on peut boucler.
            // (mysqli_query retourne un objet qu'on parcourt une fois. Si on veut réutiliser, faut remise à zéro data_seek, mais ici ça va).
            while ($m = mysqli_fetch_assoc($medecins)): 
            ?>
                <option value="<?php echo $m['id']; ?>">
                    Dr. <?php echo htmlspecialchars($m['nom']); ?> (<?php echo $m['specialite']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
    </div>

    <div class="form-group">
        <label>Heure</label>
        <input type="time" name="heure" required>
        <small>Les rendez-vous durent généralement 30 min (indiquer l'heure de début)</small>
    </div>

    <div class="form-group">
        <label>Motif</label>
        <textarea name="motif" required placeholder="Ex: Consultation, Grippe, ..." style="width: 100%; height: 80px; padding: 8px;"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Créer le rendez-vous</button>
</form>

<?php require_once '../includes/footer.php'; ?>
