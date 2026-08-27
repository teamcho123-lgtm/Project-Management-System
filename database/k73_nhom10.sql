-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 15, 2025 at 09:03 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `k73_nhom10`
--

-- --------------------------------------------------------

--
-- Table structure for table `lich_su`
--

CREATE TABLE `lich_su` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `hanh_dong` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `ngay_gio` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lich_su`
--

INSERT INTO `lich_su` (`id`, `username`, `hanh_dong`, `ngay_gio`) VALUES
(1, 'admin', 'Đăng nhập thành công', '2025-12-12 03:57:33'),
(2, 'admin', 'Đăng xuất', '2025-12-12 04:02:49'),
(3, 'admin', 'Đăng nhập thành công', '2025-12-12 04:02:53'),
(4, 'admin', 'Đăng xuất', '2025-12-12 04:03:42'),
(5, 'admin', 'Đăng nhập thành công', '2025-12-12 04:03:46'),
(6, 'admin', 'Đăng xuất', '2025-12-12 04:17:15'),
(7, 'admin', 'Đăng nhập thành công', '2025-12-12 04:17:19'),
(8, 'admin', 'Đăng xuất', '2025-12-12 04:17:25'),
(9, 'user1', 'Đăng nhập thành công', '2025-12-12 04:17:28'),
(10, 'user1', 'Đăng xuất', '2025-12-12 04:17:34'),
(11, 'user1', 'Đăng nhập thành công', '2025-12-12 04:17:40'),
(12, 'user1', 'Đăng xuất', '2025-12-12 04:17:45'),
(13, 'admin', 'Đăng nhập thành công', '2025-12-13 04:25:18'),
(14, 'admin', 'Đăng xuất', '2025-12-13 04:31:18'),
(15, 'admin', 'Đăng nhập thành công', '2025-12-13 04:31:24'),
(16, 'admin', 'Đăng xuất', '2025-12-13 04:33:53'),
(17, 'user1', 'Đăng nhập thành công', '2025-12-13 04:33:57'),
(18, 'user1', 'Đăng xuất', '2025-12-13 04:37:23'),
(19, 'admin', 'Đăng nhập thành công', '2025-12-13 04:37:28'),
(20, 'admin', 'Đăng xuất', '2025-12-13 04:41:53'),
(21, 'Nguyen', 'Đăng nhập thành công', '2025-12-13 04:42:00'),
(22, 'Nguyen', 'Đăng xuất', '2025-12-13 04:42:09'),
(23, 'admin', 'Đăng nhập thành công', '2025-12-13 04:42:12'),
(24, 'admin', 'Đăng xuất', '2025-12-13 04:42:40'),
(25, 'Nguyen', 'Đăng nhập thành công', '2025-12-13 04:42:44'),
(26, 'Nguyen', 'Đăng xuất', '2025-12-13 04:44:31'),
(27, 'user1', 'Đăng nhập thành công', '2025-12-13 04:44:39'),
(28, 'user1', 'Đăng xuất', '2025-12-13 04:47:35'),
(29, 'admin', 'Đăng nhập thành công', '2025-12-13 04:47:38'),
(30, 'admin', 'Đăng xuất', '2025-12-13 04:58:57'),
(31, 'admin', 'Đăng nhập thành công', '2025-12-13 14:44:18'),
(32, 'admin', 'Đăng xuất', '2025-12-13 16:52:18'),
(33, 'admin', 'Đăng nhập thành công', '2025-12-13 16:54:39'),
(34, 'admin', 'Đăng xuất', '2025-12-14 05:53:24'),
(35, 'admin', 'Đăng nhập thành công', '2025-12-14 05:53:35'),
(36, 'admin', 'Đăng nhập thành công', '2025-12-14 05:53:56'),
(37, 'admin', 'Đăng xuất', '2025-12-14 06:01:14'),
(38, 'moderator1', 'Đăng nhập thành công', '2025-12-14 06:01:24'),
(39, 'moderator1', 'Đăng xuất', '2025-12-14 06:01:37'),
(40, 'moderator2', 'Đăng nhập thành công', '2025-12-14 06:01:42'),
(41, 'moderator2', 'Đăng xuất', '2025-12-14 06:09:31'),
(42, 'admin1', 'Đăng nhập thành công', '2025-12-14 06:09:40'),
(43, 'admin1', 'Đăng xuất', '2025-12-14 06:32:47'),
(44, 'admin1', 'Đăng nhập thành công', '2025-12-14 06:32:51'),
(45, 'Len', 'Đăng nhập thành công', '2025-12-14 15:03:34'),
(46, 'Len', 'Đăng xuất', '2025-12-14 15:34:44'),
(47, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:24:38'),
(48, 'admin1', 'Đăng xuất', '2025-12-15 15:42:12'),
(49, 'user1', 'Đăng nhập thành công', '2025-12-15 15:42:19'),
(50, 'user1', 'Đăng xuất', '2025-12-15 15:42:29'),
(51, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:42:34'),
(52, 'admin1', 'Đăng xuất', '2025-12-15 15:48:29'),
(53, 'moderator1', 'Đăng nhập thành công', '2025-12-15 15:48:31'),
(54, 'moderator1', 'Đăng xuất', '2025-12-15 15:49:31'),
(55, 'user1', 'Đăng nhập thành công', '2025-12-15 15:49:37'),
(56, 'user1', 'Đăng xuất', '2025-12-15 15:51:02'),
(57, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:51:43'),
(58, 'moderator1', 'Đăng nhập thành công', '2025-12-15 15:51:53'),
(59, 'moderator1', 'Đăng xuất', '2025-12-15 15:53:21'),
(60, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:53:41'),
(61, 'admin1', 'Đăng xuất', '2025-12-15 15:54:29'),
(62, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:55:30'),
(63, 'admin1', 'Đăng xuất', '2025-12-15 15:55:39'),
(64, 'moderator3', 'Đăng nhập thành công', '2025-12-15 15:56:03'),
(65, 'moderator3', 'Đăng xuất', '2025-12-15 15:56:08'),
(66, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:56:13'),
(67, 'admin1', 'Đăng xuất', '2025-12-15 15:56:37'),
(68, 'moderator3', 'Đăng nhập thành công', '2025-12-15 15:56:40'),
(69, 'moderator3', 'Đăng xuất', '2025-12-15 15:57:23'),
(70, 'moderator2', 'Đăng nhập thành công', '2025-12-15 15:57:28'),
(71, 'moderator2', 'Đăng xuất', '2025-12-15 15:58:07'),
(72, 'admin1', 'Đăng nhập thành công', '2025-12-15 15:58:15'),
(73, 'admin1', 'Đăng xuất', '2025-12-15 15:58:46'),
(74, 'user1', 'Đăng nhập thành công', '2025-12-15 15:58:57'),
(75, 'user1', 'Đăng xuất', '2025-12-15 16:00:15'),
(76, 'viewer1', 'Đăng nhập thành công', '2025-12-15 16:00:25'),
(77, 'viewer1', 'Đăng xuất', '2025-12-15 16:00:36'),
(78, 'admin1', 'Đăng nhập thành công', '2025-12-15 16:00:40'),
(79, 'admin1', 'Đăng xuất', '2025-12-15 16:01:30'),
(80, 'viewer1', 'Đăng nhập thành công', '2025-12-15 16:01:38'),
(81, 'viewer1', 'Đăng xuất', '2025-12-15 16:01:48');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `status` enum('Đang chạy','Chờ duyệt','Hoàn thành','Hết hạn') COLLATE utf8mb4_general_ci NOT NULL,
  `progress` int DEFAULT '0',
  `owner_id` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `description`, `status`, `progress`, `owner_id`, `start_date`, `end_date`, `created_at`) VALUES
(1, 'Thiết kế Website E-commerce', 'Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.Xây dựng giao diện UI/UX và Frontend.', 'Đang chạy', 3, 1, '2025-01-01', '2026-01-17', '2025-12-08 14:00:01'),
(2, 'Chiến dịch Marketing Mùa hè', 'Content, quảng cáo FB & Google.', 'Đang chạy', 2, 1, '2025-02-15', '2026-02-01', '2025-12-08 14:00:01'),
(3, 'Phát triển Mobile App', 'Ứng dụng nội bộ, Flutter.', 'Đang chạy', 4, 1, '2025-04-01', '2026-01-10', '2025-12-08 14:00:01'),
(4, 'Hệ thống Quản lý Kho', 'Quản lý nhập/xuất kho.', 'Hết hạn', 1, 1, '2025-05-10', '2025-07-20', '2025-12-08 14:00:01'),
(6, 'Phân quyền ghi chú', 'Thiết kế hệ thống phân quyền đa cấp cho ghi chú: owner, editor, viewer.', 'Hết hạn', 0, 2, '2025-02-05', '2025-04-15', '2025-12-08 19:48:55'),
(7, 'Thông báo & Chat theo dự án', 'Tích hợp thông báo realtime và chat nội bộ theo từng dự án.', 'Hết hạn', 1, 1, '2025-03-01', '2025-06-01', '2025-12-08 19:48:55'),
(8, 'Moderator là người gì?', 'Là người giữ trật tự, quản lý nội dung', 'Đang chạy', 3, 9, '2025-12-14', '2026-01-04', '2025-12-14 08:13:44'),
(9, 'Dự án tạo MiniBlog', 'MiniBlog là một website blog đơn giản, cho phép người dùng đăng ký tài khoản, đăng nhập, tạo và quản lý bài viết, phân loại bài viết theo danh mục và tương tác thông qua bình luận.', 'Đang chạy', 7, 1, '2025-12-15', '2025-12-21', '2025-12-15 08:44:19');

-- --------------------------------------------------------

--
-- Table structure for table `project_members`
--

CREATE TABLE `project_members` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `user_id` int NOT NULL,
  `role` enum('owner','moderator','contributor','observer') COLLATE utf8mb4_general_ci DEFAULT 'contributor',
  `joined_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_members`
--

INSERT INTO `project_members` (`id`, `project_id`, `user_id`, `role`, `joined_at`) VALUES
(1, 1, 1, 'owner', '2025-12-10 03:24:37'),
(2, 1, 2, 'contributor', '2025-12-10 03:24:37'),
(3, 7, 3, 'observer', '2025-12-10 03:24:37'),
(4, 2, 1, 'owner', '2025-12-10 03:24:37'),
(5, 2, 2, 'contributor', '2025-12-10 03:24:37'),
(6, 3, 1, 'owner', '2025-12-10 03:24:37'),
(7, 3, 2, 'contributor', '2025-12-10 03:24:37'),
(8, 3, 3, 'observer', '2025-12-10 03:24:37'),
(9, 1, 3, 'moderator', '2025-12-10 23:11:39'),
(12, 4, 1, 'owner', '2025-12-11 03:53:20'),
(13, 3, 4, 'moderator', '2025-12-13 23:14:45'),
(14, 8, 9, 'contributor', '2025-12-14 08:13:44'),
(15, 8, 1, 'contributor', '2025-12-14 08:13:44'),
(16, 8, 7, 'contributor', '2025-12-14 08:13:44'),
(17, 9, 1, 'contributor', '2025-12-15 08:44:19'),
(18, 9, 5, 'contributor', '2025-12-15 08:44:19'),
(19, 9, 8, 'contributor', '2025-12-15 08:44:19'),
(20, 9, 3, 'moderator', '2025-12-15 08:47:54'),
(21, 9, 4, 'moderator', '2025-12-15 08:54:19'),
(22, 9, 10, 'moderator', '2025-12-15 08:56:24'),
(23, 9, 7, 'observer', '2025-12-15 09:00:53');

-- --------------------------------------------------------

--
-- Table structure for table `project_tasks`
--

CREATE TABLE `project_tasks` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `assign_to` int DEFAULT NULL,
  `doing_by` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `done_by` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('todo','doing','done','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_tasks`
