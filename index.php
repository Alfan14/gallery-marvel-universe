<?php
include_once './config/functions.php';


$mod = _get('m', 'home');
$layout_class = in_array($mod, ['tes','quiz','result']) ? $mod . '-layout' : '';

$modules = [
    'home'      => 'pages/home.php',
    'galeri'    => 'pages/galeri.php',
    'tes'       => 'pages/tes.php',
    'quiz'      => 'pages/quiz.php',
    'result'    => 'pages/result.php',
    'tentang'   => 'pages/tentang.php',
    'search'    => 'pages/search.php',
    'login'     => 'pages/login.php',
    'signup'    => 'pages/signup.php',
    'logout'    => 'pages/logout.php',
    'profile'   => 'pages/profile.php',
    'character' => 'pages/character.php',
];

if ($mod === 'admin') {

    if (!is_logged_in() || strtolower(_session('level')) !== 'admin') {
        redirect('index.php?m=login');
    }

    $page = _get('p', 'dashboard');

    $admin_page = "../admin/{$page}/{$page}.php";

    if (!file_exists($admin_page)) {
        $admin_page = "../admin/dashboard/dashboard.php";
    }

    include "../admin/layout/leftbar_admin.php";
    include $admin_page;
    include "../admin/layout/footer_admin.php";
    exit;  
}

$file_to_include = $modules[$mod] ?? 'pages/home.php';
if (!file_exists($file_to_include)) {
    $file_to_include = 'pages/home.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marvel Fanbase - <?= ucfirst($mod) ?></title>

    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/tentang.css">
    <link rel="stylesheet" href="css/galeri.css">
    <link rel="stylesheet" href="css/character.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/profile.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?= $layout_class ?>">

    <?php if ($mod !== 'admin') include 'components/navbar.php'; ?>

    <main class="page-content">
        <?php include $file_to_include; ?>
    </main>

    <?php if ($mod !== 'admin') include 'components/footer.php'; ?>

    <script src="js/global.js"></script>
    <script src="js/galeri.js"></script>
    <script src="js/tes.js"></script>

</body>
</html>
