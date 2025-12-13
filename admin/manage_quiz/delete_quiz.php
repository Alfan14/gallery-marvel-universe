<?php
require_once '../config/functions.php';
if (!is_logged_in() || strtolower(_session('level')) !== 'admin') {
    header('Location: ../index.php?m=login');
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Hapus opsi dulu
    $questions = $db->get_results("SELECT question_id FROM questions WHERE quiz_slug = (SELECT quiz_slug FROM quizzes WHERE quiz_id = $id)");
    foreach ($questions as $q) {
        $db->query("DELETE FROM options WHERE question_id = {$q->question_id}");
    }
    
    // Hapus soal
    $db->query("DELETE FROM questions WHERE quiz_slug = (SELECT quiz_slug FROM quizzes WHERE quiz_id = $id)");
    
    // Hapus kuis
    $db->query("DELETE FROM quizzes WHERE quiz_id = $id");
    
    header('Location: index.php?p=manage_quiz&msg=Kuis berhasil dihapus!');
    exit;
}
?>