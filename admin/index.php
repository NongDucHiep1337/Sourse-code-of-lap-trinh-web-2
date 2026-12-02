<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/auth.php");
    exit;
}

// Xử lý duyệt chuyển khoản QR
if (isset($_POST['approve_qr'])) {
    $orderId = (int)$_POST['order_id'];
    $pdo->prepare("UPDATE rentals SET payment_status = 'paid', rental_status = 'active' WHERE id = ?")->execute([$orderId]);
    header("Location: " . BASE_URL . "/admin/index.php?msg=approved");
    exit;
}

// Xử lý trả máy & tính phí phạt (trễ hạn 15% giá ngày + hư hỏng nhập tay)
if (isset($_POST['complete_return'])) {
    $orderId    = (int)$_POST['order_id'];
    $returnDate = $_POST['actual_return_date'];
    $damageFee  = max(0, (float)$_POST['damage_fee']);

    $stmt = $pdo->prepare("SELECT r.*, l.daily_price FROM rentals r JOIN laptops l ON r.laptop_id = l.id WHERE r.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if ($order) {
        $endTs    = strtotime($order['end_date']);
        $returnTs = strtotime($returnDate);
        $lateDays = ($returnTs > $endTs) ? (int)floor(($returnTs - $endTs) / 86400) : 0;

        // Phí trả trễ = 15% giá ngày * số ngày trễ
        $lateFee = round($lateDays * ($order['daily_price'] * 0.15));
        $finalAmount = $order['base_amount'] + $lateFee + $damageFee;

        $upd = $pdo->prepare("UPDATE rentals SET actual_return_date = ?, late_days = ?, late_fee = ?, damage_fee = ?, final_amount = ?, rental_status = 'completed', payment_status = 'paid' WHERE id = ?");
        $upd->execute([$returnDate, $lateDays, $lateFee, $damageFee, $finalAmount, $orderId]);

        // Cộng lại số lượng còn sẵn và mở lại trạng thái available nếu trước đó đang hết hàng
        $pdo->prepare("UPDATE laptops 
                       SET available_quantity = LEAST(total_quantity, available_quantity + 1),
                           status = CASE WHEN status = 'out_of_stock' THEN 'available' ELSE status END
                       WHERE id = ?")->execute([$order['laptop_id']]);
    }
    header("Location: " . BASE_URL . "/admin/index.php?msg=returned");
    exit;
}

// Hủy đơn & hoàn lại số lượng máy
if (isset($_POST['cancel_order'])) {
    $orderId  = (int)$_POST['order_id'];
    $laptopId = (int)$_POST['laptop_id'];

    $pdo->prepare("UPDATE rentals SET rental_status = 'cancelled' WHERE id = ?")->execute([$orderId]);
    $pdo->prepare("UPDATE laptops 
                   SET available_quantity = LEAST(total_quantity, available_quantity + 1),
                       status = CASE WHEN status = 'out_of_stock' THEN 'available' ELSE status END
                   WHERE id = ?")->execute([$laptopId]);

    header("Location: " . BASE_URL . "/admin/index.php?msg=cancelled");
    exit;
}

$orders = $pdo->query("SELECT r.*, l.name AS laptop_name, l.daily_price 
                       FROM rentals r 
                       JOIN laptops l ON r.laptop_id = l.id 
                       ORDER BY r.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Quản Lý Đơn Thuê Laptop</h2>
            <p class="text-muted mb-0">Xác nhận thanh toán QR, bàn giao máy và quyết toán trả máy</p>
        </div>
        <a href="<?= BASE_URL ?>/admin/laptops.php" class="btn btn-primary fw-bold">
            <i class="bi bi-laptop me-1"></i>Quản Lý Danh Sách Laptop
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">Cập nhật trạng thái đơn hàng thành công!</div>
    <?php endif; ?>

    <div class="table-responsive shadow-sm rounded-4">
        <table class="table table-bordered table-hover align-middle bg-white mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng & CCCD</th>
                    <th>Laptop thuê</th>
                    <th>Thời hạn thuê</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th style="width: 220px;">Thao tác Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td class="fw-bold text-primary"><?= htmlspecialchars($o['order_code']) ?></td>
                    <td class="small">
                        <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br>
                        SĐT: <?= htmlspecialchars($o['customer_phone']) ?><br>
                        CCCD: <?= htmlspecialchars($o['cccd']) ?><br>
                        Đ/C: <?= htmlspecialchars($o['address']) ?>
                        <?php if ($o['note']): ?><div class="text-primary">Ghi chú: <?= htmlspecialchars($o['note']) ?></div><?php endif; ?>
                    </td>
                    <td class="small">
                        <strong><?= htmlspecialchars($o['laptop_name']) ?></strong><br>
                        Giá ngày: <?= formatVND($o['daily_price']) ?>
                    </td>
                    <td class="small">
                        <strong><?= $o['total_days'] ?> ngày</strong><br>
                        Từ: <?= date('d/m/Y', strtotime($o['start_date'])) ?><br>
                        Hẹn trả: <strong><?= date('d/m/Y', strtotime($o['end_date'])) ?></strong>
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
                        $badges = [
                            'pending'   => ['bg-warning text-dark', 'Chờ duyệt'],
                            'active'    => ['bg-primary', 'Đang cho thuê'],
                            'completed' => ['bg-success', 'Đã trả máy'],
                            'cancelled' => ['bg-danger', 'Đã hủy']
                        ];
                        ?>
                        <span class="badge <?= $badges[$o['rental_status']][0] ?>"><?= $badges[$o['rental_status']][1] ?></span>
                    </td>
                    <td class="small">
                        <strong class="text-danger fs-6"><?= formatVND($o['final_amount']) ?></strong>
                        <?php if ($o['late_fee'] > 0): ?>
                            <div class="text-danger">Trễ <?= $o['late_days'] ?> ngày: +<?= formatVND($o['late_fee']) ?></div>
                        <?php endif; ?>
                        <?php if ($o['damage_fee'] > 0): ?>
                            <div class="text-danger">Hư hỏng: +<?= formatVND($o['damage_fee']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <?php if ($o['payment_status'] === 'pending_approval' && $o['rental_status'] === 'pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <button type="submit" name="approve_qr" class="btn btn-sm btn-success w-100 fw-semibold">
                                        <i class="bi bi-check2-circle"></i> Duyệt QR & Giao máy
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if ($o['rental_status'] === 'active'): ?>
                                <button class="btn btn-sm btn-primary w-100 fw-semibold" data-bs-toggle="modal" data-bs-target="#returnModal<?= $o['id'] ?>">
                                    <i class="bi bi-box-arrow-in-left"></i> Nhận Trả Máy
                                </button>
                            <?php endif; ?>

                            <a href="<?= BASE_URL ?>/invoice.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark w-100">
                                <i class="bi bi-receipt"></i> Hóa đơn
                            </a>

                            <?php if (in_array($o['rental_status'], ['pending', 'active'])): ?>
                                <form method="POST" onsubmit="return confirm('Xác nhận hủy đơn này?')">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <input type="hidden" name="laptop_id" value="<?= $o['laptop_id'] ?>">
                                    <button type="submit" name="cancel_order" class="btn btn-sm btn-outline-danger w-100">Hủy đơn</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <?php if ($o['rental_status'] === 'active'): ?>
                        <div class="modal fade" id="returnModal<?= $o['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Quyết Toán Trả Máy #<?= htmlspecialchars($o['order_code']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <p class="small text-muted mb-3">
                                            Ngày hẹn trả: <strong><?= date('d/m/Y', strtotime($o['end_date'])) ?></strong> |
                                            Phí trễ tự động: <strong>15% × <?= formatVND($o['daily_price']) ?> = <?= formatVND($o['daily_price'] * 0.15) ?>/ngày trễ</strong>.
                                        </p>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Ngày khách trả thực tế *</label>
                                            <input type="date" name="actual_return_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Phí phạt hư hỏng (VNĐ) — Nhập 0 nếu máy nguyên vẹn</label>
                                            <input type="number" name="damage_fee" class="form-control" min="0" step="10000" value="0" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        <button type="submit" name="complete_return" class="btn btn-success fw-bold">Hoàn Tất Trả Máy</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>