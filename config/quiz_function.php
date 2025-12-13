<?php
/**
 * USER SIDE FUNCTIONS
 */

// Get all active quizzes for users
function getUserQuizzes($db) {
    return $db->get_results(
        "SELECT quiz_id, quiz_slug, title, description, difficulty, icon_class,
                (SELECT COUNT(*) FROM questions WHERE quiz_slug = quizzes.quiz_slug) as total_questions
         FROM quizzes 
         WHERE is_active = 1 
         ORDER BY created_at DESC"
    );
}

// Initialize quiz session
function initQuizSession($db, $quiz_slug) {
    $session_key = 'quiz_session_' . $quiz_slug;
    
    if (!isset($_SESSION[$session_key])) {
        $questions = $db->get_results_prepared(
            "SELECT question_id, question_text, question_type 
             FROM questions 
             WHERE quiz_slug = ? 
             ORDER BY question_id ASC",
            [$quiz_slug]
        );
        
        $_SESSION[$session_key] = [
            'slug'            => $quiz_slug,
            'questions'       => $questions,
            'current_index'   => 0,
            'answers'         => [],
            'total_questions' => count($questions),
            'start_time'      => time()
        ];
    }
    
    return $_SESSION[$session_key];
}

// Get current question with options
function getCurrentQuestion($db, $question) {
    if (!$question || $question->question_type !== 'multiple-choice') {
        return [];
    }
    
    return $db->get_results_prepared(
        "SELECT option_id, option_text 
         FROM options 
         WHERE question_id = ?
         ORDER BY option_id ASC",
        [$question->question_id]
    );
}

// Calculate quiz results
function calculateQuizResults($db, $quiz_data) {
    $user_answers = $quiz_data['answers'];
    $score = 0;
    $correct_count = 0;
    $detailed_results = [];
    
    foreach ($quiz_data['questions'] as $question) {
        $question_id = $question->question_id;
        $user_answer = $user_answers[$question_id] ?? null;
        
        if ($question->question_type === 'multiple-choice') {
            $correct_option = $db->get_row_prepared(
                "SELECT option_id FROM options 
                 WHERE question_id = ? AND is_correct = 1",
                [$question_id]
            );
            
            $is_correct = ($user_answer == $correct_option->option_id);
            
            if ($is_correct) {
                $score += 10;
                $correct_count++;
            }
            
            $detailed_results[] = [
                'question_id' => $question_id,
                'question_text' => $question->question_text,
                'user_answer' => $user_answer,
                'correct_answer' => $correct_option->option_id,
                'is_correct' => $is_correct,
                'points' => $is_correct ? 10 : 0
            ];
        }
    }
    
    return [
        'score' => $score,
        'correct_count' => $correct_count,
        'total_questions' => $quiz_data['total_questions'],
        'time_taken' => time() - $quiz_data['start_time'],
        'percentage' => ($quiz_data['total_questions'] > 0) 
            ? ($correct_count / $quiz_data['total_questions'] * 100) 
            : 0,
        'detailed_results' => $detailed_results
    ];
}

// Save quiz results to database
function saveQuizResults($db, $quiz_slug, $results, $user_answers) {
    $user_id = $_SESSION['user_id'] ?? null;
    
    $db->query_prepared(
        "INSERT INTO quiz_results 
         (user_id, quiz_slug, score, total_questions, correct_answers, time_taken, answers_json) 
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        [
            $user_id,
            $quiz_slug,
            $results['score'],
            $results['total_questions'],
            $results['correct_count'],
            $results['time_taken'],
            json_encode($user_answers)
        ]
    );
    
    $result_id = $db->insert_id();
    
    // Save detailed answers
    foreach ($results['detailed_results'] as $detail) {
        $db->query_prepared(
            "INSERT INTO user_answers 
             (result_id, question_id, user_answer, is_correct, points_earned) 
             VALUES (?, ?, ?, ?, ?)",
            [
                $result_id,
                $detail['question_id'],
                $detail['user_answer'],
                $detail['is_correct'] ? 1 : 0,
                $detail['points']
            ]
        );
    }
    
    return $result_id;
}

/**
 * ADMIN SIDE FUNCTIONS
 */

