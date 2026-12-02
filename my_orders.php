<?php
require_once 'includes/header.php';

$keyword = trim($_GET['search'] ?? '');
$orders = [];

if ($keyword !== '') {
    // Tra cứu công khai theo Mã đơn hàng hoặc Số điện thoại
    $stmt = $pdo->prepare("SELECT r.*, l.name AS laptop_name, l.daily_price 
                           FROM rentals r 
                           JOIN laptops l ON r.laptop_id = l.id 
                           WHERE r.order_code = ? OR r.customer_phone = ? 
                           ORDER BY r.id DESC");
    $stmt->execute([$keyword, $keyword]);
    $orders = $stmt->fetchAll();
} elseif (isset($_SESSION['user'])) {
    // Hiển thị toàn bộ lịch sử đơn của tài khoản đang đăng nhập
    $stmt = $pdo->prepare("SELECT r.*, l.name AS laptop_name, l.daily_price 
                           FROM rentals r 
                           JOIN laptops l ON r.laptop_id = l.id 
                           WHERE r.user_id = ? 
                           ORDER BY r.id DESC");
    $stmt->execute([$_SESSION['user']['id']]);
    $orders = $stmt->fetchAll();
}
?>

<div class="container py-5">
    <div class="row justify-content-between align-items-center mb-4 g-3">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Theo Dõi & Tra Cứu Đơn Thuê</h2>
            <p class="text-muted mb-0">Xem lịch sử đơn của bạn hoặc tra cứu nhanh bằng Mã đơn hàng / Số điện thoại</p>
        </div>
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>" class="form-control"
                       placeholder="Nhập Mã đơn (VD: LK261201...) hoặc Số điện thoại...">
                <button class="btn btn-primary px-4 fw-semibold">Tra cứu</button>
                <?php if ($keyword): ?>
                    <a href="my_orders.php" class="btn btn-outline-secondary">Xóa lọc</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light border text-center py-5 rounded-4">
            <p class="text-muted mb-3">Chưa có đơn hàng nào được tìm thấy.</p>
            <a href="services.php" class="btn btn-primary">Chọn Laptop để thuê ngay</a>
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm rounded-4">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="table-primary">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Laptop thuê</th>
                        <th>Thời gian</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái đơn</th>
                        <th>Tổng tiền</th>
                        <th>Hóa đơn</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= htmlspecialchars($o['order_code']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($o['laptop_name']) ?></div>
                            <small class="text-muted">Người nhận: <?= htmlspecialchars($o['customer_name']) ?> - <?= htmlspecialchars($o['customer_phone']) ?></small>
                        </td>
                        <td class="small">
                            <strong><?= $o['total_days'] ?> ngày</strong><br>
                            <?= date('d/m/Y', strtotime($o['start_date'])) ?> → <?= date('d/m/Y', strtotime($o['end_date'])) ?>
                        </td>
                        <td>
                            <?php if ($o['payment_status'] === 'paid'): ?>
                                <span class="badge bg-success">Đã thanh toán</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Chờ duyệt QR</span>
                            <?php endif; ?>
                            <small class="d-block text-muted"><?= $o['payment_method'] === 'cash' ? 'Tiền mặt' : 'Chuyển khoản QR' ?></small>
                        </td>
                        <td>
                            <?php
                            $statusMap = [
                                'pending'   => ['bg-warning text-dark', 'Chờ xác nhận'],
                                'active'    => ['bg-primary', 'Đang thuê'],
                                'completed' => ['bg-success', 'Đã trả máy'],
                                'cancelled' => ['bg-danger', 'Đã hủy']
                            ];
                            $st = $statusMap[$o['rental_status']];
                            ?>
                            <span class="badge <?= $st[0] ?>"><?= $st[1] ?></span>
                        </td>
                        <td>
                            <div class="fw-bold text-danger"><?= formatVND($o['final_amount']) ?></div>
                            <?php if ($o['late_fee'] > 0 || $o['damage_fee'] > 0): ?>
                                <small class="text-danger d-block">(Gồm phí phạt: <?= formatVND($o['late_fee'] + $o['damage_fee']) ?>)</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="invoice.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-receipt"></i> Xem hóa đơn
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>