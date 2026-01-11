<?php
// patient/mes_rendezvous.php
require_once '../config/config.php';
require_once '../includes/header_patient.php';

// Récupérer l'ID du patient
$user_id = $_SESSION['user']['id'];
$sql_patient = "SELECT id FROM patients WHERE user_id = $user_id";
$patient = mysqli_fetch_assoc(mysqli_query($conn, $sql_patient));
$patient_id = $patient['id'];

// Récupérer TOUS les rendez-vous
$sql = "SELECT r.*, m.nom AS m_nom, m.prenom AS m_prenom, m.specialite 
        FROM rendezvous r
        JOIN medecins m ON r.medecin_id = m.id
        WHERE r.patient_id = $patient_id
        ORDER BY r.date_rdv DESC, r.heure_rdv ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="header-section" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Mes Rendez-vous</h2>
    <a href="prendre_rdv.php" class="btn btn-primary">+ Nouveau</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'cree'): ?>
    <div class="alert alert-success">Rendez-vous pris avec succès !</div>
<?php endif; ?>

<div class="card" style="padding: 0;">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Médecin</th>
                    <th>Spécialité</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <?php echo date("d/m/Y", strtotime($row['date_rdv'])); ?>
                        </td>
                        <td><?php echo date("H:i", strtotime($row['heure_rdv'])); ?></td>
                        <td>Dr. <?php echo htmlspecialchars($row['m_nom'] . ' ' . $row['m_prenom']); ?></td>
                        <td><?php echo htmlspecialchars($row['specialite']); ?></td>
                        <td><?php echo htmlspecialchars($row['motif']); ?></td>
                        <td>
                            <?php 
                            $status_class = 'badge-blue';
                            if ($row['statut'] == 'annulé') $status_class = 'badge-red';
                            elseif ($row['statut'] == 'terminé') $status_class = 'badge-green';
                            ?>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo ucfirst($row['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['statut'] == 'programmé' && $row['date_rdv'] >= date('Y-m-d')): ?>
                                <a href="annuler_rdv.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger" 
                                   style="padding: 5px 10px; font-size: 0.8rem;"
                                   onclick="return confirm('Annuler ?');">
                                   Annuler
                                </a>
                            <?php else: ?>
                                <span style="color: #ccc;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="padding: 30px; text-align: center;">
            <p style="color: #777;">Aucun rendez-vous dans l'historique.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
