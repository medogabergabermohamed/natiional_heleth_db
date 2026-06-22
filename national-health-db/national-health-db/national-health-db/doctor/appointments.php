<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('doctor');

/** @var Doctor $doctor */
$doctor = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor->updateAppointmentStatus((int) $_POST['appointment_id'], $_POST['status']);
    flash('success', 'Appointment updated.');
    redirect('/doctor/appointments.php');
}

$appointments = $doctor->getPendingAppointments();

$pageTitle = 'Appointments';
$activeNav = 'appts';
require_once __DIR__ . '/../includes/app_header.php';
?>
<?php if (!$appointments): ?>
<div class="empty-state"><span class="nav-icon" data-icon="calendar"></span><p>No appointments booked with you yet.</p></div>
<?php else: ?>
<div class="table-wrap">
<table class="data-table">
    <thead><tr><th>Patient</th><th>National ID</th><th>Date</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td><?= sanitize($a['patient_name']) ?></td>
            <td><?= sanitize($a['national_id'] ?? '—') ?></td>
            <td><?= formatDateTime($a['appointment_date']) ?></td>
            <td class="muted"><?= sanitize($a['reason'] ?? '—') ?></td>
            <td><?= statusBadge($a['status']) ?></td>
            <td>
                <?php if ($a['status'] === 'pending'): ?>
                <form method="post" class="inline-actions"><input type="hidden" name="appointment_id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="status" value="confirmed"><button class="btn btn-sm btn-primary">Confirm</button></form>
                <form method="post" class="inline-actions"><input type="hidden" name="appointment_id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="status" value="cancelled"><button class="btn btn-sm btn-outline-coral">Decline</button></form>
                <?php elseif ($a['status'] === 'confirmed'): ?>
                <form method="post" class="inline-actions"><input type="hidden" name="appointment_id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="status" value="completed"><button class="btn btn-sm btn-primary">Mark completed</button></form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
