<?php
$titre = 'Doctors';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/header.php';
demander_role('admin');

$message = '';
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare('UPDATE medecins SET actif = 1 - actif WHERE id = ?')->execute([$id]);
    $message = 'Doctor status updated.';
}

$q = trim($_GET['q'] ?? '');

$sql = "SELECT m.*, u.nom, u.prenom, u.email, u.telephone, s.libelle AS specialite
    FROM medecins m
    JOIN utilisateurs u ON u.id = m.id_utilisateur
    JOIN specialites s ON s.id = m.id_specialite";
$params = [];
if ($q !== '') {
    $sql .= " WHERE u.nom LIKE ? OR u.prenom LIKE ? OR s.libelle LIKE ?";
    $like = "%$q%";
    $params = [$like, $like, $like];
}
$sql .= " ORDER BY u.nom, u.prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$medecins = $stmt->fetchAll();
?>
<div class="card">
    <div class="section-title"><h1>Doctor management</h1></div>
    <?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <div class="actions" style="margin-bottom:1rem;"><a class="btn" href="ajouter.php">Add a doctor</a></div>
    <form method="get" class="form-grid" style="margin-bottom:1rem;">
        <div class="form-group"><input type="text" name="q" placeholder="Search by name or specialty" value="<?php echo e($q); ?>"></div>
        <div class="form-group form-actions"><button type="submit">Search</button></div>
    </form>

    <div class="table-wrap"><table><tr><th>Last name</th><th>Specialty</th><th>Contact</th><th>Status</th><th>Actions</th></tr>
    <?php foreach ($medecins as $m): ?><tr>
        <td><strong>Dr. <?php echo e($m['prenom'].' '.$m['nom']); ?></strong></td>
        <td><?php echo e($m['specialite']); ?></td>
        <td><?php echo e($m['email']); ?><br><span class="small"><?php echo e($m['telephone']); ?></span></td>
        <td><?php echo $m['actif'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-muted">Inactive</span>'; ?></td>
        <td class="actions">
            <a class="btn btn-secondary btn-sm" href="modifier.php?id=<?php echo $m['id']; ?>">Edit</a>
            <!-- Manage weekly availability. -->
            <a class="btn btn-secondary btn-sm" href="disponibilites.php?id=<?php echo $m['id']; ?>">Availability</a>
            <!-- Activate/deactivate doctor. -->
            <a class="btn btn-sm <?php echo $m['actif'] ? 'btn-danger' : 'btn-success'; ?>" href="liste.php?toggle=<?php echo $m['id']; ?>"><?php echo $m['actif'] ? 'Deactivate' : 'Activate'; ?></a>
        </td>
    </tr><?php endforeach; ?></table></div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; // Close layout ?>
