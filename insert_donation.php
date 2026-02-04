<?php
session_start(); // เริ่ม Session เพื่อดึงชื่อผู้ใช้ที่ล็อกอินอยู่
require 'db_connect.php'; 
header('Content-Type: application/json; charset=utf-8');

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'กรุณาเข้าสู่ระบบก่อนทำรายการ']);
    exit;
}

try {
    $current_user = $_SESSION['username'];
    $item_type  = $_POST['item_type'] ?? '';
    $donor_name = $_POST['donor_name'] ?? $current_user; // ใช้ชื่อจากฟอร์มหรือชื่อ Login
    $details    = $_POST['details'] ?? '';

    if (empty($item_type)) {
        echo json_encode(['error' => 'กรุณาระบุประเภทสิ่งของ']);
        exit;
    }

    // จัดการอัปโหลดรูปภาพ
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../../uploads/donations/'; 
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '_' . uniqid() . '.' . $file_ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    }

    $pdo->beginTransaction();

    $sqlInsert = "INSERT INTO donations (item_type, donor_name, details, image_url, status) 
                  VALUES (:item_type, :donor_name, :details, :image_url, 'Pending')";
    $stmt1 = $pdo->prepare($sqlInsert);
    $stmt1->execute([
        ':item_type'  => $item_type,
        ':donor_name' => $donor_name,
        ':details'    => $details,
        ':image_url'  => $image_name
    ]);

    $updateScore = "UPDATE users SET points = points + 20 WHERE username = ? AND role = 'member'";
    $stmtScore = $pdo->prepare($updateScore);
    $stmtScore->execute([$current_user]);

    $pdo->commit();

    echo json_encode(['message' => 'บันทึกข้อมูลสำเร็จและได้รับ +20 แต้ม!']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['error' => 'SQL Error: ' . $e->getMessage()]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['error' => 'General Error: ' . $e->getMessage()]);
}
?>