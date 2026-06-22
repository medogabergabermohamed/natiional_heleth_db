<?php
/**
 * Run this ONCE in the browser after importing database/schema.sql:
 *   http://localhost/national-health-db/seed.php
 *
 * Creates a demo admin, two doctors, two patients, plus sample medical
 * records / prescriptions / an appointment, all with properly hashed
 * passwords (so no plaintext or precomputed hashes ever sit in the SQL
 * file). Safe to re-run — it skips anything that already exists.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$db = Database::getInstance()->getConnection();
$log = [];

function already(PDO $db, string $email): bool {
    $stmt = $db->prepare('SELECT id FROM users WHERE email = :e');
    $stmt->execute(['e' => $email]);
    return (bool) $stmt->fetch();
}

// 1) Admin (direct insert — admins are never created through the public
//    register form, by design, for security).
if (!already($db, 'admin@health.gov.eg')) {
    $stmt = $db->prepare('INSERT INTO users (name, email, password, role) VALUES (:n, :e, :p, "admin")');
    $stmt->execute(['n' => 'System Administrator', 'e' => 'admin@health.gov.eg', 'p' => password_hash('Admin@123', PASSWORD_DEFAULT)]);
    $log[] = 'Created admin: admin@health.gov.eg / Admin@123';
} else { $log[] = 'Admin already exists — skipped.'; }

$hospital = new Hospital();
$hospitals = $hospital->all('id ASC');
$h1 = $hospitals[0]['id'] ?? null;
$h2 = $hospitals[1]['id'] ?? null;

// 2) Doctors
if (!already($db, 'hany.fathy@health.gov.eg')) {
    $r = User::register([
        'name' => 'Dr. Hany Fathy', 'email' => 'hany.fathy@health.gov.eg',
        'password' => 'Doctor@123', 'password_confirm' => 'Doctor@123',
        'role' => 'doctor', 'national_id' => '29001011234567', 'phone' => '01012345678',
        'hospital_id' => $h1, 'specialization' => 'Internal Medicine',
    ]);
    $log[] = 'Created doctor: hany.fathy@health.gov.eg / Doctor@123 — ' . ($r['success'] ? 'ok' : implode(', ', $r['errors']));
} else { $log[] = 'Dr. Hany Fathy already exists — skipped.'; }

if (!already($db, 'laila.ibrahim@health.gov.eg')) {
    $r = User::register([
        'name' => 'Dr. Laila Ibrahim', 'email' => 'laila.ibrahim@health.gov.eg',
        'password' => 'Doctor@123', 'password_confirm' => 'Doctor@123',
        'role' => 'doctor', 'national_id' => '29105152345678', 'phone' => '01098765432',
        'hospital_id' => $h2, 'specialization' => 'Pediatrics',
    ]);
    $log[] = 'Created doctor: laila.ibrahim@health.gov.eg / Doctor@123 — ' . ($r['success'] ? 'ok' : implode(', ', $r['errors']));
} else { $log[] = 'Dr. Laila Ibrahim already exists — skipped.'; }

// 3) Patients
if (!already($db, 'mona.elsayed@example.com')) {
    $r = User::register([
        'name' => 'Mona El-Sayed', 'email' => 'mona.elsayed@example.com',
        'password' => 'Patient@123', 'password_confirm' => 'Patient@123',
        'role' => 'patient', 'national_id' => '29512202298741', 'phone' => '01234567890',
    ]);
    $log[] = 'Created patient: mona.elsayed@example.com / Patient@123 — ' . ($r['success'] ? 'ok' : implode(', ', $r['errors']));
} else { $log[] = 'Mona El-Sayed already exists — skipped.'; }

if (!already($db, 'ahmed.tarek@example.com')) {
    $r = User::register([
        'name' => 'Ahmed Tarek', 'email' => 'ahmed.tarek@example.com',
        'password' => 'Patient@123', 'password_confirm' => 'Patient@123',
        'role' => 'patient', 'national_id' => '29803151156789', 'phone' => '01122334455',
    ]);
    $log[] = 'Created patient: ahmed.tarek@example.com / Patient@123 — ' . ($r['success'] ? 'ok' : implode(', ', $r['errors']));
} else { $log[] = 'Ahmed Tarek already exists — skipped.'; }

// 4) Demo medical records + prescriptions + one appointment
$getId = function (string $email) use ($db) {
    $stmt = $db->prepare('SELECT id FROM users WHERE email = :e');
    $stmt->execute(['e' => $email]);
    $row = $stmt->fetch();
    return $row ? (int) $row['id'] : null;
};
$drHany  = $getId('hany.fathy@health.gov.eg');
$drLaila = $getId('laila.ibrahim@health.gov.eg');
$mona    = $getId('mona.elsayed@example.com');
$ahmed   = $getId('ahmed.tarek@example.com');

$recordModel = new MedicalRecord();
$rxModel     = new Prescription();
$apptModel   = new Appointment();

$hasRecords = (int) $db->query('SELECT COUNT(*) c FROM medical_records')->fetch()['c'] > 0;

if (!$hasRecords && $drHany && $mona && $drLaila && $ahmed) {
    $r1 = $recordModel->insert(['patient_id' => $mona, 'doctor_id' => $drHany, 'diagnosis' => 'Type 2 Diabetes', 'notes' => 'Routine follow-up, blood sugar stable.', 'visit_date' => date('Y-m-d', strtotime('-14 days'))]);
    $rxModel->insert(['record_id' => $r1, 'medication_name' => 'Metformin', 'dosage' => '500mg twice daily', 'instructions' => 'Take with food.']);

    $r2 = $recordModel->insert(['patient_id' => $mona, 'doctor_id' => $drHany, 'diagnosis' => 'Seasonal Influenza', 'notes' => 'Fever and fatigue, prescribed rest and fluids.', 'visit_date' => date('Y-m-d', strtotime('-3 days'))]);
    $rxModel->insert(['record_id' => $r2, 'medication_name' => 'Paracetamol', 'dosage' => '500mg every 6 hours', 'instructions' => 'Do not exceed 4 doses per day.']);

    $r3 = $recordModel->insert(['patient_id' => $ahmed, 'doctor_id' => $drLaila, 'diagnosis' => 'Hypertension', 'notes' => 'Blood pressure elevated, started on medication.', 'visit_date' => date('Y-m-d', strtotime('-7 days'))]);
    $rxModel->insert(['record_id' => $r3, 'medication_name' => 'Amlodipine', 'dosage' => '5mg once daily', 'instructions' => 'Take in the morning.']);

    $apptModel->insert(['patient_id' => $mona, 'doctor_id' => $drHany, 'appointment_date' => date('Y-m-d H:i:s', strtotime('+5 days 10:00')), 'reason' => 'Follow-up checkup', 'status' => 'pending']);

    $log[] = 'Created 3 demo medical records, 3 prescriptions, and 1 appointment.';
} else {
    $log[] = 'Demo medical records already exist — skipped.';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Seed complete</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head>
<body class="auth-page">
<div class="auth-card auth-card-wide">
    <h2>✅ Database seeded</h2>
    <p class="muted">You can safely delete this file once you're done testing.</p>
    <ul style="line-height:1.8">
        <?php foreach ($log as $line): ?><li><?= sanitize($line) ?></li><?php endforeach; ?>
    </ul>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/login.php">Go to login →</a>
</div>
</body></html>
