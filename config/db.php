<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tự động xác định thư mục gốc của dự án
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (strpos($scriptDir, '/admin') !== false) {
    $projectRoot = substr($scriptDir, 0, strpos($scriptDir, '/admin'));
} else {
    $projectRoot = rtrim($scriptDir, '/');
}
define('BASE_URL', $projectRoot === '' ? '' : $projectRoot);

$host = 'localhost';
$dbname = 'laptop_king';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

function formatVND($amount) {
    return number_format((float)$amount, 0, ',', '.') . 'đ';
}

/**
 * Quy đổi số ngày thuê sang gói ưu đãi:
 * - 1 tháng (30 ngày): giảm 25%
 * - 1 tuần (7 ngày): giảm 10%
 * - Ngày lẻ còn lại: tính 100% giá ngày
 */
function calculateRentalPrice($dailyPrice, $totalDays) {
    $totalDays = max(1, (int)$totalDays);
    $months = intdiv($totalDays, 30);
    $remAfterMonths = $totalDays % 30;
    $weeks = intdiv($remAfterMonths, 7);
    $days = $remAfterMonths % 7;

    $monthPrice = $months * (30 * $dailyPrice * 0.75);
    $weekPrice  = $weeks  * (7  * $dailyPrice * 0.90);
    $dayPrice   = $days   * $dailyPrice;

    $total = round($monthPrice + $weekPrice + $dayPrice);

    $parts = [];
    if ($months > 0) $parts[] = "$months tháng (giảm 25%)";
    if ($weeks > 0)  $parts[] = "$weeks tuần (giảm 10%)";
    if ($days > 0)   $parts[] = "$days ngày lẻ";

    return [
        'total' => $total,
        'breakdown' => implode(' + ', $parts)
    ];
}
?>