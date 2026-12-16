<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-person-vcard text-primary fs-5"></i>
            <span>Thông tin chi tiết Sinh viên</span>
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle mb-4">
                <tr>
                    <th class="bg-light" width="32%">Mã số sinh viên</th>
                    <td><strong><?= htmlspecialchars($student->student_id) ?></strong></td>
                </tr>
                <tr>
                    <th class="bg-light">Họ và Tên</th>
                    <td><?= htmlspecialchars($student->fullname) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Email</th>
                    <td><?= htmlspecialchars($student->email) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Số điện thoại</th>
                    <td><?= htmlspecialchars($student->phone) ?></td>
                </tr>
                <tr>
                    <th class="bg-light">Lớp học</th>
                    <td><?= htmlspecialchars($student->class_name) ?> <span class="badge badge-soft-slate ms-1"><?= htmlspecialchars($student->class_code) ?></span></td>
                </tr>
                <tr>
                    <th class="bg-light">Ngành đào tạo</th>
                    <td><?= htmlspecialchars($student->major_name) ?></td>
                </tr>
            </table>
            <div class="d-flex gap-2">
                <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-light border">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                </a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="index.php?action=student-edit&id=<?= urlencode($student->student_id) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Chỉnh sửa
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
