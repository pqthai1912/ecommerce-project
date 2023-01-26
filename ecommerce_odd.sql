-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 25, 2023 lúc 10:35 AM
-- Phiên bản máy phục vụ: 10.4.24-MariaDB
-- Phiên bản PHP: 8.0.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ecommerce`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `value`, `status`, `created_at`, `updated_at`) VALUES
(2, 'color', '#ea2027', 1, '2022-12-18 02:27:02', '2023-01-24 13:32:23'),
(4, 'dimension', '35', 1, '2022-12-18 03:59:51', '2023-01-24 13:38:29'),
(5, 'dimension', '10cm', 1, '2022-12-18 04:03:44', '2023-01-25 07:34:51'),
(6, 'size', 'S', 1, '2022-12-18 04:31:52', '2023-01-24 13:35:17'),
(7, 'memory', '1 GB', 1, '2022-12-18 05:07:15', '2023-01-24 13:33:05'),
(9, 'volume', '500ml', 1, '2022-12-18 05:22:48', '2023-01-24 13:40:38'),
(10, 'volume', '1L', 1, '2022-12-19 01:37:29', '2023-01-24 13:40:34'),
(11, 'color', '#ef5777', 1, '2022-12-31 22:44:37', '2023-01-24 13:31:54'),
(12, 'color', '#fa8231', 1, '2023-01-24 13:27:49', '2023-01-24 13:27:49'),
(13, 'color', '#fed330', 1, '2023-01-24 13:28:06', '2023-01-24 13:28:06'),
(14, 'color', '#20bf6b', 1, '2023-01-24 13:28:30', '2023-01-24 13:28:30'),
(15, 'color', '#0fb9b1', 1, '2023-01-24 13:28:40', '2023-01-24 13:28:40'),
(16, 'color', '#2d98da', 1, '2023-01-24 13:28:47', '2023-01-24 13:28:47'),
(17, 'color', '#8854d0', 1, '2023-01-24 13:29:10', '2023-01-24 13:29:10'),
(18, 'color', '#000000', 1, '2023-01-24 13:29:30', '2023-01-24 13:29:30'),
(19, 'color', '#a5b1c2', 1, '2023-01-24 13:29:40', '2023-01-24 13:29:40'),
(20, 'color', '#ededed', 1, '2023-01-24 13:29:47', '2023-01-24 13:29:47'),
(22, 'memory', '2 GB', 1, '2023-01-24 13:33:50', '2023-01-24 13:33:50'),
(23, 'memory', '4 GB', 1, '2023-01-24 13:33:54', '2023-01-24 13:33:54'),
(24, 'memory', '8 GB', 1, '2023-01-24 13:33:58', '2023-01-24 13:33:58'),
(25, 'memory', '16 GB', 1, '2023-01-24 13:34:01', '2023-01-24 13:34:01'),
(26, 'memory', '32 GB', 1, '2023-01-24 13:34:05', '2023-01-24 13:34:05'),
(27, 'memory', '64 GB', 1, '2023-01-24 13:34:10', '2023-01-24 13:34:10'),
(28, 'memory', '128 GB', 1, '2023-01-24 13:34:15', '2023-01-24 13:34:15'),
(29, 'memory', '256 GB', 1, '2023-01-24 13:34:20', '2023-01-24 13:34:20'),
(30, 'memory', '512 GB', 1, '2023-01-24 13:34:24', '2023-01-24 13:34:24'),
(31, 'memory', '1 TB', 1, '2023-01-24 13:34:42', '2023-01-24 13:34:42'),
(32, 'size', 'M', 1, '2023-01-24 13:35:21', '2023-01-24 13:35:21'),
(33, 'size', 'L', 1, '2023-01-24 13:35:25', '2023-01-24 13:35:25'),
(34, 'size', 'XL', 1, '2023-01-24 13:35:29', '2023-01-24 13:36:11'),
(35, 'size', 'XXL', 1, '2023-01-24 13:35:33', '2023-01-24 13:36:16'),
(37, 'dimension', '15cm', 1, '2023-01-24 13:38:20', '2023-01-25 07:34:57'),
(38, 'dimension', '20cm', 1, '2023-01-24 13:38:43', '2023-01-25 07:35:03'),
(39, 'dimension', '30cm', 1, '2023-01-24 13:38:48', '2023-01-25 07:35:09'),
(40, 'dimension', '50cm', 1, '2023-01-24 13:38:51', '2023-01-25 07:35:20'),
(41, 'dimension', '1m', 1, '2023-01-24 13:38:56', '2023-01-25 07:35:27'),
(42, 'dimension', '1.5m', 1, '2023-01-24 13:39:00', '2023-01-25 07:36:07'),
(43, 'dimension', '2m', 1, '2023-01-24 13:39:03', '2023-01-25 07:36:02'),
(44, 'dimension', '5m', 1, '2023-01-24 13:39:07', '2023-01-25 07:35:56'),
(45, 'dimension', '10m', 1, '2023-01-24 13:39:11', '2023-01-25 07:35:51'),
(46, 'volume', '1.5L', 1, '2023-01-24 13:40:43', '2023-01-24 13:40:43'),
(47, 'volume', '5L', 1, '2023-01-24 13:40:48', '2023-01-24 13:40:48'),
(48, 'volume', '10L', 1, '2023-01-24 13:40:52', '2023-01-24 13:40:52'),
(49, 'volume', '100g', 1, '2023-01-24 13:41:02', '2023-01-24 13:41:02'),
(50, 'volume', '200g', 1, '2023-01-24 13:41:07', '2023-01-24 13:41:07'),
(51, 'volume', '500g', 1, '2023-01-24 13:41:12', '2023-01-24 13:41:12'),
(52, 'volume', '1kg', 1, '2023-01-24 13:41:18', '2023-01-24 13:41:18'),
(53, 'volume', '1.5kg', 1, '2023-01-24 13:41:25', '2023-01-24 13:41:25'),
(54, 'volume', '1m &#178;', 1, '2023-01-24 13:41:56', '2023-01-24 13:41:56'),
(55, 'volume', '2m &#178;', 1, '2023-01-24 13:42:06', '2023-01-24 13:42:06'),
(56, 'color', '#c23616', 1, '2023-01-24 14:45:51', '2023-01-24 14:45:51'),
(57, 'size', '36', 1, '2023-01-25 07:34:08', '2023-01-25 07:34:08'),
(58, 'size', '37', 1, '2023-01-25 07:34:12', '2023-01-25 07:34:12'),
(59, 'size', '38', 1, '2023-01-25 07:34:16', '2023-01-25 07:34:16'),
(60, 'size', '39', 1, '2023-01-25 07:34:19', '2023-01-25 07:34:19'),
(61, 'size', '40', 1, '2023-01-25 07:34:22', '2023-01-25 07:34:22'),
(62, 'size', '41', 1, '2023-01-25 07:34:25', '2023-01-25 07:34:25'),
(63, 'size', '42', 1, '2023-01-25 07:34:28', '2023-01-25 07:34:28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Local Brand', 'localbrand', 1, '2022-11-12 11:27:06', '2023-01-24 14:25:39'),
(2, 'Fearow', 'fearow', 1, '2022-12-10 04:07:19', '2023-01-24 14:25:50'),
(3, 'BITI\'S', 'bitis', 1, '2023-01-24 14:26:08', '2023-01-24 14:26:08'),
(4, 'Thiều Hoa', 'thieuhoa', 1, '2023-01-24 14:26:16', '2023-01-24 14:26:16'),
(5, 'Kydopal', 'kydopal', 1, '2023-01-24 14:26:24', '2023-01-24 14:26:24'),
(6, 'Casio', 'casio', 1, '2023-01-24 14:26:30', '2023-01-24 14:26:30'),
(7, 'OEM', 'oem', 1, '2023-01-24 14:26:35', '2023-01-24 14:26:35'),
(8, 'Apple', 'apple', 1, '2023-01-24 14:27:00', '2023-01-24 14:27:00'),
(9, 'Samsung', 'samsung', 1, '2023-01-24 14:27:05', '2023-01-24 14:27:05'),
(10, 'Huawei', 'huawei', 1, '2023-01-24 14:27:10', '2023-01-24 14:27:10'),
(11, 'Tuya', 'tuya', 1, '2023-01-24 14:27:17', '2023-01-24 14:27:17'),
(12, 'Deli', 'deli', 1, '2023-01-24 14:27:24', '2023-01-24 14:27:24'),
(13, 'DHC', 'dhc', 1, '2023-01-24 14:27:32', '2023-01-24 14:27:32'),
(14, 'Puritan\'s Pride', 'puritanspride', 1, '2023-01-24 14:27:45', '2023-01-24 14:27:45'),
(15, 'Focallure', 'focallure', 1, '2023-01-24 14:27:57', '2023-01-24 14:27:57'),
(16, 'Cocoon', 'cocoon', 1, '2023-01-24 14:28:51', '2023-01-24 14:28:51'),
(17, 'Nestlé', 'nestle', 1, '2023-01-24 14:29:01', '2023-01-24 14:29:01'),
(18, 'Alpenliebe', 'alpenliebe', 1, '2023-01-24 14:29:05', '2023-01-24 14:29:05'),
(19, 'Lock&Lock', 'locklock', 1, '2023-01-24 14:29:17', '2023-01-24 14:29:17'),
(20, 'Green Cook', 'greencook', 1, '2023-01-24 14:29:26', '2023-01-24 14:29:26'),
(21, 'Fahasa', 'fahasa', 1, '2023-01-24 14:29:36', '2023-01-24 14:29:36'),
(22, 'Adidas', 'adidas', 1, '2023-01-24 14:29:43', '2023-01-24 14:29:43'),
(23, 'Bamozo', 'bamozo', 1, '2023-01-24 14:29:48', '2023-01-24 14:29:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `chosen_attribute` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`chosen_attribute`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `qty`, `chosen_attribute`, `created_at`, `updated_at`) VALUES
(1, 11, 6, 1, '[\"14\",\"33\"]', '2023-01-25 09:29:45', '2023-01-25 09:29:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `popular` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `description`, `status`, `popular`, `created_at`, `updated_at`) VALUES
(1, 'Điện tử & phụ kiện', 'dientu', '20230124204530.jpg', 'Bao gồm các sản phẩm như Smart, tablet, laptop, Tivi, tai nghe, usb,...', 1, 0, '2022-11-12 11:18:04', '2023-01-25 08:38:30'),
(2, 'Trang sức & phụ kiện', 'trangsucvaphukien', '20230124204359.jpeg', 'Bao gồm các sản phẩm như vòng, dây chuyền, đồng hồ, kính,...', 1, 0, '2022-11-12 11:18:04', '2023-01-25 08:39:49'),
(5, 'Nhà cửa', 'nhacua', '20230124205523.jpg', 'Bao gồm các sản phẩm như nồi, chảo, bình nước giữ nhiệt,...', 1, 0, '2022-11-12 11:18:05', '2023-01-24 14:22:37'),
(6, 'Bách hóa', 'bachhoa', '20230124205410.jpg', 'Bao gồm các sản phẩm như bánh, kẹo, thực phẩm, sữa,...', 1, 0, '2022-11-12 11:18:05', '2023-01-24 13:54:10'),
(8, 'Sắc đẹp', 'sacdep', '20230124205231.jpg', 'Bao gồm các sản phẩm như mỹ phẩm, trang điểm, chăm sóc da, tóc,..', 1, 0, '2022-11-12 11:18:05', '2023-01-24 13:58:29'),
(9, 'Sức khỏe', 'suckhoe', '20230124205122.jpg', 'Bao gồm các sản phẩm như thuốc, thực phẩm chức năng', 1, 0, '2022-11-12 11:18:05', '2023-01-24 13:51:22'),
(10, 'Thiết bị gia dụng', 'thietbigiadung', '20230124204741.jpg', 'Các thiết bị điện, thiết bị tiện dụng, sửa chữa,…)', 1, 0, '2022-11-12 11:18:05', '2023-01-24 13:47:41'),
(11, 'Nhà sách', 'nhasach', '20230124205554.jpg', 'Bao gồm các sản phẩm như sách, truyện tranh, tiểu thuyết,...', 1, 1, '2022-12-03 04:44:51', '2023-01-24 13:55:54'),
(12, 'Thời trang', 'thoitrang', '20230121212730.jpg', 'Bao gồm các sản phẩm như quần áo giày dép', 1, 0, '2023-01-21 14:27:30', '2023-01-24 13:53:38'),
(13, 'Thể thao', 'thethao', '20230124211900.jpg', 'Bao gồm các sản phẩm như những đồ chuyển dụng cho thể thao, dã ngoại,...', 1, 0, '2023-01-21 15:17:14', '2023-01-24 14:22:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ch_favorites`
--

CREATE TABLE `ch_favorites` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `favorite_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ch_messages`
--

