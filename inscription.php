<?php
$titre = 'Sign Up';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$erreurs = [];
$succes = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $mot_de_passe === '') {
        $erreurs[] = 'All fields are required.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "The email address is not valid.";
    }
    if (strlen($mot_de_passe) < 6) {
        $erreurs[] = 'Password must be at least 6 characters.';
    }
    if ($mot_de_passe !== $confirmation) {
        $erreurs[] = 'Passwords do not match.';
    }
    if (!$erreurs) {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreurs[] = 'This email address is already in use.';
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, ?, "patient")');
            $stmt->execute([$nom, $prenom, $email, $telephone, $hash]);
            $succes = 'Account created successfully. You can now log in.';
        }
    }
}
?>
<div class="auth-wrap">
    <div class="auth-side">
        <img src="/cabinet_medical/assets/images/medical-care.jpg" alt="Medical care">
        <div class="auth-side-content">
            <h2>Join us</h2>
            <p>Create your patient account to easily book appointments with our specialists.</p>
        </div>
    </div>
    <div class="auth-form">
        <h1>Sign Up</h1>
        <p class="subtitle">Create your patient account</p>
        <?php foreach ($erreurs as $e): ?><div class="alert alert-error"><?php echo e($e); ?></div><?php endforeach; ?>
        <?php if ($succes): ?><div class="alert alert-success"><?php echo e($succes); ?> <a href="/cabinet_medical/login.php">Log in</a></div><?php endif; ?>
        <form method="post" class="form-grid two-col">
            <div class="form-group"><label>Last name</label><input type="text" name="nom" value="<?php echo e($_POST['nom'] ?? ''); ?>" required></div>
            <div class="form-group"><label>First name</label><input type="text" name="prenom" value="<?php echo e($_POST['prenom'] ?? ''); ?>" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="telephone" value="<?php echo e($_POST['telephone'] ?? ''); ?>" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="mot_de_passe" required></div>
            <div class="form-group"><label>Confirm password</label><input type="password" name="confirmation" required></div>
            <div><button type="submit">Create my account</button></div>
        </form>
        <p class="small mt-1">Already registered? <a href="/cabinet_medical/login.php">Log in</a></p>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>