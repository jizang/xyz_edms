<?php
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

function formatSize($bytes) {
    if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
    return $bytes . ' bytes';
}

// 根據權限產生 SQL 條件
function getPermSql($role, $deptId, $userId) {
    if ($role === 'admin') return "1=1"; // 看全部
    if ($role === 'manager') return "f.dept_id = $deptId"; // 看部門
    return "f.user_id = $userId"; // 看自己
}
?>