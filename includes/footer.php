<footer class="bg-dark text-light pt-5 pb-4 mt-5 no-print">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold text-white mb-3"><i class="bi bi-laptop-fill text-primary me-2"></i>LAPTOP'S KING</h5>
                <p class="text-secondary small">
                    Đơn vị chuyên cung cấp dịch vụ cho thuê laptop, Macbook, thiết bị CNTT chất lượng cao trên toàn quốc. Phục vụ 24/24 kể cả Chủ nhật và ngày lễ.
                </p>
                <p class="small mb-1"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Km6, Phường Minh Xuân, TP. Tuyên Quang</p>
                <p class="small mb-1"><i class="bi bi-telephone-fill text-primary me-2"></i>Hotline 24/7: 0914 857 199</p>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold text-white mb-3">Danh mục cho thuê</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?= BASE_URL ?>/services.php?cat=van-phong" class="text-secondary text-decoration-none">Cho thuê Laptop Văn phòng</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/services.php?cat=gaming" class="text-secondary text-decoration-none">Cho thuê Laptop Gaming</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/services.php?cat=macbook" class="text-secondary text-decoration-none">Cho thuê Macbook / Đồ họa</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/services.php?cat=su-kien" class="text-secondary text-decoration-none">Cho thuê Laptop Sự kiện số lượng lớn</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold text-white mb-3">Hỗ trợ khách hàng</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?= BASE_URL ?>/faq.php" class="text-secondary text-decoration-none">Câu hỏi thường gặp</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/privacy.php" class="text-secondary text-decoration-none">Chính sách bảo mật</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/terms.php" class="text-secondary text-decoration-none">Điều khoản sử dụng</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>/my_orders.php" class="text-secondary text-decoration-none">Tra cứu đơn hàng</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center text-secondary small">
            &copy; <?= date('Y') ?> Laptop's King. All rights reserved.
        </div>
    </div>
</footer>

<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTopBtn" class="btn btn-dark shadow no-print" title="Lên đầu trang">
    <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>