-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2025 at 06:54 PM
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
-- Database: `shagun_shine-web`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `password`) VALUES
(1, 'mahtab', '3336ea07977140cfecd770beadb0910b');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blog`
--

CREATE TABLE `tbl_blog` (
  `id` int(11) NOT NULL,
  `img` varchar(225) NOT NULL,
  `title` varchar(225) NOT NULL,
  `subtitle` varchar(225) NOT NULL,
  `text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blog`
--

INSERT INTO `tbl_blog` (`id`, `img`, `title`, `subtitle`, `text`) VALUES
(1, 'assets/images/slide1.jpg', 'The Perfect Gift for a Sparkling Home', 'By admin on February 3, 2025', 'We all know a person in our circle who is very fond of keeping everything clean and tidy. They hate to see the mess around whether it is in their home or any other home that they visit. So, whenever you are planning to gift them something, it can be…'),
(2, 'assets/images/slide2.jpg', 'Important Things To Consider While Purchasing Cleaning Products In The New Year', 'By admin on February 3, 2025', 'We all know a person in our circle who is very fond of keeping everything clean and tidy. They hate to see the mess around whether it is in their home or any other home that they visit. So, whenever you are planning to gift them something, it can be…');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cards1`
--

CREATE TABLE `tbl_cards1` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cards1`
--

INSERT INTO `tbl_cards1` (`id`, `name`, `img`) VALUES
(1, 'Brushes', 'assets/images/brush-18.jpg'),
(2, 'Floor Wipers', 'assets/images/wiper.png'),
(3, 'Mops', 'assets/images/mop.png'),
(4, 'Brooms', 'assets/images/broom.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cards2`
--

CREATE TABLE `tbl_cards2` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cards2`
--

INSERT INTO `tbl_cards2` (`id`, `name`, `img`) VALUES
(1, 'Sponge Scrub 2-In-1', 'assets/images/0412231102492-IN-1-20-MRP.jpg'),
(2, 'Scurb Pad', 'assets/images/270123115611SM-II-15-MRP.jpg'),
(3, 'Nail Saver Scrub Sponge 2-In-1', 'assets/images/270123115718S-97.jpg'),
(4, 'Dish Cloth Cleaning Pad Cloth', 'assets/images/270123120138S-40.jpg'),
(5, 'Dish Cloth Cleaning Pad 3 Pcs', 'assets/images/sp-5.jpg'),
(6, 'Dish Cloth Cleaning Pad Nylone', 'assets/images/270123120304S-12.jpg'),
(7, 'Dish Cloth Cleaning Pad Premium', 'assets/images/270123120349S-60.jpg'),
(8, 'Sponge Scrub (3pc Set)', 'assets/images/sp-6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_career`
--

