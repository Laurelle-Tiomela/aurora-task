<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
   
    $pdo->prepare("DELETE FROM tasks WHERE user_id = ?")->execute([$user_id]);

    
    $stmt = $pdo->prepare("INSERT INTO tasks (id, user_id, title, category, priority, due_date, tags, content, is_pinned, is_complete) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($data as $task) {
        $stmt->execute([
            $task['id'],
            $user_id,
            $task['title'],
            $task['category'],
            $task['priority'],
            $task['dueDate'] ?: null,
            json_encode($task['tags']),
            json_encode($task['content']),
            $task['isPinned'] ? 1 : 0,
            $task['isComplete'] ? 1 : 0
        ]);
    }
    echo json_encode(['status' => 'success']);
}