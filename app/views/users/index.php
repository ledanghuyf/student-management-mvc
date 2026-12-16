<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'self_delete'): ?>
        <div class="alert alert-warning">Không thể xóa tài khoản đang đăng nhập!</div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Không có người dùng nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge bg-danger">admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">user</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($_SESSION['user']['username'] !== $u['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