CREATE TABLE `tbl_career` (
  `id` int(11) NOT NULL,
  `fname` varchar(225) NOT NULL,
  `lname` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `ref` varchar(225) NOT NULL,
  `experience` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_career`
--

INSERT INTO `tbl_career` (`id`, `fname`, `lname`, `contact`, `username`, `ref`, `experience`, `img`) VALUES
(1, 'Monu', 'King', '9911258180', 'monu@gmail.com', 'Food-hub', '5 year', 'assets/images/admin-logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_carousel`
--

CREATE TABLE `tbl_carousel` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_carousel`
--

INSERT INTO `tbl_carousel` (`id`, `name`, `img`) VALUES
(1, 'img1', 'assets/images/1.jpg'),
(2, 'img2', 'assets/images/2.jpg'),
(3, 'img3', 'assets/images/3.jpg'),
(4, 'img4', 'assets/images/4.jpg'),
(5, 'img5', 'assets/images/5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category_products`
--

CREATE TABLE `tbl_category_products` (
  `id` int(11) NOT NULL,
  `product_category` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category_products`
--

INSERT INTO `tbl_category_products` (`id`, `product_category`) VALUES
(1, 'Brushes'),
(2, 'Wipers'),
(3, 'Mops'),
(4, 'Brooms'),
(5, 'Daily-need-product');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_clients`
--

CREATE TABLE `tbl_clients` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_clients`
--

INSERT INTO `tbl_clients` (`id`, `name`, `img`) VALUES
(1, 'client1', 'assets/images/client1.jpg'),
(2, 'client2', 'assets/images/client3.jpg'),
(3, 'client3', 'assets/images/client4.png'),
(4, 'client4', 'assets/images/client5.png'),
(5, 'client5', 'assets/images/client6.png'),
(6, 'client6', 'assets/images/client7.jpg'),
(7, 'client7', 'assets/images/client8.png'),
(8, 'client8', 'assets/images/client9.png'),
(9, 'client9', 'assets/images/client10.png'),
(10, 'client10', 'assets/images/client11.jpg'),
(11, 'client11', 'assets/images/client12.png'),
(12, 'client12', 'assets/images/client13.jpg'),
(13, 'client13', 'assets/images/client14.png'),
(14, 'client14', 'assets/images/client15.jpg'),
(15, 'client15', 'assets/images/client16.jpg'),
(16, 'client16', 'assets/images/vishal.png'),
(17, 'client17', 'assets/images/v_mart.jpg'),
(18, 'client18', 'assets/images/spenncers.jpg'),
(19, 'client19', 'assets/images/nyasaa.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_form`
--

CREATE TABLE `tbl_contact_form` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `address` varchar(225) NOT NULL,
  `message` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_form`
--

INSERT INTO `tbl_contact_form` (`id`, `name`, `email`, `contact`, `address`, `message`) VALUES
(1, 'Monu', 'monu@gmail.com', '9911258180', 'Washington State, USA', 'I want to purchase something best product for my home cleaning.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_info`
--

CREATE TABLE `tbl_contact_info` (
  `id` int(11) NOT NULL,
  `cname` varchar(225) NOT NULL,
  `pname` varchar(225) NOT NULL,
  `text` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `email2` varchar(225) NOT NULL,
  `email3` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_info`
--

INSERT INTO `tbl_contact_info` (`id`, `cname`, `pname`, `text`, `email`, `email2`, `email3`) VALUES
(1, ' Shagun Shine PVT. LTD.', ' Mr. Monu (Managing Director)', 'Washington State, USA Coordinates: Latitude 47.498135, Longitude -124.848974', 'mahtab@gmail.com', 'monu@shagunshine.com', 'salesshagun@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_products`
--

CREATE TABLE `tbl_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL,
  `category_type` int(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_products`
--

INSERT INTO `tbl_products` (`id`, `product_name`, `img`, `category_type`) VALUES
(1, 'Brushes1', 'assets/images/brush-1.jpg', 1),
(2, 'Brushes2', 'assets/images/brush-2.jpg', 1),
(3, 'Brushes3', 'assets/images/brush-3.jpg', 1),
(4, 'Brushes4', 'assets/images/brush-4.jpg', 1),
(5, 'Brushes5', 'assets/images/brush-5.jpg', 1),
(6, 'Brushes6', 'assets/images/brush-6.jpg', 1),
(7, 'Brushes7', 'assets/images/brush-7.jpg', 1),
(8, 'Brushes8', 'assets/images/brush-8.jpeg', 1),
(9, 'Brushes9', 'assets/images/brush-9.jpg', 1),
(10, 'Brushes10', 'assets/images/brush-10.jpg', 1),
(11, 'Brushes11', 'assets/images/brush-11.jpg', 1),
(12, 'Brushes12', 'assets/images/brush-12.jpeg', 1),
(13, 'Brushes13', 'assets/images/brush-13.jpg', 1),
(14, 'Brushes14', 'assets/images/brush-14.jpg', 1),
(15, 'Brushes15', 'assets/images/brush-15.jpg', 1),
(16, 'Brushes16', 'assets/images/brush-16.jpeg', 1),
(17, 'Brushes17', 'assets/images/brush-17.jpg', 1),
(18, 'Brushes18', 'assets/images/brush-18.jpg', 1),
(19, 'Brushes19', 'assets/images/brush-19.jpg', 1),
(20, 'Brushes20', 'assets/images/brush-20.jpg', 1),
(21, 'Brushes21', 'assets/images/brush-21.jpg', 1),
(22, 'Brushes22', 'assets/images/brush-22.jpeg', 1),
(23, 'Brushes23', 'assets/images/brush-23.jpg', 1),
(24, 'Brushes24', 'assets/images/brush-24.jpeg', 1),
(25, 'Brushes25', 'assets/images/brush-25.jpeg', 1),
(26, 'Brushes26', 'assets/images/brush-26.png', 1),
(27, 'Brushes27', 'assets/images/brush-27.png', 1),
(28, 'Brushes28', 'assets/images/brush-28.png', 1),
(29, 'Wipers1', 'assets/images/wipers1.jpg', 2),
(30, 'Wipers2', 'assets/images/wipers2.jpg', 2),
(31, 'Wipers3', 'assets/images/wipers3.jpg', 2),
(32, 'Wipers4', 'assets/images/wipers4.jpg', 2),
(33, 'Wipers5', 'assets/images/wipers5.jpg', 2),
(34, 'Wipers6', 'assets/images/wipers6.jpg', 2),
(35, 'Wipers7', 'assets/images/wipers7.jpg', 2),
(36, 'Wipers8', 'assets/images/wipers8.jpg', 2),
(37, 'Wipers9', 'assets/images/wipers9.jpg', 2),
(38, 'Wipers10', 'assets/images/wipers10.jpg', 2),
(39, 'Wipers11', 'assets/images/wipers11.jpg', 2),
(40, 'Wipers12', 'assets/images/wipers12.jpg', 2),
(41, 'Wipers13', 'assets/images/wipers13.jpg', 2),
(42, 'Wipers14', 'assets/images/wipers14.jpg', 2),
(43, 'Wipers15', 'assets/images/wipers15.jpg', 2),
(44, 'Wipers16', 'assets/images/wipers16.jpg', 2),
(45, 'Wipers17', 'assets/images/wipers17.jpg', 2),
(46, 'Wipers18', 'assets/images/wipers18.jpg', 2),
(47, 'Mop1', 'assets/images/Mop1.jpg', 3),
(48, 'Mop2', 'assets/images/Mop2.jpg', 3),
(49, 'Mop3', 'assets/images/Mop3.jpg', 3),
(50, 'Mop4', 'assets/images/Mop4.jpg', 3),
(51, 'Mop5', 'assets/images/Mop5.jpg', 3),
(52, 'Mop6', 'assets/images/Mop6.jpg', 3),
(53, 'Mop7', 'assets/images/Mop7.jpg', 3),
(54, 'Mop8', 'assets/images/Mop8.jpg', 3),
(55, 'Mop9', 'assets/images/Mop9.png', 3),
(56, 'Mop10', 'assets/images/Mop10.png', 3),
(57, 'Mop11', 'assets/images/Mop11.png', 3),
(58, 'Mop12', 'assets/images/Mop12.png', 3),
(59, 'Mop13', 'assets/images/Mop13.png', 3),
(60, 'Mop14', 'assets/images/Mop14.png', 3),
(61, 'Broom1', 'assets/images/Broom1.jpg', 4),
(62, 'Broom2', 'assets/images/Broom2.jpg', 4),
(63, 'Broom3', 'assets/images/Broom3.jpg', 4),
(64, 'Broom4', 'assets/images/Broom4.jpg', 4),
(65, 'Broom5', 'assets/images/Broom5.jpg', 4),
(66, 'Broom6', 'assets/images/Broom6.jpg', 4),
(67, 'Broom7', 'assets/images/Broom7.jpg', 4),
(68, 'daily_product1', 'assets/images/Daily_products1.jpg', 5),
(69, 'daily_product2', 'assets/images/Daily_products2.jpg', 5),
(70, 'daily_product3', 'assets/images/Daily_products3.jpg', 5),
(71, 'daily_product4', 'assets/images/Daily_products4.jpg', 5),
(72, 'daily_product5', 'assets/images/Daily_products5.png', 5),
(73, 'daily_product6', 'assets/images/Daily_products6.jpg', 5),
(74, 'daily_product7', 'assets/images/Daily_products7.jpg', 5),
(75, 'daily_product8', 'assets/images/Daily_products8.png', 5),
(76, 'daily_product9', 'assets/images/Daily_products9.jpg', 5),
(77, 'daily_product10', 'assets/images/Daily_products10.jpg', 5),
(78, 'daily_product11', 'assets/images/Daily_products11.jpg', 5),
(79, 'daily_product12', 'assets/images/Daily_products12.jpg', 5),
(80, 'daily_product13', 'assets/images/Daily_products13.png', 5),
(81, 'daily_product14', 'assets/images/Daily_products14.png', 5),
(82, 'daily_product15', 'assets/images/Daily_products15.png', 5),
(83, 'daily_product16', 'assets/images/Daily_products16.png', 5),
(84, 'daily_product17', 'assets/images/Daily_products17.png', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_detail`
--

CREATE TABLE `tbl_product_detail` (
  `id` int(11) NOT NULL,
  `img` varchar(225) NOT NULL,
  `title` varchar(225) NOT NULL,
  `subtitle` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_detail`
--

INSERT INTO `tbl_product_detail` (`id`, `img`, `title`, `subtitle`) VALUES
(1, 'assets/images/0412231102492-IN-1-20-MRP.jpg', 'Sponge Scrub 2 In1', 'Polyester 80% + Nylon 20% with Alox + Foam (7.5x10x3cm)'),
(2, 'assets/images/270123115611SM-II-15-MRP.jpg', 'Scurb Pad (15/-) S-M2*', 'Polyester 80% + Nylon 20% with Alox (7.5x10x1cm), 2 Pcs Pack'),
(3, 'assets/images/270123115718S-97.jpg', 'Nail Saver Scrub Sponge 2in1 (2pc Set) (S-97)', 'Polyester 80% + Nylon 20% with Alox (10x7x4cm) 2pcs Set'),
(4, 'assets/images/270123120138S-40.jpg', 'Dish Cloth Cleaning Pad Cloth 4 Pcs Set 16mm (S-40)', 'Polyester+ Foam(23Density),     (5.5x3.5x15mm) 4 pcs set'),
(5, 'assets/images/sp-5.jpg', 'Dish Cloth Cleaning Pad 3 Pcs Set 20mm (S-11)', 'Polyester + Foam (23 Density,     (5.5x3.5 inch thickness 20mm)'),
(6, 'assets/images/270123120304S-12.jpg', 'Dish Cloht Cleaning Pad Nylone 4 Pcs Set 16mm (S-12)', 'Nylon+ Foam(23Density),     (5.5x3.5x15mm) 4 pcs set'),
(7, 'assets/images/270123120349S-60.jpg', 'Dish Cloth Cleaning Pad Premium Line 20mm (6Pc hanger)', 'Polyester +Foam(23 Density),   (5.5x3.5 inch, thickness 20mm)'),
(8, 'assets/images/sp-6.jpg', 'Sponge Scrub 2in1 (3pc Set) (S-79)', 'Polyester 80% + Nylon 20% with Alox (10x7.5x3cm) 3pcs Set');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slider`
--

CREATE TABLE `tbl_slider` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `img` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_slider`
--

INSERT INTO `tbl_slider` (`id`, `name`, `img`) VALUES
(1, 'Dish Cloth Cleaning Pad', 'assets/images/sp-1.jpg'),
(2, 'Floor Cleaning Cloth (Pochha)', 'assets/images/sp-2.jpg'),
(3, 'Kitchen Dusters ', 'assets/images/sp-3.jpg'),
(4, 'Daily Need Product', 'assets/images/sp-4.jpg'),
(5, 'Dish Cloth Cleaning Pad 3', 'assets/images/sp-5.jpg'),
(6, 'Sponge Scrub 2in1', 'assets/images/sp-6.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_blog`
--
ALTER TABLE `tbl_blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cards1`
--
ALTER TABLE `tbl_cards1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cards2`
--
ALTER TABLE `tbl_cards2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_career`
--
ALTER TABLE `tbl_career`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_carousel`
--
ALTER TABLE `tbl_carousel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_category_products`
--
ALTER TABLE `tbl_category_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact_form`
--
ALTER TABLE `tbl_contact_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact_info`
--
ALTER TABLE `tbl_contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_products`
--
ALTER TABLE `tbl_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_detail`
--
ALTER TABLE `tbl_product_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_slider`
--
ALTER TABLE `tbl_slider`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_blog`
--
ALTER TABLE `tbl_blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_cards1`
--
ALTER TABLE `tbl_cards1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_cards2`
--
ALTER TABLE `tbl_cards2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_career`
--
ALTER TABLE `tbl_career`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_carousel`
--
ALTER TABLE `tbl_carousel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_category_products`
--
ALTER TABLE `tbl_category_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_contact_form`
--
ALTER TABLE `tbl_contact_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contact_info`
--
ALTER TABLE `tbl_contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_products`
--
ALTER TABLE `tbl_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `tbl_product_detail`
--
ALTER TABLE `tbl_product_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_slider`
--
ALTER TABLE `tbl_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