--

INSERT INTO `project_tasks` (`id`, `project_id`, `title`, `description`, `assign_to`, `doing_by`, `done_by`, `status`, `created_at`) VALUES
(1, 1, 'Discovery (Khám phá)', '1.1. Thu thập yêu cầu dự án — M (Deliverable: tài liệu yêu cầu). 1.2. Xác định user personas & user journeys — M (Deliverable: 2–4 personas + flows). 1.3. Nghiên cứu đối thủ & tham khảo UI/UX — S (Deliverable: moodboard).', 1, 'admin', NULL, 'doing', '2025-12-10 01:51:08'),
(2, 1, 'Thiết kế Website E-commerce – Task', 'Task thuộc dự án xây dựng giao diện UI/UX và Frontend cho trang E-commerce.', 2, NULL, NULL, 'rejected', '2025-12-10 01:51:08'),
(3, 1, 'Thiết kế Website E-commerce – Task', 'Task thuộc dự án xây dựng giao diện UI/UX và Frontend cho trang E-commerce.', 3, NULL, 'admin', 'done', '2025-12-10 01:51:08'),
(4, 2, 'Phân tích đối thủ cạnh tranh', 'Theo dõi các chiến dịch mùa hè của đối thủ, so sánh ưu/nhược điểm và rút ra insight.', 1, NULL, NULL, 'todo', '2025-12-10 01:52:16'),
(5, 2, 'Xây dựng thông điệp chính (Key Message)', 'Tạo khẩu hiệu chiến dịch, nội dung định hướng thống nhất trên mọi nền tảng.', 2, NULL, NULL, 'todo', '2025-12-10 01:52:16'),
(6, 2, 'Dự án vui chơi ngày hè – Task', 'Content, quảng cáo Facebook và Google cho chương trình mùa hè.', 3, NULL, NULL, 'todo', '2025-12-10 01:52:16'),
(7, 3, 'Phát triển Mobile App – Task', 'Ứng dụng nội bộ xây dựng bằng Flutter.', 1, NULL, NULL, 'todo', '2025-12-10 01:52:24'),
(8, 3, 'Phát triển Mobile App – Task', 'Ứng dụng nội bộ xây dựng bằng Flutter.', 2, NULL, NULL, 'todo', '2025-12-10 01:52:24'),
(9, 3, 'Phát triển Mobile App – Task', 'Ứng dụng nội bộ xây dựng bằng Flutter.', 3, NULL, NULL, 'todo', '2025-12-10 01:52:24'),
(10, 4, 'Hệ thống Quản lý Kho – Task', 'Quản lý nhập kho, xuất kho, tồn kho và phân quyền kiểm soát.', 2, NULL, NULL, 'todo', '2025-12-10 01:52:33'),
(11, 4, 'Hệ thống Quản lý Kho – Task', 'Quản lý nhập kho, xuất kho, tồn kho và phân quyền kiểm soát.', 3, NULL, NULL, 'todo', '2025-12-10 01:52:33'),
(12, 4, 'Hệ thống Quản lý Kho – Task', 'Quản lý nhập kho, xuất kho, tồn kho và phân quyền kiểm soát.', 1, NULL, NULL, 'todo', '2025-12-10 01:52:33'),
(15, 1, 'UX / UI Design', '2.1. Wireframes trang chính (home, product, cart, checkout, profile) — M (low-fi). 2.2. Prototype tương tác (clickable) cho user flow chính — M. 2.3. Thiết kế UI system (font, colors, buttons, inputs, badges) — M (Design system).', 1, NULL, NULL, 'todo', '2025-12-11 02:04:02'),
(16, 1, '3. Frontend (UI implementation)', '3.1. Thiết lập repo frontend + cấu trúc (React/Vue/Vanilla) — S. 3.2. Cài đặt build system, lint, prettier, CI checks — S. 3.3. Xây component: Header (nav, search, cart) — S.', 1, NULL, NULL, 'todo', '2025-12-11 02:04:23'),
(17, 1, 'Integrations', 'Payment gateway setup and webhook handling — L.', 1, 'admin', NULL, 'doing', '2025-12-11 07:58:01'),
(18, 2, 'Lên kế hoạch quảng cáo Facebook', 'Xây dựng target, ngân sách, A/B test hình ảnh – nội dung. status: todo', 1, NULL, NULL, 'todo', '2025-12-11 17:26:00'),
(19, 8, '123', '123', 9, NULL, NULL, 'todo', '2025-12-14 08:14:15'),
(20, 9, 'Giai đoạn 1: Phân tích & thiết kế', 'Phân tích yêu cầu hệ thống  Xác định các chức năng chính  Thiết kế sơ đồ CSDL (ERD)  Thiết kế luồng nghiệp vụ (Use Case)  Lên cấu trúc thư mục dự án', 1, 'moderator1', NULL, 'doing', '2025-12-15 08:45:29'),
(21, 9, 'Giai đoạn 2: Thiết kế Cơ sở dữ liệu', 'Tạo bảng users  Tạo bảng categories  Tạo bảng posts  Tạo bảng comments  Xác định khóa chính – khóa ngoại  Viết migration Laravel', 1, 'moderator3', NULL, 'doing', '2025-12-15 08:45:39'),
(22, 9, 'Giai đoạn 3: Xây dựng Backend (Laravel)', 'Xác thực & phân quyền | Quản lý danh mục (Category)', 1, NULL, NULL, 'todo', '2025-12-15 08:46:07'),
(23, 9, 'Giai đoạn 4: Xây dựng Frontend', 'Giao diện người dùng | Giao diện quản trị (Admin)', 3, NULL, 'moderator2', 'done', '2025-12-15 08:49:00'),
(24, 9, 'Giai đoạn 5: Tối ưu & nâng cao (tuỳ chọn – cộng điểm)', 'Cache danh sách bài viết bằng Redis | Tìm kiếm bài viết | Lọc bài viết theo danh mục', 3, 'moderator3', NULL, 'doing', '2025-12-15 08:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `task_comments`
--

CREATE TABLE `task_comments` (
  `id` int NOT NULL,
  `task_id` int NOT NULL,
  `user_id` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_comments`
--

INSERT INTO `task_comments` (`id`, `task_id`, `user_id`, `content`, `created_at`) VALUES
(1, 1, 2, 'Phần phân tích yêu cầu đã hoàn tất, bạn kiểm tra lại nhé.', '2025-12-10 14:50:14'),
(2, 1, 3, 'Mình đã update tài liệu vào drive rồi.', '2025-12-10 14:50:14'),
(3, 1, 1, 'OK mình đã xem qua, ổn rồi.', '2025-12-10 14:50:14'),
(4, 2, 1, 'API login đã viết xong nhưng chưa test.', '2025-12-10 14:50:14'),
(5, 2, 2, 'Để mình test phần login chiều nay.', '2025-12-10 14:50:14'),
(6, 3, 4, 'UI dashboard mình đã làm xong 80%.', '2025-12-10 14:50:14'),
(7, 3, 2, 'Nhớ thêm dark mode nhé.', '2025-12-10 14:50:14'),
(8, 4, 3, 'Database có vẻ thiếu index, để tối mình thêm.', '2025-12-10 14:50:14'),
(9, 4, 1, 'Oke nhớ push code lên Git.', '2025-12-10 14:50:14'),
(18, 4, 1, 'qe', '2025-12-11 14:23:34'),
(23, 20, 5, 'Tôi nghĩ cái này hơi khó đúng không', '2025-12-15 15:50:25'),
(24, 21, 5, 'Cái này đc admin1 thêm à', '2025-12-15 15:50:45'),
(25, 20, 3, 'Tôi nghĩ là cần thêm người làm dự án này dự án này  quá nhiều việc', '2025-12-15 15:52:39'),
(26, 20, 3, 'Thế tôi sẽ nhân task này', '2025-12-15 15:53:10'),
(27, 20, 1, 'Ok đcc thôi moderator1', '2025-12-15 15:54:02'),
(28, 21, 10, 'Tôi sẽ nhận cái này', '2025-12-15 15:56:53'),
(29, 24, 10, 'Tôi sẽ nhận cái này', '2025-12-15 15:57:14'),
(30, 23, 4, 'TÔi đã hoàng thành việc này', '2025-12-15 15:57:55'),
(31, 22, 1, 'Không ai nhận việc ở đây à', '2025-12-15 15:58:29'),
(32, 22, 5, 'tôi thấy mình có khả năng admin có thể cấp quyền', '2025-12-15 15:59:45'),
(33, 22, 5, 'cho tôi để tôi thực hiện công việc đc khhoong', '2025-12-15 16:00:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('owner','moderator','contributor','observer') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin1', 'admin1', 'teamcho@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'owner', '2025-12-06 18:12:26'),
(2, 'admin2', 'admin2', 'admin2@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'owner', '2025-12-07 03:30:11'),
(3, 'moderator1', 'moderator1', 'moderator1@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'moderator', '2025-12-07 16:45:27'),
(4, 'moderator2', 'moderator2', 'moderator2@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'moderator', '2025-12-10 04:38:51'),
(5, 'user1', 'user1', 'user1@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'contributor', '2025-12-10 22:00:45'),
(6, 'user2', 'user2', 'user2@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'contributor', '2025-12-10 22:00:45'),
(7, 'viewer1', 'viewer1', 'viewer1@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'observer', '2025-12-13 22:57:36'),
(8, 'viewer2', 'viewer2', 'viewer2@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'observer', '2025-12-13 22:57:36'),
(9, 'Len', 'Len', 'Len@gmail.com', '4297f44b13955235245b2497399d7a93', 'owner', '2025-12-14 08:03:29'),
(10, 'Moderator', 'moderator3', 'moderator3@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 'moderator', '2025-12-15 08:56:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lich_su`
--
ALTER TABLE `lich_su`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_owner` (`owner_id`);

--
-- Indexes for table `project_members`
--
ALTER TABLE `project_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_project_user` (`project_id`,`user_id`),
  ADD KEY `fk_pm_user` (`user_id`);

--
-- Indexes for table `project_tasks`
--
ALTER TABLE `project_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assign_to` (`assign_to`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lich_su`
--
ALTER TABLE `lich_su`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `project_members`
--
ALTER TABLE `project_members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `project_tasks`
--
ALTER TABLE `project_tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `task_comments`
--
ALTER TABLE `task_comments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `project_members`
--
ALTER TABLE `project_members`
  ADD CONSTRAINT `fk_pm_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_tasks`
--
ALTER TABLE `project_tasks`
  ADD CONSTRAINT `project_tasks_ibfk_1` FOREIGN KEY (`assign_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `project_tasks_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD CONSTRAINT `task_comments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `project_tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
