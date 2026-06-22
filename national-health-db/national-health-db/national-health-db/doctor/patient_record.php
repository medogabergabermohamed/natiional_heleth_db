<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Auth::requireRole('doctor');

/** @var Doctor $doctor */
$doctor = currentUser();

$patientId = (int) ($_GET['id'] ?? 0);
$patientRow = $doctor->findPatient($patientId);
if (!$patientRow) {
    flashErrors(['Patient not found.']);
    redirect('/doctor/search_patient.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_record') {
        $result = $doctor->addRecord(['patient_id' => $patientId] + $_POST);
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'New visit added to the record.');
    } elseif ($action === 'add_prescription') {
        $result = $doctor->addPrescription((int) $_POST['record_id'], $_POST);
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'Prescription added.');
    } elseif ($action === 'update_diagnosis') {
        $result = $doctor->updateDiagnosis((int) $_POST['record_id'], $_POST['diagnosis'] ?? '', $_POST['notes'] ?? '');
        if (!$result['success']) flashErrors($result['errors']);
        else flash('success', 'Diagnosis updated.');
    }
    redirect('/doctor/patient_record.php?id=' . $patientId);
}

$records = $doctor->getPatientRecords($patientId);

$pageTitle = 'Patient Record';
$activeNav = 'search';
require_once __DIR__ . '/../includes/app_header.php';
?>
<div class="card patient-info-card">
    <div class="record-avatar" style="width:48px;height:48px;font-size:20px"><?= strtoupper(substr($patientRow['name'], 0, 1)) ?></div>
    <div>
        <h3 style="margin:0"><?= sanitize($patientRow['name']) ?></h3>
        <p class="muted small" style="margin:4px 0 0">National ID: <?= sanitize($patientRow['national_id'] ?? '—') ?> · <?= sanitize($patientRow['email']) ?><?= $patientRow['phone'] ? ' · ' . sanitize($patientRow['phone']) : '' ?></p>
    </div>
</div>

<div class="card" style="margin:20px 0">
    <h3 style="margin-top:0">Add a new visit / diagnosis</h3>
    <form method="post" action="<?= BASE_URL ?>/doctor/patient_record.php?id=<?= $patientId ?>" class="form-grid">
        <input type="hidden" name="action" value="add_record">
        <label class="field"><span>Diagnosis</span><input type="text" name="diagnosis" required minlength="2"></label>
        <label class="field"><span>Visit date</span><input type="date" name="visit_date" required value="<?= date('Y-m-d') ?>"></label>
        <label class="field field-wide"><span>Notes (optional)</span><textarea name="notes" rows="2"></textarea></label>
        <div class="field field-wide"><button type="submit" class="btn btn-primary">Save visit</button></div>
    </form>
</div>

<h3>Records you've written for this patient</h3>
<p class="muted small">For security, only diagnoses written by you are shown here — never another doctor's notes.</p>

<?php if (!$records): ?>
<div class="empty-state"><span class="nav-icon" data-icon="file"></span><p>No records yet — add the first visit above.</p></div>
<?php else: foreach ($records as $r): ?>
<div class="record-block">
    <div class="record-block-head">
        <strong><?= sanitize($r['diagnosis']) ?></strong>
        <span class="muted small"><?= formatDate($r['visit_date']) ?></span>
    </div>
    <?php if ($r['notes']): ?><p class="muted"><?= sanitize($r['notes']) ?></p><?php endif; ?>

    <?php if ($r['prescriptions']): ?>
    <div class="rx-list">
        <?php foreach ($r['prescriptions'] as $rx): ?>
        <div class="rx-pill"><span class="nav-icon" data-icon="pill"></span><span><?= sanitize($rx['medication_name']) ?> — <?= sanitize($rx['dosage']) ?><?= $rx['instructions'] ? ' · ' . sanitize($rx['instructions']) : '' ?></span></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <details class="inline-form-toggle">
        <summary>+ Add prescription</summary>
        <form method="post" action="<?= BASE_URL ?>/doctor/patient_record.php?id=<?= $patientId ?>" class="form-grid">
            <input type="hidden" name="action" value="add_prescription">
            <input type="hidden" name="record_id" value="<?= (int) $r['id'] ?>">
            <label class="field"><span>Medication name</span><input type="text" name="medication_name" required></label>
            <label class="field"><span>Dosage</span><input type="text" name="dosage" required placeholder="e.g. 500mg twice daily"></label>
            <label class="field field-wide"><span>Instructions (optional)</span><input type="text" name="instructions"></label>
            <div class="field field-wide"><button type="submit" class="btn btn-sm btn-primary">Add prescription</button></div>
        </form>
    </details>

    <details class="inline-form-toggle">
        <summary>✎ Edit diagnosis</summary>
        <form method="post" action="<?= BASE_URL ?>/doctor/patient_record.php?id=<?= $patientId ?>" class="form-grid">
            <input type="hidden" name="action" value="update_diagnosis">
            <input type="hidden" name="record_id" value="<?= (int) $r['id'] ?>">
            <label class="field"><span>Diagnosis</span><input type="text" name="diagnosis" required value="<?= sanitize($r['diagnosis']) ?>"></label>
            <label class="field field-wide"><span>Notes</span><textarea name="notes" rows="2"><?= sanitize($r['notes'] ?? '') ?></textarea></label>
            <div class="field field-wide"><button type="submit" class="btn btn-sm btn-primary">Update</button></div>
        </form>
    </details>
</div>
<?php endforeach; endif; ?>

<?php require_once __DIR__ . '/../includes/app_footer.php'; ?>
