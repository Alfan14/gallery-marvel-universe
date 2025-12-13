<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = _post('username');
    $password = _post('password');

    if ($username && $password) {
        $safe_username = $db->conn->real_escape_string($username);

        $user = $db->get_row("SELECT * FROM users WHERE username = '$safe_username'");

        if ($user && password_verify($password, $user->password)) {

            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;

            $user_level = strtolower($user->level ?? 'user');
            $_SESSION['level'] = $user_level;

            if ($user_level === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                redirect('admin/index.php');
            } else {
                redirect('index.php?m=home');
            }
        } else {
            $error = 'Username atau password salah!';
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
                <i class="fas fa-mask"></i>
            </div>

            <div class="auth-header">
                <h2>Welcome Back, Hero!</h2>
                <p>Login untuk melanjutkan petualangan Marvel Anda</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= esc($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" id="username" name="username"
                        placeholder="Masukkan username Anda"
                        value="<?= esc(_post('username', '')) ?>"
                        required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-input">
                        <input type="password" id="password" name="password"
                            placeholder="Masukkan password Anda" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login Sekarang
                </button>
            </form>

            <div class="auth-divider">
                <span>ATAU</span>
            </div>

            <div class="auth-footer">
                <p>Belum punya akun?</p>
                <a href="?m=signup" class="btn btn-secondary btn-block">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </a>
            </div>
        </div>

        <div class="auth-showcase">
            <div class="showcase-content">
                <h3>Join the Marvel Universe</h3>
                <div class="showcase-features">
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <p>Bergabung dengan komunitas Marvel</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-star"></i>
                        <p>Akses karakter eksklusif</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-trophy"></i>
                        <p>Ikuti tes kepribadian hero</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="/js/auth.js">
</script>