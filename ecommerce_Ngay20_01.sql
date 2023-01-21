-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 21, 2023 lúc 01:43 PM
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
(2, 'color', '#008080', 1, '2022-12-18 09:27:02', '2023-01-01 05:44:44'),
(4, 'dimension', '3x12m', 1, '2022-12-18 10:59:51', '2022-12-18 10:59:51'),
(5, 'dimension', '12cm', 1, '2022-12-18 11:03:44', '2022-12-18 11:03:44'),
(6, 'size', 'XL', 1, '2022-12-18 11:31:52', '2022-12-18 11:31:52'),
(7, 'memory', '128GB', 1, '2022-12-18 12:07:15', '2022-12-18 12:10:59'),
(9, 'volume', '1 m &#178;', 1, '2022-12-18 12:22:48', '2022-12-19 08:30:00'),
(10, 'volume', '2m &#178;', 1, '2022-12-19 08:37:29', '2022-12-19 08:37:29'),
(11, 'color', '#400040', 1, '2023-01-01 05:44:37', '2023-01-01 05:44:37');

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
(1, 'Samsung', 'sam-sung', 1, '2022-11-12 18:27:06', '2022-12-10 02:09:25'),
(2, 'Apple', 'apple-1', 1, '2022-12-10 11:07:19', '2022-12-10 11:07:37');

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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `popular` tinyint(4) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `meta_description` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `meta_keywords` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `description`, `status`, `popular`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, 'Thể loại 1', 'the-loai-1', NULL, 'Mô tả 1', 1, 0, 'meta_title 1', 'meta_description1', 'hashtag,hashtag1', '2022-11-12 18:18:04', '2022-11-12 18:18:04'),
(2, 'Thể loại 2', 'the-loai-2', NULL, 'Mô tả 2', 1, 0, 'meta_title 2', 'meta_description2', 'hashtag,hashtag2', '2022-11-12 18:18:04', '2022-11-12 18:18:04'),
(5, 'Thể loại 5', 'the-loai-5', NULL, 'Mô tả 5', 1, 0, 'meta_title 5', 'meta_description5', 'hashtag,hashtag5', '2022-11-12 18:18:05', '2022-12-10 11:06:31'),
(8, 'Thể loại 8', 'the-loai-8', NULL, 'Mô tả 8', 0, 0, 'meta_title 8', 'meta_description8', 'hashtag,hashtag8', '2022-11-12 18:18:05', '2022-11-12 18:18:05'),
(9, 'Thể loại 9', 'the-loai-9', NULL, 'Mô tả 9', 0, 0, 'meta_title 9', 'meta_description9', 'hashtag,hashtag9', '2022-11-12 18:18:05', '2022-11-12 18:18:05'),
(10, 'Thể loại 10', 'the-loai-10', NULL, 'Mô tả 10', 0, 0, 'meta_title 10', 'meta_description10', 'hashtag,hashtag10', '2022-11-12 18:18:05', '2022-11-12 18:18:05'),
(11, 'The loai 12', '12', NULL, 'aaaaaaaaaaaaa00000000000000000000000000000000000000000', 1, 1, 'a', 'a', 'aaaaaaaaa', '2022-12-03 11:44:51', '2022-12-10 02:19:09'),
(12, 'Thời trang', 'thoitrang', '20230121193249.jpg', 'quần áo', 1, 0, '', '', '', '2023-01-21 12:32:49', '2023-01-21 12:32:49');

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

--
-- Đang đổ dữ liệu cho bảng `ch_favorites`
--

INSERT INTO `ch_favorites` (`id`, `user_id`, `favorite_id`, `created_at`, `updated_at`) VALUES
(54171991, 1, 2, '2022-12-31 02:38:38', '2022-12-31 02:38:38'),
(57173709, 8, 1, '2022-12-31 07:10:54', '2022-12-31 07:10:54');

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

--
-- Đang đổ dữ liệu cho bảng `ch_messages`
--

