-- =====================================================
-- He thong Tra cuu Lich Thoi vu tinh Son La
-- Database: thoi_vu_db
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `thoi_vu_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `thoi_vu_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `analytics_logs`;
DROP TABLE IF EXISTS `weather_cache`;
DROP TABLE IF EXISTS `canh_bao`;
DROP TABLE IF EXISTS `anh_ky_thuat`;
DROP TABLE IF EXISTS `giai_doan_cham_soc`;
DROP TABLE IF EXISTS `lich_thoi_vu`;
DROP TABLE IF EXISTS `vung_trong_phu_hop`;
DROP TABLE IF EXISTS `cay_trong`;
DROP TABLE IF EXISTS `vu_mua`;
DROP TABLE IF EXISTS `loai_cay`;
DROP TABLE IF EXISTS `tai_khoan`;
DROP TABLE IF EXISTS `tinh_sl`;
DROP TABLE IF EXISTS `system_settings`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `tinh_sl` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_don_vi` varchar(150) NOT NULL,
  `cap_don_vi` enum('tinh','xa','phuong','dac_khu') NOT NULL,
  `id_cha` int DEFAULT NULL,
  `vi_do` decimal(10,7) DEFAULT NULL,
  `kinh_do` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_tinh_sl_parent` (`id_cha`),
  CONSTRAINT `fk_tinh_sl_parent` FOREIGN KEY (`id_cha`) REFERENCES `tinh_sl` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tai_khoan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(120) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `mat_khau_hash` varchar(255) NOT NULL,
  `force_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `vai_tro` enum('admin','can_bo') NOT NULL,
  `id_don_vi` int DEFAULT NULL,
  `trang_thai` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  `ngay_dang_nhap_cuoi` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ten_dang_nhap` (`ten_dang_nhap`),
  UNIQUE KEY `uq_tai_khoan_email` (`email`),
  KEY `idx_tai_khoan_vai_tro` (`vai_tro`),
  KEY `idx_tai_khoan_don_vi` (`id_don_vi`),
  CONSTRAINT `fk_tai_khoan_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `loai_cay` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_loai` varchar(120) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ten_loai` (`ten_loai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cay_trong` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_cay` varchar(150) NOT NULL,
  `ten_dia_phuong` varchar(150) DEFAULT NULL,
  `id_loai` int NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `dac_diem` text DEFAULT NULL,
  `dieu_kien_dat` text DEFAULT NULL,
  `anh_chinh` varchar(255) DEFAULT NULL,
  `trang_thai` enum('nhap','cho_duyet','da_duyet','tra_lai','an') NOT NULL DEFAULT 'cho_duyet',
  `id_nguoi_tao` int NOT NULL,
  `ghi_chu_duyet` text DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cay_loai` (`id_loai`),
  KEY `idx_cay_trang_thai` (`trang_thai`),
  KEY `idx_cay_nguoi_tao` (`id_nguoi_tao`),
  CONSTRAINT `fk_cay_loai` FOREIGN KEY (`id_loai`) REFERENCES `loai_cay` (`id`),
  CONSTRAINT `fk_cay_nguoi_tao` FOREIGN KEY (`id_nguoi_tao`) REFERENCES `tai_khoan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vung_trong_phu_hop` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_cay` int NOT NULL,
  `id_don_vi` int NOT NULL,
  `ghi_chu` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cay_don_vi` (`id_cay`, `id_don_vi`),
  KEY `idx_vung_don_vi` (`id_don_vi`),
  CONSTRAINT `fk_vung_cay` FOREIGN KEY (`id_cay`) REFERENCES `cay_trong` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vung_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vu_mua` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_vu` varchar(120) NOT NULL,
  `thang_bat_dau` tinyint NOT NULL,
  `thang_ket_thuc` tinyint NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `dac_thu_son_la` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lich_thoi_vu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_cay` int NOT NULL,
  `id_vu` int NOT NULL,
  `id_don_vi` int NOT NULL,
  `thang_xuat_hien` tinyint NOT NULL,
  `giai_doan` varchar(120) NOT NULL,
  `viec_can_lam` text NOT NULL,
  `luu_y` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','tra_lai','an') NOT NULL DEFAULT 'cho_duyet',
  `id_can_bo` int NOT NULL,
  `ghi_chu_duyet` text DEFAULT NULL,
  `ngay_cap_nhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_lich_cay` (`id_cay`),
  KEY `idx_lich_vu` (`id_vu`),
  KEY `idx_lich_don_vi` (`id_don_vi`),
  KEY `idx_lich_trang_thai` (`trang_thai`),
  CONSTRAINT `fk_lich_cay` FOREIGN KEY (`id_cay`) REFERENCES `cay_trong` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lich_vu` FOREIGN KEY (`id_vu`) REFERENCES `vu_mua` (`id`),
  CONSTRAINT `fk_lich_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`),
  CONSTRAINT `fk_lich_can_bo` FOREIGN KEY (`id_can_bo`) REFERENCES `tai_khoan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `giai_doan_cham_soc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_cay` int NOT NULL,
  `thu_tu` int NOT NULL,
  `ten_giai_doan` varchar(150) NOT NULL,
  `thoi_gian_ke_tu_gieo` varchar(120) DEFAULT NULL,
  `noi_dung_ky_thuat` text NOT NULL,
  `tuoi_nuoc` text DEFAULT NULL,
  `bon_phan` text DEFAULT NULL,
  `sau_benh_thuong_gap` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','tra_lai','an') NOT NULL DEFAULT 'cho_duyet',
  `id_can_bo` int NOT NULL,
  `ghi_chu_duyet` text DEFAULT NULL,
  `ngay_cap_nhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_giai_doan_cay` (`id_cay`),
  KEY `idx_giai_doan_trang_thai` (`trang_thai`),
  CONSTRAINT `fk_giai_doan_cay` FOREIGN KEY (`id_cay`) REFERENCES `cay_trong` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_giai_doan_can_bo` FOREIGN KEY (`id_can_bo`) REFERENCES `tai_khoan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `anh_ky_thuat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_giai_doan` int NOT NULL,
  `duong_dan_anh` varchar(255) NOT NULL,
  `mo_ta_anh` varchar(255) DEFAULT NULL,
  `thu_tu` int NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_anh_giai_doan` (`id_giai_doan`),
  CONSTRAINT `fk_anh_giai_doan` FOREIGN KEY (`id_giai_doan`) REFERENCES `giai_doan_cham_soc` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `canh_bao` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai_canh_bao` varchar(80) NOT NULL,
  `id_don_vi` int DEFAULT NULL,
  `id_cay` int DEFAULT NULL,
  `thoi_gian_bat_dau` datetime NOT NULL,
  `thoi_gian_ket_thuc` datetime NOT NULL,
  `trang_thai` enum('nhap','hien_thi','het_han','an') NOT NULL DEFAULT 'hien_thi',
  `id_can_bo` int NOT NULL,
  `ghi_chu_duyet` text DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_canh_bao_don_vi` (`id_don_vi`),
  KEY `idx_canh_bao_cay` (`id_cay`),
  KEY `idx_canh_bao_trang_thai` (`trang_thai`),
  CONSTRAINT `fk_canh_bao_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_canh_bao_cay` FOREIGN KEY (`id_cay`) REFERENCES `cay_trong` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_canh_bao_can_bo` FOREIGN KEY (`id_can_bo`) REFERENCES `tai_khoan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `weather_cache` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_don_vi` int NOT NULL,
  `du_lieu_hien_tai` json NOT NULL,
  `du_bao_7_ngay` json NOT NULL,
  `canh_bao_tu_dong` json NOT NULL,
  `nguon_du_lieu` varchar(60) NOT NULL DEFAULT 'open-meteo',
  `fetched_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_weather_don_vi` (`id_don_vi`),
  CONSTRAINT `fk_weather_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(120) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `analytics_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `loai_su_kien` varchar(80) NOT NULL,
  `id_don_vi` int DEFAULT NULL,
  `id_cay` int DEFAULT NULL,
  `id_tai_khoan` int DEFAULT NULL,
  `meta_json` json DEFAULT NULL,
  `ngay_gio` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_analytics_event` (`loai_su_kien`),
  KEY `idx_analytics_time` (`ngay_gio`),
  CONSTRAINT `fk_analytics_don_vi` FOREIGN KEY (`id_don_vi`) REFERENCES `tinh_sl` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_analytics_cay` FOREIGN KEY (`id_cay`) REFERENCES `cay_trong` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_analytics_tai_khoan` FOREIGN KEY (`id_tai_khoan`) REFERENCES `tai_khoan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== Seed dữ liệu =====
