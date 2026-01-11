<?php
// rendezvous.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

$where = "";
$filter_msg = "";

// Filtre par patient si demandé
if (isset($_GET['patient_id'])) {
    $p_id = intval($_GET['patient_id']);
    $where = "WHERE r.patient_id = $p_id";
    $filter_msg = " (Filtre par patient)";
}

// Requête avec jointures pour avoir les noms
$sql = "SELECT r.*, 
               p.nom AS patient_nom, p.prenom AS patient_prenom, 
               m.nom AS medecin_nom, m.specialite 
        FROM rendezvous r
        JOIN patients p ON r.patient_id = p.id
        JOIN medecins m ON r.medecin_id = m.id
        $where
        ORDER BY r.date_rdv DESC, r.heure_rdv ASC";

$result = mysqli_query($conn, $sql);
?>

<h2>Gestion des Rendez-vous<?php echo $filter_msg; ?></h2>

<a href="rendezvous_ajout.php" class="btn btn-primary">Nouveau Rendez-vous</a>
<a href="rendezvous.php" class="btn btn-primary" style="background-color: #6c757d;">Tout voir</a>
<br><br>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Patient</th>
            <th>Médecin</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo date("d/m/Y", strtotime($row['date_rdv'])); ?></td>
                    <td><?php echo date("H:i", strtotime($row['heure_rdv'])); ?></td>
                    <td><?php echo htmlspecialchars($row['patient_nom'] . ' ' . $row['patient_prenom']); ?></td>
                    <td><?php echo htmlspecialchars($row['medecin_nom']); ?> (<?php echo $row['specialite']; ?>)</td>
                    <td><?php echo htmlspecialchars($row['motif']); ?></td>
                    <td>
                        <?php 
                        $color = 'black';
                        if($row['statut'] == 'programmé') $color = 'blue';
                        elseif($row['statut'] == 'effectué') $color = 'green';
                        elseif($row['statut'] == 'annulé') $color = 'red';
                        ?>
                        <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo ucfirst($row['statut']); ?></span>
                    </td>
                    <td>
                        <a href="rendezvous_modifier.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Modif</a>
                        <a href="rendezvous_supprimer.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Annuler ce RDV ?');">Suppr</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">Aucun rendez-vous trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
