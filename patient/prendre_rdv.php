<?php
// patient/prendre_rdv.php
require_once '../config/config.php';
require_once '../includes/header_patient.php';

// Récupérer l'ID du patient
$user_id = $_SESSION['user']['id'];
$sql_patient = "SELECT id FROM patients WHERE user_id = $user_id";
$result_patient = mysqli_query($conn, $sql_patient);
$patient = mysqli_fetch_assoc($result_patient);
$patient_id = $patient['id'];

$message = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medecin_id = mysqli_real_escape_string($conn, $_POST['medecin_id']);
    $date_rdv = mysqli_real_escape_string($conn, $_POST['date_rdv']);
    $heure_rdv = mysqli_real_escape_string($conn, $_POST['heure_rdv']);
    $motif = mysqli_real_escape_string($conn, $_POST['motif']);

    // Vérifier si le médecin est disponible
    $sql_check = "SELECT * FROM rendezvous 
                  WHERE medecin_id = $medecin_id 
                  AND date_rdv = '$date_rdv' 
                  AND heure_rdv = '$heure_rdv'
                  AND statut != 'annulé'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        $message = "Ce créneau est déjà pris. Veuillez choisir une autre date/heure.";
    } else {
        // Insérer le rendez-vous
        $sql_insert = "INSERT INTO rendezvous (patient_id, medecin_id, date_rdv, heure_rdv, motif, statut) 
                       VALUES ($patient_id, $medecin_id, '$date_rdv', '$heure_rdv', '$motif', 'programmé')";
        
        if (mysqli_query($conn, $sql_insert)) {
            // Redirection vers le dashboard pour voir le nouveau RDV
            echo "<script>window.location.href='index.php?msg=cree';</script>";
            exit();
        } else {
            $message = "Erreur : " . mysqli_error($conn);
        }
    }
}

// Récupérer la liste des médecins
$sql_medecins = "SELECT * FROM medecins ORDER BY nom ASC";
$result_medecins = mysqli_query($conn, $sql_medecins);
?>

<div class="form-card">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>Prendre un Rendez-vous</h2>
        <p style="color: #6c757d;">Remplissez le formulaire ci-dessous pour planifier votre consultation.</p>
    </div>

    <?php if ($message != ""): ?>
        <div class="alert alert-danger">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label>Médecin *</label>
            <select name="medecin_id" required>
                <option value="">-- Choisir un médecin --</option>
                <?php while ($medecin = mysqli_fetch_assoc($result_medecins)): ?>
                    <option value="<?php echo $medecin['id']; ?>">
                        Dr. <?php echo htmlspecialchars($medecin['nom'] . ' ' . $medecin['prenom']); ?> 
                        (<?php echo htmlspecialchars($medecin['specialite']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Date *</label>
                <input type="date" name="date_rdv" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Heure *</label>
                <input type="time" name="heure_rdv" required>
            </div>
        </div>

        <div class="form-group">
            <label>Motif de consultation *</label>
            <textarea name="motif" rows="3" required placeholder="Ex: Consultation générale, Renouvellement, etc."></textarea>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1.1rem;">Confirmer le rendez-vous</button>
            <div style="text-align: center; margin-top: 15px;">
                <a href="index.php" style="color: #6c757d; font-size: 0.9rem;">Annuler</a>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
