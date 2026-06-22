-- =====================================================================
-- National Health Database System — Database Schema
-- Web Development II — Option 2
-- =====================================================================

CREATE DATABASE IF NOT EXISTS national_health_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE national_health_db;

-- ---------------------------------------------------------------------
-- Hospitals: every doctor belongs to one hospital/clinic
-- ---------------------------------------------------------------------
CREATE TABLE hospitals (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    address     VARCHAR(255) NULL,
    phone       VARCHAR(20)  NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Users: admins, doctors and patients all live in one table with a
-- role column (matches the brief's "Database Design" requirements).
-- national_id is UNIQUE so two patients/doctors can never share one.
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    national_id     VARCHAR(14)  NULL UNIQUE,
    name            VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
    phone           VARCHAR(20)  NULL,
    hospital_id     INT NULL,
    specialization  VARCHAR(100) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_hospital FOREIGN KEY (hospital_id)
        REFERENCES hospitals(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Medical records: one row per visit/diagnosis, written by a doctor
-- for a specific patient.
-- ---------------------------------------------------------------------
CREATE TABLE medical_records (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    patient_id  INT NOT NULL,
    doctor_id   INT NOT NULL,
    diagnosis   VARCHAR(255) NOT NULL,
    notes       TEXT NULL,
    visit_date  DATE NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_records_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_records_doctor  FOREIGN KEY (doctor_id)  REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Electronic prescriptions: tied to one medical record
-- ---------------------------------------------------------------------
CREATE TABLE prescriptions (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    record_id        INT NOT NULL,
    medication_name  VARCHAR(150) NOT NULL,
    dosage           VARCHAR(100) NOT NULL,
    instructions     TEXT NULL,
    prescribed_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prescriptions_record FOREIGN KEY (record_id)
        REFERENCES medical_records(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Appointments: a patient booking time with a doctor
-- ---------------------------------------------------------------------
CREATE TABLE appointments (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    patient_id        INT NOT NULL,
    doctor_id         INT NOT NULL,
    appointment_date  DATETIME NOT NULL,
    reason            VARCHAR(255) NULL,
    status            ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_doctor  FOREIGN KEY (doctor_id)  REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Seed a few hospitals so the registration dropdown isn't empty.
-- (User accounts are seeded separately via seed.php so passwords can be
--  hashed properly with PHP's password_hash().)
-- ---------------------------------------------------------------------
INSERT INTO hospitals (name, address, phone) VALUES
('Al Salam International Hospital', '1 Corniche El Nile, Cairo', '0223456789'),
('Borg El Arab General Hospital', 'Industrial Zone, Borg El Arab, Alexandria', '0345567890'),
('Mansoura University Hospital', 'El Gomhoria St, Mansoura', '0502233445');
