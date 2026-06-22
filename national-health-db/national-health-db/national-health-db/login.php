<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::check()) {
    redirect('/' . Auth::role() . '/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        flashErrors(['Please enter both your email and password.']);
        redirect('/login.php');
    }

    $user = User::login($email, $password);
    if (!$user) {
        flashErrors(['Incorrect email or password.']);
        redirect('/login.php');
    }

    Auth::login($user);
    redirect('/' . $user->getRole() . '/dashboard.php');
}

$pageTitle = 'Sign in';
require_once __DIR__ . '/includes/public_header.php';
$errors = getFlashErrors();
?>
<section class="auth-section">
    <div class="auth-card">
        <h2>Welcome back</h2>
        <p class="muted">Sign in to access your dashboard.</p>

        <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/login.php" class="form" novalidate>
            <label class="field">
                <span>Email address</span>
                <input type="email" name="email" required autofocus value="<?= sanitize($_POST['email'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Password</span>
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <p class="muted small auth-switch">Don't have an account? <a href="<?= BASE_URL ?>/register.php">Create one</a></p>

        <details class="demo-hint">
            <summary>Demo accounts (after running seed.php)</summary>
            <ul>
                <li><strong>Admin:</strong> admin@health.gov.eg / Admin@123</li>
                <li><strong>Doctor:</strong> hany.fathy@health.gov.eg / Doctor@123</li>
                <li><strong>Patient:</strong> mona.elsayed@example.com / Patient@123</li>
            </ul>
        </details>
    </div>
</section>
<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
