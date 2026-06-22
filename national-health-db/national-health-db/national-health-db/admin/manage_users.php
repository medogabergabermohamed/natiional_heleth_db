<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('admin');

/** @var Admin $admin */
$admin = currentUser();
$hospitalModel = new Hospital();
$hospitals = $hospitalModel->all('name ASC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $result = $admin->deleteUser((int) $_POST['user_id']);
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'User deleted.');
    } elseif ($action === 'add_doctor') {
        $result = $admin->addDoctor($_POST);
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'Doctor account created.');
    } elseif ($action === 'add_patient') {
        $result = $admin->addPatient($_POST);
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'Patient account created.');
    }
    redirect('/admin/manage_users.php');
}

$roleFilter = $_GET['role'] ?? null;
$search = trim($_GET['q'] ?? '');
$users = $admin->getAllUsers($roleFilter ?: null, $search ?: null);

$pageTitle = 'Manage Users';
$activeNav = 'users';
require_once __DIR__ . '/../includes/app_header.php';
?>

<details class="inline-form-toggle inline-form-toggle-card">
    <summary>+ Add a new doctor or patient</summary>
    <div class="add-user-grid">
        <form method="post" action="<?= BASE_URL ?>/admin/manage_users.php" class="form-grid">
            <input type="hidden" name="action" value="add_doctor">
            <h4 class="field-wide">New doctor</h4>
            <label class="field"><span>Full name</span><input type="text" name="name" required minlength="3"></label>
            <label class="field"><span>National ID</span><input type="text" name="national_id" required pattern="\d{14}" maxlength="14"></label>
            <label class="field"><span>Email</span><input type="email" name="email" required></label>
            <label class="field"><span>Phone</span><input type="text" name="phone"></label>
            <label class="field"><span>Password</span><input type="password" name="password" required minlength="6"></label>
            <label class="field"><span>Confirm password</span><input type="password" name="password_confirm" required minlength="6"></label>
            <label class="field"><span>Hospital</span>
                <select name="hospital_id" required>
                    <option value="">Select hospital</option>
                    <?php foreach ($hospitals as $h): ?><option value="<?= (int) $h['id'] ?>"><?= sanitize($h['name']) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="field"><span>Specialization</span><input type="text" name="specialization" required></label>
            <div class="field field-wide"><button type="submit" class="btn btn-primary">Create doctor account</button></div>
        </form>

        <form method="post" action="<?= BASE_URL ?>/admin/manage_users.php" class="form-grid">
            <input type="hidden" name="action" value="add_patient">
            <h4 class="field-wide">New patient</h4>
            <label class="field"><span>Full name</span><input type="text" name="name" required minlength="3"></label>
            <label class="field"><span>National ID</span><input type="text" name="national_id" required pattern="\d{14}" maxlength="14"></label>
            <label class="field"><span>Email</span><input type="email" name="email" required></label>
            <label class="field"><span>Phone</span><input type="text" name="phone"></label>
            <label class="field"><span>Password</span><input type="password" name="password" required minlength="6"></label>
            <label class="field"><span>Confirm password</span><input type="password" name="password_confirm" required minlength="6"></label>
            <div class="field field-wide"><button type="submit" class="btn btn-primary">Create patient account</button></div>
        </form>
    </div>
</details>

<form method="get" action="<?= BASE_URL ?>/admin/manage_users.php" class="search-bar" style="margin-top:20px">
    <input type="text" name="q" placeholder="Search by name, email, or national ID…" value="<?= sanitize($search) ?>">
    <select name="role">
        <option value="">All roles</option>
        <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="doctor" <?= $roleFilter === 'doctor' ? 'selected' : '' ?>>Doctor</option>
        <option value="patient" <?= $roleFilter === 'patient' ? 'selected' : '' ?>>Patient</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
</form>

<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Name</th><th>Role</th><th>National ID</th><th>Email</th><th>Hospital</th><th>Joined</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= sanitize($u['name']) ?></td>
            <td><?= roleBadge($u['role']) ?></td>
            <td><?= sanitize($u['national_id'] ?? '—') ?></td>
            <td><?= sanitize($u['email']) ?></td>
            <td class="muted"><?= sanitize($u['hospital_name'] ?? '—') ?></td>
            <td class="muted"><?= formatDate($u['created_at']) ?></td>
            <td>
                <?php if ((int) $u['id'] !== Auth::id()): ?>
                <form method="post" action="<?= BASE_URL ?>/admin/manage_users.php" onsubmit="return confirm('Delete this account permanently?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-coral">Delete</button>
                </form>
                <?php else: ?>
                <span class="muted small">(you)</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
