<?php
require_once __DIR__ . '/../config/db.php';
$current_page = basename($_SERVER['PHP_SELF']);

$nav_categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop's King - Hệ Thống Cho Thuê Máy Tính Xách Tay Chuyên Nghiệp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-lk sticky-top no-print">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-laptop-fill me-2 fs-3"></i>
            <div>
                <span>LAPTOP'S KING</span>
                <small class="d-block text-muted" style="font-size: 0.68rem; font-weight: 600; letter-spacing: 1px;">RENTAL & SOLUTIONS</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/about.php">Giới thiệu</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $current_page == 'services.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/services.php">
                        Dịch vụ
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item fw-bold text-primary" href="<?= BASE_URL ?>/services.php">Tất cả Laptop cho thuê</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php foreach ($nav_categories as $cat): ?>
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>/services.php?cat=<?= htmlspecialchars($cat['slug']) ?>">
                                    <i class="bi <?= htmlspecialchars($cat['icon_class']) ?> me-2 text-primary"></i><?= htmlspecialchars($cat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($current_page, ['faq.php', 'privacy.php', 'terms.php']) ? 'active' : '' ?>" href="<?= BASE_URL ?>/faq.php">
                        Hỗ trợ
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/faq.php"><i class="bi bi-question-circle me-2 text-primary"></i>Câu hỏi thường gặp</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/privacy.php"><i class="bi bi-shield-lock me-2 text-primary"></i>Chính sách bảo mật</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/terms.php"><i class="bi bi-file-text me-2 text-primary"></i>Điều khoản sử dụng</a></li>
                    </ul>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/index.php" class="btn btn-warning btn-sm fw-semibold rounded-pill px-3">
                            <i class="bi bi-speedometer2 me-1"></i>Quản trị Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/my_orders.php" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3">
                            <i class="bi bi-receipt me-1"></i>Đơn thuê của tôi
                        </a>
                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm rounded-pill px-3 dropdown-toggle fw-semibold" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user']['full_name']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/my_orders.php">Lịch sử & Tra cứu đơn</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth.php" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-person-fill me-1"></i>Đăng nhập / Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>