INSERT INTO `tinh_sl` (`id`, `ten_don_vi`, `cap_don_vi`, `id_cha`, `vi_do`, `kinh_do`) VALUES
(1, 'Tỉnh Sơn La', 'tinh', NULL, 21.1080000, 103.7280000),
(2, 'Thành phố Sơn La', 'phuong', 1, 21.3256000, 103.9188000),
(3, 'Xã Mộc Châu', 'xa', 1, 20.8427000, 104.6260000),
(4, 'Xã Yên Châu', 'xa', 1, 21.0047000, 104.3341000),
(5, 'Xã Sông Mã', 'xa', 1, 21.0430000, 103.7460000),
(6, 'Xã Mai Sơn', 'xa', 1, 21.1587000, 104.0536000),
(7, 'Xã Thuận Châu', 'xa', 1, 21.4192000, 103.6943000),
(8, 'Xã Quỳnh Nhai', 'xa', 1, 21.6655000, 103.6497000),
(9, 'Xã Mường La', 'xa', 1, 21.5197000, 104.1125000),
(10, 'Xã Bắc Yên', 'xa', 1, 21.2204000, 104.4208000),
(11, 'Xã Phù Yên', 'xa', 1, 21.2105000, 104.7042000),
(12, 'Xã Vân Hồ', 'xa', 1, 20.6827000, 104.7677000),
(13, 'Xã Sốp Cộp', 'xa', 1, 20.9235000, 103.6527000),
(14, 'Xã Đoàn Kết', 'xa', 1, 20.7200000, 104.7500000),
(15, 'Xã Lóng Sập', 'xa', 1, 20.7500000, 104.6800000),
(16, 'Xã Chiềng Sơn', 'xa', 1, 20.8100000, 104.6400000),
(17, 'Xã Song Khủa', 'xa', 1, 20.7000000, 104.7800000),
(18, 'Xã Tô Múa', 'xa', 1, 20.7400000, 104.7200000),
(19, 'Xã Xuân Nha', 'xa', 1, 20.6500000, 104.8000000),
(20, 'Xã Mường Chiên', 'xa', 1, 21.6200000, 103.6200000),
(21, 'Xã Mường Giôn', 'xa', 1, 21.6500000, 103.6800000),
(22, 'Xã Mường Sại', 'xa', 1, 21.5800000, 103.6000000),
(23, 'Xã Nậm Lầu', 'xa', 1, 21.4500000, 103.7200000),
(24, 'Xã Muổi Nọi', 'xa', 1, 21.4000000, 103.6500000),
(25, 'Xã Mường Khiêng', 'xa', 1, 21.3800000, 103.7100000),
(26, 'Xã Co Mạ', 'xa', 1, 21.4800000, 103.6200000),
(27, 'Xã Bình Thuận', 'xa', 1, 21.4300000, 103.7500000),
(28, 'Xã Mường É', 'xa', 1, 21.3600000, 103.7300000),
(29, 'Xã Long Hẹ', 'xa', 1, 21.5000000, 103.5800000),
(30, 'Xã Chiềng Lao', 'xa', 1, 21.5500000, 104.0800000),
(31, 'Xã Mường Bú', 'xa', 1, 21.4800000, 104.1300000),
(32, 'Xã Chiềng Hoa', 'xa', 1, 21.5000000, 104.0500000),
(33, 'Xã Tà Xùa', 'xa', 1, 21.2500000, 104.4500000),
(34, 'Xã Tạ Khoa', 'xa', 1, 21.1800000, 104.3800000),
(35, 'Xã Xím Vàng', 'xa', 1, 21.2800000, 104.4600000),
(36, 'Xã Pắc Ngà', 'xa', 1, 21.2000000, 104.4000000),
(37, 'Xã Chiềng Sại', 'xa', 1, 21.2600000, 104.3600000),
(38, 'Xã Gia Phù', 'xa', 1, 21.2300000, 104.6800000),
(39, 'Xã Tường Hạ', 'xa', 1, 21.1800000, 104.7200000),
(40, 'Xã Mường Cơi', 'xa', 1, 21.2500000, 104.6500000),
(41, 'Xã Mường Bang', 'xa', 1, 21.1600000, 104.7400000),
(42, 'Xã Tân Phong', 'xa', 1, 21.2000000, 104.6200000),
(43, 'Xã Kim Bon', 'xa', 1, 21.1900000, 104.7600000),
(44, 'Xã Chiềng Hặc', 'xa', 1, 21.0200000, 104.3500000),
(45, 'Xã Lóng Phiêng', 'xa', 1, 20.9800000, 104.3000000),
(46, 'Xã Yên Sơn', 'xa', 1, 21.0300000, 104.3700000),
(47, 'Xã Chiềng Mai', 'xa', 1, 21.1200000, 104.0800000),
(48, 'Xã Phiêng Pằn', 'xa', 1, 21.1800000, 104.0200000),
(49, 'Xã Chiềng Mung', 'xa', 1, 21.1400000, 104.0000000),
(50, 'Xã Phiêng Cằm', 'xa', 1, 21.2000000, 103.9800000),
(51, 'Xã Mường Chanh', 'xa', 1, 21.1000000, 104.1000000),
(52, 'Xã Tà Hộc', 'xa', 1, 21.0800000, 104.1200000),
(53, 'Xã Chiềng Sung', 'xa', 1, 21.1500000, 103.9500000),
(54, 'Xã Bó Sinh', 'xa', 1, 21.0600000, 103.7800000),
(55, 'Xã Chiềng Khương', 'xa', 1, 21.0100000, 103.8000000),
(56, 'Xã Mường Hung', 'xa', 1, 21.0800000, 103.7200000),
(57, 'Xã Chiềng Khoong', 'xa', 1, 21.0200000, 103.6800000),
(58, 'Xã Mường Lầm', 'xa', 1, 21.0500000, 103.8200000),
(59, 'Xã Nậm Ty', 'xa', 1, 21.0300000, 103.7000000),
(60, 'Xã Huổi Một', 'xa', 1, 20.9800000, 103.7500000),
(61, 'Xã Chiềng Sơ', 'xa', 1, 20.9000000, 103.6800000),
(62, 'Xã Púng Bánh', 'xa', 1, 20.9500000, 103.6000000),
(63, 'Phường Tô Hiệu', 'phuong', 1, 21.3280000, 103.9120000),
(64, 'Phường Chiềng An', 'phuong', 1, 21.3320000, 103.9050000),
(65, 'Phường Chiềng Cơi', 'phuong', 1, 21.3200000, 103.9250000),
(66, 'Phường Chiềng Sinh', 'phuong', 1, 21.3350000, 103.9300000),
(67, 'Phường Mộc Châu', 'phuong', 1, 20.8400000, 104.6400000),
(68, 'Phường Mộc Sơn', 'phuong', 1, 20.8500000, 104.6200000),
(69, 'Phường Vân Sơn', 'phuong', 1, 20.8300000, 104.6500000),
(70, 'Phường Thảo Nguyên', 'phuong', 1, 20.8600000, 104.6000000),
(71, 'Xã Mường Lạn', 'xa', 1, 20.8800000, 103.6200000),
(72, 'Xã Phiêng Khoài', 'xa', 1, 20.9500000, 104.2800000),
(73, 'Xã Suối Tọ', 'xa', 1, 20.7800000, 104.5500000),
(74, 'Xã Ngọc Chiến', 'xa', 1, 21.5800000, 104.1500000),
(75, 'Xã Tân Yên', 'xa', 1, 21.1700000, 104.0400000),
(76, 'Xã Mường Bám', 'xa', 1, 21.4600000, 103.6800000),
(77, 'Xã Mường Lèo', 'xa', 1, 20.8500000, 103.5800000);

