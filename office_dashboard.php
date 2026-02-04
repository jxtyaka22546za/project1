<?php
session_start();
require_once 'db_connect.php'; 

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'staff') {
    header("Location: login.php?error=no_permission");
    exit;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role = 'member'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_members = $row['total_users'] ?? 0;
} catch (PDOException $e) {
    $total_members = "N/A";
}

$current_username = htmlspecialchars($_SESSION['username']); 

include 'views/dashboard_template.php'; 
?>