// Get all quizzes (admin)
function getQuizzes($db) {
    $results = $db->get_results(
        "SELECT quiz_id, quiz_slug, title, description, difficulty, icon_class, 
                is_active, created_at,
                (SELECT COUNT(*) FROM questions WHERE quiz_slug = quizzes.quiz_slug) as question_count
         FROM quizzes 
         ORDER BY created_at DESC"
    );
    
    // Convert to array format for compatibility
    $quizzes = [];
    foreach ($results as $row) {
        $quizzes[] = [
            'id' => $row->quiz_id,
            'quiz_slug' => $row->quiz_slug,
            'title' => $row->title,
            'description' => $row->description,
            'difficulty' => $row->difficulty,
            'icon_class' => $row->icon_class,
            'is_active' => $row->is_active,
            'question_count' => $row->question_count,
            'created_at' => $row->created_at
        ];
    }
    
    return $quizzes;
}

// Create new quiz
function createQuiz($db, $data) {
    $slug = generateSlug($data['title']);
    
    // Check if slug exists
    $existing = $db->get_row_prepared(
        "SELECT quiz_id FROM quizzes WHERE quiz_slug = ?",
        [$slug]
    );
    
    if ($existing) {
        $slug = $slug . '-' . time();
    }
    
    $result = $db->query_prepared(
        "INSERT INTO quizzes (quiz_slug, title, description, difficulty, icon_class, is_active) 
         VALUES (?, ?, ?, ?, ?, 1)",
        [
            $slug,
            $data['title'],
            $data['description'] ?? '',
            $data['difficulty'] ?? 'Mudah',
            $data['icon_class'] ?? 'fas fa-question'
        ]
    );
    
    return [
        'success' => $result !== false,
        'message' => $result !== false ? 'Quiz berhasil dibuat' : 'Gagal membuat quiz',
        'quiz_id' => $db->insert_id()
    ];
}

// Update quiz
function updateQuiz($db, $quiz_id, $data) {
    $result = $db->query_prepared(
        "UPDATE quizzes 
         SET title = ?, description = ?, difficulty = ?, icon_class = ? 
         WHERE quiz_id = ?",
        [
            $data['title'],
            $data['description'] ?? '',
            $data['difficulty'] ?? 'Mudah',
            $data['icon_class'] ?? 'fas fa-question',
            $quiz_id
        ]
    );
    
    return [
        'success' => $result !== false,
        'message' => $result !== false ? 'Quiz berhasil diupdate' : 'Gagal mengupdate quiz'
    ];
}

// Delete quiz
function deleteQuiz($db, $id) {
    $id = (int)$id;
    
    $result = $db->query_prepared(
        "DELETE FROM quizzes WHERE quiz_id = ?",
        [$id]
    );
    
    if ($db->affected_rows() > 0) {
        return ['success' => true, 'message' => "Kuis berhasil dihapus."];
    } else {
        return ['success' => false, 'message' => "Kuis tidak ditemukan."];
    }
}

// Toggle quiz active status
function toggleQuizStatus($db, $quiz_id) {
    $result = $db->query_prepared(
        "UPDATE quizzes SET is_active = NOT is_active WHERE quiz_id = ?",
        [$quiz_id]
    );
    
    return ['success' => $result !== false];
}

// Get questions for a quiz
function getQuestions($db, $quiz_slug) {
    return $db->get_results_prepared(
        "SELECT q.question_id, q.question_text, q.question_type,
                (SELECT COUNT(*) FROM options WHERE question_id = q.question_id) as option_count,
                (SELECT COUNT(*) FROM options WHERE question_id = q.question_id AND is_correct = 1) as correct_count
         FROM questions q
         WHERE q.quiz_slug = ?
         ORDER BY q.question_id ASC",
        [$quiz_slug]
    );
}

// Get question with options
function getQuestionWithOptions($db, $question_id) {
    $question = $db->get_row_prepared(
        "SELECT * FROM questions WHERE question_id = ?",
        [$question_id]
    );
    
    if ($question && $question->question_type === 'multiple-choice') {
        $question->options = $db->get_results_prepared(
            "SELECT * FROM options WHERE question_id = ? ORDER BY option_id ASC",
            [$question_id]
        );
    }
    
    return $question;
}

