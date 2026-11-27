<?php 
$titre = 'Availability';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/header.php';
demander_role('admin');

$id_medecin = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT m.*, u.nom, u.prenom FROM medecins m JOIN utilisateurs u ON u.id=m.id_utilisateur WHERE m.id=?");
$stmt->execute([$id_medecin]);
$med = $stmt->fetch();
if (!$med) { echo '<div class="card"><p>Doctor not found.</p></div>'; require_once __DIR__ . '/../../includes/footer.php'; exit; }

$message = ''; $erreurs = [];
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    $pdo->prepare('DELETE FROM disponibilites WHERE id=? AND id_medecin=?')->execute([$id,$id_medecin]);
    $message = 'Availability deleted.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jour = (int)($_POST['jour_semaine'] ?? 0);
    $debut = $_POST['heure_debut'] ?? '';
    $fin = $_POST['heure_fin'] ?? '';
    $duree = (int)($_POST['duree_rdv'] ?? 30);
    if ($jour < 1 || $jour > 7 || !$debut || !$fin) $erreurs[] = 'Please fill in all fields.';
    if ($debut >= $fin) $erreurs[] = "Start time must be before end time.";
    if (!$erreurs) {
        $pdo->prepare('INSERT INTO disponibilites (id_medecin, jour_semaine, heure_debut, heure_fin) VALUES (?,?,?,?)')->execute([$id_medecin,$jour,$debut,$fin]);
        $pdo->prepare('UPDATE medecins SET duree_rdv=? WHERE id=?')->execute([$duree,$id_medecin]);
        $med['duree_rdv'] = $duree;
        $message = 'Availability added.';
    }
}
$dispos = $pdo->prepare('SELECT * FROM disponibilites WHERE id_medecin=? ORDER BY jour_semaine, heure_debut');
$dispos->execute([$id_medecin]);
$dispos = $dispos->fetchAll();
?>
<div class="card">
    <div class="section-title"><h1>Availability - <?php echo e($med['prenom'].' '.$med['nom']); ?></h1></div>
    <?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <?php foreach ($erreurs as $e): ?><div class="alert alert-error"><?php echo e($e); ?></div><?php endforeach; ?>
    <form method="post" class="form-grid">
        <div><label>Day</label><select name="jour_semaine" required>
            <option value="">-- Choose --</option>
            <?php for($i=1;$i<=7;$i++): ?><option value="<?php echo $i; ?>"><?php echo e(jour_nom($i)); ?></option><?php endfor; ?>
        </select></div>
        <div><label>Start time</label><input type="time" name="heure_debut" required></div>
        <div><label>End time</label><input type="time" name="heure_fin" required></div>
        <div><label>Appointment duration (minutes)</label><input type="number" name="duree_rdv" value="<?php echo e($med['duree_rdv']); ?>" min="10" step="5"></div>
        <div><label>&nbsp;</label><button type="submit">Add</button></div>
    </form>
    <h3>Saved availability</h3>
    <table><tr><th>Day</th><th>Start</th><th>End</th><th>Action</th></tr>
    <?php foreach ($dispos as $d): ?><tr>
        <td><?php echo e(jour_nom($d['jour_semaine'])); ?></td>
        <td><?php echo e(substr($d['heure_debut'],0,5)); ?></td>
        <td><?php echo e(substr($d['heure_fin'],0,5)); ?></td>
        <td><a class="btn btn-danger" href="disponibilites.php?id=<?php echo $id_medecin; ?>&supprimer=<?php echo $d['id']; ?>" onclick="return confirm('Delete ?');">Delete</a></td>
    </tr><?php endforeach; ?></table>
    <p><a class="btn btn-secondary" href="liste.php">Back</a></p>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