INSERT INTO `tai_khoan` (`id`, `ho_ten`, `ten_dang_nhap`, `email`, `sdt`, `avatar`, `mat_khau_hash`, `force_change_password`, `vai_tro`, `id_don_vi`, `trang_thai`) VALUES
(1, 'Quản trị hệ thống', 'admin', 'adminthoivu@gmail.com', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'admin', 1, 'active'),
(2, 'Cán bộ Mộc Châu', 'canbo_mocchau', 'canbo_mocchau@sonla.gov.vn', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'can_bo', 3, 'active'),
(3, 'Cán bộ Sông Mã', 'canbo_songma', 'canbo_songma@sonla.gov.vn', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'can_bo', 5, 'active'),
(4, 'Cán bộ Mai Sơn', 'canbo_maison', 'canbo_maison@sonla.gov.vn', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'can_bo', 6, 'active'),
(5, 'Cán bộ Yên Châu', 'canbo_yenchau', 'canbo_yenchau@sonla.gov.vn', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'can_bo', 4, 'active');

INSERT INTO `loai_cay` (`id`, `ten_loai`, `mo_ta`) VALUES
(1, 'Cây lương thực', 'Lúa, ngô, sắn và nhóm cây đảm bảo an ninh lương thực'),
(2, 'Cây ăn quả đặc sản', 'Nhóm cây ăn quả giá trị cao của Sơn La'),
(3, 'Cây công nghiệp', 'Chè, cà phê, mía và nhóm cây công nghiệp'),
(4, 'Rau màu', 'Nhóm rau ngắn ngày, rau trái vụ và rau vụ đông');

