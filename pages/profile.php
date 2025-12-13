<?php
// Check if user is logged in
if (!is_logged_in()) {
    redirect('index.php?m=login');
}

$user_id = _session('user_id');
$success = '';
$error = '';

$user = $db->get_row("SELECT * FROM users WHERE id = ?", [$user_id]);

if (!$user) {
    redirect('index.php?m=logout');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && _post('action') == 'update_profile') {
    $email = _post('email');
    
    if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $existing = $db->get_row("SELECT * FROM users WHERE email = ? AND id != ?", [$email, $user_id]);
        
        if ($existing) {
            $error = 'Email sudah digunakan oleh pengguna lain!';
        } else {
            $result = $db->query("UPDATE users SET email = ? WHERE id = ?", [$email, $user_id]);
            
            if ($result) {
                $success = 'Profil berhasil diperbarui!';
                $user['email'] = $email;
            } else {
                $error = 'Gagal memperbarui profil!';
            }
        }
    } else {
        $error = 'Email tidak valid!';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && _post('action') == 'change_password') {
    $current_password = _post('current_password');
    $new_password = _post('new_password');
    $confirm_password = _post('confirm_password');
    
    if ($current_password && $new_password && $confirm_password) {
        if (!password_verify($current_password, $user['password'])) {
            $error = 'Password lama tidak sesuai!';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Password baru tidak cocok!';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password minimal 6 karakter!';
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $result = $db->query("UPDATE users SET password = ? WHERE id = ?", [$hashed_password, $user_id]);
            
            if ($result) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = 'Gagal mengubah password!';
            }
        }
    } else {
        $error = 'Semua field password harus diisi!';
    }
}

$member_since = date('d F Y', strtotime($user['created_at']));
?>

<div class="profile-page">
    <div class="profile-header">
        <div class="profile-banner">
            <i class="fas fa-user-astronaut"></i>
        </div>
        <div class="profile-info">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="profile-details">
                <h1><?= esc($user['username']) ?></h1>
                <p class="user-level">
                    <i class="fas fa-shield-alt"></i> 
                    <?= ucfirst($user['level']) ?>
                </p>
                <p class="member-since">
                    <i class="fas fa-calendar"></i> 
                    Member sejak <?= esc($member_since) ?>
                </p>
            </div>
        </div>
    </div>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= esc($success) ?></span>
    </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= esc($error) ?></span>
    </div>
    <?php endif; ?>

    <div class="profile-content">
        <section class="profile-section">
            <div class="section-header">
                <h2><i class="fas fa-user-edit"></i> Edit Profil</h2>
            </div>
            
            <form method="POST" class="profile-form">
                <input type="hidden" name="action" value="update_profile">
                
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" id="username" value="<?= esc($user['username']) ?>" disabled>
                    <small class="form-hint">Username tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" 
                           value="<?= esc($user['email']) ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </section>

        <section class="profile-section">
            <div class="section-header">
                <h2><i class="fas fa-lock"></i> Ubah Password</h2>
            </div>
            
            <form method="POST" class="profile-form">
                <input type="hidden" name="action" value="change_password">
                
                <div class="form-group">
                    <label for="current_password">
                        <i class="fas fa-key"></i> Password Lama
                    </label>
                    <input type="password" id="current_password" name="current_password" 
                           placeholder="Masukkan password lama" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">
                        <i class="fas fa-lock"></i> Password Baru
                    </label>
                    <input type="password" id="new_password" name="new_password" 
                           placeholder="Minimal 6 karakter" minlength="6" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Konfirmasi Password Baru
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           placeholder="Ketik ulang password baru" minlength="6" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Ubah Password
                </button>
            </form>
        </section>

        <section class="profile-section danger-zone">
            <div class="section-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Danger Zone</h2>
            </div>
            
            <div class="danger-actions">
                <p>Tindakan berikut bersifat permanen dan tidak dapat dibatalkan.</p>
                <a href="?m=logout" class="btn btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </section>
    </div>
</div>