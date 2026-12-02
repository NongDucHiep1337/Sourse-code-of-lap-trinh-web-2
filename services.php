<?php
require_once 'includes/header.php';

$catSlug = $_GET['cat'] ?? '';
$search = trim($_GET['q'] ?? '');

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

$sql = "SELECT l.*, c.name AS category_name, c.slug AS category_slug 
        FROM laptops l 
        JOIN categories c ON l.category_id = c.id 
        WHERE 1=1";
$params = [];

if ($catSlug !== '') {
    $sql .= " AND c.slug = ?";
    $params[] = $catSlug;
}
if ($search !== '') {
    $sql .= " AND (l.name LIKE ? OR l.brand LIKE ? OR l.specs LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY (l.available_quantity > 0 AND l.status = 'available') DESC, l.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$laptops = $stmt->fetchAll();
?>

<section class="bg-primary text-white py-4">
    <div class="container">
        <h1 class="fw-bold h2 mb-1">Dịch Vụ Cho Thuê Laptop</h1>
        <p class="mb-0 opacity-75">Chọn cấu hình phù hợp — Thuê theo Tuần giảm 10%, thuê theo Tháng giảm 25%</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= BASE_URL ?>/services.php" class="btn btn-sm rounded-pill px-3 <?= $catSlug === '' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Tất cả (<?= count($laptops) ?>)
                </a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= BASE_URL ?>/services.php?cat=<?= htmlspecialchars($c['slug']) ?>"
                       class="btn btn-sm rounded-pill px-3 <?= $catSlug === $c['slug'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($c['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <form method="GET" class="d-flex gap-2">
                <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= htmlspecialchars($catSlug) ?>"><?php endif; ?>
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="form-control form-control-sm" placeholder="Tìm tên máy, hãng, cấu hình...">
                <button class="btn btn-primary btn-sm px-3"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($laptops)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Không tìm thấy mẫu laptop nào phù hợp với điều kiện lọc.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($laptops as $item): 
            $isOutOfStock = ((int)$item['available_quantity'] <= 0) || ($item['status'] === 'out_of_stock');
            $isMaintenance = ($item['status'] === 'maintenance');
            $canRent = (!$isOutOfStock && !$isMaintenance);
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border shadow-sm rounded-4 overflow-hidden">
                <div class="position-relative bg-light text-center p-3" style="height: 210px;">
                    <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($item['image']) ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=600&q=80'"
                         class="h-100 w-100 object-fit-contain" alt="<?= htmlspecialchars($item['name']) ?>">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-3"><?= htmlspecialchars($item['category_name']) ?></span>

                    <?php if ($isMaintenance): ?>
                        <span class="badge bg-secondary position-absolute top-0 end-0 m-3">Bảo trì</span>
                    <?php elseif ($isOutOfStock): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-3">Đang hết hàng</span>
                    <?php else: ?>
                        <span class="badge bg-success position-absolute top-0 end-0 m-3">Còn <?= (int)$item['available_quantity'] ?> máy</span>
                    <?php endif; ?>
                </div>

                <div class="card-body d-flex flex-column">
                    <small class="text-muted fw-bold"><?= htmlspecialchars($item['brand']) ?></small>
                    <h5 class="fw-bold mb-2"><?= htmlspecialchars($item['name']) ?></h5>
                    <p class="small text-secondary mb-3 flex-grow-1">
                        <i class="bi bi-cpu me-1 text-primary"></i><?= htmlspecialchars($item['specs']) ?>
                    </p>

                    <div class="bg-light border rounded-3 p-2 mb-3 small">
                        <div class="d-flex justify-content-between">
                            <span>Giá theo ngày:</span>
                            <strong class="text-primary"><?= formatVND($item['daily_price']) ?>/ngày</strong>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Gói tuần (7 ngày -10%):</span>
                            <span><?= formatVND($item['daily_price'] * 7 * 0.9) ?></span>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Gói tháng (30 ngày -25%):</span>
                            <span><?= formatVND($item['daily_price'] * 30 * 0.75) ?></span>
                        </div>
                    </div>

                    <?php if ($canRent): ?>
                        <a href="<?= BASE_URL ?>/rent.php?id=<?= $item['id'] ?>" class="btn btn-primary w-100 fw-bold rounded-3">
                            <i class="bi bi-cart-check me-1"></i>Đặt Thuê Máy Này
                        </a>
                    <?php else: ?>
                        <button class="btn btn-danger w-100 fw-bold rounded-3" disabled>
                            <?= $isMaintenance ? 'Đang bảo trì' : 'Đang hết hàng' ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>