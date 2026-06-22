<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('admin');

/** @var Admin $admin */
$admin = currentUser();
$stats = $admin->getDashboardStats();
$maxDisease = $stats['disease_breakdown'] ? max(array_column($stats['disease_breakdown'], 'total')) : 1;

$pageTitle = 'Overview';
$activeNav = 'dashboard';
require_once __DIR__ . '/../includes/app_header.php';
?>
<div class="stat-grid stat-grid-5">
    <div class="stat-card"><span class="stat-label">Doctors</span><span class="stat-value"><?= $stats['total_doctors'] ?></span></div>
    <div class="stat-card"><span class="stat-label">Patients</span><span class="stat-value"><?= $stats['total_patients'] ?></span></div>
    <div class="stat-card"><span class="stat-label">Hospitals</span><span class="stat-value"><?= $stats['total_hospitals'] ?></span></div>
    <div class="stat-card"><span class="stat-label">Records</span><span class="stat-value"><?= $stats['total_records'] ?></span></div>
    <div class="stat-card"><span class="stat-label">Prescriptions</span><span class="stat-value"><?= $stats['total_prescriptions'] ?></span></div>
</div>

<div class="card" style="margin:24px 0">
    <h3 style="margin-top:0">Disease breakdown (network-wide)</h3>
    <?php if (!$stats['disease_breakdown']): ?>
    <p class="muted">No diagnoses recorded yet.</p>
    <?php else: ?>
    <div class="bar-chart">
        <?php foreach ($stats['disease_breakdown'] as $d): $pct = round(($d['total'] / $maxDisease) * 100); ?>
        <div class="bar-row">
            <span class="bar-label"><?= sanitize($d['diagnosis']) ?></span>
            <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div>
            <span class="bar-count"><?= (int) $d['total'] ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<h3>Recent records across the network</h3>
<?php if (!$stats['recent_records']): ?>
<div class="empty-state"><span class="nav-icon" data-icon="file"></span><p>No records yet.</p></div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Patient</th><th>Doctor</th><th>Diagnosis</th><th>Date</th></tr></thead>
    <tbody>
        <?php foreach ($stats['recent_records'] as $r): ?>
        <tr><td><?= sanitize($r['patient_name']) ?></td><td>Dr. <?= sanitize($r['doctor_name']) ?></td><td><?= sanitize($r['diagnosis']) ?></td><td class="muted"><?= formatDate($r['visit_date']) ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
