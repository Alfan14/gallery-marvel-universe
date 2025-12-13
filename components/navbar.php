<?php
?>
<header class="navbar">
    <div class="logo">
        <a href="index.php">Marvel Fanbase</a>
    </div>
    <nav class="menu">
        <ul>
            <?php 
            if (is_logged_in() && strtolower(_session('level')) === 'admin'): 
            ?>
                <li><a href="?m=admin&p=dashboard"><i class="fas fa-user-shield"></i> Admin Dashboard</a></li>
            <?php 
            endif; 
            ?>
            
            <li><a href="?m=galeri">Galeri</a></li>
            <li><a href="?m=tes">Tes</a></li>
            <li><a href="?m=tentang">Tentang</a></li>
            
            <?php 
            if (is_logged_in()): 
            ?>
                <li><a href="?m=profile"><i class="fas fa-user"></i> <?= esc(_session('username')) ?></a></li>
                <li><a href="?m=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php 
            else: 
            ?>
                <li><a href="?m=login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="?m=signup"><i class="fas fa-user-plus"></i> Signup</a></li>
            <?php 
            endif; 
            ?>
            
            <li><a href="?m=search"><i class="fas fa-search"></i></a></li>
        </ul>
    </nav>
</header>