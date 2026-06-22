<?php
/** Prescription extends Model — medication tied to one medical record. */
class Prescription extends Model
{
    protected string $table = 'prescriptions';

    public function getByRecord(int $recordId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE record_id = :rid ORDER BY prescribed_at DESC");
        $stmt->execute(['rid' => $recordId]);
        return $stmt->fetchAll();
    }
}
