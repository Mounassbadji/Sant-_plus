<?php
// medecins.php
require_once '../config/config.php';
require_once '../includes/header_admin.php';

if ($_SESSION['user']['role'] != 'admin') {
    die("Accès refusé.");
}

// Récupération des spécialités pour le filtre
$sql_specs = "SELECT DISTINCT specialite FROM medecins";
$result_specs = mysqli_query($conn, $sql_specs);

// Filtre
$specialite_filter = "";
$where = "";
if (isset($_GET['specialite']) && !empty($_GET['specialite'])) {
    $specialite_filter = mysqli_real_escape_string($conn, $_GET['specialite']);
    $where = "WHERE specialite = '$specialite_filter'";
}

$sql = "SELECT * FROM medecins $where";
$result = mysqli_query($conn, $sql);
?>

<h2>Gestion des Médecins</h2>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <a href="medecin_ajout.php" class="btn btn-primary">Ajouter un médecin</a>
    
    <form method="get" action="" style="margin: 0;">
        <select name="specialite" style="padding: 8px;">
            <option value="">Toutes les spécialités</option>
            <?php while ($row_spec = mysqli_fetch_assoc($result_specs)): ?>
                <option value="<?php echo htmlspecialchars($row_spec['specialite']); ?>" 
                    <?php if ($specialite_filter == $row_spec['specialite']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($row_spec['specialite']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Spécialité</th>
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
                    <td><?php echo htmlspecialchars($row['specialite']); ?></td>
                    <td>
                        <a href="medecin_modifier.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="background-color: #ffc107; color: black;">Modifier</a>
                        <a href="medecin_supprimer.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce médecin ? (Cela supprimera aussi son compte utilisateur)');">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center;">Aucun médecin trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
