<?php
include 'get_stats.php'; 

$response = [
    'reports' => (int)($reports_count ?? 0),
    'donations' => (int)($donations_count ?? 0),
    'complaints' => (int)($complaints_count ?? 0),
    'users' => (int)($users_count ?? 0)
];

header('Content-Type: application/json');
echo json_encode($response);
?>