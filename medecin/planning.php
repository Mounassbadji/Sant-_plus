<?php
// planning.php
require_once '../config/config.php';
require_once '../includes/header_medecin.php';

// Vérification accès Médecin
if ($_SESSION['user']['role'] != 'medecin') {
    die("Accès réservé aux médecins.");
}

$medecin_id = $_SESSION['user']['medecin_id'];

// Récupération des rendez-vous du médecin connecté
$sql = "SELECT r.*, p.nom AS p_nom, p.prenom AS p_prenom, p.telephone 
        FROM rendezvous r
        JOIN patients p ON r.patient_id = p.id
        WHERE r.medecin_id = $medecin_id
        ORDER BY r.date_rdv DESC, r.heure_rdv ASC";

$result = mysqli_query($conn, $sql);
?>

<h2>Mon Planning</h2>
<p>Bienvenue Dr. <?php echo htmlspecialchars($_SESSION['user']['username']); ?></p>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Patient</th>
            <th>Téléphone</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo date("d/m/Y", strtotime($row['date_rdv'])); ?></td>
                    <td><?php echo date("H:i", strtotime($row['heure_rdv'])); ?></td>
                    <td><?php echo htmlspecialchars($row['p_nom'] . ' ' . $row['p_prenom']); ?></td>
                    <td><?php echo htmlspecialchars($row['telephone']); ?></td>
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
                        <a href="planning_modifier.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="font-size: 12px;">Mettre à jour</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">Aucun rendez-vous prévu.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
