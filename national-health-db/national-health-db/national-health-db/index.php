<?php
require_once __DIR__ . '/includes/bootstrap.php';

// If already signed in, skip the landing page and go straight to the right dashboard.
if (Auth::check()) {
    redirect('/' . Auth::role() . '/dashboard.php');
}

$pageTitle = 'National Health Database System';
require_once __DIR__ . '/includes/public_header.php';
?>

<section class="hero">
    <div class="hero-text">
        <span class="eyebrow">Ministry of Health · Digital Records Initiative</span>
        <h1>One national record.<br>Every visit, every hospital,<br>one continuous timeline.</h1>
        <p class="hero-sub-ar" dir="rtl">النظام القومي لقواعد البيانات الصحية</p>
        <svg class="pulse-line" viewBox="0 0 400 40" preserveAspectRatio="none" aria-hidden="true">
            <polyline points="0,20 60,20 75,5 90,35 105,20 160,20 175,10 190,30 205,20 260,20 275,8 290,32 305,20 400,20" />
        </svg>
        <p class="hero-desc">SehatyDB links every hospital, doctor and patient into a single secure system —
            so a diagnosis written in Aswan is just as visible to a doctor in Alexandria, with every record
            traceable to one verified national ID.</p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-lg">Create an account</a>
            <a href="<?= BASE_URL ?>/login.php" class="btn btn-ghost btn-lg">Sign in</a>
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <div class="record-card">
            <div class="record-card-head">
                <div class="record-avatar">M</div>
                <div>
                    <strong>Mona El-Sayed</strong>
                    <span class="muted small">National ID •••• 02841</span>
                </div>
            </div>
            <div class="record-timeline">
                <div class="record-row">
                    <span class="dot dot-teal"></span>
                    <div><strong>Annual Checkup</strong><span class="muted small">Dr. Hany Fathy · Al Salam Hospital</span></div>
                </div>
                <div class="record-row">
                    <span class="dot dot-amber"></span>
                    <div><strong>Type 2 Diabetes — follow up</strong><span class="muted small">Metformin 500mg · twice daily</span></div>
                </div>
                <div class="record-row">
                    <span class="dot dot-navy"></span>
                    <div><strong>Lab results reviewed</strong><span class="muted small">Stable — next visit in 3 months</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="steps">
    <h2 class="section-title">How the system works</h2>
    <div class="steps-grid">
        <div class="step">
            <span class="step-num">01</span>
            <h3>Register &amp; get verified</h3>
            <p>Patients and doctors register with a unique 14-digit national ID — the system blocks duplicates automatically.</p>
        </div>
        <div class="step">
            <span class="step-num">02</span>
            <h3>Doctors log every visit</h3>
            <p>Diagnoses and e-prescriptions are written straight into the patient's permanent record, tied to that doctor.</p>
        </div>
        <div class="step">
            <span class="step-num">03</span>
            <h3>Patients track their history</h3>
            <p>A patient can always see their own full timeline and prescriptions — and only their own.</p>
        </div>
    </div>
</section>

<section class="roles">
    <h2 class="section-title">Built for every role</h2>
    <div class="roles-grid">
        <div class="role-card role-card-amber">
            <span class="role-icon" data-icon="user"></span>
            <h3>Patients</h3>
            <p>Book appointments, view your full medical history, and read every prescription ever issued to you.</p>
        </div>
        <div class="role-card role-card-teal">
            <span class="role-icon" data-icon="stethoscope"></span>
            <h3>Doctors</h3>
            <p>Search any patient by national ID, write new diagnoses, and issue e-prescriptions in seconds.</p>
        </div>
        <div class="role-card role-card-navy">
            <span class="role-icon" data-icon="building"></span>
            <h3>Ministry / Admin</h3>
            <p>Manage every hospital and account nationwide, and track disease trends across the network.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
