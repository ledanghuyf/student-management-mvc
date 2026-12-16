<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-person-fill-add text-primary fs-5"></i>
            <span>Thêm mới Người dùng</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-create">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" placeholder="Ví dụ: giangvien01" minlength="3" maxlength="50" pattern="[A-Za-z0-9_]{3,50}" title="Từ 3-50 ký tự (chữ, số hoặc dấu '_')" value="<?= htmlspecialchars($username ?? '') ?>" required>
                    <div class="form-text">Từ 3-50 ký tự, không chứa khoảng trắng hoặc ký tự đặc biệt.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= (isset($role) && $role === 'user') ? 'selected' : '' ?>>user</option>
                        <option value="admin" <?= (isset($role) && $role === 'admin') ? 'selected' : '' ?>>admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Lưu người dùng
                    </button>
                    <a href="index.php?action=users" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
