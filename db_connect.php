<?php
$host = "localhost";
$user = "root";
$pass = "";        
$db   = "my_auth_system";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>