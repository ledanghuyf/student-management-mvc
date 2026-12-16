<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="page-title">
            <i class="bi bi-building text-primary me-2"></i>Danh sách Lớp học
        </h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm lớp học
            </a>
        <?php endif; ?>
    </div>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã lớp</th>
                        <th>Tên lớp</th>
                        <th>Ngành đào tạo</th>
                        <th class="text-center">Số sinh viên</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không có lớp học nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($classes as $c): ?>
                            <tr>
                                <td><span class="fw-semibold text-dark"><?= htmlspecialchars($c['class_code']) ?></span></td>
                                <td><?= htmlspecialchars($c['class_name']) ?></td>
                                <td><span class="badge badge-soft-primary"><?= htmlspecialchars($c['major_name']) ?> (<?= htmlspecialchars($c['major_code']) ?>)</span></td>
                                <td class="text-center"><span class="badge badge-soft-slate rounded-pill"><?= (int)$c['student_count'] ?></span></td>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-people"></i> Xem SV
                                    </a>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <a href="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa lớp học này sẽ xóa toàn bộ sinh viên thuộc lớp. Bạn có chắc muốn xóa?')">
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
