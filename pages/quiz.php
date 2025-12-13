<?php
require_once dirname(__DIR__) . '/config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$slug = $_GET['id'] ?? '';
if (!$slug) {
    header('Location: index.php?m=tes');
    exit;
}

$slug = mysqli_real_escape_string($db->conn, $slug);
$quiz = $db->get_row("SELECT * FROM quizzes WHERE quiz_slug = '$slug'");
if (!$quiz) {
    die('<h1 style="color:#e3051b;text-align:center;padding:100px 0;">Quiz tidak ditemukan</h1>');
}

$questions = $db->get_results("SELECT question_id, question_text, question_type FROM questions WHERE quiz_slug = '$slug' ORDER BY question_id");
$total = count($questions);
if ($total === 0) {
    die('<h1 style="color:#e3051b;text-align:center;padding:100px 0;">Tidak ada soal</h1>');
}

$key = "quiz_$slug";
if (!isset($_SESSION[$key])) {
    $_SESSION[$key] = ['current' => 0, 'answers' => [], 'total' => $total];
}

$s = &$_SESSION[$key];
$current = max(0, min($s['current'], $total - 1));
$q = $questions[$current];

if (isset($_POST['answer'])) {
    $ans = trim($_POST['answer']);
    if ($ans !== '') {
        $s['answers'][$q->question_id] = $ans;
    }
    if ($current < $total - 1) {
        $s['current']++;
    } else {
        $_SESSION['last_result'] = [
            'title' => $quiz->title,
            'answers' => $s['answers'],
            'total' => $total
        ];
        unset($_SESSION[$key]);
        header('Location: index.php?m=result');
        exit;
    }
    header("Location: ?m=quiz&id=$slug");
    exit;
}

if (isset($_GET['prev']) && $current > 0) {
    $s['current']--;
    header("Location: ?m=quiz&id=$slug");
    exit;
}
?>

<link rel="stylesheet" href="../css/quiz.css">
<div class="page-content quiz-layout">
    <div class="quiz-container">
        <div class="quiz-header">
            <h1><?= htmlspecialchars($quiz->title) ?></h1>
        </div>

        <div class="progress-container">
            <div class="progress-bar" style="width: <?= round(($current+1)/$total*100) ?>%"></div>
        </div>
        <div class="progress-text">
            Pertanyaan <?= $current + 1 ?> dari <?= $total ?>
        </div>

        <form method="POST" id="quizForm">
            <div class="question-box">
                <?= nl2br(htmlspecialchars($q->question_text)) ?>
            </div>

            <?php
            $saved = $s['answers'][$q->question_id] ?? '';
            if ($q->question_type === 'multiple-choice'):
                $opts = $db->get_results("SELECT option_id, option_text FROM options WHERE question_id = ".(int)$q->question_id);
            ?>
                <div class="options">
                    <?php foreach ($opts as $opt): ?>
                        <label class="option <?= $saved == $opt->option_id ? 'selected' : '' ?>">
                            <input type="radio" name="answer" value="<?= $opt->option_id ?>"
                                   <?= $saved == $opt->option_id ? 'checked' : '' ?> required>
                            <?= htmlspecialchars($opt->option_text) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <textarea name="answer" placeholder="Tulis jawabanmu di sini..." required><?= htmlspecialchars($saved) ?></textarea>
            <?php endif; ?>

            <div class="quiz-nav">
                <?php if ($current > 0): ?>
                    <a href="?m=quiz&id=<?= $slug ?>&prev=1" class="btn btn-secondary">
                        Sebelumnya
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>

                <button type="submit" id="nextBtn" class="btn btn-primary" <?= $saved ? '' : 'disabled' ?>>
                    <?= $current < $total-1 ? 'Selanjutnya' : 'Selesai Tes' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../js/quiz.js"></script>