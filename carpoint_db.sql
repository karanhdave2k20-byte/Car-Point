-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 12:11 PM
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
-- Database: `carpoint_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `make_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(25,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `vehicle_id`, `make_id`, `quantity`, `total_price`) VALUES
(2, 3, 3, 3, 3, 15000000.00),
(4, 3, 3, 3, 1, 5000000.00),
(5, 3, 1, 1, 1, 3500000.00),
(6, 3, 1, 1, 1, 3500000.00),
(7, 3, 8, 1, 1, 4500000.00),
(8, 3, 1, 1, 5, 17500000.00),
(9, 3, 1, 1, 5, 17500000.00),
(10, 3, 1, 1, 5, 17500000.00),
(11, 3, 1, 1, 7, 24500000.00),
(12, 3, 1, 1, 7, 24500000.00),
(14, 3, 1, 1, 7, 24500000.00),
(15, 3, 3, 3, 3, 15000000.00),
(16, 3, 3, 3, 1, 5000000.00),
(17, 2, 27, 19, 1, 1000000.00),
(19, 2, 12, 16, 1, 6500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `colours`
--

CREATE TABLE `colours` (
  `id` int(1) NOT NULL,
  `colour` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `colours`
--

INSERT INTO `colours` (`id`, `colour`) VALUES
(1, 'Red'),
(2, 'Blue'),
(3, 'Black'),
(4, 'White'),
(5, 'Grey'),
(6, 'Orange');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `phone`, `email`) VALUES
(1, 'Raj Driver', '1234567890', 'Raj72728@gmail.com'),
(2, 'Krishna Driver', '9876543210', 'Krishna8223@gm.com');

-- --------------------------------------------------------

--
-- Table structure for table `manufacturers`
--

CREATE TABLE `manufacturers` (
  `make_id` int(1) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(250) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contact` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `manufacturers`
--

INSERT INTO `manufacturers` (`make_id`, `name`, `address`, `email`, `contact`) VALUES
(1, 'Toyota', 'Tokyo, Japan', 'toyotamotors@gmail.com', '0112481458'),
(2, 'Nissan', 'Nipon, Japan', 'nissan@gmail.com', '0112546987'),
(3, 'Mitsubishi', 'Nipon, Japan', 'Mitsubishi@gmail.com', '0112546987'),
(4, 'Tata', 'India', 'tata@gmail.com', '0748545687'),
(5, 'Leyland', 'India', 'leyland@gmail.com', '0112364587'),
(13, 'BMW', 'Germany', 'bmw@gmail.com', '0121545678'),
(14, 'Ferrari', 'Florence, Italy', 'ferrari@gmail.com', '154584518'),
(16, 'Mercedes', 'MAA AMAR ROW HOUSE NEAR SARTHANA POLICE CHOKI', 'shubhambeladiya1515@gmail.com', '9998756453'),
(17, 'Audi', 'nana varcha', 'Beladiyashubham@gmail.com', '0987654321'),
(18, 'MG', 'nana varcha', 'admin@gmail.com', '7483940394'),
(19, 'Ford', ' MAA AMAR ROW HOUSE NEAR SARTHANA POLICE CHOKI', 'Beladiyashubham@gmail.com', '9998756453');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `make` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `paid_amount` decimal(25,2) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `make`, `model`, `quantity`, `paid_amount`, `timestamp`, `order_status`) VALUES
(1, 2, 'Toyota', 'Corolla', 1, 180000.00, '2020-04-18 17:50:55', 0),
(2, 2, 'Nissan', 'Sunny ', 1, 40000.00, '2020-04-18 18:21:34', 0),
(3, 2, 'Nissan', 'Sunny ', 1, 40000.00, '2020-04-18 18:26:41', 0),
(4, 2, 'Mitsubishi', 'Lancer', 1, 150000.00, '2020-04-19 11:05:39', 0),
(5, 2, 'Toyota', 'Corolla', 2, 280000.00, '2025-04-10 09:32:09', 0),
(6, 2, 'Toyota', 'Corolla', 1, 180000.00, '2025-04-10 09:47:17', 0),
(7, 3, 'Toyota', 'altis', 1, 100000.00, '2025-04-10 10:02:02', 0),
(8, 3, 'Toyota', 'altis', 1, 100000.00, '2025-04-10 10:02:34', 0);

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `part_id` int(11) NOT NULL,
  `part_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`part_id`, `part_name`, `description`, `price`, `image`, `created_at`) VALUES
(3, 'Car Battery', 'Powers the vehicle’s electrical system and starts the engine. A healthy battery ensures smooth starts and prevents electrical failures.', 7000.00, 'pngtree-illustration-of-a-car-battery-png-image_1151933677687687.png', '2025-04-09 10:32:14'),
(5, 'Brake Pads', 'These create friction with the brake rotors to slow or stop the car. Replacing worn pads is essential for safe braking.', 4000.00, 'image-removebg-preview (7).png', '2025-04-09 10:35:36'),
(6, 'Air Filter', 'Filters dust and debris from the air entering the engine. A clean air filter helps maintain good mileage and engine power.', 800.00, 'image-removebg-preview (8).png', '2025-04-09 10:37:23'),
(8, 'Oil Filter', 'Removes contaminants from engine oil. Regular changes keep your engine clean and running smoothly.', 597.00, 'image-removebg-preview (9).png', '2025-04-09 10:41:43'),
(9, 'Spark Plugs', 'Ignite the fuel-air mix in the engine. They play a critical role in starting your car and maintaining fuel efficiency.', 499.00, 'image-removebg-preview (10).png', '2025-04-09 10:43:44'),
(10, 'Headlight Assembly', 'Complete unit including bulb and casing. Provides visibility at night and during bad weather. Also important for vehicle safety.\r\n\r\n', 8000.00, 'image-removebg-preview (11).png', '2025-04-09 10:46:48'),
(14, 'Side Mirrors', 'Helps the driver see behind and beside the car for safe lane changes and reversing.\r\n\r\n', 2999.00, 'image-removebg-preview (15).png', '2025-04-09 10:52:56'),
(15, 'Wiper Blades', 'Clears rain and debris from the windshield. Important for visibility in bad weather.', 1499.00, 'image-removebg-preview (16).png', '2025-04-09 10:54:43'),
(16, 'Fuel Pump', 'Sends fuel from the tank to the engine. A failing fuel pump can cause misfires or no-start conditions.', 10000.00, 'image-removebg-preview (17).png', '2025-04-09 10:56:08');

-- --------------------------------------------------------

--
-- Table structure for table `rent_car_requests`
--

CREATE TABLE `rent_car_requests` (
  `id` int(11) NOT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `description`, `price`, `image`, `created_at`) VALUES
(9, 'Car Wash', 'A car wash is a facility or event where vehicles are cleaned, either by self-service or with the help of attendants, and can range from simple exterior washes to full-service cleaning, including interior detailing. ', 700.00, '—Pngtree—car wash service_5634048.png', '2025-04-09 09:38:45'),
(11, 'Oil Change', 'An oil change involves removing used engine oil and replacing it with fresh oil, along with replacing the oil filter to maintain engine lubrication and prevent wear and tear. ', 6000.00, 'mechanic-changing-engine-oil-car-vehicle.jpg', '2025-04-09 09:47:37'),
(14, 'Tire Rotation', 'Rotating tires to different positions to promote even tire wear, extend tire lifespan, and improve vehicle handling. This service is essential for maintaining balanced traction and safety', 600.00, '43025.jpg', '2025-04-09 10:05:17'),
(15, 'Battery Replacement', 'Replacing the car\'s battery with a new one to ensure reliable starting and proper functioning of the vehicle\'s electrical systems. A timely replacement prevents unexpected breakdowns.', 1699.00, 'bfhiluhfkdsjf.jpg', '2025-04-09 10:17:41'),
(16, 'Engine Diagnostics', 'Using specialized tools to scan and diagnose engine issues, identifying problems related to performance, emissions, and other critical components. This service aids in timely repairs and maintaining engine health.', 1200.00, 'muscular-car-service-worker-repairing-vehicle_146671-19605.avif', '2025-04-09 10:19:31'),
(17, 'Wheel Alignment', 'Adjusting the angles of the wheels to the manufacturer\'s specifications to ensure proper vehicle handling, prevent uneven tire wear, and improve fuel efficiency.', 1500.00, 'Alignment.png', '2025-04-09 10:21:13'),
(18, 'AC Service', ' Inspecting and refilling AC refrigerant, checking the compressor, cleaning vents, and ensuring the air conditioning system functions efficiently, providing optimal cooling performance.', 1499.00, 'istockphoto-1318616314-612x612.jpg', '2025-04-09 10:22:50'),
(19, 'Transmission Service', 'Flushing out old transmission fluid and replacing it with new fluid, inspecting the transmission system for leaks or wear, ensuring smooth gear shifts and prolonging transmission life.', 8000.00, 'istockphoto-510058550-612x612111.jpg', '2025-04-09 10:24:04'),
(20, 'Coolant Flush', 'Draining and refilling the engine coolant to prevent overheating, corrosion, and freezing, ensuring the engine operates within optimal temperature ranges.', 1200.00, '111.jpeg', '2025-04-09 10:25:40');

-- --------------------------------------------------------

--
-- Table structure for table `test_drives`
--

CREATE TABLE `test_drives` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `test_date` date NOT NULL,
  `test_time` time NOT NULL,
  `status` enum('pending','approved','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_drive_requests`
--

CREATE TABLE `test_drive_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_model` varchar(255) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transmissions`
--

CREATE TABLE `transmissions` (
  `id` int(1) NOT NULL,
  `transmission_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transmissions`
--

INSERT INTO `transmissions` (`id`, `transmission_type`) VALUES
(1, 'Manual'),
(2, 'Automatic');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `birthday` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `username` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` char(12) NOT NULL,
  `password` varchar(200) NOT NULL,
  `user_type` int(1) NOT NULL,
  `user_status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `birthday`, `gender`, `username`, `email`, `contact`, `password`, `user_type`, `user_status`) VALUES
(1, 'Admin', 'User', '1995-05-20', 'male', 'admin', 'admin@test.com', '918799208213', '202cb962ac59075b964b07152d234b70', 0, 1),
(2, 'Test', 'User', '1995-06-20', 'male', 'testuser', 'test@gmail.com', '916351396239', '202cb962ac59075b964b07152d234b70', 1, 1),
(3, 'Harsh', 'Beladiya', '2000-04-02', 'male', 'harshbeladiya', 'harshbeladiya@gmail.com', '918200177285', '202cb962ac59075b964b07152d234b70', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `vehicle_id` int(11) NOT NULL,
  `make` int(11) NOT NULL,
  `model` varchar(50) NOT NULL,
  `year` year(4) NOT NULL,
  `engine_capacity` decimal(2,1) NOT NULL,
  `transmission` int(1) NOT NULL,
  `horsepower` int(4) NOT NULL,
  `vehicle_condition` varchar(50) NOT NULL,
  `colour` int(1) NOT NULL,
  `convertible` tinyint(1) NOT NULL DEFAULT 0,
  `seats` int(1) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `in_stock` tinyint(1) NOT NULL DEFAULT 1,
  `image_link` varchar(200) NOT NULL,
  `per_day_price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`vehicle_id`, `make`, `model`, `year`, `engine_capacity`, `transmission`, `horsepower`, `vehicle_condition`, `colour`, `convertible`, `seats`, `price`, `in_stock`, `image_link`, `per_day_price`) VALUES
(1, 1, 'Corolla', '2015', 3.0, 2, 200, 'Brand New', 1, 0, 5, 180000.00, 1, '2020041221053614598.jpg', 0.00),
(2, 2, 'Sunny ', '2016', 4.0, 2, 500, 'Recondition', 2, 0, 4, 40000.00, 1, '2020041221065455181.jpg', 0.00),
(3, 3, 'Lancer', '2018', 7.0, 1, 450, 'Brand New', 3, 0, 2, 160000.00, 1, '2020041221090115711.jpg', 0.00),
(8, 1, 'Corolla', '2018', 2.6, 2, 280, 'Brand New', 4, 0, 4, 90000.00, 1, '2020041421122449929.jpg', 0.00),
(12, 16, 'Benz C-Class', '2022', 1.4, 2, 147, 'Brand New', 5, 0, 5, 6500000.00, 1, '202504091310107978.png', 2000.00),
(13, 16, 'E 200d', '2024', 3.0, 2, 194, 'Brand New', 2, 0, 4, 9250000.00, 1, '2025040913153897432.png', 1500.00),
(14, 16, 'G350', '2024', 3.0, 1, 576, 'Brand New', 2, 0, 4, 30000000.00, 1, '2025040913175835834.png', 0.00),
(15, 1, 'GR-s', '2024', 3.0, 2, 201, 'Brand New', 3, 0, 7, 5000000.00, 1, '2025040913204799051.png', 0.00),
(16, 1, 'altis', '2021', 1.5, 1, 180, 'Recondition', 4, 0, 5, 100000.00, 1, '2025040913224652621.png', 0.00),
(17, 1, 'Prado', '2023', 2.9, 2, 256, 'Recondition', 4, 0, 7, 20000000.00, 1, '2025040913251475793.png', 0.00),
(18, 4, 'Nexon', '2022', 2.0, 2, 169, 'Brand New', 1, 0, 4, 1500000.00, 1, '2025040913273441654.png', 0.00),
(19, 4, 'F-Pace', '2024', 2.9, 2, 300, 'Brand New', 3, 0, 4, 7200000.00, 1, '2025040913294826267.png', 0.00),
(20, 4, 'Accomplished Puls Stealth 6s At', '2024', 2.8, 2, 299, 'Recondition', 3, 0, 5, 100000.00, 1, '2025040913341643439.png', 0.00),
(21, 17, 'Q3', '2021', 2.7, 2, 188, 'Brand New', 2, 0, 5, 4000000.00, 1, '2025040913364822009.png', 0.00),
(22, 17, 'A6', '2024', 2.6, 1, 177, 'Recondition', 1, 0, 4, 98000.00, 1, '2025040913383851309.png', 0.00),
(23, 17, 'A4', '2018', 2.0, 1, 166, 'Recondition', 5, 0, 4, 40000.00, 1, '2025040913411746415.png', 0.00),
(24, 18, 'Hector', '2023', 3.1, 1, 188, 'Brand New', 1, 0, 5, 2200000.00, 1, '2025040913460618551.png', 0.00),
(25, 18, 'Comet ev', '2024', 2.2, 2, 150, 'Recondition', 4, 0, 4, 60000.00, 1, '2025040913480019260.png', 0.00),
(26, 18, 'Glosher', '2023', 2.5, 2, 222, 'Brand New', 5, 0, 7, 4000000.00, 1, '2025040913494119344.png', 0.00),
(27, 19, 'Endeavour', '2020', 2.0, 1, 199, 'Recondition', 3, 0, 5, 1000000.00, 1, '2025040913551841584.png', 0.00),
(28, 19, 'Ecosport', '2024', 2.2, 2, 189, 'Brand New', 1, 0, 5, 1100000.00, 1, '2025040913570694827.png', 0.00),
(29, 19, 'F150', '2024', 2.7, 2, 199, 'Recondition', 2, 0, 4, 70000.00, 1, '2025040914002237410.png', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `make_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `user_id`, `vehicle_id`, `make_id`, `quantity`) VALUES
(12, 1, 8, 1, 1),
(13, 1, 8, 1, 1),
(21, 3, 8, 1, 1),
(27, 2, 1, 1, 1),
(28, 2, 3, 3, 1),
(29, 2, 2, 2, 1),
(30, 2, 1, 1, 2),
(32, 2, 8, 1, 2),
(33, 1, 1, 1, 1),
(34, 2, 27, 19, 1),
(35, 2, 12, 16, 1),
(36, 2, 28, 19, 1),
(37, 2, 1, 1, 1),
(38, 3, 16, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist_items`
--

CREATE TABLE `wishlist_items` (
  `id` int(11) NOT NULL,
  `wishlist_items_id` int(11) NOT NULL,
  `item_type` enum('service','part') NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `fk_cart_user_id` (`user_id`),
  ADD KEY `fk_cart_vehicle_id` (`vehicle_id`),
  ADD KEY `fk_cart_make_id` (`make_id`);

--
-- Indexes for table `colours`
--
ALTER TABLE `colours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manufacturers`
--
ALTER TABLE `manufacturers`
  ADD PRIMARY KEY (`make_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user_id` (`user_id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`part_id`);

--
-- Indexes for table `rent_car_requests`
--
ALTER TABLE `rent_car_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `test_drives`
--
ALTER TABLE `test_drives`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `driver_id` (`driver_id`);

--
-- Indexes for table `test_drive_requests`
--
ALTER TABLE `test_drive_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transmissions`
--
ALTER TABLE `transmissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD KEY `fk_make_id` (`make`),
  ADD KEY `fk_colours_id` (`colour`),
  ADD KEY `fk_transmission_id` (`transmission`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `fk_user_id` (`user_id`),
  ADD KEY `fk_vehicle_id` (`vehicle_id`),
  ADD KEY `fk_wishlist_make_id` (`make_id`);

--
-- Indexes for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `colours`
--
ALTER TABLE `colours`
  MODIFY `id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `manufacturers`
--
ALTER TABLE `manufacturers`
  MODIFY `make_id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `part_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `rent_car_requests`
--
ALTER TABLE `rent_car_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `test_drives`
--
ALTER TABLE `test_drives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `test_drive_requests`
--
ALTER TABLE `test_drive_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transmissions`
--
ALTER TABLE `transmissions`
  MODIFY `id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_make_id` FOREIGN KEY (`make_id`) REFERENCES `manufacturers` (`make_id`),
  ADD CONSTRAINT `fk_cart_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_cart_vehicle_id` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `rent_car_requests`
--
ALTER TABLE `rent_car_requests`
  ADD CONSTRAINT `rent_car_requests_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE;

--
-- Constraints for table `test_drives`
--
ALTER TABLE `test_drives`
  ADD CONSTRAINT `test_drives_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `test_drives_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `test_drives_ibfk_3` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `fk_colours_id` FOREIGN KEY (`colour`) REFERENCES `colours` (`id`),
  ADD CONSTRAINT `fk_make_id` FOREIGN KEY (`make`) REFERENCES `manufacturers` (`make_id`),
  ADD CONSTRAINT `fk_transmission_id` FOREIGN KEY (`transmission`) REFERENCES `transmissions` (`id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_vehicle_id` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`),
  ADD CONSTRAINT `fk_wishlist_make_id` FOREIGN KEY (`make_id`) REFERENCES `manufacturers` (`make_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