INSERT INTO `vu_mua` (`id`, `ten_vu`, `thang_bat_dau`, `thang_ket_thuc`, `mo_ta`, `dac_thu_son_la`) VALUES
(1, 'Vụ Xuân', 2, 5, 'Gieo trồng từ tháng 2 đến tháng 5', 'Cần theo dõi rét cuối mùa và sương muối đầu vụ'),
(2, 'Vụ Mùa', 5, 10, 'Vụ chính mùa mưa, nhiệt độ cao', 'Chú ý thoát nước, sâu bệnh tăng cao'),
(3, 'Vụ Đông', 10, 2, 'Vụ đông xuân nhiệt độ thấp', 'Nguy cơ rét đậm, sương muối và mưa đá'),
(4, 'Mùa khô', 11, 4, 'Mùa ít mưa, độ ẩm thấp', 'Cần bổ sung tưới, phủ gốc giữ ẩm đất'),
(5, 'Mùa mưa', 5, 10, 'Mùa lượng mưa lớn', 'Cảnh báo lũ quét, sạt lở và bệnh nấm');

INSERT INTO `cay_trong` (`id`, `ten_cay`, `ten_dia_phuong`, `id_loai`, `mo_ta`, `dac_diem`, `dieu_kien_dat`, `trang_thai`, `id_nguoi_tao`) VALUES
(1, 'Ngô', 'Bắp', 1, 'Cây lương thực chủ lực tại nhiều xã Sơn La, được trồng chủ yếu trên đất dốc vụ xuân và vụ mùa', 'Phù hợp nhiều đai độ cao, dễ bố trí vụ, năng suất trung bình 5–7 tấn/ha', 'Đất tơi xốp, thoát nước, pH 5.5–7', 'da_duyet', 2),
(2, 'Mận hậu', 'Mận Mộc Châu', 2, 'Cây ăn quả đặc sản của cao nguyên Mộc Châu, nổi tiếng với quả to, vị ngọt thanh', 'Ưa lạnh, phân hóa mạnh khi có nhiệt độ thấp mùa đông, cho thu hoạch tháng 5–6', 'Đất đỏ bazan, thoát nước tốt, hữu cơ cao', 'da_duyet', 2),
(3, 'Nhãn', 'Nhãn Sông Mã', 2, 'Cây ăn quả chủ lực tại Sông Mã và Yên Châu, sản lượng hàng năm đạt hàng nghìn tấn', 'Ưa nóng, cần nhỏ nước giai đoạn ra hoa, cho thu hoạch tháng 7–8', 'Đất thoát nước, tránh úng ngập kéo dài', 'da_duyet', 3),
(4, 'Chè', 'Chè Mộc Châu', 3, 'Cây công nghiệp lâu năm giá trị cao, vùng chè Mộc Châu – Vân Hồ rộng trên 5.000 ha', 'Phát triển tốt ở vùng cao mát mẻ, thu hái quanh năm từ tháng 3 đến tháng 11', 'Đất chua nhẹ, giàu hữu cơ', 'da_duyet', 2),
(5, 'Xoài', 'Xoài Yên Châu', 2, 'Cây ăn quả chủ lực vùng thấp Yên Châu, Sông Mã, diện tích hơn 7.000 ha', 'Ưa nóng, chịu hạn tốt, cho thu hoạch tháng 5–7', 'Đất thoát nước, tầng canh tác dày, pH 5.5–7.5', 'da_duyet', 3),
(6, 'Cà phê', 'Cà phê Arabica Sơn La', 3, 'Cây công nghiệp chiến lược, Sơn La là vùng trồng cà phê Arabica lớn nhất cả nước', 'Phù hợp độ cao 600–1.500m, cho thu hoạch tháng 10–12', 'Đất đỏ bazan hoặc đất feralit, thoát nước tốt', 'da_duyet', 2),
(7, 'Lúa nương', 'Lúa nương Sơn La', 1, 'Cây lương thực truyền thống của đồng bào dân tộc, trồng trên đất dốc không cần nước tưới', 'Chịu hạn tốt, gieo thẳng trên nương rẫy, năng suất thấp hơn lúa nước', 'Đất nương rẫy, tầng đất mặt tơi xốp, nhiều mùn', 'da_duyet', 2),
(8, 'Sắn', 'Sắn (Mì)', 1, 'Cây lương thực và nguyên liệu công nghiệp, diện tích trồng lớn tại Mai Sơn, Thuận Châu', 'Dễ trồng, chịu hạn tốt, thu hoạch sau 8–10 tháng', 'Đất dốc, thoát nước, không yêu cầu quá nhiều dinh dưỡng', 'da_duyet', 4),
(9, 'Bí xanh', 'Bí xanh Mộc Châu', 4, 'Rau quả trái vụ có giá trị kinh tế cao, trồng nhiều tại Mộc Châu và Vân Hồ', 'Ưa mát, sinh trưởng mạnh trong điều kiện nhiệt độ 18–25°C', 'Đất thịt nhẹ, giàu hữu cơ, pH 6–7', 'da_duyet', 2),
(10, 'Su su', 'Su su Mộc Châu', 4, 'Rau đặc sản vùng cao, cả quả và ngọn đều được sử dụng, giá trị thương phẩm cao', 'Ưa lạnh, leo giàn, cho thu hoạch liên tục từ tháng 8 đến tháng 3 năm sau', 'Đất tơi xốp, ẩm, giàu mùn, pH 6–6.5', 'da_duyet', 2);

