<?php
require_once '../config/database.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$taskId = intval($_POST['id'] ?? 0);

if ($taskId === 0) {
    jsonResponse(false, 'Invalid task ID');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $userId = getUserId();
    
    $stmt = $db->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$taskId, $userId]);
    $task = $stmt->fetch();
    
    if (!$task) {
        jsonResponse(false, 'Task not found');
    }
    
    $newStatus = $task['status'] === 'pending' ? 'completed' : 'pending';
    
    $stmt = $db->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$newStatus, $taskId, $userId]);
    
    jsonResponse(true, 'Task status updated', ['status' => $newStatus]);
    
} catch(PDOException $e) {
    jsonResponse(false, 'Failed to update task status');
}
?>
