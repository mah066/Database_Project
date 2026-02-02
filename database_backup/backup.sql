-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 23, 2025 at 11:14 PM
-- Server version: 8.0.42
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `a30604mh`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_order`
--

CREATE TABLE `customer_order` (
  `order_id` int NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `customer_id` int NOT NULL,
  `status` enum('Placed','Assigned','In Transit','Delivered') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Placed',
  `assigned_route_id` int DEFAULT NULL,
  `delivery_address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_route`
--

CREATE TABLE `delivery_route` (
  `route_id` int NOT NULL,
  `route_date` date NOT NULL,
  `driver_id` int NOT NULL,
  `vehicle_id` int NOT NULL,
  `distribution_centre_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `department_id` int NOT NULL,
  `department_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`department_id`, `department_name`) VALUES
(5, 'Executive'),
(2, 'Finance'),
(4, 'Marketing'),
(1, 'Operations'),
(3, 'Technology');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contact`
--

CREATE TABLE `emergency_contact` (
  `contact_id` int NOT NULL,
  `employee_id` int NOT NULL,
  `emergency_name` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `emergency_relationship` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `emergency_phone` varchar(15) COLLATE utf8mb3_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `emergency_contact`
--

INSERT INTO `emergency_contact` (`contact_id`, `employee_id`, `emergency_name`, `emergency_relationship`, `emergency_phone`) VALUES
(1, 13110482, 'Hayward Norley', 'Mother', '07832 036596'),
(3, 12215877, 'Beltran Blunkett', NULL, '07615 215737'),
(4, 12315752, 'Natasha Santoro', NULL, '07084 119115'),
(7, 14316158, 'Marylynne Jonsson', '', '07437 831717');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `employee_id` int NOT NULL,
  `national_insurance_number` varchar(9) COLLATE utf8mb3_unicode_ci NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `home_address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `hired_date` date NOT NULL,
  `contract_type` enum('Full-Time','Part-Time','Freelance','Internship') COLLATE utf8mb3_unicode_ci NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `office_id` int DEFAULT NULL
) ;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`employee_id`, `national_insurance_number`, `first_name`, `last_name`, `email`, `date_of_birth`, `home_address`, `hired_date`, `contract_type`, `salary`, `department_id`, `position_id`, `office_id`) VALUES
(12215877, 'PA064813C', 'Grantham', 'Croose', 'Grantham.Croose@kilburnazon.com', '1986-05-24', '5 Jay Street', '2017-11-20', 'Full-Time', 28331.00, 1, 7, 2),
(12315752, 'AN202720C', 'Evvie', 'Chesters', 'Evvie.Chesters@kilburnazon.com', '1997-09-04', '84068 Sycamore Trail', '2015-07-14', 'Freelance', 29564.70, 1, 3, 3),
(13110482, 'PH455369B', 'Jayme', 'Greiswood', 'Jayme.Greiswood@kilburnazon.com', '1991-11-11', '70 Farragut Lane', '2018-08-16', 'Full-Time', 33681.00, 2, 9, 1),
(14316158, 'PS152291R', 'Malissia', 'Jonsson', 'u@gmail.com', '2007-10-12', '29416 Grover Alley, London', '2025-11-23', 'Internship', 40326.00, NULL, 14, NULL),
(15114920, 'DS458797C', 'Archie', 'Mongeot', 'Archie.Mongeot@kilburnazon.com', '1986-06-05', '9 Amoth Road', '2019-02-03', 'Freelance', 46420.00, 3, 14, 1);

-- --------------------------------------------------------

--
-- Table structure for table `leave_booking`
--

CREATE TABLE `leave_booking` (
  `booking_id` int NOT NULL,
  `employee_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days_taken` tinyint GENERATED ALWAYS AS (((to_days(`end_date`) - to_days(`start_date`)) + 1)) STORED,
  `status` enum('Requested','Approved','Rejected') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Requested'
) ;

-- --------------------------------------------------------

--
-- Table structure for table `leave_entitlement`
--

CREATE TABLE `leave_entitlement` (
  `employee_id` int NOT NULL,
  `year` year NOT NULL,
  `base_leave_days` tinyint NOT NULL DEFAULT '28',
  `additional_leave_days` tinyint NOT NULL DEFAULT '0',
  `total_leave_days` tinyint GENERATED ALWAYS AS ((`base_leave_days` + `additional_leave_days`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `office_location`
--

CREATE TABLE `office_location` (
  `office_id` int NOT NULL,
  `office_name` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `office_location`
--

INSERT INTO `office_location` (`office_id`, `office_name`, `description`, `address`) VALUES
(1, 'Kilburn Building', 'Kilburnazon Head Office', 'Kilburn Building, Oxford Rd, Manchester M13 9PL'),
(2, 'Nurseries Road', 'Scotland Distribution Centre', 'Nurseries Rd, Baillieston, Glasgow G69 6UL'),
(3, 'Musgrave Channel Road', 'Northern Ireland Distribution Centre', 'Musgrave Channel Rd, Belfast BT3'),
(4, 'Burnside Distribution Ltd', 'England North Distribution Centre', 'Burnside House, Cambridge Rd, Middlesbrough TS3 8AG'),
(5, 'Lewis Building', 'Birmingham Office for Kilburnazon', 'Lewis Building, 35 Bull St, Birmingham B4 6AF');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `position`
--

CREATE TABLE `position` (
  `position_id` int NOT NULL,
  `position_title` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_executive` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `position`
--

INSERT INTO `position` (`position_id`, `position_title`, `is_executive`) VALUES
(1, 'CEO', 1),
(2, 'COO', 1),
(3, 'CFO', 1),
(4, 'CMO', 1),
(5, 'CTO', 1),
(6, 'Health & Safety Officer', 0),
(7, 'Factory Worker', 0),
(8, 'Delivery Driver', 0),
(9, 'Accountant', 0),
(10, 'Financial Analyst', 0),
(11, 'Brand Developer', 0),
(12, 'Industry Researcher', 0),
(13, 'Product Designer', 0),
(14, 'Front End Developer', 0),
(15, 'Back End Developer', 0),
(16, 'Full Stack Developer', 0),
(17, 'Junior Developer', 0),
(18, 'Cyber Security', 0),
(19, 'PA', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int NOT NULL,
  `unique_sku` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `manufacturer` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_inventory`
--

CREATE TABLE `product_inventory` (
  `office_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '0'
) ;

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `review_id` int NOT NULL,
  `order_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb3_unicode_ci,
  `review_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Table structure for table `termination_audit`
--

CREATE TABLE `termination_audit` (
  `termination_id` int NOT NULL,
  `employee_id` int NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_name` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `home_address` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `hired_date` date NOT NULL,
  `contract_type` enum('Full-Time','Part-Time','Freelance','Internship') COLLATE utf8mb3_unicode_ci NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `office_id` int DEFAULT NULL,
  `termination_reason` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `deleted_by_employee_id` int NOT NULL,
  `termination_date` date NOT NULL,
  `termination_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `termination_audit`
--

INSERT INTO `termination_audit` (`termination_id`, `employee_id`, `first_name`, `last_name`, `email`, `date_of_birth`, `home_address`, `hired_date`, `contract_type`, `salary`, `department_id`, `position_id`, `office_id`, `termination_reason`, `deleted_by_employee_id`, `termination_date`, `termination_time`) VALUES
(6, 12315928, 'Rubetta', 'Dienes', 'Rubetta.Dienes@kilburnazon.com', '2009-04-22', '50703 Evergreen Alley', '2016-10-20', 'Full-Time', 30488.00, 1, 8, 2, 'Left the company for a different job', 12315752, '2025-11-23', '22:21:42');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `vehicle_id` int NOT NULL,
  `registration_number` varchar(10) COLLATE utf8mb3_unicode_ci NOT NULL,
  `model` varchar(50) COLLATE utf8mb3_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_order`
--
ALTER TABLE `customer_order`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_order_customer` (`customer_id`),
  ADD KEY `fk_order_route` (`assigned_route_id`);

--
-- Indexes for table `delivery_route`
--
ALTER TABLE `delivery_route`
  ADD PRIMARY KEY (`route_id`),
  ADD KEY `fk_route_driver` (`driver_id`),
  ADD KEY `fk_route_vehicle` (`vehicle_id`),
  ADD KEY `fk_route_office` (`distribution_centre_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `fk_contact_employee` (`employee_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `national_insurance_number` (`national_insurance_number`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_employee_department` (`department_id`),
  ADD KEY `fk_employee_position` (`position_id`),
  ADD KEY `fk_employee_office` (`office_id`);

--
-- Indexes for table `leave_booking`
--
ALTER TABLE `leave_booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_booking_employee` (`employee_id`);

--
-- Indexes for table `leave_entitlement`
--
ALTER TABLE `leave_entitlement`
  ADD PRIMARY KEY (`employee_id`,`year`);

--
-- Indexes for table `office_location`
--
ALTER TABLE `office_location`
  ADD PRIMARY KEY (`office_id`),
  ADD UNIQUE KEY `office_name` (`office_name`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`order_id`,`product_id`),
  ADD KEY `fk_item_product` (`product_id`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`position_id`),
  ADD UNIQUE KEY `position_title` (`position_title`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `unique_sku` (`unique_sku`);

--
-- Indexes for table `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD PRIMARY KEY (`office_id`,`product_id`),
  ADD KEY `fk_inventory_product` (`product_id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `termination_audit`
--
ALTER TABLE `termination_audit`
  ADD PRIMARY KEY (`termination_id`),
  ADD KEY `fk_term_department` (`department_id`),
  ADD KEY `fk_term_position` (`position_id`),
  ADD KEY `fk_term_office` (`office_id`),
  ADD KEY `fk_term_deleted_by` (`deleted_by_employee_id`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_order`
--
ALTER TABLE `customer_order`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_route`
--
ALTER TABLE `delivery_route`
  MODIFY `route_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `department_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  MODIFY `contact_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `leave_booking`
--
ALTER TABLE `leave_booking`
  MODIFY `booking_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `office_location`
--
ALTER TABLE `office_location`
  MODIFY `office_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `position`
--
ALTER TABLE `position`
  MODIFY `position_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `review_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `termination_audit`
--
ALTER TABLE `termination_audit`
  MODIFY `termination_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `vehicle_id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_order`
--
ALTER TABLE `customer_order`
  ADD CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_route` FOREIGN KEY (`assigned_route_id`) REFERENCES `delivery_route` (`route_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `delivery_route`
--
ALTER TABLE `delivery_route`
  ADD CONSTRAINT `fk_route_driver` FOREIGN KEY (`driver_id`) REFERENCES `employee` (`employee_id`),
  ADD CONSTRAINT `fk_route_office` FOREIGN KEY (`distribution_centre_id`) REFERENCES `office_location` (`office_id`),
  ADD CONSTRAINT `fk_route_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`vehicle_id`);

--
-- Constraints for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  ADD CONSTRAINT `fk_contact_employee` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `fk_employee_department` FOREIGN KEY (`department_id`) REFERENCES `department` (`department_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_employee_office` FOREIGN KEY (`office_id`) REFERENCES `office_location` (`office_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_employee_position` FOREIGN KEY (`position_id`) REFERENCES `position` (`position_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `leave_booking`
--
ALTER TABLE `leave_booking`
  ADD CONSTRAINT `fk_booking_employee` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_entitlement`
--
ALTER TABLE `leave_entitlement`
  ADD CONSTRAINT `fk_entitlement_employee` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `customer_order` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD CONSTRAINT `fk_inventory_office` FOREIGN KEY (`office_id`) REFERENCES `office_location` (`office_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_order` FOREIGN KEY (`order_id`) REFERENCES `customer_order` (`order_id`);

--
-- Constraints for table `termination_audit`
--
ALTER TABLE `termination_audit`
  ADD CONSTRAINT `fk_term_deleted_by` FOREIGN KEY (`deleted_by_employee_id`) REFERENCES `employee` (`employee_id`),
  ADD CONSTRAINT `fk_term_department` FOREIGN KEY (`department_id`) REFERENCES `department` (`department_id`),
  ADD CONSTRAINT `fk_term_office` FOREIGN KEY (`office_id`) REFERENCES `office_location` (`office_id`),
  ADD CONSTRAINT `fk_term_position` FOREIGN KEY (`position_id`) REFERENCES `position` (`position_id`);
COMMIT;
