<?php
$titre = 'My Account';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
demander_role('patient');
?>
<div class="card">
    <div class="section-title"><h1>Patient area</h1></div>
    <p>Welcome <strong><?php echo e($_SESSION['user']['prenom'].' '.$_SESSION['user']['nom']); ?></strong>. From this space, you can browse doctors, book an appointment, and track your requests.</p>
    <div class="actions mt-1">
        <a class="btn" href="prendre_rdv.php">Book an appointment</a>
        <a class="btn btn-secondary" href="mes_rendez_vous.php">View my appointments</a>
    </div>
</div>

<div class="card">
    <div class="section-title"><h2>Available doctors</h2></div>
    <?php
    $medecins = $pdo->query("SELECT u.nom,u.prenom,u.email,u.telephone,s.libelle AS specialite,m.description
        FROM medecins m JOIN utilisateurs u ON u.id=m.id_utilisateur
        JOIN specialites s ON s.id=m.id_specialite
        WHERE m.actif=1 ORDER BY s.libelle,u.nom")->fetchAll();
    ?>
    <div class="table-wrap"><table><tr><th>Doctor</th><th>Specialty</th><th>Contact</th><th>Description</th></tr>
    <?php foreach ($medecins as $m): ?><tr>
        <td><strong>Dr. <?php echo e($m['prenom'].' '.$m['nom']); ?></strong></td>
        <td><span class="badge badge-info"><?php echo e($m['specialite']); ?></span></td>
        <td><?php echo e($m['email']); ?><br><span class="small"><?php echo e($m['telephone']); ?></span></td>
        <td><?php echo e($m['description']); ?></td>
    </tr><?php endforeach; ?></table></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
