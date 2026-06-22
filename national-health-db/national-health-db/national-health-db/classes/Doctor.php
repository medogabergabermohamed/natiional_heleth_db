<?php
/**
 * Doctor extends User — creates medical records & prescriptions for patients.
 *
 * CRITICAL SECURITY NOTE (per project brief): every query here that fetches
 * records is filtered by doctor_id = $this->id (the logged-in doctor's own
 * id from the session). A doctor can never read or modify another doctor's
 * records.
 */
class Doctor extends User
{
    public function getDashboardStats(): array
    {
        $db = $this->db;

        $stmt = $db->prepare("SELECT COUNT(DISTINCT patient_id) c FROM medical_records WHERE doctor_id = :id");
        $stmt->execute(['id' => $this->id]);
        $totalPatients = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare("SELECT COUNT(*) c FROM medical_records WHERE doctor_id = :id");
        $stmt->execute(['id' => $this->id]);
        $totalRecords = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare("SELECT COUNT(*) c FROM appointments WHERE doctor_id = :id AND status = 'pending'");
        $stmt->execute(['id' => $this->id]);
        $pendingAppointments = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare(
            "SELECT mr.id, mr.diagnosis, mr.visit_date, p.name AS patient_name
             FROM medical_records mr JOIN users p ON p.id = mr.patient_id
             WHERE mr.doctor_id = :id ORDER BY mr.created_at DESC LIMIT 6"
        );
        $stmt->execute(['id' => $this->id]);

        return [
            'total_patients'       => $totalPatients,
            'total_records'        => $totalRecords,
            'pending_appointments' => $pendingAppointments,
            'recent_records'       => $stmt->fetchAll(),
        ];
    }

    /** Bonus: Patient Search — by name, email or national ID using SQL LIKE. */
    public function searchPatients(string $term): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, name, email, national_id, phone FROM users
             WHERE role = 'patient' AND (name LIKE :t1 OR email LIKE :t2 OR national_id LIKE :t3)
             ORDER BY name ASC LIMIT 30"
        );
        $like = '%' . $term . '%';
        $stmt->execute(['t1' => $like, 't2' => $like, 't3' => $like]);
        return $stmt->fetchAll();
    }

    public function findPatient(int $patientId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id AND role = 'patient'");
        $stmt->execute(['id' => $patientId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function addRecord(array $data): array
    {
        $errors = [];
        if (empty($data['patient_id'])) $errors[] = 'A patient must be selected.';
        if (mb_strlen(trim($data['diagnosis'] ?? '')) < 2) $errors[] = 'Diagnosis is required.';
        if (empty($data['visit_date'])) $errors[] = 'Visit date is required.';
        if ($errors) return ['success' => false, 'errors' => $errors];

        if (!$this->findPatient((int) $data['patient_id'])) {
            return ['success' => false, 'errors' => ['Patient not found.']];
        }

        $medicalRecord = new MedicalRecord();
        $id = $medicalRecord->insert([
            'patient_id' => (int) $data['patient_id'],
            'doctor_id'  => $this->id,
            'diagnosis'  => trim($data['diagnosis']),
            'notes'      => trim($data['notes'] ?? '') ?: null,
            'visit_date' => $data['visit_date'],
        ]);
        return ['success' => true, 'record_id' => $id];
    }

    public function updateDiagnosis(int $recordId, string $diagnosis, ?string $notes): array
    {
        $medicalRecord = new MedicalRecord();
        $record = $medicalRecord->find($recordId);

        if (!$record || (int) $record['doctor_id'] !== $this->id) {
            return ['success' => false, 'errors' => ['Record not found or access denied.']];
        }
        if (mb_strlen(trim($diagnosis)) < 2) {
            return ['success' => false, 'errors' => ['Diagnosis is required.']];
        }

        $medicalRecord->update($recordId, ['diagnosis' => trim($diagnosis), 'notes' => trim($notes ?? '') ?: null]);
        return ['success' => true];
    }

    public function addPrescription(int $recordId, array $data): array
    {
        $medicalRecord = new MedicalRecord();
        $record = $medicalRecord->find($recordId);
        if (!$record || (int) $record['doctor_id'] !== $this->id) {
            return ['success' => false, 'errors' => ['Record not found or access denied.']];
        }

        $errors = [];
        if (trim($data['medication_name'] ?? '') === '') $errors[] = 'Medication name is required.';
        if (trim($data['dosage'] ?? '') === '') $errors[] = 'Dosage is required.';
        if ($errors) return ['success' => false, 'errors' => $errors];

        $prescription = new Prescription();
        $prescription->insert([
            'record_id'       => $recordId,
            'medication_name' => trim($data['medication_name']),
            'dosage'          => trim($data['dosage']),
            'instructions'    => trim($data['instructions'] ?? '') ?: null,
        ]);
        return ['success' => true];
    }

    /** Only records THIS doctor personally authored for the given patient. */
    public function getPatientRecords(int $patientId): array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.* FROM medical_records mr
             WHERE mr.patient_id = :pid AND mr.doctor_id = :did
             ORDER BY mr.visit_date DESC"
        );
        $stmt->execute(['pid' => $patientId, 'did' => $this->id]);
        $records = $stmt->fetchAll();

        $prescription = new Prescription();
        foreach ($records as &$record) {
            $record['prescriptions'] = $prescription->getByRecord((int) $record['id']);
        }
        return $records;
    }

    public function getPendingAppointments(): array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, p.name AS patient_name, p.national_id FROM appointments a
             JOIN users p ON p.id = a.patient_id
             WHERE a.doctor_id = :id ORDER BY a.appointment_date ASC"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }

    public function updateAppointmentStatus(int $appointmentId, string $status): array
    {
        if (!in_array($status, ['confirmed', 'completed', 'cancelled'], true)) {
            return ['success' => false, 'errors' => ['Invalid status.']];
        }
        $stmt = $this->db->prepare("UPDATE appointments SET status = :s WHERE id = :id AND doctor_id = :did");
        $stmt->execute(['s' => $status, 'id' => $appointmentId, 'did' => $this->id]);
        return ['success' => true];
    }
}
