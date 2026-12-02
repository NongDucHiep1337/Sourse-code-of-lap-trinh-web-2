-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql303.infinityfree.com
-- Generation Time: Dec 02, 2026 at 10:14 AM
-- Server version: 11.4.14-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43585033_laptopking`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `short_desc` varchar(255) DEFAULT NULL,
  `price_from_label` varchar(50) DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT 'bi-laptop'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `slug`, `name`, `short_desc`, `price_from_label`, `icon_class`) VALUES
(1, 'van-phong', 'Laptop Văn phòng', 'Mỏng nhẹ, pin bền, mượt mà tác vụ Word, Excel, họp trực tuyến và kế toán.', 'GIÁ TỪ 80K/ NGÀY', 'bi-laptop'),
(2, 'gaming', 'Laptop Gaming', 'Card đồ họa rời mạnh mẽ, tản nhiệt tối ưu cho game nặng, stream và giải trí.', 'GIÁ TỪ 180K/ NGÀY', 'bi-controller'),
(3, 'macbook', 'Macbook / Đồ họa', 'Thiết kế sang trọng, màn hình chuẩn màu, hiệu năng đỉnh cao cho thiết kế & lập trình.', 'GIÁ TỪ 200K/ NGÀY', 'bi-apple'),
(4, 'su-kien', 'Laptop Sự kiện', 'Số lượng lớn đồng bộ cấu hình, cài sẵn phần mềm hội thảo, đào tạo, thi cử.', 'GIÁ TỪ 60K/ NGÀY', 'bi-calendar-event'),
(5, 'sinh-vien', 'Laptop Cá nhân / Sinh viên', 'Chi phí tiết kiệm, đầy đủ tính năng học tập, làm đồ án và thuyết trình.', 'GIÁ TỪ 49K/ NGÀY', 'bi-mortarboard'),
(6, 'chuyen-dung', 'Laptop Chuyên dụng', 'Cấu hình Workstation RAM khủng, xử lý kỹ thuật, dựng phim 3D và AI.', 'GIÁ TỪ 250K/ NGÀY', 'bi-cpu');

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `specs` text NOT NULL,
  `daily_price` decimal(12,0) NOT NULL,
  `total_quantity` int(11) NOT NULL DEFAULT 5,
  `available_quantity` int(11) NOT NULL DEFAULT 5,
  `image` varchar(255) DEFAULT 'default_laptop.jpg',
  `status` enum('available','out_of_stock','maintenance') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `category_id`, `name`, `brand`, `specs`, `daily_price`, `total_quantity`, `available_quantity`, `image`, `status`, `created_at`) VALUES
(1, 1, 'Dell Latitude 5420 Business', 'Dell', 'Core i5-1145G7 | RAM 16GB | SSD 512GB | 14\" FHD', '100000', 6, 6, 'vp_dell_latitude_5420.jpg', 'available', '2026-12-01 10:28:18'),
(2, 1, 'HP EliteBook 840 G8', 'HP', 'Core i7-1165G7 | RAM 16GB | SSD 512GB | 14\" FHD IPS', '120000', 5, 5, 'vp_hp_elitebook_840_g8.jpg', 'available', '2026-12-01 10:28:18'),
(3, 1, 'Lenovo ThinkPad X1 Carbon Gen 9', 'Lenovo', 'Core i7-1185G7 | RAM 16GB | SSD 512GB | 14\" FHD+', '140000', 1, 0, 'vp_lenovo_thinkpad_x1.jpg', 'out_of_stock', '2026-12-01 10:28:18'),
(4, 1, 'ASUS ExpertBook B1 B1400', 'ASUS', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | 14\" FHD', '85000', 7, 7, 'vp_asus_expertbook_b1.jpg', 'available', '2026-12-01 10:28:18'),
(5, 1, 'Acer TravelMate P2 TMP214', 'Acer', 'Core i5-1135G7 | RAM 8GB | SSD 512GB | 14\" FHD', '80000', 5, 5, 'vp_acer_travelmate_p2.jpg', 'available', '2026-12-01 10:28:18'),
(6, 1, 'MSI Modern 14 C12M', 'MSI', 'Core i5-1235U | RAM 16GB | SSD 512GB | 14\" FHD', '95000', 4, 4, 'vp_msi_modern_14.jpg', 'available', '2026-12-01 10:28:18'),
(7, 2, 'ASUS ROG Strix G15 G513RM', 'ASUS', 'Ryzen 7 6800H | RAM 16GB | SSD 512GB | RTX 3060 6GB | 15.6\" 144Hz', '220000', 4, 4, 'gm_asus_rog_strix_g15.jpg', 'available', '2026-12-01 10:28:18'),
(8, 2, 'Acer Nitro 5 Tiger AN515-58', 'Acer', 'Core i5-12500H | RAM 16GB | SSD 512GB | RTX 3050 4GB | 15.6\" 144Hz', '180000', 6, 6, 'gm_acer_nitro_5_tiger.jpg', 'available', '2026-12-01 10:28:18'),
(9, 2, 'Lenovo Legion 5 Pro 16IAH7H', 'Lenovo', 'Core i7-12700H | RAM 16GB | SSD 1TB | RTX 3070 8GB | 16\" QHD 165Hz', '260000', 3, 3, 'gm_lenovo_legion_5_pro.jpg', 'available', '2026-12-01 10:28:18'),
(10, 2, 'MSI Katana GF66 12UEK', 'MSI', 'Core i7-12700H | RAM 16GB | SSD 512GB | RTX 3060 6GB | 15.6\" 144Hz', '210000', 4, 4, 'gm_msi_katana_gf66.jpg', 'available', '2026-12-01 10:28:18'),
(11, 2, 'HP Victus 16 D0292TX', 'HP', 'Core i5-11400H | RAM 16GB | SSD 512GB | RTX 3050Ti 4GB | 16.1\" 144Hz', '185000', 5, 5, 'gm_hp_victus_16.jpg', 'available', '2026-12-01 10:28:18'),
(12, 2, 'Dell G15 5520 Gaming', 'Dell', 'Core i7-12700H | RAM 16GB | SSD 512GB | RTX 3050Ti 4GB | 15.6\" 120Hz', '200000', 4, 4, 'gm_dell_g15_5520.jpg', 'available', '2026-12-01 10:28:18'),
(13, 3, 'MacBook Pro 14 M2 Pro 2023', 'Apple', 'Apple M2 Pro | RAM 16GB | SSD 512GB | 14.2\" Liquid Retina XDR', '280000', 4, 4, 'mb_macbook_pro_14_m2.jpg', 'available', '2026-12-01 10:28:18'),
(14, 3, 'MacBook Air 13 M2 2022', 'Apple', 'Apple M2 | RAM 8GB | SSD 256GB | 13.6\" Liquid Retina', '210000', 5, 5, 'mb_macbook_air_m2_13.jpg', 'available', '2026-12-01 10:28:18'),
(15, 3, 'MacBook Pro 16 M1 Max 2021', 'Apple', 'Apple M1 Max | RAM 32GB | SSD 1TB | 16.2\" Liquid Retina XDR', '320000', 3, 3, 'mb_macbook_pro_16_m1.jpg', 'available', '2026-12-01 10:28:18'),
(16, 3, 'MacBook Air 13 M1 2020', 'Apple', 'Apple M1 | RAM 8GB | SSD 256GB | 13.3\" Retina', '200000', 6, 6, 'mb_macbook_air_m1.jpg', 'available', '2026-12-01 10:28:18'),
(17, 3, 'ASUS ProArt StudioBook 16 OLED', 'ASUS', 'Ryzen 9 5900HX | RAM 32GB | SSD 1TB | RTX 3070 | 16\" 4K OLED', '290000', 3, 3, 'mb_asus_proart_studiobook.jpg', 'available', '2026-12-01 10:28:18'),
(18, 3, 'Dell XPS 15 9520 Creator', 'Dell', 'Core i7-12700H | RAM 16GB | SSD 512GB | RTX 3050 | 15.6\" FHD+', '250000', 4, 4, 'mb_dell_xps_15_9520.jpg', 'available', '2026-12-01 10:28:18'),
(19, 4, 'Lenovo ThinkPad T14 Gen 2 Event', 'Lenovo', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | Cài sẵn Office & Zoom', '80000', 15, 15, 'sk_lenovo_thinkpad_t14.jpg', 'available', '2026-12-01 10:28:18'),
(20, 4, 'Dell Latitude 3420 Event', 'Dell', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | 14\" FHD | Đồng bộ sự kiện', '75000', 15, 15, 'sk_dell_latitude_3420.jpg', 'available', '2026-12-01 10:28:18'),
(21, 4, 'HP ProBook 440 G8 Event', 'HP', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | 14\" FHD | Hỗ trợ cài phần mềm', '75000', 12, 12, 'sk_hp_probook_440_g8.jpg', 'available', '2026-12-01 10:28:18'),
(22, 4, 'ASUS VivoBook 15 X1502ZA', 'ASUS', 'Core i5-1235U | RAM 8GB | SSD 512GB | 15.6\" FHD', '85000', 10, 10, 'sk_asus_vivobook_15.jpg', 'available', '2026-12-01 10:28:18'),
(23, 4, 'Acer Aspire 3 A315-58', 'Acer', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | 15.6\" FHD', '65000', 12, 12, 'sk_acer_aspire_3.jpg', 'available', '2026-12-01 10:28:18'),
(24, 4, 'Fujitsu LifeBook U9311 Siêu Nhẹ', 'Fujitsu', 'Core i5-1135G7 | RAM 8GB | SSD 256GB | Trọng lượng ~898g', '70000', 10, 10, 'sk_fujitsu_lifebook_u9311.jpg', 'available', '2026-12-01 10:28:18'),
(25, 5, 'Acer Aspire 5 Slim A514-54', 'Acer', 'Core i3-1215U | RAM 8GB | SSD 256GB | 15.6\" FHD', '50000', 8, 8, 'sv_acer_aspire_5.jpg', 'available', '2026-12-01 10:28:18'),
(26, 5, 'ASUS VivoBook 14 X1402ZA', 'ASUS', 'Core i3-1215U | RAM 8GB | SSD 256GB | 14\" FHD', '55000', 8, 8, 'sv_asus_vivobook_14.jpg', 'available', '2026-12-01 10:28:18'),
(27, 5, 'HP 15s fq5161TU', 'HP', 'Core i3-1215U | RAM 8GB | SSD 256GB | 15.6\" FHD', '52000', 7, 7, 'sv_hp_15s_fq5.jpg', 'available', '2026-12-01 10:28:18'),
(28, 5, 'Lenovo IdeaPad 3 15IAU7', 'Lenovo', 'Core i3-1215U | RAM 8GB | SSD 512GB | 15.6\" FHD', '55000', 7, 7, 'sv_lenovo_ideapad_3.jpg', 'available', '2026-12-01 10:28:18'),
(29, 5, 'Dell Inspiron 15 3520', 'Dell', 'Core i3-1215U | RAM 8GB | SSD 256GB | 15.6\" 120Hz FHD', '60000', 6, 6, 'sv_dell_inspiron_15.jpg', 'available', '2026-12-01 10:28:18'),
(30, 5, 'Huawei MateBook D15', 'Huawei', 'Core i5-1155G7 | RAM 8GB | SSD 512GB | 15.6\" IPS FHD', '75000', 5, 5, 'sv_huawei_matebook_d15.jpg', 'available', '2026-12-01 10:28:18'),
(31, 6, 'Dell Precision 5570 Workstation', 'Dell', 'Core i7-12700H | RAM 32GB | SSD 1TB | RTX A1000 4GB | 15.6\" FHD+', '300000', 3, 3, 'cd_dell_precision_5570.jpg', 'available', '2026-12-01 10:28:18'),
(32, 6, 'HP ZBook Fury 15 G8 Mobile WS', 'HP', 'Core i7-11850H | RAM 32GB | SSD 1TB | RTX A2000 4GB | 15.6\" FHD', '290000', 3, 3, 'cd_hp_zbook_fury_15.jpg', 'available', '2026-12-01 10:28:18'),
(33, 6, 'Lenovo ThinkPad P16 Gen 1', 'Lenovo', 'Core i7-12850HX | RAM 32GB | SSD 1TB | RTX A2000 8GB | 16\" QHD+', '330000', 2, 2, 'cd_lenovo_thinkpad_p16.jpg', 'available', '2026-12-01 10:28:18'),
(34, 6, 'ASUS ROG Zephyrus G16 GU603', 'ASUS', 'Core i7-12700H | RAM 16GB | SSD 1TB | RTX 4060 8GB | 16\" 165Hz', '280000', 4, 3, 'cd_asus_rog_zephyrus_g16.jpg', '', '2026-12-01 10:28:18'),
(35, 6, 'MSI Creator Z16 A12UE', 'MSI', 'Core i7-12700H | RAM 32GB | SSD 1TB | RTX 3060 6GB | 16\" QHD+ Touch', '270000', 3, 3, 'cd_msi_creator_z16.jpg', 'available', '2026-12-01 10:28:18'),
(36, 6, 'Gigabyte AERO 16 XE5', 'Gigabyte', 'Core i7-12700H | RAM 16GB | SSD 1TB | RTX 3070Ti 8GB | 16\" 4K AMOLED', '285000', 3, 2, 'cd_gigabyte_aero_16.jpg', '', '2026-12-01 10:28:18');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `laptop_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `cccd` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `rent_type` enum('day','week','month') DEFAULT 'day',
  `total_days` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `actual_return_date` date DEFAULT NULL,
  `base_amount` decimal(12,0) NOT NULL,
  `late_days` int(11) DEFAULT 0,
  `late_fee` decimal(12,0) DEFAULT 0,
  `damage_fee` decimal(12,0) DEFAULT 0,
  `final_amount` decimal(12,0) NOT NULL,
  `payment_method` enum('cash','transfer') NOT NULL,
  `payment_status` enum('paid','pending_approval') NOT NULL,
  `rental_status` enum('pending','active','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `order_code`, `user_id`, `laptop_id`, `customer_name`, `customer_phone`, `cccd`, `address`, `note`, `rent_type`, `total_days`, `start_date`, `end_date`, `actual_return_date`, `base_amount`, `late_days`, `late_fee`, `damage_fee`, `final_amount`, `payment_method`, `payment_status`, `rental_status`, `created_at`) VALUES
(1, 'LK261201686', 3, 34, 'Nông Đức Hiệp', '0359303551', '123456789012', 'tuyen quang', '', 'day', 14, '2026-12-01', '2026-12-15', NULL, '3528000', 0, '0', '0', '3528000', 'cash', 'paid', 'active', '2026-12-01 14:54:53'),
(2, 'LK261201280', 3, 36, 'Trần trần', '0872364872', '123456789012', 'tan trao', '', 'day', 9, '2026-12-01', '2026-12-10', NULL, '2365500', 0, '0', '0', '2365500', 'cash', 'paid', 'active', '2026-12-01 14:58:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Quản Trị Viên Laptop King', 'admin@laptopking.vn', '0914857199', '$2y$10$jD3K14kM8tIthcrFiCFbB.DVWQ1maNxWvzMarg6DDERMrSmaGODGC', 'admin', '2026-12-01 10:28:18'),
(2, 'Nguyễn Văn Khách', 'khach@gmail.com', '0901234567', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'customer', '2026-12-01 10:28:18'),
(3, 'Nông Đức Hiệp', 'nongduchiepsdtq@gmail.com', '0359303551', '$2y$10$ahsi1JQokMhOLV0bVK0Z9eN.9lZFttWX/ceweJHYOmX3RLEG.OYc2', 'customer', '2026-12-01 10:37:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `laptop_id` (`laptop_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `laptops`
--
ALTER TABLE `laptops`
  ADD CONSTRAINT `laptops_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`laptop_id`) REFERENCES `laptops` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
