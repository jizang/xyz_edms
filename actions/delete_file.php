<?php
require '../config/db.php';
require '../core/functions.php';
checkAuth();

$id = $_POST['id'];
$user = $_SESSION['user_id'];
$role = $_SESSION['role'];

// 權限檢查：只有本人或 Admin 可刪除
$sql = "SELECT user_id FROM files WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$fileOwner = $stmt->fetchColumn();

if ($role === 'admin' || $fileOwner == $user) {
    // 軟刪除
    $stmt = $pdo->prepare("UPDATE files SET is_deleted = 1 WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'msg' => '無權限']);
}
?>