<?php
$titre = 'Home - Medical Clinic';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$specialites = $pdo->query("SELECT s.id, s.libelle, s.description, COUNT(m.id) AS nb_medecins
    FROM specialites s LEFT JOIN medecins m ON m.id_specialite = s.id AND m.actif = 1
    GROUP BY s.id ORDER BY s.libelle")->fetchAll();

$medecins = $pdo->query("SELECT u.nom, u.prenom, s.libelle AS specialite
    FROM medecins m
    JOIN utilisateurs u ON u.id = m.id_utilisateur
    JOIN specialites s ON s.id = m.id_specialite
    WHERE m.actif = 1
    ORDER BY s.libelle, u.nom, u.prenom")->fetchAll();
?>
<section class="hero">
    <img class="hero-bg" src="/cabinet_medical/assets/images/hero-medical.jpg" alt="Medical clinic">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">Your health, our priority</div>
        <h1>Take care of your health with ease</h1>
        <p>Browse our doctors, discover our specialties, and book appointments online in just a few clicks. Simple, fast, and secure care.</p>
        <div class="hero-actions">
            <?php if (!est_connecte()): ?>
                <a class="btn btn-light" href="/cabinet_medical/inscription.php">Create an account</a>
                <a class="btn btn-outline-light" href="/cabinet_medical/login.php">Log in</a>
            <?php elseif (a_role('patient')): ?>
                <a class="btn btn-light" href="/cabinet_medical/patient/prendre_rdv.php">Book appointment</a>
                <a class="btn btn-outline-light" href="/cabinet_medical/patient/mes_rendez_vous.php">My Appointments</a>
            <?php elseif (a_role('medecin')): ?>
                <a class="btn btn-light" href="/cabinet_medical/medecin/planning.php">View my schedule</a>
            <?php elseif (a_role('admin')): ?>
                <a class="btn btn-light" href="/cabinet_medical/admin/dashboard.php">Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="card">
    <div class="section-title"><h2>Why choose our clinic</h2></div>
    <div class="feature-grid">
        <div class="feature">
            <div class="feature-icon">&#128197;</div>
            <h3>Online booking</h3>
            <p>Book an available slot with the doctor of your choice, anytime.</p>
        </div>
        <div class="feature">
            <div class="feature-icon">&#129658;</div>
            <h3>Qualified doctors</h3>
            <p>A team of experienced specialists to support you every day.</p>
        </div>
        <div class="feature">
            <div class="feature-icon">&#128274;</div>
            <h3>Secure follow-up</h3>
            <p>Manage your requests and view your appointment history with confidence.</p>
        </div>
    </div>
</div>
<div class="card">
    <div class="section-title"><h2>Our specialties</h2></div>
    <?php if (!$specialites): ?>
        <p class="text-muted">No specialties registered yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Specialty</th><th>Description</th><th>Available doctors</th></tr>
                <?php foreach ($specialites as $s): ?>
                    <tr>
                        <!-- e() escapes data to prevent HTML/script injection. -->
                        <td><strong><?php echo e($s['libelle']); ?></strong></td>
                        <td><?php echo e($s['description']); ?></td>
                        <td><span class="badge badge-success"><?php echo e($s['nb_medecins']); ?> doctor(s)</span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="section-title"><h2>Our doctors</h2></div>
    <?php if (!$medecins): ?>
        <p class="text-muted">No doctors available at the moment.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <tr><th>Doctor</th><th>Specialty</th></tr>
                <?php foreach ($medecins as $m): ?>
                    <tr>
                        <td><strong>Dr. <?php echo e($m['prenom'] . ' ' . $m['nom']); ?></strong></td>
                        <td><?php echo e($m['specialite']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
