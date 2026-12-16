<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
<?php $currentAction = $_GET['action'] ?? 'students'; ?>
<div class="app-shell">
    <?php if (isset($_SESSION['user'])): ?>
        <aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar">
            <div class="d-flex align-items-center justify-content-between">
                <a class="sidebar-brand flex-grow-1" href="index.php?action=students">
                    <i class="bi bi-mortarboard-fill text-info"></i>
                    <span>QLSV MVC</span>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none me-3" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar"></button>
            </div>
            <nav class="sidebar-nav">
                <div class="sidebar-section-label">Quản lý đào tạo</div>
                <a class="sidebar-link <?= str_starts_with($currentAction, 'student') ? 'active' : '' ?>" href="index.php?action=students">
                    <i class="bi bi-people"></i>
                    <span>Sinh viên</span>
                </a>
                <a class="sidebar-link <?= str_starts_with($currentAction, 'class') ? 'active' : '' ?>" href="index.php?action=classes">
                    <i class="bi bi-building"></i>
                    <span>Lớp học</span>
                </a>
                <a class="sidebar-link <?= str_starts_with($currentAction, 'major') ? 'active' : '' ?>" href="index.php?action=majors">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Ngành đào tạo</span>
                </a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <div class="sidebar-section-label mt-3">Hệ thống</div>
                    <a class="sidebar-link <?= str_starts_with($currentAction, 'user') ? 'active' : '' ?>" href="index.php?action=users">
                        <i class="bi bi-shield-lock"></i>
                        <span>Người dùng</span>
                    </a>
                <?php endif; ?>
            </nav>
            <div class="p-3 border-top border-light border-opacity-10 small text-white-50">
                <i class="bi bi-circle-fill text-success me-1" style="font-size: 0.5rem;"></i>
                Hệ thống quản lý nội bộ
            </div>
        </aside>
    <?php endif; ?>

    <div class="app-main">
        <?php if (isset($_SESSION['user'])): ?>
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="text-muted small d-none d-sm-inline">Hệ thống Quản lý Sinh viên</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="small text-secondary">
                        <i class="bi bi-person-circle me-1"></i>
                        <strong class="text-dark"><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>
                        <span class="badge badge-soft-slate ms-1"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
                    </span>
                    <a href="index.php?action=logout" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </a>
                </div>
            </header>
        <?php endif; ?>

        <main class="flex-grow-1 p-3 p-lg-4">
            <div class="container-fluid app-container px-0">
                <div class="row g-4">
