<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('doctor');

/** @var Doctor $doctor */
$doctor = currentUser();
$stats = $doctor->getDashboardStats();

$pageTitle = 'Overview';
$activeNav = 'dashboard';
require_once __DIR__ . '/../includes/app_header.php';
?>
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-label">My patients</span>
        <span class="stat-value"><?= $stats['total_patients'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Records written</span>
        <span class="stat-value"><?= $stats['total_records'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pending appointments</span>
        <span class="stat-value"><?= $stats['pending_appointments'] ?></span>
    </div>
</div>

<div class="card" style="margin:24px 0">
    <h3 style="margin-top:0">Find a patient</h3>
    <p class="muted">Search by national ID, name, or email to view history or write a new diagnosis.</p>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/doctor/search_patient.php">Go to patient search →</a>
</div>

<h3>Recent records you've written</h3>
<?php if (!$stats['recent_records']): ?>
<div class="empty-state"><span class="nav-icon" data-icon="file"></span><p>No records yet.</p></div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Patient</th><th>Diagnosis</th><th>Visit date</th></tr></thead>
    <tbody>
        <?php foreach ($stats['recent_records'] as $r): ?>
        <tr><td><?= sanitize($r['patient_name']) ?></td><td><?= sanitize($r['diagnosis']) ?></td><td class="muted"><?= formatDate($r['visit_date']) ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
