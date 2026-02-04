<?php
session_start();
require_once 'db_connect.php'; 
header('Content-Type: application/json');

$username = $_SESSION['username'] ?? null;

if ($username) {
    $stmt = $pdo->prepare("SELECT points FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    echo json_encode(['points' => $user ? (int)$user['points'] : 0]);
} else {
    echo json_encode(['points' => 0, 'error' => 'Not logged in']);
}
?>