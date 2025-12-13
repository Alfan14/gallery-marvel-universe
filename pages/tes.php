<?php
$quizzes = $db->get_results("SELECT quiz_slug AS id, title, description, difficulty, icon_class AS icon FROM quizzes ORDER BY quiz_id ASC");

function get_level_class($level) {
    return match(strtolower($level)) {
        'mudah' => 'easy',
        'sedang' => 'medium',
        'sulit' => 'hard',
        default => 'medium'
    };
}
?>
<link rel="stylesheet" href="../css/tes.css">
<div class="page-content tes-layout">
    <div class="tes-container">
        <div class="tes-hero">
            <h1>Uji Pengetahuan Marvel Anda</h1>
            <p class="subtitle">Pilih tes di bawah ini dan buktikan seberapa ahli kamu dalam semesta Marvel!</p>
        </div>

        <div class="tes-card-container">
            <?php if ($quizzes && count($quizzes) > 0): ?>
                <?php foreach ($quizzes as $quiz): 
                    $level_class = get_level_class($quiz->difficulty);
                ?>
                    <div class="tes-card">
                        <div class="card-icon">
                            <i class="<?= htmlspecialchars($quiz->icon) ?>"></i>
                        </div>
                        <h2><?= htmlspecialchars($quiz->title) ?></h2>
                        <p><?= htmlspecialchars($quiz->description) ?></p>
                        <div class="card-footer">
                            <span class="difficulty <?= $level_class ?>">
                                <?= htmlspecialchars($quiz->difficulty) ?>
                            </span>
                            <a href="?m=quiz&id=<?= htmlspecialchars($quiz->id) ?>" 
                               class="btn primary start-quiz-btn">
                                Mulai Tes
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-quiz">
                    <i class="fas fa-sad-tear"></i>
                    <h3>Belum Ada Tes Tersedia</h3>
                    <p>Coba lagi nanti ya, True Believer!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="../js/tes.js">
</script>