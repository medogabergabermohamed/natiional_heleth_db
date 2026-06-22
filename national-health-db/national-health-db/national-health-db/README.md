# National Health Database System — Web Development II (Option 2)

A multi-role medical records platform built in native PHP (OOP) + MySQL, with
no frameworks, per the project brief. Roles: **Admin**, **Doctor**, **Patient**.

---

## 1. Setup (XAMPP / Laragon — 5 minutes)

1. Copy this whole `national-health-db` folder into your server root:
   - XAMPP: `C:/xampp/htdocs/national-health-db`
   - Laragon: `C:/laragon/www/national-health-db`
2. Start Apache + MySQL.
3. Open **phpMyAdmin** → Import → choose `database/schema.sql` → Go.
   (This creates the database, all 5 tables, and 3 sample hospitals.)
4. In your browser, visit:
   `http://localhost/national-health-db/seed.php`
   This creates a demo admin, 2 doctors, 2 patients, and a few sample medical
   records/prescriptions/appointments — using PHP's real `password_hash()`,
   not a hardcoded hash. **Delete `seed.php` afterwards** (or just don't
   re-share it) since it's only meant to be run once.
5. Visit `http://localhost/national-health-db/` and sign in.

If your folder name is different from `national-health-db`, update the
`BASE_URL` constant in `config/config.php` to match.

### Demo accounts (created by seed.php)
| Role    | Email                          | Password   |
|---------|--------------------------------|------------|
| Admin   | admin@health.gov.eg            | Admin@123  |
| Doctor  | hany.fathy@health.gov.eg       | Doctor@123 |
| Doctor  | laila.ibrahim@health.gov.eg    | Doctor@123 |
| Patient | mona.elsayed@example.com       | Patient@123|
| Patient | ahmed.tarek@example.com        | Patient@123|

---

## 2. Folder structure

```
config/         → DB credentials + app constants (config.php)
classes/        → all OOP classes (Database, Model, Auth, User + 3 subclasses,
                   Hospital, MedicalRecord, Prescription, Appointment)
includes/       → bootstrap.php (loads everything), functions.php (helpers),
                   shared header/footer partials for public + app pages
patient/        → patient-only pages (Auth::requireRole('patient'))
doctor/         → doctor-only pages (Auth::requireRole('doctor'))
admin/          → admin-only pages (Auth::requireRole('admin'))
assets/         → css/style.css, js/main.js
database/       → schema.sql (run this first)
seed.php        → one-time demo data generator (run second, then delete)
index.php, login.php, register.php, logout.php → public entry points
```

This mirrors the brief's requested `/classes, /pages, /includes, /config`
layout — pages are split into `/patient`, `/doctor`, `/admin` instead of one
flat `/pages` folder, purely to keep each role's files together.

---

## 3. How this maps to the grading rubric (for your discussion tomorrow)

**Authentication & Session Management (4 pts)** — `classes/User.php` (`register()`,
`login()`), `classes/Auth.php` (`login()`, `logout()`). Every single page's
*first* line is `require includes/bootstrap.php`, whose first action is
`config.php` calling `session_start()` — so it genuinely runs at the top of
every page, not just "most" pages.

**Role-Based Access Control (4 pts)** — `classes/Auth.php::requireRole()` is
called as the *second* line of every restricted page (`patient/*.php`,
`doctor/*.php`, `admin/*.php`). It's middleware-style: it blocks the page
before any data is touched, rather than hiding links and hoping. This is
also the **Advanced Role-Based Access bonus (+2)**.

**CRUD Operations (4 pts)** — Hospitals (admin), medical records + prescriptions
(doctor), appointments (patient + doctor), user accounts (admin). All via
`classes/Model.php`'s shared `insert()/update()/delete()/find()/all()`.

**OOP Code Structure (3 pts)**
- *Encapsulation*: `User` properties are `protected`, exposed only via getters.
- *Inheritance*: `Admin`, `Doctor`, `Patient` all `extends User`.
- *Abstraction*: `Model` is an abstract class with shared CRUD logic that
  `Hospital`, `MedicalRecord`, `Prescription`, `Appointment` all extend.
- *Polymorphism*: `User::getDashboardStats()` is abstract — each role
  implements it completely differently (see each class's dashboard method).

**Database Design (3 pts)** — `database/schema.sql`. Every FK declared
explicitly; `medical_records`/`prescriptions`/`appointments` use
`ON DELETE CASCADE` (deleting a user cleans up their records); `hospital_id`
on `users` uses `ON DELETE SET NULL` (deleting a hospital doesn't delete its
doctors). `national_id` is `UNIQUE` — duplicate national IDs are physically
impossible at the database level, not just checked in PHP.

**Security & Validation (2 pts)** — Every query uses PDO prepared statements
(see any `classes/*.php` — there is not one string-concatenated query
anywhere). `password_hash()` / `password_verify()` in `User.php`. All output
goes through `sanitize()` (a thin wrapper around `htmlspecialchars`).

### The 3 other bonus features (on top of the +2 above)
- **Patient Search (+2)**: `Doctor::searchPatients()` and `Admin::getAllUsers()`,
  both using SQL `LIKE` across name/email/national ID.
- **Dashboard Statistics (+3)**: each role's `getDashboardStats()` — admin gets
  network-wide counts + a disease breakdown chart, doctor gets their own
  patient/record counts, patient gets their own summary.
- **Medical History Tracking (+3)**: `patient/medical_history.php` — a full
  timeline of every visit, sorted by `visit_date DESC`, with prescriptions
  nested under each visit.

### The brief's "Critical Security Note"
`Doctor::getPatientRecords()` and `Doctor::updateDiagnosis()` /
`addPrescription()` all filter by `doctor_id = $this->id`. `Patient::getMyRecords()`
and `getMyPrescriptions()` filter by `patient_id = $this->id`. These aren't
optional — they're hard-coded into every query, not just a UI-level hide.

---

## 4. Design notes
No external JS framework, no Bootstrap/Tailwind CDN — pure hand-written CSS
(`assets/css/style.css`) so the demo still works even with no internet on
the lab PC during your discussion. The only external dependency is the
Google Fonts link (Cairo + Inter); if there's no internet, it just silently
falls back to the system sans-serif font — nothing breaks.

---

## 5. Before you submit
- [ ] Re-import `database/schema.sql` on a clean database once to confirm
      it runs start-to-finish with no errors.
- [ ] Run `seed.php` once, confirm the demo accounts log in.
- [ ] Walk through each role once end-to-end yourselves before the discussion
      so whoever presents can speak to any part of it confidently — the
      mapping table above is meant to make that fast, not to replace it.
