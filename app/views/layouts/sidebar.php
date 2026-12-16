<div class="col-lg-3 col-md-4">
    <div class="app-card sidebar-card mb-3">
        <div class="list-group list-group-flush">
            <a href="index.php?action=students" class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= empty($_GET['class_code']) ? 'active-filter' : '' ?>">
                <i class="bi bi-grid-fill"></i>
                <span>Tất cả Sinh viên</span>
            </a>
        </div>
    </div>
    <div class="app-card sidebar-card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span>Lọc theo Lớp</span>
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($classes as $c): ?>
                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($_GET['class_code']) && $_GET['class_code'] == $c['class_code']) ? 'active-filter' : '' ?>">
                    <span class="text-truncate me-2"><?= htmlspecialchars($c['class_name']) ?></span>
                    <span class="badge badge-soft-slate rounded-pill"><?= htmlspecialchars($c['class_code']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
