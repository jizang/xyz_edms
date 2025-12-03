<?php
require 'config/db.php';
require 'core/functions.php';
checkAuth();

// 處理搜尋
$where = getPermSql($_SESSION['role'], $_SESSION['dept_id'], $_SESSION['user_id']);
$params = [];
if (!empty($_GET['q'])) {
    $where .= " AND (ori_name LIKE ? OR note LIKE ?)";
    $params[] = "%".$_GET['q']."%";
    $params[] = "%".$_GET['q']."%";
}

$sql = "SELECT f.*, u.real_name, d.dept_name 
        FROM files f 
        JOIN users u ON f.user_id = u.id 
        JOIN departments d ON f.dept_id = d.id 
        WHERE is_deleted = 0 AND $where 
        ORDER BY f.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$files = $stmt->fetchAll();

require 'views/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <form class="d-flex" action="dashboard.php" method="GET">
            <input class="form-control me-2" type="search" name="q" placeholder="搜尋檔名或備註..." value="<?php echo htmlspecialchars($_GET['q']??''); ?>">
            <button class="btn btn-outline-secondary" type="submit">搜尋</button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-cloud-upload-alt"></i> 上傳檔案
        </button>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>檔名</th>
                    <th>備註</th>
                    <th>部門 / 上傳者</th>
                    <th>大小</th>
                    <th>上傳時間</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($files as $f): ?>
                <tr>
                    <td>
                        <i class="fas fa-file text-muted"></i> 
                        <?php echo htmlspecialchars($f['ori_name']); ?>
                    </td>
                    <td class="text-muted small"><?php echo htmlspecialchars($f['note']); ?></td>
                    <td>
                        <span class="badge bg-secondary"><?php echo $f['dept_name']; ?></span>
                        <small><?php echo $f['real_name']; ?></small>
                    </td>
                    <td><?php echo formatSize($f['file_size']); ?></td>
                    <td><?php echo date('Y/m/d H:i', strtotime($f['created_at'])); ?></td>
                    <td>
                        <a href="actions/download.php?id=<?php echo $f['id']; ?>" class="btn btn-sm btn-success" title="下載"><i class="fas fa-download"></i></a>
                        
                        <?php if($_SESSION['role'] == 'admin' || $f['user_id'] == $_SESSION['user_id']): ?>
                            <button onclick="editNote(<?php echo $f['id']; ?>, '<?php echo htmlspecialchars($f['note']); ?>')" class="btn btn-sm btn-info text-white" title="編輯備註"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteFile(<?php echo $f['id']; ?>)" class="btn btn-sm btn-danger" title="刪除"><i class="fas fa-trash"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if(empty($files)) echo '<div class="p-3 text-center text-muted">目前沒有檔案</div>'; ?>
    </div>
</div>

<!-- 上傳 Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="actions/upload_file.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">上傳新檔案</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">選擇檔案</label>
                    <input type="file" name="file" class="form-control" required>
                    <div class="form-text">支援 PDF, Office, 圖片, ZIP 等格式。</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">備註說明</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="請輸入檔案說明..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">開始上傳</button>
            </div>
        </form>
    </div>
</div>

<!-- 編輯備註 Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">編輯備註</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="noteForm">
                    <input type="hidden" name="id" id="fileId">
                    <textarea name="note" id="noteText" class="form-control" rows="3"></textarea>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="saveNote()" class="btn btn-primary">儲存變更</button>
            </div>
        </div>
    </div>
</div>

<?php require 'views/footer.php'; ?>