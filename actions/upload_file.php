<?php
require '../config/db.php';
require '../core/functions.php';
checkAuth();

if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $f = $_FILES['file'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    
    // 安全檢查：禁止危險檔案
    if (in_array($ext, ['php', 'exe', 'sh', 'js', 'html'])) {
        die("禁止上傳此類型的檔案");
    }

    $sysName = uniqid() . '.' . $ext;
    $target = '../uploads/' . $sysName;

    if (move_uploaded_file($f['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO files (user_id, dept_id, ori_name, sys_name, file_size, file_type, note) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            $_SESSION['dept_id'],
            $f['name'],
            $sysName,
            $f['size'],
            mime_content_type($target),
            $_POST['note'] ?? ''
        ]);
        header("Location: ../dashboard.php");
    } else {
        echo "上傳失敗";
    }
}
?>