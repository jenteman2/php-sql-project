<?php
$titre = 'Login';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    if ($email === '' || $mot_de_passe === '') {
        $erreurs[] = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            if ($user['role'] === 'admin') {
                redirect('/cabinet_medical/admin/dashboard.php');
            } elseif ($user['role'] === 'medecin') {
                redirect('/cabinet_medical/medecin/planning.php');
            } else {
                redirect('/cabinet_medical/patient/profil.php');
            }
        } else {
            $erreurs[] = 'Incorrect email or password.';
        }
    }
}
?>
<div class="auth-wrap">
    <div class="auth-side">
        <img src="/cabinet_medical/assets/images/doctor-team.jpg" alt="Medical team">
        <div class="auth-side-content">
            <h2>Welcome</h2>
            <p>Access your account to manage appointments and track your healthcare journey.</p>
        </div>
    </div>
    <div class="auth-form">
        <h1>Login</h1>
        <p class="subtitle">Log in to your account</p>
        <?php foreach ($erreurs as $e): ?><div class="alert alert-error"><?php echo e($e); ?></div><?php endforeach; ?>
        <form method="post" class="form-grid">
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" required placeholder="you@example.com"></div>
            <div class="form-group"><label>Password</label><input type="password" name="mot_de_passe" required placeholder="Your password"></div>
            <div><button type="submit">Log in</button></div>
        </form>

        <p class="small mt-1">No account yet? <a href="/cabinet_medical/inscription.php">Sign up</a></p>
        <p class="small">Demo: admin@cabinet.test / doctor1@cabinet.test / patient1@cabinet.test — password: <code>password</code></p>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>