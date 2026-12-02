<?php
require_once 'includes/header.php';
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
?>

<!-- KHỐI 1: BANNER -->
<section class="hero-banner">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="hero-title mb-4">Cho Thuê Laptop Giá Rẻ Toàn Quốc</h1>
                <p class="lead mb-4 opacity-90">
                    Chuyên cho thuê các thiết bị công nghệ với chất lượng đảm bảo và giá thành cạnh tranh. Khách hàng có nhu cầu thuê Laptop Văn phòng, Laptop Gaming, Macbook vui lòng chọn máy trực tuyến hoặc liên hệ để được tư vấn gói thuê ngày, tuần, tháng ưu đãi nhất.
                </p>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="services.php" class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 shadow-sm">
                        BẮT ĐẦU THUÊ NGAY
                    </a>
                    <span class="fs-5 fw-bold">Bắt đầu từ 49k/ Ngày*</span>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="assets/images/banner_laptop.png"
                     onerror="this.src='https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80'"
                     alt="Cho thuê Laptop Laptop's King"
                     class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- KHỐI 2: ĐIỂM MẠNH & CAM KẾT -->
<section class="py-5 my-4">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-box bg-light border">
                            <div class="display-4 fw-bold text-primary">7+</div>
                            <div class="text-muted fw-semibold mt-1">Năm kinh nghiệm</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <img src="assets/images/support_1.jpg"
                             onerror="this.src='https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=500&q=80'"
                             class="img-fluid rounded-4 shadow-sm w-100 h-100 object-fit-cover" alt="Đội ngũ kỹ thuật">
                    </div>
                    <div class="col-6">
                        <img src="assets/images/support_2.jpg"
                             onerror="this.src='https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=500&q=80'"
                             class="img-fluid rounded-4 shadow-sm w-100 h-100 object-fit-cover" alt="Tư vấn tận tâm">
                    </div>
                    <div class="col-6">
                        <div class="stat-box bg-primary text-white shadow">
                            <div class="display-5 fw-bold">24/7</div>
                            <div class="fw-medium mt-1">Hỗ trợ kỹ thuật tận nơi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <span class="text-primary fw-bold text-uppercase small">LAPTOP'S KING</span>
                <h2 class="fw-bold display-6 mt-1 mb-2">Khách hàng tin chọn chúng tôi</h2>
                <p class="text-muted mb-4">như một ưu tiên hàng đầu khi muốn thuê laptop đa dạng cấu hình từ A – Z</p>

                <div class="d-flex gap-3 mb-4">
                    <div class="feature-icon-circle"><i class="bi bi-hdd-rack-fill"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Cam kết thời gian hoạt động 99,9%</h5>
                        <p class="text-muted small mb-0">Laptop của chúng tôi được kiểm tra và bảo trì định kỳ, đảm bảo máy luôn trong tình trạng tốt, hoạt động ổn định liên tục suốt thời gian bạn sử dụng.</p>
                    </div>
                </div>

                <div class="d-flex gap-3 mb-4">
                    <div class="feature-icon-circle"><i class="bi bi-headset"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Hỗ trợ chuyên nghiệp 24/7</h5>
                        <p class="text-muted small mb-0">Đội ngũ nhân viên hỗ trợ giàu kinh nghiệm của Laptop's King luôn sẵn sàng giải đáp mọi thắc mắc và cài đặt sẵn phần mềm theo yêu cầu.</p>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <div class="feature-icon-circle"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Hỗ trợ kỹ thuật nhanh chóng 24/7</h5>
                        <p class="text-muted small mb-0">Giao máy tận nơi, hỗ trợ đổi máy dự phòng tức thì mang đến cho bạn sự an tâm tối đa.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KHỐI 3: DỊCH VỤ CHÍNH CỦA LAPTOP'S KING -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Dịch vụ chính của Laptop's King</h2>
            <p class="text-muted">Đa dạng phân khúc cấu hình — Gói thuê linh hoạt theo Ngày, Tuần (giảm 10%), Tháng (giảm 25%)</p>
        </div>

        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
            <div class="col-md-6 col-lg-4">
                <div class="service-card d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-badge">
                            <i class="bi <?= htmlspecialchars($cat['icon_class']) ?>"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0"><?= htmlspecialchars($cat['name']) ?></h5>
                            <small class="text-primary fw-bold">
                                <?= htmlspecialchars($cat['price_from_label']) ?>
                            </small>
                        </div>
                    </div>

                    <p class="text-muted small mb-3">
                        <?= htmlspecialchars($cat['short_desc']) ?>
                    </p>

                    <ul class="list-unstyled small mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check2 me-2 text-primary"></i>Kiểm tra kỹ thuật kỹ lưỡng trước khi giao</li>
                        <li class="mb-2"><i class="bi bi-check2 me-2 text-primary"></i>Hỗ trợ cài đặt sẵn phần mềm theo yêu cầu</li>
                        <li class="mb-2"><i class="bi bi-check2 me-2 text-primary"></i>Ưu đãi tự động khi thuê theo Tuần / Tháng</li>
                        <li><i class="bi bi-check2 me-2 text-primary"></i>Thủ tục nhanh gọn, giao nhận tận nơi</li>
                    </ul>

                    <div>
                        <a href="services.php?cat=<?= htmlspecialchars($cat['slug']) ?>"
                           class="btn btn-primary fw-bold px-4 rounded-3">
                            XEM THÊM
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>