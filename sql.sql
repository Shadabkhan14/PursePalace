-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 04:24 AM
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
-- Database: `ecommerce-fexty`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `color` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `color`, `description`, `image`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `created_at`) VALUES
(14, 'Tote Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 11:45:41'),
(15, 'Handbag/Purse', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:10:45'),
(16, 'Clutch', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:11:05'),
(17, 'Crossbody Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:11:25'),
(18, 'Shoulder Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:11:47'),
(19, 'Satchel', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:12:06'),
(20, 'Bucket Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:12:18'),
(21, 'Backpack', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:12:35'),
(22, 'Messenger Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:12:49'),
(23, 'Hobo Bag', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-10-05 12:13:00');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`) VALUES
(29, 'example@gmail.com'),
(26, 'Ismailshaikh@gmail.com'),
(28, 'javed@pathan.com'),
(21, 'shaikhmuzammil9937@gmail.com'),
(3, 'sn295180@gmail.com'),
(1, 'sufiyansayyed425@gmail.com'),
(10, 'sufyansayyed425@gmail.com'),
(8, 'sufyansayyed@gmail.com'),
(30, 'xyz@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'Not Specified',
  `payment_status` varchar(50) DEFAULT 'Pending',
  `razorpay_order_id` varchar(100) NOT NULL,
  `razorpay_payment_id` varchar(100) NOT NULL,
  `razorpay_signature` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ROES` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `phone`, `address`, `total`, `payment_status`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `created_at`, `ROES`) VALUES
(1, 'Floral Frock', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 817.00, 'Pending', '', '', '', '2025-09-28 08:52:05', 0),
(2, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 799.00, 'Pending', '', '', '', '2025-09-28 08:54:20', 0),
(3, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 799.00, 'Paid', '', '', '', '2025-09-28 09:01:11', 0),
(4, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 12.00, 'Paid', '', '', '', '2025-09-28 10:33:21', 0),
(5, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 459.00, 'Pending', '', '', '', '2025-09-28 12:14:25', 0),
(6, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 3495.00, 'Pending', '', '', '', '2025-09-30 13:52:34', 0),
(7, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 799.00, 'Pending', '', '', '', '2025-10-01 04:36:24', 0),
(8, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 799.00, 'Paid', '', '', '', '2025-10-01 04:40:01', 0),
(9, 'sufiyan', 'sufyansayyed425@gmail.com', '09136210768', 'Room no 3 kuttiwadi banerji chawl near kulsum hotel, Mumbai, Mumbai - 400017, Maharashtra (Home)', 499.00, 'Paid', '', '', '', '2025-10-01 04:40:30', 0),
(10, 'Shaikh muzammil', 'shaikhmuzammil9937@gmail.com', '08459508857', '5375, HATAMPURA, NEAR MASJID, NAGAR, ahemadnager, ahemadnager - 414001, Maharashtra (Home)', 1598.00, 'Paid', '', '', '', '2025-10-02 17:23:04', 0),
(11, 'UMAR', 'UMAR@123.COM', 'HHHJJJDFFDFFDDDD', 'HJGYFYUFYUF, GHGLY, GHJGHJ - YHHG, HJGJHGFJ (Office)', 182000.00, 'Paid', '', '', '', '2025-10-06 04:53:12', 0),
(12, 'HHJG', 'JHVGHJGJHG@HJ.NJ', 'GKHGGLHGHJ', 'HGHGJHGJ, BNBKBH, JHGJHG - HGHJGHJ, HKJ (Home)', 50.00, 'Paid', '', '', '', '2025-10-06 04:57:04', 0),
(13, 'Shaikh muzammil', 'shaikhmuzammil9937@gmail.com', '08459508857', '5375, HATAMPURA, NEAR MASJID, NAGAR, ahemadnager, ahemadnager - 414001, Maharashtra (Home)', 4908.00, 'Pending', '', '', '', '2025-10-07 09:45:44', 0);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(16, 11, 90, 100, 1820.00),
(18, 13, 91, 2, 2454.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `color` varchar(50) DEFAULT 'all',
  `category` varchar(50) DEFAULT 'all',
  `description` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `brand` varchar(50) DEFAULT 'all',
  `age` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0,
  `trending` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `color`, `category`, `description`, `quantity`, `brand`, `age`, `price`, `category_id`, `qty`, `image`, `status`, `trending`, `created_at`) VALUES
(28, 'Kawn Canvas Tote Bag', '', '', 'The Canvas Tote is a durable and eco-friendly bag designed for both style and functionality. Made from high-quality, sturdy canvas material, this tote is perfect for carrying everyday essentials such as books, groceries, laptops, or personal items. Its spacious interior provides ample room while keeping your belongings organized, often featuring additional inner pockets for smaller items. The strong, reinforced handles ensure comfortable and reliable carrying, whether over the shoulder or by hand. Lightweight yet tough, the Canvas Tote is ideal for shopping, commuting, beach trips, or casual outings. Its simple, timeless design allows it to complement any outfit, making it a versatile accessory for both men and women. Practical, reusable, and stylish, the Canvas Tote is a must-have bag for those who value convenience and sustainability in their daily life.', 0, '', '', 799.00, 14, 2, '1759667129_shopping (25).webp', 1, 0, '2025-10-05 12:25:29'),
(29, 'Cali Tote Bag', '', '', 'The Cali Tote Bag is a stylish and versatile accessory designed for everyday use, combining practicality with modern aesthetics. Crafted from high-quality, durable materials, this tote is built to withstand daily wear while maintaining a sleek, polished look. Its spacious interior provides ample room for essentials such as a laptop, books, wallet, and personal items, making it perfect for work, school, shopping, or casual outings. The bag features sturdy handles that ensure comfortable carrying, along with reinforced stitching for added durability. Thoughtful design details, such as inner pockets and compartments, help keep belongings organized and easily accessible. With its minimalist yet trendy appearance, the Cali Tote Bag seamlessly complements a variety of outfits, from casual jeans and tees to professional attire, making it an essential addition to any wardrobe. Its timeless design, combined with functional utility, makes this tote both a fashion statement and a practical everyday companion.', 0, '', '', 749.00, 14, 0, '1759667514_SP_00111copy_4a3d8ce3-e1c4-4bba-b8ae-7b928454c9fe.webp', 1, 0, '2025-10-05 12:31:54'),
(32, 'Garden Tote Bag', '', '14', '', 0, '', '', 6000.00, 14, 0, '1759668183_Dhaaga_13042024_5187.webp', 1, 0, '2025-10-05 12:43:03'),
(35, 'Lavie Women\'s Savannah 3C Tote Bag', '', 'all', 'The Lavie Women\'s Savannah 3C Tote Bag is a perfect blend of style, elegance, and practicality, designed to meet the needs of modern women. Crafted from high-quality, durable materials, this tote exudes sophistication while offering long-lasting use. Its spacious main compartment provides ample room for essentials like a wallet, makeup, phone, documents, and even a small tablet or laptop, making it ideal for work, casual outings, or travel. The bag features well-organized interiors with multiple pockets and compartments, allowing easy access and efficient organization of personal belongings. Sturdy, comfortable handles ensure effortless carrying, and the sleek design is complemented by subtle accents, hardware, or detailing that enhance its fashionable appeal. Lightweight yet durable, the Lavie Savannah 3C Tote is versatile enough to complement a variety of outfits, from professional attire to casual ensembles, making it an essential accessory for the modern woman who values both style and functionality.', 0, '', '', 3000.00, 14, 0, '1759669047_shopping (26).webp', 1, 0, '2025-10-05 12:57:27'),
(36, 'Striped Holiday Bag With Rope Handle', '', 'all', 'The Striped Holiday Bag with Rope Handle is a vibrant and stylish tote designed to add a fun, summery touch to your outings. Crafted from durable, lightweight materials, this bag features bold, colorful stripes that evoke a cheerful, beach-ready vibe. Its roomy interior provides plenty of space for essentials like towels, sunscreen, snacks, and personal items, making it perfect for beach trips, picnics, shopping, or casual day trips. The thick rope handles offer comfortable carrying while adding a nautical-inspired charm to the overall design. Easy to carry and maintain, this tote combines practicality with a playful, fashionable look, making it an ideal companion for vacations, weekend getaways, or everyday use during the warmer months.', 0, '', '', 2500.00, 14, 1, '1759669229_il_fullxfull.3758053238_tg1r.avif', 1, 0, '2025-10-05 13:00:29'),
(37, 'Womanix Laptop Tote Bag', '', 'all', 'The Womanix Laptop Tote Bag is a sleek and functional accessory designed for modern professionals and students on the go. Crafted from durable, high-quality materials, this tote ensures long-lasting use while maintaining a stylish, contemporary appearance. Its spacious main compartment comfortably accommodates laptops, tablets, documents, and daily essentials, while multiple inner pockets and compartments keep smaller items like chargers, pens, and wallets organized and easily accessible. The sturdy handles provide comfortable carrying over the shoulder or by hand, and the lightweight design makes it ideal for commuting, work, school, or travel. With its minimalist yet elegant design, the Womanix Laptop Tote Bag effortlessly complements both professional and casual outfits, making it a versatile and practical choice for anyone seeking a combination of style, functionality, and convenience.', 0, '', '', 1000.00, 14, 4, '1759669444_71kA6gu7QVL._SY500_.jpg', 1, 0, '2025-10-05 13:04:04'),
(38, 'Large Zip Top Tote', '', 'all', 'The Large Zip Top Tote is a versatile and stylish bag designed for everyday convenience and functionality. Made from durable, high-quality materials, this tote features a spacious main compartment with a secure zip-top closure to keep your belongings safe and organized. Its roomy interior can easily accommodate essentials such as a laptop, books, wallet, makeup, and other daily necessities, making it ideal for work, shopping, travel, or casual outings. The sturdy handles provide comfortable carrying, whether over the shoulder or by hand, while additional inner pockets help keep smaller items neatly organized. With its classic, minimalist design, the Large Zip Top Tote effortlessly complements any outfit, offering a perfect combination of practicality and fashion for women on the go.', 0, '', '', 799.00, 14, 4, '1759669623_698-CRC-SPH-LS5_2048x.webp', 1, 0, '2025-10-05 13:07:03'),
(39, 'Large Slouchy Tote Bag - Chocolate', '', 'all', 'The Large Slouchy Tote Bag in Chocolate is a chic and versatile accessory that combines relaxed style with practical functionality. Made from soft yet durable materials, this tote features a roomy, unstructured design that comfortably holds daily essentials such as a laptop, books, wallet, and personal items. Its slouchy silhouette gives it a casual, effortless look, while the rich chocolate color adds a touch of sophistication and warmth, making it easy to pair with a variety of outfits. The bag is equipped with sturdy, comfortable handles for effortless carrying, and interior pockets help keep smaller items organized and accessible. Perfect for work, shopping, travel, or everyday use, the Large Slouchy Tote Bag offers a stylish, functional solution for women seeking both fashion and convenience.', 0, '', '', 4000.00, 14, 5, '1759669736_2022-L6-CK2-30781867-1-47-4.webp', 1, 0, '2025-10-05 13:08:56'),
(40, 'Reusable Tote Bags on Brown Living', '', 'all', 'Brown Living offers a curated collection of eco-friendly reusable tote bags, designed to blend sustainability with style. Crafted from organic cotton, hemp, jute, and recycled fabrics, these totes are biodegradable, free from harmful chemicals, and built to last. Many feature natural dyes and eco-friendly stitching, ensuring both durability and minimal environmental impact.', 0, '', '', 2000.00, 14, 3, '1759669865_sustainable-minimal-sunflower-hand-crochet-tote-bags-for-women-by-wishing-treasure-at-brownliving-173441.webp', 1, 0, '2025-10-05 13:11:05'),
(41, 'Vegan Leather Altair Yellow Mini Tote Bag for Women', '', 'all', 'The Vegan Leather Altair Yellow Mini Tote Bag for Women is a stylish and eco-friendly accessory that combines fashion with sustainability. Crafted from high-quality vegan leather, it offers a cruelty-free alternative to traditional leather while maintaining durability and a soft, premium feel. The bag features a sleek, structured silhouette in a vibrant yellow shade, adding a cheerful pop of color to any outfit. Its secure magnetic closure keeps belongings safe, while the organic cotton-lined interior provides a soft and sustainable storage space. Compact yet practical, the mini tote measures approximately 29 cm (L) x 10 cm (W) x 23 cm (H) and can hold up to 2.5 kg, making it perfect for daily essentials. Ideal for work, casual outings, or special events, the Altair Yellow Mini Tote Bag effortlessly combines elegance, functionality, and conscious design in one chic accessory.', 0, '', '', 1500.00, 14, 0, '1759669969_4_868b2def-8c34-47f6-83e6-cd480256065f.webp', 1, 0, '2025-10-05 13:12:49'),
(42, 'ProArch Leather Backpack for Women', '', 'all', 'The ProArch Leather Backpack for Women is a versatile and stylish accessory designed to meet the needs of modern women. Crafted from durable full-grain cowhide leather, this backpack offers a luxurious feel and long-lasting durability. Its elegant design features a combination of tan and contrasting accents, making it suitable for various occasions, from daily commutes to weekend getaways. The backpack is equipped with multiple compartments, including a main zippered section and several exterior pockets, providing ample space to organize essentials like a 13-inch laptop, wallet, phone, and other personal items. The adjustable shoulder straps ensure a comfortable fit, while the top handle allows for easy carrying. Whether you\'re heading to work, school, or traveling, the ProArch Leather Backpack combines functionality with a chic aesthetic, making it a must-have accessory for any woman.', 0, '', '', 898.00, 21, 1, '1759671004_71eZkkwvnEL._SX679_.jpg', 1, 0, '2025-10-05 13:16:59'),
(43, ' Anti-Theft Fashion Backpack Girls', '', 'all', 'The Anti-Theft Fashion Backpack for Girls is a stylish and secure accessory designed to meet the needs of modern young women. Crafted from durable materials such as nylon or PU leather, this backpack features a sleek design with multiple compartments to organize essentials like books, gadgets, and personal items. Its standout feature is the anti-theft design, incorporating hidden zippers and concealed pockets to protect valuables from pickpockets. Additionally, some models include water-resistant fabrics and USB charging ports for added convenience. Available in various colors and styles, this backpack seamlessly blends fashion with functionality, making it an ideal choice for school, travel, or daily use.', 0, '', '', 799.00, 21, 2, '1759671198_71ayj+nIzvL._UY1000_.jpg', 1, 0, '2025-10-05 13:31:37'),
(44, 'Girl MIni Small Backpack', '', 'all', 'The Girls Mini Small Backpack is a compact and stylish accessory designed for young girls who want to carry their essentials in a fun and fashionable way. Typically made from durable materials like PU leather or nylon, these backpacks are lightweight and easy to carry, making them perfect for school, outings, or travel. They often feature adjustable straps for a comfortable fit, multiple compartments for organization, and playful designs such as bows, pom-poms, or character-themed embellishments. Available in a variety of colors like pink, lavender, black, and ivory, these mini backpacks add a touch of charm to any outfit. Whether it\'s a personalized design or a trendy pattern, there\'s a mini backpack to suit every young girl\'s style.', 0, '', '', 679.00, 21, 5, '1759671469_shopping (27).webp', 1, 0, '2025-10-05 13:37:49'),
(45, 'Navy Blue Backpack with 12 Laptop Sleeve', '', 'all', 'The Navy Blue Backpack with 12\" Laptop Sleeve is a stylish and functional accessory designed to securely carry and protect your 12-inch laptop while offering ample storage for daily essentials. Crafted from durable materials, this backpack features a dedicated padded compartment that snugly fits a 12-inch laptop, safeguarding it from bumps and scratches. The main compartment offers generous space for books, notebooks, or other personal items, while additional front pockets provide convenient storage for smaller accessories like pens, chargers, and keys. Its ergonomic shoulder straps ensure comfort during extended wear, making it ideal for students, professionals, or travelers seeking a compact yet spacious bag. The sleek navy blue color adds a touch of sophistication, making it suitable for both casual and professional settings.', 0, '', '', 3000.00, 21, 3, '1759671763_shopping (28).webp', 1, 0, '2025-10-05 13:42:43'),
(46, 'Travel Rugsack Backpack', '', 'all', 'A travel rucksack backpack is an essential companion for travelers seeking comfort, durability, and organization on their journeys. Designed to accommodate various travel needs, these backpacks typically offer features such as padded compartments for laptops and tablets, multiple organizational pockets, and ergonomic straps for comfort during extended wear. Many models also include water-resistant materials, USB charging ports, and TSA-approved designs, making them suitable for both business and leisure travel.', 0, '', '', 1000.00, 21, 2, '1759671935_81H1jhy84cL._UY1000_.jpg', 1, 0, '2025-10-05 13:44:45'),
(47, 'NFI Essentials Women\'s Floral Print Drawstring Backpack', '', 'all', 'The NFI Essentials Women\'s Floral Print Drawstring Backpack is a versatile and stylish accessory designed to cater to the dynamic needs of modern women. Crafted from durable polyester, this lightweight backpack features a vibrant floral print that adds a touch of personality to any outfit. Measuring 31x13x47 cm, it offers ample space with an 18-liter capacity, making it suitable for carrying essentials like books, gym gear, or daily necessities. The single compartment design ensures easy access to your belongings, while the adjustable drawstring closure provides a secure fit. Its foldable nature allows for convenient storage, and the water-resistant material adds practicality. Whether you\'re heading to the gym, yoga class, college, or a casual outing, this backpack combines functionality with a chic aesthetic, making it a must-have accessory for women on the go.', 0, '', '', 399.00, 21, 5, '1759671989_shopping (30).webp', 1, 0, '2025-10-05 13:46:29'),
(48, 'Venture Workpack - Camel', '', 'all', 'The Venture Workpack in Camel is a sleek and versatile backpack designed for professionals and travelers seeking both style and functionality. Crafted from lightweight, water-resistant polyester, it offers a 25L capacity, making it ideal for daily commutes, business trips, or weekend getaways. The backpack features a 180° flat-open compartment with felt-lined sleeves that accommodate laptops up to 16 inches and tablets, while its unique fold-top closure with an adjustable strap allows for extra storage and easy access. Multiple pockets, including a front utility pocket, side zippered pocket, and hidden valuables pocket, help keep essentials organized. Cushioned shoulder straps and back panel ensure comfort, and the integrated trolley sleeve enables hands-free commuting. Compact yet spacious at 43 x 30 x 18 cm and weighing 1.2 kg, the Venture Workpack combines practicality with a minimalist, professional aesthetic, making it a reliable companion for urban adventures.', 0, '', '', 4000.00, 21, 2, '1759672075_45DegreeAngle1_5ef123e7-888d-418a-ad2a-c1074aebae79.webp', 1, 0, '2025-10-05 13:47:55'),
(49, 'Korean Design Women\'s & Girls College Bag ', '', 'all', 'The Korean Design Women\'s & Girls School & College Bag embodies a harmonious blend of functionality and aesthetic appeal, making it an ideal choice for students seeking both style and practicality. Drawing inspiration from contemporary Korean fashion, these backpacks often feature minimalist silhouettes, soft pastel hues, and playful embellishments like bows, lace-up details, and plush keychains. Constructed from durable materials such as nylon or polyester, they offer ample storage space with multiple compartments to organize textbooks, stationery, and personal items. The ergonomic design ensures comfort during daily commutes, while the lightweight structure adds to their convenience. Whether adorned with cute animal motifs or sleek, modern lines, these bags cater to a variety of personal styles, making them a popular choice among young women and girls for school and college use.', 0, '', '', 388.00, 21, 2, '1759672207_shopping (31).webp', 1, 0, '2025-10-05 13:50:07'),
(50, 'VISMIINTREND WomenBackpack with Anti-Theft', '', 'all', 'The VISMIINTREND Women Backpack with Anti-Theft is a stylish and practical accessory designed to provide both fashion and security for daily use. Crafted from high-quality, water-resistant vegan leather, this backpack features a sleek design with a spacious main compartment that can accommodate laptops up to 14 inches. Its standout feature is the hidden anti-theft back pocket, ideal for securely storing valuables like phones, wallets, and passports, offering peace of mind during commutes or travel. The backpack also includes multiple organizational pockets, including a front zipper pocket, side slip pockets, and interior slots, ensuring efficient organization of essentials. With dimensions of 29 x 11 x 30 cm and weighing approximately 450 grams, it combines functionality with a lightweight structure. Available in various colors such as blush pink, coffee brown, and black, this backpack is suitable for college, office, travel, and casual outings.', 0, '', '', 2000.00, 21, 1, '1759672340_shopping (32).webp', 1, 0, '2025-10-05 13:52:20'),
(51, 'The Terra Work Backpack ', '', 'all', 'The Mokobara The Terra Work Backpack – 25L is a sleek, feature-rich backpack designed for professionals and students seeking both style and functionality. Crafted from premium water-resistant nylon with vegan leather trims, it offers a 25-liter capacity suitable for daily commutes, travel, or overnight trips. The backpack features 10 thoughtfully designed pockets, including a padded laptop compartment that fits up to a 16-inch device, a quick-access front pocket, and a hidden slip pocket for valuables like your phone or passport. Its ergonomic design includes padded shoulder straps and a luggage sleeve, making it easy to attach to rolling luggage during travel. The Terra Work Backpack is available in various colors, including Crypto, Reflection Day, and Homebrew Sunray, and is currently priced at ₹7,999, down from its original MRP of ₹16,999, offering a 45% discount.', 0, '', '', 3500.00, 21, 3, '1759672449_The-Terra-Work-Backpack_2.0_RD-1_bdda0536-c36a-477c-820f-6511cc04c1f5.webp', 1, 0, '2025-10-05 13:54:09'),
(52, 'Bombay Bucket (Goddess Gold Leather)', '', 'all', 'The Bombay Bucket in Goddess Gold Leather by Tan & Loom is a luxurious and versatile accessory that seamlessly blends traditional craftsmanship with contemporary design. Crafted from full-grain genuine nappa leather, this bucket bag features a timeless silhouette adorned with rich gold hardware, making it a chic alternative to the traditional potli bag. Its compact dimensions (15 cm L x 18.5 cm H x 15 cm D) offer ample space to carry essentials like a smartphone, makeup, keys, and cards. The bag includes a single compartment with a drawstring closure, and comes with both short and long detachable handles, allowing it to be carried as a handheld bag or worn as a sling. The interior is lined with soft suede, adding a touch of elegance. Priced at ₹8,200, it is available for purchase directly from Tan & Loom\'s official website.', 0, '', '', 2000.00, 20, 6, '1759672616_95A8228_Option.webp', 1, 0, '2025-10-05 13:56:56'),
(53, 'Canvas Bucket Bags', '', 'all', 'Canvas bucket bags have become a staple in modern fashion, offering a blend of practicality and style. Their structured yet relaxed design makes them versatile for various occasions, from casual outings to semi-formal events. Crafted from durable canvas material, these bags often feature drawstring closures, adjustable straps, and inner compartments for organization. The timeless appeal of canvas, combined with the functional design of bucket bags, ensures they remain a popular choice among fashion enthusiasts.', 0, '', '', 1500.00, 20, 3, '1759672738_images.jpeg', 1, 0, '2025-10-05 13:58:58'),
(54, 'Mini Minimalist Drawstring Bucket Bag', '', 'all', 'Mini Minimalist Drawstring Bucket Bag', 0, '', '', 900.00, 20, 3, '1759672851_0c191948fa34cb9ea6311951db372db2.jpg', 1, 0, '2025-10-05 14:00:51'),
(55, 'Burnt Sugar : Bucket Bag', '', 'all', 'The Burnt Sugar Bucket Bag from Fizzy Goblet is a stylish and artisanal accessory that blends earthy aesthetics with functional design. Crafted from soft brown leather and accented with raffia detailing, it offers a textured, breezy look that complements both casual and dressy outfits. Compact yet practical, the bag measures 18 cm in height and 9 cm in width, with a 17 cm handle drop, providing enough space for essentials like a phone, wallet, and keys. It features a secure closure and comes with a dust bag for protection when not in use. Priced at ₹6,990, the Burnt Sugar Bucket Bag is a chic, versatile piece that adds a touch of handcrafted elegance to any wardrobe.', 0, '', '', 3000.00, 20, 12, '1759672968_BurntSugardomesticcover_11zon.webp', 1, 0, '2025-10-05 14:02:48'),
(56, 'best leather bucket bags for Autumn/Winter 2024', '', 'all', 'Leather bucket bags are a timeless accessory that seamlessly transition through seasons, making them ideal companions for the Autumn/Winter months. Their structured yet spacious design accommodates daily essentials while adding a touch of sophistication to any outfit. For the cooler seasons, opting for bags in rich tones like deep browns, blacks, and burgundies, as well as materials such as suede and pebbled leather, can enhance both style and durability.', 0, '', '', 1500.00, 20, 10, '1759673139_guest-wears-a-brown-leather-bag-outside-loewe-during-the-news-photo-1728428881.avif', 1, 0, '2025-10-05 14:05:39'),
(57, 'Accessorize London Envelope Clutch Bag', '', 'all', 'The Accessorize London Envelope Clutch Bag is a stylish and versatile accessory designed to elevate evening or semi-formal outfits. Featuring a sleek envelope-style flap with a magnetic popper closure, it comes in a variety of materials including faux leather, suedette, satin, and metallic finishes. Some models include an optional chain strap for added versatility. Typically measuring around 27 cm x 17 cm, it offers enough space for essentials while maintaining a compact silhouette. Available in glitter, metallic, satin, and classic neutral tones, the clutch suits different occasions and personal styles, with prices ranging from approximately ₹959 to ₹3,995 depending on the style and retailer. It can be purchased through retailers like Accessorize India, Nykaa, and Amazon India.', 0, '', '', 1300.00, 16, 2, '1759673455_3854d5amn-89064806001_1.avif', 1, 0, '2025-10-05 14:10:55'),
(58, 'Designer embroidered beautiful clutch box purse for women', '', 'all', 'Designer embroidered box clutch purses for women combine elegance with intricate craftsmanship, making them perfect for weddings, evening parties, or festive occasions. Options range from budget-friendly choices like the Anekaant Green & Multi Hyperbole Clutch at ₹425 and the Anouk White Embroidered Box Clutch at ₹708, to mid-range pieces such as the AMYRA Floral Creeper Box Clutch at ₹2,699 and the AMYRA Mosaic Luxe Embroidered Clutch at ₹3,099, which feature detailed embroidery and modern designs. For luxury enthusiasts, the Gold Embroidered Box Clutch by BPC Creation at ₹8,499 and the Pichhwai Nightingale Black Clutch by Anita Dongre at ₹25,000 offer exquisite materials and premium craftsmanship. These clutches come in vibrant colors, metallics, and mosaics, providing a stylish statement while remaining compact yet functional for essentials.', 0, '', '', 540.00, 16, 3, '1759673635_t7vvs_512.webp', 1, 0, '2025-10-05 14:13:55'),
(59, 'Olive Green Leather Wristlet Clutch Bag ', '', 'all', 'The Olive Green Leather Wristlet Clutch Bag is a versatile and stylish accessory that combines elegance with functionality, perfect for both casual outings and formal occasions. Crafted from high-quality leather, it offers a compact yet practical space for essentials like cards, cash, and a phone. Available in a range of designs, from luxury options like the Kate Spade Dakota Smooth Leather Flap Wristlet to budget-friendly choices such as the Lavie Women\'s Lynn Handle Frame Clutch, these bags feature secure closures, comfortable wrist straps, and sometimes RFID protection for added security. Handcrafted and eco-friendly variants like Hidesign and Rustic Town provide artisanal appeal, while vegan leather alternatives offer a cruelty-free option. With its rich olive green hue, this clutch adds a sophisticated pop of color to any outfit, making it a chic and functional accessory for every wardrobe.', 0, '', '', 1200.00, 16, 3, '1759673754_Web_Big_VL_2727_close_crop.webp', 1, 0, '2025-10-05 14:15:54'),
(60, 'Paisley Foldover Clutch Bag ', '', 'all', 'The Paisley Foldover Clutch Bag is a versatile and stylish accessory that combines intricate paisley patterns with a practical foldover design, suitable for a range of occasions. Options span from budget-friendly choices like the Lino Perros Paisley Print Clutch at ₹749 and the Lavie Signature Paisley Embellished Potli Bag at ₹1,079, to mid-range pieces such as the Accessorize London Paisley Foldover Clutch at ₹2,134 and the Ted Baker Nikicon Knot Bow Small Icon Bag at ₹3,300, featuring elegant designs and subtle embellishments. For luxury or premium options, the FOREVER NOOR Paisley Clutch Bag at ₹6,600, the ETRO Essential Paisley-Print Clutch at ₹81,618.89, and the Michael Kors MK Sorrento Hand-Stitched Fringe Leather Foldover Clutch at ₹82,000 offer handcrafted details, high-quality materials, and sophisticated patterns. These clutches are available in vibrant prints, metallics, and embroidered finishes, providing stylish and functional options for everyday use, festive occasions, or upscale events.', 0, '', '', 1600.00, 16, 3, '1759673996_images (1).jpeg', 1, 0, '2025-10-05 14:19:56'),
(61, 'Wedding Handmade Evening Party Bridal Clutch ', '', 'all', 'Wedding Handmade Evening Party Bridal Clutches are elegant and meticulously crafted accessories designed to complement bridal and formal attire. Available in a variety of styles, these clutches feature intricate embellishments such as pearls, beads, crystals, and embroidery, often on luxurious materials like silk, faux silk, or resin. Options range from high-end pieces like the Sugarcrush Bridal Embellished Resin Clutch, known for its exquisite detailing and high ratings, to handcrafted artisanal selections like the TOOBA Handicraft Hand-Embroidered Box Clutch Bag, and budget-friendly choices such as the Anekaant White & Gold Adorn Embellished Pearl Work Box Clutch. Compact yet functional, these clutches provide enough space for essentials like a phone, cards, and lipstick while adding a sophisticated finishing touch to any wedding, evening, or party ensemble.', 0, '', '', 2700.00, 16, 5, '1759674207_e2d4013DPEORA00002607_9.avif', 1, 0, '2025-10-05 14:23:27'),
(62, 'Premium PU Leather Cross Body Bag', '', 'all', 'The Premium PU Leather Crossbody Bag is a stylish and versatile accessory designed for everyday use, combining fashion with practicality. Made from high-quality, durable PU leather, it offers a sleek and polished appearance while remaining lightweight and easy to carry. The bag features a spacious main compartment with multiple pockets, providing organized storage for essentials such as a wallet, phone, keys, and small personal items. Its adjustable strap ensures a comfortable fit across the body, making it ideal for commuting, shopping, or casual outings. With a timeless design and classic finish, this crossbody bag effortlessly complements a wide range of outfits, making it a reliable and chic addition to any wardrobe.', 0, '', '', 429.00, 17, 4, '1759674492_Women_Handbag_apkamart_11_58d2de39-f8b4-43c2-b459-a9c07c006abf.webp', 1, 0, '2025-10-05 14:28:12'),
(63, 'Bera Tiny Bag Green Croc-Effect', '', 'all', 'The Bera Tiny Bag in Green Croc-Effect is a chic and contemporary accessory that effortlessly combines style and sophistication. Crafted with a textured croc-effect finish, this mini bag offers a luxurious look while remaining compact and lightweight, perfect for carrying essentials such as a phone, wallet, and keys. Its structured design is complemented by sleek hardware and a versatile strap, allowing it to be worn as a crossbody or shoulder bag for added convenience. The vibrant green hue adds a bold pop of color to any outfit, making it an eye-catching statement piece for casual outings, evening events, or weekend adventures.', 0, '', '', 300.00, 17, 4, '1759674632_1f8415bf5011e6d3baa24149a14e22fd.jpg', 1, 0, '2025-10-05 14:30:32'),
(64, 'Lino Perros Harper Chic Crossbody Bag', '', 'all', 'The Lino Perros Harper Chic Crossbody Bag is a stylish and practical accessory designed for modern, on-the-go lifestyles. Crafted from high-quality materials with a smooth finish, this bag features a sleek, minimalist design that complements a variety of outfits, from casual daywear to evening ensembles. It offers a spacious main compartment with secure zip closure and additional interior pockets, ensuring organized storage for essentials like a wallet, phone, and keys. The adjustable crossbody strap provides comfort and versatility, allowing for hands-free convenience. With its elegant design, functional layout, and timeless appeal, the Harper Chic Crossbody Bag is a perfect blend of fashion and utility for everyday use.', 0, '', '', 1358.00, 17, 3, '1759674757_29c6172c-0f70-4c0d-ab3d-58cc621cdcfd1739781771579-Lino-Perros-Crossbody-Bag-with-Pouch-2031739781771495-16.webp', 1, 0, '2025-10-05 14:32:37'),
(65, 'Designer Crossbody Bags to Wear Daily', '', 'all', 'Designer crossbody bags are the epitome of everyday luxury, offering a blend of style, functionality, and timeless appeal. Crafted from premium materials like leather and canvas, these bags are designed to complement various outfits, from casual daywear to evening ensembles. Brands like Gucci, Saint Laurent, and Prada offer iconic pieces such as the Gucci GG Marmont Mini Shoulder Bag, Saint Laurent Puffer Small Quilted Leather Shoulder Bag, and Prada Re-Edition 1978 Tote Bag, which are celebrated for their craftsmanship and versatility. These bags typically feature adjustable straps, multiple compartments, and secure closures, ensuring both comfort and security. Whether you\'re commuting, traveling, or attending social gatherings, a designer crossbody bag adds a touch of elegance to your daily routine.', 0, '', '', 2000.00, 17, 8, '1759674882_best-designer-crossbody-bags-302275-1683895117053-fb.jpg', 1, 0, '2025-10-05 14:34:42'),
(66, 'Quilted bags ', '', 'all', 'Luxury brands have embraced the quilted aesthetic, offering timeless pieces that exude sophistication. For instance, Coach\'s Quilted Tabby has become a sought-after item, with its soft leather and signature \"C\" clasp. Similarly, Saint Laurent has introduced quilted designs that combine classic elegance with modern flair. These bags often feature structured silhouettes and premium materials, making them versatile choices for both day and evening wear.', 0, '', '', 1240.00, 17, 3, '1759675148_MP000000027360343_437Wx649H_202507122312431.avif', 1, 0, '2025-10-05 14:39:08'),
(67, 'Trendy Multicolor Printed Handbag for Women', '', 'all', 'A Trendy Multicolor Printed Handbag for Women is a vibrant accessory that effortlessly adds a pop of color and personality to any outfit. These bags feature bold, eye-catching prints—ranging from geometric patterns and floral motifs to abstract designs—that make them versatile enough to pair with both casual and semi-formal attire. Crafted from various materials such as canvas, faux leather, and cotton, they often come in structured or slouchy silhouettes, offering both style and functionality. Whether you\'re heading to work, a weekend outing, or a casual gathering, a multicolor printed handbag serves as both a practical storage solution and a statement piece that reflects your unique fashion sense.', 0, '', '', 246.00, 15, 6, '1759675467_9j7nk_512.webp', 1, 0, '2025-10-05 14:44:27'),
(68, 'Women hand Bags and Purse. Luxury Purses for Women', '', 'all', 'Women’s Handbags and Purses are essential accessories that blend fashion, function, and elegance. From everyday totes and shoulder bags to chic evening clutches, each style complements different occasions and outfits. Handbags such as satchels, top-handle bags, hobos, and crossbody bags offer both practicality and sophistication for daily use, while mini bags and envelope clutches add a touch of glamour to evening wear.\r\n\r\nLuxury purses for women elevate style with superior craftsmanship, premium materials, and iconic designs from renowned brands. These include designer leather handbags, quilted crossbody purses, and embellished evening bags that symbolize timeless elegance and exclusivity. Whether for casual outings, professional settings, or special occasions, luxury handbags and purses serve as statement pieces that define a woman’s personal style and sophistication.', 0, '', '', 550.00, 15, 2, '1759675657_744afbc8bab98db6ebe0428849342fd9.jpg', 1, 0, '2025-10-05 14:47:37'),
(69, 'Ladies Lightweight And Waterproof Stylish Fancy Pink Leather Hand Purse', '', 'all', 'The Ladies Lightweight and Waterproof Stylish Fancy Pink Leather Hand Purse is the perfect blend of elegance and practicality. Crafted from premium-quality leather, this purse offers a smooth, luxurious texture while remaining durable and water-resistant for everyday use. Its lightweight design ensures comfort and ease of carrying, making it ideal for both casual outings and special occasions. The chic pink color adds a touch of femininity and charm, while the stylish detailing enhances its fashionable appeal. With spacious compartments for essentials like a phone, wallet, and cosmetics, this fancy pink hand purse combines beauty, functionality, and sophistication—making it a must-have accessory for every modern woman.', 0, '', '', 700.00, 15, 5, '1759675756_ladies-lightweight-waterproof-stylish-fancy-pink-leather-hand-purse-606.jpg', 1, 0, '2025-10-05 14:49:16'),
(70, 'Zhongningyifeng Handbags for Women Fashion Ladies Purses', '', 'all', 'Zhongningyifeng Handbags for Women are a perfect blend of modern fashion and everyday functionality. Designed with elegance and practicality in mind, these ladies’ purses feature high-quality materials, fine stitching, and stylish detailing that elevate any outfit. The collection offers a range of trendy designs—spacious enough to hold daily essentials while maintaining a sleek, fashionable look. Ideal for work, shopping, or casual outings, Zhongningyifeng handbags combine durability, comfort, and sophistication, making them a versatile choice for women who appreciate both style and convenience.', 0, '', '', 650.00, 15, 2, '1759675843_654caca8d7fcae0ea7465f07-handbags-for-women-fashion-ladies-purses.jpg', 1, 0, '2025-10-05 14:50:43'),
(71, 'Ladies Leather Handbags', '', 'all', 'Ladies Leather Handbags are timeless fashion accessories that combine elegance, durability, and functionality. Crafted from premium-quality leather, these handbags offer a luxurious texture and long-lasting strength, making them suitable for both daily use and special occasions. Available in a variety of styles—such as tote bags, satchels, crossbody bags, and shoulder bags—they complement both casual and formal outfits effortlessly. The rich leather finish adds a touch of sophistication, while thoughtful interiors provide ample space for essentials like wallets, phones, and makeup. Perfect for modern women who value style and practicality, leather handbags remain a classic statement of grace and refinement.', 0, '', '', 450.00, 15, 3, '1759675962_luxury-pure-leather-shoulder-bag-802398303-98dd8y2j.avif', 1, 0, '2025-10-05 14:52:42'),
(72, 'Miraggio Gaby Denim Hobo Shoulder Bag for Women', '', 'all', 'The Miraggio Gaby Denim Hobo Shoulder Bag for Women is a perfect blend of casual charm and modern elegance. Crafted from high-quality denim with refined detailing, this hobo-style shoulder bag offers a relaxed yet stylish look that complements both everyday and semi-formal outfits. Its spacious interior allows ample room for daily essentials, while the comfortable shoulder strap ensures easy carrying throughout the day. Designed with a chic silhouette and subtle accents, the Miraggio Gaby bag adds a trendy touch to any ensemble, making it an ideal choice for women who love fashion, comfort, and practicality in one stylish accessory.', 0, '', '', 2000.00, 23, 2, '1759676110_a87f3baMHB0002HB-BR_1.avif', 1, 0, '2025-10-05 14:55:10'),
(73, 'Haute Sauce Women\'s The Arch Hobo Bag For Casual Wear', '', 'all', 'The Haute Sauce Women\'s The Arch Hobo Bag is a stylish and versatile accessory designed for effortless casual wear. Featuring a soft, slouchy silhouette, this hobo bag combines modern design with everyday practicality. Crafted from premium materials, it offers durability and a smooth texture that enhances its elegant appearance. The spacious interior provides ample room for essentials like your wallet, phone, and cosmetics, while the comfortable shoulder strap ensures ease of carrying. With its chic arch design and minimalistic detailing, the Haute Sauce Hobo Bag perfectly complements casual outfits, making it an ideal choice for women who value both comfort and contemporary style.', 0, '', '', 2050.00, 23, 3, '1759676209_HSHB2639_1_3f5bef74-266c-4a65-8235-1066a64b80e2.webp', 1, 0, '2025-10-05 14:56:49'),
(74, 'Hobo Bags for Women', '', 'all', 'Hobo Bags for Women are the perfect mix of comfort, style, and practicality. Known for their soft, slouchy shape and crescent silhouette, hobo bags bring a relaxed yet fashionable touch to any outfit. Crafted from materials like leather, suede, or fabric, they offer both durability and elegance. With spacious interiors and easy-to-carry shoulder straps, these bags are ideal for daily use—whether for work, shopping, or casual outings. Available in a variety of designs, from minimalist to embellished, women’s hobo bags add effortless charm and sophistication, making them a must-have accessory for modern, on-the-go women.', 0, '', '', 1100.00, 23, 6, '1759676300_H-1166-SB-CRB-1-1-600x800.webp', 1, 0, '2025-10-05 14:58:20'),
(75, 'Canvas Hobo Crossbody Shoulder Tote Bag for Women', '', 'all', 'The Canvas Hobo Crossbody Shoulder Tote Bag for Women is a versatile and stylish accessory designed for everyday comfort and convenience. Made from durable, lightweight canvas material, this bag offers both strength and flexibility, perfect for casual outings or daily errands. Its multi-functional design allows it to be worn as a hobo bag, crossbody, or shoulder tote, giving you multiple styling options to match any occasion. With a spacious interior and secure compartments, it easily accommodates essentials like books, wallets, and personal items. Combining practicality with effortless charm, this canvas hobo tote bag is ideal for women who value fashion, comfort, and functionality in one chic accessory.', 0, '', '', 800.00, 23, 3, '1759676386_Canvas-Hobo-Crossbody-Shoulder-Tote-Bag-for-Women-and-Men-W-Multi-Pocket-Casual-Purse-Messenger-Bags-Travel-Work-Green-White.avif', 1, 0, '2025-10-05 14:59:46'),
(76, 'Women\'s Bags Large-Capacity Soft Leather Hobo Bag', '', 'all', 'The Women’s Large-Capacity Soft Leather Hobo Bag is a perfect blend of elegance, comfort, and practicality. Crafted from high-quality soft leather, this bag offers a luxurious feel with exceptional durability. Its spacious interior provides ample room for all your daily essentials—such as a wallet, phone, makeup, and even small accessories—making it ideal for work, travel, or casual outings. Designed with a relaxed hobo silhouette and a comfortable shoulder strap, it ensures effortless style and ease of carrying. Whether paired with formal or casual attire, this soft leather hobo bag adds a touch of sophistication and timeless charm to every look.', 0, '', '', 640.00, 23, 5, '1759676501_images (2).jpeg', 1, 0, '2025-10-05 15:01:41'),
(77, 'Womens Messenger Bag', '', 'all', 'The Women’s Messenger Bag is a stylish and functional accessory designed for modern, on-the-go lifestyles. Characterized by its sleek rectangular shape and long adjustable strap, it can be worn comfortably across the body or over the shoulder for hands-free convenience. Crafted from durable materials such as leather, canvas, or nylon, it combines practicality with contemporary style. With multiple compartments and secure closures, this bag is perfect for carrying essentials like tablets, wallets, notebooks, and cosmetics. Ideal for work, travel, or casual outings, the women’s messenger bag offers a perfect balance of elegance, organization, and everyday comfort.', 0, '', '', 450.00, 22, 3, '1759676648_images (3).jpeg', 1, 0, '2025-10-05 15:04:08'),
(78, 'Miraggio Bianca Laptop Messenger Bag', '', 'all', 'The Miraggio Bianca Laptop Messenger Bag is a perfect combination of style, sophistication, and functionality. Designed for the modern woman, this elegant bag is crafted from premium-quality materials that ensure durability and a refined look. Its structured design features a spacious interior with a padded compartment to securely hold a laptop, along with additional pockets for essentials like documents, chargers, and stationery. The adjustable shoulder strap offers comfort and versatility, making it ideal for work, meetings, or travel. With its sleek silhouette and contemporary finish, the Miraggio Bianca Laptop Messenger Bag adds a touch of professional elegance to any outfit while keeping you organized and stylish on the go.', 0, '', '', 1000.00, 22, 5, '1759676750_shopping (33).webp', 1, 0, '2025-10-05 15:05:50'),
(79, 'EUME Attache Messenger Bag', '', 'all', 'The EUME Attaché Messenger Bag is a sleek and versatile accessory designed for both style and practicality. Crafted from premium, durable materials, this bag offers a refined look that’s perfect for professional and casual settings alike. Its spacious main compartment easily accommodates laptops, tablets, documents, and other daily essentials, while multiple pockets ensure organized storage. The adjustable shoulder strap provides comfort for all-day wear, and the sturdy design enhances both functionality and sophistication. Whether for office commutes, meetings, or travel, the EUME Attaché Messenger Bag combines elegance, efficiency, and durability—making it an ideal choice for the modern professional.', 0, '', '', 3000.00, 22, 5, '1759676828_shopping (34).webp', 1, 0, '2025-10-05 15:07:08'),
(80, 'Fastrack Girls\' Messenger Sling Bag', '', 'all', 'The Fastrack Girls\' Messenger Sling Bag is a trendy and functional accessory designed for young, fashion-forward individuals. With its compact yet spacious design, this bag perfectly balances style and practicality, making it ideal for daily use, college, or casual outings. Crafted from high-quality, durable materials, it offers long-lasting performance and a sleek, modern look. The adjustable sling strap ensures comfort and ease of carrying, while multiple compartments help keep essentials like a phone, wallet, and makeup neatly organized. Combining vibrant design with everyday convenience, the Fastrack Messenger Sling Bag adds a fun and youthful touch to any outfit.', 0, '', '', 1187.00, 22, 3, '1759676903_shopping (35).webp', 1, 0, '2025-10-05 15:08:23'),
(81, 'House Of Common Women Multicolor Messenger Bag', '', 'all', 'The House of Common Women Multicolor Messenger Bag is a vibrant and stylish accessory that adds a bold touch to any outfit. Designed with a playful mix of colors and modern patterns, this bag perfectly blends fashion with functionality. Crafted from high-quality materials, it offers durability and a premium finish, making it suitable for daily use, college, or casual outings. The spacious interior provides ample room for essentials like a phone, wallet, keys, and makeup, while the adjustable shoulder strap ensures comfort and versatility. Chic, colorful, and practical, the House of Common Multicolor Messenger Bag is ideal for women who love to express their individuality through their accessories.', 0, '', '', 285.00, 22, 2, '1759676978_shopping (36).webp', 1, 0, '2025-10-05 15:09:38'),
(82, 'Zouk Women\'s Printed Jute Structured Satchel', '', 'all', 'The Zouk Women\'s Printed Jute Structured Satchel is a beautiful fusion of traditional charm and modern design. Crafted from eco-friendly jute material, this satchel offers a sustainable yet stylish option for everyday use. Its structured silhouette ensures a polished look, while the vibrant Indian-inspired prints add a touch of cultural elegance. The bag features a spacious interior with well-organized compartments, perfect for carrying essentials like a wallet, phone, makeup, and small accessories. Designed with sturdy handles and a comfortable strap, it provides both convenience and sophistication. Perfect for work, travel, or casual outings, the Zouk Printed Jute Satchel combines sustainability, functionality, and timeless ethnic style.', 0, '', '', 1459.00, 19, 4, '1759677089_shopping (37).webp', 1, 0, '2025-10-05 15:11:29'),
(83, 'Fastrack Women\'s Quilted Satchel', '', 'all', 'The Fastrack Women\'s Quilted Satchel is a chic and contemporary accessory that perfectly balances elegance with everyday practicality. Featuring a stylish quilted design, this satchel adds a touch of sophistication to any outfit, making it ideal for both casual outings and semi-formal occasions. Crafted from high-quality materials, it offers durability along with a soft, premium finish. The structured shape provides ample space for essentials such as a wallet, phone, keys, and cosmetics, while the sturdy handles and detachable shoulder strap ensure versatile carrying options. With its blend of fashion and function, the Fastrack Quilted Satchel is a must-have accessory for women who love modern style with a classic edge.', 0, '', '', 764.00, 19, 2, '1759677182_shopping (38).webp', 1, 0, '2025-10-05 15:13:02'),
(84, 'Women\'s Self Design Satchel', '', 'all', 'The Women’s Self-Design Satchel is a stylish and elegant accessory that adds a touch of sophistication to any look. Featuring an intricate self-design pattern, this satchel showcases subtle detailing that enhances its refined appeal. Crafted from high-quality materials, it offers durability and a smooth, polished finish suitable for both daily use and special occasions. The structured silhouette provides ample space for essentials like a phone, wallet, and makeup, while sturdy handles and a detachable strap ensure versatile carrying options. Perfect for work, travel, or casual outings, the Women’s Self-Design Satchel effortlessly combines fashion, functionality, and timeless charm.', 0, '', '', 991.00, 19, 6, '1759677252_shopping (39).webp', 1, 0, '2025-10-05 15:14:12'),
(85, 'Women\'s Urban Satchel Bag', '', 'all', 'The Women’s Urban Satchel Bag is a perfect blend of modern style and everyday functionality. Designed with an urban-chic aesthetic, this satchel features clean lines, sleek detailing, and a structured silhouette that complements both casual and professional outfits. Crafted from premium-quality materials, it offers durability and a refined finish for long-lasting use. The spacious interior is ideal for carrying essentials such as a wallet, phone, tablet, and makeup, while sturdy top handles and an optional shoulder strap provide versatile carrying options. Stylish, practical, and contemporary, the Women’s Urban Satchel Bag is the ultimate accessory for city life and modern elegance.', 0, '', '', 917.00, 19, 3, '1759677330_shopping (40).webp', 1, 0, '2025-10-05 15:15:30'),
(86, 'Hie Women\'s Tokyo Satchel', '', 'all', 'The Hie Women’s Tokyo Satchel is a sophisticated and modern accessory designed to elevate everyday style. Inspired by contemporary urban fashion, this satchel features a sleek, structured design that blends elegance with practicality. Crafted from premium-quality materials, it offers a smooth finish, durability, and a touch of luxury. The spacious interior provides ample room for daily essentials like a wallet, phone, and makeup, while multiple compartments help keep belongings organized. With sturdy top handles and a detachable shoulder strap, it allows for versatile carrying options. Perfect for work, travel, or casual outings, the Hie Tokyo Satchel exudes effortless charm and refined sophistication.', 0, '', '', 2749.00, 19, 4, '1759677406_shopping (41).webp', 1, 0, '2025-10-05 15:16:46');
INSERT INTO `products` (`id`, `name`, `color`, `category`, `description`, `quantity`, `brand`, `age`, `price`, `category_id`, `qty`, `image`, `status`, `trending`, `created_at`) VALUES
(87, 'Women Shoulder Bags ', '', 'all', 'Women’s Shoulder Bags are timeless accessories that combine style, comfort, and functionality. Designed to be carried effortlessly on the shoulder, these bags are perfect for everyday use, offering both elegance and convenience. Crafted from premium materials such as leather, canvas, or fabric, they come in a variety of designs — from minimalist and structured to soft and slouchy silhouettes. With spacious interiors and multiple compartments, they provide ample room for daily essentials like wallets, phones, cosmetics, and small accessories. Ideal for work, shopping, or casual outings, women’s shoulder bags seamlessly blend practicality with chic fashion, making them an essential part of every woman’s wardrobe.', 0, '', '', 789.00, 18, 10, '1759677532_32416169.webp', 1, 0, '2025-10-05 15:18:52'),
(88, 'Satchel Purses, Shoulder Bags for Women', '', 'all', 'Satchel Purses and Shoulder Bags for Women are versatile and stylish accessories that perfectly balance fashion with practicality. Satchel purses feature a structured design, often with top handles and additional straps, offering an elegant and organized way to carry essentials like wallets, phones, and makeup. Shoulder bags, on the other hand, provide effortless convenience with a comfortable strap that allows hands-free carrying, making them ideal for daily use, work, or casual outings. Crafted from high-quality materials such as leather, faux leather, or durable fabrics, these bags come in a variety of designs, colors, and finishes to suit different styles. Combining functionality, spacious interiors, and chic aesthetics, satchel purses and shoulder bags are essential accessories for women who value both style and practicality.', 0, '', '', 1000.00, 18, 3, '1759677620_ZB11003001_onmodel.webp', 1, 0, '2025-10-05 15:20:20'),
(89, 'Women\'s Shoulder Bags JIMMY CHOO', '', 'all', 'JIMMY CHOO is a world-renowned luxury fashion brand, best known for its high-end shoes, handbags, and accessories. Founded in 1996 by Malaysian designer Jimmy Choo and British Vogue accessories editor Tamara Mellon, the brand quickly became synonymous with glamour, elegance, and red-carpet style. Jimmy Choo products are crafted from premium materials with meticulous attention to detail, offering iconic designs that combine sophistication with contemporary fashion. Beyond shoes, the brand’s handbags, clutches, and leather goods have gained a strong following among celebrities and fashion enthusiasts worldwide. Known for its luxurious aesthetics and statement-making designs, JIMMY CHOO continues to be a symbol of modern luxury and high fashion.', 0, '', '', 1200.00, 18, 3, '1759677700_BARHOBOSBKL_027769_MODEL_vg811.jpg', 1, 0, '2025-10-05 15:21:40'),
(90, 'Mango Shoulder Bag with Buckles', '', 'all', 'The Mango Shoulder Bag with Buckles is a stylish and functional accessory that combines classic design with modern detailing. Crafted from high-quality materials, this shoulder bag features durable construction and a sleek finish, ensuring both elegance and longevity. The prominent buckle accents add a touch of sophistication and contemporary flair, while the spacious interior provides ample room for essentials like a wallet, phone, keys, and small personal items. With a comfortable shoulder strap for easy carrying, the Mango Shoulder Bag with Buckles is perfect for daily use, casual outings, or semi-formal occasions, making it a versatile and fashionable choice for women.', 0, '', '', 1820.00, 18, 3, '1759677809_shopping (42).webp', 1, 0, '2025-10-05 15:23:29'),
(91, 'Mango Shoulder Bag with Strap', '', 'all', 'The Mango Shoulder Bag with Strap is a versatile and chic accessory designed for everyday convenience and style. Crafted from premium-quality materials, it combines durability with a polished, fashionable look. The adjustable shoulder strap allows for comfortable, hands-free carrying, while the spacious interior provides ample room for essentials like a wallet, phone, keys, and cosmetics. Its sleek design and subtle detailing make it suitable for both casual outings and semi-formal occasions. Stylish, practical, and elegant, the Mango Shoulder Bag with Strap is a must-have accessory for women seeking both functionality and contemporary fashion.', 0, '', '', 2454.00, 18, 6, '1759677885_shopping (43).webp', 1, 0, '2025-10-05 15:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `mobile` int(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `mobile`, `email`, `password`) VALUES
(1, 'umar', 'sayyed', 0, 'sufiyansayyed425@gmail.com', '$2y$10$sFa3c58OwtbMFj47yaY8fOqtvk1h7NFa1fdPHGFDrDgI95p.iafiS'),
(4, 'muzammil', 'shaikh', 0, 'shaikhmuzammil9937@gmail.com', '$2y$10$i18.MOaZDih1mnCBoRCSc.mZgZZ79vUvl8VWM1D6RNCxU9nm0Pcvu'),
(5, 'Ismaiil', 'shaikh', 0, 'Ismailshaikh@gmail.com', '$2y$10$fnRE/W6GXyHwba3ROxveT..r.xnyS1GhxmdZGzcQSYu4vuP2JPv1y'),
(7, 'umar', 'sayyed', 0, 'sufiyansayyed42@gmail.com', '$2y$10$Jrdhtqxk/U8ol/k9qFT/x.4hcavyVl03GvD6jRgCCv3YUbeykMOAC'),
(10, 'umar', 'sayyed', 0, 'sufiyansayye@gmail.com', '$2y$10$kFkX7N2yp/qsYPjq1wEkt.jPcYWxGR8xUPCD1xPnzJgQ07VyZJZ6y'),
(11, 'sufiyan', 'shaikh', 0, 'sn298715@gmail.com', '$2y$10$/zdpXT2TD097pHn6A.p9QOyoaUT.waZzba1kiFYvtYsWcJQEwW1Iq'),
(12, 'sufiyan', 'shaikh', 0, 'sufiyan@gmail.com', '$2y$10$g1gR0UDjp9Ov3Ec/zmvN8OVg8fPBQybvx7HBtI04zdblmixZNp4EC'),
(14, 'umar', 'sayyed', 0, 'sufi@gmail.com', '$2y$10$3Ju/hWu0fNZ/z1l767r7rOX2ZUSopN9jzUI2hgKffQTyKcofX7Ury'),
(15, 'vdcgd', 'hdfte', 0, 'sufiya@gmail.com', '$2y$10$4mAw70s3SUdrOCB1KpnC6.WCpzZn7lwvztmuhzFcS6YvC.0/a/NOm'),
(16, 'umar', 'khan', 0, 'umae@gmail.com', '$2y$10$LjJp5nvIv1gFm/N3myZADOkXuHgibQPYKHL6LbF92amVdCUNWmk5S'),
(17, 'umar', 'sayyed', 0, 'sayyed425@gmail.com', '$2y$10$Jlam0f5FyKSyvSAnUNijVOgp6LSadsg9NYaOGcz/X0IGpjYTlJ1R6'),
(18, 'fat', 'sayyed', 2147483647, 'sayyed@gmail.com', '$2y$10$ZAgbCfxL6fZSiNpq9VSG1uis4hBx8g4Gg2SvnH9pjWAZ4bmsPaYBG'),
(20, 'umar', 'shaikh', 2147483647, 'sufiyan425@gmail.com', '$2y$10$kiNnJHRp7XLkFyFxmJMy1uBtpKMQJYKp9ADsbHXPPwyaUBcc4mXYi'),
(23, 'umar', 'sayyed', 913621076, 'sufiyansay@gmail.com', '$2y$10$u15PXaJRHNGlOqPvHGG6tO2KR22V/Dpkjv4/.yDAdwEN6Hv4iRG3O'),
(25, 'Ismaiil', 'sayyed', 44645, 'su@gmail.com', '$2y$10$9qo6EO.u2qa/dhGBSL1lSuEp0PSdqfA.UGh1k67u7HMcJG.NIQKC2'),
(26, 'vdcgd', 'shaikh', 5344, 'FATU@gmail.com', '$2y$10$VcYJIV1YXdcHWGvP9nBJX.ia4nJInhqRmj.qN5DdVg0DPz4f7eYOy'),
(30, 'muzammil', 'shaikh', 2147483647, 'javed@pathan.com', '$2y$10$uxr7Fo2zOH3icQ/4wE4S8OA.F6NGUEc75eczYBOOaMF9ynfSHXBKK'),
(34, 'muzammil', 'shaikh', 0, 'example@gmail.com', '$2y$10$xgat0AZOrSwAh/xMFM2gw.X6Je.6m1m/JAsblQ3BpHk6BLo/jr7MW'),
(35, 'demo', 'demo', 0, 'demo@gmail.com', '$2y$10$AzGHsnrdqAMWlWdLjlH4/.HvVmNlbR6bDT7lcHYJxVE2ed.TJCRle'),
(36, 'UMAR', 'GANDU', 0, 'UMAR@123.COM', '$2y$10$vIE4zNzLaGqYhIpT7BigC.40KsFAgRyUUuCMx.URTtgHA0WX7pC4m'),
(37, 'muzammil', 'shaikh', 0, 'xyz@gmail.com', '$2y$10$tnEQqwPIzPbwdKJNwwLm/eFc9wZrR9mh6ZBtVqQA0p/2Evnmtr3P.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
