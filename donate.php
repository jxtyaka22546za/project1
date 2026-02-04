<?php
require 'db_connect.php';
header('Content-Type: application/json; charset=utf-8');

$item_type = $_POST['item_type'] ?? '';
$details = $_POST['details'] ?? '';

$image_url = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $target_dir = "../../uploads/";
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_url = $file_name;
    }
}

try {
    $sql = "INSERT INTO donations (item_type, details, image_url, status) VALUES (?, ?, ?, 'รอดำเนินการ')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$item_type, $details, $image_url]);
    
    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>