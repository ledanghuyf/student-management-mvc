<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-lg-9 col-md-8">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="page-title">
            <i class="bi bi-people-fill text-primary me-2"></i>Danh sách Sinh viên
            <?php if (!empty($_GET['class_code'])): ?>
                <span class="badge badge-soft-primary ms-2"><?= htmlspecialchars($_GET['class_code']) ?></span>
            <?php endif; ?>
        </h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=student-create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm sinh viên
            </a>
        <?php endif; ?>
    </div>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>MSSV</th>
                        <th>Họ và Tên</th>
                        <th>Email</th>
                        <th>Lớp</th>
                        <th>Ngành</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Không có sinh viên nào trong danh sách.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $st): ?>
                            <tr>
                                <td><span class="fw-semibold text-dark"><?= htmlspecialchars($st->student_id) ?></span></td>
                                <td><?= htmlspecialchars($st->fullname) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($st->email) ?></td>
                                <td><span class="badge badge-soft-primary"><?= htmlspecialchars($st->class_name) ?></span></td>
                                <td class="small"><?= htmlspecialchars($st->major_name) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=student-detail&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i> Xem
                                    </a>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=student-edit&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-warning btn-sm" title="Sửa">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <a href="index.php?action=student-delete&id=<?= urlencode($st->student_id) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')" title="Xóa">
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
