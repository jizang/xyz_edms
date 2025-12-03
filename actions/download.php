<?php
require '../config/db.php';
require '../core/functions.php';
checkAuth();

$id = $_GET['id'] ?? 0;

// 1. 取得檔案並檢查權限
$where = getPermSql($_SESSION['role'], $_SESSION['dept_id'], $_SESSION['user_id']);
$stmt = $pdo->prepare("SELECT * FROM files f WHERE id = ? AND is_deleted = 0 AND $where");
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file) die("檔案不存在或無權限存取");

$path = '../uploads/' . $file['sys_name'];

if (file_exists($path)) {
    header('Content-Type: ' . $file['file_type']);
    header('Content-Disposition: attachment; filename="' . basename($file['ori_name']) . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
} else {
    die("實體檔案遺失");
}
?>