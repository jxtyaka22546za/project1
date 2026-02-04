<?php
session_start(); 
require 'db_connect.php';
header('Content-Type: application/json');

$name_or_alias = $_SESSION['username'] ?? $_POST['name_or_alias'] ?? null;

if (!$name_or_alias) {
    echo json_encode(['error' => 'ไม่พบข้อมูลผู้ใช้งาน กรุณาล็อกอินใหม่']);
    exit;
}

try {
    $pdo->beginTransaction();

    $sqlReport = "INSERT INTO reports (topic, name_or_alias, address, details, status) VALUES (?, ?, ?, ?, 'รอดำเนินการ')";
    $stmt = $pdo->prepare($sqlReport);
    $stmt->execute([
        $_POST['topic'] ?? 'ไม่มีหัวข้อ', 
        $name_or_alias, 
        $_POST['address'] ?? '', 
        $_POST['details'] ?? ''
    ]);

    $updateScore = "UPDATE users SET points = points + 10 WHERE username = ? AND role = 'member'";
    $stmtScore = $pdo->prepare($updateScore);
    $stmtScore->execute([$name_or_alias]);

    $queryRank = "SELECT username, points FROM users WHERE role = 'member' ORDER BY points DESC";
    $allUsers = $pdo->query($queryRank)->fetchAll(PDO::FETCH_ASSOC);

    $currentRank = 0;
    foreach ($allUsers as $index => $user) {
        if ($user['username'] === $name_or_alias) {
            $currentRank = $index + 1;
            break;
        }
    }

    $pdo->commit();

    echo json_encode([
        'message' => 'บันทึกสำเร็จ!',
        'new_points' => 10,
        'current_rank' => $currentRank,
        'leaderboard' => array_slice($allUsers, 0, 10)
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
}
?>