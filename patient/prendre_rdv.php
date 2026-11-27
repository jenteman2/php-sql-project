<?php
$titre = 'Book an appointment';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
 
demander_role('patient');
$medecins = $pdo->query("SELECT m.id, m.duree_rdv, u.nom, u.prenom, s.libelle AS specialite
    FROM medecins m JOIN utilisateurs u ON u.id=m.id_utilisateur
    JOIN specialites s ON s.id=m.id_specialite
    WHERE m.actif=1 ORDER BY s.libelle, u.nom")->fetchAll();
$id_medecin = (int)($_REQUEST['id_medecin'] ?? 0);
$date_rdv = $_REQUEST['date_rdv'] ?? '';
$creneaux = [];
$erreurs = [];
$succes = '';
if ($id_medecin && $date_rdv) {
    $jour = (int)date('N', strtotime($date_rdv)); // 1=Monday ... 7=Sunday
    $stmt = $pdo->prepare('SELECT * FROM disponibilites WHERE id_medecin=? AND jour_semaine=? ORDER BY heure_debut');
    $stmt->execute([$id_medecin, $jour]);
    $dispos = $stmt->fetchAll();
    $stmt = $pdo->prepare('SELECT duree_rdv FROM medecins WHERE id=?');
    $stmt->execute([$id_medecin]);
    $duree = (int)$stmt->fetchColumn() ?: 30;
    $stmt = $pdo->prepare("SELECT heure_rdv FROM rendez_vous WHERE id_medecin=? AND date_rdv=? AND statut IN ('Pending','Confirmed')");
    $stmt->execute([$id_medecin, $date_rdv]);
    $pris = array_map(function($r){ return substr($r['heure_rdv'],0,5); }, $stmt->fetchAll());
    foreach ($dispos as $d) {
        $debut = strtotime($d['heure_debut']);
        $fin = strtotime($d['heure_fin']);
        for ($t = $debut; $t + $duree*60 <= $fin; $t += $duree*60) {
            $h = date('H:i', $t);
            if ($date_rdv === date('Y-m-d') && $h <= date('H:i')) continue;
            $heure_candidate = strtotime($date_rdv . ' ' . $h);
            $conflit = false;
            foreach ($pris as $heure_pris) {
                if (abs($heure_candidate - strtotime($date_rdv . ' ' . $heure_pris)) < 3600) {
                    $conflit = true;
                    break;
                }
            }
            if (!$conflit) $creneaux[] = $h;
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
    $heure_rdv = $_POST['heure_rdv'] ?? '';
    $motif = trim($_POST['motif'] ?? '');
    if ($id_medecin <= 0 || !$date_rdv || !$heure_rdv || $motif === '') {
        $erreurs[] = 'Please select a doctor, date, slot, and reason.';
    } elseif ($date_rdv < date('Y-m-d')) {
        $erreurs[] = 'Date must be today or later.';
    } elseif (!creneau_disponible($pdo, $id_medecin, $date_rdv, $heure_rdv)) {
        $erreurs[] = 'This slot is no longer available.';
    } else {
        $stmt = $pdo->prepare('SELECT actif FROM medecins WHERE id=?');
        $stmt->execute([$id_medecin]);
        if (!$stmt->fetchColumn()) {
            $erreurs[] = 'This doctor is not available.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO rendez_vous (id_patient,id_medecin,date_rdv,heure_rdv,motif,statut,date_creation) VALUES (?,?,?,?,?,'Pending',NOW())");
            $stmt->execute([$_SESSION['user']['id'], $id_medecin, $date_rdv, $heure_rdv, $motif]);
            $succes = 'Your appointment request has been submitted (status: Pending).';
            $creneaux = array_values(array_diff($creneaux, [$heure_rdv]));
        }
    }
}
?>
<div class="card">
    <div class="section-title"><h1>Book an appointment</h1></div>
    <?php foreach ($erreurs as $e): ?><div class="alert alert-error"><?php echo e($e); ?></div><?php endforeach; ?>
    <?php if ($succes): ?><div class="alert alert-success"><?php echo e($succes); ?></div><?php endif; ?>
    <form method="get" class="form-grid">
        <div class="form-group">
            <label>Doctor</label>
            <select name="id_medecin" required>
                <option value="">-- Choose a doctor --</option>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?php echo $m['id']; ?>" <?php if($id_medecin==$m['id']) echo 'selected'; ?>><?php echo e('Dr. '.$m['prenom'].' '.$m['nom'].' - '.$m['specialite']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Preferred date</label><input type="date" name="date_rdv" value="<?php echo e($date_rdv); ?>" min="<?php echo date('Y-m-d'); ?>" required></div>
        <div class="form-group form-actions"><button type="submit">View slots</button></div>
    </form>
</div>

<?php if ($id_medecin && $date_rdv): ?>
<div class="card">
    <div class="section-title"><h2>Available slots</h2></div>
    <?php if (!$creneaux): ?>
        <p class="text-muted">No slots available for this date. Try another date.</p>
    <?php else: ?>
        <form method="post" class="form-grid">
            <input type="hidden" name="id_medecin" value="<?php echo $id_medecin; ?>">
            <input type="hidden" name="date_rdv" value="<?php echo e($date_rdv); ?>">
            <div class="form-group"><label>Time slot</label>
            <select name="heure_rdv" required>
                <option value="">-- Choose a slot --</option>
                <?php foreach ($creneaux as $c): ?><option value="<?php echo e($c); ?>"><?php echo e($c); ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group" style="grid-column:1/-1"><label>Reason for appointment</label><textarea name="motif" required placeholder="Briefly describe the reason for your visit"><?php echo e($_POST['motif'] ?? ''); ?></textarea></div>
            <div><button type="submit" name="confirmer" value="1">Submit request</button></div>
        </form>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
