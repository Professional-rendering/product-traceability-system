-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 01:39 PM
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
-- Database: `product_traceability`
--

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `batch_id` int(11) NOT NULL,
  `batch_code` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `production_date` date NOT NULL,
  `production_line` varchar(100) NOT NULL,
  `operator_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`batch_id`, `batch_code`, `product_id`, `production_date`, `production_line`, `operator_name`, `quantity`, `status`) VALUES
(1, 'BATCH001', 1, '2026-05-08', 'Γραμμή 1', 'Νίκος Παπαδόπουλος', 1000, 'Ολοκληρώθηκε'),
(2, 'BATCH002', 2, '2026-05-08', 'Γραμμή 2', 'Μαρία Κωνσταντίνου', 800, 'Σε Έλεγχο'),
(3, 'BATCH003', 1, '2026-05-08', 'Γραμμή 3', 'Χάρης Φασιάνης', 1000, 'Ολοκληρώθηκε');

-- --------------------------------------------------------

--
-- Table structure for table `batch_materials`
--

CREATE TABLE `batch_materials` (
  `id` int(11) NOT NULL,
  `batch_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `quantity_used` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batch_materials`
--

INSERT INTO `batch_materials` (`id`, `batch_id`, `material_id`, `quantity_used`) VALUES
(1, 1, 1, 950.00),
(2, 1, 2, 1000.00),
(3, 2, 3, 400.00),
(4, 2, 4, 800.00),
(5, 3, 5, 1200.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_code`, `product_name`, `category`, `description`) VALUES
(1, 'PRD001', 'Συσκευασμένο Γάλα 1L', 'Τρόφιμα', 'Παστεριωμένο γάλα σε συσκευασία 1 λίτρου'),
(2, 'PRD002', 'Χυμός Πορτοκάλι 500ml', 'Ροφήματα', 'Φυσικός χυμός πορτοκαλιού'),
(3, 'PRD003', 'Νερό 1.5L', 'Ροφήματα', 'Εμφιαλωμένο νερό');

-- --------------------------------------------------------

--
-- Table structure for table `quality_control`
--

CREATE TABLE `quality_control` (
  `qc_id` int(11) NOT NULL,
  `batch_id` int(11) NOT NULL,
  `check_date` date NOT NULL,
  `result` varchar(50) NOT NULL,
  `comments` text DEFAULT NULL,
  `inspector_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quality_control`
--

INSERT INTO `quality_control` (`qc_id`, `batch_id`, `check_date`, `result`, `comments`, `inspector_name`) VALUES
(1, 1, '2026-05-08', 'Επιτυχία', 'Η παρτίδα πληροί τις προδιαγραφές', 'Γιώργος Ελεγκτής'),
(2, 2, '2026-05-08', 'Εκκρεμεί', 'Αναμένεται τελικός έλεγχος', 'Ελένη Ιωάννου'),
(3, 3, '2026-06-01', 'Επιτυχία', 'Η παρτίδα πληροί τις τεχνικές προδιαγραφές', 'Χάρης Φασιάνης');

-- --------------------------------------------------------

--
-- Table structure for table `raw_materials`
--

CREATE TABLE `raw_materials` (
  `material_id` int(11) NOT NULL,
  `material_code` varchar(50) NOT NULL,
  `material_name` varchar(100) NOT NULL,
  `supplier` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `raw_materials`
--

INSERT INTO `raw_materials` (`material_id`, `material_code`, `material_name`, `supplier`) VALUES
(1, 'MAT001', 'Γάλα Πρώτης Ύλης', 'Dairy Supplier A'),
(2, 'MAT002', 'Πλαστική Συσκευασία 1L', 'Pack Solutions'),
(3, 'MAT003', 'Συμπύκνωμα Πορτοκαλιού', 'Fruit Supplier SA'),
(4, 'MAT004', 'Μπουκάλι 500ml', 'Bottle Tech'),
(5, 'MAT005', 'Καπάκι Συσκευασίας', 'Plastic Parts AE');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`batch_id`),
  ADD UNIQUE KEY `batch_code` (`batch_code`),
  ADD KEY `fk_batches_product` (`product_id`);

--
-- Indexes for table `batch_materials`
--
ALTER TABLE `batch_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_batch_materials_batch` (`batch_id`),
  ADD KEY `fk_batch_materials_material` (`material_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `quality_control`
--
ALTER TABLE `quality_control`
  ADD PRIMARY KEY (`qc_id`),
  ADD UNIQUE KEY `batch_id` (`batch_id`);

--
-- Indexes for table `raw_materials`
--
ALTER TABLE `raw_materials`
  ADD PRIMARY KEY (`material_id`),
  ADD UNIQUE KEY `material_code` (`material_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `batch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `batch_materials`
--
ALTER TABLE `batch_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quality_control`
--
ALTER TABLE `quality_control`
  MODIFY `qc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batches`
--
ALTER TABLE `batches`
  ADD CONSTRAINT `fk_batches_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `batch_materials`
--
ALTER TABLE `batch_materials`
  ADD CONSTRAINT `fk_batch_materials_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`batch_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_batch_materials_material` FOREIGN KEY (`material_id`) REFERENCES `raw_materials` (`material_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `quality_control`
--
ALTER TABLE `quality_control`
  ADD CONSTRAINT `fk_quality_control_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`batch_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
