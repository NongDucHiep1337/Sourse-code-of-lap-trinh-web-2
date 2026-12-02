<?php require_once 'includes/header.php'; 
$faqs = [
    ["Tôi muốn thuê laptop một ngày thôi có được không?", "Chúng tôi có dịch vụ cho thuê ngắn hạn theo ngày nên quý khách có nhu cầu thuê theo ngày, tuần hay tháng đều được hỗ trợ linh hoạt trên hệ thống Laptop's King."],
    ["Khi thuê tôi có phải cọc trước không?", "Tại Laptop's King, quý khách có thể thanh toán trực tiếp toàn bộ chi phí thuê ngay khi đặt đơn (tiền mặt tại quầy hoặc chuyển khoản QR) với thủ tục xác minh CCCD đơn giản, minh bạch."],
    ["Tôi có được chọn laptop theo hãng mình thích không?", "Khách hàng hoàn toàn có quyền chọn thuê theo hãng mà mình yêu thích. Chúng tôi có đầy đủ các hãng như Apple (MacBook), Dell, HP, ASUS, Lenovo, Acer…"],
    ["Khi thuê tôi có được yêu cầu cài sẵn phần mềm không?", "Dịch vụ cho thuê laptop của chúng tôi sẵn sàng cài đặt sẵn hệ điều hành và các phần mềm chuyên dụng theo đúng yêu cầu ghi chú của khách hàng."],
    ["Tôi muốn thuê số lượng lớn có được không?", "Công ty luôn sẵn sàng số lượng máy dự phòng lớn để hỗ trợ tối đa cho sự kiện, đào tạo, hội thảo — từ 1 máy đến hàng trăm máy đồng bộ cấu hình."],
    ["Tôi muốn thuê máy tính và lấy ngay trong ngày được không?", "Hoàn toàn được đối với các đơn lẻ hoặc số lượng vừa. Với số lượng lớn cho sự kiện, quý khách nên đặt trước để đội kỹ thuật setup đồng bộ chu đáo nhất."],
    ["Thủ tục cho thuê máy tính như thế nào?", "Thủ tục rất đơn giản: Quý khách đăng ký tài khoản, chọn mẫu máy, nhập thông tin (Họ tên, SĐT, CCCD, địa chỉ) và thanh toán trên website để nhận máy ngay."],
    ["Nếu tôi trả trễ hẹn so với hợp đồng thì có bị tính phí không?", "Có. Nếu trả máy trễ hẹn so với ngày kết thúc trên đơn, hệ thống sẽ tính phí trả trễ bằng 15% đơn giá ngày của dòng máy đó cho mỗi ngày trễ hạn."],
    ["Tôi có được tự tay test máy trước khi thuê không?", "Tất nhiên rồi. Quý khách có thể đến trực tiếp văn phòng showroom của Laptop's King tại 232 Chu Văn An, Bình Thạnh, TP.HCM để tự tay trải nghiệm và kiểm tra máy trước khi nhận."],
    ["Ngoài máy tính laptop thì công ty còn cho thuê thiết bị nào khác?", "Để đáp ứng nhu cầu đa dạng của khách hàng doanh nghiệp và sự kiện, chúng tôi còn cung cấp dịch vụ cho thuê PC, iMac, máy chiếu, màn hình và bộ phát WiFi."]
];
?>

<section class="bg-primary text-white py-5">
    <div class="container">
        <h1 class="fw-bold mb-1">Câu Hỏi Thường Gặp (FAQ)</h1>
        <p class="mb-0 opacity-75">Giải đáp nhanh mọi thắc mắc về dịch vụ cho thuê laptop tại Laptop's King</p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                <?php foreach ($faqs as $i => $item): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                            <span class="badge bg-primary me-2"><?= $i + 1 ?></span> <?= htmlspecialchars($item[0]) ?>
                        </button>
                    </h2>
                    <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary lh-lg">
                            <?= htmlspecialchars($item[1]) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>