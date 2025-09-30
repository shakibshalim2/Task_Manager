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
    
    $stmt = $db->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$taskId, $userId]);
    
    if ($stmt->rowCount() > 0) {
        jsonResponse(true, 'Task deleted successfully');
    } else {
        jsonResponse(false, 'Task not found');
    }
    
} catch(PDOException $e) {
    jsonResponse(false, 'Failed to delete task');
}
?>
