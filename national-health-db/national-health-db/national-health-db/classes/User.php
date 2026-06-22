<?php
/**
 * User — abstract base class shared by Admin, Doctor and Patient.
 * (Demonstrates: Inheritance, Encapsulation, Polymorphism via the
 * abstract getDashboardStats() method that every role implements
 * differently.)
 */
abstract class User
{
    protected int $id;
    protected string $name;
    protected string $email;
    protected string $password;
    protected string $role;
    protected ?string $phone;
    protected ?string $nationalId;
    protected ?int $hospitalId;
    protected ?string $specialization;
    protected ?string $createdAt;
    protected PDO $db;

    public function __construct(array $row)
    {
        $this->id             = (int) $row['id'];
        $this->name           = $row['name'];
        $this->email          = $row['email'];
        $this->password       = $row['password'];
        $this->role           = $row['role'];
        $this->phone          = $row['phone'] ?? null;
        $this->nationalId     = $row['national_id'] ?? null;
        $this->hospitalId     = isset($row['hospital_id']) ? (int) $row['hospital_id'] : null;
        $this->specialization = $row['specialization'] ?? null;
        $this->createdAt      = $row['created_at'] ?? null;
        $this->db             = Database::getInstance()->getConnection();
    }

    // ---- Encapsulation: properties stay protected, exposed only via getters ----
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getPhone(): ?string { return $this->phone; }
    public function getNationalId(): ?string { return $this->nationalId; }
    public function getHospitalId(): ?int { return $this->hospitalId; }
    public function getSpecialization(): ?string { return $this->specialization; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    /** Factory: builds the right concrete subclass from a `users` row. */
    public static function makeFromRow(array $row): User
    {
        switch ($row['role']) {
            case 'admin':   return new Admin($row);
            case 'doctor':  return new Doctor($row);
            case 'patient': return new Patient($row);
            default: throw new RuntimeException('Unknown role: ' . $row['role']);
        }
    }

    /** Public self-registration. Only 'doctor' and 'patient' may self-register;
     *  admin accounts are seeded/created separately for security. */
    public static function register(array $data): array
    {
        $db = Database::getInstance()->getConnection();
        $errors = [];

        $name  = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $role  = $data['role'] ?? '';
        $nid   = trim($data['national_id'] ?? '');

        if (mb_strlen($name) < 3) $errors[] = 'Name must be at least 3 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (strlen($data['password'] ?? '') < 6) $errors[] = 'Password must be at least 6 characters.';
        if (($data['password'] ?? '') !== ($data['password_confirm'] ?? '')) $errors[] = 'Password and confirmation do not match.';
        if (!in_array($role, ['doctor', 'patient'], true)) $errors[] = 'Please choose a valid account type.';
        if (!preg_match('/^\d{14}$/', $nid)) $errors[] = 'National ID must be exactly 14 digits.';
        if ($role === 'doctor' && empty($data['hospital_id'])) $errors[] = 'Please select the hospital you work at.';
        if ($role === 'doctor' && trim($data['specialization'] ?? '') === '') $errors[] = 'Please enter your medical specialization.';

        if ($errors) return ['success' => false, 'errors' => $errors];

        $stmt = $db->prepare('SELECT id FROM users WHERE email = :email OR national_id = :nid LIMIT 1');
        $stmt->execute(['email' => $email, 'nid' => $nid]);
        if ($stmt->fetch()) {
            return ['success' => false, 'errors' => ['That email or National ID is already registered.']];
        }

        try {
            $stmt = $db->prepare('INSERT INTO users (name, email, password, role, phone, national_id, hospital_id, specialization)
                VALUES (:name, :email, :password, :role, :phone, :national_id, :hospital_id, :specialization)');
            $stmt->execute([
                'name'           => $name,
                'email'          => $email,
                'password'       => password_hash($data['password'], PASSWORD_DEFAULT),
                'role'           => $role,
                'phone'          => trim($data['phone'] ?? '') ?: null,
                'national_id'    => $nid,
                'hospital_id'    => $role === 'doctor' ? (int) $data['hospital_id'] : null,
                'specialization' => $role === 'doctor' ? trim($data['specialization']) : null,
            ]);
            return ['success' => true, 'id' => (int) $db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Could not create the account. The email or National ID may already be in use.']];
        }
    }

    /** Verifies credentials and returns the matching User subclass, or null. */
    public static function login(string $email, string $password): ?User
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => trim($email)]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            return null;
        }
        return self::makeFromRow($row);
    }

    /** Shared profile update available to every role. */
    public function updateProfile(array $data): array
    {
        $errors = [];
        $name  = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');

        if (mb_strlen($name) < 3) $errors[] = 'Name must be at least 3 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (!empty($data['password']) && strlen($data['password']) < 6) $errors[] = 'New password must be at least 6 characters.';
        if ($errors) return ['success' => false, 'errors' => $errors];

        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1');
        $stmt->execute(['email' => $email, 'id' => $this->id]);
        if ($stmt->fetch()) return ['success' => false, 'errors' => ['That email is already used by another account.']];

        if (!empty($data['password'])) {
            $stmt = $this->db->prepare('UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id');
            $stmt->execute(['name' => $name, 'email' => $email, 'password' => password_hash($data['password'], PASSWORD_DEFAULT), 'id' => $this->id]);
        } else {
            $stmt = $this->db->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
            $stmt->execute(['name' => $name, 'email' => $email, 'id' => $this->id]);
        }

        $this->name = $name;
        $this->email = $email;
        $_SESSION['user_name'] = $name;
        return ['success' => true];
    }

    /** Polymorphism: each role returns a different shaped stats array. */
    abstract public function getDashboardStats(): array;
}