INSERT INTO `vung_trong_phu_hop` (`id_cay`, `id_don_vi`, `ghi_chu`) VALUES
(1, 6, 'Ngô vụ xuân và vụ đông'),
(1, 7, 'Ngô vụ mùa trên đất đồi'),
(1, 4, 'Ngô lai vụ xuân'),
(2, 3, 'Trồng tập trung quy mô lớn'),
(2, 12, 'Vùng trồng mận Vân Hồ'),
(3, 5, 'Vùng chuyên canh nhãn Sông Mã'),
(3, 4, 'Nhãn Yên Châu chất lượng cao'),
(4, 3, 'Chè chất lượng cao cao nguyên Mộc Châu'),
(4, 12, 'Vùng chè Vân Hồ'),
(5, 4, 'Vùng xoài tập trung Yên Châu'),
(5, 5, 'Xoài Sông Mã'),
(6, 3, 'Cà phê Arabica Mộc Châu'),
(6, 7, 'Cà phê Thuận Châu'),
(7, 9, 'Lúa nương Mường La'),
(7, 10, 'Lúa nương Bắc Yên'),
(8, 6, 'Sắn Mai Sơn'),
(8, 7, 'Sắn Thuận Châu'),
(9, 3, 'Bí xanh trái vụ Mộc Châu'),
(9, 12, 'Bí xanh Vân Hồ'),
(10, 3, 'Su su đặc sản Mộc Châu'),
(10, 12, 'Su su Vân Hồ');

