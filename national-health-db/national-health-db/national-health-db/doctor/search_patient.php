<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('doctor');

/** @var Doctor $doctor */
$doctor = currentUser();
$term = trim($_GET['q'] ?? '');
$results = $term !== '' ? $doctor->searchPatients($term) : [];

$pageTitle = 'Find Patient';
$activeNav = 'search';
require_once __DIR__ . '/../includes/app_header.php';
?>
<form method="get" action="<?= BASE_URL ?>/doctor/search_patient.php" class="search-bar">
    <input type="text" name="q" placeholder="Search by national ID, name, or email…" value="<?= sanitize($term) ?>" autofocus>
    <button type="submit" class="btn btn-primary">Search</button>
</form>

<?php if ($term === ''): ?>
<div class="empty-state"><span class="nav-icon" data-icon="search"></span><p>Enter a national ID, name, or email to find a patient.</p></div>
<?php elseif (!$results): ?>
<div class="empty-state"><span class="nav-icon" data-icon="search"></span><p>No patients matched "<?= sanitize($term) ?>".</p></div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Name</th><th>National ID</th><th>Email</th><th>Phone</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($results as $p): ?>
        <tr>
            <td><?= sanitize($p['name']) ?></td>
            <td><?= sanitize($p['national_id'] ?? '—') ?></td>
            <td><?= sanitize($p['email']) ?></td>
            <td><?= sanitize($p['phone'] ?? '—') ?></td>
            <td><a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/doctor/patient_record.php?id=<?= (int) $p['id'] ?>">View / Add Record</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