INSERT INTO `ch_messages` (`id`, `type`, `from_id`, `to_id`, `body`, `attachment`, `seen`, `created_at`, `updated_at`) VALUES
(1770128969, 'user', 2, 1, 'Ban can giup gi', NULL, 1, '2022-12-31 02:36:22', '2022-12-31 02:36:22'),
(1821434978, 'user', 4, 8, 'hi', NULL, 0, '2023-01-16 14:29:09', '2023-01-16 14:29:09'),
(1950997431, 'user', 9, 8, 'hi', NULL, 0, '2023-01-19 10:23:01', '2023-01-19 10:23:01'),
(2058479819, 'user', 8, 1, 'he', NULL, 1, '2023-01-01 07:34:39', '2023-01-01 07:52:17'),
(2074248365, 'user', 8, 1, '', '{\"new_name\":\"5e02aa3e-63de-4396-983f-2d47e6ee2410.jpg\",\"old_name\":\"samsung-galaxy-watch-4-40mm-lte.jpg\"}', 1, '2023-01-01 08:16:00', '2023-01-01 08:18:42'),
(2092904674, 'user', 8, 1, 'alo', NULL, 1, '2023-01-01 07:52:02', '2023-01-01 07:52:17'),
(2114399741, 'user', 8, 1, 'HELLO', NULL, 1, '2023-01-01 07:20:54', '2023-01-01 07:52:17'),
(2324503708, 'user', 4, 4, 'jl,hjl', NULL, 1, '2023-01-18 14:05:59', '2023-01-18 14:06:00'),
(2344673017, 'user', 4, 10, 'hi', NULL, 0, '2023-01-18 14:06:40', '2023-01-18 14:06:40'),
(2359999116, 'user', 1, 2, 'hi', NULL, 1, '2022-12-31 02:36:08', '2022-12-31 02:36:11'),
(2449747857, 'user', 8, 4, 'hello', NULL, 1, '2023-01-01 05:31:28', '2023-01-16 14:28:39'),
(2462443484, 'user', 9, 7, 'gnmf n', NULL, 0, '2023-01-19 10:23:38', '2023-01-19 10:23:38'),
(2530700651, 'user', 2, 1, 'dau r', NULL, 1, '2022-12-31 02:38:00', '2022-12-31 02:38:00'),
(2554941044, 'user', 8, 4, 'h', NULL, 1, '2023-01-01 07:34:24', '2023-01-16 14:28:39'),
(2568335177, 'user', 1, 2, 'Hi seller', NULL, 1, '2022-12-31 02:35:03', '2022-12-31 02:36:11');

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
(13, '2014_10_12_000000_create_users_table', 1),
(14, '2014_10_12_100000_create_password_resets_table', 1),
(15, '2019_08_19_000000_create_failed_jobs_table', 1),
(16, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(17, '2022_11_04_082519_create_categories_table', 1),
(18, '2022_11_09_135638_create_products_table', 1),
(19, '2022_11_11_083421_create_sellers_table', 1),
(20, '2022_11_11_125714_create_brands_table', 1),
(21, '2022_11_12_085637_create_product_images_table', 1),
(22, '2022_11_18_122013_create_colors_table', 1),
(23, '2022_11_18_131301_create_product_colors_table', 1),
(24, '2022_11_20_133019_create_profile_users_table', 1),
(25, '2022_12_18_141404_create_attributes_table', 2),
(26, '2022_12_18_142431_create_product_attributes_table', 2),
(27, '2022_12_23_085144_create_carts_table', 3),
(28, '2022_12_25_094033_create_orders_table', 4),
(29, '2022_12_26_100404_create_order_items_table', 5),
(30, '2022_12_31_999999_add_active_status_to_users', 6),
(31, '2022_12_31_999999_add_avatar_to_users', 6),
(32, '2022_12_31_999999_add_dark_mode_to_users', 6),
(33, '2022_12_31_999999_add_messenger_color_to_users', 6),
(34, '2022_12_31_999999_create_favorites_table', 6),
(35, '2022_12_31_999999_create_messages_table', 6),
(39, '2023_01_11_133404_create_ratings_table', 7),
(40, '2023_01_14_151934_create_ontologies_table', 8);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ontologies`
--

CREATE TABLE `ontologies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ask` varchar(255) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `answer` longtext COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ontologies`
--

INSERT INTO `ontologies` (`id`, `ask`, `answer`, `created_at`, `updated_at`) VALUES
(2, 'bán gì', '[\"Đây là sàn thương mại điện tử, nơi các nhà bán hàng bán các sản phẩm đa dạng khác nhau như là: điện thoại, quần áo,...\"]', NULL, NULL),
(3, 'Mua hàng, đặt hàng', '[\"Khi cần mua hàng, bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần mua → Ấn thanh toán → Điền các thông tin về địa chỉ giao hàng và chọn phương thức thanh toán → Ấn đặt hàng. \"]', NULL, NULL),
(4, 'Chăm sóc, hỗ trợ', '[\"Nếu có bất kỳ vấn đề gì cần trao đổi quý khách có thể liên hệ hotline 0937 435 006. Chân thành cảm ơn quý khách!\"]', NULL, NULL),
(5, 'Đánh giá, bình luận', '[\"Bạn có thể đánh giá sao và bình luận về sản phẩm bạn đã mua bằng cách ấn vào sản phẩm muốn đánh giá → chọn mục review → Nhập đánh giá và ấn nút gửi.\"]', NULL, NULL),
(6, 'Nâng cấp thành nhà bán hàng, muốn bán hàng', '[\"Để đăng ký nhà bán hàng, bạn nhấp vào tên của tài khoản → Đăng ký bán hàng  Nhập các thông tin đăng ký → ấn nút gửi.\"]', NULL, NULL),
(7, 'Thanh toán', '[\"Có 2 hình thức thanh toán là:\nThanh toán khi nhận hàng (COD)\nThanh toán online\n\"]', NULL, NULL),
(8, 'tiền mặt, COD, thanh toán khi nhận hàng', '[\"Cửa hàng có hỗ trợ hình thức thanh toán khi nhận hàng\"]', NULL, NULL),
(9, 'online, thẻ, ngân hàng', '[\"Bạn có thể thanh toán bằng thẻ của các ngân hàng như Agribank, Vietcombank, Vietinbank, ACB, VISA/MASTER, SacomBank, Techcombank,…\"]', NULL, NULL),
(10, 'Tạo tài khoản, đăng ký', '[\"Khi cần đăng ký tài khoản, bạn nhấn vào biểu tượng đăng ký và điền các thông tin để đăng ký tài khoản → Cửa hàng sẽ gửi mail đến địa chỉ bạn đã đăng ký, khi bạn ấn xác nhận sẽ đăng ký tài khoản thành công.\"]', NULL, NULL),
(11, 'đăng nhập', '[\"Bạn nhấn vào biểu tượng đăng nhập → Điền Email và password để đăng nhập. Bạn cũng có thể đăng nhập bằng tài khoản Facebook hoặc Google.\"]', NULL, NULL),
(12, 'quên mật khẩu', '[\"Bạn nhấn vào biểu tượng đăng nhập → Chọn quên mật khẩu → Điền Email để lấy lại mật khẩu → Cửa hàng sẽ gửi mail đến địa để bạn ấn xác nhận và đặt lại mật khẩu mới.\"]', NULL, NULL),
(13, 'đổi mật khẩu', '[\"Để đổi mật khẩu, bạn nhấp vào tên của tài khoản → Thông tin tài khoản → Đổi mật khẩu.\"]', NULL, NULL),
(14, 'tình trạng đơn hàng', '[\"Sau khi mua hàng, bạn có thể theo dõi tình trạng đơn hàng bằng cách nhấn vào biểu tượng giỏ hàng → Chọn tab tình trạng đơn hàng\"]', NULL, NULL),
(15, 'tìm kiếm', '[\"Bạn nhập từ khóa tìm kiếm trên thanh tìm kiếm.Ngoài ra quý khách có thể tìm kiếm theo loại sản phẩm.\"]', NULL, NULL),
(16, 'thêm sản phẩm', '[\"Bạn chọn sản phẩm cần thêm và ấn vào chi tiết sản phẩm → Chọn số lượng (và các thông tin khách,..) → Chọn thêm vào giỏ hàng.\"]', NULL, NULL),
(17, 'cập nhật sản phẩm, sửa sản phẩm, chỉnh sản phẩm', '[\"Bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần chỉnh số lượng → Chỉnh số lượng.\"]', NULL, NULL),
(18, 'xóa sản phẩm', '[\"Bạn nhấn vào biểu tượng giỏ hàng → Chọn sản phẩm cần xóa → Ấn nút xóa.\"]', NULL, NULL),
(19, 'loại sản phẩm, loại hàng', '[\"Cửa hàng bao gồm các loại hàng như quần áo, thiết bị điện tử, mỹ phẩm, đồ gia dụng, bách hóa,… Chọn loại sản phẩm cần xem để xem tất cả các sản phẩm thuộc loại sản phẩm đó\"]', NULL, NULL),
(20, 'nhắn tin, trò chuyện, trao đổi', '[\"Bạn chọn biểu tượng tin nhắn → Chọn người cần nhắn và nhắn tin.\"]', NULL, NULL),
(21, 'cập nhật thông tin, sửa sản thông tin, chỉnh thông tin, cập nhật tài khoản, sửa sản tài khoản, chỉnh tài khoản', '[\"Để cập nhật thông tin tài khoản, bạn nhấp vào tên của tài khoản → Thông tin tài khoản → Chọn thông tin cần cập nhật → Ấn xác nhận.\"]', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bill_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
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

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `bill_id`, `user_id`, `name`, `email`, `phone`, `address`, `city`, `ward`, `message`, `price`, `payed`, `created_at`, `updated_at`) VALUES
(11, '16722374047124455318', 8, 'Thái Phan Quang', 'csev@umich.edu', '0937435006', '12 Nguyễn Trãi Q.7', 'Cần Thơ', 'Huyện Lai Vung', 'fdsfsfdsfsdf', 120000000, 0, '2022-12-28 07:23:25', '2023-01-07 07:12:33'),
(19, '167292999912958891138', 8, 'Thái Phan Quang', 'arirator120@gmail.com', '1236123102', '12 Nguyễn Trãi Q.7', 'Đắk Lắk', 'Huyện Đồng Phú', 'ádadsdsadsada', 30000000, 0, '2023-01-05 07:46:39', '2023-01-05 07:46:39'),
(20, '16731031428377138878', 8, 'Thái Phan Quang', 'thaiphan1912@gmail.com', '0937435006', '12 Nguyễn Trãi Q.7', 'Bình Phước', 'Huyện Dăk Mil', 'ádasdsadas', 10110000, 0, '2023-01-07 07:52:22', '2023-01-07 09:20:29'),
(22, '16731709789049304338', 8, 'Thai Phan', 'thai@gmail.com', '0937435006', '12 Nguyễn Trãi Q.3', 'Bạc Liêu', 'Huyện Lấp Vò', 'ádasdsad', 10110000, 0, '2023-01-08 02:42:58', '2023-01-08 02:42:58'),
(23, '167318660018481865148', 8, 'Thai Phan', 'umsi@umich.edu', '0312345687', '12 Nguyễn Trãi Q.5', 'Đồng Tháp', 'Huyện Hòa Bình', 'ưedwqadawda', 11210000, 0, '2023-01-08 07:03:20', '2023-01-08 07:03:20'),
(24, '16740503016167287744', 4, 'Nguyễn Thanh Duy', 'd@gmail.com', '0918938852', 'Quận 7', 'An Giang', 'Thành phố Long Xuyên', NULL, 139000, 0, '2023-01-18 13:58:21', '2023-01-18 13:58:21'),
(25, '167405200616468757934', 4, 'Note 10', 'admin@gmail.com', '0918938852', 'Quận 7', 'An Giang', 'Thành phố Long Xuyên', 'KAak', 1000000, 0, '2023-01-18 14:26:46', '2023-01-18 14:26:46'),
(26, '1674117117139816549', 9, 'Nguyễn Thanh Duy', 'nguyenduy01645@gmail.com', '0918938852', 'Q7, HCM', 'An Giang', 'Thành phố Long Xuyên', NULL, 1000110, 0, '2023-01-19 08:31:57', '2023-01-19 08:31:57'),
(27, '167412258620672505239', 9, 'Duy', 'nguyenduy01645@gmail.com', '0918938852', 'Q7, HCM', 'An Giang', 'Thành phố Long Xuyên', '1561', 1170000, 0, '2023-01-19 10:03:07', '2023-01-19 10:03:07'),
(28, '16741226625447236319', 9, 'Duy', 'admin@gmail.com', '0918938852', 'Q7, HCM', 'An Giang', 'Thành phố Long Xuyên', 'hj,hj,', 235000, 0, '2023-01-19 10:04:22', '2023-01-19 10:04:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `chosen_attribute` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`chosen_attribute`)),
  `process_status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `qty`, `chosen_attribute`, `process_status`, `created_at`, `updated_at`) VALUES
(10, 11, 9, 12, '[\"2\",\"6\",\"4\",\"7\",\"9\"]', 3, '2022-12-28 07:23:25', '2023-01-08 01:40:55'),
(20, 19, 9, 3, '[\"2\",\"4\",\"7\"]', 0, '2023-01-05 07:46:39', '2023-01-05 07:46:39'),
(21, 20, 9, 1, '[\"4\",\"7\"]', 3, '2023-01-07 07:52:22', '2023-01-08 02:24:10'),
(25, 22, 9, 1, '[\"2\",\"4\",\"7\"]', 0, '2023-01-08 02:42:58', '2023-01-08 02:42:58'),
(26, 22, 6, 1, '[]', 0, '2023-01-08 02:42:58', '2023-01-08 02:42:58'),
(27, 23, 6, 1, '[]', 0, '2023-01-08 07:03:20', '2023-01-08 07:03:20'),
(28, 23, 9, 1, '[\"11\",\"4\",\"7\"]', 3, '2023-01-08 07:03:20', '2023-01-08 07:11:26'),
(29, 23, 3, 1, '[]', 0, '2023-01-08 07:03:20', '2023-01-08 07:03:20'),
(30, 24, 4, 1, '[\"4\"]', 3, '2023-01-18 13:58:21', '2023-01-18 14:04:15'),
(31, 25, 12, 1, '[\"2\"]', 3, '2023-01-18 14:26:46', '2023-01-18 14:32:10'),
(32, 26, 12, 1, '[\"2\"]', 3, '2023-01-19 08:31:57', '2023-01-19 08:34:02'),
(34, 27, 14, 1, '[\"5\"]', 0, '2023-01-19 10:03:07', '2023-01-19 10:03:07'),
(35, 27, 12, 1, '[\"2\"]', 0, '2023-01-19 10:03:07', '2023-01-19 10:03:07'),
(36, 28, 8, 1, '[]', 0, '2023-01-19 10:04:22', '2023-01-19 10:04:22');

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
  `attributes` longtext COLLATE utf8_unicode_ci NOT NULL,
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
(3, 'iPhone 13', 'iPhone 13', 1, 4, 'Samsung', 'aaaaaaaaaaaaa000000000000000000000000000000000000000000000000011111111111111sdfsadsasdsadsadsadsadasdsadasdsadsa', 1200000, 1100000, 8, '', 1, 1, 'aaaaaaaaa', 0, '2022-12-05 14:21:14', '2023-01-08 07:03:20'),
(4, 'Quan ao the thao nam', 'Quan ao the thao nam 12cm', 2, 5, 'Samsung', '<p>Nhung lua</p>', 149000, 139000, 117, '[\"4\"]', 1, 1, 'Yeah', 1, '2022-12-04 14:21:21', '2023-01-18 14:25:34'),
(6, 'Ao so mi nam', 'Ao so mi nam', 2, 4, 'Samsung', '<p>assaassasa</p>', 120000, 110000, 2, '', 1, 0, 'sadsadsada', 2, '2022-12-07 15:49:01', '2023-01-13 10:08:32'),
(8, 'Áo lót', 'Áo lót', 5, 4, 'Samsung', 'assaassasa', 110000, 100000, 13, '', 1, 1, 'sadsadsada', 0, '2022-11-20 15:49:01', '2023-01-19 10:04:22'),
(9, 'IPhone 13 Pro', 'IPhone 13 Pro 128GB 2m ² 1TB', 1, 6, 'Apple', '<p>Sản phẩm siêu đẹp</p>', 120000000, 10000000, 0, '[\"2\",\"11\",\"7\",\"10\"]', 1, 1, '1TB', 0, '2022-12-10 11:05:23', '2023-01-18 06:56:28'),
(12, 'Xa phong thom tho', 'Xa phong thom tho 1 ML', 2, 6, 'Samsung', '<p>dadasdsdsadsad</p>', 1200000, 1000000, 9, '[\"2\",\"11\"]', 1, 0, '1 ML', 2, '2023-01-18 07:07:15', '2023-01-19 10:03:07'),
(14, 'Card bo góc Avatar cute', 'Card bo góc Avatar cute 12cm', 2, 6, 'Samsung', '<p>\"[ RẺ VÔ ĐỊCH] IN ẢNH ÉP PLASTIC 6X9 GIÁ 1k (10 tấm tặng 1 tấm) NHẬN TỪ 30 ẢNH TRỞ LÊN</p>\r\n<p>✔️ Ảnh in bằng chất liệu GIẤY ẢNH CAO CẤP nhập khẩu cho chất lượng cực cao.</p>\r\n<p>✔️ Bề mặt phủ PLASTIC giúp ảnh bền mãi theo thời gian *</p>\r\n<p>Lưu ý :</p>\r\n<p>+ Chất lượng hình ảnh của sản phẩm tuỳ thuộc vào ảnh của quý khách, shop in hình khách gửi sẽ ko chỉnh sửa màu sắc, ánh sáng.</p>\r\n<p>+ Hãy gửi những tấm hình đẹp và rõ nét nhất. ‼️‼️‼️ CÁCH THỨC ĐẶT HÀNG ‼️‼️‼️ </p>\r\n<ol>\r\n<li>Bạn đặt hàng qua Shopee.</li>\r\n<li>Bạn gửi ảnh qua zalo hoặc gmail của shop. -Zalo: 0898772290 - khi gửi bạn tick vào HD để ảnh không bị giảm chất lượng và độ nét. -Gmail: loveboxngocyen@gmail.com - khi gửi bạn ghi chú thêm giúp shop tên Shopee của bạn + kích thước ảnh in</li>\r\n<li>Lưu ý: ảnh tặng thêm quý khách tự chủ động gửi qua nhé, ví dụ khách đặt shopee số lượng 50 ảnh thì gửi zalo là 55 ảnh ( tặng 5 ảnh ), nếu quý khách quên thì shop sẽ tặng ảnh bù vô lần in tiếp theo ạ.</li>\r\n</ol>\r\n<p>----------- Thông Tin Liên Hệ:</p>\r\n<p>+ Địa chỉ: 17 Dân Tộc, Phường Tân Thành, Quận Tân Phú, TPHCM </p>\r\n<p>+ Zalo/ SMS/ Call: 0898772290 or 0705705700 Sau khi in xong chúng tôi sẽ gửi ngay. Không cần phải chờ đợi lâu. !!! IN ẢNH GIÁ RẺ NHẤT LUÔN !!!</p>\r\n<p>----------- #anh6x9 #anhbobop #anhbovi #hinh6x9 #hinhtrangtrisinhnhat #anhsinhnhat #hinhtrangtri #6cmx9cm #6x9cm #anh10x15cm #album #albumanh #inanhchocon #inhinh #inanh1k #inanhgiare #anhplastic #inanh #album #albumanh \"</p>', 190000, 170000, 51, '[\"5\"]', 1, 0, NULL, 0, '2023-01-19 09:37:47', '2023-01-19 10:03:07'),
(16, 'Áo polo', 'Áo polo', 12, 5, 'Apple', '<p>AAAAAAAAAAAAAAAAaavasvd</p>', 120000, 100000, 83, '[\"2\",\"11\",\"6\"]', 1, 0, NULL, 0, '2023-01-21 12:42:15', '2023-01-21 12:43:05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(6, 9, 'assets/uploads/product/202212101805231.jpeg', '2022-12-10 11:05:23', '2022-12-10 11:05:23'),
(9, 12, 'assets/uploads/product/202301181407151.jpg', '2023-01-18 07:07:15', '2023-01-18 07:07:15'),
(13, 14, 'assets/uploads/product/202301191637471.jpg', '2023-01-19 09:37:47', '2023-01-19 09:37:47'),
(14, 14, 'assets/uploads/product/202301191637472.jpg', '2023-01-19 09:37:47', '2023-01-19 09:37:47'),
(15, 14, 'assets/uploads/product/202301191637473.jpg', '2023-01-19 09:37:47', '2023-01-19 09:37:47'),
(18, 16, 'assets/uploads/product/202301211942151.png', '2023-01-21 12:42:15', '2023-01-21 12:42:15'),
(19, 16, 'assets/uploads/product/202301211942162.jpg', '2023-01-21 12:42:16', '2023-01-21 12:42:16');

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
(1, 3, '0909090952', '', NULL, NULL),
(2, 1, '0937435006', 'aaaa Nguyễn Cư Trinh aaaa', '2022-11-26 05:17:09', '2022-11-26 05:49:28'),
(3, 8, '0937435006', '12 Nguyễn Trãi Q.7', '2023-01-01 23:43:19', '2023-01-01 23:49:20'),
(4, 2, '0312345687', '12 Nguyễn Trãi Q.7', '2023-01-02 00:17:18', '2023-01-02 00:17:29'),
(5, 7, '0918938852', 'Quận 7', '2023-01-19 08:57:04', '2023-01-19 08:57:04');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `stars_rated` tinyint(4) NOT NULL,
  `user_review` text COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `product_id`, `stars_rated`, `user_review`, `created_at`, `updated_at`) VALUES
(2, 8, 6, 2, 'Đep quá, phải mua nhiều hơn và ủng hộ shop này.', '2023-01-13 08:25:14', '2023-01-13 10:08:32'),
(3, 2, 6, 2, 'Sản phẩm siêu hiện đại với kiến trúc thời thượng.', '2023-01-13 16:23:43', '2023-01-13 16:23:43'),
(4, 4, 4, 1, 'Hi', '2023-01-18 14:25:02', '2023-01-18 14:25:34'),
(5, 4, 12, 2, 'Hi', '2023-01-18 14:34:10', '2023-01-18 14:34:41');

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
  `logo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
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
(4, 3, 'Thai Phan Quang', '123456789123', 'ML AZ', '', 'assets/uploads/logo/20221127173929.jpg', '123123as assss sw', '123564789', 1, '2022-11-27 10:39:29', '2022-12-03 11:34:59'),
(5, 2, 'Phan Thai', '123456748977', 'Thai Thị', 'thai-thi', 'assets/uploads/logo/20230102092832.jpg', '12 Nguyễn Trãi Q.3', '1234567487', 1, '2022-12-06 05:14:38', '2023-01-02 02:29:00'),
(6, 7, 'Phan Thai', '02123456789', 'DTEcommerce', 'dtecommerce', 'assets/uploads/logo/20230119173746.jpg', '12 Nguyễn Trãi Q.7', '0312345687', 1, '2022-12-10 11:03:03', '2023-01-19 10:37:46');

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
(1, 'Admin Thai Phan', 'admin@gmail.com', '2022-11-01 01:20:18', '$2y$10$PvqY5znI4/lVl9R1ZH2EU.my2a4AsWs60EQQePlXA.kTpZLn9vbmO', 2, NULL, 0, NULL, '2022-11-12 18:17:57', '2023-01-19 14:58:51', 0, '20230119215851.jpg', 0, '#9C27B0'),
(2, 'Duy Nguyễn', 'seller@gmail.com', '2022-11-10 07:47:16', '$2y$10$mFNrtoRmokLASJnMJsYqt.PNUhZTOlk7QS47Psr/3yS6xylAyUKSu', 1, NULL, 0, NULL, '2022-11-12 18:17:57', '2023-01-19 10:46:08', 0, '20230119174608.jpg', 0, '#2180f3'),
(3, 'User', 'user@gmail.com', '2022-11-30 17:58:29', '$2y$10$visjBsj8K6YarbFLb1NGy.y.6kdCXq0TeqQnIjwCo6a/ybWsm8jhq', 1, NULL, 0, NULL, '2022-11-12 18:17:57', '2022-12-10 09:41:28', 0, 'default-avatar.png	', 0, '#2180f3'),
(4, 'Thai', 'arirator120@gmail.com', '2022-12-02 08:33:11', '$2y$10$a8SQABdgkl.eshSf.gqFEusKtVdvOuYGR4Mo15Il666j69zVd78n6', 0, NULL, 0, NULL, '2022-12-10 07:04:42', '2023-01-16 14:29:25', 0, 'default-avatar.png	', 0, '#FF9800'),
(7, 'Thai', 'seller2@gmail.com', '2022-12-10 11:01:54', '$2y$10$iPZJle.y0F5XtE4/VQJL7.Vm01uIPVwC/iqRseSsCnhpMH9TO4Qgy', 1, NULL, 0, NULL, '2022-12-10 11:01:40', '2023-01-19 10:23:43', 0, '20230119155704.jpg', 0, '#2180f3'),
(8, 'Thái Phan', 'hajima961@gmail.com', '2022-12-23 07:05:23', 'eyJpdiI6IjV1cXdnamhKd21Oa25zUXc0S2FRdmc9PSIsInZhbHVlIjoiSkhnbGxTR21Iak5RSDZhSVZzc1FOZz09IiwibWFjIjoiM2E0OWUwOTVkMzJlZGI1OTg5NWFiM2UwZGFjNmE2MzVmYjUxMGUxNDZmNDkwMTY1N2ZjZjYxNmI0NmU2MzhkYyIsInRhZyI6IiJ9', 0, '674630637654526', 2, NULL, '2022-12-23 07:05:23', '2023-01-02 02:38:25', 1, '20230102093825.jpg', 0, '#00BCD4'),
(9, 'Duy Nguyễn', 'nguyenduy01645@gmail.com', '2023-01-18 10:26:02', 'eyJpdiI6IjB4NlNJaHc0ZFhWWFcrUFNmNnVwbnc9PSIsInZhbHVlIjoiVEdpYVcrN05LTklnUjFXbWtZNGZSQT09IiwibWFjIjoiOTFhMzcxMjI0YjhhNjYwYjhjY2UzZDk5NDJmNzdmMGFlNjE3ZmJiYjY2NjI4MDlmOTMwODYxNWI3YzUxOTUyYSIsInRhZyI6IiJ9', 0, '117305488797010910257', 1, NULL, '2023-01-18 10:26:02', '2023-01-18 10:26:02', 0, 'default-avatar.png', 0, '#2180f3'),
(10, 'Nguyễn Thanh Duy', '51900053@student.tdtu.edu.vn', '2023-01-18 13:52:11', 'eyJpdiI6InZhMGJ0WE1IalF0aldDREFnVGo5RGc9PSIsInZhbHVlIjoiNDJ3eTgvY3JTMjBIb3pnQy9PbVNzZz09IiwibWFjIjoiNWRhNzU4NmE1M2Y4N2QxMDVmMzRmZDUwMWMxYWVhYjZjZmRlMzk5MTg2ZjQxZGFjZjhiY2VjMjBjZjhkZWRlYyIsInRhZyI6IiJ9', 0, '105500862482002817952', 1, NULL, '2023-01-18 13:52:11', '2023-01-18 13:52:11', 0, 'default-avatar.png', 0, '#2180f3');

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
  ADD UNIQUE KEY `slug` (`slug`);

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
  ADD UNIQUE KEY `bill_id` (`bill_id`),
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
  ADD UNIQUE KEY `store_name` (`store_name`),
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `ontologies`
--
ALTER TABLE `ontologies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `profile_users`
--
ALTER TABLE `profile_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
