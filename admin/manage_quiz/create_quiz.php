<?php
// Pastikan file functions.php sudah benar ter-include dari direktori yang tepat
require_once '../config/functions.php';

// --- 1. Otentikasi dan Otorisasi Admin ---
if (!is_logged_in() || strtolower(_session('level')) !== 'admin') {
    header('Location: ../index.php?m=login');
    exit;
}

// --- 2. Inisialisasi Variabel ---
$message = '';
$quiz_data = [
    'title' => '',
    'description' => '',
    'difficulty' => 'Mudah', // Default
    'icon_class' => 'fas fa-brain', // Default
];

// --- 3. Logika POST Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan data input
    $quiz_data['title'] = trim($_POST['title'] ?? '');
    $quiz_data['description'] = trim($_POST['description'] ?? '');
    $quiz_data['difficulty'] = $_POST['difficulty'] ?? 'Mudah';
    $quiz_data['icon_class'] = $_POST['icon_class'] ?? 'fas fa-question-circle';
    
    if (empty($quiz_data['title']) || empty($quiz_data['description'])) {
        $message = "Judul dan Deskripsi Kuis wajib diisi!";
    } else {
        // Buat slug yang bersih
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $quiz_data['title']));

        // Sanitasi data sebelum masuk ke database (Penting!)
        $safe_title = $db->conn->real_escape_string($quiz_data['title']);
        $safe_desc = $db->conn->real_escape_string($quiz_data['description']);
        $safe_diff = $db->conn->real_escape_string($quiz_data['difficulty']);
        $safe_icon = $db->conn->real_escape_string($quiz_data['icon_class']);
        $safe_slug = $db->conn->real_escape_string($slug);

        // Query INSERT
        $sql = "INSERT INTO quizzes (quiz_slug, title, description, difficulty, icon_class) 
                VALUES ('$safe_slug', '$safe_title', '$safe_desc', '$safe_diff', '$safe_icon')";

        if ($db->query($sql)) {
            // Sukses: Redirect ke halaman manajemen kuis
            header('Location: ?p=manage_quiz&msg=Kuis berhasil dibuat!'); 
            exit;
        } else {
            // Gagal: Tampilkan error database
            $message = "Gagal membuat kuis! Terjadi kesalahan database: " . $db->conn->error;
        }
    }
}
?>

<link rel="stylesheet" href="../../css/create_quiz.css">

<div class="main-content">
    
    <div class="page-title-container">
        <a href="?p=manage_quiz" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        <h1 class="page-title-quiz"><i class="fas fa-plus-circle"></i> Buat Kuis Baru</h1>
    </div>

    <?php if (!empty($message)): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i>
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="admin-form-quiz">
        <div class="form-grid-quiz">
            <div class="form-column">
                <div class="form-group">
                    <label>Judul Kuis</label>
                    <input type="text" name="title" required class="form-input" 
                           placeholder="Contoh: Tes Pengetahuan Superhero" 
                           value="<?= htmlspecialchars($quiz_data['title']) ?>">
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="5" required class="form-input" 
                              placeholder="Deskripsi singkat mengenai kuis ini."><?= htmlspecialchars($quiz_data['description']) ?></textarea>
                </div>
            </div>

            <div class="form-column">
                <div class="form-group">
                    <label>Level Kesulitan</label>
                    <select name="difficulty" class="form-input">
                        <?php $difficulties = ['Mudah', 'Sedang', 'Sulit', 'Sangat Sulit']; ?>
                        <?php foreach ($difficulties as $diff): ?>
                            <option value="<?= $diff ?>" <?= $quiz_data['difficulty'] == $diff ? 'selected' : '' ?>>
                                <?= $diff ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Icon (FontAwesome)</label>
                    <input type="text" name="icon_class" class="form-input" 
                           value="<?= htmlspecialchars($quiz_data['icon_class']) ?>" 
                           placeholder="contoh: fas fa-bolt">
                    <small class="form-hint">Gunakan class FontAwesome. Cek <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a></small>
                </div>
            </div>
        </div>

        <div class="form-actions-quiz">
            <a href="?p=manage_quiz" class="btn-secondary-quiz">
                <i class="fas fa-times"></i> BATAL
            </a>
            <button type="submit" class="btn-primary-quiz">
                <i class="fas fa-save"></i> BUAT KUIS
            </button>
        </div>
    </form>
</div>