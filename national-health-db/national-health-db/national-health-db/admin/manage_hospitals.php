<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('admin');

$hospitalModel = new Hospital();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        if (trim($_POST['name'] ?? '') === '') {
            flashErrors(['Hospital name is required.']);
        } else {
            $hospitalModel->insert([
                'name' => trim($_POST['name']),
                'address' => trim($_POST['address'] ?? '') ?: null,
                'phone' => trim($_POST['phone'] ?? '') ?: null,
            ]);
            flash('success', 'Hospital added.');
        }
    } elseif ($action === 'update') {
        $hospitalModel->update((int) $_POST['id'], [
            'name' => trim($_POST['name']),
            'address' => trim($_POST['address'] ?? '') ?: null,
            'phone' => trim($_POST['phone'] ?? '') ?: null,
        ]);
        flash('success', 'Hospital updated.');
    } elseif ($action === 'delete') {
        $hospitalModel->delete((int) $_POST['id']);
        flash('success', 'Hospital removed.');
    }
    redirect('/admin/manage_hospitals.php');
}

$hospitals = $hospitalModel->all('name ASC');

$pageTitle = 'Hospitals';
$activeNav = 'hospitals';
require_once __DIR__ . '/../includes/app_header.php';
?>
<details class="inline-form-toggle inline-form-toggle-card">
    <summary>+ Add a hospital</summary>
    <form method="post" action="<?= BASE_URL ?>/admin/manage_hospitals.php" class="form-grid">
        <input type="hidden" name="action" value="add">
        <label class="field"><span>Name</span><input type="text" name="name" required></label>
        <label class="field"><span>Phone</span><input type="text" name="phone"></label>
        <label class="field field-wide"><span>Address</span><input type="text" name="address"></label>
        <div class="field field-wide"><button type="submit" class="btn btn-primary">Add hospital</button></div>
    </form>
</details>

<div class="cards-list" style="margin-top:20px">
    <?php foreach ($hospitals as $h): $docCount = $hospitalModel->countDoctors((int) $h['id']); ?>
    <div class="card">
        <div class="record-block-head">
            <strong><?= sanitize($h['name']) ?></strong>
            <span class="badge badge-teal"><?= $docCount ?> doctor<?= $docCount === 1 ? '' : 's' ?></span>
        </div>
        <p class="muted small"><?= sanitize($h['address'] ?? 'No address on file') ?><?= $h['phone'] ? ' · ' . sanitize($h['phone']) : '' ?></p>
        <details class="inline-form-toggle">
            <summary>✎ Edit</summary>
            <form method="post" action="<?= BASE_URL ?>/admin/manage_hospitals.php" class="form-grid">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                <label class="field"><span>Name</span><input type="text" name="name" required value="<?= sanitize($h['name']) ?>"></label>
                <label class="field"><span>Phone</span><input type="text" name="phone" value="<?= sanitize($h['phone'] ?? '') ?>"></label>
                <label class="field field-wide"><span>Address</span><input type="text" name="address" value="<?= sanitize($h['address'] ?? '') ?>"></label>
                <div class="field field-wide" style="display:flex;gap:10px">
                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                </div>
            </form>
        </details>
        <form method="post" action="<?= BASE_URL ?>/admin/manage_hospitals.php" onsubmit="return confirm('Delete this hospital? Doctors there will be unassigned, not deleted.')" style="margin-top:8px">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
            <button type="submit" class="btn btn-sm btn-outline-coral">Delete hospital</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
