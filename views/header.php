<?php
// 讀取 Logo
$stmt = $pdo->query("SELECT v FROM settings WHERE k='site_logo'");
$logoFile = $stmt->fetchColumn();
$logoPath = "assets/logo/" . ($logoFile ? $logoFile : 'default.png');
$themeClass = "theme-" . ($_SESSION['theme_idx'] ?? 0);
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>企業檔案管理系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="<?php echo $themeClass; ?>">
<nav class="navbar navbar-expand-lg shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <?php if(file_exists($logoPath)): ?>
                <img src="<?php echo $logoPath; ?>" height="40" alt="Logo" class="me-2">
            <?php endif; ?>
            檔案管理系統
        </a>
        <div class="d-flex">
            <span class="navbar-text me-3 text-muted">
                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['real_name']; ?> (<?php echo $_SESSION['role']; ?>)
            </span>
            <a href="settings.php" class="btn btn-outline-secondary btn-sm me-2"><i class="fas fa-cog"></i> 設定</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> 登出</a>
        </div>
    </div>
</nav>
<div class="container">