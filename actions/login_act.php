<?php
require '../config/db.php';

$u = $_POST['username'];
$p = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$u]);
$user = $stmt->fetch();

if ($user && password_verify($p, $user['password'])) {
    if($user['status'] == 0) die("帳號停用中");
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['real_name'] = $user['real_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['dept_id'] = $user['dept_id'];
    $_SESSION['theme_idx'] = $user['theme_idx'];
    
    header("Location: ../dashboard.php");
} else {
    echo "<script>alert('帳號或密碼錯誤'); location.href='../index.php';</script>";
}
?>