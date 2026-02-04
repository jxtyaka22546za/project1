<?php
require_once 'config.php'; 

header('Content-Type: application/json; charset=utf-8');

try {
    $res1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM reports WHERE status = 'รอดำเนินการ'");
    $reports = mysqli_fetch_assoc($res1)['total'] ?? 0;

    $res2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM donations WHERE status = 'Pending'");
    $donations = mysqli_fetch_assoc($res2)['total'] ?? 0;

    $res3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE status = 'รอดำเนินการ'");
    $complaints = mysqli_fetch_assoc($res3)['total'] ?? 0;

    $res4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
    $users = mysqli_fetch_assoc($res4)['total'] ?? 0;

    echo json_encode([
        'reports' => (int)$reports,
        'donations' => (int)$donations,
        'complaints' => (int)$complaints,
        'users' => (int)$users
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
exit;