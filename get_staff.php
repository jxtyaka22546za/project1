<?php
require_once 'db_connect.php'; 

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$sql = "SELECT id, username, email, role, created_at FROM users WHERE role = 'staff'";

$result = $conn->query($sql);

$data = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

$conn->close();
?>