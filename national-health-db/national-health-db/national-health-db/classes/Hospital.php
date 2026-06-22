<?php
/** Hospital extends Model — one row per hospital/clinic in the network. */
class Hospital extends Model
{
    protected string $table = 'hospitals';

    public function getDoctors(int $hospitalId): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, name, specialization, email FROM users WHERE hospital_id = :hid AND role = 'doctor'"
        );
        $stmt->execute(['hid' => $hospitalId]);
        return $stmt->fetchAll();
    }

    public function getAllDoctorsWithHospital(): array
    {
        return $this->db->query(
            "SELECT u.id, u.name, u.specialization, h.name AS hospital_name
             FROM users u LEFT JOIN hospitals h ON h.id = u.hospital_id
             WHERE u.role = 'doctor' ORDER BY u.name ASC"
        )->fetchAll();
    }

    public function countDoctors(int $hospitalId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) c FROM users WHERE hospital_id = :hid AND role = 'doctor'");
        $stmt->execute(['hid' => $hospitalId]);
        return (int) $stmt->fetch()['c'];
    }
}
