<?php
require_once '../config/functions.php';

if (!is_logged_in() || strtolower(_session('level')) !== 'admin') {
    header('Location: ../index.php?m=login');
    exit;
}

function get_level_class($level) {
    switch (strtolower($level)) {
        case 'mudah': return 'easy';
        case 'sedang': return 'medium';
        case 'sulit': return 'hard';
        case 'sangat sulit': return 'very-hard';
        default: return 'medium';
    }
}

$limit = 10; 
$page = isset($_GET['h']) && is_numeric($_GET['h']) ? (int)$_GET['h'] : 1;
$start = ($page - 1) * $limit;

$total_quizzes = (int)$db->get_var("SELECT COUNT(quiz_id) FROM quizzes");
$total_pages = ceil($total_quizzes / $limit);

$quizzes = $db->get_results("SELECT quiz_id, quiz_slug, title, description, difficulty, icon_class, created_at FROM quizzes ORDER BY quiz_id ASC LIMIT $start, $limit");

foreach ($quizzes as $q) {
    $safe_slug = $db->conn->real_escape_string($q->quiz_slug);
    $q->total_questions = (int)$db->get_var("SELECT COUNT(*) FROM questions WHERE quiz_slug = '$safe_slug'");
}

?>
<link rel="stylesheet" href="../../css/manajemen_quiz.css">
<div class="page-content admin-layout">
    <div class="admin-container">
        <div class="admin-header">
            <h1>Manajemen Kuis</h1>
            <a href="index.php?p=create_quiz" class="btn btn-create">
                <i class="fas fa-plus"></i> Buat Kuis Baru
            </a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <?php if ($quizzes && count($quizzes) > 0): ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Icon</th>
                            <th>Judul Kuis</th>
                            <th>Level</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quizzes as $q): ?>
                            <tr>
                                <td><strong>#<?= $q->quiz_id ?></strong></td>
                                <td><i class="<?= htmlspecialchars($q->icon_class) ?>" style="font-size:2.5rem;color:#e3051b;"></i></td>
                                <td><strong><?= htmlspecialchars($q->title) ?></strong></td>
                                <td>
                                    <span class="difficulty <?= get_level_class($q->difficulty) ?>">
                                        <?= htmlspecialchars($q->difficulty) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($q->created_at)) ?></td>
                                <td class="actions">
                                    <a href="index.php?p=edit_quiz&id=<?= $q->quiz_id ?>" class="btn btn-edit">Edit</a>
                                    <a href="index.php?p=delete_quiz&id=<?= $q->quiz_id ?>" 
                                       onclick="return confirm('YAKIN HAPUS?')" 
                                       class="btn btn-delete">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="pagination-container">
                <ul class="pagination">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?p=manage_quiz&h=<?= $page - 1 ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?p=manage_quiz&h=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?p=manage_quiz&h=<?= $page + 1 ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div style="text-align:center;padding:100px 0;color:#aaa;">
                <i class="fas fa-box-open" style="font-size:5rem;opacity:0.3;"></i>
                <h2>Belum Ada Kuis</h2>
                <p>Klik tombol di atas untuk membuat kuis pertama!</p>
            </div>
        <?php endif; ?>
    </div>
</div>