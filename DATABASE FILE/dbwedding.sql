-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 04:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbwedding`
--

-- --------------------------------------------------------

--
-- Table structure for table `calendar`
--

CREATE TABLE `calendar` (
  `id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `startdate` date NOT NULL,
  `enddate` date NOT NULL,
  `allDay` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `calendar`
--

INSERT INTO `calendar` (`id`, `title`, `startdate`, `enddate`, `allDay`) VALUES
(2, 'Sự kiện mới', '2025-05-15', '2025-05-17', 'false'),
(3, 'Sự kiện mới', '2025-05-05', '2025-05-08', 'false'),
(4, 'Sự kiện mới', '2025-05-09', '2025-05-12', 'false'),
(5, 'Sự kiện mới', '2025-05-28', '2025-05-30', 'false'),
(6, 'Sự kiện mới', '2025-05-13', '2025-05-14', 'false');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` text NOT NULL,
  `preview_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `color` varchar(7) DEFAULT NULL,
  `start` datetime NOT NULL,
  `end` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `booking_id`, `title`, `location`, `preview_image`, `description`, `date_created`, `color`, `start`, `end`) VALUES
(1, 0, 'Tiệc Cocktail', 'aclc', '', '', '2025-03-07 03:12:52', '#40E0D0', '2025-03-07 00:00:00', '2025-03-07 00:00:00'),
(2, 1, 'Khách ngồi ở quầy lễ tân', 'Malaybalay', '', '', '2025-03-07 03:13:59', '#40E0D0', '2025-03-08 00:00:00', '2025-03-08 00:00:00'),
(3, 2, 'Đoàn cưới và cặp đôi hạnh phúc được giới thiệu', 'valencia city ', '', '', '2025-03-07 18:06:30', '#FF0000', '2025-03-19 08:00:00', '2025-03-19 20:00:00'),
(4, 2, 'Điệu nhảy đầu tiên', 'valencia city ', '', '', '2025-03-07 18:07:11', '#FF0000', '2025-03-09 07:30:00', '2025-03-09 21:00:00'),
(5, 2, 'Bài phát biểu và lời chúc mừng', 'asdasd', '', '', '2025-03-07 18:09:28', '#FFD700', '2025-03-07 00:00:00', '2025-03-08 00:00:00'),
(6, 2, 'Bữa tối', 'asdasd', '', '', '2025-03-07 18:10:10', '', '2025-03-07 00:00:00', '2025-03-08 00:00:00'),
(7, 2, 'Điệu nhảy của cha/con gái', 'asdasd', '', '', '2025-03-07 18:14:36', '#FF8C00', '2025-03-09 00:00:00', '2025-03-10 00:00:00'),
(8, 1, 'Điệu nhảy của mẹ/con trai', 'asdasd', '', '', '2025-03-07 18:15:03', '#008000', '2025-03-07 06:00:00', '2025-03-07 10:00:00'),
(9, 1, 'Ném hoa cưới', 'asdasd', '', '', '2025-03-07 18:15:53', '#008000', '2025-03-09 00:00:00', '2025-03-10 00:00:00'),
(10, 1, 'Khiêu vũ', 'asdasd', '', '', '2025-03-07 18:18:44', '#008000', '2025-03-09 00:00:00', '2025-03-10 00:00:00'),
(11, 0, 'cắt bánh', 'ASDASD', '', '', '2025-03-07 18:21:58', '#008000', '2025-03-10 00:00:00', '2025-03-11 00:00:00'),
(12, 0, 'Bài hát cuối cùng', 'ASDASD', '', '', '2025-03-07 18:22:26', '#008000', '2025-03-10 00:00:00', '2025-03-11 00:00:00'),
(13, 0, 'Kết thúc tiệc chiêu đãi/Tiệc sau', 'ASDASD', '', '', '2025-03-07 18:22:38', '', '2025-03-10 00:00:00', '2025-03-11 00:00:00'),
(14, 34, 'Tiêu đề dùng thử', 'Demo Location', '', '', '2025-04-13 18:30:17', '#FF0000', '2025-04-13 00:00:00', '2025-04-14 00:00:00'),
(16, 31, 'Tiêu đề một', 'Loc 1', '', '', '2025-04-13 18:32:25', '#000', '2025-04-28 00:00:00', '2025-04-29 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblaccounts`
--

CREATE TABLE `tblaccounts` (
  `user_id` int(11) NOT NULL,
  `user_email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `user_password` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `access_level` enum('0','1','2') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblaccounts`
--

INSERT INTO `tblaccounts` (`user_id`, `user_email`, `user_password`, `access_level`) VALUES
(0, 'nb@email.com', '123456', ''),
(1, 'vanan@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(2, 'mai@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(3, 'minhtuan@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(4, 'huutam@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(5, 'thaonhi@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(6, 'quochung@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(7, 'ducmanh@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(8, 'vanlong@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(9, 'anhthu@mail.com', '5278536a32d07ce18f876feaf18eae02', ''),
(10, 'khanhlinh@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(11, 'hongson@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(12, 'huudat@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(13, 'tantrung@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(14, 'giabao@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(15, 'thuyduong@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(16, 'thaovy@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(17, 'giahan@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(18, 'minhtrang@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(19, 'anhdung@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(20, 'quocvinh@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(21, 'cherlylp@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(22, 'kimngan@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(23, 'thanhtu@mail.com', '5f4dcc3b5aa765d61d8327deb882cf99', ''),
(24, 'nhuquynh@mail.com', '123456', ''),
(25, 'thaovy@mail.com', '', ''),
(26, 'vanlam@mail.com', '', ''),
(27, 'uuu@mail.com', '', ''),
(28, 'qweqw@asdas.com', 'a8f5f167f44f4964e6c998dee827110c', ''),
(29, 'aaaa@aaa.com', '47bce5c74f589f4867dbd57e9ca9f808', ''),
(30, 'minhphuc@mail.com', '1a1dc91c907325c69271ddf0c944bc72', ''),
(31, 'ductoan@mail.com', '1a1dc91c907325c69271ddf0c944bc72', ''),
(32, 'haiyen@mail.com', '', ''),
(33, 'ngoclan@mail.co', 'd41d8cd98f00b204e9800998ecf8427e', ''),
(34, 'ww@mail.com', '', ''),
(35, 'minhkhoi@mail.com', '', ''),
(36, 'ngocbinh1192810@gmail.com', '', ''),
(38, 'TM123@gmail.com', '123456', ''),
(39, 'hongnhung@gmail.com', '', ''),
(40, 'mannhi@gmail.com', '123456', ''),
(41, 'mannhi@gmail.com', '', ''),
(42, 'mannhi@gmail.com', '', ''),
(43, 'mannhi@gmail.com', '', ''),
(44, 'mannhi@gmail.com', '', ''),
(45, 'mannhi@gmail.com', '', ''),
(46, 'mannhi@gmail.com', '', ''),
(47, 'mannhi@gmail.com', '', ''),
(48, 'mannhi@gmail.com', '', ''),
(49, 'mannhi@gmail.com', '', ''),
(50, 'ngocbinh110902@gmail.com', '123456', ''),
(51, 'ngocbinh110902@gmail.com', '', ''),
(52, 'huukhangd71@gmail.com', '123456', ''),
(53, 'huukhangd71@gmail.com', '', ''),
(54, 'huukhangd71@gmail.com', '', ''),
(55, 'giakhanhtran91@gmail.com', '123456', ''),
(56, 'giakhanhtran91@gmail.com', '', ''),
(57, 'mannhi@gmail.com', '', ''),
(58, 'mannhi@gmail.com', '', ''),
(59, 'mannhi@gmail.com', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tblaccounts_detail`
--

CREATE TABLE `tblaccounts_detail` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `firstname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `city` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `datetime_created` datetime NOT NULL DEFAULT current_timestamp(),
  `description` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `location` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `expectation_visitor` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `cash_advanced` decimal(10,2) NOT NULL,
  `status` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'pending',
  `date_signed` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblaccounts_detail`
--

INSERT INTO `tblaccounts_detail` (`id`, `user_id`, `firstname`, `lastname`, `phone`, `city`, `datetime_created`, `description`, `location`, `expectation_visitor`, `cash_advanced`, `status`, `date_signed`) VALUES
(1, 1, 'Nguyễn', 'Văn An', '0912 345 678', 'H&agrave; Nội', '2025-03-05 23:03:18', 'Mô tả', '123 Đường Láng, Đống Đa', '100', 11000.00, 'confirm', '0000-00-00 00:00:00'),
(2, 2, 'Trần', 'Thị Mai', '0987 654 321', 'TP. Hồ Ch&iacute; Minh', '2025-03-07 05:03:05', 'Mô Tả', '45 Lê Văn Sỹ, Quận 3', '100', 10000.00, 'confirm', '0000-00-00 00:00:00'),
(3, 3, 'L&ecirc;', 'Minh Tuấn', '0938 888 111', 'Đà Nẵng', '2025-03-08 21:03:03', 'Mô tả', '89 Trần Phú, Hải Châu', '512', 1500.00, 'pending', '0000-00-00 00:00:00'),
(4, 4, 'Phạm', 'Hữu T&acirc;m', '0909 222 333', 'Cần Thơ', '2025-03-08 21:03:35', 'Mô tả', '12 Nguyễn Trãi, Ninh Kiều', '150', 1000.00, 'pending', '0000-00-00 00:00:00'),
(5, 5, 'Đỗ', 'Thảo Nhi', '0966 777 888', 'Hải Ph&ograve;ng', '2025-03-08 21:03:36', 'Mô tả', '76 Lạch Tray, Ngô Quyền', '210', 1100.00, 'pending', '0000-00-00 00:00:00'),
(6, 6, 'B&ugrave;i', 'Quốc Hưng', '0944 555 666', 'Nha Trang', '2025-03-08 21:03:40', 'Mô tả', '33 Hùng Vương', '300', 2500.00, 'pending', '0000-00-00 00:00:00'),
(7, 7, 'Trịnh', 'Đức Mạnh', '0975 123 789', 'TP. Hồ Ch&iacute; Minh', '2025-03-08 21:03:41', 'Mô tả', '18 Nguyễn Đình Chiểu, Quận 1', '120', 1250.00, 'pending', '0000-00-00 00:00:00'),
(8, 8, 'Ho&agrave;ng', 'Văn Long', '0911 123 456', 'B&igrave;nh Dương', '2025-03-08 21:03:42', 'Mô tả', '221 Đại lộ Bình Dương, Thủ Dầu Một', '90', 1000.00, 'pending', '0000-00-00 00:00:00'),
(9, 9, 'Vũ', 'Anh Thư', '0977 999 000', 'Huế', '2025-03-08 21:03:44', 'Mô tả', '10 Lê Lợi', '300', 5000.00, 'pending', '0000-00-00 00:00:00'),
(10, 10, 'Tạ', 'Kh&aacute;nh Linh', '0922 111 333', 'Vũng T&agrave;u', '2025-03-08 21:03:47', 'Mô tả', '55 Trương Công Định, TP. Vũng Tàu', '300', 4500.00, 'pending', '0000-00-00 00:00:00'),
(11, 11, 'Trịnh', 'Hồng Sơn', '0937 765 321', 'Hải Ph&ograve;ng', '2025-03-08 21:03:51', 'Mô tả', '200 Tô Hiệu, Lê Chân', '250', 4000.00, 'pending', '0000-00-00 00:00:00'),
(12, 12, 'Trần', 'Hữu Đạt', '0908 456 789', 'H&agrave; Nội', '2025-03-08 21:03:53', 'Mô tả', '88 Trần Duy Hưng, Cầu Giấy', '300', 5000.00, 'pending', '0000-00-00 00:00:00'),
(13, 13, 'Phan', 'Tấn Trung', '0903 321 654', 'S&oacute;c Trăng', '2025-03-08 21:03:54', 'Mô tả', '70 Hai Bà Trưng', '150', 1500.00, 'pending', '0000-00-00 00:00:00'),
(14, 14, 'Ho&agrave;ng', 'Gia Bảo', '0914 765 432', 'Đ&agrave; Nẵng', '2025-03-08 21:03:57', 'Mô tả', '5 Bạch Đằng, Hải Châu', '200', 2000.00, 'pending', '0000-00-00 00:00:00'),
(15, 15, 'Phan', 'Th&ugrave;y Dương', '0936 987 654', 'TP. Hồ Ch&iacute; Minh', '2025-03-08 22:03:00', 'Mô tả', '199 Nguyễn Trãi, Quận 5', '450', 4000.00, 'pending', '0000-00-00 00:00:00'),
(16, 16, 'Nguyễn', 'Thảo Vy', '0941 654 987', 'Thủ Đức', '2025-03-08 22:03:01', 'Mô tả', '21 Kha Vạn Cân, TP. Thủ Đức', '100', 1200.00, 'pending', '0000-00-00 00:00:00'),
(17, 17, 'Vũ', 'Gia H&acirc;n', '0906 939 393', 'Việt Tr&igrave;', '2025-03-08 22:03:02', 'Mô tả', '14 Trần Phú, TP. Việt Trì', '510', 7000.00, 'pending', '0000-00-00 00:00:00'),
(18, 18, 'Nguyễn', 'Minh Trang', '0912 111 222', 'H&agrave; Nội', '2025-03-08 08:03:31', 'Mô tả', '12 Phố Huế, Hai Bà Trưng', '200', 3000.00, 'confirm', '0000-00-00 00:00:00'),
(19, 19, 'Trần', 'Anh Dũng', '0903 333 444', 'TP. Hồ Ch&iacute; Minh', '2025-03-08 08:03:34', 'Mô tả', '45 Nguyễn Thị Minh Khai, Quận 1', '350', 2500.00, 'pending', '0000-00-00 00:00:00'),
(20, 20, 'Phạm', 'Quốc Vinh', '0932 888 999', 'H&agrave; Nội', '2025-03-08 08:03:42', 'Mô tả', '88 Trần Khát Chân, Hai Bà Trưng', '170', 2000.00, 'pending', '0000-00-00 00:00:00'),
(21, 21, 'Hoàng', 'Thùy Tiên', '0909 789 789', 'TP. Hồ Chí Minh', '2025-03-08 08:03:46', 'Mô tả', '10 Điện Biên Phủ, Quận 10', '300', 2500.00, 'cancel', '0000-00-00 00:00:00'),
(22, 22, 'L&acirc;m', 'Kim Ng&acirc;n', '0929 232 323', 'Đ&agrave; Nẵng', '2025-03-08 08:03:48', 'Mô tả', '41 Nguyễn Tri Phương, Thanh Khê', '480', 6500.00, 'pending', '0000-00-00 00:00:00'),
(23, 23, 'Đinh', 'Thanh T&uacute;', '0947 565 656', 'Đ&agrave; Nẵng', '2025-03-08 09:03:01', 'Mô tả', '25 Nguyễn Hữu Thọ, Hải Châu', '260', 4500.00, 'pending', '0000-00-00 00:00:00'),
(24, 24, 'L&ecirc;', 'Như Quỳnh', '0918 898 989', 'Đ&agrave; Nẵng', '2025-03-08 09:03:44', 'Mô tả', '65 Ông Ích Khiêm, Thanh Khê', '320', 6000.00, 'pending', '0000-00-00 00:00:00'),
(25, 25, 'Cao', 'Thảo Vy', '0920 010 101', 'TP. Hồ Ch&iacute; Minh', '2025-04-08 13:19:21', 'Mô tả', '27 Hoàng Sa, Quận 1', '210', 1200.00, 'confirm', '0000-00-00 00:00:00'),
(26, 26, 'Trần', 'Văn L&acirc;m', '0906 787 878', 'TP. Hồ Ch&iacute; Minh', '2025-04-12 13:19:11', 'Mô tả', '99 Lê Văn Sỹ, Quận Phú Nhuận', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(30, 30, 'Phan', 'Minh Ph&uacute;c', '0978 343 434', 'H&agrave; Nội', '2025-04-13 02:19:53', 'Mô tả', '55 Hoàng Quốc Việt, Cầu Giấy', '180', 23000.00, 'confirm', '0000-00-00 00:00:00'),
(31, 31, 'Trịnh', 'Đức To&agrave;n', '0908 101 202', 'TP. Hồ Ch&iacute; Minh', '2025-04-13 02:19:55', 'Mô tả', '82 Pasteur, Quận 3', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(32, 32, 'Nguyễn', 'Hải Yến', '0933 676 767', 'H&agrave; Nội', '2025-04-13 07:19:58', 'Mô tả', '78 Kim Ngưu, Hai Bà Trưng', '200', 13000.00, 'confirm', '0000-00-00 00:00:00'),
(33, 33, 'Vũ', 'Ngọc Lan', '0954 123 321', 'Đ&agrave; Nẵng', '2025-04-14 08:19:02', 'Mô tả', '34 Nguyễn Văn Linh, Thanh Khê', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(34, 34, 'Đoàn', 'Mỹ Linh', '0972 888 666', 'Nha Trang', '2025-04-14 09:19:35', 'Mô tả', '12 Trần Hưng Đạo, TP. Nha Trang', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(35, 35, 'Nguyễn', 'Minh Kh&ocirc;i', '0961 234 567', 'Cần Thơ', '2025-04-15 09:19:38', 'Mô tả', '10 Trần Hưng Đạo, Ninh Kiều', '250', 16000.00, 'confirm', '0000-00-00 00:00:00'),
(36, 36, 'Nguyễn', 'Ngọc B&igrave;nh', '0902870617', 'Đ&agrave; Nẵng', '2025-04-10 04:04:17', 'Mô tả', '26 Mẹ Nhu, Thanh Khê', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(37, 37, 'Trần', 'Đức Minh', '0908764256', 'Đà Nẵng', '2025-04-21 16:42:07', 'Mô tả', '369 Trần Cao Vân, Thanh Khê', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(38, 38, 'Đỗ', 'Mỹ Duyên', '0928 000 111', 'TP. Hồ Chí Minh', '2025-04-21 16:51:31', 'Mô tả', '66 Trường Sa, Quận Bình Thạnh', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(39, 39, 'L&acirc;m', 'Hồng Nhung', '0968 765 432', 'Đ&agrave; Lạt', '2025-04-21 04:04:58', 'Mô tả', '27 Phan Đình Phùng, Phường 1', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(40, 40, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', 'Đà Nẵng', '2025-05-07 14:41:50', '', '', '', 0.00, 'active', '0000-00-00 00:00:00'),
(41, 41, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', '', '2025-05-07 03:05:28', '', '', '', 0.00, 'pending', '0000-00-00 00:00:00'),
(42, 42, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', '', '2025-05-07 03:05:47', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(43, 43, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', '', '2025-05-07 04:05:30', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(44, 44, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', '', '2025-05-07 04:05:32', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(45, 45, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', 'Đ&agrave; Nẵng', '2025-05-07 04:05:40', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(46, 46, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', 'Đ&agrave; Nẵng', '2025-05-07 04:05:56', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(47, 47, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', 'Đ&agrave; Nẵng', '2025-05-09 02:05:08', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(48, 48, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', 'Đ&agrave; Nẵng', '2025-05-09 02:05:50', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(49, 49, 'Nguyễn Ngọc Mẫn', 'Nhi', '0265147369', 'Đ&agrave; Nẵng', '2025-05-13 02:05:33', '', '', '', 0.00, 'confirm', '0000-00-00 00:00:00'),
(50, 50, 'Nguyễn', 'Ngọc Bình', '0768528017', '', '2025-05-13 15:59:20', '', '', '', 0.00, 'active', '0000-00-00 00:00:00'),
(51, 51, 'Nguyễn', 'B&igrave;nh', '0768528017', '', '2025-05-13 04:05:01', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(52, 52, 'Đinh', 'Hữu Khang', '0147896524', '', '2025-05-13 16:03:44', '', '', '', 0.00, 'active', '0000-00-00 00:00:00'),
(53, 53, 'Đinh', 'Khang', '0147896524', '', '2025-05-13 04:05:08', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(54, 54, 'Đinh', 'Hữu Khang', '0147896524', '', '2025-05-13 04:05:18', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(55, 55, 'Nguyễn', 'Khánh', '0542179867', '', '2025-05-14 19:35:41', '', '', '', 0.00, 'active', '0000-00-00 00:00:00'),
(56, 56, 'Nguyễn', 'Kh&aacute;nh', '0265147369', '', '2025-05-14 07:05:37', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(57, 57, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', '', '2025-05-23 04:05:44', '', '', '', 0.00, 'confirm', '0000-00-00 00:00:00'),
(58, 58, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', '', '2025-05-26 03:05:05', '', '', '', 0.00, 'cancel', '0000-00-00 00:00:00'),
(59, 59, 'Nguyễn', 'Ngọc Mẫn Nhi', '0265147369', '', '2025-05-26 09:05:10', '', '', '', 0.00, 'pending', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblgallery`
--

CREATE TABLE `tblgallery` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `caption` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `filename` varchar(100) NOT NULL,
  `alternate_text` varchar(100) NOT NULL,
  `type` char(5) NOT NULL,
  `size` varchar(10) NOT NULL,
  `relate_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblgallery`
--

INSERT INTO `tblgallery` (`id`, `booking_id`, `title`, `caption`, `description`, `filename`, `alternate_text`, `type`, `size`, `relate_id`) VALUES
(37, 0, '', '', '', 'daniel-suarez-photography-107973-unsplash.jpg', '', 'image', '2479437', 0),
(51, 0, '', '', '', 'zelle-duda-365988-unsplash.jpg', '', 'image', '872033', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblguest`
--

CREATE TABLE `tblguest` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `guestname` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `state` char(4) NOT NULL,
  `zipcode` char(10) NOT NULL,
  `priority` enum('A','B','C','D','E') NOT NULL,
  `out_of_town` enum('y','n') NOT NULL,
  `relationship` varchar(32) NOT NULL,
  `tracks_and_gifts` text NOT NULL,
  `city` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblguest`
--

INSERT INTO `tblguest` (`id`, `booking_id`, `fullname`, `guestname`, `address`, `state`, `zipcode`, `priority`, `out_of_town`, `relationship`, `tracks_and_gifts`, `city`) VALUES
(1, 1, 'josh dragon', 'josh', 'valencia', 'ph', '9098', 'A', 'y', 'g', 'asdasdsad', 'valencia'),
(2, 1, 'jane gest', 'jane', 'address', 'ph', '9807', 'A', 'y', 'b', 'color thing', 'valencia city'),
(3, 2, 'jane gest', 'jane', 'address', 'ph', '9807', 'A', 'y', 'b', 'color thing', 'valencia city'),
(4, 1, 'joshua deasi', 'designa', 'san fernando', 'ph', '0982', 'A', 'y', 'g', 'asdasdasdasdasd', 'asdsad'),
(5, 30, 'Betty M. Barber', 'Betty M. Barber', '3 Olen Thomas Drive', 'TX', '73600', 'A', 'y', 'g', 'Demo Text Demo Text', 'Wichita Falls'),
(6, 34, 'Guest One', 'Guest Name', '11 Test Address', 'DS', '70001', 'B', 'y', 'g', 'Demo Demo Demo', 'Democity');

-- --------------------------------------------------------

--
-- Table structure for table `tblorganizer`
--

CREATE TABLE `tblorganizer` (
  `organizer_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `datetime_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblpostwedding`
--

CREATE TABLE `tblpostwedding` (
  `id` int(11) NOT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `preview_image` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `location` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('0','1') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `wedding_date` date NOT NULL,
  `time_start` time NOT NULL,
  `ticket_price` double NOT NULL,
  `wedding_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `date_created` date NOT NULL,
  `date_published` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblpostwedding`
--

INSERT INTO `tblpostwedding` (`id`, `title`, `description`, `preview_image`, `location`, `status`, `wedding_date`, `time_start`, `ticket_price`, `wedding_type`, `date_created`, `date_published`) VALUES
(31, 'Triển Lãm Công Nghệ & Sáng Tạo TechXpo', 'Nơi hội tụ các sản phẩm công nghệ mới nhất từ các thương hiệu toàn cầu. Cơ hội trải nghiệm trực tiếp và gặp gỡ các startup công nghệ.', 'tech.jpg', 'SECC - Quận 7, TP. Hồ Chí Minh', '1', '2025-04-04', '20:00:00', 20000, 'Thượng hạng', '2025-03-01', '2025-04-01'),
(32, 'Vở Kịch \"Lão Hạc\"', '\"Lão Hạc\" là vở kịch cảm động được chuyển thể từ tác phẩm nổi tiếng của nhà văn Nam Cao. Vở diễn tái hiện cuộc sống nghèo khổ, cam chịu nhưng đầy nhân văn của người nông dân Việt Nam đầu thế kỷ 20 thông qua hình ảnh một ông lão sống cô độc, nghèo túng nhưng có lòng tự trọng cao. Với diễn xuất sâu sắc và không gian sân khấu đậm chất hiện thực, khán giả sẽ được dẫn dắt vào những dòng cảm xúc chân thật, vừa xót xa, vừa trân quý tình người.', 'laohac.jpg', 'Nhà hát Kịch Việt Nam, Hà Nội', '1', '2025-04-15', '20:00:00', 20000, 'Cao cấp', '2025-03-01', '2025-04-01'),
(35, 'Nhạc Kịch \"Chicago\" (phiên bản Việt hóa)', 'Một trong những nhạc kịch kinh điển của Broadway – Chicago – sẽ được trình diễn với phiên bản Việt hóa độc quyền. Lấy bối cảnh thành phố Chicago những năm 1920, vở diễn là sự pha trộn giữa âm nhạc jazz sôi động, câu chuyện kịch tính về quyền lực, danh vọng và công lý. Các phân đoạn vũ đạo và dàn dựng sân khấu được đầu tư kỹ lưỡng, mang đến trải nghiệm mãn nhãn và đậm chất nghệ thuật. Dành cho những ai yêu thích sự phá cách, hiện đại và tinh tế.', 'chicago.jpg', 'Nhà hát Bến Thành, TP. Hồ Chí Minh', '1', '2025-05-05', '20:00:00', 20000, 'Thượng hạng', '2025-04-01', '2025-05-01'),
(40, 'Vở Cải Lương \"Tiếng Trống Mê Linh\"', 'Một trong những vở cải lương kinh điển nhất mọi thời đại, \"Tiếng Trống Mê Linh\" kể lại hành trình đấu tranh giành độc lập của Hai Bà Trưng, những người phụ nữ kiên cường trong lịch sử dân tộc. Vở diễn không chỉ là bản anh hùng ca bất khuất mà còn là tác phẩm nghệ thuật đặc sắc, kết hợp hài hòa giữa âm nhạc truyền thống, trang phục cổ xưa, và phong cách biểu diễn đặc trưng của sân khấu cải lương. Đây là dịp để khán giả trải nghiệm nét đẹp văn hóa và lòng yêu nước qua nghệ thuật dân tộc.', 'melinh.jpg', 'Rạp Hưng Đạo, TP. Hồ Chí Minh', '1', '2025-04-01', '20:00:00', 20000, 'Thượng Hạng', '2025-02-28', '2025-03-01'),
(45, 'Hài Kịch \"Ai Cũng Bất Ngờ\"', 'Vở hài kịch hiện đại lấy đề tài gia đình và xã hội, \"Ai Cũng Bất Ngờ\" là một chuỗi những tình huống tréo ngoe, gây cười nhưng cũng đầy suy ngẫm. Bằng sự kết hợp giữa kịch bản thông minh, diễn xuất duyên dáng và tương tác sân khấu gần gũi, vở diễn mang lại tiếng cười sảng khoái cho mọi lứa tuổi. Đây là một lựa chọn lý tưởng cho buổi tối cuối tuần nhẹ nhàng và ý nghĩa bên gia đình.', 'aicungbatngo.png', 'Sân khấu kịch Idecaf, TP. Hồ Chí Minh', '1', '2025-04-01', '20:00:00', 20000, 'Kim Cương', '2025-04-01', '2025-04-01'),
(50, 'Talkshow “Sống Như Một Nhà Văn”', 'Talkshow đặc biệt với sự tham gia của các cây bút nổi bật như Nguyễn Nhật Ánh, Anh Khang, Nguyễn Phong Việt… xoay quanh chủ đề “Sống Như Một Nhà Văn” – viết để sống, sống để viết. Người tham dự sẽ được lắng nghe những câu chuyện phía sau tác phẩm, hành trình sáng tạo, và cách các nhà văn vượt qua khủng hoảng tinh thần trong hành trình theo đuổi đam mê. Sự kiện có phần giao lưu, ký tặng sách và khu vực trưng bày sách chọn lọc.', 'songnhumotnhavan.png', 'Thư viện Khoa học Tổng hợp TP. Hồ Chí Minh', '1', '2025-02-03', '20:00:00', 20000, 'Thượng hạng', '2025-01-01', '2025-02-01'),
(52, 'Hài kịch: Lạc lối ở BangKok', 'Hài kịch: Lạc Lối Ở Bangkok là một vở hài mang phong cách hiện đại, kể về chuyến phiêu lưu \"bất đắc dĩ\" của một nhóm bạn Việt Nam tại thành phố sôi động Bangkok. Tưởng chừng chỉ là một chuyến du lịch thư giãn, nhưng hàng loạt tình huống trớ trêu, oái oăm và \"dở khóc dở cười\" liên tục xảy ra: từ bị lạc đoàn, mất hành lý, bất đồng ngôn ngữ cho đến việc vô tình vướng vào một âm mưu bí ẩn đầy kịch tính. Đây là một tác phẩm giải trí nhẹ nhàng, phù hợp với mọi đối tượng khán giả, đặc biệt là những ai từng \"lạc lối\" trong hành trình của chính mình.', 'bangkok.jpg', 'Nhà Văn hoá Thanh niên Thành phố Hồ Chí Minh, 4 Phạm Ngọc Thạch, Bến Nghé, Phường Bến Nghé, Quận 1, ', '1', '2025-05-30', '19:00:00', 20000, 'Thượng Hạng', '2025-05-01', '2025-05-01'),
(55, 'Đêm Hòa Nhạc \"Giai Điệu Thời Gian\"', '\"Giai Điệu Thời Gian\" là đêm nhạc cổ điển do Dàn nhạc Giao hưởng Việt Nam biểu diễn, quy tụ các nghệ sĩ độc tấu hàng đầu như Bùi Công Duy, Trần Thị Tam Ngọc và nghệ sĩ khách mời quốc tế đến từ Áo và Nhật Bản. Chương trình trình diễn những tác phẩm kinh điển của Mozart, Tchaikovsky, Beethoven và một tác phẩm mới của nhạc sĩ Việt Nam đương đại. Sự kiện không chỉ mang đến trải nghiệm nghệ thuật cao cấp, mà còn là dịp để công chúng yêu nhạc thưởng thức vẻ đẹp của âm thanh cổ điển giữa lòng thành phố hiện đại.', 'nhacxua.jpg', 'Nhà hát Lớn Hà Nội', '1', '2025-04-15', '20:00:00', 20000, 'Thượng hạng', '2025-04-18', '2025-04-28'),
(57, 'Workshop Khởi Nghiệp & Đầu Tư 2025', 'Chuỗi hội thảo chia sẻ kiến thức khởi nghiệp, gọi vốn và phát triển doanh nghiệp từ các chuyên gia hàng đầu.', 'workshop.jpg', 'Trung tâm Hội nghị Quốc gia, Hà Nội', '1', '2025-05-27', '15:30:00', 20000, 'Kim Cương', '2025-03-01', '2025-03-28'),
(60, 'Lệ Chi Viên (Bí Mật Vườn Lệ Chi)', 'Vụ án Lệ Chi viên, tức Vụ án vườn vải, là một vụ án oan nổi tiếng thời Lê sơ. Qua vụ án này, quan Đại thần Hành khiển Nguyễn Trãi và vợ là Lễ nghi học sĩ Nguyễn Thị Lộ bị triều đình Lê Sơ kết tội giết vua Lê Thái Tông, bắt tội chém đầu đến 3 họ nhà Nguyễn Trãi.\r\n\r\nĐến năm 1464, thời vua Lê Thánh Tông, Nguyễn Trãi được minh oan, người con còn sống sót duy nhất của ông là Nguyễn Anh Vũ được cất làm quan huyện, bản thân ông được trao tặng tước hiệu.', 'lechivien.jpg', 'Nhà Hát Thanh Niên, Số 4 Phạm Ngọc Thạch, Phường Bến Nghé, Quận 1, Thành Phố Hồ Chí Minh', '1', '2025-05-29', '19:30:00', 20000, 'Thượng Hạng', '2025-03-15', '2025-03-30'),
(65, 'Đêm Nhạc \"Đối thoại Trịnh Công Sơn - Tình yêu tìm thấy\"', '\"Đêm Nhạc Trịnh Công Sơn\" là một chương trình nghệ thuật đặc biệt nhằm tưởng niệm và tôn vinh cố nhạc sĩ Trịnh Công Sơn. Với chủ đề xuyên suốt là tình yêu, thân phận, và quê hương, chương trình là một hành trình cảm xúc đầy lắng đọng, đưa khán giả trở về với không gian âm nhạc sâu lắng, nơi mỗi ca từ đều như một lời tự sự thấm đẫm nhân sinh.\r\nSự kiện quy tụ nhiều nghệ sĩ tên tuổi gắn bó với nhạc Trịnh như Hồng Nhung, Tùng Dương, Mỹ Linh, Đức Tuấn, Quang Dũng… cùng phần dàn dựng sân khấu tối giản mà tinh tế – đúng với tinh thần \"an nhiên\" của nhạc Trịnh. ', 'trinhcongson.jpg', 'Nhà hát lớn TP. Hồ Chí Minh', '1', '2025-04-30', '20:00:00', 20000, 'Thượng hạng', '2025-04-01', '2025-04-01'),
(67, 'Vietnam Fashion Week 2025', 'Với chủ đề #PureStyleShines - Bản sắc riêng tạo phong cách, Tuần lễ Thời trang Quốc tế Việt Nam Xuân Hè 2025 sẽ quy tụ 16 nhà thiết kế, thương hiệu thời trang danh tiếng trong nước và quốc tế. Trong đó, có nhà thiết kế Julien Fournié (thành viên chính thức của Hiệp hội Thời trang cao cấp Paris, Pháp từ năm 2017).\r\nĐáng chú ý, tuần thời trang sẽ lần đầu tiên mang công nghệ thực tế ảo lên thảm đỏ, cùng nhiều ứng dụng kết nối thời trang với công nghệ.', 'fashionweek.jpg', 'Nhà Thi Đấu Nguyễn Du, 116 Đ. Nguyễn Du, Phường Bến Thành, Quận 1, Thành Phố Hồ Chí Minh', '1', '2025-06-08', '19:00:00', 20000, 'Vàng', '2025-02-28', '2025-02-28'),
(69, 'Những Thành Phố Mơ Màng Summer 2025', 'Mùa lễ hội đã đến gần, và Những Thành Phố Mơ Màng rất vinh hạnh được mời cư dân lên chuyến bay để khám phá một thế giới âm nhạc mới mẻ. Hãy để những bộn bề lo toan và những nỗi lo lắng của năm qua lùi lại phía sau, và hòa mình vào không gian đầy niềm vui, sự hạnh phúc và âm nhạc. Cùng tận hưởng những khoảnh khắc tuyệt vời bên cạnh người thân yêu trong một mùa lễ hội ấm áp và tràn đầy cảm xúc nhé!', 'Nhungthanhphomomang.png', 'Sân Vận Động Phú Thọ, 2-4 Lê Đại Hành, Phường 15, Quận 11, TPHCM (ngoài trời)', '1', '2025-06-28', '16:00:00', 20000, 'Thượng hạng', '2025-05-01', '2025-05-01');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `id` int(11) NOT NULL,
  `firstname` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('m','f') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `designation` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_level` enum('0','1','2') NOT NULL,
  `profile_picture` varchar(100) NOT NULL,
  `date_created` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`id`, `firstname`, `lastname`, `gender`, `username`, `password`, `email`, `designation`, `address`, `access_level`, `profile_picture`, `date_created`) VALUES
(5, 'Admin', '', 'm', 'admin', 'D00F5D5217896FB7FD601412CB890830', 'admin@mail.com', '0', '12 Nguyễn Văn Bảo, phường 4, quận Gò Vấp, thành phố Hồ Chí Minh', '', 'user-icn-p-min.png', 'March 6, 2021, 5:15 pm'),
(7, 'Ron', 'Joseph', 'm', 'ronj', '5f4dcc3b5aa765d61d8327deb882cf99', 'josephr@mail.com', '1', '20 Hazelwood Avenue', '', 'gr3.png', 'March 6, 2021, 3:45 pm'),
(8, 'Pharell', 'Colin', 'm', 'pcolin', '1a1dc91c907325c69271ddf0c944bc72', 'pharell@mail.com', '1', '115 Test Street', '', 'gr4.png', 'April 13, 2022, 8:01 pm');

-- --------------------------------------------------------

--
-- Table structure for table `tblweddingbook`
--

CREATE TABLE `tblweddingbook` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bride` varchar(32) NOT NULL,
  `groom` varchar(32) NOT NULL,
  `wedding_type` int(11) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `wedding_date` date NOT NULL,
  `organizer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblweddingbook`
--

INSERT INTO `tblweddingbook` (`booking_id`, `user_id`, `bride`, `groom`, `wedding_type`, `user_email`, `wedding_date`, `organizer_id`) VALUES
(1, 1, 'Jane Doe', 'John Dee', 3, 'vanan@mail.com', '2025-05-07', 1),
(2, 2, 'Elizabeth Brown', 'Pedro Afonso', 4, 'mai@mail.com', '2025-05-07', 1),
(3, 3, '', '', 5, 'minhtuan@mail.com', '2025-03-30', 1),
(4, 4, '', '', 5, 'huutam@mail.com', '2025-03-31', 1),
(5, 5, '', '', 5, 'thaonhi@mail.com', '2025-04-30', 1),
(6, 6, '', '', 5, 'quochung@mail.com', '2025-03-15', 1),
(7, 7, '', '', 5, 'ducmanh@mail.com', '2025-04-27', 1),
(8, 8, '', '', 5, 'vanlong@mail.com', '2025-04-19', 1),
(9, 9, '', '', 5, 'anhthu@mail.com', '2025-03-08', 1),
(10, 10, '', '', 5, 'khanhlinh@mail.com', '2025-04-29', 1),
(11, 11, '', '', 5, 'hongson@mail.com', '2025-05-07', 1),
(12, 12, '', '', 5, 'huudat@mail.com', '2025-03-22', 1),
(13, 13, '', '', 5, 'tantrung@mail.com', '2025-05-01', 1),
(14, 14, '', '', 5, 'giabao@mail.com', '2025-04-09', 1),
(15, 15, '', '', 5, 'thuyduong@mail.com', '2025-03-15', 1),
(16, 16, '', '', 5, 'thaovy@mail.com', '2025-02-28', 1),
(17, 17, '', '', 5, 'giahan@mail.com', '2025-04-30', 1),
(18, 18, 'Nora Westley', 'David Wells', 5, 'minhtrang@mail.com', '2025-04-01', 1),
(19, 19, '', '', 5, 'anhdung@mail.com', '2025-04-28', 1),
(20, 20, '', '', 5, 'quocvinh@mail.com', '2025-05-07', 1),
(21, 21, '', '', 5, 'asdasdasdsad@gmail.com', '2025-03-30', 0),
(22, 22, '', '', 5, 'kimngan@mail.com', '2025-03-30', 1),
(23, 23, '', '', 5, 'thanhtu@mail.com', '2025-05-04', 1),
(24, 24, '', '', 5, 'nhuquynh@mail.com', '2025-04-01', 1),
(25, 25, 'Test Two', 'Test Account', 5, 'thaovy@mail.com', '2025-03-31', 1),
(26, 26, '', '', 5, 'vanlam@mail.com', '2025-03-30', 1),
(30, 30, 'Stella', 'Andrew Copeland', 4, 'minhphuc@mail.com', '2025-04-05', 1),
(31, 31, 'Eliza Williams', 'Aaron Turner', 4, 'ductoan@mail.com', '2025-03-15', 1),
(32, 32, 'Christine Walmer', 'Bruce Wright', 5, 'haiyen@mail.com', '2025-04-15', 1),
(33, 33, 'Test', 'Test', 1, 'ngoclan@mail.co', '2025-03-27', 1),
(34, 35, 'Ellen Moore', 'Steven Grant', 5, 'minhkhoi@mail.com', '2025-03-30', 1),
(35, 36, '', '', 5, 'ngocbinh1192810@gmail.com', '2025-05-27', 0),
(36, 39, '', '', 5, 'hongnhung@gmail.com', '2025-05-01', 1),
(38, 42, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 1),
(39, 43, '', '', 5, 'mannhi@gmail.com', '0000-00-00', 0),
(40, 44, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(41, 45, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(42, 46, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(43, 47, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(44, 48, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(45, 49, '', '', 5, 'mannhi@gmail.com', '2025-05-20', 0),
(46, 51, '', '', 0, 'ngocbinh110902@gmail.com', '2025-05-20', 0),
(47, 53, '', '', 0, 'huukhangd71@gmail.com', '2025-05-22', 0),
(48, 54, '', '', 0, 'huukhangd71@gmail.com', '2025-05-22', 0),
(49, 56, '', '', 0, 'giakhanhtran91@gmail.com', '2025-05-23', 0),
(50, 57, '', '', 5, 'mannhi@gmail.com', '2025-05-24', 0),
(51, 58, '', '', 0, 'mannhi@gmail.com', '2025-06-01', 0),
(52, 59, '', '', 0, 'mannhi@gmail.com', '2025-05-20', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblweddingcategories`
--

CREATE TABLE `tblweddingcategories` (
  `id` int(11) NOT NULL,
  `wedding_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `preview_image` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblweddingcategories`
--

INSERT INTO `tblweddingcategories` (`id`, `wedding_type`, `price`, `preview_image`) VALUES
(1, 'Cơ bản', 16500.00, 'coban.jpg'),
(2, 'Vàng', 20000.00, 'vang.jpg'),
(3, 'Kim Cương', 24000.00, 'kimcuong.jpg'),
(4, 'Cao cấp', 39500.00, 'caocap.jpg'),
(5, 'Thượng Hạng', 52000.00, 'thuonghang.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_features`
--

CREATE TABLE `tbl_features` (
  `feature_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `description` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_features`
--

INSERT INTO `tbl_features` (`feature_id`, `category_id`, `title`, `description`) VALUES
(2, 2, 'Trang điểm & làm tóc', 'Trang điểm & làm tóc theo phong cách riêng.'),
(3, 2, 'Nhiếp ảnh gia chuyên nghiệp', 'Chụp ảnh chuyên nghiệp (10–15 ảnh chỉnh sửa)'),
(4, 5, 'Trang điểm & làm tóc', 'Trang điểm & làm tóc không giới hạn + đội hỗ trợ riêng.'),
(7, 5, 'Tiệc nhẹ / Phục vụ ẩm thực', 'Thực đơn ăn uống sang trọng, khai vị theo yêu cầu riêng'),
(8, 1, 'Trang điểm & làm tóc', 'Trang điểm và làm tóc cơ bản theo phong cách đã chọn.'),
(9, 5, 'Bánh sự kiện', 'Bánh sự kiện được thiết kế nghệ thuật độc quyền'),
(10, 1, 'Đồ ăn nhẹ', 'salad phô mai, trái cây hoặc các loại đồ uống như trà, cà phê, nước trái cây'),
(11, 1, 'Dịch vụ âm nhạc DJ', 'Âm thanh cơ bản, danh sách phát có sẵn'),
(12, 5, 'Quầy bar / Đồ uống', 'Quầy bar pha chế cocktail theo chủ đề. Đồ uống được đặt theo yêu cầu riêng'),
(13, 5, 'Khai tiệc với rượu / Nước trái cây', 'Champagne & Cider toast với pháo giấy/hoa giấy'),
(15, 4, 'Tiệc nhẹ / Phục vụ ẩm thực', 'Thực đơn theo phong cách riêng hoặc món Âu/Á tùy chọn'),
(16, 4, 'Trang điểm & làm tóc', 'Trang điểm & làm tóc không giới hạn lần chỉnh sửa.'),
(17, 5, 'Thiệp mời và phụ kiện trang trí', 'Thiết kế thiệp mời thủ công hoặc in cao cấp'),
(18, 5, 'MC điều phối chương trình và âm nhạc DJ', 'MC chuyên nghiệp và DJ quốc tế biểu diễn trực tiếp'),
(19, 4, 'Bánh sự kiện', 'Bánh tiệc nhiều tầng tùy chỉnh'),
(20, 5, 'Ghế phủ áo', 'Ghế cao cấp theo phong cách riêng'),
(21, 4, 'Nhiếp ảnh gia chuyên nghiệp', 'Chụp ảnh và quay phim đầy đủ sự kiện'),
(22, 4, 'Quầy bar / Đồ uống', 'Rượu, bia'),
(23, 4, 'Trang trí khu vực đón khách / sân khấu', 'Trang trí theo yêu cầu / theo chủ đề'),
(24, 3, 'Trang điêm & làm tóc', 'Trang điểm & làm tóc chuyên nghiệp.'),
(25, 3, 'Tiệc nhẹ / Phục vụ ẩm thực', 'Thực đơn đa dạng với khai vị và món chính phong phú.'),
(26, 3, 'Thiệp mời và phụ kiện trang trí', 'Thiệp mời in hoặc kỹ thuật số'),
(27, 3, 'MC điều phối chương trình và âm nhạc DJ', 'none'),
(28, 2, 'Đồ ăn nhẹ', 'salad phô mai, trái cây hoặc các loại đồ uống như trà, cà phê, nước trái cây'),
(29, 2, 'Trang trí không gian sự kiện', 'Trang trí đẹp mắt với hoa tươi và ánh sáng cơ bản.'),
(30, 3, 'Bánh sự kiện', 'Bánh tiệc theo thiết kế riêng.'),
(31, 4, 'MC điều phối chương trình và âm nhạc DJ', 'DJ + MC chuyên nghiệp'),
(32, 4, 'Trang trí bàn tiệc', 'Trang trí theo chủ đề'),
(33, 5, 'Trang trí bàn tiệc', 'Decor cao cấp theo concept riêng'),
(34, 5, 'Nhiếp ảnh gia chụp ảnh tại chỗ', 'Chụp 360 độ, full ekip chụp ảnh, quay phim'),
(35, 5, 'Hiệu ứng pháo sáng', 'tạo điểm nhấn sân khấu'),
(36, 5, 'Hệ thống ánh sáng đặc biệt', 'tạo điểm nhấn sân khấu');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_liquidation`
--

CREATE TABLE `tbl_liquidation` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `payment` decimal(10,2) NOT NULL,
  `cash` decimal(10,2) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `date_issue` varchar(100) NOT NULL,
  `date_modified` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_liquidation`
--

INSERT INTO `tbl_liquidation` (`id`, `booking_id`, `user_id`, `event_id`, `payment`, `cash`, `credit`, `date_issue`, `date_modified`) VALUES
(1, 1, 1, 34, 10000.00, 10000.00, 0.00, 'March 10, 2018, 5:16 pm', 'March 9, 2018, 1:46 pm'),
(2, 1, 1, 30, 2022.00, 2022.00, 0.00, 'March 11, 2018, 1:16 pm', ''),
(3, 1, 1, 33, 4500.00, 2500.00, 20000.00, 'March 12, 2018, 8:16 am', ''),
(4, 1, 1, 8, 2000.00, 1000.00, 1000.00, 'June 10, 2018, 5:16 pm', ''),
(5, 2, 2, 8, 2000.00, 1000.00, 1000.00, 'June 10, 2018, 5:16 pm', ''),
(6, 30, 30, 5, 2500.00, 2500.00, 0.00, 'April 13, 2022, 2:04 am', ''),
(7, 30, 30, 6, 3950.00, 3950.00, 0.00, 'April 13, 2022, 2:21 am', ''),
(8, 25, 25, 1, 1660.00, 1660.00, 0.00, 'April 13, 2022, 2:23 am', ''),
(9, 30, 30, 11, 1500.00, 0.00, 1500.00, 'April 13, 2022, 6:55 pm', ''),
(10, 30, 30, 11, 1500.00, 1500.00, 0.00, 'April 13, 2022, 6:55 pm', ''),
(11, 34, 35, 5, 3500.00, 3500.00, 0.00, 'April 13, 2022, 8:42 pm', ''),
(12, 34, 35, 11, 1100.00, 1100.00, 0.00, 'April 13, 2022, 8:43 pm', ''),
(13, 34, 35, 10, 3000.00, 3000.00, 0.00, 'April 13, 2022, 8:43 pm', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblaccounts`
--
ALTER TABLE `tblaccounts`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tblaccounts_detail`
--
ALTER TABLE `tblaccounts_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblgallery`
--
ALTER TABLE `tblgallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblguest`
--
ALTER TABLE `tblguest`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblorganizer`
--
ALTER TABLE `tblorganizer`
  ADD PRIMARY KEY (`organizer_id`);

--
-- Indexes for table `tblpostwedding`
--
ALTER TABLE `tblpostwedding`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblweddingbook`
--
ALTER TABLE `tblweddingbook`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tblweddingcategories`
--
ALTER TABLE `tblweddingcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_features`
--
ALTER TABLE `tbl_features`
  ADD PRIMARY KEY (`feature_id`);

--
-- Indexes for table `tbl_liquidation`
--
ALTER TABLE `tbl_liquidation`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `calendar`
--
ALTER TABLE `calendar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tblaccounts_detail`
--
ALTER TABLE `tblaccounts_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `tblgallery`
--
ALTER TABLE `tblgallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tblguest`
--
ALTER TABLE `tblguest`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblorganizer`
--
ALTER TABLE `tblorganizer`
  MODIFY `organizer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblpostwedding`
--
ALTER TABLE `tblpostwedding`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblweddingbook`
--
ALTER TABLE `tblweddingbook`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `tblweddingcategories`
--
ALTER TABLE `tblweddingcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_features`
--
ALTER TABLE `tbl_features`
  MODIFY `feature_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tbl_liquidation`
--
ALTER TABLE `tbl_liquidation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblweddingbook`
--
ALTER TABLE `tblweddingbook`
  ADD CONSTRAINT `tblweddingbook_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tblaccounts` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
