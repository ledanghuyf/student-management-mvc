<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square text-warning fs-5"></i>
            <span>Cập nhật Người dùng</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&id=<?= urlencode($user['username']) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự nếu muốn đổi" minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= ($user['role'] === 'user') ? 'selected' : '' ?>>user</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Cập nhật
                    </button>
                    <a href="index.php?action=users" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
