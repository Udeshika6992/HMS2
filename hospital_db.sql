-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 04:00 PM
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
-- Database: `hospital_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `AddIndexes` ()   BEGIN
    DECLARE index_count INT;
    
    -- Index 1: idx_health_alerts_doctor
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_doctor';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_doctor ON health_alerts(doctor_id);
        SELECT 'Index idx_health_alerts_doctor created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_doctor already exists' AS Message;
    END IF;
    
    -- Index 2: idx_health_alerts_patient
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_patient';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_patient ON health_alerts(patient_id);
        SELECT 'Index idx_health_alerts_patient created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_patient already exists' AS Message;
    END IF;
    
    -- Index 3: idx_health_alerts_patient_status
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_patient_status';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_patient_status ON health_alerts(patient_id, is_read, is_dismissed);
        SELECT 'Index idx_health_alerts_patient_status created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_patient_status already exists' AS Message;
    END IF;
    
    -- Index 4: idx_health_alerts_created
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_created';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_created ON health_alerts(created_at);
        SELECT 'Index idx_health_alerts_created created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_created already exists' AS Message;
    END IF;
    
    -- Index 5: idx_health_alerts_doctor_status
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_doctor_status';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_doctor_status ON health_alerts(doctor_id, is_read, is_dismissed);
        SELECT 'Index idx_health_alerts_doctor_status created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_doctor_status already exists' AS Message;
    END IF;
    
    -- Index 6: idx_health_alerts_type
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_type';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_type ON health_alerts(alert_type);
        SELECT 'Index idx_health_alerts_type created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_type already exists' AS Message;
    END IF;
    
    -- Index 7: idx_health_alerts_severity
    SELECT COUNT(*) INTO index_count
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'health_alerts'
    AND INDEX_NAME = 'idx_health_alerts_severity';
    
    IF index_count = 0 THEN
        CREATE INDEX idx_health_alerts_severity ON health_alerts(alert_severity);
        SELECT 'Index idx_health_alerts_severity created' AS Message;
    ELSE
        SELECT 'Index idx_health_alerts_severity already exists' AS Message;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `award_consistency_badges` ()   BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE pid INT;
    DECLARE cur CURSOR FOR SELECT DISTINCT patient_id FROM patient_progress;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO pid;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Check 30-day consistency
        IF (SELECT COUNT(*) FROM patient_progress 
            WHERE patient_id = pid 
            AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) >= 20 THEN
            
            INSERT IGNORE INTO achievement_badges 
            (patient_id, badge_name, badge_icon, badge_color, description, achieved_date) 
            VALUES (pid, 'Dedicated Tracker', 'fa-crown', '#8b5cf6', 
                    'Logged health data for 20+ days in a month', CURDATE());
        END IF;
    END LOOP;
    
    CLOSE cur;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `achievement_badges`
--

CREATE TABLE `achievement_badges` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `badge_name` varchar(100) NOT NULL,
  `badge_icon` varchar(50) DEFAULT NULL,
  `badge_color` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `achieved_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `achievement_badges`
--

