<?php
require_once '../config/database.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$taskId = intval($_POST['id'] ?? 0);
$title = sanitizeInput($_POST['title'] ?? '');
$description = sanitizeInput($_POST['description'] ?? '');

if ($taskId === 0 || empty($title)) {
    jsonResponse(false, 'Invalid task data');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $userId = getUserId();
    
    $stmt = $db->prepare("SELECT id FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$taskId, $userId]);
    if (!$stmt->fetch()) {
        jsonResponse(false, 'Task not found');
    }
    
    $stmt = $db->prepare("UPDATE tasks SET title = ?, description = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $description, $taskId, $userId]);
    
    jsonResponse(true, 'Task updated successfully');
    
} catch(PDOException $e) {
    jsonResponse(false, 'Failed to update task');
}
?>
