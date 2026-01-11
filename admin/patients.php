<?php
// patients.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

// Vérification si l'utilisateur est admin
if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

// Recherche
$recherche = "";
if (isset($_GET['q'])) {
    $recherche = mysqli_real_escape_string($conn, $_GET['q']);
    $sql = "SELECT * FROM patients WHERE nom LIKE '%$recherche%' OR prenom LIKE '%$recherche%'";
} else {
    $sql = "SELECT * FROM patients";
}

$result = mysqli_query($conn, $sql);
?>

<h2>Gestion des Patients</h2>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <a href="patient_ajout.php" class="btn btn-primary">Ajouter un patient</a>
    
    <form method="get" action="" style="margin: 0;">
        <input type="text" name="q" placeholder="Rechercher..." value="<?php echo htmlspecialchars($recherche); ?>">
        <button type="submit" class="btn btn-primary">Chercher</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nom']); ?></td>
                    <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($row['telephone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <a href="rendezvous.php?patient_id=<?php echo $row['id']; ?>" class="btn btn-primary" style="background-color: #17a2b8;">RDV</a>
                        <a href="patient_modifier.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="background-color: #ffc107; color: black;">Modifier</a>
                        <a href="patient_supprimer.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center;">Aucun patient trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
