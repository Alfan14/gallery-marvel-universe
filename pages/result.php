<?php
require_once dirname(__DIR__) . '/config/functions.php';

if (!isset($_SESSION['last_result'])) {
    header('Location: index.php?m=tes');
    exit;
}

$result = $_SESSION['last_result'];
$answers = $result['answers'];
$total = $result['total'];
$correct = 0;

foreach ($answers as $qid => $ans) {
    $opt = $db->get_row("SELECT is_correct FROM options WHERE option_id = " . (int)$ans);
    if ($opt && $opt->is_correct) $correct++;
}

$percentage = round($correct / $total * 100);
$title = $result['title'] ?? 'Quiz';

unset($_SESSION['last_result']);
?>
<link rel="stylesheet" href="../css/result.css">
<div class="page-content result-layout">
    <div class="result-container">
        <div class="result-header">
            <h1>SELESAI!</h1>
            <p class="quiz-title"><?= htmlspecialchars($title) ?></p>
        </div>

        <div class="score-circle">
            <div class="score-number"><?= $percentage ?>%</div>
            <svg viewBox="0 0 36 36" class="circular-chart">
                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                <path class="circle" stroke-dasharray="<?= $percentage ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
            </svg>
        </div>

        <div class="result-details">
            <p class="correct">Kamu benar <strong><?= $correct ?></strong> dari <strong><?= $total ?></strong> soal</p>
            <p class="message">
                <?= $percentage >= 80 ? 'Kamu adalah Master Marvel!' : 
                   ($percentage >= 60 ? 'Bagus sekali! Kamu tahu banyak tentang Marvel!' : 
                   ($percentage >= 40 ? 'Lumayan! Masih bisa ditingkatkan!' : 'Ayo belajar lagi ya!')) ?>
            </p>
        </div>

        <div class="result-actions">
            <a href="index.php?m=tes" class="btn btn-primary">
                <i class="fas fa-redo"></i> Coba Tes Lain
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<script src="../js/result.js"> </script>