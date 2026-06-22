<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('patient');

/** @var Patient $patient */
$patient = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'cancel') {
        $patient->cancelAppointment((int) $_POST['appointment_id']);
        flash('success', 'Appointment cancelled.');
    } else {
        $result = $patient->bookAppointment($_POST);
        if (!$result['success']) {
            flashErrors($result['errors']);
        } else {
            flash('success', 'Appointment request sent.');
        }
    }
    redirect('/patient/appointments.php');
}

$hospitalModel = new Hospital();
$doctors = $hospitalModel->getAllDoctorsWithHospital();
$appointments = $patient->getMyAppointments();

$pageTitle = 'Appointments';
$activeNav = 'appts';
require_once __DIR__ . '/../includes/app_header.php';
?>

<div class="card" style="margin-bottom:24px">
    <h3 style="margin-top:0">Book a new appointment</h3>
    <form method="post" action="<?= BASE_URL ?>/patient/appointments.php" class="form-grid">
        <label class="field">
            <span>Doctor</span>
            <select name="doctor_id" required>
                <option value="">Select a doctor</option>
                <?php foreach ($doctors as $d): ?>
                <option value="<?= (int) $d['id'] ?>">Dr. <?= sanitize($d['name']) ?> — <?= sanitize($d['specialization'] ?? 'General') ?><?= $d['hospital_name'] ? ' · ' . sanitize($d['hospital_name']) : '' ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            <span>Date &amp; time</span>
            <input type="datetime-local" name="appointment_date" required min="<?= date('Y-m-d\TH:i') ?>">
        </label>
        <label class="field field-wide">
            <span>Reason (optional)</span>
            <input type="text" name="reason" placeholder="e.g. Follow-up checkup">
        </label>
        <div class="field field-wide">
            <button type="submit" class="btn btn-primary">Request appointment</button>
        </div>
    </form>
</div>

<h3>Your appointments</h3>
<?php if (!$appointments): ?>
<div class="empty-state">
    <span class="nav-icon" data-icon="calendar"></span>
    <p>No appointments booked yet.</p>
</div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Doctor</th><th>Date</th><th>Reason</th><th>Status</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td>Dr. <?= sanitize($a['doctor_name']) ?><br><span class="muted small"><?= sanitize($a['specialization'] ?? '') ?></span></td>
            <td><?= formatDateTime($a['appointment_date']) ?></td>
            <td class="muted"><?= sanitize($a['reason'] ?? '—') ?></td>
            <td><?= statusBadge($a['status']) ?></td>
            <td>
                <?php if (in_array($a['status'], ['pending', 'confirmed'], true)): ?>
                <form method="post" action="<?= BASE_URL ?>/patient/appointments.php" onsubmit="return confirm('Cancel this appointment?')">
                    <input type="hidden" name="action" value="cancel">
                    <input type="hidden" name="appointment_id" value="<?= (int) $a['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-coral">Cancel</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