INSERT INTO `achievement_badges` (`id`, `patient_id`, `badge_name`, `badge_icon`, `badge_color`, `description`, `achieved_date`, `created_at`) VALUES
(1, 7, 'Goal Achieved: aaa', 'fa-trophy', '#10b981', 'You achieved your health goal!', '2026-03-04', '2026-03-03 18:42:21'),
(2, 7, 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-03-04', '2026-03-03 19:41:26'),
(3, 7, 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-03-04', '2026-03-03 21:44:59'),
(4, 8, 'Weekly Warrior', 'fa-calendar-week', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-02-27', '2026-03-03 21:44:59'),
(5, 7, 'Medication Master', 'fa-pills', '#8b5cf6', '90% medication adherence', '2026-03-04', '2026-03-03 22:38:18'),
(6, 12, 'First Steps', 'fa-footstep', '#10b981', 'Logged first health reading', '2026-02-16', '2026-03-09 14:57:53'),
(7, 13, 'Medication Master', 'fa-pills', '#8b5cf6', '90% medication adherence for 30 days', '2026-03-01', '2026-03-09 14:57:53'),
(8, 14, 'Consistent Tracker', 'fa-calendar-check', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-03-10', '2026-03-09 14:57:53'),
(9, 18, 'Goal Getter', 'fa-bullseye', '#84cc16', 'Achieved exercise goal', '2026-03-05', '2026-03-09 14:57:53'),
(10, 22, 'Health Starter', 'fa-heart', '#10b981', 'Started health tracking', '2026-03-01', '2026-03-09 14:57:53'),
(11, 12, 'Active Tracker', 'fa-chart-line', '#f59e0b', 'Logged 10 health readings', '2026-03-10', '2026-03-09 14:57:53'),
(12, 14, 'BP Monitor', 'fa-heartbeat', '#ef4444', 'Tracked blood pressure for 2 weeks', '2026-03-12', '2026-03-09 14:57:53'),
(13, 26, 'Weight Watcher', 'fa-weight-scale', '#10b981', 'Started weight loss journey', '2026-03-12', '2026-03-09 14:57:53');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'User logged in', '192.168.1.100', NULL, '2026-03-02 14:14:50'),
(2, 2, 'Viewed appointments', '192.168.1.101', NULL, '2026-03-02 14:14:50'),
(3, 7, 'Booked appointment', '192.168.1.102', NULL, '2026-03-02 14:14:50'),
(4, 1, 'Added new doctor', '192.168.1.100', NULL, '2026-03-02 14:14:50'),
(5, 3, 'Updated medical record', '192.168.1.103', NULL, '2026-03-02 14:14:50'),
(6, NULL, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:18:51'),
(7, NULL, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:20:21'),
(8, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:42:25'),
(9, 1, 'Updated user: admin2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:43:17'),
(10, 1, 'Created new user: Saman', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:44:07'),
(11, 1, 'Changed role for user Saman from patient to doctor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 14:44:25'),
(12, 1, 'Added new department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 15:29:56'),
(13, 1, 'Assigned head to department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 15:30:14'),
(14, 1, 'Deleted department ID: 9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 15:30:32'),
(15, 1, 'Created database backup: backup_2026-03-02_21-27-07.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 15:57:07'),
(16, 1, 'Created medical records backup: medical_records_backup_2026-03-02_22-09-42.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 16:39:42'),
(17, 1, 'Created medical records backup: medical_records_backup_2026-03-02_22-24-04.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 16:54:04'),
(18, 1, 'Updated email settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 17:23:54'),
(19, 1, 'Updated schedule for doctor: Dr. Kumara Silva', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 18:15:28'),
(20, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 18:43:12'),
(21, 2, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 18:53:00'),
(22, 2, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:22:30'),
(23, 2, 'Updated profile information', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:25:01'),
(24, 2, 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:26:38'),
(25, 2, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:33:25'),
(26, 7, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:57:17'),
(27, 7, 'Booked appointment #7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:58:06'),
(28, 7, 'Booked appointment #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:05:45'),
(29, 7, 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:28:54'),
(30, 7, 'Submitted feedback for doctor ID: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:33:47'),
(31, 7, 'Booked appointment #9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:19:39'),
(32, 7, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:36:30'),
(33, 2, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:37:45'),
(34, 2, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:38:34'),
(35, 7, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:39:37'),
(36, 7, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:41:32'),
(37, 2, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:41:53'),
(38, 2, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:42:36'),
(39, 2, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:42:51'),
(40, 7, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:43:11'),
(41, 7, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:47:10'),
(42, 7, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:02:15'),
(43, 7, 'Booked appointment #10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:06:50'),
(44, 7, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:46:17'),
(45, 2, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:46:45'),
(46, 2, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:51:22'),
(47, 2, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:54:22'),
(48, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:54:42'),
(49, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 10:15:11'),
(50, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 10:15:54'),
(51, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:08:02'),
(52, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 18:09:50'),
(53, 7, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 18:41:37'),
(54, 7, 'Booked appointment #11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 20:35:21'),
(55, 7, 'Rescheduled appointment #6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 20:35:56'),
(56, 7, 'Booked appointment #12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 22:12:07'),
(57, 7, 'Cancelled appointment #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 22:12:23'),
(58, 7, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 23:10:02'),
(59, NULL, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 00:22:17'),
(60, NULL, 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 00:25:59'),
(61, NULL, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 00:51:35'),
(62, NULL, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 03:22:59'),
(63, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 12:22:21'),
(64, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 12:52:48'),
(65, 2, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 13:18:05'),
(66, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 11:33:58'),
(67, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 11:36:30'),
(68, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 11:40:06'),
(69, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 11:42:15'),
(70, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:36:33'),
(71, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:37:25'),
(72, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:39:51'),
(73, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:40:13'),
(74, 17, 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:40:54'),
(75, 17, 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:42:07'),
(76, 17, 'Password reset completed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:42:49'),
(77, 17, 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:43:24'),
(78, 17, 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:43:46'),
(79, 17, 'Password reset completed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:44:14'),
(80, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 13:45:32'),
(81, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:22:54'),
(82, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:27:40'),
(83, 17, 'Booked appointment #13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:32:59'),
(84, 17, 'Rescheduled appointment #13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:34:24'),
(85, 17, 'Booked appointment #14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:36:49'),
(86, 17, 'Booked appointment #15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 14:39:22'),
(87, 12, 'User logged in', '192.168.1.105', NULL, '2026-03-09 09:57:28'),
(88, 12, 'Booked appointment', '192.168.1.105', NULL, '2026-03-09 10:57:28'),
(89, 12, 'Viewed medical history', '192.168.1.105', NULL, '2026-03-09 11:57:28'),
(90, 2, 'User logged in', '192.168.1.110', NULL, '2026-03-09 08:57:28'),
(91, 2, 'Confirmed appointment', '192.168.1.110', NULL, '2026-03-09 09:57:28'),
(92, 2, 'Added medical record', '192.168.1.110', NULL, '2026-03-09 10:57:28'),
(93, 1, 'User logged in', '192.168.1.100', NULL, '2026-03-09 06:57:28'),
(94, 1, 'Viewed users list', '192.168.1.100', NULL, '2026-03-09 07:57:28'),
(95, 1, 'Generated report', '192.168.1.100', NULL, '2026-03-09 08:57:28'),
(96, 13, 'User logged in', '192.168.1.115', NULL, '2026-03-09 11:57:28'),
(97, 13, 'Viewed prescriptions', '192.168.1.115', NULL, '2026-03-09 12:57:28'),
(98, 3, 'User logged in', '192.168.1.120', NULL, '2026-03-09 10:57:28'),
(99, 3, 'Added prescription', '192.168.1.120', NULL, '2026-03-09 11:57:28'),
(100, 14, 'User logged in', '192.168.1.125', NULL, '2026-03-09 12:57:28'),
(101, 14, 'Updated profile', '192.168.1.125', NULL, '2026-03-09 13:57:28');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `symptoms` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`, `symptoms`, `notes`, `created_at`) VALUES
(1, 7, 2, '2026-03-15', '10:00:00', 'completed', 'Fever, headache for 2 days', 'Prescribed paracetamol and rest', '2026-03-02 14:14:49'),
(2, 8, 3, '2026-03-16', '14:30:00', 'confirmed', 'Cough and cold', 'Follow up in 3 days', '2026-03-02 14:14:49'),
(3, 9, 4, '2026-03-17', '09:15:00', 'pending', 'Chest pain occasionally', 'ECG scheduled', '2026-03-02 14:14:49'),
(4, 10, 5, '2026-03-18', '11:00:00', 'confirmed', 'Knee pain', 'X-ray requested', '2026-03-02 14:14:49'),
(5, 11, 6, '2026-03-19', '15:30:00', 'pending', 'Skin rash', 'Allergy test recommended', '2026-03-02 14:14:49'),
(6, 7, 3, '2026-03-19', '14:30:00', 'pending', 'Child fever', NULL, '2026-03-02 14:14:49'),
(7, 7, 5, '2026-03-14', '10:30:00', 'pending', 'head ache', NULL, '2026-03-02 19:58:06'),
(8, 7, 4, '2026-03-20', '10:30:00', 'cancelled', '', NULL, '2026-03-02 20:05:45'),
(9, 7, 4, '2026-03-05', '10:30:00', 'pending', '', NULL, '2026-03-02 21:19:39'),
(10, 7, 4, '2026-03-03', '10:30:00', 'pending', '', NULL, '2026-03-03 09:06:50'),
(11, 7, 2, '2026-03-06', '14:30:00', 'pending', '', NULL, '2026-03-03 20:35:21'),
(12, 7, 6, '2026-03-14', '10:30:00', 'pending', '', NULL, '2026-03-03 22:12:07'),
(13, 17, 6, '2026-03-12', '11:00:00', 'pending', '', NULL, '2026-03-09 14:32:59'),
(14, 17, 4, '2026-03-10', '10:30:00', 'pending', '', NULL, '2026-03-09 14:36:49'),
(15, 17, 5, '2026-03-19', '09:30:00', 'pending', '', NULL, '2026-03-09 14:39:22'),
(16, 12, 2, '2026-03-15', '09:00:00', 'completed', 'Fever and headache for 3 days', 'Prescribed paracetamol and rest', '2026-03-09 14:53:43'),
(17, 13, 3, '2026-03-15', '10:30:00', 'completed', 'Child has cough and runny nose', 'Prescribed cough syrup', '2026-03-09 14:53:43'),
(18, 14, 4, '2026-03-15', '14:00:00', 'confirmed', 'Chest pain occasionally', 'ECG scheduled for next week', '2026-03-09 14:53:43'),
(19, 15, 5, '2026-03-16', '09:30:00', 'confirmed', 'Knee pain after running', 'X-ray requested', '2026-03-09 14:53:43'),
(20, 17, 7, '2026-03-16', '15:30:00', 'pending', 'Regular checkup', NULL, '2026-03-09 14:53:43'),
(21, 18, 8, '2026-03-17', '09:00:00', 'confirmed', 'Frequent headaches', 'MRI scheduled', '2026-03-09 14:53:43'),
(22, 19, 9, '2026-03-17', '11:30:00', 'completed', 'Eye irritation', 'Prescribed eye drops', '2026-03-09 14:53:43'),
(23, 20, 10, '2026-03-17', '14:30:00', 'confirmed', 'Ear pain', 'Antibiotics prescribed', '2026-03-09 14:53:43'),
(24, 21, 11, '2026-03-18', '10:00:00', 'pending', 'Toothache', 'X-ray needed', '2026-03-09 14:53:43'),
(25, 22, 2, '2026-03-18', '11:30:00', 'confirmed', 'Blood pressure check', 'Medication adjusted', '2026-03-09 14:53:43'),
(26, 23, 3, '2026-03-18', '15:00:00', 'pending', 'Child vaccination', NULL, '2026-03-09 14:53:43'),
(27, 24, 4, '2026-03-19', '09:30:00', 'confirmed', 'Heart palpitations', 'Holter monitor recommended', '2026-03-09 14:53:43'),
(28, 25, 5, '2026-03-19', '14:00:00', 'pending', 'Back pain', 'Physiotherapy recommended', '2026-03-09 14:53:43'),
(29, 26, 6, '2026-03-19', '15:30:00', 'pending', 'Acne treatment', 'Prescribed topical cream', '2026-03-09 14:53:43'),
(30, 27, 7, '2026-03-20', '09:00:00', 'confirmed', 'Pregnancy checkup', 'Ultrasound scheduled', '2026-03-09 14:53:43'),
(31, 28, 8, '2026-03-20', '11:00:00', 'pending', 'Numbness in hands', 'Nerve conduction study', '2026-03-09 14:53:43'),
(32, 29, 9, '2026-03-20', '14:30:00', 'pending', 'Blurry vision', 'Eye exam needed', '2026-03-09 14:53:43'),
(33, 30, 10, '2026-03-21', '10:00:00', 'pending', 'Sinus infection', 'Prescribed antibiotics', '2026-03-09 14:53:43'),
(35, 12, 3, '2026-04-01', '09:30:00', 'pending', 'Child fever', NULL, '2026-03-09 14:54:44'),
(36, 13, 4, '2026-04-01', '11:00:00', 'pending', 'Chest discomfort', NULL, '2026-03-09 14:54:44'),
(37, 14, 5, '2026-04-02', '10:30:00', 'pending', 'Joint pain', NULL, '2026-03-09 14:54:44'),
(38, 15, 6, '2026-04-02', '14:00:00', 'pending', 'Skin allergy', NULL, '2026-03-09 14:54:44'),
(39, 17, 7, '2026-04-03', '15:00:00', 'pending', 'Women\'s health', NULL, '2026-03-09 14:54:44'),
(40, 18, 8, '2026-04-04', '10:00:00', 'pending', 'Migraine', NULL, '2026-03-09 14:54:44'),
(41, 19, 9, '2026-04-04', '11:30:00', 'pending', 'Eye checkup', NULL, '2026-03-09 14:54:44'),
(42, 20, 10, '2026-04-05', '14:30:00', 'pending', 'Ear infection', NULL, '2026-03-09 14:54:44'),
(43, 21, 11, '2026-04-05', '16:00:00', 'pending', 'Tooth sensitivity', NULL, '2026-03-09 14:54:44');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `content`, `excerpt`, `image`, `category`, `author_id`, `status`, `views`, `created_at`, `updated_at`) VALUES
(1, '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', 4, 'published', 0, '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(2, 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', 3, 'published', 0, '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(3, 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', 2, 'published', 0, '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(4, 'Skin Care in Summer', 'Protect your skin during hot summer months with these tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', 6, 'published', 0, '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(5, 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', 5, 'published', 0, '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(6, '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips from our cardiologists...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', 4, 'published', 245, '2026-02-17 14:59:00', '2026-03-09 14:59:00'),
(7, 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases. Here\'s what every parent should know...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', 3, 'published', 189, '2026-02-19 14:59:00', '2026-03-09 14:59:00'),
(8, 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes. Learn about natural approaches...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', 2, 'published', 320, '2026-02-22 14:59:00', '2026-03-09 14:59:00'),
(9, 'Skin Care in Summer', 'Protect your skin during hot summer months with these dermatologist-approved tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', 6, 'published', 156, '2026-02-25 14:59:00', '2026-03-09 14:59:00'),
(10, 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis. Here are the best exercises...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', 5, 'published', 178, '2026-02-27 14:59:00', '2026-03-09 14:59:00'),
(11, 'Mental Health Awareness', 'Taking care of your mental health is just as important as physical health. Learn to recognize signs of stress...', 'Understanding and managing mental health.', 'mental-health.jpg', 'Psychiatry', 12, 'published', 210, '2026-03-01 14:59:00', '2026-03-09 14:59:00'),
(12, 'Pregnancy Nutrition Guide', 'Proper nutrition during pregnancy is essential for mother and baby. Here\'s what to eat and what to avoid...', 'Essential nutrition tips for expecting mothers.', 'pregnancy.jpg', 'Gynecology', 7, 'published', 267, '2026-03-04 14:59:00', '2026-03-09 14:59:00'),
(13, 'Common Eye Problems', 'Learn about common eye conditions and when to see an ophthalmologist...', 'Understanding eye health issues.', 'eye-health.jpg', 'Ophthalmology', 9, 'published', 134, '2026-03-06 14:59:00', '2026-03-09 14:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `replied` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `replied`, `created_at`) VALUES
(1, 'Saman', 'saman@gmail.com', '0777777777', 'about the eye clinic', 'when the eye clinic shedule', 0, 0, '2026-03-02 21:52:32'),
(2, 'Saman Perera', 'saman.perera@gmail.com', '0711234567', 'Appointment Inquiry', 'I would like to know if Dr. Weerasinghe is available next Monday?', 1, 1, '2026-02-27 14:59:23'),
(3, 'Nimali Fernando', 'nimali.f@yahoo.com', '0722345678', 'Billing Question', 'I need help understanding my recent bill. Can someone call me?', 1, 0, '2026-03-01 14:59:23'),
(4, 'Kamal Silva', 'kamal.silva@gmail.com', '0773456789', 'Medical Records', 'How can I get a copy of my medical records?', 0, 0, '2026-03-04 14:59:23'),
(5, 'Malini Dissanayake', 'malini.d@hotmail.com', '0764567890', 'Feedback', 'Excellent service at your hospital. Thank you!', 0, 0, '2026-03-05 14:59:23'),
(6, 'Priyantha Wijesinghe', 'priyantha.w@gmail.com', '0705678901', 'Appointment Cancellation', 'I need to cancel my appointment on March 20th.', 1, 1, '2026-03-06 14:59:23'),
(7, 'Chamari Bandara', 'chamari.b@yahoo.com', '0716789012', 'Prescription Refill', 'Need to refill my medication. Please advise.', 0, 0, '2026-03-07 14:59:23'),
(8, 'Thilak Weerasinghe', 'thilak.w@gmail.com', '0727890123', 'Insurance Question', 'Do you accept XYZ Insurance?', 0, 0, '2026-03-08 14:59:23'),
(9, 'Kumari Ratnayake', 'kumari.r@hotmail.com', '0778901234', 'Thank You', 'Thank you to Dr. Gunaratne for the excellent care!', 0, 0, '2026-03-09 14:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `head_doctor_id` int(11) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `head_doctor_id`, `icon`, `created_at`) VALUES
(1, 'General Medicine', 'General medical consultations and treatments for all ages', NULL, 'fa-stethoscope', '2026-03-02 14:14:49'),
(2, 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', NULL, 'fa-child', '2026-03-02 14:14:49'),
(3, 'Cardiology', 'Diagnosis and treatment of heart-related conditions', NULL, 'fa-heartbeat', '2026-03-02 14:14:49'),
(4, 'Orthopedics', 'Treatment of bone, joint, and muscle problems', NULL, 'fa-bone', '2026-03-02 14:14:49'),
(5, 'Dermatology', 'Skin, hair, and nail care and treatment', NULL, 'fa-allergies', '2026-03-02 14:14:49'),
(6, 'Gynecology', 'Women\'s health and reproductive system care', NULL, 'fa-female', '2026-03-02 14:14:49'),
(7, 'Neurology', 'Treatment of nervous system disorders', NULL, 'fa-brain', '2026-03-02 14:14:49'),
(8, 'Ophthalmology', 'Eye care and vision treatment', NULL, 'fa-eye', '2026-03-02 14:14:49'),
(9, 'ENT', 'Ear, Nose, and Throat specialist care', NULL, 'fa-ear-deaf', '2026-03-09 14:50:14'),
(10, 'General Medicine', 'General medical consultations and treatments for all ages', NULL, 'fa-stethoscope', '2026-03-09 14:41:30'),
(11, 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', NULL, 'fa-child', '2026-03-09 14:41:30'),
(12, 'Cardiology', 'Diagnosis and treatment of heart-related conditions', NULL, 'fa-heartbeat', '2026-03-09 14:41:30'),
(13, 'Orthopedics', 'Treatment of bone, joint, and muscle problems', NULL, 'fa-bone', '2026-03-09 14:41:30'),
(14, 'Dermatology', 'Skin, hair, and nail care and treatment', NULL, 'fa-allergies', '2026-03-09 14:41:30'),
(15, 'Gynecology', 'Women\'s health and reproductive system care', NULL, 'fa-female', '2026-03-09 14:41:30'),
(16, 'Neurology', 'Treatment of nervous system disorders', NULL, 'fa-brain', '2026-03-09 14:41:30'),
(17, 'Ophthalmology', 'Eye care and vision treatment', NULL, 'fa-eye', '2026-03-09 14:41:30'),
(18, 'Dentistry', 'Dental care and oral health', NULL, 'fa-tooth', '2026-03-09 14:41:30'),
(19, 'ENT', 'Ear, Nose and Throat specialist', NULL, 'fa-ear-listen', '2026-03-09 14:41:30'),
(20, 'Psychiatry', 'Mental health and emotional well-being', NULL, 'fa-brain', '2026-03-09 14:41:30'),
(21, 'Physiotherapy', 'Physical therapy and rehabilitation', NULL, 'fa-person-walking', '2026-03-09 14:41:30'),
(22, 'General Medicine', 'General medical consultations and treatments for all ages', NULL, 'fa-stethoscope', '2026-03-09 14:46:02'),
(23, 'Cardiology', 'Diagnosis and treatment of heart-related conditions', NULL, 'fa-heartbeat', '2026-03-09 14:46:02'),
(24, 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', NULL, 'fa-child', '2026-03-09 14:46:02'),
(25, 'Orthopedics', 'Treatment of bone, joint, and muscle problems', NULL, 'fa-bone', '2026-03-09 14:46:02'),
(26, 'Dermatology', 'Skin, hair, and nail care and treatment', NULL, 'fa-allergies', '2026-03-09 14:46:02'),
(27, 'Gynecology', 'Women\'s health and reproductive system care', NULL, 'fa-female', '2026-03-09 14:46:02'),
(28, 'Neurology', 'Treatment of nervous system disorders', NULL, 'fa-brain', '2026-03-09 14:46:02'),
(29, 'Ophthalmology', 'Eye care and vision treatment', NULL, 'fa-eye', '2026-03-09 14:46:02'),
(30, 'ENT', 'Ear, Nose, and Throat specialist care', NULL, 'fa-ear-deaf', '2026-03-09 14:46:02'),
(31, 'Dentistry', 'Dental care and oral health', NULL, 'fa-tooth', '2026-03-09 14:46:02'),
(32, 'Psychiatry', 'Mental health and emotional well-being', NULL, 'fa-brain', '2026-03-09 14:46:02'),
(33, 'Oncology', 'Cancer diagnosis and treatment', NULL, 'fa-ribbon', '2026-03-09 14:46:02'),
(34, 'Nephrology', 'Kidney care and dialysis', NULL, 'fa-kidneys', '2026-03-09 14:46:02'),
(35, 'Pulmonology', 'Respiratory and lung care', NULL, 'fa-lungs', '2026-03-09 14:46:02'),
(36, 'Endocrinology', 'Hormone and diabetes care', NULL, 'fa-droplet', '2026-03-09 14:46:02');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualification` text DEFAULT NULL,
  `experience` int(11) DEFAULT 0,
  `department_id` int(11) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT 0.00,
  `available_days` varchar(100) DEFAULT NULL,
  `available_time_start` time DEFAULT NULL,
  `available_time_end` time DEFAULT NULL,
  `about` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `specialization`, `qualification`, `experience`, `department_id`, `consultation_fee`, `available_days`, `available_time_start`, `available_time_end`, `about`) VALUES
(1, 2, 'General Physician', 'MBBS, MD (Internal Medicine)', 15, 1, 0.00, 'Mon,Tue,Wed,Thu,Fri', '08:00:00', '16:00:00', 'Dr. Kumara Silva is a highly experienced general physician with over 15 years of practice. He specializes in internal medicine and preventive healthcare.'),
(2, 3, 'Pediatrician', 'MBBS, DCH, MD (Pediatrics)', 12, 2, 0.00, 'Mon,Wed,Fri', '10:00:00', '15:00:00', 'Dr. Nimali Perera is a compassionate pediatrician dedicated to children\'s health and development.'),
(3, 4, 'Cardiologist', 'MBBS, MD, DM (Cardiology)', 18, 3, 0.00, 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Dr. Priyantha Fernando is a senior cardiologist specializing in heart disease prevention and treatment.'),
(4, 5, 'Orthopedic Surgeon', 'MBBS, MS (Ortho)', 10, 4, 0.00, 'Mon,Tue,Thu,Fri', '08:00:00', '15:00:00', 'Dr. Malini Bandara specializes in bone and joint surgeries with advanced training in sports injuries.'),
(5, 6, 'Dermatologist', 'MBBS, DVD', 8, 5, 0.00, 'Wed,Thu,Fri,Sat', '09:00:00', '13:00:00', 'Dr. Sunil Jayawardena treats various skin conditions with modern dermatological techniques.'),
(6, 14, NULL, NULL, 0, NULL, 0.00, NULL, NULL, NULL, NULL),
(37, 7, 'Gynecologist', 'MBBS, MD', 14, 6, 0.00, 'Mon,Tue,Wed,Thu', '09:00:00', '16:00:00', 'Specializes in high-risk pregnancies and women\'s health.'),
(38, 8, 'Neurologist', 'MBBS, MD, DM', 16, 7, 0.00, 'Tue,Thu,Sat', '10:00:00', '15:00:00', 'Treats stroke, epilepsy, and movement disorders.'),
(39, 9, 'Ophthalmologist', 'MBBS, MS', 11, 8, 0.00, 'Mon,Wed,Fri', '09:00:00', '16:00:00', 'Performs cataract surgeries and treats glaucoma.'),
(40, 10, 'ENT Specialist', 'MBBS, DLO', 9, 9, 0.00, 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Treats ear infections, sinusitis, and performs tonsillectomies.'),
(41, 11, 'Dentist', 'BDS, MS', 13, 10, 0.00, 'Mon,Tue,Wed,Thu,Fri', '09:00:00', '17:00:00', 'Specializes in root canals and dental implants.');

-- --------------------------------------------------------

--
-- Stand-in structure for view `doctor_patient_summary`
-- (See below for the actual view)
--
CREATE TABLE `doctor_patient_summary` (
`doctor_id` int(11)
,`patient_id` int(11)
,`patient_name` varchar(100)
,`last_reading` date
,`avg_bp_systolic` decimal(12,1)
,`avg_bp_diastolic` decimal(12,1)
,`avg_heart_rate` decimal(12,1)
,`avg_weight` decimal(5,1)
,`readings_last_30_days` bigint(21)
,`unread_alerts` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`, `category`, `display_order`, `created_at`) VALUES
(1, 'What are your hospital visiting hours?', 'Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.', 'General', 1, '2026-03-02 14:14:49'),
(2, 'How do I book an appointment?', 'You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.', 'Appointments', 1, '2026-03-02 14:14:49'),
(3, 'Is there parking available?', 'Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.', 'Facilities', 2, '2026-03-02 14:14:49'),
(4, 'How early should I arrive for my appointment?', 'Please arrive at least 15 minutes before your scheduled appointment time for registration.', 'Appointments', 2, '2026-03-02 14:14:49'),
(5, 'Can I cancel or reschedule my appointment?', 'Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.', 'Appointments', 3, '2026-03-02 14:14:49'),
(6, 'How can I access my medical records?', 'You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.', 'Medical Records', 1, '2026-03-02 14:14:49'),
(7, 'Are my medical records private?', 'Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.', 'Medical Records', 2, '2026-03-02 14:14:49'),
(8, 'Do you accept health insurance?', 'Yes, we accept most major health insurance providers. Please bring your insurance card to your appointment.', 'Billing', 1, '2026-03-02 14:14:49'),
(9, 'What should I bring to my appointment?', 'Please bring your ID, insurance card, list of current medications, and any relevant medical records or test results.', 'Appointments', 4, '2026-03-02 14:14:49'),
(10, 'Is there a pharmacy on site?', 'Yes, we have a 24/7 pharmacy with all essential medications available.', 'Facilities', 1, '2026-03-02 14:14:49'),
(11, 'What are your hospital visiting hours?', 'Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.', 'General', 1, '2026-03-09 14:59:10'),
(12, 'How do I book an appointment?', 'You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.', 'Appointments', 1, '2026-03-09 14:59:10'),
(13, 'Is there parking available?', 'Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.', 'Facilities', 2, '2026-03-09 14:59:10'),
(14, 'How early should I arrive for my appointment?', 'Please arrive at least 15 minutes before your scheduled appointment time for registration.', 'Appointments', 2, '2026-03-09 14:59:10'),
(15, 'Can I cancel or reschedule my appointment?', 'Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.', 'Appointments', 3, '2026-03-09 14:59:10'),
(16, 'How can I access my medical records?', 'You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.', 'Medical Records', 1, '2026-03-09 14:59:10'),
(17, 'Are my medical records private?', 'Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.', 'Medical Records', 2, '2026-03-09 14:59:10'),
(18, 'Do you accept health insurance?', 'Yes, we accept most major health insurance providers. Please bring your insurance card to your appointment.', 'Billing', 1, '2026-03-09 14:59:10'),
(19, 'What should I bring to my appointment?', 'Please bring your ID, insurance card, list of current medications, and any relevant medical records or test results.', 'Appointments', 4, '2026-03-09 14:59:10'),
(20, 'Is there a pharmacy on site?', 'Yes, we have a 24/7 pharmacy with all essential medications available.', 'Facilities', 1, '2026-03-09 14:59:10'),
(21, 'How do I get a prescription refill?', 'You can request prescription refills through your patient dashboard or by contacting your doctor\'s office directly.', 'Prescriptions', 1, '2026-03-09 14:59:10'),
(22, 'What are your emergency services?', 'We have a 24/7 emergency department. For life-threatening emergencies, please call 1990.', 'Emergency', 1, '2026-03-09 14:59:10');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `patient_id`, `doctor_id`, `appointment_id`, `rating`, `comment`, `created_at`) VALUES
(1, 7, 2, NULL, 5, 'Excellent doctor! Very thorough examination and clear explanation.', '2026-03-02 14:14:49'),
(2, 8, 3, NULL, 5, 'Dr. Perera is wonderful with children. My daughter loves visiting her.', '2026-03-02 14:14:49'),
(3, 9, 4, NULL, 4, 'Good experience overall. Dr. Fernando explained everything well.', '2026-03-02 14:14:49'),
(4, 10, 5, NULL, 5, 'Very professional and caring. Treatment worked well.', '2026-03-02 14:14:49'),
(5, 11, 6, NULL, 5, 'Skin condition improved significantly. Thank you doctor!', '2026-03-02 14:14:49'),
(6, 7, 2, 1, 1, '', '2026-03-02 20:33:47'),
(7, 12, 2, NULL, 5, 'Excellent doctor! Very thorough examination and clear explanation.', '2026-02-27 14:57:07'),
(8, 13, 3, NULL, 5, 'Dr. Fernando is wonderful with children. My daughter loves visiting her.', '2026-03-01 14:57:07'),
(9, 14, 4, NULL, 4, 'Good experience. Dr. Silva explained everything well.', '2026-03-02 14:57:07'),
(10, 15, 5, NULL, 5, 'Very professional and caring. Treatment worked well.', '2026-03-03 14:57:07'),
(11, 17, 7, NULL, 5, 'Very supportive and understanding. Great experience.', '2026-03-05 14:57:07'),
(12, 18, 8, NULL, 5, 'Dr. Gunaratne is very knowledgeable and kind.', '2026-03-06 14:57:07'),
(13, 19, 9, NULL, 4, 'Good eye examination. Prescribed correct glasses.', '2026-03-07 14:57:07'),
(14, 20, 10, NULL, 5, 'Sinuses much better after treatment. Thank you!', '2026-03-08 14:57:07'),
(15, 21, 11, NULL, 4, 'Painless dental procedure. Very satisfied.', '2026-03-09 14:57:07'),
(17, 12, 2, NULL, 5, 'Excellent doctor! Very thorough examination and clear explanation.', '2026-02-27 14:57:14'),
(18, 13, 3, NULL, 5, 'Dr. Fernando is wonderful with children. My daughter loves visiting her.', '2026-03-01 14:57:14'),
(19, 14, 4, NULL, 4, 'Good experience. Dr. Silva explained everything well.', '2026-03-02 14:57:14'),
(20, 15, 5, NULL, 5, 'Very professional and caring. Treatment worked well.', '2026-03-03 14:57:14'),
(21, 17, 7, NULL, 5, 'Very supportive and understanding. Great experience.', '2026-03-05 14:57:14'),
(22, 18, 8, NULL, 5, 'Dr. Gunaratne is very knowledgeable and kind.', '2026-03-06 14:57:14'),
(23, 19, 9, NULL, 4, 'Good eye examination. Prescribed correct glasses.', '2026-03-07 14:57:14'),
(24, 20, 10, NULL, 5, 'Sinuses much better after treatment. Thank you!', '2026-03-08 14:57:14'),
(25, 21, 11, NULL, 4, 'Painless dental procedure. Very satisfied.', '2026-03-09 14:57:14');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` enum('facility','department','staff','equipment') DEFAULT 'facility',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image_path`, `category`, `created_at`) VALUES
(1, 'Hospital Building', 'Main building of Delthota Divisional Hospital', 'hospital-building.jpg', 'facility', '2026-03-02 14:14:49'),
(2, 'Emergency Unit', '24/7 emergency care facility', 'emergency-unit.jpg', 'facility', '2026-03-02 14:14:49'),
(3, 'General Ward', 'Comfortable patient ward with modern amenities', 'general-ward.jpg', 'facility', '2026-03-02 14:14:49'),
(4, 'Operation Theater', 'Modern surgical facility', 'operation-theater.jpg', 'department', '2026-03-02 14:14:49'),
(5, 'Pediatric Department', 'Child-friendly healthcare environment', 'pediatric-dept.jpg', 'department', '2026-03-02 14:14:49'),
(6, 'Medical Team', 'Our dedicated team of doctors and nurses', 'medical-team.jpg', 'staff', '2026-03-02 14:14:49'),
(7, 'Doctors Conference', 'Weekly medical review meeting', 'doctors-conference.jpg', 'staff', '2026-03-02 14:14:49'),
(8, 'MRI Scanner', 'State-of-the-art diagnostic equipment', 'mri-scanner.jpg', 'equipment', '2026-03-02 14:14:49'),
(9, 'X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment', '2026-03-02 14:14:49'),
(10, 'Laboratory', 'Modern diagnostic laboratory', 'laboratory.jpg', 'equipment', '2026-03-02 14:14:49'),
(11, 'Hospital Building', 'Main building of Delthota Divisional Hospital', 'hospital-building.jpg', 'facility', '2026-03-09 14:58:45'),
(12, 'Emergency Unit', '24/7 emergency care facility', 'emergency-unit.jpg', 'facility', '2026-03-09 14:58:45'),
(13, 'General Ward', 'Comfortable patient ward with modern amenities', 'general-ward.jpg', 'facility', '2026-03-09 14:58:45'),
(14, 'Operation Theater', 'Modern surgical facility', 'operation-theater.jpg', 'department', '2026-03-09 14:58:45'),
(15, 'Pediatric Department', 'Child-friendly healthcare environment', 'pediatric-dept.jpg', 'department', '2026-03-09 14:58:45'),
(16, 'Cardiology Unit', 'Heart care department with modern equipment', 'cardiology-unit.jpg', 'department', '2026-03-09 14:58:45'),
(17, 'Medical Team', 'Our dedicated team of doctors and nurses', 'medical-team.jpg', 'staff', '2026-03-09 14:58:45'),
(18, 'Doctors Conference', 'Weekly medical review meeting', 'doctors-conference.jpg', 'staff', '2026-03-09 14:58:45'),
(19, 'MRI Scanner', 'State-of-the-art diagnostic equipment', 'mri-scanner.jpg', 'equipment', '2026-03-09 14:58:45'),
(20, 'X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment', '2026-03-09 14:58:45');

-- --------------------------------------------------------

--
-- Table structure for table `health_alerts`
--

CREATE TABLE `health_alerts` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `alert_type` enum('bp_high','bp_low','weight_gain','weight_loss','hr_high','hr_low','medication_missed','trend') NOT NULL,
  `alert_message` varchar(255) NOT NULL,
  `alert_severity` enum('info','warning','danger') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `is_dismissed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_alerts`
--

INSERT INTO `health_alerts` (`id`, `patient_id`, `doctor_id`, `alert_type`, `alert_message`, `alert_severity`, `is_read`, `is_dismissed`, `created_at`) VALUES
(1, 14, NULL, 'bp_high', 'Your blood pressure is elevated (145/92). Please monitor.', 'warning', 1, 0, '2026-02-27 14:58:31'),
(2, 14, NULL, 'bp_high', 'Your blood pressure is still high (142/88).', 'warning', 0, 0, '2026-03-04 14:58:31'),
(3, 20, NULL, 'bp_high', 'Your blood pressure reading is 128/84 - slightly elevated.', 'info', 0, 0, '2026-03-06 14:58:31'),
(4, 13, NULL, 'medication_missed', 'You missed your evening medication yesterday.', 'info', 0, 0, '2026-03-07 14:58:31'),
(5, 24, NULL, 'bp_high', 'Your blood pressure reading is 135/88.', 'warning', 0, 0, '2026-03-08 14:58:31'),
(6, 12, NULL, 'trend', 'Your fever has resolved. Great improvement!', 'info', 1, 0, '2026-03-01 14:58:31'),
(7, 18, NULL, 'trend', 'Your headache frequency has decreased.', 'info', 1, 0, '2026-03-05 14:58:31');

-- --------------------------------------------------------

--
-- Table structure for table `health_goals`
--

CREATE TABLE `health_goals` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `goal_type` enum('weight','bp','exercise','medication','sleep','water','custom') NOT NULL,
  `goal_name` varchar(255) NOT NULL,
  `target_value` decimal(10,2) DEFAULT NULL,
  `current_value` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `start_date` date NOT NULL,
  `target_date` date DEFAULT NULL,
  `achieved_date` date DEFAULT NULL,
  `status` enum('active','achieved','abandoned') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_goals`
--

INSERT INTO `health_goals` (`id`, `patient_id`, `goal_type`, `goal_name`, `target_value`, `current_value`, `unit`, `start_date`, `target_date`, `achieved_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 7, 'exercise', 'aaa', 30.00, 2.10, '', '2026-03-03', NULL, '2026-03-04', 'achieved', '', '2026-03-03 18:15:58', '2026-03-03 18:42:21'),
(2, 7, 'weight', 'Lose 5 kg', 70.00, 75.00, 'kg', '2026-03-04', '2026-06-02', NULL, 'active', NULL, '2026-03-03 21:44:59', '2026-03-03 21:44:59'),
(3, 7, 'exercise', 'Exercise 3 times/week', 3.00, 1.00, 'times', '2026-03-04', '2026-04-03', NULL, 'active', NULL, '2026-03-03 21:44:59', '2026-03-03 21:44:59'),
(4, 8, 'bp', 'Lower blood pressure', 120.00, 135.00, 'mmHg', '2026-03-04', '2026-05-03', NULL, 'active', NULL, '2026-03-03 21:44:59', '2026-03-03 21:44:59'),
(5, 17, 'weight', 'Lose weight', 55.00, 65.00, '', '2026-01-08', '2026-03-10', NULL, 'active', '', '2026-03-09 14:22:10', '2026-03-09 14:22:10'),
(6, 14, 'weight', 'Reduce weight to 70kg', 70.00, 75.00, 'kg', '2026-02-01', '2026-05-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(7, 14, 'bp', 'Lower blood pressure to 120/80', 120.00, 135.00, 'mmHg', '2026-02-01', '2026-04-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(8, 22, 'weight', 'Maintain current weight', 82.00, 81.50, 'kg', '2026-03-01', NULL, NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(9, 18, 'exercise', 'Exercise 3 times per week', 12.00, 8.00, 'sessions', '2026-03-01', '2026-04-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(10, 26, 'weight', 'Lose 5kg', 57.00, 62.00, 'kg', '2026-03-01', '2026-06-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(11, 12, 'exercise', 'Walk 30 minutes daily', 30.00, 20.00, 'minutes', '2026-02-15', '2026-03-15', NULL, 'achieved', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(12, 13, 'medication', 'Take asthma medication regularly', 90.00, 95.00, '%', '2026-02-01', '2026-03-01', NULL, 'achieved', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(13, 15, 'weight', 'Reach 80kg', 80.00, 85.00, 'kg', '2026-02-15', '2026-04-15', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(14, 20, 'bp', 'Normalize blood pressure', 120.00, 128.00, 'mmHg', '2026-03-01', '2026-04-15', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(15, 24, 'sleep', 'Sleep 8 hours daily', 8.00, 7.00, 'hours', '2026-03-01', '2026-04-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41');

-- --------------------------------------------------------

--
-- Table structure for table `health_predictions`
--

CREATE TABLE `health_predictions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `prediction_type` varchar(50) NOT NULL,
  `prediction_value` decimal(10,2) DEFAULT NULL,
  `probability` decimal(5,2) DEFAULT NULL,
  `prediction_date` date NOT NULL,
  `target_date` date DEFAULT NULL,
  `is_acknowledged` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `attachments` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `patient_id`, `doctor_id`, `record_date`, `diagnosis`, `treatment`, `notes`, `follow_up_date`, `attachments`, `created_at`) VALUES
(1, 7, 2, '2026-03-15', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Patient advised to rest and drink fluids', '2026-03-22', NULL, '2026-03-02 14:14:49'),
(2, 8, 3, '2026-03-10', 'Upper Respiratory Infection', 'Antibiotics and cough syrup', 'Improvement noticed', '2026-03-17', NULL, '2026-03-02 14:14:49'),
(3, 9, 4, '2026-03-05', 'Hypertension', 'Amlodipine 5mg daily', 'BP under control', '2026-04-05', NULL, '2026-03-02 14:14:49'),
(4, 10, 5, '2026-03-01', 'Osteoarthritis', 'Painkillers and physiotherapy', 'Continue exercises', '2026-03-15', NULL, '2026-03-02 14:14:49'),
(5, 11, 6, '2026-02-28', 'Eczema', 'Topical cream and antihistamines', 'Avoid triggers', '2026-03-28', NULL, '2026-03-02 14:14:49');

-- --------------------------------------------------------

--
-- Table structure for table `medication_tracker`
--

CREATE TABLE `medication_tracker` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `scheduled_time` time NOT NULL,
  `taken` tinyint(1) DEFAULT 0,
  `taken_time` time DEFAULT NULL,
  `missed_reason` varchar(255) DEFAULT NULL,
  `recorded_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medication_tracker`
--

INSERT INTO `medication_tracker` (`id`, `patient_id`, `prescription_id`, `medicine_name`, `dosage`, `scheduled_time`, `taken`, `taken_time`, `missed_reason`, `recorded_date`, `created_at`) VALUES
(1, 7, 1, 'Paracetamol', NULL, '08:00:00', 1, NULL, NULL, '2026-03-04', '2026-03-03 21:44:59'),
(2, 7, 1, 'Paracetamol', NULL, '20:00:00', 1, '03:38:53', NULL, '2026-03-04', '2026-03-03 21:44:59'),
(3, 8, 2, 'Amoxicillin', NULL, '09:00:00', 1, NULL, NULL, '2026-03-04', '2026-03-03 21:44:59'),
(4, 12, 1, 'Paracetamol', '500mg', '08:00:00', 1, '08:15:00', NULL, '2026-02-16', '2026-03-09 14:58:19'),
(5, 12, 1, 'Paracetamol', '500mg', '20:00:00', 1, '20:10:00', NULL, '2026-02-16', '2026-03-09 14:58:19'),
(6, 12, 1, 'Vitamin C', '500mg', '09:00:00', 1, '09:05:00', NULL, '2026-02-16', '2026-03-09 14:58:19'),
(7, 13, 2, 'Amoxicillin', '250mg', '08:00:00', 1, '08:20:00', NULL, '2026-02-19', '2026-03-09 14:58:19'),
(8, 13, 2, 'Amoxicillin', '250mg', '14:00:00', 1, '14:15:00', NULL, '2026-02-19', '2026-03-09 14:58:19'),
(9, 13, 2, 'Amoxicillin', '250mg', '20:00:00', 1, '20:05:00', NULL, '2026-02-19', '2026-03-09 14:58:19'),
(10, 13, 2, 'Cough Syrup', '10ml', '08:00:00', 1, '08:10:00', NULL, '2026-02-19', '2026-03-09 14:58:19'),
(11, 14, 3, 'Amlodipine', '5mg', '07:00:00', 1, '07:05:00', NULL, '2026-02-21', '2026-03-09 14:58:19'),
(12, 14, 3, 'Aspirin', '75mg', '07:00:00', 1, '07:06:00', NULL, '2026-02-21', '2026-03-09 14:58:19'),
(13, 15, 4, 'Ibuprofen', '400mg', '12:00:00', 1, '12:30:00', NULL, '2026-02-23', '2026-03-09 14:58:19'),
(14, 18, 6, 'Ibuprofen', '200mg', '14:00:00', 1, '14:20:00', NULL, '2026-03-02', '2026-03-09 14:58:19'),
(15, 19, 7, 'Eye Drops', '1 drop', '08:00:00', 1, '08:05:00', NULL, '2026-03-04', '2026-03-09 14:58:19'),
(16, 19, 7, 'Eye Drops', '1 drop', '20:00:00', 1, '20:10:00', NULL, '2026-03-04', '2026-03-09 14:58:19'),
(17, 20, 8, 'Amoxicillin', '500mg', '08:00:00', 1, '08:15:00', NULL, '2026-03-06', '2026-03-09 14:58:19'),
(18, 20, 8, 'Amoxicillin', '500mg', '20:00:00', 1, '20:05:00', NULL, '2026-03-06', '2026-03-09 14:58:19');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('appointment','reminder','system') DEFAULT 'system',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 7, 'Appointment Confirmed', 'Your appointment with Dr. Kumara Silva on 2026-03-15 at 10:00 AM has been confirmed.', 'appointment', 1, '2026-03-02 14:14:49'),
(2, 8, 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 2:30 PM with Dr. Nimali Perera.', 'reminder', 0, '2026-03-02 14:14:49'),
(3, 9, 'New Prescription', 'Dr. Priyantha Fernando has issued a new prescription for you.', 'system', 0, '2026-03-02 14:14:49'),
(4, 2, 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-20.', 'appointment', 1, '2026-03-02 14:14:49'),
(5, 3, 'Appointment Cancelled', 'Your appointment with patient Kamal Silva has been cancelled.', 'appointment', 0, '2026-03-02 14:14:49'),
(7, 5, 'New Appointment Request', 'A new appointment has been requested for 14 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-02 19:58:06'),
(8, 4, 'New Appointment Request', 'A new appointment has been requested for 20 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-02 20:05:45'),
(9, 4, 'New Appointment Request', 'A new appointment has been requested for 05 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-02 21:19:39'),
(10, 4, 'New Appointment Request', 'A new appointment has been requested for 03 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-03 09:06:50'),
(11, 2, 'New Appointment Request', 'A new appointment has been requested for 06 Mar 2026 at 02:30 PM', 'appointment', 0, '2026-03-03 20:35:21'),
(12, 3, 'Appointment Rescheduled', 'Appointment has been rescheduled to 19 Mar 2026 at 02:30 PM', 'appointment', 0, '2026-03-03 20:35:56'),
(13, 6, 'New Appointment Request', 'A new appointment has been requested for 14 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-03 22:12:07'),
(14, 4, 'Appointment Cancelled', 'An appointment on 20 Mar 2026 at 10:30 AM has been cancelled by the patient.', 'appointment', 0, '2026-03-03 22:12:23'),
(15, 15, 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', 0, '2026-03-03 23:31:54'),
(17, 17, 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', 0, '2026-03-09 11:30:21'),
(19, 6, 'New Appointment Request', 'A new appointment has been requested for 11 Mar 2026 at 12:30 PM', 'appointment', 0, '2026-03-09 14:32:59'),
(20, 6, 'Appointment Rescheduled', 'Appointment has been rescheduled to 12 Mar 2026 at 11:00 AM', 'appointment', 0, '2026-03-09 14:34:24'),
(21, 4, 'New Appointment Request', 'A new appointment has been requested for 10 Mar 2026 at 10:30 AM', 'appointment', 0, '2026-03-09 14:36:49'),
(22, 5, 'New Appointment Request', 'A new appointment has been requested for 19 Mar 2026 at 09:30 AM', 'appointment', 0, '2026-03-09 14:39:22'),
(23, 12, 'Appointment Confirmed', 'Your appointment with Dr. Weerasinghe on 2026-03-15 at 09:00 AM has been confirmed.', 'appointment', 1, '2026-03-07 14:56:44'),
(24, 13, 'Appointment Confirmed', 'Your appointment with Dr. Fernando on 2026-03-15 at 10:30 AM has been confirmed.', 'appointment', 1, '2026-03-07 14:56:44'),
(25, 14, 'New Prescription', 'Dr. Silva has issued a new prescription for you.', '', 0, '2026-03-08 14:56:44'),
(26, 15, 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 09:30 AM with Dr. Jayawardena.', 'reminder', 0, '2026-03-09 14:56:44'),
(27, 2, 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-18.', 'appointment', 0, '2026-03-09 14:56:44'),
(28, 3, 'Appointment Cancelled', 'Your appointment with patient Nimali Fernando has been rescheduled.', 'appointment', 0, '2026-03-09 14:56:44'),
(29, 17, 'Appointment Confirmed', 'Your appointment with Dr. Ratnayake on 2026-03-16 at 15:30 has been confirmed.', 'appointment', 1, '2026-03-08 14:56:44'),
(30, 18, 'Appointment Reminder', 'Reminder: Appointment with Dr. Gunaratne tomorrow at 09:00 AM.', 'reminder', 0, '2026-03-09 14:56:44'),
(31, 4, 'Appointment Completed', 'Your appointment with patient Kamal Silva has been marked completed.', 'appointment', 0, '2026-03-09 14:56:44'),
(32, 19, 'New Prescription', 'Dr. Karunaratne has issued an eye drop prescription.', '', 0, '2026-03-07 14:56:44'),
(33, 20, 'Appointment Confirmed', 'Your appointment with Dr. Wijesinghe on 2026-03-16 at 11:00 is confirmed.', 'appointment', 1, '2026-03-08 14:56:44'),
(34, 21, 'Progress Recorded', 'Dr. Dissanayake has recorded new health progress for you.', '', 0, '2026-03-09 14:56:44'),
(35, 5, 'New Appointment', 'You have a new appointment with patient Malini Dissanayake.', 'appointment', 0, '2026-03-09 14:56:44'),
(36, 22, 'Appointment Rescheduled', 'Your appointment has been rescheduled to 2026-03-18 at 11:30 AM.', 'appointment', 0, '2026-03-09 14:56:44'),
(37, 23, 'Medical Record Added', 'Dr. Mendis has added to your medical history.', '', 0, '2026-03-05 14:56:44'),
(38, 24, 'Appointment Confirmed', 'Your appointment with Dr. Perera on 2026-03-18 at 15:00 is confirmed.', 'appointment', 1, '2026-03-08 14:56:44'),
(39, 6, 'Appointment Cancelled', 'An appointment has been cancelled by patient.', 'appointment', 0, '2026-03-09 14:56:44'),
(40, 25, 'New Prescription', 'Dr. Abeysekera has prescribed medication for you.', '', 0, '2026-03-07 14:56:44'),
(41, 7, 'New Appointment', 'You have a new appointment with patient Priyantha Wijesinghe.', 'appointment', 0, '2026-03-09 14:56:44'),
(43, 12, 'Appointment Confirmed', 'Your appointment with Dr. Weerasinghe on 2026-03-15 at 09:00 AM has been confirmed.', 'appointment', 1, '2026-03-07 14:56:55'),
(44, 13, 'Appointment Confirmed', 'Your appointment with Dr. Fernando on 2026-03-15 at 10:30 AM has been confirmed.', 'appointment', 1, '2026-03-07 14:56:55'),
(45, 14, 'New Prescription', 'Dr. Silva has issued a new prescription for you.', '', 0, '2026-03-08 14:56:55'),
(46, 15, 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 09:30 AM with Dr. Jayawardena.', 'reminder', 0, '2026-03-09 14:56:55'),
(47, 2, 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-18.', 'appointment', 0, '2026-03-09 14:56:55'),
(48, 3, 'Appointment Cancelled', 'Your appointment with patient Nimali Fernando has been rescheduled.', 'appointment', 0, '2026-03-09 14:56:55'),
(49, 17, 'Appointment Confirmed', 'Your appointment with Dr. Ratnayake on 2026-03-16 at 15:30 has been confirmed.', 'appointment', 1, '2026-03-08 14:56:55'),
(50, 18, 'Appointment Reminder', 'Reminder: Appointment with Dr. Gunaratne tomorrow at 09:00 AM.', 'reminder', 0, '2026-03-09 14:56:55'),
(51, 4, 'Appointment Completed', 'Your appointment with patient Kamal Silva has been marked completed.', 'appointment', 0, '2026-03-09 14:56:55'),
(52, 19, 'New Prescription', 'Dr. Karunaratne has issued an eye drop prescription.', '', 0, '2026-03-07 14:56:55'),
(53, 20, 'Appointment Confirmed', 'Your appointment with Dr. Wijesinghe on 2026-03-16 at 11:00 is confirmed.', 'appointment', 1, '2026-03-08 14:56:55'),
(54, 21, 'Progress Recorded', 'Dr. Dissanayake has recorded new health progress for you.', '', 0, '2026-03-09 14:56:55'),
(55, 5, 'New Appointment', 'You have a new appointment with patient Malini Dissanayake.', 'appointment', 0, '2026-03-09 14:56:55'),
(56, 22, 'Appointment Rescheduled', 'Your appointment has been rescheduled to 2026-03-18 at 11:30 AM.', 'appointment', 0, '2026-03-09 14:56:55'),
(57, 23, 'Medical Record Added', 'Dr. Mendis has added to your medical history.', '', 0, '2026-03-05 14:56:55'),
(58, 24, 'Appointment Confirmed', 'Your appointment with Dr. Perera on 2026-03-18 at 15:00 is confirmed.', 'appointment', 1, '2026-03-08 14:56:55'),
(59, 6, 'Appointment Cancelled', 'An appointment has been cancelled by patient.', 'appointment', 0, '2026-03-09 14:56:55'),
(60, 25, 'New Prescription', 'Dr. Abeysekera has prescribed medication for you.', '', 0, '2026-03-07 14:56:55'),
(61, 7, 'New Appointment', 'You have a new appointment with patient Priyantha Wijesinghe.', 'appointment', 0, '2026-03-09 14:56:55');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `emergency_contact` varchar(15) DEFAULT NULL,
  `emergency_name` varchar(100) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `chronic_diseases` text DEFAULT NULL,
  `current_medications` text DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL COMMENT 'Height in meters'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `date_of_birth`, `gender`, `blood_group`, `emergency_contact`, `emergency_name`, `allergies`, `chronic_diseases`, `current_medications`, `height`) VALUES
(1, 7, '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None', NULL),
(2, 8, '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler', NULL),
(3, 9, '1978-11-10', 'male', 'B+', '0773456789', 'Mrs. Silva', 'Sulfa', 'Diabetes', 'Metformin', NULL),
(4, 10, '1982-03-18', 'female', 'AB+', '0764567890', 'Mr. Dissanayake', 'None', 'Hypertension', 'Amlodipine', NULL),
(5, 11, '1995-12-05', 'male', 'O-', '0705678901', 'Mrs. Wijesinghe', 'None', 'None', 'None', NULL),
(7, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 15, '2023-02-22', 'female', 'AB+', NULL, NULL, NULL, NULL, NULL, NULL),
(10, 17, '2001-07-20', 'female', 'AB+', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 12, '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None', NULL),
(13, 13, '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler', NULL),
(14, 18, '1975-09-30', 'male', 'A-', '0727890123', 'Mrs. Weerasinghe', 'Iodine', 'Heart Disease', 'Aspirin', NULL),
(15, 19, '1992-02-28', 'female', 'AB-', '0778901234', 'Mr. Ratnayake', 'Latex', 'Thyroid', 'Levothyroxine', NULL),
(16, 20, '1980-06-17', 'male', 'O+', '0769012345', 'Mrs. Gunaratne', 'None', 'Arthritis', 'Ibuprofen', NULL),
(17, 21, '1987-11-23', 'female', 'A+', '0701234567', 'Mr. Karunaratne', 'Pollen', 'None', 'None', NULL),
(18, 22, '1972-04-05', 'male', 'B+', '0712345678', 'Mrs. Jayawardena', 'Codeine', 'Diabetes', 'Metformin', NULL),
(19, 23, '1983-12-12', 'female', 'O+', '0723456789', 'Mr. Mendis', 'None', 'None', 'None', NULL),
(20, 24, '1991-08-19', 'male', 'A-', '0774567890', 'Mrs. Perera', 'Sulfa', 'Asthma', 'Inhaler', NULL),
(21, 25, '1977-03-25', 'female', 'B-', '0765678901', 'Mr. Abeysekera', 'Penicillin', 'Hypertension', 'Amlodipine', NULL),
(22, 26, '1986-10-08', 'male', 'AB+', '0706789012', 'Mrs. Ekanayake', 'None', 'None', 'None', NULL),
(23, 27, '1993-05-21', 'female', 'O-', '0717890123', 'Mr. Amarasinghe', 'Dust', 'Migraine', 'Sumatriptan', NULL),
(24, 28, '1979-09-14', 'male', 'A+', '0728901234', 'Mrs. Jayasuriya', 'None', 'Diabetes', 'Metformin', NULL),
(25, 29, '1984-02-17', 'female', 'B+', '0779012345', 'Mr. Liyanage', 'Latex', 'None', 'None', NULL),
(26, 30, '1989-07-30', 'male', 'AB-', '0761234567', 'Mrs. Senaratne', 'Iodine', 'Heart Disease', 'Aspirin', NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `patient_health_summary`
-- (See below for the actual view)
--
CREATE TABLE `patient_health_summary` (
`patient_id` int(11)
,`full_name` varchar(100)
,`total_readings` bigint(21)
,`avg_bp` decimal(14,4)
,`avg_hr` decimal(14,4)
,`avg_weight` decimal(9,6)
,`min_bp` int(11)
,`max_bp` int(11)
,`bp_volatility` double(26,4)
,`active_alerts` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `patient_progress`
--

CREATE TABLE `patient_progress` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `recorded_date` date NOT NULL,
  `blood_pressure_systolic` int(11) DEFAULT NULL,
  `blood_pressure_diastolic` int(11) DEFAULT NULL,
  `heart_rate` int(11) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `temperature` decimal(4,2) DEFAULT NULL,
  `blood_sugar` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `oxygen_saturation` int(11) DEFAULT NULL,
  `mood` tinyint(4) DEFAULT NULL COMMENT '1-5 scale',
  `exercise_minutes` int(11) DEFAULT NULL,
  `sleep_hours` decimal(3,1) DEFAULT NULL,
  `water_intake` int(11) DEFAULT NULL COMMENT 'in ml',
  `steps` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_progress`
--

INSERT INTO `patient_progress` (`id`, `patient_id`, `recorded_date`, `blood_pressure_systolic`, `blood_pressure_diastolic`, `heart_rate`, `weight`, `temperature`, `blood_sugar`, `notes`, `recorded_by`, `oxygen_saturation`, `mood`, `exercise_minutes`, `sleep_hours`, `water_intake`, `steps`) VALUES
(1, 9, '2026-03-01', 140, 90, 78, 75.50, 98.60, 110, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 9, '2026-03-08', 135, 85, 76, 75.00, 98.40, 115, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 9, '2026-03-15', 130, 82, 74, 74.50, 98.40, 108, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 7, '2026-03-15', 120, 80, 72, 70.00, 99.10, 95, NULL, 2, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 8, '2026-03-10', 118, 78, 80, 62.50, 98.80, 90, NULL, 3, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 7, '2026-03-04', 120, 70, 75, 70.00, 99.99, 120, 'no', NULL, 100, 2, 30, 8.0, 4000, 8000),
(7, 14, '2026-02-20', 145, 92, 78, 75.50, 98.60, 110, 'Initial reading', 4, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 14, '2026-02-27', 142, 88, 76, 75.20, 98.40, 115, 'Slight improvement', 4, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 14, '2026-03-06', 138, 85, 74, 75.00, 98.40, 108, 'BP improving', 4, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 14, '2026-03-13', 135, 82, 72, 74.80, 98.60, 105, 'Good progress', 4, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 22, '2026-03-01', 128, 82, 70, 82.00, 98.40, 95, 'Normal reading', 2, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 22, '2026-03-08', 125, 80, 68, 81.50, 98.60, 98, 'Stable', 2, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 18, '2026-03-02', 118, 76, 65, 68.50, 98.40, 92, 'Normal', 8, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 18, '2026-03-09', 120, 78, 68, 68.30, 98.60, 94, 'Stable', 8, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 26, '2026-03-12', 110, 70, 72, 62.00, 98.40, 88, 'Healthy', 6, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 12, '2026-02-16', 118, 78, 80, 70.00, 99.10, 95, 'Recovering from fever', 2, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 13, '2026-02-19', 110, 70, 90, 58.00, 99.00, 90, 'Child recovering', 3, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 15, '2026-02-23', 125, 82, 72, 85.00, 98.60, 102, 'Normal', 5, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 20, '2026-03-06', 128, 84, 76, 78.00, 98.80, 110, 'Slightly elevated', 10, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 24, '2026-03-11', 135, 88, 78, 88.00, 98.60, 118, 'Monitor', 4, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `prescribed_date` date NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_id`, `doctor_id`, `prescribed_date`, `diagnosis`, `notes`, `valid_until`, `created_at`) VALUES
(1, 7, 2, '2026-03-15', 'Viral Fever', 'Take after meals', '2026-03-22', '2026-03-02 14:14:49'),
(2, 8, 3, '2026-03-10', 'Respiratory Infection', 'Complete the course', '2026-03-17', '2026-03-02 14:14:49'),
(3, 9, 4, '2026-03-05', 'Hypertension', 'Take daily at same time', '2026-06-05', '2026-03-02 14:14:49'),
(4, 12, 2, '2026-02-15', 'Viral Fever', 'Take after meals', '2026-03-15', '2026-03-09 14:55:48'),
(5, 13, 3, '2026-02-18', 'Respiratory Infection', 'Complete the course', '2026-03-18', '2026-03-09 14:55:48'),
(6, 14, 4, '2026-02-20', 'Hypertension', 'Take daily at same time', '2026-05-20', '2026-03-09 14:55:48'),
(7, 15, 5, '2026-02-22', 'Knee Sprain', 'As needed for pain', '2026-03-22', '2026-03-09 14:55:48'),
(8, 18, 8, '2026-03-01', 'Headache', 'Take when headache starts', '2026-04-01', '2026-03-09 14:55:48'),
(9, 19, 9, '2026-03-03', 'Conjunctivitis', 'Use for 7 days', '2026-04-03', '2026-03-09 14:55:48'),
(10, 20, 10, '2026-03-05', 'Sinusitis', 'Complete full course', '2026-04-05', '2026-03-09 14:55:48'),
(11, 22, 2, '2026-03-08', 'Allergies', 'Take once daily', '2026-04-08', '2026-03-09 14:55:48'),
(12, 26, 6, '2026-03-12', 'Acne', 'Apply at night', '2026-05-12', '2026-03-09 14:55:48');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_items`
--

CREATE TABLE `prescription_items` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_items`
--

INSERT INTO `prescription_items` (`id`, `prescription_id`, `medicine_name`, `dosage`, `frequency`, `duration`, `instructions`) VALUES
(1, 1, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals'),
(2, 1, 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water'),
(3, 2, 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals'),
(4, 2, 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use'),
(5, 3, 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning'),
(6, 1, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals'),
(7, 1, 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water'),
(8, 2, 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals'),
(9, 2, 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use'),
(10, 3, 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning'),
(11, 3, 'Aspirin', '75mg', 'Once daily', '30 days', 'After food'),
(12, 4, 'Ibuprofen', '400mg', 'As needed', '5 days', 'For pain only'),
(13, 5, 'Hydrocortisone Cream', '1%', 'Twice daily', '7 days', 'Thin layer'),
(14, 6, 'Ibuprofen', '200mg', 'As needed', '3 days', 'For headache'),
(15, 7, 'Ciprofloxacin Eye Drops', '0.3%', '4 times daily', '7 days', 'Do not touch eye with dropper'),
(16, 8, 'Amoxicillin', '500mg', 'Twice daily', '7 days', 'Complete course'),
(17, 8, 'Nasal Spray', '1 spray', 'Twice daily', '7 days', 'Each nostril'),
(18, 9, 'Cetirizine', '10mg', 'Once daily', '14 days', 'At night'),
(19, 10, 'Tretinoin Cream', '0.025%', 'At night', '30 days', 'Avoid sunlight');

-- --------------------------------------------------------

--
-- Table structure for table `progress_notes`
--

CREATE TABLE `progress_notes` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `note_date` date NOT NULL,
  `note_type` enum('observation','recommendation','alert','follow_up') NOT NULL,
  `note_text` text NOT NULL,
  `is_important` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'Full system access', '[\"view_dashboard\",\"view_stats\",\"view_reports\",\"view_users\",\"create_users\",\"edit_users\",\"delete_users\",\"manage_roles\",\"view_doctors\",\"create_doctors\",\"edit_doctors\",\"delete_doctors\",\"assign_departments\",\"manage_schedules\",\"view_patients\",\"create_patients\",\"edit_patients\",\"delete_patients\",\"view_medical_history\",\"export_patients\",\"view_appointments\",\"create_appointments\",\"edit_appointments\",\"delete_appointments\",\"manage_status\",\"view_calendar\",\"view_records\",\"create_records\",\"edit_records\",\"delete_records\",\"backup_records\",\"export_records\",\"view_prescriptions\",\"create_prescriptions\",\"edit_prescriptions\",\"delete_prescriptions\",\"print_prescriptions\",\"view_departments\",\"create_departments\",\"edit_departments\",\"delete_departments\",\"assign_heads\",\"view_reports\",\"generate_reports\",\"export_reports\",\"print_reports\",\"view_gallery\",\"upload_images\",\"edit_images\",\"delete_images\",\"manage_categories\",\"view_posts\",\"create_posts\",\"edit_posts\",\"delete_posts\",\"manage_categories\",\"manage_comments\",\"view_settings\",\"edit_settings\",\"manage_backup\",\"view_logs\",\"manage_email\"]', '2026-03-02 17:52:45', '2026-03-02 17:52:45'),
(2, 'Doctor', 'Medical staff access', '[\"view_dashboard\",\"view_patients\",\"view_medical_history\",\"view_appointments\",\"manage_status\",\"view_records\",\"create_records\",\"edit_records\",\"view_prescriptions\",\"create_prescriptions\",\"edit_prescriptions\"]', '2026-03-02 17:52:45', '2026-03-02 17:52:45'),
(3, 'Receptionist', 'Front desk access', '[\"view_dashboard\",\"view_patients\",\"create_patients\",\"edit_patients\",\"view_appointments\",\"create_appointments\",\"edit_appointments\",\"manage_status\"]', '2026-03-02 17:52:45', '2026-03-02 17:52:45'),
(4, 'Nurse', 'Nursing staff access', '[\"view_dashboard\",\"view_patients\",\"view_medical_history\",\"view_appointments\",\"view_records\"]', '2026-03-02 17:52:45', '2026-03-02 17:52:45'),
(5, 'Patient', 'Patient portal access', '[\"view_dashboard\",\"view_own_appointments\",\"create_appointments\",\"view_own_records\"]', '2026-03-02 17:52:45', '2026-03-02 17:52:45');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Delthota Divisional Hospital', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(2, 'site_email', 'info@delthotahospital.lk', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(3, 'site_phone', '+94 81 123 4567', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(4, 'site_address', 'Delthota Road, Delthota, Sri Lanka', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(5, 'emergency_phone', '1990', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(6, 'working_hours', 'Mon-Fri: 8AM-8PM, Sat-Sun: 9AM-5PM', 'text', '2026-03-02 14:14:49', '2026-03-02 14:14:49'),
(7, 'email_protocol', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(8, 'email_host', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(9, 'email_port', '0', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(10, 'email_user', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(11, 'email_pass', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(12, 'email_encryption', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(13, 'email_from', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(14, 'email_from_name', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `site_content`
--

CREATE TABLE `site_content` (
  `id` int(11) NOT NULL,
  `page` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_content`
--

INSERT INTO `site_content` (`id`, `page`, `title`, `content`, `meta_description`, `meta_keywords`, `updated_at`) VALUES
(1, 'privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy', '2026-03-02 14:14:49'),
(2, 'terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies', '2026-03-02 14:14:49'),
(3, 'privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy', '2026-03-09 14:59:34'),
(4, 'terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies', '2026-03-09 14:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `symptom_tracker`
--

CREATE TABLE `symptom_tracker` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `recorded_date` date NOT NULL,
  `symptom_name` varchar(100) NOT NULL,
  `severity` enum('mild','moderate','severe') NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `body_part` varchar(100) DEFAULT NULL,
  `triggers` text DEFAULT NULL,
  `relieved_by` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `symptom_tracker`
--

INSERT INTO `symptom_tracker` (`id`, `patient_id`, `recorded_date`, `symptom_name`, `severity`, `duration`, `body_part`, `triggers`, `relieved_by`, `notes`, `created_at`) VALUES
(1, 7, '2026-03-03', 'Fever', 'moderate', '3', '', '', '', '', '2026-03-03 18:18:02'),
(2, 7, '2026-03-04', 'Headache', 'mild', '2 hours', NULL, NULL, NULL, NULL, '2026-03-03 21:44:59'),
(3, 7, '2026-03-02', 'Fatigue', 'moderate', '1 day', NULL, NULL, NULL, NULL, '2026-03-03 21:44:59'),
(4, 8, '2026-03-01', 'Cough', 'mild', '3 days', NULL, NULL, NULL, NULL, '2026-03-03 21:44:59'),
(5, 7, '2026-03-04', 'Fever', 'moderate', '3', '', '', '', '', '2026-03-03 22:20:09'),
(6, 7, '2026-03-04', 'Cough', 'moderate', '2days', '', '', '', '', '2026-03-03 22:41:39'),
(8, 17, '2026-03-01', 'Fever', 'moderate', '2 hours', 'head', '', '', '', '2026-03-09 11:40:50'),
(9, 17, '2026-03-03', 'Cough', 'moderate', '1 day', '', '', '', '', '2026-03-09 11:41:15'),
(10, 12, '2026-02-14', 'Headache', 'moderate', '2 days', 'head', 'Stress', 'Rest', 'Started after work', '2026-03-09 14:58:06'),
(11, 12, '2026-02-15', 'Fever', 'severe', '3 days', 'whole body', 'Infection', 'Paracetamol', 'Temperature 102°F', '2026-03-09 14:58:06'),
(12, 13, '2026-02-17', 'Cough', 'moderate', '4 days', 'chest', 'Cold air', 'Cough syrup', 'Dry cough', '2026-03-09 14:58:06'),
(13, 13, '2026-02-18', 'Runny nose', 'mild', '3 days', 'nose', 'Allergies', 'Antihistamine', 'Clear discharge', '2026-03-09 14:58:06'),
(14, 14, '2026-02-19', 'Chest pain', 'moderate', '1 day', 'chest', 'Exercise', 'Rest', 'Sharp pain', '2026-03-09 14:58:06'),
(15, 15, '2026-02-21', 'Knee pain', 'moderate', '5 days', 'knee', 'Walking', 'Ice pack', 'Swelling present', '2026-03-09 14:58:06'),
(16, 18, '2026-02-28', 'Headache', 'mild', '1 day', 'head', 'Screen time', 'Rest', 'Behind eyes', '2026-03-09 14:58:06'),
(17, 19, '2026-03-02', 'Eye irritation', 'moderate', '2 days', 'eyes', 'Dust', 'Eye drops', 'Redness', '2026-03-09 14:58:06'),
(18, 20, '2026-03-04', 'Sinus pain', 'severe', '3 days', 'face', 'Weather', 'Steam', 'Pressure', '2026-03-09 14:58:06'),
(19, 21, '2026-03-06', 'Tooth pain', 'severe', '2 days', 'teeth', 'Hot/cold', 'Pain killer', 'Sensitivity', '2026-03-09 14:58:06'),
(20, 22, '2026-03-07', 'Sneezing', 'mild', '2 days', 'nose', 'Pollen', 'Medicine', 'Seasonal', '2026-03-09 14:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','doctor','patient') DEFAULT 'patient',
  `profile_image` varchar(255) DEFAULT 'default-avatar.png',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `role`, `profile_image`, `is_active`, `last_login`, `created_at`, `updated_at`, `role_id`) VALUES
(1, 'admin', 'admin@hospital.lk', '$2y$10$L7nMa2VY/kT3bjukFy/9b.PEwNzkQJFVwdq/C34Ba3lZ/Z7VoH5Wu', 'System Administrator', '0771234567', 'Delthota', 'admin', 'default-avatar.png', 1, '2026-03-06 12:22:21', '2026-03-02 14:14:49', '2026-03-06 12:22:21', NULL),
(2, 'Doctor', 'Doctor@hospit.lk', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Dr.Doctor', '0771234567', 'Kandy', 'doctor', '', 1, '2026-03-06 13:18:05', '2026-03-02 14:14:49', '2026-03-06 13:18:05', NULL),
(3, 'dr_perera', 'dr.perera@hospital.lk', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Dr. Nimali Perera', '0772345678', 'Delthota', 'doctor', 'doctor2.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(4, 'dr_fernando', 'dr.fernando@hospital.lk', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Dr. Priyantha Fernando', '0773456789', 'Gampola', 'doctor', 'doctor3.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(5, 'dr_bandara', 'dr.bandara@hospital.lk', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Dr. Malini Bandara', '0774567890', 'Kandy', 'doctor', 'doctor4.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(6, 'dr_jayawardena', 'dr.jayawardena@hospital.lk', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Dr. Sunil Jayawardena', '0775678901', 'Delthota', 'doctor', 'doctor5.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(7, 'dr_saman', 'dr.aman@gmail.com', '$2y$10$f/KUwowLXZRGBGoc/MwKneZ16klRIGk6wUJKJ1jm7LXIsaKcoztFO', 'Saman Perera', '0711234567', '123 Main St, Delthota', 'patient', 'patient1.jpg', 1, '2026-03-03 18:41:37', '2026-03-02 14:14:49', '2026-03-06 13:14:38', NULL),
(8, 'nimali_f', 'nimali.f@yahoo.com', '$2y$10$f/KUwowLXZRGBGoc/MwKneZ16klRIGk6wUJKJ1jm7LXIsaKcoztFO', 'Nimali Fernando', '0722345678', '45 Lake Road, Delthota', 'patient', 'patient2.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(9, 'kamal_s', 'kamal.s@gmail.com', '$2y$10$f/KUwowLXZRGBGoc/MwKneZ16klRIGk6wUJKJ1jm7LXIsaKcoztFO', 'Kamal Silva', '0773456789', '78 Temple Street, Delthota', 'patient', 'patient3.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(10, 'malini_d', 'malini.d@hotmail.com', '$2y$10$f/KUwowLXZRGBGoc/MwKneZ16klRIGk6wUJKJ1jm7LXIsaKcoztFO', 'Malini Dissanayake', '0764567890', '234 New Town, Delthota', 'patient', 'patient4.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(11, 'priyantha_w', 'priyantha.w@gmail.com', '$2y$10$f/KUwowLXZRGBGoc/MwKneZ16klRIGk6wUJKJ1jm7LXIsaKcoztFO', 'Priyantha Wijesinghe', '0705678901', '567 Hill Street, Delthota', 'patient', 'patient5.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-02 16:13:17', NULL),
(12, 'saman_perera', 'saman.perera@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Saman Perera', '0711234567', '123, Main Street, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(13, 'admin2', 'admin2@gmail.com', '$2y$10$L7nMa2VY/kT3bjukFy/9b.PEwNzkQJFVwdq/C34Ba3lZ/Z7VoH5Wu', 'admin2', '0771111111', 'galaha', 'admin', 'default-avatar.png', 1, NULL, '2026-03-02 14:33:16', '2026-03-02 16:13:17', NULL),
(14, 'Saman', 'saman@gmail.com', '$2y$10$DOw53HYAq50lytYSuQSSeOjsWbi05nO0KAAzGPmCMoNuZHytM0bsC', 'Saman', '0777777777', 'galaha', 'doctor', 'default-avatar.png', 1, NULL, '2026-03-02 14:44:07', '2026-03-02 16:13:17', NULL),
(15, 'Shashini', 'shashini@gmail.com', '$2y$10$kBJcvXTpIk3Lpvk/729SNexcOrYOsKJLXb9x1nXIRDiUBuk.4JlpS', 'Shashini Kaveesha', '0777777777', 'No.60, Kandy road, Galaha', 'patient', 'default-avatar.png', 1, NULL, '2026-03-03 23:31:54', '2026-03-03 23:31:54', NULL),
(17, 'Udeshika', 'udeshika@gmail.com', '$2y$10$jMxinO5Jl6bUvSBfF9G8a.L58F.lFF4eUX7T5bmtNv5yaEWx5RlSC', 'Udeshika Kumari', '0777777777', 'No.25, Kandy road, Deltota', 'patient', 'default-avatar.png', 1, '2026-03-09 14:27:40', '2026-03-09 11:30:21', '2026-03-09 14:27:40', NULL),
(18, 'thilak_weerasinghe', 'thilak.w@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Thilak Weerasinghe', '0727890123', '123, Park Lane, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(19, 'kumari_ratnayake', 'kumari.r@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kumari Ratnayake', '0778901234', '234, Lake Drive, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(20, 'sunil_gunaratne', 'sunil.g@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sunil Gunaratne', '0769012345', '345, Temple Road, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(21, 'deepa_karunaratne', 'deepa.k@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Deepa Karunaratne', '0701234567', '456, Hill Top, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(22, 'nimal_jayawardena', 'nimal.j@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nimal Jayawardena', '0712345678', '567, Valley Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(23, 'shirani_mendis', 'shirani.m@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Shirani Mendis', '0723456789', '678, Garden Lane, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(24, 'hemal_perera', 'hemal.p@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hemal Perera', '0774567890', '789, Station Road, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(25, 'rohini_abeysekera', 'rohini.a@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rohini Abeysekera', '0765678901', '890, Church Street, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(26, 'lal_ekanayake', 'lal.e@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lal Ekanayake', '0706789012', '901, Market Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(27, 'mangala_amarasinghe', 'mangala.a@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mangala Amarasinghe', '0717890123', '123, Lake Road, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(28, 'priyani_jayasuriya', 'priyani.j@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Priyani Jayasuriya', '0728901234', '234, Hill Street, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(29, 'upali_liyanage', 'upali.l@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Upali Liyanage', '0779012345', '345, River Side, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(30, 'chitra_senaratne', 'chitra.s@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Chitra Senaratne', '0761234567', '456, Park Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL),
(31, 'palitha_herath', 'palitha.h@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Palitha Herath', '0702345678', '567, Temple Lane, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-09 14:51:59', NULL);

-- --------------------------------------------------------

--
-- Structure for view `doctor_patient_summary`
--
DROP TABLE IF EXISTS `doctor_patient_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `doctor_patient_summary`  AS SELECT `a`.`doctor_id` AS `doctor_id`, `p`.`user_id` AS `patient_id`, `u`.`full_name` AS `patient_name`, max(`pr`.`recorded_date`) AS `last_reading`, round(avg(`pr`.`blood_pressure_systolic`),1) AS `avg_bp_systolic`, round(avg(`pr`.`blood_pressure_diastolic`),1) AS `avg_bp_diastolic`, round(avg(`pr`.`heart_rate`),1) AS `avg_heart_rate`, round(avg(`pr`.`weight`),1) AS `avg_weight`, count(case when `pr`.`recorded_date` >= curdate() - interval 30 day then 1 end) AS `readings_last_30_days`, (select count(0) from `health_alerts` `ha` where `ha`.`patient_id` = `p`.`user_id` and `ha`.`is_read` = 0) AS `unread_alerts` FROM (((`appointments` `a` join `patients` `p` on(`a`.`patient_id` = `p`.`user_id`)) join `users` `u` on(`p`.`user_id` = `u`.`id`)) left join `patient_progress` `pr` on(`p`.`user_id` = `pr`.`patient_id`)) WHERE `a`.`doctor_id` is not null GROUP BY `a`.`doctor_id`, `p`.`user_id`, `u`.`full_name` ;

-- --------------------------------------------------------

--
-- Structure for view `patient_health_summary`
--
DROP TABLE IF EXISTS `patient_health_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `patient_health_summary`  AS SELECT `p`.`user_id` AS `patient_id`, `u`.`full_name` AS `full_name`, count(`pr`.`id`) AS `total_readings`, avg(`pr`.`blood_pressure_systolic`) AS `avg_bp`, avg(`pr`.`heart_rate`) AS `avg_hr`, avg(`pr`.`weight`) AS `avg_weight`, min(`pr`.`blood_pressure_systolic`) AS `min_bp`, max(`pr`.`blood_pressure_systolic`) AS `max_bp`, std(`pr`.`blood_pressure_systolic`) AS `bp_volatility`, (select count(0) from `health_alerts` where `health_alerts`.`patient_id` = `p`.`user_id` and `health_alerts`.`is_read` = 0) AS `active_alerts` FROM ((`patients` `p` left join `patient_progress` `pr` on(`p`.`user_id` = `pr`.`patient_id`)) left join `users` `u` on(`p`.`user_id` = `u`.`id`)) GROUP BY `p`.`user_id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievement_badges`
--
ALTER TABLE `achievement_badges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `head_doctor_id` (`head_doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_alerts`
--
ALTER TABLE `health_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_health_alerts_patient_status` (`patient_id`,`is_read`,`is_dismissed`),
  ADD KEY `idx_health_alerts_created` (`created_at`),
  ADD KEY `idx_health_alerts_doctor_status` (`doctor_id`,`is_read`,`is_dismissed`),
  ADD KEY `idx_health_alerts_type` (`alert_type`),
  ADD KEY `idx_health_alerts_severity` (`alert_severity`),
  ADD KEY `idx_health_alerts_doctor` (`doctor_id`),
  ADD KEY `idx_health_alerts_patient` (`patient_id`);

--
-- Indexes for table `health_goals`
--
ALTER TABLE `health_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `health_predictions`
--
ALTER TABLE `health_predictions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_patient_predictions` (`patient_id`,`prediction_date`),
  ADD KEY `idx_prediction_type` (`prediction_type`),
  ADD KEY `idx_prediction_date` (`prediction_date`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medication_tracker`
--
ALTER TABLE `medication_tracker`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`),
  ADD KEY `idx_patient_date` (`patient_id`,`recorded_date`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `patient_progress`
--
ALTER TABLE `patient_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`);

--
-- Indexes for table `progress_notes`
--
ALTER TABLE `progress_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `site_content`
--
ALTER TABLE `site_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `symptom_tracker`
--
ALTER TABLE `symptom_tracker`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_patient_date` (`patient_id`,`recorded_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievement_badges`
--
ALTER TABLE `achievement_badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `health_alerts`
--
ALTER TABLE `health_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `health_goals`
--
ALTER TABLE `health_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `health_predictions`
--
ALTER TABLE `health_predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `medication_tracker`
--
ALTER TABLE `medication_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `patient_progress`
--
ALTER TABLE `patient_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `prescription_items`
--
ALTER TABLE `prescription_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `progress_notes`
--
ALTER TABLE `progress_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `site_content`
--
ALTER TABLE `site_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `symptom_tracker`
--
ALTER TABLE `symptom_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `achievement_badges`
--
ALTER TABLE `achievement_badges`
  ADD CONSTRAINT `achievement_badges_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`head_doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `health_alerts`
--
ALTER TABLE `health_alerts`
  ADD CONSTRAINT `fk_health_alerts_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `health_alerts_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `health_alerts_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `health_goals`
--
ALTER TABLE `health_goals`
  ADD CONSTRAINT `health_goals_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `health_predictions`
--
ALTER TABLE `health_predictions`
  ADD CONSTRAINT `health_predictions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medication_tracker`
--
ALTER TABLE `medication_tracker`
  ADD CONSTRAINT `medication_tracker_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medication_tracker_ibfk_2` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_progress`
--
ALTER TABLE `patient_progress`
  ADD CONSTRAINT `patient_progress_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_progress_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD CONSTRAINT `prescription_items_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `progress_notes`
--
ALTER TABLE `progress_notes`
  ADD CONSTRAINT `progress_notes_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `progress_notes_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `symptom_tracker`
--
ALTER TABLE `symptom_tracker`
  ADD CONSTRAINT `symptom_tracker_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
