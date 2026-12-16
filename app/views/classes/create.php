<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-building-add text-primary fs-5"></i>
            <span>Thêm mới Lớp học</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=class-create">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" placeholder="Ví dụ: DA23TTA" minlength="2" maxlength="15" pattern="[A-Za-z0-9_-]{2,15}" title="Từ 2-15 ký tự (chữ, số, '-' hoặc '_')" value="<?= htmlspecialchars($class_code ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" placeholder="Ví dụ: Đại học Công nghệ thông tin A 2023" minlength="2" maxlength="100" value="<?= htmlspecialchars($class_name ?? '') ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Ngành đào tạo</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn Ngành --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= (isset($major_code) && $major_code === $m['major_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?> (<?= htmlspecialchars($m['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Lưu lớp học
                    </button>
                    <a href="index.php?action=classes" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
