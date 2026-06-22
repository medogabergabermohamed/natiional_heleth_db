<?php
/** MedicalRecord extends Model — one diagnosis/visit entry for a patient. */
class MedicalRecord extends Model
{
    protected string $table = 'medical_records';

    public function getWithDetails(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, p.name AS patient_name, p.national_id, d.name AS doctor_name, d.specialization
             FROM medical_records mr
             JOIN users p ON p.id = mr.patient_id
             JOIN users d ON d.id = mr.doctor_id
             WHERE mr.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
