<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('patient');

/** @var Patient $patient */
$patient = currentUser();
$stats = $patient->getDashboardStats();

$pageTitle = 'Overview';
$activeNav = 'dashboard';
require_once __DIR__ . '/../includes/app_header.php';
?>
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-label">Medical records</span>
        <span class="stat-value"><?= $stats['total_records'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Prescriptions</span>
        <span class="stat-value"><?= $stats['total_prescriptions'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Upcoming appointments</span>
        <span class="stat-value"><?= $stats['upcoming_appointments'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Last visit</span>
        <span class="stat-value stat-value-sm"><?= formatDate($stats['last_visit']) ?></span>
    </div>
</div>

<div class="quick-links">
    <a class="quick-link" href="<?= BASE_URL ?>/patient/medical_history.php">
        <span class="nav-icon" data-icon="file"></span>
        <div><strong>Medical History</strong><span class="muted small">View your full record timeline</span></div>
    </a>
    <a class="quick-link" href="<?= BASE_URL ?>/patient/prescriptions.php">
        <span class="nav-icon" data-icon="pill"></span>
        <div><strong>Prescriptions</strong><span class="muted small">See every medication issued to you</span></div>
    </a>
    <a class="quick-link" href="<?= BASE_URL ?>/patient/appointments.php">
        <span class="nav-icon" data-icon="calendar"></span>
        <div><strong>Book an Appointment</strong><span class="muted small">Choose a doctor and a time</span></div>
    </a>
    <a class="quick-link" href="<?= BASE_URL ?>/patient/profile.php">
        <span class="nav-icon" data-icon="user"></span>
        <div><strong>My Profile</strong><span class="muted small">Update your personal information</span></div>
    </a>
</div>

<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
