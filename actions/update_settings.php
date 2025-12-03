<?php
require '../config/db.php';
require '../core/functions.php';
checkAuth();

$act = $_POST['act'] ?? '';

if ($act === 'theme') {
    $idx = intval($_POST['theme_idx']);
    $stmt = $pdo->prepare("UPDATE users SET theme_idx = ? WHERE id = ?");
    $stmt->execute([$idx, $_SESSION['user_id']]);
    $_SESSION['theme_idx'] = $idx;
    header("Location: ../settings.php");
}

if ($act === 'logo' && $_SESSION['role'] === 'admin') {
    if ($_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $newName = 'logo_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], '../assets/logo/' . $newName);
        
        $pdo->prepare("UPDATE settings SET v = ? WHERE k = 'site_logo'")->execute([$newName]);
    }
    header("Location: ../settings.php");
}
?>