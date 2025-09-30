<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

$email = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    jsonResponse(false, 'All fields are required');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        jsonResponse(false, 'Invalid email or password');
    }
    
    if (password_verify($password, $user['password'])) {
        setUserSession($user['id'], $user['username']);
        jsonResponse(true, 'Login successful');
    } else {
        jsonResponse(false, 'Invalid email or password');
    }
    
} catch(PDOException $e) {
    jsonResponse(false, 'Login failed. Please try again.');
}
?>
