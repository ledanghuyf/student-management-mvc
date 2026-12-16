<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square text-warning fs-5"></i>
            <span>Cập nhật Ngành đào tạo</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=major-edit&id=<?= urlencode($major['major_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã ngành (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($major['major_code']) ?>" disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tên ngành đào tạo</label>
                    <input type="text" name="major_name" class="form-control" minlength="2" maxlength="100" value="<?= htmlspecialchars($major['major_name']) ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Cập nhật
                    </button>
                    <a href="index.php?action=majors" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
