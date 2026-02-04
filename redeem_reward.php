<?php
session_start();
require_once 'db_connect.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

$username = $_SESSION['username'];
$json = file_get_contents("php://input");
$data = json_decode($json, true);

$reward_id = $data['reward_id'] ?? null;
$reward_cost = (int)($data['reward_cost'] ?? 0);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT points FROM users WHERE username = ? FOR UPDATE");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception('ไม่พบข้อมูลบัญชีผู้ใช้');
    }

    if ($user['points'] < $reward_cost) {
        throw new Exception('แต้มของคุณไม่เพียงพอ (คุณมี ' . $user['points'] . ' แต้ม)');
    }

    $updateStmt = $pdo->prepare("UPDATE users SET points = points - :cost WHERE username = :user");
    $updateStmt->execute(['cost' => $reward_cost, 'user' => $username]);

    $pdo->commit();

    echo json_encode([
        'message' => 'แลกของรางวัลสำเร็จ!',
        'new_points' => $user['points'] - $reward_cost
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['error' => $e->getMessage()]);
}
?>