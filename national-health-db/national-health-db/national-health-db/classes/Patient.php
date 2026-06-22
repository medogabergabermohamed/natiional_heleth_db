<?php
/**
 * Patient extends User — can only ever read/manage data scoped to itself.
 *
 * CRITICAL SECURITY NOTE: every query below filters by
 * patient_id = $this->id, so a patient can never see another patient's
 * medical history or prescriptions, even by guessing an ID in the URL.
 */
class Patient extends User
{
    public function getDashboardStats(): array
    {
        $db = $this->db;

        $stmt = $db->prepare("SELECT COUNT(*) c FROM medical_records WHERE patient_id = :id");
        $stmt->execute(['id' => $this->id]);
        $totalRecords = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare(
            "SELECT COUNT(*) c FROM prescriptions pr
             JOIN medical_records mr ON mr.id = pr.record_id WHERE mr.patient_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        $totalPrescriptions = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare("SELECT COUNT(*) c FROM appointments WHERE patient_id = :id AND status IN ('pending','confirmed')");
        $stmt->execute(['id' => $this->id]);
        $upcomingAppointments = (int) $stmt->fetch()['c'];

        $stmt = $db->prepare("SELECT MAX(visit_date) d FROM medical_records WHERE patient_id = :id");
        $stmt->execute(['id' => $this->id]);

        return [
            'total_records'        => $totalRecords,
            'total_prescriptions'  => $totalPrescriptions,
            'upcoming_appointments'=> $upcomingAppointments,
            'last_visit'           => $stmt->fetch()['d'],
        ];
    }

    /** Bonus: Medical History Tracking — full timeline sorted by visit date. */
    public function getMyRecords(): array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, d.name AS doctor_name, d.specialization
             FROM medical_records mr JOIN users d ON d.id = mr.doctor_id
             WHERE mr.patient_id = :id ORDER BY mr.visit_date DESC"
        );
        $stmt->execute(['id' => $this->id]);
        $records = $stmt->fetchAll();

        $prescription = new Prescription();
        foreach ($records as &$record) {
            $record['prescriptions'] = $prescription->getByRecord((int) $record['id']);
        }
        return $records;
    }

    public function getMyPrescriptions(): array
    {
        $stmt = $this->db->prepare(
            "SELECT pr.*, mr.diagnosis, mr.visit_date, d.name AS doctor_name
             FROM prescriptions pr
             JOIN medical_records mr ON mr.id = pr.record_id
             JOIN users d ON d.id = mr.doctor_id
             WHERE mr.patient_id = :id ORDER BY pr.prescribed_at DESC"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }

    public function bookAppointment(array $data): array
    {
        $errors = [];
        if (empty($data['doctor_id'])) $errors[] = 'Please choose a doctor.';
        if (empty($data['appointment_date'])) $errors[] = 'Please choose a date and time.';
        elseif (strtotime($data['appointment_date']) < time()) $errors[] = 'Appointment date must be in the future.';
        if ($errors) return ['success' => false, 'errors' => $errors];

        $stmt = $this->db->prepare("SELECT id FROM users WHERE id = :id AND role = 'doctor'");
        $stmt->execute(['id' => $data['doctor_id']]);
        if (!$stmt->fetch()) return ['success' => false, 'errors' => ['Doctor not found.']];

        $appointment = new Appointment();
        $appointment->insert([
            'patient_id'       => $this->id,
            'doctor_id'        => (int) $data['doctor_id'],
            'appointment_date' => date('Y-m-d H:i:s', strtotime($data['appointment_date'])),
            'reason'           => trim($data['reason'] ?? '') ?: null,
            'status'           => 'pending',
        ]);
        return ['success' => true];
    }

    public function getMyAppointments(): array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, d.name AS doctor_name, d.specialization FROM appointments a
             JOIN users d ON d.id = a.doctor_id
             WHERE a.patient_id = :id ORDER BY a.appointment_date DESC"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }

    public function cancelAppointment(int $appointmentId): array
    {
        $stmt = $this->db->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = :id AND patient_id = :pid");
        $stmt->execute(['id' => $appointmentId, 'pid' => $this->id]);
        return ['success' => true];
    }
}
