<?php
require_once 'db_connect.php'; 
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$data = json_decode($json, true);

$item_id = $data['id'] ?? null;
$new_status = $data['status'] ?? null;

if (!$item_id || !$new_status) {
    echo json_encode(['error' => 'ข้อมูลไม่ครบถ้วน (PHP รับ ID หรือ Status ไม่ได้)']);
    exit;
}

try {
    $sql = "UPDATE donations SET status = :status WHERE id = :id"; 
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':status' => $new_status,
        ':id' => $item_id
    ]);

    echo json_encode(['message' => 'สำเร็จ']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'เกิดข้อผิดพลาดที่ SQL: ' . $e->getMessage()]);
}
?>