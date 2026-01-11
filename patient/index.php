<?php
// patient/index.php
require_once '../config/config.php';
require_once '../includes/header_patient.php';

// Récupérer l'ID du patient lié à ce user
$user_id = $_SESSION['user']['id'];
$sql_patient = "SELECT id, nom, prenom FROM patients WHERE user_id = $user_id";
$result_patient = mysqli_query($conn, $sql_patient);
$patient = mysqli_fetch_assoc($result_patient);
$patient_id = $patient['id'];

// Récupérer le PROCHAIN rendez-vous
$today = date('Y-m-d');
$sql_next = "SELECT r.*, m.nom AS m_nom, m.prenom AS m_prenom, m.specialite 
             FROM rendezvous r
             JOIN medecins m ON r.medecin_id = m.id
             WHERE r.patient_id = $patient_id 
             AND r.date_rdv >= '$today' 
             AND r.statut = 'programmé'
             ORDER BY r.date_rdv ASC, r.heure_rdv ASC
             LIMIT 1";
$result_next = mysqli_query($conn, $sql_next);
$prochain_rdv = mysqli_fetch_assoc($result_next);

// Statistiques pour les badges ou infos rapides
$sql_stats = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN statut='programmé' THEN 1 ELSE 0 END) as a_venir,
                SUM(CASE WHEN statut='terminé' THEN 1 ELSE 0 END) as termines
              FROM rendezvous WHERE patient_id = $patient_id";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $sql_stats));

$message = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'cree') $message = "✅ Rendez-vous programmé avec succès !";
    elseif ($_GET['msg'] == 'annule') $message = "✅ Rendez-vous annulé.";
}
?>

<div class="welcome-section">
    <h2>👋 Bonjour, <?php echo htmlspecialchars($patient['prenom']); ?> !</h2>
    <p>Bienvenue sur votre espace personnel Santé Plus. Gerez vos rendez-vous en toute simplicité.</p>
</div>

<?php if ($message): ?>
    <div class="alert alert-success" style="margin-bottom: 20px; text-align: center; font-weight: bold;">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="stat-grid">
    <div class="stat-card">
        <h3><?php echo $stats['a_venir']; ?></h3>
        <p>Rendez-vous à venir</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $stats['total']; ?></h3>
        <p>Total Rendez-vous</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $stats['termines']; ?></h3>
        <p>Consultations terminées</p>
    </div>
</div>

<div class="dashboard-grid">
    
    <!-- Colonne Principale : Prochain RDV -->
    <div class="main-content">
        <?php if ($prochain_rdv): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f8f9fa; padding-bottom: 10px;">
                    <h3 style="margin: 0; border: none;">📅 Prochain Rendez-vous</h3>
                    <span class="badge badge-blue">Programmé</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    <div style="background: #e7f1ff; padding: 15px; border-radius: 8px; text-align: center; min-width: 100px;">
                        <span style="display: block; font-size: 1.5rem; font-weight: bold; color: #007bff;">
                            <?php echo date("d", strtotime($prochain_rdv['date_rdv'])); ?>
                        </span>
                        <span style="display: block; font-weight: 600; color: #0056b3;">
                            <?php 
                            setlocale(LC_TIME, 'fr_FR.UTF8', 'fra');
                            echo strftime('%b', strtotime($prochain_rdv['date_rdv'])); 
                            ?>
                        </span>
                        <span style="display: block; margin-top: 5px; font-weight: bold;">
                            <?php echo date("H:i", strtotime($prochain_rdv['heure_rdv'])); ?>
                        </span>
                    </div>

                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 1.2rem;">Dr. <?php echo htmlspecialchars($prochain_rdv['m_nom'] . ' ' . $prochain_rdv['m_prenom']); ?></h4>
                        <p style="margin: 0 0 10px 0; color: #6c757d; font-weight: 500;"><?php echo htmlspecialchars($prochain_rdv['specialite']); ?></p>
                        <p style="margin: 0; font-style: italic; color: #555;">"<?php echo htmlspecialchars($prochain_rdv['motif']); ?>"</p>
                    </div>
                </div>

                <div style="margin-top: 20px; text-align: right;">
                    <a href="annuler_rdv.php?id=<?php echo $prochain_rdv['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?');">
                       Annuler
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 40px;">
                <div style="font-size: 3rem; margin-bottom: 10px;">📅</div>
                <h3>Aucun rendez-vous à venir</h3>
                <p style="color: #6c757d;">Vous n'avez aucun rendez-vous programmé pour le moment.</p>
                <br>
                <a href="prendre_rdv.php" class="btn btn-primary">Prendre un rendez-vous</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Colonne Latérale : Actions Rapides -->
    <div class="sidebar">
        <div class="card">
            <h3>⚡ Actions Rapides</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="prendre_rdv.php" class="btn btn-primary" style="justify-content: center;">
                    + Nouveau Rendez-vous
                </a>
                <a href="mes_rendezvous.php" class="btn btn-outline" style="justify-content: center;">
                    Voir tout l'historique
                </a>
            </div>
        </div>

        <div class="card" style="margin-top: 20px; background: #e3f2fd; border: none;">
            <h3 style="color: #0d47a1;">💡 Info Santé</h3>
            <p style="font-size: 0.9rem; color: #0d47a1;">
                N'oubliez pas d'arriver 15 minutes avant l'heure de votre rendez-vous muni de votre carte vitale et de votre dossier médical.
            </p>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
