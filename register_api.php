<?php
session_start();
require_once 'db_connect.php'; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? ''; 
    $role     = 'member';

    $errors = [];

    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    }

    if ($password !== $confirm_password) {
        $errors[] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password, $role]);
            
            $_SESSION['success_message'] = "สมัครสมาชิกสำเร็จ!";
            header("Location: ../../login.html"); 
            exit;

        } catch (PDOException $e) {
            die("เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $e->getMessage());
        }
    } else {
        echo "<script>alert('".implode("\\n", $errors)."'); window.history.back();</script>";
    }
}
?>