<?php
/** Admin extends User — manages accounts, hospitals, and views system-wide statistics. */
class Admin extends User
{
    public function getDashboardStats(): array
    {
        $db = $this->db;
        $count = fn(string $sql) => (int) $db->query($sql)->fetch()['c'];

        return [
            'total_doctors'      => $count("SELECT COUNT(*) c FROM users WHERE role='doctor'"),
            'total_patients'     => $count("SELECT COUNT(*) c FROM users WHERE role='patient'"),
            'total_hospitals'    => $count("SELECT COUNT(*) c FROM hospitals"),
            'total_records'      => $count("SELECT COUNT(*) c FROM medical_records"),
            'total_prescriptions'=> $count("SELECT COUNT(*) c FROM prescriptions"),
            'recent_records'     => $db->query(
                "SELECT mr.id, mr.diagnosis, mr.visit_date, p.name AS patient_name, d.name AS doctor_name
                 FROM medical_records mr
                 JOIN users p ON p.id = mr.patient_id
                 JOIN users d ON d.id = mr.doctor_id
                 ORDER BY mr.created_at DESC LIMIT 6"
            )->fetchAll(),
            'disease_breakdown'  => $this->getDiseaseStatistics(),
        ];
    }

    /** Bonus: Dashboard Statistics — disease breakdown for the ministry-level chart. */
    public function getDiseaseStatistics(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT diagnosis, COUNT(*) AS total FROM medical_records
             GROUP BY diagnosis ORDER BY total DESC LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Bonus: Patient/User Search by name, email or national ID using SQL LIKE. */
    public function getAllUsers(?string $role = null, ?string $search = null): array
    {
        $sql = "SELECT u.id, u.name, u.email, u.role, u.phone, u.national_id, u.specialization,
                       h.name AS hospital_name, u.created_at
                FROM users u LEFT JOIN hospitals h ON h.id = u.hospital_id WHERE 1=1";
        $params = [];

        if ($role && in_array($role, ['admin', 'doctor', 'patient'], true)) {
            $sql .= ' AND u.role = :role';
            $params['role'] = $role;
        }
        if ($search) {
            $sql .= ' AND (u.name LIKE :s1 OR u.email LIKE :s2 OR u.national_id LIKE :s3)';
            $term = '%' . $search . '%';
            $params['s1'] = $term; $params['s2'] = $term; $params['s3'] = $term;
        }
        $sql .= ' ORDER BY u.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function addDoctor(array $data): array
    {
        $data['role'] = 'doctor';
        return User::register($data);
    }

    public function addPatient(array $data): array
    {
        $data['role'] = 'patient';
        return User::register($data);
    }

    /** A logged-in admin can never delete their own account. */
    public function deleteUser(int $targetId): array
    {
        if ($targetId === $this->id) {
            return ['success' => false, 'errors' => ['You cannot delete your own account while signed in.']];
        }
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $targetId]);
        return ['success' => true];
    }

    public function getAllHospitals(): array
    {
        $hospital = new Hospital();
        return $hospital->all('name ASC');
    }
}
