<?php
include_once "../config/functions.php";  

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    redirect('../index.php?m=login');
}

if (!isset($_SESSION['level']) || strtolower($_SESSION['level']) !== 'admin') {
    redirect('../index.php?m=home');
}

$page = _get("p", "dashboard");

$admin_pages = [
    "dashboard"         => "dashboard/dashboard.php",
    "manage_quiz"       => "manage_quiz/quiz.php",
    "create_quiz"       => "manage_quiz/create_quiz.php",
    "edit_quiz"         => "manage_quiz/edit_quiz.php",
    "delete_quiz"       => "manage_quiz/delete_quiz.php",
    "quiz_msg"          => "manage_quiz/quiz_message.php",
    "character"         => "characters/character.php",
    "character_create"  => "characters/create_character.php",
    "character_edit"    => "characters/update_character.php",
    "users"             => "users/users.php",
    "settings"          => "settings/settings.php"
];

$file_to_include = $admin_pages[$page] ?? $admin_pages["dashboard"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= ucfirst($page) ?></title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
    <div class="admin-layout"> 
        
        <?php 
        include "layout/sidebar_admin.php"; 
        ?>

        <main class="main-content">
            <?php 
            if (file_exists($file_to_include)) {
                include $file_to_include; 
            } else {
                echo "<h1>Halaman Tidak Ditemukan (404)</h1><p>File: {$file_to_include} tidak ada.</p>";
            }
            ?>
        </main>
    </div>
</body>
</html>
