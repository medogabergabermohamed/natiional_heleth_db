// Small progressive-enhancement script — nothing here is required for the
// app to function (forms still submit & validate fine with JS disabled).
document.addEventListener('DOMContentLoaded', function () {

    // Auto-hide success alerts after a few seconds.
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; }, 3500);
    });

    // Registration form: show/hide doctor-only fields based on selected role.
    var roleRadios = document.querySelectorAll('input[name="role"]');
    var doctorFields = document.getElementById('doctor-fields');
    function syncDoctorFields() {
        if (!doctorFields) return;
        var selected = document.querySelector('input[name="role"]:checked');
        var isDoctor = selected && selected.value === 'doctor';
        doctorFields.style.display = isDoctor ? 'grid' : 'none';
        doctorFields.querySelectorAll('select, input').forEach(function (el) {
            el.required = isDoctor;
        });
    }
    if (roleRadios.length) {
        roleRadios.forEach(function (r) { r.addEventListener('change', syncDoctorFields); });
        syncDoctorFields();
    }

    // Confirm password live-match hint on the register form.
    var form = document.getElementById('register-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            var pw = form.querySelector('[name="password"]');
            var pwc = form.querySelector('[name="password_confirm"]');
            if (pw && pwc && pw.value !== pwc.value) {
                e.preventDefault();
                alert('Password and confirmation do not match.');
            }
        });
    }
});
