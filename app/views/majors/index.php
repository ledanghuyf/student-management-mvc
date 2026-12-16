<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="page-title">
            <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Danh sách Ngành đào tạo
        </h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm ngành đào tạo
            </a>
        <?php endif; ?>
    </div>
    <div class="app-card">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã ngành</th>
                        <th>Tên ngành đào tạo</th>
                        <th class="text-center">Số lớp học</th>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <th class="text-center">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($majors)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Không có ngành đào tạo nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($majors as $m): ?>
                            <tr>
                                <td><span class="fw-semibold text-dark"><?= htmlspecialchars($m['major_code']) ?></span></td>
                                <td><?= htmlspecialchars($m['major_name']) ?></td>
                                <td class="text-center"><span class="badge badge-soft-slate rounded-pill"><?= (int)$m['class_count'] ?></span></td>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <td class="text-center text-nowrap">
                                        <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-outline-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>
                                        <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa ngành đào tạo này sẽ xóa toàn bộ lớp và sinh viên thuộc ngành. Bạn có chắc muốn xóa?')">
                                            <i class="bi bi-trash"></i> Xóa
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
