document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
    const steps = Array.from(document.querySelectorAll('.step'));
    let current = 0;

    function showStep(idx) {
        steps.forEach((s, i) => {
            s.classList.toggle('active', i === idx);
        });

        const percent = ((idx + 1) / steps.length) * 100;
        const progressBar = document.getElementById('progressBar');
        if (progressBar) {
            progressBar.style.width = percent + '%';
        }
    }

    function validateStep(idx) {
        const inputs = steps[idx].querySelectorAll('input, select');
        for (const el of inputs) {
            if (!el.checkValidity()) {
                el.reportValidity();
                return false;
            }
        }
        if (idx === 2) {
            const pw = document.getElementById('password').value;
            const pwc = document.getElementById('password_confirmation').value;
            if (pw !== pwc) {
                alert('Password dan konfirmasi tidak sama.');
                return false;
            }
        }
        return true;
    }

    document.getElementById('next1').addEventListener('click', () => {
        if (validateStep(0)) { current = 1; showStep(current); }
    });
    document.getElementById('next2').addEventListener('click', () => {
        if (validateStep(1)) { current = 2; showStep(current); }
    });
    document.getElementById('back2').addEventListener('click', () => { current = 0; showStep(current); });
    document.getElementById('back3').addEventListener('click', () => { current = 1; showStep(current); });

    document.getElementById('registerForm').addEventListener('submit', function (e) {
        if (!validateStep(current)) {
            e.preventDefault();
            return false;
        }
    });

    showStep(current);

}

    // This line is intended to handle initial setup after showStep(current)
    // to ensure full control is handed over to JS, but is technically redundant 
    // since showStep(current) already manages the active class.
    // If you keep it, make sure steps[0] is correct before accessing it.
    // steps[0].classList.remove('active'); 

    document.querySelectorAll('.sidebar .dropdown > .brian').forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            const parent = item.closest('.dropdown');
            parent.classList.toggle('show');

            document.querySelectorAll('.sidebar .dropdown.show').forEach(otherDropdown => {
                if (otherDropdown !== parent) {
                    otherDropdown.classList.remove('show');
                }
            });
        });
    });

    document.querySelectorAll('.topbar .dropdown > a').forEach(toggle => {
        toggle.addEventListener('click', e => {
            e.preventDefault();
            const parent = toggle.closest('.dropdown');
            parent.classList.toggle('show');
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.topbar .dropdown')) {
            document.querySelectorAll('.topbar .dropdown.show').forEach(d => d.classList.remove('show'));
        }
        if (!e.target.closest('.sidebar .dropdown')) {
            document.querySelectorAll('.sidebar .dropdown.show').forEach(d => d.classList.remove('show'));
        }
    });

});

