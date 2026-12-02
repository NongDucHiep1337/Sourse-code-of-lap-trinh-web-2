<?php
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT r.*, l.name AS laptop_name, l.brand, l.specs, l.daily_price 
                       FROM rentals r 
                       JOIN laptops l ON r.laptop_id = l.id 
                       WHERE r.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Không tìm thấy hóa đơn!</div></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="container py-5">
    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success rounded-4 no-print">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Đặt thuê thành công!</strong> Mã đơn hàng của bạn là <strong><?= htmlspecialchars($order['order_code']) ?></strong>.
            <?= $order['payment_status'] === 'pending_approval' ? 'Đơn chuyển khoản QR đang chờ Admin xác nhận.' : 'Đơn hàng đã được ghi nhận thanh toán.' ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow rounded-4 p-4 p-md-5 mx-auto" style="max-width: 820px;">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1">LAPTOP'S KING</h3>
                <p class="small text-muted mb-0">232 Chu Văn An, P. Bình Thạnh, TP. Hồ Chí Minh</p>
                <p class="small text-muted mb-0">Hotline: 0914 857 199</p>
            </div>
            <div class="text-end">
                <h4 class="fw-bold mb-1">HÓA ĐƠN THANH TOÁN</h4>
                <div class="text-primary fw-bold">Mã đơn: #<?= htmlspecialchars($order['order_code']) ?></div>
                <small class="text-muted">Ngày lập: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="fw-bold text-uppercase text-muted small">Thông tin khách hàng</h6>
                <p class="mb-1"><strong>Họ tên:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p class="mb-1"><strong>Số điện thoại:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                <p class="mb-1"><strong>Số CCCD:</strong> <?= htmlspecialchars($order['cccd']) ?></p>
                <p class="mb-0"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <h6 class="fw-bold text-uppercase text-muted small">Trạng thái thanh toán</h6>
                <p class="mb-1">
                    <strong>Hình thức:</strong> <?= $order['payment_method'] === 'cash' ? 'Tiền mặt tại quầy' : 'Chuyển khoản QR' ?>
                </p>
                <p class="mb-1">
                    <strong>Thanh toán:</strong>
                    <span class="badge <?= $order['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning text-dark' ?>">
                        <?= $order['payment_status'] === 'paid' ? 'ĐÃ THANH TOÁN' : 'CHỜ DUYỆT CHUYỂN KHOẢN' ?>
                    </span>
                </p>
                <p class="mb-0"><strong>Thời hạn:</strong> <?= date('d/m/Y', strtotime($order['start_date'])) ?> - <?= date('d/m/Y', strtotime($order['end_date'])) ?></p>
            </div>
        </div>

        <table class="table table-bordered align-middle mb-4">
            <thead class="table-light">
                <tr>
                    <th>Thiết bị / Khoản mục</th>
                    <th class="text-center">Đơn giá / Ngày</th>
                    <th class="text-center">Thời lượng</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($order['laptop_name']) ?></strong> (<?= htmlspecialchars($order['brand']) ?>)<br>
                        <small class="text-muted"><?= htmlspecialchars($order['specs']) ?></small>
                        <?php if ($order['note']): ?>
                            <div class="small text-primary mt-1">Ghi chú: <?= htmlspecialchars($order['note']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center"><?= formatVND($order['daily_price']) ?></td>
                    <td class="text-center"><?= $order['total_days'] ?> ngày</td>
                    <td class="text-end fw-semibold"><?= formatVND($order['base_amount']) ?></td>
                </tr>
                <?php if ($order['late_days'] > 0): ?>
                <tr>
                    <td colspan="3" class="text-danger">Phí trả trễ hạn (<?= $order['late_days'] ?> ngày × 15% giá ngày)</td>
                    <td class="text-end text-danger fw-semibold"><?= formatVND($order['late_fee']) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($order['damage_fee'] > 0): ?>
                <tr>
                    <td colspan="3" class="text-danger">Phí bồi thường / sửa chữa hư hỏng thiết bị</td>
                    <td class="text-end text-danger fw-semibold"><?= formatVND($order['damage_fee']) ?></td>
                </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-primary">
                    <th colspan="3" class="text-end fs-5">TỔNG CỘNG THANH TOÁN:</th>
                    <th class="text-end fs-5 text-danger"><?= formatVND($order['final_amount']) ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between align-items-center no-print">
            <a href="my_orders.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Quay lại đơn thuê</a>
            <button onclick="window.print()" class="btn btn-primary fw-bold px-4"><i class="bi bi-printer me-1"></i>In hóa đơn</button>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>