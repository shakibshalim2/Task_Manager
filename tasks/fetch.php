<?php
require_once '../config/database.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireLogin();

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $userId = getUserId();
    
    $stmt = $db->prepare("
        SELECT id, title, description, status, created_at 
        FROM tasks 
        WHERE user_id = ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$userId]);
    $tasks = $stmt->fetchAll();
    
    jsonResponse(true, 'Tasks fetched successfully', $tasks);
    
} catch(PDOException $e) {
    jsonResponse(false, 'Failed to fetch tasks');
}
?>
