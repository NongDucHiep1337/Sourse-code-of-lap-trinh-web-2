<?php
require_once 'config/db.php';

// Bắt buộc đăng nhập mới được thuê
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: auth.php?msg=login_required");
    exit;
}

$laptopId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT l.*, c.name AS category_name FROM laptops l JOIN categories c ON l.category_id = c.id WHERE l.id = ?");
$stmt->execute([$laptopId]);
$laptop = $stmt->fetch();

if (!$laptop || (int)$laptop['available_quantity'] <= 0 || $laptop['status'] !== 'available') {
    header("Location: " . BASE_URL . "/services.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName  = trim($_POST['customer_name']);
    $customerPhone = trim($_POST['customer_phone']);
    $cccd          = trim($_POST['cccd']);
    $address       = trim($_POST['address']);
    $note          = trim($_POST['note']);
    $rentType      = $_POST['rent_type']; // day, week, month
    $quantity      = max(1, (int)$_POST['quantity']);
    $startDate     = $_POST['start_date'];
    $paymentMethod = $_POST['payment_method']; // cash | transfer

    // Quy đổi sang tổng số ngày
    if ($rentType === 'week') {
        $totalDays = $quantity * 7;
    } elseif ($rentType === 'month') {
        $totalDays = $quantity * 30;
    } else {
        $totalDays = $quantity;
    }

    $calc = calculateRentalPrice($laptop['daily_price'], $totalDays);
    $baseAmount = $calc['total'];
    $endDate = date('Y-m-d', strtotime($startDate . " + $totalDays days"));
    $orderCode = 'LK' . date('ymd') . rand(100, 999);

    // Tiền mặt tại quầy -> Đã thanh toán & Đang thuê luôn; Chuyển khoản QR -> Chờ duyệt
    if ($paymentMethod === 'cash') {
        $paymentStatus = 'paid';
        $rentalStatus  = 'active';
    } else {
        $paymentStatus = 'pending_approval';
        $rentalStatus  = 'pending';
    }

    if ($customerName && $customerPhone && $cccd && $address && $startDate) {
        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare("INSERT INTO rentals 
                (order_code, user_id, laptop_id, customer_name, customer_phone, cccd, address, note, rent_type, total_days, start_date, end_date, base_amount, final_amount, payment_method, payment_status, rental_status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([
                $orderCode, $_SESSION['user']['id'], $laptop['id'], $customerName, $customerPhone,
                $cccd, $address, $note, $rentType, $totalDays, $startDate, $endDate,
                $baseAmount, $baseAmount, $paymentMethod, $paymentStatus, $rentalStatus
            ]);
            $newAvailable = max(0, (int)$laptop['available_quantity'] - 1);
            $newStatus = ($newAvailable <= 0) ? 'out_of_stock' : 'available';
            $pdo->prepare("UPDATE laptops SET available_quantity = ?, status = ? WHERE id = ?")
                ->execute([$newAvailable, $newStatus, $laptop['id']]);
            $newOrderId = $pdo->lastInsertId();

            // Cập nhật trạng thái máy thành đang cho thuê / giữ chỗ
            $pdo->prepare("UPDATE laptops SET status = 'rented' WHERE id = ?")->execute([$laptop['id']]);
            $pdo->commit();

            header("Location: invoice.php?id=" . $newOrderId . "&created=1");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Có lỗi xảy ra: " . $e->getMessage();
        }
    } else {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-bag-check text-primary me-2"></i>Đăng Ký Thuê Laptop</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="rentForm">
        <div class="row g-4">
            <!-- Cột trái: Thông tin khách hàng -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold text-primary mb-3">1. Thông tin người thuê</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Họ và tên *</label>
                            <input type="text" name="customer_name" class="form-control" required
                                   value="<?= htmlspecialchars($_SESSION['user']['full_name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số điện thoại *</label>
                            <input type="text" name="customer_phone" class="form-control" required
                                   value="<?= htmlspecialchars($_SESSION['user']['phone']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số Căn cước công dân (CCCD) *</label>
                            <input type="text" name="cccd" class="form-control" placeholder="Nhập 12 số CCCD" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ngày nhận máy *</label>
                            <input type="date" name="start_date" id="startDate" class="form-control"
                                   min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Địa chỉ nhận máy / cư trú *</label>
                            <input type="text" name="address" class="form-control" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Ghi chú (nếu có)</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Ví dụ: Cài sẵn Office, Photoshop, giao giờ hành chính..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Chọn gói thuê -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-primary mb-3">2. Chọn gói thời gian thuê</h5>
                    <ul class="nav nav-pills mb-3" id="rentTab">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" data-type="day" onclick="selectRentType('day', this)">Thuê theo Ngày</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-type="week" onclick="selectRentType('week', this)">Thuê theo Tuần (-10%)</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-type="month" onclick="selectRentType('month', this)">Thuê theo Tháng (-25%)</button>
                        </li>
                    </ul>
                    <input type="hidden" name="rent_type" id="rentTypeInput" value="day">

                    <div class="row align-items-center g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" id="quantityLabel">Nhập số ngày thuê:</label>
                            <input type="number" name="quantity" id="quantityInput" class="form-control form-control-lg fw-bold"
                                   min="1" value="1" required oninput="updateSummary()">
                        </div>
                        <div class="col-md-7">
                            <div class="alert alert-info mb-0 small">
                                <strong>Quy tắc tự động quy đổi ưu đãi:</strong><br>
                                Khi thuê lẻ ngày (ví dụ 10 ngày = 1 tuần + 3 ngày lẻ, 15 ngày = 2 tuần + 1 ngày lẻ), hệ thống tự động áp dụng mức giảm 10% cho mỗi tròn tuần và 25% cho mỗi tròn tháng!
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Tóm tắt máy & Phương thức thanh toán -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-primary mb-3">3. Tóm tắt đơn & Thanh toán</h5>
                    <div class="d-flex gap-3 align-items-center border-bottom pb-3 mb-3">
                        <img src="assets/images/<?= htmlspecialchars($laptop['image']) ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=200&q=80'"
                             class="rounded-3 object-fit-contain bg-light p-1" style="width: 80px; height: 65px;">
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($laptop['name']) ?></h6>
                            <div class="small text-muted">Đơn giá gốc: <strong><?= formatVND($laptop['daily_price']) ?>/ngày</strong></div>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Tổng thời gian thuê:</span>
                            <strong id="summaryDays">1 ngày</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small text-muted">
                            <span>Chi tiết gói áp dụng:</span>
                            <span id="summaryBreakdown" class="text-end">1 ngày lẻ</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Tổng thanh toán ngay:</span>
                            <span class="fs-4 fw-bold text-danger" id="summaryTotal"><?= formatVND($laptop['daily_price']) ?></span>
                        </div>
                    </div>

                    <label class="form-label fw-bold">Chọn hình thức thanh toán:</label>
                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="payCash" value="cash" checked onchange="toggleQR()">
                        <label class="form-check-label fw-semibold" for="payCash">
                            <i class="bi bi-cash-coin text-success me-1"></i>Tiền mặt tại quầy
                            <small class="d-block text-muted fw-normal">Ghi nhận Đã thanh toán ngay lập tức khi nhận máy.</small>
                        </label>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-3">
                        <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="payTransfer" value="transfer" onchange="toggleQR()">
                        <label class="form-check-label fw-semibold" for="payTransfer">
                            <i class="bi bi-qr-code-scan text-primary me-1"></i>Chuyển khoản ngân hàng (Mã QR)
                            <small class="d-block text-muted fw-normal">Quét mã QR để chuyển khoản, đơn chuyển sang Chờ Admin xác nhận.</small>
                        </label>
                    </div>

                    <!-- Khung QR hiện ra khi chọn Chuyển khoản -->
                    <div id="qrBox" class="text-center border rounded-4 p-3 mb-3 bg-light d-none">
                        <p class="small fw-bold text-primary mb-2">Quét mã QR bên dưới để thanh toán</p>
                        <img id="qrImage" src="https://img.vietqr.io/image/MB-0914857199-compact2.png?amount=<?= $laptop['daily_price'] ?>&addInfo=THUE%20LAPTOP"
                             alt="Mã QR chuyển khoản" class="img-fluid rounded-3 shadow-sm mb-2" style="max-width: 210px;">
                        <div class="small text-muted">
                            Ngân hàng: <strong>MB Bank</strong> | STK: <strong>0914857199</strong><br>
                            Chủ TK: <strong>LAPTOPS KING</strong>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary btn-lg w-100 fw-bold rounded-3">
                        Xác Nhận Đặt Thuê & Thanh Toán
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const dailyPrice = <?= (float)$laptop['daily_price'] ?>;

function formatVND(num) {
    return Math.round(num).toLocaleString('vi-VN') + 'đ';
}

function selectRentType(type, btn) {
    document.querySelectorAll('#rentTab .nav-link').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('rentTypeInput').value = type;

    const labelMap = {
        'day': 'Nhập số ngày thuê:',
        'week': 'Nhập số tuần thuê (1 tuần = 7 ngày):',
        'month': 'Nhập số tháng thuê (1 tháng = 30 ngày):'
    };
    document.getElementById('quantityLabel').innerText = labelMap[type];
    updateSummary();
}

function updateSummary() {
    const type = document.getElementById('rentTypeInput').value;
    const qty = Math.max(1, parseInt(document.getElementById('quantityInput').value) || 1);

    let totalDays = qty;
    if (type === 'week') totalDays = qty * 7;
    if (type === 'month') totalDays = qty * 30;

    const months = Math.floor(totalDays / 30);
    const remAfterMonths = totalDays % 30;
    const weeks = Math.floor(remAfterMonths / 7);
    const days = remAfterMonths % 7;

    const total = Math.round(
        months * (30 * dailyPrice * 0.75) +
        weeks  * (7  * dailyPrice * 0.90) +
        days   * dailyPrice
    );

    let parts = [];
    if (months > 0) parts.push(`${months} tháng (-25%)`);
    if (weeks > 0)  parts.push(`${weeks} tuần (-10%)`);
    if (days > 0)   parts.push(`${days} ngày lẻ`);

    document.getElementById('summaryDays').innerText = totalDays + ' ngày';
    document.getElementById('summaryBreakdown').innerText = parts.join(' + ');
    document.getElementById('summaryTotal').innerText = formatVND(total);

    // Cập nhật số tiền động trên mã QR
    document.getElementById('qrImage').src =
        `https://img.vietqr.io/image/MB-0914857199-compact2.png?amount=${total}&addInfo=THUE%20LAPTOP%20${totalDays}NGAY`;
}

function toggleQR() {
    const isTransfer = document.getElementById('payTransfer').checked;
    const qrBox = document.getElementById('qrBox');
    const submitBtn = document.getElementById('submitBtn');
    if (isTransfer) {
        qrBox.classList.remove('d-none');
        submitBtn.innerText = 'Thanh Toán (Tôi đã chuyển khoản)';
        submitBtn.classList.replace('btn-primary', 'btn-success');
    } else {
        qrBox.classList.add('d-none');
        submitBtn.innerText = 'Xác Nhận Đặt Thuê & Thanh Toán';
        submitBtn.classList.replace('btn-success', 'btn-primary');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>