-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 05:25 AM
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
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `reason_for_visit` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled','no-show') DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `reason_for_visit`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2026-04-25 10:00:00', 'Regular checkup and heart examination', 'scheduled', 'Patient has history of high blood pressure', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(2, 2, 2, '2026-04-24 14:00:00', 'Child vaccination', 'scheduled', 'First vaccination for newborn', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(3, 3, 3, '2026-04-27 11:00:00', 'Pre-surgery consultation', 'scheduled', 'Scheduled for appendix surgery next week', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(4, 4, 4, '2026-04-26 15:30:00', 'Headache and neurological examination', 'scheduled', 'Migraine treatment follow-up', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(5, 5, 5, '2026-04-23 09:00:00', 'Knee pain consultation', 'scheduled', 'Sports injury - needs X-ray', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(6, 1, 2, '2026-04-20 08:01:58', 'General check-up', 'completed', 'Patient is healthy', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_type` enum('patient','doctor','admin','staff') NOT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(100) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `user_type`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'patient', 'login', 'patient', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-22 08:10:10'),
(2, 1, 'patient', 'login', 'patient', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 03:22:47'),
(3, 1, 'patient', 'login', 'patient', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 03:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `payment_status` enum('pending','paid','partial','cancelled') DEFAULT 'pending',
  `payment_method` enum('cash','card','check','insurance') DEFAULT 'cash',
  `paid_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `billing`
--

INSERT INTO `billing` (`id`, `patient_id`, `appointment_id`, `amount`, `description`, `payment_status`, `payment_method`, `paid_date`, `due_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 6, 2500.00, 'Cardiology consultation and examination', 'paid', 'card', '2026-04-20', '2026-04-20', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(2, 2, NULL, 1500.00, 'Lab test fees', 'pending', 'cash', NULL, '2026-04-29', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(3, 3, NULL, 5000.00, 'Pre-surgery consultation and fees', 'partial', 'insurance', '2026-04-21', '2026-04-25', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(4, 4, NULL, 3000.00, 'MRI scan and consultation', 'paid', 'check', '2026-04-22', '2026-04-22', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(5, 5, NULL, 2000.00, 'X-ray and orthopedic examination', 'pending', 'cash', NULL, '2026-04-27', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `license_number` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `qualification` text DEFAULT NULL,
  `available_from` time DEFAULT NULL,
  `available_to` time DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`id`, `email`, `password_hash`, `first_name`, `last_name`, `specialization`, `license_number`, `phone`, `qualification`, `available_from`, `available_to`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'dr.ahmed@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Dr. Ahmed', 'Ali', 'Cardiology', 'BD-CARD-2020-001', '01912345678', 'MBBS, MD Cardiology', '09:00:00', '17:00:00', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(2, 'dr.fatima@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Dr. Fatima', 'Rahman', 'Pediatrics', 'BD-PED-2019-002', '01987654321', 'MBBS, DCH Pediatrics', '10:00:00', '18:00:00', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(3, 'dr.karim@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Dr. Karim', 'Hassan', 'General Surgery', 'BD-SURG-2018-003', '01956789012', 'MBBS, MS Surgery', '08:00:00', '16:00:00', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(4, 'dr.sophia@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Dr. Sophia', 'Begum', 'Neurology', 'BD-NEUR-2021-004', '01834567890', 'MBBS, MD Neurology', '09:30:00', '17:30:00', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(5, 'dr.hasan@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Dr. Hasan', 'Mahmud', 'Orthopedics', 'BD-ORTHO-2020-005', '01723456789', 'MBBS, MS Orthopedics', '10:00:00', '18:00:00', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lab_test`
--

CREATE TABLE `lab_test` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `test_name` varchar(255) NOT NULL,
  `test_date` date NOT NULL,
  `result` longtext DEFAULT NULL,
  `result_status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `lab_reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lab_test`
--

INSERT INTO `lab_test` (`id`, `patient_id`, `doctor_id`, `test_name`, `test_date`, `result`, `result_status`, `lab_reference`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Complete Blood Count (CBC)', '2026-04-17', 'RBC: 4.5M, WBC: 7000, Hemoglobin: 13.5 g/dL - All normal', 'completed', 'LAB-2024-00001', NULL, '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(2, 2, 2, 'Lipid Profile', '2026-04-19', NULL, 'pending', 'LAB-2024-00002', NULL, '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(3, 3, 3, 'Liver Function Test (LFT)', '2026-04-21', 'ALT: 25, AST: 30, Bilirubin: 0.8 - Normal', 'completed', 'LAB-2024-00003', NULL, '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(4, 4, 4, 'MRI Brain Scan', '2026-04-22', NULL, 'pending', 'LAB-2024-00004', NULL, '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(5, 5, 5, 'X-ray Knee', '2026-04-22', NULL, 'pending', 'LAB-2024-00005', NULL, '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('M','F','Other') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `medical_history` longtext DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`id`, `email`, `password_hash`, `first_name`, `last_name`, `date_of_birth`, `gender`, `phone`, `address`, `city`, `state`, `postal_code`, `medical_history`, `allergies`, `emergency_contact`, `emergency_phone`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'patient1@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'John', 'Doe', '1985-05-15', 'M', '01712345678', '123 Main Street, Dhaka', 'Dhaka', 'Dhaka', '1000', NULL, 'Penicillin, Peanuts', 'Jane Doe', '01712345679', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(2, 'patient2@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Maria', 'Garcia', '1990-08-22', 'F', '01798765432', '456 Oak Avenue, Chittagong', 'Chittagong', 'Chittagong', '4000', NULL, 'Latex', 'Carlos Garcia', '01798765431', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(3, 'patient3@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Ahmed', 'Khan', '1980-12-10', 'M', '01611111111', '789 Pine Road, Sylhet', 'Sylhet', 'Sylhet', '3100', NULL, 'Sulfa drugs', 'Fatima Khan', '01611111112', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(4, 'patient4@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Sarah', 'Smith', '1992-03-28', 'F', '01722222222', '321 Elm Street, Khulna', 'Khulna', 'Khulna', '9000', NULL, 'None', 'Michael Smith', '01722222223', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL),
(5, 'patient5@hospital.com', '$2y$10$F.fswf/uf9heEcsEcN4T.O7OqJAW2M0D97l/y03LGh.dl7tTR57Yq', 'Rahim', 'Hassan', '1988-07-14', 'M', '01633333333', '654 Maple Drive, Rajshahi', 'Rajshahi', 'Rajshahi', '6000', NULL, 'Aspirin', 'Amina Hassan', '01633333334', 'active', '2026-04-22 08:01:58', '2026-04-22 08:01:58', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_patient_id` (`patient_id`),
  ADD KEY `idx_doctor_id` (`doctor_id`),
  ADD KEY `idx_appointment_date` (`appointment_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_entity` (`entity_type`,`entity_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `idx_patient_id` (`patient_id`),
  ADD KEY `idx_payment_status` (`payment_status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `license_number` (`license_number`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_specialization` (`specialization`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_license_number` (`license_number`);

--
-- Indexes for table `lab_test`
--
ALTER TABLE `lab_test`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_patient_id` (`patient_id`),
  ADD KEY `idx_doctor_id` (`doctor_id`),
  ADD KEY `idx_test_date` (`test_date`),
  ADD KEY `idx_result_status` (`result_status`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lab_test`
--
ALTER TABLE `lab_test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`id`);

--
-- Constraints for table `billing`
--
ALTER TABLE `billing`
  ADD CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `billing_ibfk_2` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lab_test`
--
ALTER TABLE `lab_test`
  ADD CONSTRAINT `lab_test_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lab_test_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
