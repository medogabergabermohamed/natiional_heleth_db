<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::check()) {
    redirect('/' . Auth::role() . '/dashboard.php');
}

$hospital = new Hospital();
$hospitals = $hospital->all('name ASC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = User::register($_POST);
    if (!$result['success']) {
        flashErrors($result['errors']);
        $_SESSION['old'] = $_POST;
        redirect('/register.php');
    }
    flash('success', 'Account created! You can now sign in.');
    redirect('/login.php');
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$pageTitle = 'Create account';
require_once __DIR__ . '/includes/public_header.php';
$errors = getFlashErrors();
?>
<section class="auth-section">
    <div class="auth-card auth-card-wide">
        <h2>Create your account</h2>
        <p class="muted">Register as a patient to manage your health record, or as a doctor to start treating patients.</p>

        <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/register.php" class="form" novalidate id="register-form">
            <div class="role-toggle">
                <label class="role-toggle-option">
                    <input type="radio" name="role" value="patient" <?= ($old['role'] ?? 'patient') === 'patient' ? 'checked' : '' ?>>
                    <span>I'm a patient</span>
                </label>
                <label class="role-toggle-option">
                    <input type="radio" name="role" value="doctor" <?= ($old['role'] ?? '') === 'doctor' ? 'checked' : '' ?>>
                    <span>I'm a doctor</span>
                </label>
            </div>

            <div class="form-grid">
                <label class="field">
                    <span>Full name</span>
                    <input type="text" name="name" required minlength="3" value="<?= sanitize($old['name'] ?? '') ?>">
                </label>
                <label class="field">
                    <span>National ID (14 digits)</span>
                    <input type="text" name="national_id" required pattern="\d{14}" maxlength="14" value="<?= sanitize($old['national_id'] ?? '') ?>">
                </label>
                <label class="field">
                    <span>Email address</span>
                    <input type="email" name="email" required value="<?= sanitize($old['email'] ?? '') ?>">
                </label>
                <label class="field">
                    <span>Phone</span>
                    <input type="text" name="phone" value="<?= sanitize($old['phone'] ?? '') ?>">
                </label>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" required minlength="6">
                </label>
                <label class="field">
                    <span>Confirm password</span>
                    <input type="password" name="password_confirm" required minlength="6">
                </label>
            </div>

            <div id="doctor-fields" class="form-grid doctor-only-fields">
                <label class="field">
                    <span>Hospital</span>
                    <select name="hospital_id">
                        <option value="">Select a hospital</option>
                        <?php foreach ($hospitals as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= (int)($old['hospital_id'] ?? 0) === (int)$h['id'] ? 'selected' : '' ?>>
                            <?= sanitize($h['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Specialization</span>
                    <input type="text" name="specialization" placeholder="e.g. Cardiology" value="<?= sanitize($old['specialization'] ?? '') ?>">
                </label>
            </div>

            <p class="form-note">Passwords must match and be at least 6 characters. This is checked again on the server either way.</p>
            <button type="submit" class="btn btn-primary btn-block">Create account</button>
        </form>

        <p class="muted small auth-switch">Already have an account? <a href="<?= BASE_URL ?>/login.php">Sign in</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
