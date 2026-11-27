<?php
$titre = 'Dashboard';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

demander_role('admin');

$nb_patients = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='patient'")->fetchColumn();
$nb_medecins = $pdo->query("SELECT COUNT(*) FROM medecins WHERE actif=1")->fetchColumn();
$nb_attente = $pdo->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='Pending'")->fetchColumn();
$nb_confirmes = $pdo->query("SELECT COUNT(*) FROM rendez_vous WHERE statut='Confirmed'")->fetchColumn();
$rdv_jour = $pdo->query("SELECT r.*, up.nom AS pnom, up.prenom AS pprenom, um.nom AS mnom, um.prenom AS mprenom
    FROM rendez_vous r
    JOIN utilisateurs up ON up.id = r.id_patient
    JOIN medecins m ON m.id = r.id_medecin
    JOIN utilisateurs um ON um.id = m.id_utilisateur
    WHERE r.date_rdv = CURDATE() ORDER BY r.heure_rdv")->fetchAll();
$dernieres = $pdo->query("SELECT r.*, up.nom AS pnom, up.prenom AS pprenom, um.nom AS mnom, um.prenom AS mprenom
    FROM rendez_vous r
    JOIN utilisateurs up ON up.id = r.id_patient
    JOIN medecins m ON m.id = r.id_medecin
    JOIN utilisateurs um ON um.id = m.id_utilisateur
    ORDER BY r.date_creation DESC LIMIT 5")->fetchAll();
?>
<div class="card">
    <div class="section-title"><h1>Admin Dashboard</h1></div>
    <div class="stats">
        <div class="stat"><div class="stat-value"><?php echo e($nb_patients); ?></div><div class="stat-label">Patients</div></div>
        <div class="stat"><div class="stat-value"><?php echo e($nb_medecins); ?></div><div class="stat-label">Active doctors</div></div>
        <div class="stat"><div class="stat-value"><?php echo e($nb_attente); ?></div><div class="stat-label">Pending</div></div>
        <div class="stat"><div class="stat-value"><?php echo e($nb_confirmes); ?></div><div class="stat-label">Confirmed</div></div>
    </div>
</div>

<div class="card">
    <div class="section-title"><h2>Today's Appointments</h2></div>
    <?php if (!$rdv_jour): ?><p class="text-muted">No appointments today.</p><?php else: ?>
    <div class="table-wrap"><table><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Reason</th><th>Status</th></tr>
    <?php foreach ($rdv_jour as $r): ?><tr>
        <td><strong><?php echo e(substr($r['heure_rdv'],0,5)); ?></strong></td>
        <td><?php echo e($r['pprenom'].' '.$r['pnom']); ?></td>
        <td>Dr. <?php echo e($r['mprenom'].' '.$r['mnom']); ?></td>
        <td><?php echo e($r['motif']); ?></td>
        <!-- Badge class uses status name; CSS styles .badge-Pending etc. -->
        <td><span class="badge badge-<?php echo e($r['statut']); ?>"><?php echo e($r['statut']); ?></span></td>
    </tr><?php endforeach; ?></table></div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="section-title"><h2>Latest requests received</h2></div>
    <?php if (!$dernieres): ?><p class="text-muted">No requests.</p><?php else: ?>
    <div class="table-wrap"><table><tr><th>Request date</th><th>Patient</th><th>Doctor</th><th>Appointment</th><th>Status</th></tr>
    <?php foreach ($dernieres as $r): ?><tr>
        <td><?php echo e($r['date_creation']); ?></td>
        <td><?php echo e($r['pprenom'].' '.$r['pnom']); ?></td>
        <td>Dr. <?php echo e($r['mprenom'].' '.$r['mnom']); ?></td>
        <td><?php echo e($r['date_rdv'].' '.substr($r['heure_rdv'],0,5)); ?></td>
        <td><span class="badge badge-<?php echo e($r['statut']); ?>"><?php echo e($r['statut']); ?></span></td>
    </tr><?php endforeach; ?></table></div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
