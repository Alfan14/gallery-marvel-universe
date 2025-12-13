<?php
$total_quizzes = $db->get_var("SELECT COUNT(*) FROM quizzes") ?? 0;
$total_questions = $db->get_var("SELECT COUNT(*) FROM questions") ?? 0;
$total_users = $db->get_var("SELECT COUNT(*) FROM users WHERE level = 'user'") ?? 0;

$score_column_exists = (int)$db->get_var("
    SELECT COUNT(*) FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'results' AND column_name = 'score'
");

$total_scores = 0;
if ($score_column_exists) {
    $total_scores = (int)$db->get_var("SELECT SUM(score) FROM results") ?? 0;
}

$has_created_at = (int)$db->get_var("
    SELECT COUNT(*) FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'quizzes' AND column_name = 'created_at'
");

if ($has_created_at) {
    $recent_quizzes = $db->get_results("
        SELECT q.quiz_id, q.title, q.quiz_slug, q.created_at,
        (SELECT COUNT(*) FROM questions qs WHERE qs.quiz_slug = q.quiz_slug) AS question_count
        FROM quizzes q ORDER BY q.created_at DESC LIMIT 5
    ");
} else {
    $recent_quizzes = $db->get_results("
        SELECT q.quiz_id, q.title, q.quiz_slug,
        (SELECT COUNT(*) FROM questions qs WHERE qs.quiz_slug = q.quiz_slug) AS question_count
        FROM quizzes q ORDER BY q.quiz_id DESC LIMIT 5
    ");
}
?>
<link rel="stylesheet" href="../css/dasboard_admin.css">
<section class="admin-dashboard-container">
    <header class="admin-dashboard-header">
        <h1>Dashboard Admin</h1>
        <p class="text-faded">Selamat datang kembali, **<?= esc(_session('username') ?? 'Admin') ?>**.</p>
    </header>

    <div class="stats-grid">
        <div class="stat-card primary-bg">
            <i class="fas fa-layer-group icon"></i>
            <div class="content">
                <span class="label">Total Kuis</span>
                <span class="value"><?= esc($total_quizzes) ?></span>
                <a href="?p=manage_quiz" class="detail-link">Lihat Semua Kuis <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card secondary-bg">
            <i class="fas fa-question-circle icon"></i>
            <div class="content">
                <span class="label">Total Pertanyaan</span>
                <span class="value"><?= esc($total_questions) ?></span>
                <a href="?p=manage_questions" class="detail-link">Kelola Pertanyaan <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card primary-bg">
            <i class="fas fa-users icon"></i>
            <div class="content">
                <span class="label">Total Pengguna</span>
                <span class="value"><?= esc($total_users) ?></span>
                <a href="?p=manage_users" class="detail-link">Kelola Pengguna <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card secondary-bg">
            <i class="fas fa-star icon"></i>
            <div class="content">
                <span class="label">Total Skor Akumulasi</span>
                <span class="value"><?= number_format($total_scores) ?></span>
                <a href="#" class="detail-link">Analisis Hasil <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>