// Add question
function addQuestion($db, $quiz_slug, $data) {
    $db->query_prepared(
        "INSERT INTO questions (quiz_slug, question_text, question_type) 
         VALUES (?, ?, ?)",
        [
            $quiz_slug,
            $data['question_text'],
            $data['question_type']
        ]
    );
    
    $question_id = $db->insert_id();
    
    // Add options for multiple-choice
    if ($data['question_type'] === 'multiple-choice' && isset($data['options'])) {
        foreach ($data['options'] as $option) {
            if (!empty($option['text'])) {
                $db->query_prepared(
                    "INSERT INTO options (question_id, option_text, is_correct) 
                     VALUES (?, ?, ?)",
                    [
                        $question_id,
                        $option['text'],
                        isset($option['is_correct']) ? 1 : 0
                    ]
                );
            }
        }
    }
    
    return ['success' => true, 'question_id' => $question_id];
}

// Update question
function updateQuestion($db, $question_id, $data) {
    $db->query_prepared(
        "UPDATE questions 
         SET question_text = ?, question_type = ? 
         WHERE question_id = ?",
        [
            $data['question_text'],
            $data['question_type'],
            $question_id
        ]
    );
    
    // Update options if multiple-choice
    if ($data['question_type'] === 'multiple-choice' && isset($data['options'])) {
        // Delete old options
        $db->query_prepared("DELETE FROM options WHERE question_id = ?", [$question_id]);
        
        // Insert new options
        foreach ($data['options'] as $option) {
            if (!empty($option['text'])) {
                $db->query_prepared(
                    "INSERT INTO options (question_id, option_text, is_correct) 
                     VALUES (?, ?, ?)",
                    [
                        $question_id,
                        $option['text'],
                        isset($option['is_correct']) ? 1 : 0
                    ]
                );
            }
        }
    }
    
    return ['success' => true];
}

// Delete question
function deleteQuestion($db, $question_id) {
    $result = $db->query_prepared(
        "DELETE FROM questions WHERE question_id = ?",
        [$question_id]
    );
    
    return ['success' => $result !== false];
}

// Get all results
function getAllResults($db, $quiz_slug = null) {
    if ($quiz_slug) {
        return $db->get_results_prepared(
            "SELECT r.*, q.title as quiz_title 
             FROM quiz_results r
             JOIN quizzes q ON r.quiz_slug = q.quiz_slug
             WHERE r.quiz_slug = ?
             ORDER BY r.completed_at DESC",
            [$quiz_slug]
        );
    }
    
    return $db->get_results(
        "SELECT r.*, q.title as quiz_title 
         FROM quiz_results r
         JOIN quizzes q ON r.quiz_slug = q.quiz_slug
         ORDER BY r.completed_at DESC"
    );
}

// Get quiz statistics
function getQuizStatistics($db, $quiz_slug) {
    return $db->get_row_prepared(
        "SELECT 
            COUNT(*) as total_attempts,
            COALESCE(AVG(score), 0) as avg_score,
            COALESCE(MAX(score), 0) as highest_score,
            COALESCE(MIN(score), 0) as lowest_score,
            COALESCE(AVG(correct_answers), 0) as avg_correct,
            COALESCE(AVG(time_taken), 0) as avg_time
         FROM quiz_results 
         WHERE quiz_slug = ?",
        [$quiz_slug]
    );
}

/**
 * HELPER FUNCTIONS
 */

function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

function formatTime($seconds) {
    $minutes = floor($seconds / 60);
    $secs = $seconds % 60;
    return sprintf("%02d:%02d", $minutes, $secs);
}

function getDifficultyClass($difficulty) {
    $classes = [
        'Mudah' => 'easy',
        'Sedang' => 'medium',
        'Sulit' => 'hard'
    ];
    return $classes[$difficulty] ?? 'medium';
}

function getResultMessage($percentage) {
    if ($percentage >= 80) {
        return [
            'emoji' => '🎉',
            'title' => 'Luar Biasa!',
            'message' => 'Anda adalah Marvel Expert!'
        ];
    } elseif ($percentage >= 60) {
        return [
            'emoji' => '👍',
            'title' => 'Bagus!',
            'message' => 'Anda cukup mengenal Marvel Universe!'
        ];
    } else {
        return [
            'emoji' => '💪',
            'title' => 'Tetap Semangat!',
            'message' => 'Terus belajar tentang Marvel Universe!'
        ];
    }
}
?>