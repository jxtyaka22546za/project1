<?php
require 'db_connect.php'; 

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "SELECT id, item_type, donor_name, donated_at, status FROM donations ORDER BY donated_at DESC";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>