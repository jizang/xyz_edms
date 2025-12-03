<?php
require 'config/db.php';
require 'core/functions.php';
checkAuth();
require 'views/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-palette"></i> 介面配色選擇</h5>
            </div>
            <div class="card-body">
                <form action="actions/update_settings.php" method="POST">
                    <div class="d-flex flex-wrap gap-2">
                        <?php 
                        $colors = ['經典藍','森林綠','熱情紅','陽光黃','天空青','優雅紫','活力橘','浪漫粉','冷靜灰','暗夜黑'];
                        foreach($colors as $idx => $name): 
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme_idx" value="<?php echo $idx; ?>" id="t<?php echo $idx; ?>" <?php echo ($_SESSION['theme_idx'] == $idx) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="t<?php echo $idx; ?>"><?php echo $name; ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" name="act" value="theme" class="btn btn-primary mt-3">套用配色</button>
                </form>
            </div>
        </div>

        <?php if($_SESSION['role'] === 'admin'): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-images"></i> 系統 Logo 設定 (管理員專用)</h5>
            </div>
            <div class="card-body">
                <form action="actions/update_settings.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">上傳新 Logo (建議 PNG 格式)</label>
                        <input type="file" name="logo" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" name="act" value="logo" class="btn btn-primary">更新 Logo</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require 'views/footer.php'; ?>