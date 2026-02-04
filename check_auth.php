<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../../login-officer.html"); 
    exit();
}
?>