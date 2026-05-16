<?php
require_once '../config/db.php';
    
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $uid   = (int)$_SESSION['user_id'];
    $matId = (int)($_POST['material_id'] ?? 0);
    $score = (int)($_POST['score'] ?? 0);
    $total = (int)($_POST['total'] ?? 0);

    if ($matId > 0 && $total > 0) {

        $conn->query("
            INSERT INTO practice_history
            (user_id, material_id, score, total_questions)
            VALUES
            ($uid, $matId, $score, $total)
        ");
    }
}

header('Content-Type: application/json');
echo json_encode(['ok' => true]);