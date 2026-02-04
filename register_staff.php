<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('รหัสผ่านไม่ตรงกัน'); window.history.back();</script>";
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetchColumn() > 0) {
            echo "<script>alert('มีชื่อผู้ใช้หรืออีเมลนี้แล้ว'); window.history.back();</script>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'staff';

            $stmt = $pdo->prepare("INSERT INTO users (email, username, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$email, $username, $hashed_password, $role])) {
                echo "<script>alert('สมัครสมาชิกสำเร็จ'); window.location.href='../../login-officer.html';</script>";
            }
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}