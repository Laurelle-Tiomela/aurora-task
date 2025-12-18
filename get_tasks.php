<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';


header('Content-Type: application/json');


if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY is_pinned DESC, id DESC");
    $stmt->execute([$user_id]);
    $tasks = $stmt->fetchAll();

    
    foreach ($tasks as &$task) {
        $task['tags'] = json_decode($task['tags']);
        $task['content'] = json_decode($task['content']);
        $task['isPinned'] = (bool)$task['is_pinned'];
        $task['isComplete'] = (bool)$task['is_complete'];
        
        
        $task['dueDate'] = $task['due_date'];
    }

    echo json_encode($tasks);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}