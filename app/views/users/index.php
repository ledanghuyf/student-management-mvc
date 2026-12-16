<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="page-title">
            <i class="bi bi-shield-lock-fill text-primary me-2"></i>Danh sách Người dùng
        </h4>
        <a href="index.php?action=user-create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm người dùng
        </a>
    </div>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'self_delete'): ?>
        <div class="alert alert-warning py-2 small">Không thể xóa tài khoản đang đăng nhập!</div>
    <?php endif; ?>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tên đăng nhập</th>
                        <th>Vai trò</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Không có người dùng nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><span class="fw-semibold text-dark"><?= htmlspecialchars($u['username']) ?></span></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge badge-soft-danger">admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-soft-slate">user</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <?php if ($_SESSION['user']['username'] !== $u['username']): ?>
                                        <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                                            <i class="bi bi-trash"></i> Xóa
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
