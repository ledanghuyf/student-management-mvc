<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGÀNH ĐÀO TẠO</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành đào tạo</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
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
                        <td colspan="4" class="text-center text-muted">Không có ngành đào tạo nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majors as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($m['major_name']) ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int)$m['class_count'] ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center">
                                    <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa ngành đào tạo này sẽ xóa toàn bộ lớp và sinh viên thuộc ngành. Bạn có chắc muốn xóa?')">Xóa</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
