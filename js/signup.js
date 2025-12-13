function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleBtn = event.currentTarget.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.classList.remove('fa-eye');
        toggleBtn.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleBtn.classList.remove('fa-eye-slash');
        toggleBtn.classList.add('fa-eye');
    }
}

// Password strength indicator
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;
            let text = '';
            let color = '';
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z\d]/.test(password)) strength++;
            
            if (strength === 0) {
                text = '';
                color = '';
            } else if (strength <= 2) {
                text = 'Lemah';
                color = '#e3051b';
            } else if (strength <= 3) {
                text = 'Sedang';
                color = '#ffc107';
            } else {
                text = 'Kuat';
                color = '#28a745';
            }
            
            if (text) {
                strengthBar.innerHTML = `<div class="strength-bar" style="width: ${strength * 20}%; background: ${color}"></div><span style="color: ${color}">${text}</span>`;
            } else {
                strengthBar.innerHTML = '';
            }
        });
    }
});

// Confirm password validation
document.getElementById('signupForm')?.addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    
    if (password !== confirm) {
        e.preventDefault();
        alert('Password tidak cocok!');
        return false;
    }
});