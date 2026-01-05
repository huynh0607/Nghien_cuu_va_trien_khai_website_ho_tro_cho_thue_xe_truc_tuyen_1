-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 03, 2026 lúc 07:48 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `thuê_xe`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dat_xe`
--

CREATE TABLE `dat_xe` (
  `id` int(11) NOT NULL,
  `chu_xe_id` int(11) NOT NULL,
  `xe_id` int(11) NOT NULL,
  `loai_xe` varchar(20) NOT NULL,
  `ten_xe` varchar(255) NOT NULL,
  `gia_thue` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `bang_lai` varchar(50) NOT NULL,
  `cccd` varchar(20) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `ngay_thue` date NOT NULL,
  `ngay_tra` date NOT NULL,
  `ngay_dat` datetime DEFAULT current_timestamp(),
  `trang_thai` varchar(50) DEFAULT 'dang_thue'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dat_xe`
--

INSERT INTO `dat_xe` (`id`, `chu_xe_id`, `xe_id`, `loai_xe`, `ten_xe`, `gia_thue`, `ho_ten`, `so_dien_thoai`, `bang_lai`, `cccd`, `dia_chi`, `ngay_thue`, `ngay_tra`, `ngay_dat`, `trang_thai`) VALUES
(53, 3, 7, 'xe_du_lich', 'Mitsubishi Xpander 2024', 750000, 'Huỳnh Nhân', '0921909722', '943298593479', '675879878978655', 'ấp Con Lọp, xã Long Hiệp, Tỉnh Vĩnh Long', '2025-12-31', '2026-01-02', '2025-12-30 11:36:55', 'dang_thue'),
(54, 3, 12, 'xe_may', 'Honda PCX 150', 400000, 'Thạch Quốc Huy Hùng', '0961909745', '1257238985348645', '43t4ry6543', 'ap bich tri', '2025-12-25', '2026-01-02', '2025-12-30 13:44:20', 'dang_thue'),
(55, 3, 12, 'xe_du_lich', 'Toyota Innova 2024', 1400000, 'huu nghia', '0961909745', '1257238985348645', '43t4ry6543', 'trà cú', '2026-01-02', '2026-01-04', '2025-12-30 13:45:14', 'dang_thue'),
(56, 3, 2, 'xe_may', 'Yamaha Exciter 150', 200000, 'Huỳnh Nhân', '4987584765', '54645rety67545566', '08435676567678', 'ấp Con Lọp, xã Long Hiệp, Tỉnh Vĩnh Long', '2026-01-02', '2026-01-03', '2025-12-30 14:13:35', 'dang_thue'),
(57, 3, 11, 'xe_du_lich', 'Huyndai Tucson 20244', 1600000, 'thach duc huy', '0921909722', '54645rety67545566', '084204002888', 'ấp Con Lọp, xã Long Hiệp, Tỉnh Vĩnh Long', '2025-12-31', '2026-01-02', '2025-12-30 14:14:30', 'dang_thue'),
(58, 3, 1, 'xe_du_lich', 'Toyota Camry 2024', 1500000, 'Thạch Quốc Huy Hùng', '5467865432', '3456786543', '43t4ry6543', 'ap bich tri', '2025-12-31', '2026-01-01', '2025-12-30 23:08:31', 'dang_thue'),
(59, 3, 10, 'xe_du_lich', 'Honda civic 2025', 1300000, 'Thạch Đức Huy', '5467865432', '124345547789898', '43t4ry6543', 'trà cú', '2025-12-31', '2025-12-31', '2025-12-30 23:10:50', 'dang_thue'),
(60, 3, 14, 'xe_may', 'Honda SH150i', 200000, 'Thạch Quốc Huy Hùng5', '0961909745', '3456786543', '084204002888', 'trà cú', '2025-12-26', '2025-12-31', '2025-12-31 00:05:01', 'dang_thue'),
(61, 3, 13, 'xe_may', 'Honda Vison', 130000, 'Huỳnh Van Mới', '0961307895', '55778789035678', '08435676567678', 'ấp Con Lọp, xã Long Hiệp, Tỉnh Vĩnh Long', '2026-01-02', '2026-01-04', '2026-01-03 00:37:42', 'dang_thue');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','chu_xe','khach_hang') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'khach@gmail.com', '123456', 'khach_hang', '2025-12-28 08:46:33'),
(2, 'admin@gmail.com', 'quanly', 'admin', '2025-12-28 09:49:30'),
(3, 'chuxe@gmail.com', '12345', 'chu_xe', '2025-12-28 09:53:13'),
(4, 'khachhang@gmail.com', '1234567', 'khach_hang', '2025-12-28 17:18:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xe_du_lich`
--

CREATE TABLE `xe_du_lich` (
  `id` int(11) NOT NULL,
  `chu_xe_id` int(11) DEFAULT NULL,
  `loai_xe` varchar(50) NOT NULL DEFAULT 'xe_du_lich',
  `ten_xe` varchar(255) NOT NULL,
  `gia_thue` int(11) NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `hop_so` varchar(50) DEFAULT NULL,
  `so_cho` int(11) DEFAULT NULL,
  `thong_tin_phu` text DEFAULT NULL,
  `Trang_thai` varchar(20) NOT NULL DEFAULT 'Ranh'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xe_du_lich`
--

INSERT INTO `xe_du_lich` (`id`, `chu_xe_id`, `loai_xe`, `ten_xe`, `gia_thue`, `hinh_anh`, `mo_ta`, `hop_so`, `so_cho`, `thong_tin_phu`, `Trang_thai`) VALUES
(1, 3, 'xe_du_lich', 'Toyota Camry 2024', 1500000, 'camry.jpg', 'Xe 4 chỗ, tiết kiệm nhiên liệu.', 'tu-dong', 4, 'Động cơ 2.5L \r\nMàu: Trắng, Đen, Xám \r\nAn toàn 5 sao \r\nĐộng cơ xăng 2.5L vận hành êm ái\r\nHộp số tự động mượt mà\r\nNội thất da cao cấp, rộng rãi\r\nHệ thống an toàn 5 sao\r\nMàn hình giải trí cảm ứng 9 inch\r\nĐiều hòa tự động đa vùng\r\nPhù hợp đi công tác, gia đình\r\n', 'dang_thue'),
(2, 3, 'xe_du_lich', 'Honda CR-V 2024', 1800000, 'CR-V 2021.jpg', 'Xe 7 chỗ, SUV cao cấp.', 'tu-dong', 7, 'Động cơ 1.5L Turbo | Màu: Đen, Xám, Bạc | An toàn 5 sao | Ghế da\r\nĐộng cơ 1.5L Turbo mạnh mẽ\r\nKhông gian rộng rãi 7 chỗ\r\nHệ thống an toàn Honda Sensing\r\nGhế da cao cấp, tiện nghi\r\nTiết kiệm nhiên liệu\r\nCamera lùi và cảm biến\r\nPhù hợp đi du lịch dài ngày\r\n', 'rảnh'),
(3, 3, 'xe_du_lich', 'Ford Everest 2024', 2000000, 'ford.png', 'Xe 7 chỗ, mạnh mẽ.', 'tu-dong', 7, 'Diesel 2.0L | 4WD | Cảnh báo va chạm \r\nĐộng cơ Diesel 2.0L mạnh mẽ\r\nHệ dẫn động 4WD\r\nKhung gầm chắc chắn, bền bỉ\r\nHệ thống cảnh báo va chạm\r\nMàn hình giải trí 8 inch\r\nPhù hợp địa hình và đường dài\r\nNội thất rộng rãi, thoải mái\r\n', 'rảnh'),
(4, 3, 'xe_du_lich', 'Mazda CX-5 2024', 1700000, 'Mazda.webp', 'Xe 7 chỗ, sang trọng.', 'tu-dong', 7, 'SkyActiv 2.5L | i-Activsense | Ghế chỉnh điện\r\nĐộng cơ SkyActiv 2.5L\r\nThiết kế sang trọng, hiện đại\r\nHệ thống an toàn i-Activsense\r\nGhế chỉnh điện cao cấp\r\nÂm thanh 10 loa sống động\r\nVận hành êm ái, tiết kiệm\r\nPhù hợp gia đình trẻ\r\n', 'rảnh'),
(5, 3, 'xe_du_lich', 'Huyndai Santafe 2024', 1900000, 'santafe.jpg', 'Xe 7 chỗ, hiện đại.', 'tu-dong', 7, 'Động cơ 2.5L | Cửa sổ trời | Điều hòa 2 vùng, tiện lợi\r\nĐộng cơ xăng 2.5L\r\nKhông gian 7 chỗ rộng rãi\r\nCửa sổ trời toàn cảnh\r\nĐiều hòa tự động 2 vùng\r\nHệ thống an toàn 5 sao\r\nNội thất sang trọng\r\nPhù hợp du lịch gia đình\r\n', 'rảnh'),
(6, 3, 'xe_du_lich', 'Toyota Vios 2024', 800000, 'vios 2024.png', 'Xe 4 chỗ, tiết kiệm.', 'tu-dong', 4, 'Động cơ 1.5L | ABS, EBD | Bluetooth\r\nĐộng cơ 1.5L tiết kiệm nhiên liệu\r\nHộp số sàn dễ điều khiển\r\nChi phí thuê thấp\r\nHệ thống ABS, EBD an toàn\r\nPhù hợp đi trong thành phố\r\nXe gọn nhẹ, linh hoạt\r\nBảo dưỡng dễ dàng\r\n', 'rảnh'),
(7, 3, 'xe_du_lich', 'Mitsubishi Xpander 2024', 750000, 'Xpander 2024.jpg', 'Xe 7 chỗ, rộng rãi.', 'so-san', 7, 'Động cơ 1.5L | Ghế da \r\nĐộng cơ 1.5L tiết kiệm\r\nKhông gian 7 chỗ rộng rãi\r\nThiết kế hiện đại, sang trọng\r\nGhế da cao cấp\r\nMàn hình giải trí 7 inch\r\nPhù hợp gia đình đông người\r\nÊm ái khi đi đường dài\r\n', 'rảnh'),
(8, 3, 'xe_du_lich', 'Honda city 2024', 750000, 'city 2024.jpg', 'Xe 4 chỗ, gọn nhẹ.', 'tu-dong', 4, 'Động cơ 1.5L | Điều hòa tự động\r\nThiết kế gọn nhẹ\r\nHộp số tự động tiện lợi\r\nĐiều hòa tự động\r\nTiết kiệm nhiên liệu\r\nPhù hợp đi phố và công việc\r\nDễ lái cho người mới\r\n', 'rảnh'),
(9, 3, 'xe_du_lich', 'Kia Sorento 2024', 2100000, 'sorento 2024.webp', 'Xe 7 chỗ, cao cấp.', 'tu-dong', 7, 'Động cơ 2.5L | Ghế sưởi | Cửa sổ trời\r\nĐộng cơ xăng 2.5L mạnh mẽ\r\nNội thất cao cấp\r\nCửa sổ trời toàn cảnh\r\nGhế sưởi tiện nghi\r\nHệ thống an toàn 5 sao\r\nKhông gian 7 chỗ rộng\r\nPhù hợp khách VIP, gia đình\r\n', 'rảnh'),
(10, 3, 'xe_du_lich', 'Honda civic 2025', 1300000, 'Civic 2025.jpg', 'Xe 4 chỗ, bền bỉ.', 'tu-dong', 4, 'Ghế da | Điều hòa tự động\r\nĐộng cơ 2.0L mạnh mẽ\r\nThiết kế thể thao\r\nVận hành ổn định\r\nGhế da cao cấp\r\nĐiều hòa tự động\r\nHệ thống an toàn 5 sao\r\nPhù hợp đi công tác, cá nhân\r\n', 'dang_thue'),
(11, 3, 'xe_du_lich', 'Huyndai Tucson 20244', 1600000, 'tucson.webp', 'Xe 7 chỗ, đa năng.', 'tu-dong', 7, 'Động cơ 2.0L đa dụng\r\nThiết kế trẻ trung\r\nCửa sổ trời hiện đại\r\nMàn hình trung tâm 10 inch\r\nHệ thống an toàn 5 sao\r\nVận hành êm ái\r\nPhù hợp gia đình nhỏ\r\n', 'dang_thue'),
(12, 3, 'xe_du_lich', 'Toyota Innova 2024', 1400000, 'innova 2024.jpg', 'Xe 7 chỗ, phổ biến.', 'tu-dong', 7, 'Động cơ 2.0L bền bỉ\r\nKhông gian 7 chỗ rộng rãi\r\nĐiều hòa 2 vùng\r\nKhả năng vận hành ổn định\r\nPhù hợp gia đình và dịch vụ\r\nChi phí thuê hợp lý\r\nXe phổ biến, dễ sử dụng\r\n', 'dang_thue');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xe_may`
--

CREATE TABLE `xe_may` (
  `id` int(11) NOT NULL,
  `chu_xe_id` int(11) DEFAULT NULL,
  `ten_xe` varchar(255) NOT NULL,
  `loai_xe` varchar(50) DEFAULT NULL,
  `gia_thue` int(11) NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `thong_tin_phu` text DEFAULT NULL,
  `trang_thai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xe_may`
--

INSERT INTO `xe_may` (`id`, `chu_xe_id`, `ten_xe`, `loai_xe`, `gia_thue`, `hinh_anh`, `mo_ta`, `thong_tin_phu`, `trang_thai`) VALUES
(1, 3, 'Honda Wave RSX 110', 'xe_so', 150000, 'rsx.png', 'Honda Wave RSX 110 là mẫu xe số quốc dân, bền bỉ, tiết kiệm nhiên liệu, phù hợp đi lại hằng ngày và di chuyển trong thành phố.', 'Động cơ 110cc\nTiết kiệm xăng ~1.6L/100km\nDễ sửa chữa, ít hỏng vặt\nPhanh CBS an toàn\nPhù hợp mọi đối tượng', 'rảnh'),
(2, 3, 'Yamaha Exciter 150', 'xe_con', 200000, 'ex.webp', 'Yamaha Exciter 150 mang phong cách thể thao mạnh mẽ, tăng tốc tốt, phù hợp cho khách trẻ yêu thích trải nghiệm lái.', 'Động cơ 150cc DOHC\nCôn tay 6 số\nPhanh đĩa trước và sau\nKhung sườn chắc chắn\nPhù hợp đi tour, đường dài', 'dang_thue'),
(4, 3, 'Yamaha Grande 125', 'xe_tay_ga', 250000, 'grande.webp', 'Yamaha Grande 125 có thiết kế thanh lịch, nhẹ nhàng, dễ điều khiển, rất phù hợp cho khách nữ và đi phố.', 'Động cơ Blue Core 125cc\nTiết kiệm xăng\nXe nhẹ, dễ dắt\nPhanh ABS\nCốp rộng để đồ', 'rảnh'),
(5, 3, 'Honda Air Blade 125', 'xe_tay_ga', 180000, 'ab.png', 'Honda Air Blade 125 mang thiết kế thể thao, gọn gàng, vận hành ổn định và độ bền cao.', 'Động cơ 125cc\nPhanh CBS an toàn\nCốp xe rộng\nKhóa từ chống trộm\nDi chuyển linh hoạt', 'rảnh'),
(6, 3, 'Piaggio Vespa LX 125', 'xe_tay_ga', 150000, 'vepa.jpg', 'Piaggio Vespa LX 125 mang phong cách cổ điển châu Âu, sang trọng, phù hợp khách thích thời trang và chụp ảnh.', 'Thiết kế Ý cổ điển\nĐộng cơ 125cc\nPhanh ABS\nKhung thép liền khối\nÊm ái, đẳng cấp', 'rảnh'),
(7, 3, 'SYM Attila 125', 'xe_tay_ga', 120000, 'attila.png', 'SYM Attila 125 là mẫu xe tay ga giá rẻ, ổn định, dễ sử dụng và tiết kiệm chi phí thuê.', 'Động cơ 125cc\nDễ lái, dễ làm quen\nChi phí thuê thấp\nPhù hợp đi ngắn ngày\nBảo trì đơn giản', 'rảnh'),
(9, 3, 'Yamaha Janus 125', 'xe_tay_ga', 170000, 'janus.webp', 'Yamaha Janus 125 có thiết kế trẻ trung, hiện đại, phù hợp khách nữ và người trẻ.', 'Động cơ 125cc Blue Core\nSmart Key\nPhanh ABS\nTiết kiệm nhiên liệu\nDễ điều khiển', 'rảnh'),
(10, 3, 'Honda Lead 125', 'xe_tay_ga', 220000, 'lead.png', 'Honda Lead 125 nổi bật với cốp xe siêu rộng, động cơ bền bỉ, phù hợp khách mang nhiều đồ.', 'Cốp xe rất rộng\nĐộng cơ 125cc\nPhanh ABS\nSmart Key\nPhù hợp đi gia đình', 'rảnh'),
(11, 3, 'SYM Shark 125', 'xe_tay_ga', 140000, 'shark.jpg', 'SYM Shark 125 có thiết kế cứng cáp, mạnh mẽ, phù hợp khách cần xe tay ga chắc chắn.', 'Động cơ 125cc\nPhanh CBS\nThiết kế nam tính\nCốp xe rộng\nVận hành ổn định', 'rảnh'),
(12, 3, 'Honda PCX 150', 'xe_tay_ga', 400000, 'pcx.avif', 'Honda PCX 150 là dòng xe tay ga cao cấp, vận hành cực kỳ êm ái, phù hợp đi đường dài.', 'Động cơ 150cc eSP+\nPhanh ABS cao cấp\nSmart Key\nCốp xe rộng\nCách âm tốt, êm ái', 'dang_thue'),
(13, 3, 'Honda Vison', 'xe_tay_ga', 130000, 'vison.png', 'Honda Vision 110 là mẫu xe tay ga phổ biến, nổi bật với độ bền, tiết kiệm xăng và dễ sử dụng.', 'Động cơ 110cc\nXe nhẹ, dễ điều khiển\nCốp xe rộng\nÍt hỏng vặt\nPhù hợp mọi lứa tuổi', 'dang_thue'),
(14, 3, 'Honda SH150i', 'xe_tay_ga', 200000, 'SH.jpg', 'Honda SH 150i là dòng xe tay ga cao cấp, thiết kế sang trọng, vận hành êm ái, phù hợp khách cần sự lịch lãm.', 'Động cơ 150cc eSP\nSmart Key chống trộm\nCốp xe rộng\nPhanh ABS an toàn\nVận hành êm, ít rung', 'dang_thue');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `dat_xe`
--
ALTER TABLE `dat_xe`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `xe_du_lich`
--
ALTER TABLE `xe_du_lich`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `xe_may`
--
ALTER TABLE `xe_may`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `dat_xe`
--
ALTER TABLE `dat_xe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `xe_du_lich`
--
ALTER TABLE `xe_du_lich`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `xe_may`
--
ALTER TABLE `xe_may`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
