<?php
session_start();

if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') {
    header("Location: admin_dashboard.php");
    exit;
} else if (isset($_SESSION['role']) && $_SESSION['role'] === 'member') {
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: login.php");
    exit;
}
?>