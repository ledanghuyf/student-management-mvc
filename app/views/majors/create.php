<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-journal-plus text-primary fs-5"></i>
            <span>Thêm mới Ngành đào tạo</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3">
                    <label class="form-label">Mã ngành (Tối đa 5 ký tự)</label>
                    <input type="text" name="major_code" class="form-control" placeholder="Ví dụ: KTPM" minlength="2" maxlength="5" pattern="[A-Za-z0-9]{2,5}" title="Từ 2-5 ký tự chữ và số" value="<?= htmlspecialchars($major_code ?? '') ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tên ngành đào tạo</label>
                    <input type="text" name="major_name" class="form-control" placeholder="Ví dụ: Kỹ thuật Phần mềm" minlength="2" maxlength="100" value="<?= htmlspecialchars($major_name ?? '') ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Lưu ngành đào tạo
                    </button>
                    <a href="index.php?action=majors" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
