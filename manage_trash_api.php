<?php
require 'db_connect.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT id, topic, name_or_alias, address, details, image_url, status, reported_at 
            FROM reports 
            WHERE is_deleted = 0 
            ORDER BY reported_at DESC";

    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>