INSERT INTO `lich_thoi_vu` (`id_cay`, `id_vu`, `id_don_vi`, `thang_xuat_hien`, `giai_doan`, `viec_can_lam`, `luu_y`, `trang_thai`, `id_can_bo`) VALUES
(1, 1, 6, 2, 'Làm đất', 'Cày bừa, lên luống, bón lót phân chuồng hoai mục', 'Tránh gieo ngay sau mưa lớn', 'da_duyet', 2),
(1, 1, 6, 3, 'Gieo hạt', 'Gieo theo hàng, mật độ 25–30cm', 'Xử lý hạt giống trước khi gieo', 'da_duyet', 2),
(1, 1, 6, 4, 'Chăm sóc', 'Làm cỏ, vun gốc, bón thúc lần 1', 'Theo dõi sâu đục thân', 'da_duyet', 2),
(1, 1, 6, 6, 'Thu hoạch', 'Thu khi râu khô, bắp đóng hạt', 'Phơi khô trước khi bảo quản', 'da_duyet', 2),
(2, 3, 3, 1, 'Ra hoa', 'Theo dõi mật độ hoa, bổ sung hữu cơ', 'Cảnh báo sương muối ban đêm', 'da_duyet', 2),
(2, 2, 3, 5, 'Đậu quả', 'Tưới giữ ẩm, phun phân bón lá, tỉa quả non', 'Phòng trừ bọ xít, ruồi đục quả', 'da_duyet', 2),
(2, 2, 3, 6, 'Thu hoạch', 'Thu hái đúng độ chín, phân loại tại vườn', 'Tránh thu sau mưa lớn', 'da_duyet', 2),
(3, 2, 5, 3, 'Ra hoa', 'Tưới giữ ẩm, cắt tỉa cành vô hiệu', 'Hạn chế phun thuốc hóa học lúc nở hoa', 'da_duyet', 3),
(3, 2, 5, 5, 'Đậu quả', 'Bón phân NPK qua rễ, phun phân bón lá', 'Theo dõi bệnh chổi rồng, bọ xít', 'da_duyet', 3),
(3, 2, 5, 7, 'Thu hoạch', 'Thu hái khi vỏ quả chuyển vàng, cùi dày', 'Bảo quản nơi thoáng mát, tránh dập nát', 'da_duyet', 3),
(4, 1, 3, 3, 'Thu hái đợt Xuân', 'Hái búp 1 tôm 2-3 lá non, chế biến ngay', 'Không hái quá sát, chừa lá cá', 'da_duyet', 2),
(4, 2, 3, 6, 'Thu hái đợt Hè', 'Hái búp đều, tránh hái khi mưa', 'Phòng trừ rầy xanh, bọ cánh tơ', 'da_duyet', 2),
(5, 1, 4, 2, 'Ra hoa', 'Tưới nước, phun phân bón lá kích thích ra hoa đồng loạt', 'Cảnh báo sương muối có thể gây rụng hoa', 'da_duyet', 5),
(5, 2, 4, 5, 'Đậu quả', 'Bao quả, phòng trừ ruồi đục quả', 'Bón kali giai đoạn quả lớn', 'da_duyet', 5),
(5, 2, 4, 6, 'Thu hoạch', 'Thu hái khi quả chín vàng, phân loại theo kích cỡ', 'Sơ chế và bảo quản lạnh ngay', 'da_duyet', 5),
(6, 2, 3, 5, 'Chăm sóc', 'Tỉa cành, bón phân NPK, phun thuốc phòng bệnh gỉ sắt', 'Chú ý rệp sáp, mọt đục cành', 'da_duyet', 2),
(6, 3, 3, 10, 'Thu hoạch', 'Hái quả chín đỏ đều, phơi và sơ chế tách vỏ', 'Không hái quả xanh, ảnh hưởng chất lượng', 'da_duyet', 2),
(9, 1, 3, 2, 'Gieo trồng', 'Làm đất, bón lót phân hữu cơ, gieo hạt hoặc trồng cây con', 'Trồng khi đất đủ ẩm', 'da_duyet', 2),
(9, 1, 3, 4, 'Thu hoạch', 'Thu hái khi quả đạt kích cỡ thương phẩm', 'Tránh để quả quá già', 'da_duyet', 2),
(10, 2, 3, 8, 'Ra quả', 'Chăm sóc giàn, bón phân định kỳ, tỉa bớt dây yếu', 'Phòng trừ bệnh phấn trắng', 'da_duyet', 2),
(10, 3, 3, 11, 'Thu hoạch ngọn', 'Thu ngọn su su 15–20cm, bó gọn gàng', 'Thu buổi sáng sớm giữ tươi lâu', 'da_duyet', 2);

