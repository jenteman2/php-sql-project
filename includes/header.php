<?php
require_once __DIR__ . '/fonctions.php';
$user = utilisateur();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titre ?? 'Medical Clinic'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cabinet_medical/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="/cabinet_medical/index.php">
            <span class="brand-icon">+</span>
            <span>Medical Clinic</span>
        </a>
        <nav>
            <a href="/cabinet_medical/index.php">Home</a>

            <?php if (!est_connecte()): ?>
                <a href="/cabinet_medical/inscription.php">Sign Up</a>
                <a href="/cabinet_medical/login.php" class="nav-cta">Login</a>
            <?php elseif (a_role('admin')): ?>
                <a href="/cabinet_medical/admin/dashboard.php">Dashboard</a>
                <a href="/cabinet_medical/admin/medecins/liste.php">Doctors</a>
                <a href="/cabinet_medical/admin/specialites/liste.php">Specialties</a>
                <a href="/cabinet_medical/admin/rendez_vous/liste.php">Appointments</a>
                <span class="user"><?php echo e($user['prenom'] . ' ' . $user['nom']); ?></span>
                <a href="/cabinet_medical/logout.php">Logout</a>
            <?php elseif (a_role('medecin')): ?>
                <a href="/cabinet_medical/medecin/planning.php">My Schedule</a>
                <span class="user">Dr. <?php echo e($user['prenom'] . ' ' . $user['nom']); ?></span>
                <a href="/cabinet_medical/logout.php">Logout</a>
            <?php elseif (a_role('patient')): ?>
                <a href="/cabinet_medical/patient/profil.php">My Account</a>
                <a href="/cabinet_medical/patient/prendre_rdv.php">Book Appointment</a>
                <a href="/cabinet_medical/patient/mes_rendez_vous.php">My Appointments</a>
                <span class="user"><?php echo e($user['prenom'] . ' ' . $user['nom']); ?></span>
                <a href="/cabinet_medical/logout.php">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
