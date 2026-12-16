<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="app-card form-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-person-plus-fill text-primary fs-5"></i>
            <span>Thêm mới Sinh viên</span>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-create">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (MSSV)</label>
                    <input type="text" name="student_id" class="form-control" placeholder="Ví dụ: 110123003" maxlength="9" pattern="[0-9]{9}" title="MSSV gồm đúng 9 chữ số" value="<?= htmlspecialchars($student_id ?? '') ?>" required>
                    <div class="form-text">Gồm đúng 9 chữ số.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Ví dụ: Nguyễn Văn An" minlength="2" maxlength="100" value="<?= htmlspecialchars($fullname ?? '') ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com" maxlength="100" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" class="form-control" placeholder="0901234567" maxlength="15" pattern="(0|\+84)[0-9]{9,10}" title="Bắt đầu bằng 0 hoặc +84, gồm 10-11 chữ số" value="<?= htmlspecialchars($phone ?? '') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Chọn Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <option value="">-- Chọn Lớp --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['class_code']) ?>" <?= (isset($class_code) && $class_code === $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($c['major_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Lưu sinh viên
                    </button>
                    <a href="index.php?action=students" class="btn btn-light border">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