INSERT INTO `giai_doan_cham_soc` (`id_cay`, `thu_tu`, `ten_giai_doan`, `thoi_gian_ke_tu_gieo`, `noi_dung_ky_thuat`, `tuoi_nuoc`, `bon_phan`, `sau_benh_thuong_gap`, `trang_thai`, `id_can_bo`) VALUES
(1, 1, 'Làm đất và xuống giống', 'Tuần 1', 'Cày bừa kỹ, lên luống cao, gieo hạt đều theo hàng cách hàng 70cm, cây cách cây 25–30cm', 'Tưới nhẹ sau gieo', 'Bón lót phân chuồng hoai mục 8–10 tấn/ha và NPK cân đối', 'Sâu keo mùa thu thường xuất hiện đầu vụ', 'da_duyet', 2),
(1, 2, 'Chăm sóc cây con', 'Tuần 2–4', 'Tỉa cây yếu, làm cỏ, vun gốc lần 1, giữ mật độ 5–6 vạn cây/ha', 'Tưới 2–3 ngày/lần tùy độ ẩm đất', 'Bón thúc đạm lần 1 khi cây 4–5 lá', 'Sâu đục thân, sâu xám', 'da_duyet', 2),
(1, 3, 'Trổ cờ – phun râu', 'Tuần 5–8', 'Theo dõi bước trổ cờ, tạo độ thông thoáng, vun gốc lần 2', 'Tưới đủ nước giai đoạn ra cờ, đây là giai đoạn cần nước nhất', 'Bón thúc lần 2 với kali (K₂O)', 'Bệnh khô vằn lá, sâu đục bắp', 'da_duyet', 2),
(1, 4, 'Thu hoạch', 'Tuần 12+', 'Thu khi lá bắp ngả vàng, hạt chắc, độ ẩm hạt dưới 20%', 'Ngừng tưới trước thu 5–7 ngày', 'Không bón thêm đạm cuối vụ', 'Nấm mốc khi bảo quản ẩm', 'da_duyet', 2),
(2, 1, 'Cắt tỉa sau thu hoạch', 'Tháng 7–8', 'Cắt bỏ cành sâu bệnh, cành vượt, tạo tán thông thoáng', 'Tưới giữ ẩm nếu trời nắng kéo dài', 'Bón phân hữu cơ vi sinh 20–30kg/gốc', 'Bệnh thối rễ do ẩm, sâu đục thân', 'da_duyet', 2),
(2, 2, 'Bón phân giai đoạn phân hóa mầm hoa', 'Tháng 10–11', 'Bón phân NPK + vi lượng, phun phân bón lá kích thích phân hóa mầm hoa', 'Giảm tưới để kích thích phân hóa mầm hoa', 'Bón NPK 16-16-8: 0.5–1 kg/gốc', 'Rệp sáp, nhện đỏ', 'da_duyet', 2),
(2, 3, 'Chăm sóc giai đoạn ra hoa', 'Tháng 1–2', 'Theo dõi mật độ hoa, tỉa hoa nếu quá dày, phun phòng bệnh', 'Tưới đủ ẩm nhưng không để đọng nước', 'Phun phân bón lá có Bo và Ca', 'Bọ xít muỗi, bệnh cháy hoa', 'da_duyet', 2),
(2, 4, 'Thu hoạch và bảo quản', 'Tháng 5–6', 'Hái quả khi chín đều, phân loại kích cỡ, đóng hộp cẩn thận', 'Không tưới trước thu hoạch 3–5 ngày', 'Không bón phân giai đoạn này', 'Ruồi đục quả', 'da_duyet', 2),
(3, 1, 'Cắt tỉa và vệ sinh vườn', 'Tháng 9–10', 'Cắt bỏ cành sâu bệnh, cành tăm, quét vôi gốc, dọn vệ sinh vườn', 'Tưới đủ ẩm sau cắt tỉa', 'Bón phân hữu cơ 20–30kg/gốc sau thu hoạch', 'Bệnh chổi rồng, sâu đục thân', 'da_duyet', 3),
(3, 2, 'Chăm sóc ra hoa và đậu quả', 'Tháng 2–4', 'Nhỏ nước kích thích ra hoa, phun phòng bệnh, tỉa hoa yếu', 'Giảm tưới 15–20 ngày trước khi ra hoa, sau đó tưới đều', 'Bón NPK 16-16-8: 1kg/gốc chia 2 lần', 'Bọ xít, nhện lông nhung, bệnh sương mai', 'da_duyet', 3),
(3, 3, 'Thu hoạch', 'Tháng 7–8', 'Thu hái khi vỏ quả vàng nâu, cùi dày, vị ngọt. Cắt cả chùm, không bẻ từng quả', 'Ngừng tưới 5 ngày trước thu hoạch', 'Không bón phân', 'Sâu đục cuống quả', 'da_duyet', 3),
(5, 1, 'Cắt tỉa tạo tán', 'Tháng 9–10', 'Cắt bỏ cành sâu bệnh, cành mọc đứng, tạo tán hình mâm xôi thông thoáng', 'Tưới giữ ẩm gốc', 'Bón phân hữu cơ + lân sau thu hoạch', 'Bệnh thán thư, rệp sáp', 'da_duyet', 5),
(5, 2, 'Kích thích ra hoa', 'Tháng 12–1', 'Xiết nước hoặc khoanh vỏ cành để kích thích ra hoa đồng loạt', 'Ngừng tưới 20–30 ngày', 'Phun KNO₃ 2% kích thích ra hoa', 'Bệnh phấn trắng trên hoa', 'da_duyet', 5),
(5, 3, 'Chăm sóc quả và thu hoạch', 'Tháng 3–6', 'Bao quả khi đạt kích cỡ quả trứng gà, phòng trừ ruồi đục quả', 'Tưới đều đặn giai đoạn quả phát triển', 'Bón kali trước thu hoạch 1 tháng', 'Ruồi đục quả, bệnh thán thư', 'da_duyet', 5);

