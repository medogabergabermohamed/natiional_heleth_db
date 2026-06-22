<?php
/**
 * Single entry point every page requires first. Loads config (which calls
 * session_start()), then every class in dependency order, then helpers.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Model.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/Doctor.php';
require_once __DIR__ . '/../classes/Patient.php';
require_once __DIR__ . '/../classes/Hospital.php';
require_once __DIR__ . '/../classes/MedicalRecord.php';
require_once __DIR__ . '/../classes/Prescription.php';
require_once __DIR__ . '/../classes/Appointment.php';
