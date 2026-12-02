<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/auth.php");
    exit;
}

// Thêm laptop mới
if (isset($_POST['add_laptop'])) {
    $catId      = (int)$_POST['category_id'];
    $name       = trim($_POST['name']);
    $brand      = trim($_POST['brand']);
    $specs      = trim($_POST['specs']);
    $dailyPrice = (float)$_POST['daily_price'];
    $quantity   = max(1, (int)$_POST['quantity']);
    $imageName  = 'default_laptop.jpg';

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowedExt)) {
            $imageName = 'laptop_' . time() . '_' . rand(100, 999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/images/' . $imageName);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO laptops (category_id, name, brand, specs, daily_price, total_quantity, available_quantity, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available')");
    $stmt->execute([$catId, $name, $brand, $specs, $dailyPrice, $quantity, $quantity, $imageName]);
    header("Location: " . BASE_URL . "/admin/laptops.php?msg=added");
    exit;
}

// Cập nhật số lượng & trạng thái máy
if (isset($_POST['update_stock'])) {
    $id        = (int)$_POST['laptop_id'];
    $totalQty  = max(1, (int)$_POST['total_quantity']);
    $availQty  = max(0, min($totalQty, (int)$_POST['available_quantity']));
    $status    = $_POST['status'];

    if ($availQty <= 0) {
        $status = 'out_of_stock';
    } elseif ($status === 'out_of_stock' && $availQty > 0) {
        $status = 'available';
    }

    if (in_array($status, ['available', 'out_of_stock', 'maintenance'])) {
        $pdo->prepare("UPDATE laptops SET total_quantity = ?, available_quantity = ?, status = ? WHERE id = ?")
            ->execute([$totalQty, $availQty, $status, $id]);
    }
    header("Location: " . BASE_URL . "/admin/laptops.php?msg=updated");
    exit;
}

// Xóa máy
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM laptops WHERE id = ?")->execute([$id]);
    header("Location: " . BASE_URL . "/admin/laptops.php?msg=deleted");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$laptops = $pdo->query("SELECT l.*, c.name AS category_name FROM laptops l JOIN categories c ON l.category_id = c.id ORDER BY l.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Quản Lý Kho Laptop</h2>
            <p class="text-muted mb-0">Quản lý số lượng từng mẫu máy, giá thuê ngày và trạng thái sẵn sàng / hết hàng</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/admin/index.php" class="btn btn-outline-secondary">← Quản lý Đơn thuê</a>
            <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addLaptopModal">
                <i class="bi bi-plus-circle me-1"></i>Thêm Laptop Mới
            </button>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">Đã cập nhật dữ liệu kho laptop!</div>
    <?php endif; ?>

    <div class="table-responsive shadow-sm rounded-4">
        <table class="table table-hover align-middle bg-white mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên Laptop</th>
                    <th>Phân khúc</th>
                    <th>Cấu hình</th>
                    <th>Giá / ngày</th>
                    <th style="width: 290px;">Số lượng (Còn / Tổng) & Trạng thái</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($laptops as $l): ?>
                <tr>
                    <td>
                        <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($l['image']) ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=150&q=80'"
                             style="width: 70px; height: 50px; object-fit: contain;" class="bg-light rounded p-1">
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($l['name']) ?></strong>
                        <small class="d-block text-muted">Hãng: <?= htmlspecialchars($l['brand']) ?></small>
                    </td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($l['category_name']) ?></span></td>
                    <td class="small"><?= htmlspecialchars($l['specs']) ?></td>
                    <td class="fw-bold text-primary"><?= formatVND($l['daily_price']) ?></td>
                    <td>
                        <form method="POST" class="row g-1 align-items-center">
                            <input type="hidden" name="laptop_id" value="<?= $l['id'] ?>">
                            <div class="col-3">
                                <input type="number" name="available_quantity" class="form-control form-control-sm"
                                       min="0" max="<?= (int)$l['total_quantity'] ?>" value="<?= (int)$l['available_quantity'] ?>" title="Số máy còn sẵn">
                            </div>
                            <div class="col-3">
                                <input type="number" name="total_quantity" class="form-control form-control-sm"
                                       min="1" value="<?= (int)$l['total_quantity'] ?>" title="Tổng số lượng máy">
                            </div>
                            <div class="col-4">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="available" <?= $l['status'] === 'available' ? 'selected' : '' ?>>Sẵn sàng</option>
                                    <option value="out_of_stock" <?= ($l['status'] === 'out_of_stock' || (int)$l['available_quantity'] <= 0) ? 'selected' : '' ?>>Đang hết hàng</option>
                                    <option value="maintenance" <?= $l['status'] === 'maintenance' ? 'selected' : '' ?>>Bảo trì</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <button type="submit" name="update_stock" class="btn btn-sm btn-success w-100" title="Lưu">
                                    <i class="bi bi-check"></i>
                                </button>
                            </div>
                        </form>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/laptops.php?delete=<?= $l['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Xóa laptop này khỏi danh sách?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm Laptop -->
<div class="modal fade" id="addLaptopModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm Laptop Mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Phân khúc *</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-8">
                        <label class="form-label fw-semibold">Tên Laptop *</label>
                        <input type="text" name="name" class="form-control" placeholder="VD: Dell XPS 13 9310" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-semibold">Hãng *</label>
                        <input type="text" name="brand" class="form-control" placeholder="Dell" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Thông số cấu hình *</label>
                    <input type="text" name="specs" class="form-control" placeholder="Core i7 | RAM 16GB | SSD 512GB | 13.4 FHD+" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label fw-semibold">Giá thuê theo ngày (VNĐ) *</label>
                        <input type="number" name="daily_price" class="form-control" min="10000" step="5000" placeholder="150000" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label fw-semibold">Số lượng máy *</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="5" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Hình ảnh máy (lưu vào assets/images/)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" name="add_laptop" class="btn btn-primary fw-bold">Lưu Laptop</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>