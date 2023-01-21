-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th1 21, 2023 lúc 02:43 PM
-- Phiên bản máy phục vụ: 10.4.18-MariaDB
-- Phiên bản PHP: 8.0.5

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
(2, 'color', '#008080', 1, '2022-12-18 02:27:02', '2022-12-31 22:44:44'),
(4, 'dimension', '3x12m', 1, '2022-12-18 03:59:51', '2022-12-18 03:59:51'),
(5, 'dimension', '12cm', 1, '2022-12-18 04:03:44', '2022-12-18 04:03:44'),
(6, 'size', 'XL', 1, '2022-12-18 04:31:52', '2022-12-18 04:31:52'),
(7, 'memory', '128GB', 1, '2022-12-18 05:07:15', '2022-12-18 05:10:59'),
(9, 'volume', '1 m &#178;', 1, '2022-12-18 05:22:48', '2022-12-19 01:30:00'),
(10, 'volume', '2m &#178;', 1, '2022-12-19 01:37:29', '2022-12-19 01:37:29'),
(11, 'color', '#400040', 1, '2022-12-31 22:44:37', '2022-12-31 22:44:37');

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
(1, 'Samsung', 'sam-sung', 1, '2022-11-12 11:27:06', '2022-12-09 19:09:25'),
(2, 'Apple', 'apple-1', 1, '2022-12-10 04:07:19', '2022-12-10 04:07:37');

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
(1, 'Thể loại 1', 'the-loai-1', NULL, 'Mô tả 1', 1, 0, '2022-11-12 11:18:04', '2022-11-12 11:18:04'),
(2, 'Thể loại 2', 'the-loai-2', NULL, 'Mô tả 2', 1, 0, '2022-11-12 11:18:04', '2022-11-12 11:18:04'),
(5, 'Thể loại 5', 'the-loai-5', NULL, 'Mô tả 5', 1, 0, '2022-11-12 11:18:05', '2022-12-10 04:06:31'),
(6, 'Thể loại 6', 'the-loai-6', NULL, 'Mô tả 6', 0, 0, '2022-11-12 11:18:05', '2022-11-12 11:18:05'),
(8, 'Thể loại 8', 'the-loai-8', NULL, 'Mô tả 8', 0, 0, '2022-11-12 11:18:05', '2022-11-12 11:18:05'),
(9, 'Thể loại 9', 'the-loai-9', NULL, 'Mô tả 9', 0, 0, '2022-11-12 11:18:05', '2022-11-12 11:18:05'),
(10, 'Thể loại 10', 'the-loai-10', NULL, 'Mô tả 10', 0, 0, '2022-11-12 11:18:05', '2022-11-12 11:18:05'),
(11, 'The loai 12', '12', NULL, 'Mô tả 1', 1, 1, '2022-12-03 04:44:51', '2022-12-09 19:19:09');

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
(1, 'Iphone 12', 'Iphone 12', 1, 1, 'Samsung', '', 120000, 110000, 12, '[]', 1, 0, NULL, 0, '2023-01-21 13:27:10', '2023-01-21 13:27:10');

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
(1, 1, '0123456789', 'abc', NULL, NULL),
(2, 2, '0123456789', 'abc acb', NULL, NULL),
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
(1, 2, 'Seller 1', '01234567891', 'Store Seller 1', 'store-seller-1', 'img/logoStore.png', 'abc Q.1', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(2, 3, 'Seller 2', '01234567892', 'Store Seller 2', 'store-seller-2', 'img/logoStore.png', 'abc Q.2', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(3, 4, 'Seller 3', '01234567893', 'Store Seller 3', 'store-seller-3', 'img/logoStore.png', 'abc Q.3', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(4, 4, 'Seller 4', '01234567894', 'Store Seller 4', 'store-seller-4', 'img/logoStore.png', 'abc Q.4', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(5, 5, 'Seller 5', '01234567895', 'Store Seller 5', 'store-seller-5', 'img/logoStore.png', 'abc Q.5', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(6, 6, 'Seller 6', '01234567896', 'Store Seller 6', 'store-seller-6', 'img/logoStore.png', 'abc Q.6', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(7, 7, 'Seller 7', '01234567897', 'Store Seller 7', 'store-seller-7', 'img/logoStore.png', 'abc Q.7', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(8, 8, 'Seller 8', '01234567898', 'Store Seller 8', 'store-seller-8', 'img/logoStore.png', 'abc Q.8', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(9, 9, 'Seller 9', '01234567899', 'Store Seller 9', 'store-seller-9', 'img/logoStore.png', 'abc Q.9', '0123456789', 1, '2023-01-20 08:50:15', NULL),
(10, 10, 'Seller 10', '01234567810', 'Store Seller 10', 'store-seller-10', 'img/logoStore.png', 'abc Q.10', '0123456789', 1, '2023-01-20 08:50:15', NULL);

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
(1, 'Aaliyah Stiedemann', 'admin@gmail.com', '2023-01-20 08:43:57', '$2y$10$VRViIq.faN8xvmETtqOd.et5r4V.JkUXAoVDWjbpr6/BrBW1dIaca', 2, NULL, 0, 'PsLORcHIjn', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(2, 'Dr. Frederick Pacocha II', 'seller1@gmail.com', '2023-01-20 08:43:57', '$2y$10$oYn/xBLUlswZXs6g61js8O1nUd/mnQ.PzW33nIXKQMyIbkAU5uqpC', 1, NULL, 0, 'TYJcykIt3zgG6BMGnILpbgTXetFYwORzgSb0w0EUFMDDxEVNg4NNYJa2WwIr', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(3, 'Prof. Jerald Rempel DVM', 'seller2@gmail.com', '2023-01-20 08:43:57', '$2y$10$QTH5jRI/C61qfBucRE/hq.1jTXDW/3hpskMRiz9yVHJcUJY1Ig/Wi', 1, NULL, 0, '7Hn98uk5UN', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(4, 'Milan Maggio', 'seller3@gmail.com', '2023-01-20 08:43:57', '$2y$10$56z8IIUWquT65SoNlqa.ReH.0dwY8nsrkIV.93xEFchC3qJpGaXPO', 1, NULL, 0, '0OFlI2IIOg', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(5, 'Franz Johns', 'seller4@gmail.com', '2023-01-20 08:43:57', '$2y$10$F0Q4Wx770ZR/QD5o8bSimuQXm/6FxLa51Eh.kb.PVJ2bUYq3a228a', 1, NULL, 0, 'EszL1VcWJc', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(6, 'Randy O\'Conner', 'seller5@gmail.com', '2023-01-20 08:43:57', '$2y$10$S.sCEjLlhzzKFfWTt7vCRek0aB3iRFNZX5FfloFbLE6kYh/ya70su', 1, NULL, 0, 'Qx6kmZjXu0', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(7, 'Dr. Flo Beahan I', 'seller6@gmail.com', '2023-01-20 08:43:57', '$2y$10$jUU6uIK5QA8RGBehTOnY/etyVq29MeS9CQc6VG9/hGfpoAgubRAHq', 1, NULL, 0, 'U5WhvOeIdg', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(8, 'Jolie McClure', 'seller7@gmail.com', '2023-01-20 08:43:57', '$2y$10$1IjPWf.Xp9SttcPmQjn86eAgyaL8MtjLaN/vaA2phyAbizU8CqORq', 1, NULL, 0, 'UbhZHVYgMn', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(9, 'Neha Marvin', 'seller8@gmail.com', '2023-01-20 08:43:57', '$2y$10$b2e8eX5GjeK51tb7ZYZWZ.ruEnr7fF4c/Cf6Kui148B1F4dFBvlVa', 1, NULL, 0, 'yk4xLkfAxu', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3'),
(10, 'Kale McLaughlin', 'seller9@gmail.com', '2023-01-20 08:43:57', '$2y$10$oy4V9G8rXfGtB7PLJRhr9OccKbhpeiRfiZemTS0cQs7XojKYcPo4G', 1, NULL, 0, 'PskP0lBIvC', '2023-01-20 08:43:58', '2023-01-20 08:43:58', 0, 'default-avatar.png', 0, '#2180f3');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
