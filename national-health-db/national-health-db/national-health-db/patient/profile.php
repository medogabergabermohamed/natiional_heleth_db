<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('patient');

/** @var Patient $patient */
$patient = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $patient->updateProfile($_POST);
    if (!$result['success']) {
        flashErrors($result['errors']);
    } else {
        flash('success', 'Profile updated.');
    }
    redirect('/patient/profile.php');
}

$pageTitle = 'My Profile';
$activeNav = 'profile';
require_once __DIR__ . '/../includes/app_header.php';
?>
<div class="card" style="max-width:520px">
    <h3 style="margin-top:0">Personal information</h3>
    <form method="post" action="<?= BASE_URL ?>/patient/profile.php" class="form">
        <label class="field"><span>Full name</span><input type="text" name="name" required minlength="3" value="<?= sanitize($patient->getName()) ?>"></label>
        <label class="field"><span>Email address</span><input type="email" name="email" required value="<?= sanitize($patient->getEmail()) ?>"></label>
        <label class="field"><span>National ID</span><input type="text" value="<?= sanitize($patient->getNationalId() ?? '') ?>" disabled></label>
        <label class="field"><span>New password <span class="muted small">(leave blank to keep current)</span></span><input type="password" name="password" minlength="6"></label>
        <button type="submit" class="btn btn-primary">Save changes</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
