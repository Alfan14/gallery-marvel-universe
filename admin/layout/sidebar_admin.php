<aside class="admin-sidebar" id="adminSidebar">
    <div class="logo-admin">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: #fff; padding: 15px 20px; font-family: sans-serif;">
            <img 
                src="<?= $logo_url ?>" 
                alt="MF Admin Logo" 
                style="width: 30px; height: 30px; margin-right: 12px; border-radius: 50%; object-fit: cover; box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);"
                onerror="this.style.display='none'; this.nextElementSibling.style.marginLeft='0';"
            >
            <span style="font-weight: bold; font-size: 1.2em;">MF Admin</span>
        </a>
    </div>

    <nav class="nav-admin">
        <ul>
            <li><a href="index.php?p=dashboard" class="nav-item <?= ($page ?? '') === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a></li>
            <li><a href="index.php?p=manage_quiz" class="nav-item <?= ($page ?? '') === 'manage_quiz' ? 'active' : '' ?>">
                <i class="fas fa-scroll"></i> Kelola Kuis
            </a></li>
            <li><a href="index.php?p=character" class="nav-item <?= ($page ?? '') === 'character' ? 'active' : '' ?>">
                <i class="fas fa-mask"></i> Kelola Character
            </a></li>
            <li><a href="index.php?p=users" class="nav-item <?= ($page ?? '') === 'users' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Kelola Pengguna
            </a></li>
            <li><a href="index.php?p=settings" class="nav-item <?= ($page ?? '') === 'settings' ? 'active' : '' ?>">
                <i class="fas fa-cogs"></i> Pengaturan
            </a></li>
            <hr class="sidebar-divider">
            <li><a href="../index.php" class="nav-item">
                <i class="fas fa-home"></i> Ke Halaman Utama
            </a></li>
            <li><a href="../index.php?m=logout" class="nav-item text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a></li>
        </ul>
    </nav>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>