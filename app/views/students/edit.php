<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square text-warning fs-5"></i>
            <span>Cập nhật thông tin Sinh viên</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-edit&id=<?= urlencode($student->student_id) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (Chỉ xem)</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($student->student_id) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" minlength="2" maxlength="100" value="<?= htmlspecialchars($student->fullname) ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($student->email) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" class="form-control" maxlength="15" pattern="(0|\+84)[0-9]{9,10}" title="Bắt đầu bằng 0 hoặc +84, gồm 10-11 chữ số" value="<?= htmlspecialchars($student->phone) ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Chuyển sang Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['class_code']) ?>" <?= ($student->class_code == $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Cập nhật
                    </button>
                    <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
