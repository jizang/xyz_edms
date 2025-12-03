<?php
require 'config/db.php';
if(isset($_SESSION['user_id'])) header("Location: dashboard.php");
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>系統登入</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { width: 350px; padding: 20px; border-radius: 10px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card">
        <h4 class="text-center mb-4 text-primary">企業檔案管理系統</h4>
        <form action="actions/login_act.php" method="POST">
            <div class="mb-3">
                <label>帳號</label>
                <input type="text" name="username" class="form-control" placeholder="請輸入帳號" required>
            </div>
            <div class="mb-3">
                <label>密碼</label>
                <input type="password" name="password" class="form-control" placeholder="請輸入密碼" required>
            </div>
            <button class="btn btn-primary w-100">登入</button>
        </form>
        <div class="text-center mt-3 text-muted small">
            預設帳號: admin / manager / staff<br>密碼皆為: 123456
        </div>
    </div>
</body>
</html>