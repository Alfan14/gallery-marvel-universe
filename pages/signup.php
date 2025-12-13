<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = _post('username');
    $email = _post('email');
    $password = _post('password');
    $confirm_password = _post('confirm_password');
    
    if ($username && $email && $password && $confirm_password) {
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            $error = 'Username harus 3-20 karakter (huruf, angka, underscore)!';
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid!';
        }
        elseif ($password !== $confirm_password) {
            $error = 'Password tidak cocok!';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter!';
        } else {
        $safe_username = $db->conn->real_escape_string($username);
        $existing_user = $db->get_row("SELECT * FROM users WHERE username = '$safe_username'");
            
            if ($existing_user) {
                $error = 'Username sudah digunakan! Pilih username lain.';
            } else {
                $safe_email = $db->conn->real_escape_string($email);
                $existing_email = $db->get_row("SELECT * FROM users WHERE email = '$safe_email'");
                
                if ($existing_email) {
                    $error = 'Email sudah terdaftar! Gunakan email lain.';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $safe_username = $db->conn->real_escape_string($username);
                        $safe_email = $db->conn->real_escape_string($email);
                        $safe_password = $db->conn->real_escape_string($hashed_password);

                        $result = $db->query("
                            INSERT INTO users (username, email, password, level, created_at)
                            VALUES ('$safe_username', '$safe_email', '$safe_password', 'user', NOW())
                        ");

                    if ($result) {
                        $success = 'Registrasi berhasil! Mengalihkan ke halaman login...';
                        echo "<script>setTimeout(() => window.location='?m=login', 2000);</script>";
                    } else {
                        $error = 'Gagal mendaftar. Coba lagi!';
                    }
                }
            }
        }
    } else {
        $error = 'Semua field harus diisi!';
    }
}
?>

<div class="auth-page">
    <div class="auth-background">
        <div class="auth-particles"></div>
    </div>
    
    <section class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            
            <div class="auth-header">
                <h2>Become a Hero!</h2>
                <p>Daftar dan bergabung dengan komunitas Marvel</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= esc($error) ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= esc($success) ?></span>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form" id="signupForm">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" id="username" name="username" 
                           placeholder="Pilih username (3-20 karakter)"
                           value="<?= esc(_post('username', '')) ?>"
                           pattern="[a-zA-Z0-9_]{3,20}"
                           required autofocus>
                    <small class="form-hint">Hanya huruf, angka, dan underscore</small>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" 
                           placeholder="hero@marvel.com"
                           value="<?= esc(_post('email', '')) ?>"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" 
                               placeholder="Minimal 6 karakter" 
                               minlength="6" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength" id="passwordStrength"></div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Konfirmasi Password
                    </label>
                    <div class="password-input">
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="Ketik ulang password" 
                               minlength="6" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="terms" required>
                        <span>Saya setuju dengan <a href="#" class="link">Syarat & Ketentuan</a></span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-rocket"></i> Daftar Sekarang
                </button>
            </form>
            
            <div class="auth-divider">
                <span>ATAU</span>
            </div>
            
            <div class="auth-footer">
                <p>Sudah punya akun?</p>
                <a href="?m=login" class="btn btn-secondary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login di sini
                </a>
            </div>
        </div>
        
        <div class="auth-showcase">
            <div class="showcase-content">
                <h3>Why Join Us?</h3>
                <div class="showcase-features">
                    <div class="feature-item">
                        <i class="fas fa-book-open"></i>
                        <p>Akses database lengkap karakter Marvel</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-brain"></i>
                        <p>Tes kepribadian dengan AI</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-heart"></i>
                        <p>Simpan karakter favorit Anda</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-comments"></i>
                        <p>Diskusi dengan sesama fans</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="/js/signup.js"></script>