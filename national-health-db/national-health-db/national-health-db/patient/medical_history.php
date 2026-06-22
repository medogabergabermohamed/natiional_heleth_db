<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('patient');

/** @var Patient $patient */
$patient = currentUser();
$records = $patient->getMyRecords(); // scoped to patient_id = $this->id only

$pageTitle = 'Medical History';
$activeNav = 'history';
require_once __DIR__ . '/../includes/app_header.php';
?>
<p class="muted" style="margin-bottom:20px">Your complete visit timeline — visible only to you and the doctors who treated you.</p>

<?php if (!$records): ?>
<div class="empty-state">
    <span class="nav-icon" data-icon="file"></span>
    <p>No medical records yet. They'll appear here after your first visit.</p>
</div>
<?php else: ?>
<div class="timeline">
    <?php foreach ($records as $r): ?>
    <div class="timeline-item">
        <div class="timeline-marker"></div>
        <div class="timeline-card">
            <div class="timeline-card-head">
                <strong><?= sanitize($r['diagnosis']) ?></strong>
                <span class="muted small"><?= formatDate($r['visit_date']) ?></span>
            </div>
            <p class="muted small">Dr. <?= sanitize($r['doctor_name']) ?><?= $r['specialization'] ? ' · ' . sanitize($r['specialization']) : '' ?></p>
            <?php if ($r['notes']): ?><p><?= sanitize($r['notes']) ?></p><?php endif; ?>
            <?php if ($r['prescriptions']): ?>
            <div class="rx-list">
                <?php foreach ($r['prescriptions'] as $rx): ?>
                <div class="rx-pill">
                    <span class="nav-icon" data-icon="pill"></span>
                    <span><?= sanitize($rx['medication_name']) ?> — <?= sanitize($rx['dosage']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
