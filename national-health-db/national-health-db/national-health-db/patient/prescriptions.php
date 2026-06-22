<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('patient');

/** @var Patient $patient */
$patient = currentUser();
$prescriptions = $patient->getMyPrescriptions();

$pageTitle = 'Prescriptions';
$activeNav = 'rx';
require_once __DIR__ . '/../includes/app_header.php';
?>
<p class="muted" style="margin-bottom:20px">Every e-prescription issued to you, most recent first.</p>

<?php if (!$prescriptions): ?>
<div class="empty-state">
    <span class="nav-icon" data-icon="pill"></span>
    <p>No prescriptions yet.</p>
</div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Medication</th><th>Dosage</th><th>Instructions</th><th>For diagnosis</th><th>Doctor</th><th>Date</th></tr></thead>
    <tbody>
        <?php foreach ($prescriptions as $rx): ?>
        <tr>
            <td><strong><?= sanitize($rx['medication_name']) ?></strong></td>
            <td><?= sanitize($rx['dosage']) ?></td>
            <td class="muted"><?= sanitize($rx['instructions'] ?? '—') ?></td>
            <td><?= sanitize($rx['diagnosis']) ?></td>
            <td>Dr. <?= sanitize($rx['doctor_name']) ?></td>
            <td class="muted"><?= formatDate($rx['prescribed_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
