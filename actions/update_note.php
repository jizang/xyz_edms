<?php
require '../config/db.php';
require '../core/functions.php';
checkAuth();

$id = $_POST['id'];
$note = $_POST['note'];

// 這裡簡化權限：只要看得到就能改備註 (或者你要限制只有本人/Admin)
// 若要嚴格限制，請參考 delete_file.php 的邏輯

$stmt = $pdo->prepare("UPDATE files SET note = ? WHERE id = ?");
$stmt->execute([$note, $id]);

echo json_encode(['status' => 'success']);
?>