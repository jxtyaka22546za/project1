<?php
require 'db_connect.php';
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$data = json_decode($json, true);

$report_id = $data['id'] ?? null;
$new_status = $data['status'] ?? null;

if (!$report_id || !$new_status) {
    echo json_encode(['error' => 'ข้อมูลไม่ครบถ้วน']);
    exit;
}

try {
    $sql = "UPDATE reports SET status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'status' => $new_status,
        'id' => $report_id
    ]);

    echo json_encode(['message' => 'อัปเดตสำเร็จ']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'เกิดข้อผิดพลาด SQL: ' . $e->getMessage()]);
}
?>