INSERT INTO `canh_bao` (`tieu_de`, `noi_dung`, `loai_canh_bao`, `id_don_vi`, `id_cay`, `thoi_gian_bat_dau`, `thoi_gian_ket_thuc`, `trang_thai`, `id_can_bo`) VALUES
('Mộc Châu rét đậm và sương muối đêm nay', 'Dự báo nhiệt độ xuống 2–4°C. Mọi người chủ động che phủ rau màu, ủ gốc cây ăn quả, kiểm tra vườn chè.', 'thoi_tiet', 3, NULL, NOW(), DATE_ADD(NOW(), INTERVAL 2 DAY), 'hien_thi', 2),
('Sông Mã cảnh báo bệnh nấm trên nhãn', 'Độ ẩm cao sau mưa, cần kiểm tra tán cây và cắt tỉa thông thoáng. Phun phòng bệnh sương mai.', 'sau_benh', 5, 3, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'hien_thi', 3),
('Yên Châu nắng nóng kéo dài – chú ý tưới xoài', 'Nhiệt độ duy trì 35–38°C trong tuần tới. Mọi người tưới bổ sung cho xoài giai đoạn quả non, tránh rụng quả.', 'thoi_tiet', 4, 5, NOW(), DATE_ADD(NOW(), INTERVAL 5 DAY), 'hien_thi', 5),
('Mai Sơn cảnh báo sâu keo mùa thu trên ngô', 'Phát hiện sâu keo mùa thu trên diện rộng tại các xã trồng ngô. Mọi người kiểm tra ruộng và phun thuốc sinh học kịp thời.', 'sau_benh', 6, 1, NOW(), DATE_ADD(NOW(), INTERVAL 10 DAY), 'hien_thi', 4),
('Mộc Châu cảnh báo mưa đá cục bộ', 'Dự báo mưa đá cục bộ vào chiều tối trong 2 ngày tới. Mọi người che chắn vườn chè, vườn mận và thu hoạch rau sớm.', 'thoi_tiet', 3, NULL, NOW(), DATE_ADD(NOW(), INTERVAL 2 DAY), 'hien_thi', 2);

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `description`) VALUES
('frost_threshold', '2', 'Ngưỡng cảnh báo sương muối (°C)'),
('cold_threshold', '10', 'Ngưỡng cảnh báo rét đậm (°C)'),
('heavy_rain_threshold', '50', 'Ngưỡng cảnh báo mưa lớn (mm/ngày)'),
('weather_cache_minutes', '180', 'Thời gian cache dữ liệu thời tiết (phút)'),
('system_name', 'Hệ thống Tra cứu Lịch thời vụ Sơn La', 'Tên hiển thị hệ thống');

COMMIT;
