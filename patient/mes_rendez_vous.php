<?php
$titre = 'My Appointments';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
demander_role('patient');

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
    $id = (int)$_POST['id'];
    
    $stmt = $pdo->prepare("UPDATE rendez_vous SET statut='Cancelled' WHERE id=? AND id_patient=? AND statut IN ('Pending','Confirmed')");
    $stmt->execute([$id, $_SESSION['user']['id']]);
    if ($stmt->rowCount()) $message = 'Appointment cancelled. The slot is now available again.';
}
$stmt = $pdo->prepare("SELECT r.*, u.nom AS mnom, u.prenom AS mprenom, s.libelle AS specialite
    FROM rendez_vous r
    JOIN medecins m ON m.id=r.id_medecin
    JOIN utilisateurs u ON u.id=m.id_utilisateur
    JOIN specialites s ON s.id=m.id_specialite
    WHERE r.id_patient=?
    ORDER BY r.date_rdv DESC, r.heure_rdv DESC");
$stmt->execute([$_SESSION['user']['id']]);
$rdvs = $stmt->fetchAll();
?>
<div class="card">
    <div class="section-title"><h1>My Appointments</h1></div>
    <?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <?php if (!$rdvs): ?><p class="text-muted">No appointments.</p><?php else: ?>
    <div class="table-wrap"><table><tr><th>Date</th><th>Time</th><th>Doctor</th><th>Specialty</th><th>Reason</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($rdvs as $r): ?><tr>
        <td><?php echo e($r['date_rdv']); ?></td>
        <td><strong><?php echo e(substr($r['heure_rdv'],0,5)); ?></strong></td>
        <td>Dr. <?php echo e($r['mprenom'].' '.$r['mnom']); ?></td>
        <td><?php echo e($r['specialite']); ?></td>
        <td><?php echo e($r['motif']); ?></td>
        <td><span class="badge badge-<?php echo e($r['statut']); ?>"><?php echo e($r['statut']); ?></span></td>
        <td>
            <?php if (in_array($r['statut'], ['Pending','Confirmed'], true)): ?>
            <!-- Show cancel button only for appointments that can still be cancelled. -->
            <form method="post" class="inline-form" onsubmit="return confirm('Cancel this appointment?');">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button class="btn-danger btn-sm" type="submit" name="annuler" value="1">Cancel</button>
            </form>
            <?php endif; ?>
        </td>
    </tr><?php endforeach; ?></table></div>
    <?php endif; ?>
    <div class="mt-1"><a class="btn" href="prendre_rdv.php">Book a new appointment</a></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
