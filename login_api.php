<?php
session_start(); 

// 1. เชื่อมต่อฐานข้อมูล (ไฟล์อยู่ในโฟลเดอร์เดียวกัน)
require_once 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($identifier) || empty($password)) {
        $_SESSION['login_error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 
            
            if ($user['role'] === 'staff') {
    header("Location: admin_dashboard.php"); 
    } 
            else if ($user['role'] === 'member') {
    header("Location: ../../แจ้งปัญหาขยะ.html"); 
    } 
            exit;
        } else {
            // กรณีรหัสผ่านผิดหรือหาชื่อไม่เจอ
            $_SESSION['login_error'] = "ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['login_error'] = "เกิดข้อผิดพลาดในการเชื่อมต่อ: " . $e->getMessage();
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
?>