<?php
require 'db_connect.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT id, topic, name_or_alias, address, details, image_url, status, reported_at 
            FROM reports 
            WHERE is_deleted = 0 
            ORDER BY reported_at DESC";

    $stmt = $pdo->query($sql);
    $reports = $stmt->fetchAll();

    echo json_encode($reports);
    
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error', 'message' => $e->getMessage()]);
}
?>