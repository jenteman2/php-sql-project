<?php
$titre = 'My Schedule';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
demander_role('medecin');
$med = medecin_par_utilisateur($pdo, $_SESSION['user']['id']);
if (!$med) { echo '<div class="card"><p>Doctor profile not found.</p></div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['statut'], $_POST['id'])) {
    $id = (int)$_POST['id'];
    $statut = $_POST['statut'];
    $stmt = $pdo->prepare('SELECT * FROM rendez_vous WHERE id=? AND id_medecin=?');
    $stmt->execute([$id, $med['id']]); 
    $rdv = $stmt->fetch();
    $autorises = ['Confirmed','Completed','No-show'];
    if ($rdv && in_array($statut, $autorises, true)) {
        if ($statut === 'Confirmed' && !creneau_disponible($pdo, $med['id'], $rdv['date_rdv'], $rdv['heure_rdv'], $id)) {
            $message = 'Slot unavailable.';
        } else {
            $pdo->prepare('UPDATE rendez_vous SET statut=? WHERE id=?')->execute([$statut,$id]);
            $message = 'Status updated.';
        }
    }
}

$date_debut = $_GET['date_debut'] ?? date('Y-m-d');
$date_fin = $_GET['date_fin'] ?? date('Y-m-d');
$stmt = $pdo->prepare("SELECT r.*, u.nom AS pnom, u.prenom AS pprenom, u.telephone
    FROM rendez_vous r JOIN utilisateurs u ON u.id=r.id_patient
    WHERE r.id_medecin=? AND r.date_rdv BETWEEN ? AND ?
    ORDER BY r.date_rdv, r.heure_rdv");
$stmt->execute([$med['id'], $date_debut, $date_fin]);
$rdvs = $stmt->fetchAll();
?>
<div class="card">
    <div class="section-title"><h1>Schedule - Dr. <?php echo e($med['prenom'].' '.$med['nom']); ?></h1></div>
    <?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <form method="get" class="form-grid">
        <div class="form-group"><label>From</label><input type="date" name="date_debut" value="<?php echo e($date_debut); ?>"></div>
        <div class="form-group"><label>To</label><input type="date" name="date_fin" value="<?php echo e($date_fin); ?>"></div>
        <div class="form-group form-actions"><button type="submit">Show</button></div>
    </form>
</div>
<div class="card">
    <div class="section-title"><h2>Appointments</h2></div>
    <?php if (!$rdvs): ?><p class="text-muted">No appointments in this period.</p><?php else: ?>
    <div class="table-wrap"><table><tr><th>Date</th><th>Time</th><th>Patient</th><th>Phone</th><th>Reason</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($rdvs as $r): ?><tr>
        <td><?php echo e($r['date_rdv']); ?></td>
        <td><strong><?php echo e(substr($r['heure_rdv'],0,5)); ?></strong></td>
        <td><?php echo e($r['pprenom'].' '.$r['pnom']); ?></td>
        <td><?php echo e($r['telephone']); ?></td>
        <td><?php echo e($r['motif']); ?></td>
        <td><span class="badge badge-<?php echo e($r['statut']); ?>"><?php echo e($r['statut']); ?></span></td>
        <td>
            <form method="post" class="inline-form">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <select name="statut">
                    <?php foreach (['Confirmed','Completed','No-show'] as $s): ?><option value="<?php echo $s; ?>" <?php if($r['statut']==$s) echo 'selected'; ?>><?php echo $s; ?></option><?php endforeach; ?>
                </select>
                <button type="submit" class="btn-sm">Update</button>
            </form>
        </td>
    </tr><?php endforeach; ?></table></div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