CREATE TABLE `ch_messages` (
  `id` bigint(20) NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `from_id` bigint(20) NOT NULL,
  `to_id` bigint(20) NOT NULL,
  `body` varchar(5000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachment` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `connection` text COLLATE utf8_unicode_ci NOT NULL,
  `queue` text COLLATE utf8_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_11_04_082519_create_categories_table', 1),
(6, '2022_11_11_083421_create_sellers_table', 1),
(7, '2022_11_11_125714_create_brands_table', 1),
(8, '2022_11_11_135638_create_products_table', 1),
(9, '2022_11_12_085637_create_product_images_table', 1),
(10, '2022_11_20_133019_create_profile_users_table', 1),
(11, '2022_12_18_141404_create_attributes_table', 1),
(12, '2022_12_23_085144_create_carts_table', 1),
(13, '2022_12_25_094033_create_orders_table', 1),
(14, '2022_12_26_100404_create_order_items_table', 1),
(15, '2022_12_31_999999_add_active_status_to_users', 1),
(16, '2022_12_31_999999_add_avatar_to_users', 1),
(17, '2022_12_31_999999_add_dark_mode_to_users', 1),
(18, '2022_12_31_999999_add_messenger_color_to_users', 1),
(19, '2022_12_31_999999_create_favorites_table', 1),
(20, '2022_12_31_999999_create_messages_table', 1),
(21, '2023_01_11_133404_create_ratings_table', 1),
(22, '2023_01_14_151934_create_ontologies_table', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ontologies`
--

CREATE TABLE `ontologies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ask` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `answer` longtext COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ontologies`
--

INSERT INTO `ontologies` (`id`, `ask`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'bán gì', '[\"Đây là sàn thương mại điện tử, nơi các nhà bán hàng bán các sản phẩm đa dạng khác nhau như là: điện thoại, quần áo,...\"]', NULL, NULL),
(2, 'Mua hàng, đặt hàng', '[\"Khi cần mua hàng, bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần mua → Ấn thanh toán → Điền các thông tin về địa chỉ giao hàng và chọn phương thức thanh toán → Ấn đặt hàng. \"]', NULL, NULL),
(3, 'Chăm sóc, hỗ trợ', '[\"Nếu có bất kỳ vấn đề gì cần trao đổi quý khách có thể liên hệ hotline 0937 435 006. Chân thành cảm ơn quý khách!\"]', NULL, NULL),
(4, 'Đánh giá, bình luận', '[\"Bạn có thể đánh giá sao và bình luận về sản phẩm bạn đã mua bằng cách ấn vào sản phẩm muốn đánh giá → chọn mục review → Nhập đánh giá và ấn nút gửi.\"]', NULL, NULL),
(5, 'Nâng cấp thành nhà bán hàng, muốn bán hàng', '[\"Để đăng ký nhà bán hàng, bạn nhấp vào tên của tài khoản → Đăng ký bán hàng  Nhập các thông tin đăng ký → ấn nút gửi.\"]', NULL, NULL),
(6, 'Thanh toán', '[\"Có 2 hình thức thanh toán là:\r\nThanh toán khi nhận hàng (COD)\r\nThanh toán online\r\n\"]', NULL, NULL),
(7, 'tiền mặt, COD, thanh toán khi nhận hàng', '[\"Cửa hàng có hỗ trợ hình thức thanh toán khi nhận hàng\"]', NULL, NULL),
(8, 'online, thẻ, ngân hàng', '[\"Bạn có thể thanh toán bằng thẻ của các ngân hàng như Agribank, Vietcombank, Vietinbank, ACB, VISA/MASTER, SacomBank, Techcombank,…\"]', NULL, NULL),
(9, 'Tạo tài khoản, đăng ký', '[\"Khi cần đăng ký tài khoản, bạn nhấn vào biểu tượng đăng ký và điền các thông tin để đăng ký tài khoản → Cửa hàng sẽ gửi mail đến địa chỉ bạn đã đăng ký, khi bạn ấn xác nhận sẽ đăng ký tài khoản thành công.\"]', NULL, NULL),
(10, 'đăng nhập', '[\"Bạn nhấn vào biểu tượng đăng nhập → Điền Email và password để đăng nhập. Bạn cũng có thể đăng nhập bằng tài khoản Facebook hoặc Google.\"]', NULL, NULL),
(11, 'quên mật khẩu', '[\"Bạn nhấn vào biểu tượng đăng nhập → Chọn quên mật khẩu → Điền Email để lấy lại mật khẩu → Cửa hàng sẽ gửi mail đến địa để bạn ấn xác nhận và đặt lại mật khẩu mới.\"]', NULL, NULL),
(12, 'đổi mật khẩu', '[\"Để đổi mật khẩu, bạn nhấp vào tên của tài khoản → Thông tin tài khoản → Đổi mật khẩu.\"]', NULL, NULL),
(13, 'tình trạng đơn hàng', '[\"Sau khi mua hàng, bạn có thể theo dõi tình trạng đơn hàng bằng cách nhấn vào biểu tượng giỏ hàng → Chọn tab tình trạng đơn hàng\"]', NULL, NULL),
(14, 'tìm kiếm', '[\"Bạn nhập từ khóa tìm kiếm trên thanh tìm kiếm.Ngoài ra quý khách có thể tìm kiếm theo loại sản phẩm.\"]', NULL, NULL),
(15, 'thêm sản phẩm', '[\"Bạn chọn sản phẩm cần thêm và ấn vào chi tiết sản phẩm → Chọn số lượng (và các thông tin khách,..) → Chọn thêm vào giỏ hàng.\"]', NULL, NULL),
(16, 'cập nhật sản phẩm, sửa sản phẩm, chỉnh sản phẩm', '[\"Bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần chỉnh số lượng → Chỉnh số lượng.\"]', NULL, NULL),
(17, 'xóa sản phẩm', '[\"Bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần xóa → Ấn nút xóa.\"]', NULL, NULL),
(18, 'loại sản phẩm, loại hàng', '[\"Cửa hàng bao gồm các loại hàng như quần áo, thiết bị điện tử, mỹ phẩm, đồ gia dụng, bách hóa,… Chọn loại sản phẩm cần xem để xem tất cả các sản phẩm thuộc loại sản phẩm đó\"]', NULL, NULL),
(19, 'nhắn tin, trò chuyện, trao đổi', '[\"Bạn chọn biểu tượng tin nhắn → Chọn người cần nhắn và nhắn tin.\"]', NULL, NULL),
(20, 'cập nhật thông tin, sửa sản thông tin, chỉnh thông tin, cập nhật tài khoản, sửa sản tài khoản, chỉnh tài khoản', '[\"Để cập nhật thông tin tài khoản, bạn nhấp vào tên của tài khoản → Thông tin tài khoản → Chọn thông tin cần cập nhật → Ấn xác nhận.\"]', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bill_id` int(10) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ward` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `price` bigint(20) NOT NULL,
  `payed` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `chosen_attribute` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`chosen_attribute`)),
  `process_status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tittle` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `original_price` bigint(20) NOT NULL,
  `selling_price` bigint(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `status` tinyint(4) NOT NULL,
  `trending` tinyint(4) NOT NULL,
  `other_attribute` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `average_star` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `tittle`, `category_id`, `seller_id`, `brand`, `description`, `original_price`, `selling_price`, `qty`, `attributes`, `status`, `trending`, `other_attribute`, `average_star`, `created_at`, `updated_at`) VALUES
(1, 'Áo thun unisex Fearow Multifont', 'Áo thun unisex Fearow Multifont', 12, 1, 'Fearow', '<table style=\"border-collapse:collapse;width:99.9636%;height:179.2px;\" border=\"1\"><colgroup><col style=\"width:50.0273%;\" /><col style=\"width:50.0273%;\" /></colgroup>\r\n<tbody>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Thương hiệu</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">FEAROW</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Xuất xứ</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">Việt Nam</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Chiều dài tay áo</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">Dài 3/4</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Cổ áo</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">Cổ tròn</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Mẫu</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">In</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Mùa</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">Mùa hè</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Chất liệu</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">CVC</span></td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\"><strong>Kho hàng</strong></span></td>\r\n<td style=\"height:22.4px;text-align:center;\"><span style=\"font-size:14pt;\">954</span></td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p> </p>\r\n<p><span style=\"font-size:12pt;\">Gồm 3 size: S / M / L</span></p>\r\n<p><span style=\"font-size:12pt;\">Thông số áo: S : Dài 69 Rộng 52.5 | M : Dài 73 Rộng 55 | L: Dài : 76.5 Rộng: 57.5</span></p>\r\n<p><span style=\"font-size:12pt;\">Chất liệu vải :Chief Value of Cotton (CVC)</span></p>\r\n<p><span style=\"font-size:12pt;\">Vải CVC là loại vải được dệt từ sợi hỗn hợp của 2 thành phần polyester với cotton (sợi bông), trong đó tỷ lệ thành phần cotton chiếm từ 50% trở lên. Sợi vải mềm mại, thoải mái và mát mẻ lại có độ bền tốt. Công nghệ in: In lụa cao cấp, bảo quản tốt khi giặt máy , không bong tróc phai màu</span></p>\r\n<p><span style=\"font-size:12pt;\">--</span></p>\r\n<p><span style=\"font-size:12pt;\">Web: <a href=\"https://fearow.com\">https://fearow.com</a></span></p>\r\n<p><span style=\"font-size:12pt;\">Instagram: <a href=\"https://www.instagram.com/fearow.sg/\">https://www.instagram.com/fearow.sg/</a></span></p>\r\n<p><span style=\"font-size:12pt;\">Facebook: <a href=\"https://www.facebook.com/fearow\">https://www.facebook.com/fearow</a></span></p>', 140000, 132000, 82, '[\"56\",\"6\",\"32\",\"33\"]', 1, 1, NULL, 0, '2023-01-21 13:27:10', '2023-01-24 15:29:16'),
(2, 'Áo thun Unisex form rộng 100% Cotton BGS027', 'Áo thun Unisex form rộng 100% Cotton BGS027', 12, 1, 'Local Brand', '<table style=\"border-collapse:collapse;width:99.9636%;\" border=\"1\"><colgroup><col style=\"width:50.0273%;\" /><col style=\"width:50.0273%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Xuất xứ</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">Việt Nam</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Cổ áo</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">Cổ tròn</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Chất liệu</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">Cotton</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Mẫu</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">In</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Phong cách</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">Đường phố</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Cropped Top</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">Không</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Kho hàng</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\">278</span></td>\r\n</tr>\r\n<tr>\r\n<td style=\"text-align:center;line-height:1.5;\"><strong><span style=\"font-size:14pt;\">Gửi từ</span></strong></td>\r\n<td style=\"text-align:center;line-height:1.5;\"><span style=\"font-size:14pt;\"> Quận 1, TP. Hồ Chí Minh</span></td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p><span style=\"background-color:rgb(45,194,107);\">---<br />Mô tả:</span></p>\r\n<p>+Chất liệu: 100% cotton, dày, mịn, thấm hút mồ hôi tốt, mặc cực mát vào mùa hè, không xù lông, mềm mại cho làn da, cầm mát tay.</p>\r\n<p>+Kĩ thuật may: Kĩ thuật may cao cấp, may bo cổ móc xích đảm bảo độ bền tối đa.</p>\r\n<p>+Tem cổ là tem in pet trực tiếp trên thân sau của áo. </p>\r\n<p>+In: công nghệ in pet cao cấp cùng với chữ nỗi ở mặt trước đảm bảo giặt không bong tróc.</p>\r\n<p>+Size: M L XL. +Màu: Trắng / Đen.</p>\r\n<p>Shop CAM KẾT đặt lợi ích của khách hàng lên hàng đầu với các chính sách có lợi nhất cho khách hàng:</p>\r\n<p>✔ Sản phẩm 100% giống mô tả.</p>\r\n<p>✔1 đổi 1 trong vòng 7 ngày nếu sản phẩm lỗi và hoàn tiền 100%. </p>\r\n<p>✔ Đổi size nếu không mặc vừa với điều kiện còn mác.</p>\r\n<p>✔Giao hàng trên toàn quốc từ 3 đến 7 ngày.</p>\r\n<p>✔ Khách được kiểm hàng trước khi nhận.</p>\r\n<p>✔ Thông tin phản hồi của bạn là vô cùng hữu ích đối với chúng tôi.</p>\r\n<p>✔Đặc Biệt luôn có nhiều chương trình ưu đãi VIP dành cho khách hàng thân thiết.</p>', 329000, 299000, 198, '[\"18\",\"19\",\"20\",\"32\",\"33\",\"34\"]', 1, 0, NULL, 0, '2023-01-21 14:30:41', '2023-01-24 15:11:52'),
(3, 'Áo Nỉ Nam Chất Liệu Nỉ Bông Dày Dặn Chuẩn From', 'Áo Nỉ Nam Chất Liệu Nỉ Bông Dày Dặn Chuẩn From', 12, 1, 'Fearow', '<p>Áo Nỉ Nam Chất Liệu Nỉ Bông Dày Dặn Màu Sắc Thanh Lịch Chuẩn From Có Size Lớn</p>\r\n<p>Xuất xứ Việt Nam</p>\r\n<p>Phong cách Hàn Quốc</p>\r\n<p>Áo nỉ nam chất liệu vải nỉ da cá dày dặn, mềm mịn không xù lông, không nhăn, không bai mặc là ấm</p>\r\n<p>????Chất nỉ cao cấp, không nhăn, không bai</p>\r\n<p>????Đường may tinh tế, chỉnh chu, nút đơm khéo léo, chắc chắn ????Màu sắc đa dạng, trẻ trung</p>\r\n<p>????Form body Hàn Quốc mang lại phong cách lịch lãm, sang trọng</p>\r\n<p>????Cổ áo được cách điệu theo dáng cổ tròn , độc đáo</p>\r\n<p>????Giá cả hợp lí, chất lượng sản phẩm tốt</p>\r\n<p>Áo nỉ là gợi ý tuyệt vời cho nam giới trong những ngày thời tiết se lạnh. Thiết kế phối bo tay áo và bo gấu đơn giản, tinh tế mang đến phong cách trẻ trung và thanh lịch. Chất liệu nỉ cao cấp dày dặn, mềm mịn, không xù, co giãn nhẹ. Nhờ đặc tính nổi trội, khả năng giữ ấm tốt, tính tiện lợi và thoải mái, áo nỉ chắc chắn sẽ làm vừa lòng các chàng. Kết hợp áo nỉ cùng áo sơ mi trắng đơn giản đều giúp bạn trở nên nổi bật và phong cách với gu thời trang tinh tế. Với 7 màu: đen, xanh lam nhạt, xám nhạt, ghi đậm, trắng, xanh rêu, xanh coban, các chàng thoải mái lựa chọn những gam màu phù hợp với sở thích.</p>\r\n<p>Phù hợp với bạn nam có cân nặng từ 45/90kg</p>\r\n<p>Size M 45/55kg</p>\r\n<p>L 56/64kg</p>\r\n<p>Xl 65/72kg</p>\r\n<p>XXL 73/82kg</p>\r\n<p>CAM KẾT SẢN PHẨM ĐĂNG BÁN GIỐNG NHƯ HÌNH ẢNH 100%</p>\r\n<p>Đổi trả hoàn tiền 100% nếu do lỗi của nhà sản xuất</p>\r\n<p>SỰ HÀI LÒNG CỦA KHÁCH LÀ NIỀM VUI CỦA SHOP KHÁCH ĐÁNH GIÁ 5* ĐỂ NHẬN ĐƯỢC ƯU ĐÃI LẦN SAU Ạ</p>\r\n<p>Cảm ơn bạn đã ghé thăm shop chúc bạn có những giây phút mua sắm tại Shopee thật vui vẻ ạ!</p>', 128000, 79000, 288, '[\"14\",\"16\",\"18\",\"20\"]', 1, 0, NULL, 0, '2023-01-24 15:16:13', '2023-01-24 15:25:42'),
(4, 'Quần Short Đùi nam nữ bigsize thun cotton xốp co giãn', 'Quần Short Đùi nam nữ bigsize thun cotton xốp co giãn', 12, 1, 'Local Brand', '<p>Quần Đùi Nam Bigsize Vải Thun Xốp Nhiều Màu Thời Trang Thiết Kế Thể Thao Với Phong Cách Hiện Đại Thời Thượng 40-100kg.</p>\r\n<p> Thời trang của Sói Store mang đến cho khách hàng đặc biệt là nam giới những thiết kế mang phong cách lịch lãm và trẻ trung nhất. Những thiết kế áo sơ mi, áo thun, quần jogger... của Sói Store đa dạng về mặt hàng và mẫu mã, chú trọng vào form dáng và lựa chọn chất liệu vải tự nhiên cao cấp, tỉ mỉ từng đường may nhằm mang đến sự thoải mái, tự tin, cuốn hút cho phái mạnh.</p>\r\n<p>THÔNG TIN SẢN PHẨM</p>\r\n<p>Xuất xứ: Việt Nam</p>\r\n<p>Chất liệu: Vải thun xốp</p>\r\n<p>Màu sắc: Đen, Trắng, Xanh lá, Xanh biển </p>\r\n<p>Kiểu dáng: Thể thao, Có túi</p>\r\n<p>THIẾT KẾ</p>\r\n<ul>\r\n<li>Quần Đùi Nam Bigsize Vải Thun Xốp Nhiều Màu Thời Trang Thiết Kế Thể Thao Với Phong Cách Hiện Đại Thời Thượng 40-100kg được thiết kế với form quần rộng rãi và thoải mái, chất lượng tốt với giá cả cạnh tranh. Quần đùi mang đến sự thoải mái và tiện dụng cho người mặc và phù hợp sử dụng hàng ngày.</li>\r\n<li>Lưng quần được may dằn thun to có dây rút, nhiều đường may chắc chắn.</li>\r\n<li>Chất vải thun xốp có độ co giãn thoáng mát cao, không dày, tạo nên sự thoải mái cho người mặc.</li>\r\n<li>Đường may tỉ mỉ, đẹp đến từng chi tiết.</li>\r\n<li>Form quần rộng rãi, dễ mặc và dễ phối đồ, mang đến phong cách khỏe khoắn, trẻ trung trong mọi hoạt động, có thể mặc đi chơi, đi dạo, tập thể thao, đi học...</li>\r\n</ul>\r\n<p>HƯỚNG DẪN CHỌN SIZE</p>\r\n<ul>\r\n<li>Size M dưới 55kg</li>\r\n<li> Size L dưới 70kg</li>\r\n<li> Size XL dưới 85kg</li>\r\n<li> Size XXL dưới 100kg</li>\r\n</ul>\r\n<p>HƯỚNG DẪN SỬ DỤNG VÀ BẢO QUẢN</p>\r\n<ul>\r\n<li>Hạn chế giặt chung với đồ trắng trong lần giặt đầu tiên.</li>\r\n<li>Lộn trái quần khi giặt. </li>\r\n<li>Tránh phơi quần dưới ánh nắng trực tiếp.</li>\r\n</ul>\r\n<p>CHÚ Ý</p>\r\n<ul>\r\n<li>Bảng size chỉ mang tính chất tham khảo, tùy vào quý khách muốn mặc ôm vào chân hay mặc rộng rãi thoải mái, Shop sẽ tư vấn size phù hợp cho bạn.</li>\r\n<li>Trong trường hợp còn điều gì khiến bạn chưa hài lòng, vui lòng quay video hoặc chụp ảnh lại gói hàng cùng với sản phẩm nhận được, sau đó gửi hình và mô tả vấn đề của bạn thông qua INBOX cho SHOP nhé. Chúng tôi chắc chắn sẽ tìm ra cách giải quyết hợp lí nhất để bạn có trải nghiệm mua sắm tốt nhất tại cửa hàng.</li>\r\n</ul>\r\n<p>CAM KẾT</p>\r\n<ul>\r\n<li>Sản phẩm 100% giống mô tả. Hình ảnh sản phẩm là ảnh thật do shop tự chụp và giữ bản quyền hình ảnh.</li>\r\n<li>Đảm bảo vải chất lượng 100%. </li>\r\n<li>Hoàn tiền hoặc đổi hàng ngay lập tức nếu sản phẩm bị lỗi do sơ suất của nhà sản xuất </li>\r\n<li>Hàng có sẵn, giao hàng ngay khi nhận được đơn. Quần được kiểm tra kĩ càng, cẩn thận và tư vấn nhiệt tình trước khi gói hàng </li>\r\n<li>Cam kết được đổi trả hàng trong vòng 3 ngày (sản phẩm còn nguyên tem mác và chưa sử dụng).</li>\r\n</ul>\r\n<p>Cảm ơn quý khách đã tin tưởng và lựa chọn sản phẩm của chúng tôi. Chúng tôi cam kết sẽ mang đến những sản phẩm tuyệt vời cho bạn. Sau khi sử dụng sản phẩm, Quý khách vui lòng để lại nhận xét đánh giá. Nếu có bất kỳ thắc mắc về sản phẩm, vui lòng liên hệ ngay với chúng tôi trong phần shopee chat. Chúng tôi luôn ở đây và sẵn sàng giải đáp cho bạn!</p>\r\n<p>#quan #short #quanduixop #thethao #quanduitron #dotap #bigsize #re #thoitrang #unisex #cogian #quannam #quannu #unisex #sizeto #formrong #giamgia #khuyenmai</p>', 112000, 82000, 98, '[\"14\",\"16\",\"18\",\"20\",\"32\",\"33\",\"34\",\"35\"]', 1, 0, NULL, 0, '2023-01-24 15:23:05', '2023-01-24 15:24:06'),
(5, 'Quần Ổng Rộng Dáng Suông Nam Nữ Unisex - Quần Jogger', 'Quần Ổng Rộng Dáng Suông Nam Nữ Unisex - Quần Jogger', 12, 1, 'Fearow', '<p style=\"line-height:2;\">Quần Ổng Rộng Dáng Suông Nam Nữ Unisex - Quần Jogger phong cách Hàn Quốc ulzzang in họa tiết ????️ DinhHoa85 CAM KẾT</p>\r\n<p style=\"line-height:2;\">+ Chất vải UMI THỂ THAO mềm mịn, không xù lông.</p>\r\n<p style=\"line-height:2;\">+ Chất lượng và Mẫu mã Sản phẩm giống với hình ảnh.</p>\r\n<p style=\"line-height:2;\">+ Đường may kỹ đẹp.</p>\r\n<p style=\"line-height:2;\">+ Quần ống rộng Nam Nữ Couple đều mặc được.</p>\r\n<p style=\"line-height:2;\">+ Hàng lấy tận xưởng, không trung gian.</p>\r\n<p style=\"line-height:2;\">+ Vải đẹp, không co rút, mềm mịn, mặc siêu mát.</p>\r\n<p style=\"line-height:2;\">????️ BẢNG SIZE</p>\r\n<p style=\"line-height:2;\">Size M: từ 40 - 50kg, Cao 1m50 - 1m59 / dài 87cm, eo 54-95, đùi 50</p>\r\n<p style=\"line-height:2;\">Size L: từ 51 - 63kg , Cao 1m60 - 1m70 / dài 91cm, eo 58-95, đùi 52</p>\r\n<p style=\"line-height:2;\">Size XL: từ 64 - 80kg, Cao 1m71 – 1m80 / dài 95 cm, eo 62-95, đùi 54</p>\r\n<p style=\"line-height:2;\">-------------------------------------------- Quần Ổng Rộng Dáng Suông Nam Nữ Unisex - Quần Jogger Thể Thao 4 Sọc Có Dây Rút Gấu Quần #quanongrong #quanthunongrong #quanongrongnu #quanrachgoinu #quanlungcao #quancapcao #quanongrongnu #quannuongrong #quanongronglungcao #quancapcao #quanongrongdaykhoa #quanongrongdayrut #quanongrongthatgau pants #jeans #Denim shorts #shorts #Slim dress #South Korea #Loose #large size #casual trousers #Harem pants #British pants #Straight pants #Plus size clothing #BF style #European and American style #American Series #Cool #Handsome #Fashion,quan #quanduinam #quanduijean #shortnam #shortjean #jeanshort #shortjeannam #quanshort #quanshortnam #quanshortjean #quanshortjeannam #shortngojean #shortjeansnam #quanshortjeans #quanngan #quanjeanshort #quandui ,#unisex #aothuntaylo #aothunnu #aothunnam #áothunlocalbrand #aogiare #aophongunisex #aoformrong #aoteen #aothuncotton #aothun #thoitrangnu #thoitrangnam #quanshort #shortjean #shortnu #quanjean #jean</p>', 130000, 85000, 189, '[\"18\",\"32\",\"33\",\"34\"]', 1, 0, NULL, 0, '2023-01-24 15:28:25', '2023-01-24 15:28:25'),
(6, 'Quần dài cho nữ chất liệu cotton thoáng mát Thiều Hoa', 'Quần dài cho nữ chất liệu cotton thoáng mát Thiều Hoa', 12, 1, 'Thiều Hoa', '<p class=\"irIKAp\" style=\"line-height:2;\">- Thương hiệu: Thiều Hoa</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Xuất xứ: Việt Nam</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Tên tổ chức chịu trách nhiệm sản xuất: Công ty cổ phần thời trang TH</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Địa chỉ : 80 Đường số 13, phường Cát Lái, TP Thủ Đức, Phường Cát Lái, Quận 2, Hồ Chí Minh</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Mã sản phẩm: QD2T0501</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Chất liệu: Cotton</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Màu sắc: Đen, Xanh Rêu, Cam</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Quần dài cho nữ trung niên tặng mẹ, chất liệu cotton cao cấp mềm mịn, thoáng mát Thiều Hoa T0501</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Vải có độ bền cao, thích nghi với nhiều điều kiện thời tiết; đặc biệt là thời tiết nóng ẩm mưa nhiều tại Việt Nam.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Hút nước tốt, hút ẩm mạnh nên rất dễ thấm mồ hôi; giảm nhiệt tốt đem lại sự thoải mái dễ chịu cho người mặc.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Rất bền màu không bị phai ra quần áo khi giặt.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Vải mềm, hợp vệ sinh không gây ảnh hưởng hoặc kích ứng da.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Dễ giặt giũ, bảo quản: Vải thun có độ phổ biến cao một phần vì nó rất dễ bảo quản và vệ sinh sau khi sử dụng. Bạn có thể thoải mái giặt bằng máy hay bằng tay mà không cần phải ngần ngại suy nghĩ. Nếu trên chất liệu vết gấp hay nếp nhăn sau mỗi lần giặt, thì việc ủi bay nếp nhăn đó cũng chẳng phải là vấn đề.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• Sản phẩm cao cấp, độ bền cao và sang trọng đến từ từng đường kim mũi chỉ.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">THÔNG SỐ QUẦN:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• SIZE M: Cân nặng 48-55kg – Chiều cao 1m55-1m57 – Eo 70-72cm – Mông 92-94cm</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• SIZE L: Cân nặng 55-60kg – Chiều cao 1m58-1m60 – Eo 74-76cm – Mông 96-98cm</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">• SIZE XL: Cân nặng 60-65kg – Chiều cao 1m61-1m63 – Eo 78-80cm – Mông 100-102cm</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">-----</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">#thoitrangtrungnien #quanaotrungnien #dotrungnien #aokieutrungnien #quanaochome #quatangme #aokhoac #aokhoacdu #aokhoackaki #aophunutrungnien #aohoa #aolua #aovoankieu #aonutrungnien #aochome #aosomivoan #aosominu #aosomikieu #aohoatiet #aochonguoimap #aosomi #thieuhoa #aothieuhoa #aokhoacchongnang #áobigsize #áokiểutrungniên #áotrungniên #áokiểu #vaykieu #vay #vayquan #vayden #vaycongso #quanongrong #quantay #quandilam</p>', 42000, 357000, 166, '[\"14\",\"18\",\"56\",\"32\",\"33\",\"34\",\"35\"]', 1, 1, NULL, 0, '2023-01-24 15:49:17', '2023-01-24 15:49:54'),
(7, 'Quần Ống Rộng Chun Lưng Co Giãn Dáng Suông Dài', 'Quần Ống Rộng Chun Lưng Co Giãn Dáng Suông Dài', 12, 1, 'Fearow', '<p style=\"line-height:2;\">XIN KÍNH CHÀO QUÝ KHÁCH - CHÚC QUÝ KHÁCH MUA SẮM VUI VẺ</p>\r\n<p style=\"line-height:2;\">Tên sản phẩm : Quần Ống Rộng Chun Lưng Co Giãn Dáng Suông Dài Phong Cách Ullzang</p>\r\n<p style=\"line-height:2;\">THÔNG TIN SẢN PHẨM : Quần Ống Rộng Chun Lưng Co Giãn Dáng Suông Dài Phong Cách Ullzang</p>\r\n<p style=\"line-height:2;\">Tên và địa chỉ của tổ chức/cá nhân chịu trách nhiệm về sản phẩm: Xưởng May Ngọc Phú 86 </p>\r\n<p style=\"line-height:2;\">Xuất xứ của sản phẩm: Việt Nam Quần Ống Rộng Chun Lưng với thiết kế lạ mắt ôm eo tạo cảm giác thon gọn eo, có chun dãn giúp lên form và dễ mặc hơn, những bạn có vòng eo hơn lớn vẫn có thể mặc thoải mái mà không khó chịu</p>\r\n<p style=\"line-height:2;\">+Kiểu dáng: Phía trước cạp khuy kéo khóa, phía sau cạp chun co giãn ,có túi 2 bên vô cùng tiện lợi </p>\r\n<p style=\"line-height:2;\">+Màu sắc : Đen,Trắng, Nâu, Be, Xanh +Giặt máy thoải mái mà không bị nhăn</p>\r\n<p style=\"line-height:2;\">Bảng size : Size : S M L XL S : 40-45kg M : 45-50kg L : 50-58kg XL : 58-65kg =&gt;&gt; Lưu ý: </p>\r\n<p style=\"line-height:2;\">+ Khách đặt hàng online sẽ nhận được hàng sau khoảng 1-3 ngày làm việc tùy theo khoảng cách và đơn vị vận chuyển. + Mọi thắc mắc, góp ý về sản phẩm, giao hàng vui lòng liên hệ với Hotline để được hỗ trợ trực tiếp và nhanh nhất.</p>\r\n<p style=\"line-height:2;\">+ Đối với các mặt hàng đổi trả bảo hành, vui lòng liên hệ và cung cấp hình ảnh cũng như chi tiết lỗi để chuyên viên bên shop đánh giá, khắc phục đảm bảo quyền lợi cho quý khách</p>\r\n<p style=\"line-height:2;\">???? Cam kết sản phẩm đúng như hình ảnh</p>\r\n<p style=\"line-height:2;\">???? Hoàn tiền 100% nếu khách phát hiện hàng lỗi </p>\r\n<p style=\"line-height:2;\">???? SỈ IBOX trực tiếp cho shop để được giá sỉ RẺ nhất nha</p>\r\n<p style=\"line-height:2;\">???? KHÁCH NHẬN HÀNG VUI LÒNG QUAY VIDEO KHUI HÀNG CÓ VẤN ĐỀ GÌ INBOX TRỰC TIẾP CHO WEAR.86 ĐỂ CHÚNG TÔI XỬ LÝ</p>\r\n<p style=\"line-height:2;\">???? Chúc các nàng mua sắm vui vẻ, luôn xinh đẹp và tràn đầy hạnh phúc nhaaaa❣️</p>\r\n<p style=\"line-height:2;\">#quần_ống_rộng #quần_đũi_ống_rộng #quần_culottes #quần_ống_rộng_dài #quần_ống_rộng_cho_người_lùn #quần_ống_rộng_vải_mềm #quần_ống_rộng_nữ #quan_ong_rong #quần_ống_sớ #quần_culottes_dài #quần_ống_suông_nữ #quần_ống_rộng_lưng_cao #quần_vải_ống_rộng #quần_đũi_nữ_ống_rộng #quần_ống_suông_cạp_cao #quần_suông_ống_rộng #quần_đũi_nữ_ống_suông #quần_dài_ống_rộng</p>', 200000, 125000, 99, '[\"11\",\"16\",\"18\",\"20\",\"6\",\"32\",\"33\",\"34\"]', 1, 0, NULL, 0, '2023-01-24 15:52:58', '2023-01-24 15:52:58'),
(8, 'Dép đáy mềm Quai Ngang Đế Dày Chống Trượt', 'Dép đáy mềm Quai Ngang Đế Dày Chống Trượt', 12, 1, 'Local Brand', '<p>Dép dừa Putian dành cho nam mùa hè không trơn trượt khử mùi xu hướng bước chân dày đế dày giản dị dép</p>\r\n<table style=\"border-collapse:collapse;width:100%;height:67.2px;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;\"><strong>Danh Mục</strong></td>\r\n<td style=\"height:22.4px;\">Thời trang, Giày Dép Nam Xăng-đan và Dép Dép Đi Trong Nhà</td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;\"><strong>Kho hàng</strong></td>\r\n<td style=\"height:22.4px;\">182395</td>\r\n</tr>\r\n<tr style=\"height:22.4px;\">\r\n<td style=\"height:22.4px;\"><strong>Gửi từ</strong></td>\r\n<td style=\"height:22.4px;\">Quận 1, TP.HCM</td>\r\n</tr>\r\n</tbody>\r\n</table>', 146000, 85000, 272, '[\"20\"]', 1, 1, NULL, 0, '2023-01-24 15:56:26', '2023-01-24 15:56:37'),
(9, 'Giày Biti\'s Hunter X 2k20 MultiLayer Ocean Blue', 'Giày Biti\'s Hunter X 2k20 MultiLayer Ocean Blue 40', 12, 1, 'BITI\'S', '<p style=\"line-height:2;\">STAY IN-STYLE CÙNG BITI’S HUNTER X | MULTI-LAYER COLLECTION Cải tiến thiết kế độc đáo với xu hướng #layer từ những “đường cắt” chất liệu đan xen, lần đầu tiên có mặt tại gia đình Thợ Săn.</p>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td style=\"line-height:2;\"><strong>Thương hiệu</strong></td>\r\n<td style=\"line-height:2;\">Biti\'s</td>\r\n</tr>\r\n<tr>\r\n<td style=\"line-height:2;\"><strong>Xuất xứ</strong></td>\r\n<td style=\"line-height:2;\">Việt Nam</td>\r\n</tr>\r\n<tr>\r\n<td style=\"line-height:2;\"><strong>Chiều cao cổ giày</strong></td>\r\n<td style=\"line-height:2;\">Cổ thấp</td>\r\n</tr>\r\n<tr>\r\n<td style=\"line-height:2;\"><strong>Kho hàng</strong></td>\r\n<td style=\"line-height:2;\">487</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p style=\"line-height:2;\"> </p>\r\n<p style=\"line-height:2;\">Sở hữu công nghệ vượt trội chuẩn Hunter X,  sẵn sàng cùng bạn khuấy động mùa hè sôi động:</p>\r\n<ul>\r\n<li style=\"list-style-type:none;\">\r\n<ul>\r\n<li style=\"line-height:2;\">- Bộ đế LiteFlex và chất liệu IP \"nhẹ như bay\", chiều cao đế đạt tới 5cm, cùng độ đàn hồi tối ưu &gt;40%​ </li>\r\n<li style=\"line-height:2;\">- Đế lót kháng khuẩn với công nghệ 6 điểm massage lòng bàn chân êm ái cho cả ngày dài</li>\r\n<li style=\"line-height:2;\">- Mũ quai vải dệt cải tiến tối đa co dãn và thoáng khí tối đa</li>\r\n<li style=\"line-height:2;\">- Đặc biệt, mũ quai nhiều lớp layers định hình và giữ form giày cực tốt cùng bạn “tung hoành\" trên từng hành trình khám phá</li>\r\n<li style=\"line-height:2;\">- Điều kiện và thời gian bảo hành: Thời gian hỗ trợ bảo hành kể từ ngày mua hàng: 3 tháng kể từ ngày mua hàng. </li>\r\n</ul>\r\n</li>\r\n</ul>\r\n<p style=\"line-height:2;\">Điều kiện áp dụng:</p>\r\n<p style=\"line-height:2;\">Khách hàng mua sản phẩm Biti’s sẽ được bảo hành miễn phí đối với các trường hợp sau: Hở keo, dứt chỉ, gãy móc khoá, bung hoạ tiết trang trí (nơ, nút, hoa, …)</p>\r\n<p style=\"line-height:2;\">Khi bảo hành khách hàng phải cung cấp hóa đơn (phiếu xuất hàng) và phiếu bảo hành của sản phẩm.</p>\r\n<p style=\"line-height:2;\">Thời gian xử lý bảo hành: Từ 1 đến 20 ngày làm việc kể từ ngày nhà máy nhận được sản phẩm tùy mức độ hư hỏng của giày dép.</p>\r\n<p style=\"line-height:2;\">Không hỗ trợ đối với những sản phẩm có thông báo: không áp dụng đổi trả - bảo hành.</p>\r\n<p style=\"line-height:2;\">Địa điểm tiếp nhận bảo hành: Tại tất cả các cửa hàng tiếp thị của Biti’s trên toàn quốc. </p>\r\n<p style=\"line-height:2;\">Danh sách cửa hàng tiếp thị tại đây Kho online của Biti’s tại địa chỉ: 95/6 Trần Văn Kiểu, P.10, Q.6</p>\r\n<p style=\"line-height:2;\">Lưu ý: Trường hợp hết thời gian bảo hành, giày dép hư hỏng do hao mòn tự nhiên hoặc bị tác động mạnh từ bên ngoài CHTT tiếp nhận bảo hành tuy nhiên chi phí sửa chữa và vận chuyển khách hàng thanh toán. Hàng chậm, Xu hướng chậm không được bảo hành.</p>', 980000, 920000, 88, '[\"16\",\"40\"]', 1, 1, NULL, 0, '2023-01-24 16:00:46', '2023-01-24 16:22:20'),
(10, 'Giày Bitis Hunter Street Festive Rose Gold Season 3', 'Giày Bitis Hunter Street Festive Rose Gold Season 3 39', 12, 1, 'BITI\'S', '<p>Đa phong cách và tiện dụng - Bitis Hunter Street thế hệ mới hứa hẹn mang đến cho các tín đồ sneaker nhiều phong cách thời trang biến hóa khác nhau chỉ trên 1 đôi giày tiện dụng</p>\r\n<p>???? Độ nhẹ tối đa 300 gr/ chiếc</p>\r\n<p>???? Phần mũ quai dễ vệ sinh và tiện dụng với chất liệu si cao cấp. Cách may lộn không lộ đường chỉ giúp giữ lại toàn vẹn chi tiết sản phẩm</p>\r\n<p>???? Công nghệ đế Lite Traction, đế cao su EVA \"nhẹ như bay\" </p>\r\n<p>???? Cấu trúc quai dày dặn và êm ái ***Thời gian hỗ trợ bảo hành kể từ ngày mua hàng: 3 tháng kể từ ngày mua hàng.</p>\r\n<p>Điều kiện áp dụng: Khách hàng mua sản phẩm Biti’s sẽ được bảo hành miễn phí đối với các trường hợp sau: Hở keo, dứt chỉ, gãy móc khoá, bung hoạ tiết trang trí (nơ, nút, hoa, …)</p>\r\n<p>Khi bảo hành khách hàng phải cung cấp hóa đơn (phiếu xuất hàng) và phiếu bảo hành của sản phẩm. Thời gian xử lý bảo hành: Từ 1 đến 20 ngày làm việc kể từ ngày nhà máy nhận được sản phẩm tùy mức độ hư hỏng của giày dép. Không hỗ trợ đối với những sản phẩm có thông báo: không áp dụng đổi trả - bảo hành. </p>\r\n<p>Địa điểm tiếp nhận bảo hành: Tại tất cả các cửa hàng tiếp thị của Biti’s trên toàn quốc. </p>\r\n<p>Danh sách cửa hàng tiếp thị tại đây Kho online của Biti’s tại địa chỉ: 95/6 Trần Văn Kiểu, P.10, Q.6</p>\r\n<p>Lưu ý: Trường hợp hết thời gian bảo hành, giày dép hư hỏng do hao mòn tự nhiên hoặc bị tác động mạnh từ bên ngoài CHTT tiếp nhận bảo hành tuy nhiên chi phí sửa chữa và vận chuyển khách hàng thanh toán. Hàng chậm, Xu hướng chậm không được bảo hành.</p>', 785000, 667000, 182, '[\"11\",\"39\"]', 1, 1, NULL, 0, '2023-01-24 16:02:33', '2023-01-24 16:02:33'),
(11, 'Lắc tay bạc nữ KYDOPAL mặt hoa đính đá trang sức bạc - 9L3', 'Lắc tay bạc nữ KYDOPAL mặt hoa đính đá trang sức bạc - 9L3', 2, 1, 'Kydopal', '<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>KYDOPAL</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Chất liệu</strong></td>\r\n<td>Bạc</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ</strong></td>\r\n<td>Việt Nam</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Giới tính</strong></td>\r\n<td>Nữ</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Phong cách</strong></td>\r\n<td>Cá tính</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Lắc tay bạc Ý 925 cao cấp được thiết kế bởi KYDOPAL Việt Nam</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Vòng tay bạc được thiết kế cập nhật theo xu hướng mới nhất của ngành trang sức bạc phụ kiện.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Lắc tay bạc của KYDOPAL dễ dàng phối với rất nhiều bộ trang sức sẵn có tại tủ đồ phụ kiện của bạn.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">THÔNG TIN SẢN PHẨM LẮC TAY BẠC NỮ ĐÍNH ĐÁ KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Thương hiệu : KYDOPAL - Brand made in VIETNAM</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Chất liệu : Bạc S925 (92,5% Bạc và 7,5% hợp kim cao cấp sản xuất theo công nghệ Bạc Ý)</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Thiết kế ngoài : Bạc 925 - đính đá cao cấp</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">HƯỚNG DẪN BẢO QUẢN VÀ LƯU Ý SỬ DỤNG LẮC TAY BẠC KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Để trang sức lắc tay bạc Ý 925 luôn đẹp theo thời gian bạn nên:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Khi đeo lắc tay KHÔNG NÊN tiếp xúc với các chất hóa học tẩy rửa thường xuyên để tránh khó vệ sinh.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- NÊN vệ sinh vòng tay bạc thường xuyên bằng nước rửa bạc 1-3 tháng/lần để trang sức bạc luôn sáng đẹp.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Khi không đeo nhẫn NÊN bảo quản nơi khô ráo, tránh ánh nắng trực tiếp, nơi có nhiệt độ cao hoặc ẩm thấp.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- NÊN để trang sức bạc trong túi zip, thêm 1 miếng bông gòn nhỏ để hút ẩm giúp bảo quản bông tai bạc tốt hơn.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">TRANG SỨC KYDOPAL CAM KẾT</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Lắc tay bạc chất lượng 100% giống mô tả và hình ảnh (ảnh trang sức là hình ảnh thật do shop tự chụp).</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Vòng tay được kiểm tra kĩ càng, cẩn thận trước khi đóng gói và giao đến tay khách hàng.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Lắc tay bạc luôn có sẵn và được giao hàng ngay khi nhận được đơn, không để khách hàng phải chờ đợi lâu.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Shop sẵn sàng hoàn tiền nếu lắc tay bạc không giống với mô tả và hình ảnh.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">KYDOPAL giao sản phẩm đến tận tay khách hàng trên toàn quốc</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">QUYỀN LỢI CỦA KHÁCH HÀNG KHI MUA TRANG SỨC TẠI KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Khách hàng được nhận sự tư vấn trực tiếp 24/7 từ đội ngũ nhân viên giàu kinh nghiệm để đảm bảo Quý khách lựa chọn được sản phẩm ưng ý nhất.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Chính sách hậu mãi vô cùng hấp dẫn chờ đợi dành cho những khách hàng chọn mua lắc tay bạc 925 của shop.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Bảo hành trọn đời chất lượng vòng tay bạc, hỗ trợ đổi trả miễn phí trong 07 ngày (theo chính sách của Shopee).</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">1. Điều kiện áp dụng:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bạc vẫn còn mới, chưa qua sử dụng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bị lỗi hoặc hư hỏng do vận chuyển hoặc do nhà sản xuất</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">2. Trường hợp được chấp nhận:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bạc không đúng size, kiểu dáng như quý khách đặt hàng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Không đủ số lượng trang sức, không đủ bộ lắc tay bạc như trong đơn hàng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">3. Trường hợp không đủ điều kiện áp dụng chính sách:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Quá 07 ngày kể từ khi quý khách nhận trang sức bạc</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Gửi lại hàng không đúng mẫu, không phải trang sức bạc của KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Không thích, không hợp, đặt nhầm trang sức bạc, nhầm màu trang sức bạc ..</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Do màn hình và điều kiện ánh sáng khác nhau, màu sắc thực tế của trang sức có thể chênh lệch khoảng 3-5%</p>', 350000, 269000, 172, '[]', 1, 0, NULL, 0, '2023-01-25 07:54:26', '2023-01-25 07:54:26'),
(12, 'Khuyên tai bạc nữ KYDOPAL nụ trai đính đá bạc ý 9K17', 'Khuyên tai bạc nữ KYDOPAL nụ trai đính đá bạc ý 9K17', 2, 1, 'Kydopal', '<table style=\"border-collapse:collapse;width:99.964%;\" border=\"1\"><colgroup><col style=\"width:49.9099%;\" /><col style=\"width:49.9099%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>KYDOPAL</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ</strong></td>\r\n<td>Việt Nam</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Kiểu khuyên tai</strong></td>\r\n<td>Khuyên tai ghim</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Giới tính</strong></td>\r\n<td>Nữ</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Phong cách</strong></td>\r\n<td>Thanh lịch</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p style=\"line-height:2;\">Khuyên tai nữ bạc Ý 925 cao cấp được thiết kế bởi KYDOPAL Việt Nam Khuyên tai luôn được cập nhật theo xu hướng mới nhất của ngành trang sức bạc phụ kiện. Khuyên tai bạc của KYDOPAL dễ dàng phối với rất nhiều bộ trang sức sẵn có tại tủ đồ phụ kiện của bạn.</p>\r\n<p style=\"line-height:2;\">THÔNG TIN SẢN PHẨM KHUYÊN TAI BẠC KYDOPAL NỤ TRAI ĐÍNH ĐÁ Thương hiệu : KYDOPAL - Brand made in VIETNAM</p>\r\n<p style=\"line-height:2;\">Chất liệu : Bạc S925 (92,5% Bạc và 7,5% hợp kim cao cấp sản xuất theo công nghệ Bạc Ý)</p>\r\n<p style=\"line-height:2;\">Thiết kế ngoài : Bạc 925 xi vàng trắng - đính đá cao cấp</p>\r\n<p style=\"line-height:2;\">HƯỚNG DẪN BẢO QUẢN VÀ LƯU Ý SỬ DỤNG KHUYÊN TAI BẠC KYDOPAL Để trang sức bông tai bạc Ý 925 luôn đẹp theo thời gian bạn nên:</p>\r\n<p style=\"line-height:2;\">- Khi đeo bông tai KHÔNG NÊN tiếp xúc với các chất hóa học tẩy rửa thường xuyên để tránh khó vệ sinh. </p>\r\n<p style=\"line-height:2;\">- NÊN vệ sinh bông tai bạc thường xuyên bằng nước rửa bạc 1-3 tháng/lần để trang sức bạc luôn sáng đẹp.</p>\r\n<p style=\"line-height:2;\">- Khi không đeo bông tai NÊN bảo quản nơi khô ráo, tránh ánh nắng trực tiếp, nơi có nhiệt độ cao hoặc ẩm thấp. </p>\r\n<p style=\"line-height:2;\">- NÊN để trang sức bạc trong túi zip, thêm 1 miếng bông gòn nhỏ để hút ẩm giúp bảo quản bông tai bạc tốt hơn.</p>\r\n<p style=\"line-height:2;\">TRANG SỨC KYDOPAL CAM KẾT Khuyên tai bạc chất lượng 100% giống mô tả và hình ảnh (ảnh trang sức là hình ảnh thật do shop tự chụp). Khuyên tai được kiểm tra kĩ càng, cẩn thận trước khi đóng gói và giao đến tay khách hàng. Khuyên tai bạc luôn có sẵn và được giao hàng ngay khi nhận được đơn, không để khách hàng phải chờ đợi lâu. Shop sẵn sàng hoàn tiền nếu bông tai không giống với mô tả và hình ảnh. KYDOPAL giao sản phẩm đến tận tay khách hàng trên toàn quốc.</p>\r\n<p style=\"line-height:2;\">QUYỀN LỢI CỦA KHÁCH HÀNG KHI MUA TRANG SỨC TẠI KYDOPAL</p>\r\n<p style=\"line-height:2;\">Khách hàng được nhận sự tư vấn trực tiếp 24/7 từ đội ngũ nhân viên giàu kinh nghiệm để đảm bảo Quý khách lựa chọn được sản phẩm ưng ý nhất.</p>\r\n<p style=\"line-height:2;\">Chính sách hậu mãi vô cùng hấp dẫn chờ đợi dành cho những khách hàng chọn mua sản phẩm của shop.</p>\r\n<p style=\"line-height:2;\">* Bảo hành trọn đời chất lượng sản phẩm, hỗ trợ đổi trả miễn phí trong 07 ngày (theo chính sách của Shopee). </p>\r\n<p style=\"line-height:2;\">1. Điều kiện áp dụng:</p>\r\n<p style=\"line-height:2;\">- Trang sức bạc vẫn còn mới, chưa qua sử dụng <br />- Trang sức bị lỗi hoặc hư hỏng do vận chuyển hoặc do nhà sản xuất </p>\r\n<p style=\"line-height:2;\">2. Trường hợp được chấp nhận: <br />- Bông tai bạc không đúng size, kiểu dáng như quý khách đặt hàng <br />- Không đủ số lượng trang sức, không đủ bộ bông tai như trong đơn hàng </p>\r\n<p style=\"line-height:2;\">3. Trường hợp không đủ điều kiện áp dụng chính sách: <br />- Quá 07 ngày kể từ khi quý khách nhận trang sức bạc <br />- Gửi lại hàng không đúng mẫu, không phải trang sức bạc của KYDOPAL <br />- Không thích, không hợp, đặt nhầm bông tai bạc, nhầm màu trang sức bạc ... Do màn hình và điều kiện ánh sáng khác nhau, màu sắc thực tế của trang sức có thể chênh lệch khoảng 3-5%</p>', 200000, 149000, 388, '[]', 1, 0, NULL, 0, '2023-01-25 08:00:01', '2023-01-25 08:00:01'),
(13, 'Dây chuyền bạc nữ KYDOPAL đính đá sang trọng trang sức vòng bạc ý - 9C5', 'Dây chuyền bạc nữ KYDOPAL đính đá sang trọng trang sức vòng bạc ý - 9C5', 2, 1, 'Kydopal', '<p class=\"irIKAp\" style=\"line-height:2;\">Thương hiệu : KYDOPAL - Brand made in VIETNAM</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Chất liệu : Bạc S925 (92,5% Bạc và 7,5% hợp kim cao cấp sản xuất theo công nghệ Bạc Ý)</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">HƯỚNG DẪN BẢO QUẢN VÀ LƯU Ý SỬ DỤNG DÂY CHUYỀN BẠC KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Để trang sức dây chuyền bạc Ý 925 luôn đẹp theo thời gian bạn nên:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Khi đeo dây chuyền KHÔNG NÊN tiếp xúc với các chất hóa học tẩy rửa thường xuyên để tránh khó vệ sinh.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- NÊN vệ sinh dây chuyền bạc thường xuyên bằng nước rửa bạc 1-3 tháng/lần để trang sức bạc luôn sáng đẹp.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Khi không đeo dây chuyền NÊN bảo quản nơi khô ráo, tránh ánh nắng trực tiếp, nơi có nhiệt độ cao hoặc ẩm thấp.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- NÊN để trang sức bạc trong túi zip, thêm 1 miếng bông gòn nhỏ để hút ẩm giúp bảo quản vòng cổ bạc tốt hơn.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">TRANG SỨC KYDOPAL CAM KẾT</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Dây chuyền bạc chất lượng 100% giống mô tả và hình ảnh (ảnh trang sức là hình ảnh thật do shop tự chụp).</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Dây chuyền được kiểm tra kĩ càng, cẩn thận trước khi đóng gói và giao đến tay khách hàng.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Dây chuyền bạc luôn có sẵn và được giao hàng ngay khi nhận được đơn, không để khách hàng phải chờ đợi lâu.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Shop sẵn sàng hoàn tiền nếu nhẫn không giống với mô tả và hình ảnh.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">KYDOPAL giao sản phẩm đến tận tay khách hàng trên toàn quốc.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">QUYỀN LỢI CỦA KHÁCH HÀNG KHI MUA TRANG SỨC TẠI KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Khách hàng được nhận sự tư vấn trực tiếp 24/7 từ đội ngũ nhân viên giàu kinh nghiệm để đảm bảo Quý khách lựa chọn được sản phẩm ưng ý nhất.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Chính sách hậu mãi vô cùng hấp dẫn chờ đợi dành cho những khách hàng chọn mua sản phẩm của shop.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">* Bảo hành trọn đời chất lượng sản phẩm, hỗ trợ đổi trả miễn phí trong 07 ngày (theo chính sách của Shopee).</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">1. Điều kiện áp dụng:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bạc vẫn còn mới, chưa qua sử dụng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bị lỗi hoặc hư hỏng do vận chuyển hoặc do nhà sản xuất</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">2. Trường hợp được chấp nhận:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Trang sức bạc không đúng size, kiểu dáng như quý khách đặt hàng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Không đủ số lượng trang sức, không đủ bộ như trong đơn hàng</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">3. Trường hợp không đủ điều kiện áp dụng chính sách:</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Quá 07 ngày kể từ khi quý khách nhận trang sức bạc</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Gửi lại hàng không đúng mẫu, không phải trang sức bạc của KYDOPAL</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Không thích, không hợp, đặt nhầm trang sức bạc ...</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">Do màn hình và điều kiện ánh sáng khác nhau, màu sắc thực tế của trang sức có thể chênh lệch khoảng 3-5%</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">--------------------</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">THÔNG TIN SẢN XUẤT</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Chịu trách nhiệm sản xuất: KYDOPAL VIỆT NAM</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Địa chỉ: Số 64 Nguyên Khiết, quận Hoàn Kiếm, thành phố Hà Nội</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">TRANG SỨC KYDOPAL - CẢM ƠN BẠN VÌ ĐÃ LỰA CHỌN CHÚNG TÔI</p>', 269000, 189000, 287, '[]', 1, 0, NULL, 0, '2023-01-25 08:02:33', '2023-01-25 08:02:33'),
(14, 'Đồng hồ nam dây', 'Đồng hồ nam dây', 2, 1, 'Casio', '<ul>\r\n<li style=\"line-height:2;\">Vật liệu vỏ / gờ: Nhựa</li>\r\n<li style=\"line-height:2;\">Dây đeo bằng nhựa</li>\r\n<li style=\"line-height:2;\">Mặt kính nhựa</li>\r\n<li style=\"line-height:2;\">Khả năng chống nước ở độ sâu 50 mét</li>\r\n</ul>\r\n<div style=\"line-height:2;\">\r\n<ul>\r\n<li>Giờ hiện hành thông thường<br />Đồng hồ kim: 3 kim (giờ, phút, giây)</li>\r\n<li>Độ chính xác: ±20 giây một tháng</li>\r\n<li>Tuổi thọ pin xấp xỉ: 3 năm với pin SR626SW</li>\r\n<li>Kích thước vỏ : 48×43,6×10,3mm</li>\r\n<li>Tổng trọng lượng : 35g<br />\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Kiểu máy</strong></td>\r\n<td>Quartz</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Model</strong></td>\r\n<td>MW-240-3BVDF</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ thương hiệu</strong></td>\r\n<td>Nhật Bản</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>Casio</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n</li>\r\n</ul>\r\n</div>\r\n<p style=\"line-height:2;\">Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>', 569000, 456000, 199, '[\"18\"]', 1, 0, NULL, 0, '2023-01-25 08:05:55', '2023-01-25 08:34:54'),
(15, 'Đồng Hồ Nam Dây Nhựa Casio Standard AE-1500WH-8BVDF-AE-1500WH', 'Đồng Hồ Nam Dây Nhựa Casio Standard AE-1500WH-8BVDF-AE-1500WH', 2, 1, 'Casio', '<p><em><strong>Đồng Hồ Nam Dây Nhựa Casio Standard AE-1500WH-8BVDF Chính Hãng - AE-1500WH-8B</strong></em></p>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50.0907%;\" /><col style=\"width:50.0907%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Kiểu máy</strong></td>\r\n<td>Quartz</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Model</strong></td>\r\n<td>AE-1500WH-8BVDF</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ thương hiệu</strong></td>\r\n<td>Nhật Bản</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>Casio</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<h2>Các tính năng</h2>\r\n<p> </p>\r\n<ul>\r\n<li>Tuổi thọ pin 10 năm</li>\r\n<li>Đồng hồ bấm giờ 1/100 giây</li>\r\n<li>Chế độ giờ kép</li>\r\n<li>5 chế độ báo</li>\r\n<li>Khả năng chống nước ở độ sâu 100 mét</li>\r\n<li>Đèn LED: vàng hổ phách</li>\r\n<li>Mặt đồng hồ rộng</li>\r\n</ul>\r\n<p> </p>\r\n<h2>Đặc điểm kỹ thuật</h2>\r\n<p> </p>\r\n<ul>\r\n<li><br />\r\n<ul>\r\n<li>Vật liệu vỏ / vành bezel: Nhựa</li>\r\n<li>Dây đeo bằng nhựa</li>\r\n<li>Mặt kính nhựa</li>\r\n<li>Khả năng chống nước ở độ sâu 100 mét</li>\r\n</ul>\r\n<br />\r\n<ul>\r\n<li>Đèn LED cực tím<br />phát sáng sau</li>\r\n<li>Chế độ giờ kép</li>\r\n<li>Đồng hồ bấm giờ 1/100 giây<br />Khả năng đo: 23:59’59.99’’<br />Chế độ đo: Thời gian đã trôi qua, ngắt giờ, thời gian về đích thứ nhất - thứ hai</li>\r\n<li>Đồng hồ đếm ngược<br />Đơn vị đo: 1 giây<br />Khoảng đếm ngược: 24 giờ<br />Khoảng cài đặt thời gian bắt đầu đếm ngược: 1 phút đến 24 giờ (khoảng tăng 1 phút và khoảng tăng 1 giờ)<br />Khác: Tự động lặp lại</li>\r\n<li>5 chế độ báo đa chức năng (với 1 chế độ báo lặp)</li>\r\n<li>Tín hiệu thời gian hàng giờ</li>\r\n<li>Lịch hoàn toàn tự động (đến năm 2099)</li>\r\n<li>Định dạng giờ 12/24</li>\r\n<li>Giờ hiện hành thông thường: Giờ, phút, giây, giờ chiều, tháng, ngày, thứ</li>\r\n<li>Độ chính xác: ±30 giây một tháng</li>\r\n<li>Tuổi thọ pin xấp xỉ: 10 năm đối với pin CR2032</li>\r\n</ul>\r\n</li>\r\n</ul>\r\n<p> </p>\r\n<h3>Kích thước vỏ / Tổng trọng lượng</h3>\r\n<p> </p>\r\n<ul>\r\n<li>Kích thước vỏ : 54,4×51,2×15,7mm</li>\r\n<li>Tổng trọng lượng : 57g</li>\r\n</ul>\r\n<p>Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>', 1190000, 946000, 88, '[\"18\"]', 1, 0, NULL, 0, '2023-01-25 08:08:10', '2023-01-25 08:45:23'),
(16, 'Kính mát, mắt kính OEM', 'Kính mát, mắt kính OEM', 2, 1, 'OEM', '<ul>\r\n<li style=\"line-height:2;\">Kính mát có thiết kế hình đầy trẻ trung, phối màu ấn tượng và nổi bật giúp cho vẻ ngoài của bạn thêm phần thu hút hơn.</li>\r\n<li style=\"line-height:2;\">Gọng kính làm bằng nhựa Plastic, siêu nhẹ, ngăn chặn trầy xước hay biến dạng.</li>\r\n<li style=\"line-height:2;\">Thiết kế vừa vặn với nhiều hình dáng gương mặt.</li>\r\n<li style=\"line-height:2;\">Đệm mũi êm ái, tạo cảm giác dễ chịu khi đeo.</li>\r\n<li style=\"line-height:2;\">Càng kính chắc chắn, ôm sát gương mặt và không gây vết hằn khó chịu trên da.</li>\r\n<li style=\"line-height:2;\">Sản phẩm luôn giữ được độ sáng bóng cao cấp.</li>\r\n</ul>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Kiểu máy</strong></td>\r\n<td>Hàn Quốc</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Model</strong></td>\r\n<td>Nhựa plastic</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ thương hiệu</strong></td>\r\n<td>2508-Nhieumau</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu<br /></strong></td>\r\n<td>OEM</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p style=\"line-height:2;\">Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>', 89000, 19000, 598, '[\"56\"]', 1, 0, NULL, 0, '2023-01-25 08:20:40', '2023-01-25 08:20:40'),
(17, 'Kính mát chính hãng V-idol VS2010', 'Kính mát chính hãng V-idol VS2010', 2, 1, 'OEM', '<p style=\"line-height:2;\">Kính mát chính hãng V-idol VS2010 có thiết kế khung tròng dáng sành điệu, phối màu cá tính và hợp thời trang giúp gương mặt người đeo thêm phần cuốn hút mỗi khi mang.<br />Tròng kính cao cấp luôn đạt chuẩn quốc tế UV400. Màu sắc dịu mắt.<br />Gọng kính làm từ hợp kim cao cấp bền bỉ, được bọc nhựa cao cấp hạn chế bị trầy xước hay biến dạng hiệu quả.<br />Thiết kế vừa vặn với nhiều hình dáng gương mặt, khi đeo tạo sự hài hòa, cân đối giữa hai bên thái dương, mắt và sóng mũi.<br />Sản phẩm được gia công tỉ mỉ và sắc sảo đến từng chi tiết nhằm duy trì tuổi thọ và tính thẩm mỹ lâu dài.<br />Đệm mũi êm ái, tạo cảm giác dễ chịu khi đeo.<br />Càng kính chắc chắn, không gây ra vết hằn khó chịu trên da.<br />Ốc vặn được gia công kỹ lưỡng và cẩn thận</p>\r\n<p style=\"line-height:2;\">Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Kiểu máy</strong></td>\r\n<td>VS2010</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Model</strong></td>\r\n<td>VS2010 BLKWH</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ thương hiệu</strong></td>\r\n<td>Hàn Quốc</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>OEM</td>\r\n</tr>\r\n</tbody>\r\n</table>', 409000, 319000, 186, '[\"18\"]', 1, 0, NULL, 0, '2023-01-25 08:22:45', '2023-01-25 08:37:15');
INSERT INTO `products` (`id`, `name`, `tittle`, `category_id`, `seller_id`, `brand`, `description`, `original_price`, `selling_price`, `qty`, `attributes`, `status`, `trending`, `other_attribute`, `average_star`, `created_at`, `updated_at`) VALUES
(18, 'Đồng Hồ Nam Dây Nhựa Casio Standard W-218HC-2A - W-218HC-2AVDF', 'Đồng Hồ Nam Dây Nhựa Casio Standard W-218HC-2A - W-218HC-2AVDF', 2, 1, 'Casio', '<h3 style=\"line-height:2;\">Đồng Hồ Nam Dây Nhựa Casio Standard W-218HC-2A Chính Hãng - W-218HC-2AVDF</h3>\r\n<h3 style=\"line-height:2;\">Các tính năng</h3>\r\n<p style=\"line-height:2;\">Khả năng chống nước ở độ sâu 50 mét</p>\r\n<p style=\"line-height:2;\">Đồng hồ bấm giờ 1/100 giây</p>\r\n<p style=\"line-height:2;\">Báo giờ hàng ngày</p>\r\n<p style=\"line-height:2;\">Đèn LED cực tím</p>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Kiểu máy</strong></td>\r\n<td>Quartz</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Model</strong></td>\r\n<td>W-218HC-2AVDF</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Xuất xứ thương hiệu</strong></td>\r\n<td>Nhật Bản</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>Casio</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<h3 style=\"line-height:2;\">Thông số kỹ thuật </h3>\r\n<p style=\"line-height:2;\">Vật liệu vỏ / gờ: Nhựa</p>\r\n<p style=\"line-height:2;\">Dây đeo bằng nhựa</p>\r\n<p style=\"line-height:2;\">Mặt kính nhựa</p>\r\n<p style=\"line-height:2;\">Khả năng chống nước ở độ sâu 50 mét</p>\r\n<p style=\"line-height:2;\">Đèn LED cực tím</p>\r\n<p style=\"line-height:2;\">Đồng hồ bấm giờ 1/100 giây<br />Khả năng đo: 59\'59.99\"<br />Chế độ đo: Thời gian đã trôi qua, ngắt giờ, thời gian về đích thứ nhất-thứ hai</p>\r\n<p style=\"line-height:2;\">Báo giờ hàng ngày</p>\r\n<p style=\"line-height:2;\">Tín hiệu thời gian hàng giờ</p>\r\n<p style=\"line-height:2;\">Lịch tự động (29 ngày cho Tháng 2)</p>\r\n<p style=\"line-height:2;\">Định dạng giờ 12/24</p>\r\n<p style=\"line-height:2;\"> </p>\r\n<p style=\"line-height:2;\">Giờ hiện hành thông thường: Giờ, phút, giây, chiều, ngày, thứ</p>\r\n<p style=\"line-height:2;\">Độ chính xác: ±30 giây một tháng</p>\r\n<p style=\"line-height:2;\">Tuổi thọ pin xấp xỉ: 7 năm với pin CR2016 </p>\r\n<p style=\"line-height:2;\"> </p>\r\n<h3 style=\"line-height:2;\">Kích thước vỏ / Tổng trọng lượng</h3>\r\n<p style=\"line-height:2;\"> </p>\r\n<p style=\"line-height:2;\">Kích thước vỏ : 44,4×43,2×10,8mm</p>\r\n<p style=\"line-height:2;\"> </p>\r\n<p style=\"line-height:2;\">Tổng trọng lượng : 37g</p>\r\n<p style=\"line-height:2;\">Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>', 699000, 609000, 389, '[\"16\"]', 1, 0, NULL, 0, '2023-01-25 08:25:31', '2023-01-25 08:25:31'),
(19, 'Thắt Lưng Dây Nịt Nam Da Bò Khóa Tự Động Phiên Bản Hàn DT113', 'Thắt Lưng Dây Nịt Nam Da Bò Khóa Tự Động Phiên Bản Hàn DT113', 2, 1, 'OEM', '<p>sdvsdv</p>\r\n<table style=\"border-collapse:collapse;width:100%;\" border=\"1\"><colgroup><col style=\"width:50%;\" /><col style=\"width:50%;\" /></colgroup>\r\n<tbody>\r\n<tr>\r\n<td><strong>Xuất xứ</strong></td>\r\n<td>Hàn Quốc / Trung Quốc</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Chất liệu</strong></td>\r\n<td>Da bò</td>\r\n</tr>\r\n<tr>\r\n<td><strong>Kích thước</strong></td>\r\n<td>Kích thước 120 x 3,5 cm </td>\r\n</tr>\r\n<tr>\r\n<td><strong>Thương hiệu</strong></td>\r\n<td>OEM</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p>❖ THÔNG TIN SẢN PHẨM :</p>\r\n<p>- Sản phẩm được làm từ da cao cấp mềm mại may viền chắc chắn , sang trọng và có thời gian sử dụng lâu dài</p>\r\n<p>➫ Chất liệu: Da bò thật (*)</p>\r\n<p>➫ Chất liệu khóa : Hợp kim</p>\r\n<p>➫ Kích thước ( Chiều dài x Bảng )110-130 x3.5 cm(***)</p>\r\n<p>➫ Màu sắc: đen</p>\r\n<p>➫ Phong cách: Hàn Quốc.</p>\r\n<p><strong>CAM KẾT VỚI KHÁCH HÀNG – DUMBUM STORE</strong></p>\r\n<p>- Sản phẩm giống mô tả 100%</p>\r\n<p>- Đảm bảo chất lượng, dịch vụ tốt </p>\r\n<p>- Đổi trả sản phẩm  trong vòng 7 ngày đầu tiên hoặc hoàn tiền </p>\r\n<p>- Hàng mới 100% đã được kiểm tra, vận hành hoạt động trước khi giao đến tay khách hàng</p>\r\n<p>- Hàng được giao 2h trong Thành Phố Hồ Chí Minh</p>\r\n<p>- Sau khi nhận hàng khách hàng thoải mái kiểm tra.</p>\r\n<p>Nếu sản phẩm không phù hợp với nhu cầu sử dụng của khách hàng hãy liên hệ với DUMBUM STORE để được đổi trả hoàn tiền</p>\r\n<p>- Đổi trả sản phẩm theo chính sách riêng của DUMBUM STORE</p>\r\n<p>- Điều kiện áp dụng đổi trả - hoàn tiền trong vòng 7 ngày đầu tiên</p>\r\n<ul>\r\n<li>Hàng hóa vẫn còn mới, chưa qua sử dụng</li>\r\n<li>Hàng hóa hư hỏng do vận chuyển hoặc do nhà sản xuất</li>\r\n<li>Hàng không đúng mô tả, chủng loại, mẫu mã như quý khách đặt hàng</li>\r\n<li>Không đủ số lượng, không đủ bộ như trong đơn hàng</li>\r\n<li>Tình trạng bên ngoài bị ảnh hưởng như rách bao bì, bong tróc, dễ vỡ…</li>\r\n</ul>\r\n<p> - Hỗ trợ tư vấn</p>\r\n<p>– Hướng dẫn sử dụng, bảo hành, đổi trả sản phẩm 24/7</p>\r\n<p>❖ CHÚ THÍCH</p>\r\n<p>Thiết kế nhỏ gọn sang trọng khóa ngàm cứng cáp ngăn , tiện lợi và mang lại cảm giác chắc chắn khi đeo.</p>\r\n<p>❖ HƯỚNG DẪN BẢO QUẢN</p>\r\n<p>➫ Bạn có thể dễ dàng bảo quản sản phẩm ở môi trường bình thường, tuy nhiên cần tránh những nơi ẩm ướt hoặc nhiệt độ cao.</p>\r\n<p>➫ Trong quá trình sử dụng nếu sản phẩm bị bám bẩn, bạn hãy sử dụng vải ẩm lau sạch vết bẩn.</p>\r\n<p><strong>XIN CHÂN THÀNH CẢM ƠN QUÝ KHÁCH ĐÃ LUÔN TIN TƯỞNG VÀ ỦNG HỘ DUMBUM STORE</strong></p>\r\n<p>Thắt lưng nam</p>\r\n<p>#thatlung</p>\r\n<p>#daynit #da #thatlungda #thatlunggai #daynitda #thatlungnam #daynitnam #phukienthoitrang</p>\r\n<p>Thắt lưng</p>', 159000, 109000, 252, '[\"18\"]', 1, 0, NULL, 0, '2023-01-25 08:27:42', '2023-01-25 09:08:55'),
(20, 'Găng Tay Lụa Chống Nắng Chống Tia UV,', 'Găng Tay Lụa Chống Nắng Chống Tia UV,', 2, 1, 'OEM', '<p style=\"line-height:2;\">Găng Tay Lụa Chống Nắng Chống Tia UV, Có Thể Tháo Găng Tại Ngón Tay Tiện Lợi Sử Dụng Điện Thoại</p>\r\n<p style=\"line-height:2;\">Kết cấu của vật liệu: nylon</p>\r\n<p style=\"line-height:2;\">Phân loại sử dụng: Găng tay trang phục</p>\r\n<p style=\"line-height:2;\">Dành cho: nữ</p>\r\n<p style=\"line-height:2;\">Chế độ xử lý: May cơ khí</p>\r\n<p style=\"line-height:2;\">Chức năng: Kem chống nắng chống trượt đi câu cá Ride Đi xe đạp thông gió chống mồ hôi</p>\r\n<p style=\"line-height:2;\">Mô hình: đơn sắc, sọc</p>\r\n<p style=\"line-height:2;\">Shop Cam Kết:</p>\r\n<p style=\"line-height:2;\">Đổi trả miễn phí trong 7 ngày (kể cả lý do không ưng)</p>\r\n<p style=\"line-height:2;\">Quý khách vui lòng quay video khui hàng để shop tiện đổi trả</p>\r\n<p style=\"line-height:2;\">Giá sản phẩm trên Tiki đã bao gồm thuế theo luật hiện hành. Bên cạnh đó, tuỳ vào loại sản phẩm, hình thức và địa chỉ giao hàng mà có thể phát sinh thêm chi phí khác như phí vận chuyển, phụ phí hàng cồng kềnh, thuế nhập khẩu (đối với đơn hàng giao từ nước ngoài có giá trị trên 1 triệu đồng).....</p>', 99000, 75000, 196, '[\"11\",\"18\",\"19\"]', 1, 0, NULL, 0, '2023-01-25 08:28:59', '2023-01-25 08:49:14'),
(21, 'Túi Xách Du Lịch BAMOZO Kiểu Dáng Thể Thao', 'Túi Xách Du Lịch BAMOZO Kiểu Dáng Thể Thao', 13, 1, 'Local Brand', '<p class=\"irIKAp\" style=\"line-height:2;\">*** ĐẶC ĐIỂM NỔI BẬT CỦA TÚI XÁCH DU LỊCH BAMOZO THỜI TRANG</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Túi xách du lịch size lớn có ngăn để giày riêng - chống thấm nước đa năng cao cấp</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Túi du lịch đa năng chống nước đựng đồ cá nhân, đồ du lịch tiện dụng gọn gàng.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Túi xách nhiều ngăn, gài được vào vali rất tiện ạ, khi không dùng đến gấp lại cũng gọn nhẹ.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Chất liệu: Nylon.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Kích thước: 50*21*28 cm</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">- Màu sắc: HỒNG, ĐEN, BẠC, XANH, XÁM.</p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\"> </p>\r\n<p class=\"irIKAp\" style=\"line-height:2;\">#tuidulich #tuixachdulich #tuidulichdanang #tuidulichnbam #tuidulichnu #tuidungdodulich #tuididulich #tuixachdulichnu #balodulich #tuidanang #tuibigsize #tuitapgym #tuidungdo #thoitrang #tui #balo</p>', 299000, 199000, 83, '[\"11\"]', 1, 1, NULL, 0, '2023-01-25 09:17:27', '2023-01-25 09:18:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'img/giftbox.png',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(4, 1, 'assets/uploads/product/202301242150051.jfif', '2023-01-24 14:50:05', '2023-01-24 14:50:05'),
(5, 1, 'assets/uploads/product/202301242150052.jfif', '2023-01-24 14:50:05', '2023-01-24 14:50:05'),
(6, 1, 'assets/uploads/product/202301242150053.jfif', '2023-01-24 14:50:05', '2023-01-24 14:50:05'),
(7, 1, 'assets/uploads/product/202301242150054.jfif', '2023-01-24 14:50:05', '2023-01-24 14:50:05'),
(8, 2, 'assets/uploads/product/202301242208281.jfif', '2023-01-24 15:08:28', '2023-01-24 15:08:28'),
(9, 2, 'assets/uploads/product/202301242208292.jfif', '2023-01-24 15:08:29', '2023-01-24 15:08:29'),
(10, 2, 'assets/uploads/product/202301242208293.jfif', '2023-01-24 15:08:29', '2023-01-24 15:08:29'),
(11, 3, 'assets/uploads/product/202301242216131.png', '2023-01-24 15:16:13', '2023-01-24 15:16:13'),
(12, 3, 'assets/uploads/product/202301242216132.jfif', '2023-01-24 15:16:13', '2023-01-24 15:16:13'),
(13, 3, 'assets/uploads/product/202301242216133.jfif', '2023-01-24 15:16:13', '2023-01-24 15:16:13'),
(14, 3, 'assets/uploads/product/202301242216134.jfif', '2023-01-24 15:16:13', '2023-01-24 15:16:13'),
(15, 4, 'assets/uploads/product/202301242223051.jfif', '2023-01-24 15:23:05', '2023-01-24 15:23:05'),
(16, 4, 'assets/uploads/product/202301242223052.jfif', '2023-01-24 15:23:05', '2023-01-24 15:23:05'),
(17, 4, 'assets/uploads/product/202301242223053.jfif', '2023-01-24 15:23:05', '2023-01-24 15:23:05'),
(18, 5, 'assets/uploads/product/202301242228261.jfif', '2023-01-24 15:28:26', '2023-01-24 15:28:26'),
(19, 5, 'assets/uploads/product/202301242228262.jfif', '2023-01-24 15:28:26', '2023-01-24 15:28:26'),
(20, 6, 'assets/uploads/product/202301242249171.jfif', '2023-01-24 15:49:17', '2023-01-24 15:49:17'),
(21, 6, 'assets/uploads/product/202301242249172.jfif', '2023-01-24 15:49:17', '2023-01-24 15:49:17'),
(22, 6, 'assets/uploads/product/202301242249183.jfif', '2023-01-24 15:49:18', '2023-01-24 15:49:18'),
(23, 6, 'assets/uploads/product/202301242249184.jfif', '2023-01-24 15:49:18', '2023-01-24 15:49:18'),
(24, 7, 'assets/uploads/product/202301242252581.jfif', '2023-01-24 15:52:58', '2023-01-24 15:52:58'),
(25, 7, 'assets/uploads/product/202301242252582.jfif', '2023-01-24 15:52:58', '2023-01-24 15:52:58'),
(26, 7, 'assets/uploads/product/202301242252583.jfif', '2023-01-24 15:52:58', '2023-01-24 15:52:58'),
(27, 7, 'assets/uploads/product/202301242252584.jfif', '2023-01-24 15:52:58', '2023-01-24 15:52:58'),
(28, 8, 'assets/uploads/product/202301242256261.jfif', '2023-01-24 15:56:26', '2023-01-24 15:56:26'),
(29, 8, 'assets/uploads/product/202301242256262.jfif', '2023-01-24 15:56:26', '2023-01-24 15:56:26'),
(30, 8, 'assets/uploads/product/202301242256263.jfif', '2023-01-24 15:56:26', '2023-01-24 15:56:26'),
(31, 8, 'assets/uploads/product/202301242256264.jfif', '2023-01-24 15:56:26', '2023-01-24 15:56:26'),
(32, 9, 'assets/uploads/product/202301242300461.jfif', '2023-01-24 16:00:46', '2023-01-24 16:00:46'),
(33, 9, 'assets/uploads/product/202301242300462.jfif', '2023-01-24 16:00:46', '2023-01-24 16:00:46'),
(34, 9, 'assets/uploads/product/202301242300463.jfif', '2023-01-24 16:00:46', '2023-01-24 16:00:46'),
(35, 9, 'assets/uploads/product/202301242300474.jfif', '2023-01-24 16:00:47', '2023-01-24 16:00:47'),
(36, 10, 'assets/uploads/product/202301242302331.jfif', '2023-01-24 16:02:33', '2023-01-24 16:02:33'),
(37, 10, 'assets/uploads/product/202301242302332.jfif', '2023-01-24 16:02:33', '2023-01-24 16:02:33'),
(38, 10, 'assets/uploads/product/202301242302333.jfif', '2023-01-24 16:02:33', '2023-01-24 16:02:33'),
(39, 10, 'assets/uploads/product/202301242302334.jfif', '2023-01-24 16:02:33', '2023-01-24 16:02:33'),
(40, 11, 'assets/uploads/product/202301251454261.jfif', '2023-01-25 07:54:26', '2023-01-25 07:54:26'),
(41, 11, 'assets/uploads/product/202301251454262.jfif', '2023-01-25 07:54:26', '2023-01-25 07:54:26'),
(42, 11, 'assets/uploads/product/202301251454273.jfif', '2023-01-25 07:54:27', '2023-01-25 07:54:27'),
(43, 11, 'assets/uploads/product/202301251454274.jfif', '2023-01-25 07:54:27', '2023-01-25 07:54:27'),
(44, 12, 'assets/uploads/product/202301251500011.jfif', '2023-01-25 08:00:01', '2023-01-25 08:00:01'),
(45, 12, 'assets/uploads/product/202301251500012.jfif', '2023-01-25 08:00:01', '2023-01-25 08:00:01'),
(46, 13, 'assets/uploads/product/202301251502331.jfif', '2023-01-25 08:02:33', '2023-01-25 08:02:33'),
(47, 13, 'assets/uploads/product/202301251502332.jfif', '2023-01-25 08:02:33', '2023-01-25 08:02:33'),
(48, 13, 'assets/uploads/product/202301251502333.jfif', '2023-01-25 08:02:33', '2023-01-25 08:02:33'),
(55, 16, 'assets/uploads/product/202301251520401.jfif', '2023-01-25 08:20:40', '2023-01-25 08:20:40'),
(56, 16, 'assets/uploads/product/202301251520402.png', '2023-01-25 08:20:40', '2023-01-25 08:20:40'),
(57, 16, 'assets/uploads/product/202301251520413.png', '2023-01-25 08:20:41', '2023-01-25 08:20:41'),
(61, 18, 'assets/uploads/product/202301251525311.jpg', '2023-01-25 08:25:31', '2023-01-25 08:25:31'),
(62, 18, 'assets/uploads/product/202301251525312.jpg', '2023-01-25 08:25:31', '2023-01-25 08:25:31'),
(63, 18, 'assets/uploads/product/202301251525313.jpg', '2023-01-25 08:25:31', '2023-01-25 08:25:31'),
(64, 19, 'assets/uploads/product/202301251527421.png', '2023-01-25 08:27:42', '2023-01-25 08:27:42'),
(65, 19, 'assets/uploads/product/202301251527422.png', '2023-01-25 08:27:42', '2023-01-25 08:27:42'),
(66, 19, 'assets/uploads/product/202301251527423.png', '2023-01-25 08:27:42', '2023-01-25 08:27:42'),
(70, 14, 'assets/uploads/product/202301251534541.jpg', '2023-01-25 08:34:54', '2023-01-25 08:34:54'),
(71, 14, 'assets/uploads/product/202301251534542.png', '2023-01-25 08:34:55', '2023-01-25 08:34:55'),
(72, 14, 'assets/uploads/product/202301251534553.png', '2023-01-25 08:34:55', '2023-01-25 08:34:55'),
(73, 17, 'assets/uploads/product/202301251537151.png', '2023-01-25 08:37:15', '2023-01-25 08:37:15'),
(74, 17, 'assets/uploads/product/202301251537152.png', '2023-01-25 08:37:15', '2023-01-25 08:37:15'),
(75, 17, 'assets/uploads/product/202301251537153.png', '2023-01-25 08:37:15', '2023-01-25 08:37:15'),
(76, 15, 'assets/uploads/product/202301251545231.jpg', '2023-01-25 08:45:23', '2023-01-25 08:45:23'),
(77, 15, 'assets/uploads/product/202301251545232.jpg', '2023-01-25 08:45:23', '2023-01-25 08:45:23'),
(78, 15, 'assets/uploads/product/202301251545233.jpg', '2023-01-25 08:45:23', '2023-01-25 08:45:23'),
(83, 20, 'assets/uploads/product/202301251548132.png', '2023-01-25 08:48:13', '2023-01-25 08:48:13'),
(84, 20, 'assets/uploads/product/202301251548133.png', '2023-01-25 08:48:13', '2023-01-25 08:48:13'),
(85, 20, 'assets/uploads/product/202301251549081.png', '2023-01-25 08:49:08', '2023-01-25 08:49:08'),
(86, 21, 'assets/uploads/product/202301251617271.jfif', '2023-01-25 09:17:27', '2023-01-25 09:17:27');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `profile_users`
--

CREATE TABLE `profile_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `profile_users`
--

INSERT INTO `profile_users` (`id`, `user_id`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 1, '0909888999', 'Quận 8, TP.HCM', NULL, '2023-01-24 16:04:55'),
(2, 2, '0918938851', 'Quận 1, TP.HCM', NULL, '2023-01-24 14:32:40'),
(3, 3, '0123456789', 'abc acb abb', NULL, NULL),
(4, 4, '0123456789', 'abc acb acb', NULL, NULL),
(5, 5, '0123456789', 'abc acb add', NULL, NULL),
(6, 6, '0123456789', 'abc acb aaa', NULL, NULL),
(7, 7, '0123456789', 'abc acb adb', NULL, NULL),
(8, 8, '0123456789', 'acc bcc dcc', NULL, NULL),
(9, 9, '0123456789', 'acb agb abg', NULL, NULL),
(10, 10, '0123456789', 'acb agb abg aff', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `stars_rated` tinyint(4) NOT NULL,
  `user_review` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sellers`
--

CREATE TABLE `sellers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `identity_card` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `store_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'img/logoStore.png',
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sellers`
--

INSERT INTO `sellers` (`id`, `user_id`, `name`, `identity_card`, `store_name`, `slug`, `logo`, `address`, `phone`, `approved`, `created_at`, `updated_at`) VALUES
(1, 2, 'Nguyễn Văn A', '01234567891', 'Fashion One', 'fashion-one', 'img/logoStore.png', 'Quận 1, TP.HCM', '0918938851', 1, '2023-01-20 08:50:15', '2023-01-24 14:33:33'),
(2, 3, 'Seller 2', '01234567892', 'Store Seller 2', 'store-seller-2', 'img/logoStore.png', 'abc Q.2', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(3, 4, 'Seller 3', '01234567893', 'Store Seller 3', 'store-seller-3', 'img/logoStore.png', 'abc Q.3', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(4, 4, 'Seller 4', '01234567894', 'Store Seller 4', 'store-seller-4', 'img/logoStore.png', 'abc Q.4', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(5, 5, 'Seller 5', '01234567895', 'Store Seller 5', 'store-seller-5', 'img/logoStore.png', 'abc Q.5', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(6, 6, 'Seller 6', '01234567896', 'Store Seller 6', 'store-seller-6', 'img/logoStore.png', 'abc Q.6', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(7, 7, 'Seller 7', '01234567897', 'Store Seller 7', 'store-seller-7', 'img/logoStore.png', 'abc Q.7', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(8, 8, 'Seller 8', '01234567898', 'Store Seller 8', 'store-seller-8', 'img/logoStore.png', 'abc Q.8', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(9, 9, 'Seller 9', '01234567899', 'Store Seller 9', 'store-seller-9', 'img/logoStore.png', 'abc Q.9', '0123456789', 1, '2023-01-20 08:50:15', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` tinyint(4) NOT NULL DEFAULT 0,
  `id_social` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_login` tinyint(4) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `active_status` tinyint(1) NOT NULL DEFAULT 0,
  `avatar` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'default-avatar.png',
  `dark_mode` tinyint(1) NOT NULL DEFAULT 0,
  `messenger_color` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '#2180f3'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `id_social`, `type_login`, `remember_token`, `created_at`, `updated_at`, `active_status`, `avatar`, `dark_mode`, `messenger_color`) VALUES
(1, 'Admin', 'admin@gmail.com', '2023-01-20 08:43:57', '$2y$10$VRViIq.faN8xvmETtqOd.et5r4V.JkUXAoVDWjbpr6/BrBW1dIaca', 2, NULL, 0, 'mtacPM0sqq9xCgwLn79V7dpb8VcMReKrQZKVZi6TaMDrkUdOQnzo0s0sPiOc', '2023-01-20 08:43:58', '2023-01-24 16:04:54', 0, 'default-avatar.png', 0, '#2180f3'),
(2, 'Nguyễn Hoa Bưu', 'seller1@gmail.com', '2023-01-20 08:43:57', '$2y$10$oYn/xBLUlswZXs6g61js8O1nUd/mnQ.PzW33nIXKQMyIbkAU5uqpC', 1, NULL, 0, 'KFrZUPcGxGx4YQt68V4J7K6HieAXVTn7aNEosDgg6Kmn8hMXKu7ZQwgCTlB3', '2023-01-20 08:43:58', '2023-01-24 15:25:17', 0, 'default-avatar.png', 0, '#2180f3'),
(3, 'Prof. Jerald Rempel DVM', 'seller2@gmail.com', '2023-01-20 08:43:57', '$2y$10$QTH5jRI/C61qfBucRE/hq.1jTXDW/3hpskMRiz9yVHJcUJY1Ig/Wi', 1, NULL, 0, '29qhny1kZdI0oxs1JIZqb8hSjroPqosXE50BjpwWVjr9bzHMVmYCfeWiMy1B', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(4, 'Milan Maggio', 'seller3@gmail.com', '2023-01-20 08:43:57', '$2y$10$56z8IIUWquT65SoNlqa.ReH.0dwY8nsrkIV.93xEFchC3qJpGaXPO', 1, NULL, 0, '0OFlI2IIOg', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(5, 'Franz Johns', 'seller4@gmail.com', '2023-01-20 08:43:57', '$2y$10$F0Q4Wx770ZR/QD5o8bSimuQXm/6FxLa51Eh.kb.PVJ2bUYq3a228a', 1, NULL, 0, 'EszL1VcWJc', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(6, 'Randy O\'Conner', 'seller5@gmail.com', '2023-01-20 08:43:57', '$2y$10$S.sCEjLlhzzKFfWTt7vCRek0aB3iRFNZX5FfloFbLE6kYh/ya70su', 1, NULL, 0, 'Qx6kmZjXu0', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(7, 'Dr. Flo Beahan I', 'seller6@gmail.com', '2023-01-20 08:43:57', '$2y$10$jUU6uIK5QA8RGBehTOnY/etyVq29MeS9CQc6VG9/hGfpoAgubRAHq', 1, NULL, 0, 'U5WhvOeIdg', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(8, 'Jolie McClure', 'seller7@gmail.com', '2023-01-20 08:43:57', '$2y$10$1IjPWf.Xp9SttcPmQjn86eAgyaL8MtjLaN/vaA2phyAbizU8CqORq', 1, NULL, 0, 'UbhZHVYgMn', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(9, 'Neha Marvin', 'seller8@gmail.com', '2023-01-20 08:43:57', '$2y$10$b2e8eX5GjeK51tb7ZYZWZ.ruEnr7fF4c/Cf6Kui148B1F4dFBvlVa', 1, NULL, 0, 'yk4xLkfAxu', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(10, 'Kale McLaughlin', 'seller9@gmail.com', '2023-01-20 08:43:57', '$2y$10$oy4V9G8rXfGtB7PLJRhr9OccKbhpeiRfiZemTS0cQs7XojKYcPo4G', 0, NULL, 0, 'PskP0lBIvC', '2023-01-20 08:43:58', '2023-01-24 16:04:21', 0, 'default-avatar.png', 0, '#2180f3'),
(11, 'Duy Nguyễn', 'nguyenduy01645@gmail.com', '2023-01-21 14:26:21', 'eyJpdiI6Imd1VUZiK0paeTltczZ6UTdneEFpV2c9PSIsInZhbHVlIjoidHF4WCtSanJCREhrejFZdlFkTTc5UT09IiwibWFjIjoiMWY3NWI1ZWJjYzBhMWY1ODdmZDBiN2U1YTM0ZGZiNzQzZTEwMTFjYmI4MGE5YTdlMjRlOGQ5NTMzMzRiYTk0MCIsInRhZyI6IiJ9', 0, '117305488797010910257', 1, NULL, '2023-01-21 14:26:21', '2023-01-21 14:26:21', 0, 'default-avatar.png', 0, '#2180f3');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `ch_favorites`
--
ALTER TABLE `ch_favorites`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ch_messages`
--
ALTER TABLE `ch_messages`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ontologies`
--
ALTER TABLE `ontologies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_bill_id_unique` (`bill_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_seller_id_foreign` (`seller_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `profile_users`
--
ALTER TABLE `profile_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profile_users_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sellers_store_name_unique` (`store_name`),
  ADD KEY `sellers_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_id_social_unique` (`id_social`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `ontologies`
--
ALTER TABLE `ontologies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT cho bảng `profile_users`
--
ALTER TABLE `profile_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `profile_users`
--
ALTER TABLE `profile_users`
  ADD CONSTRAINT `profile_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `sellers`
--
ALTER TABLE `sellers`
  ADD CONSTRAINT `sellers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
