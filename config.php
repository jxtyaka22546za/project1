<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "my_auth_system";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>