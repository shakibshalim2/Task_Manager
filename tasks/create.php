<?php
require_once '../config/database.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$title = sanitizeInput($_POST['title'] ?? '');
$description = sanitizeInput($_POST['description'] ?? '');

if (empty($title)) {
    jsonResponse(false, 'Task title is required');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $userId = getUserId();
    
    $stmt = $db->prepare("INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $title, $description]);
    
    jsonResponse(true, 'Task created successfully');
    
} catch(PDOException $e) {
    jsonResponse(false, 'Failed to create task: ' . $e->getMessage());
}
?>
