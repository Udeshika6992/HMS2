-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2026 at 03:08 AM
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
(13, 26, 'Weight Watcher', 'fa-weight-scale', '#10b981', 'Started weight loss journey', '2026-03-12', '2026-03-09 14:57:53'),
(14, 17, 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-03-11', '2026-03-11 15:22:49'),
(15, 101, 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-01-01', '2026-03-14 23:01:38'),
(16, 101, 'Weekly Warrior', 'fa-calendar-week', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-01-08', '2026-03-14 23:01:38'),
(17, 101, 'Consistent Tracker', 'fa-calendar-check', '#8b5cf6', 'Logged 30 days of health data', '2026-01-30', '2026-03-14 23:01:38'),
(18, 101, 'Weight Warrior', 'fa-weight-scale', '#f59e0b', 'Lost 5 kg', '2026-02-15', '2026-03-14 23:01:38'),
(19, 101, '10K Club', 'fa-shoe-prints', '#84cc16', 'Reached 10,000 steps in a day', '2026-01-30', '2026-03-14 23:01:38'),
(20, 101, 'Exercise Regular', 'fa-running', '#f97316', 'Logged exercise for 20+ days', '2026-02-20', '2026-03-14 23:01:38'),
(21, 101, 'Sleep Champion', 'fa-bed', '#6366f1', 'Averaged 8+ hours sleep for 7 days', '2026-02-10', '2026-03-14 23:01:38'),
(22, 101, 'BP Improver', 'fa-heartbeat', '#ef4444', 'Lowered blood pressure by 10 points', '2026-02-25', '2026-03-14 23:01:38'),
(23, 17, 'First Steps', 'fa-footstep', '#10b981', 'Started health tracking journey', '2026-01-08', '2026-03-15 00:18:25'),
(24, 17, 'Consistent Tracker', 'fa-calendar-check', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-01-15', '2026-03-15 00:18:25'),
(25, 17, 'Weekly Warrior', 'fa-calendar-week', '#8b5cf6', 'Logged health data for 30 days', '2026-02-07', '2026-03-15 00:18:25'),
(26, 17, 'Dedicated Tracker', 'fa-crown', '#f59e0b', 'Logged health data for 50 days', '2026-02-28', '2026-03-15 00:18:25'),
(27, 17, 'Weight Warrior', 'fa-weight-scale', '#10b981', 'Lost 3 kg', '2026-02-15', '2026-03-15 00:18:25'),
(28, 17, '10K Club', 'fa-shoe-prints', '#84cc16', 'Reached 10,000 steps in a day', '2026-01-30', '2026-03-15 00:18:25'),
(29, 17, '15K Club', 'fa-shoe-prints', '#84cc16', 'Reached 15,000 steps in a day', '2026-02-20', '2026-03-15 00:18:25'),
(30, 17, '20K Club', 'fa-shoe-prints', '#84cc16', 'Reached 20,000 steps in a day', '2026-03-07', '2026-03-15 00:18:25'),
(31, 17, '25K Club', 'fa-shoe-prints', '#ef4444', 'Reached 25,000 steps in a day', '2026-03-14', '2026-03-15 00:18:25'),
(32, 17, 'Exercise Regular', 'fa-running', '#f97316', 'Logged exercise for 30+ days', '2026-02-15', '2026-03-15 00:18:25'),
(33, 17, 'Exercise Champion', 'fa-running', '#ef4444', 'Logged exercise for 60+ days', '2026-03-14', '2026-03-15 00:18:25'),
(34, 17, 'Sleep Champion', 'fa-bed', '#6366f1', 'Averaged 8+ hours sleep for 7 days', '2026-02-10', '2026-03-15 00:18:25'),
(35, 17, 'Water Drinker', 'fa-water', '#3b82f6', 'Drank 2.5L+ water for 7 days', '2026-02-15', '2026-03-15 00:18:25'),
(36, 17, 'BP Improver', 'fa-heartbeat', '#ef4444', 'Improved blood pressure readings', '2026-02-20', '2026-03-15 00:18:25'),
(37, 17, 'Goal Achiever', 'fa-trophy', '#f59e0b', 'Achieved first health goal', '2026-02-28', '2026-03-15 00:18:25'),
(38, 17, 'Health Enthusiast', 'fa-star', '#8b5cf6', 'Exceptional dedication to health', '2026-03-14', '2026-03-15 00:18:25');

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
(101, 14, 'Updated profile', '192.168.1.125', NULL, '2026-03-09 13:57:28'),
(102, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 15:21:38'),
(103, 17, 'Booked appointment #45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 15:22:18'),
(104, 17, 'Rescheduled appointment #39', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 15:24:22'),
(105, 14, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:32:01'),
(106, 14, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:33:20'),
(107, 14, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:47:11'),
(108, 3, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:48:08'),
(109, 3, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:52:10'),
(110, 3, 'Confirmed appointment #26 for patient: Shirani Mendis', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:53:32'),
(111, 3, 'Updated profile information', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:54:27'),
(112, 3, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:55:18'),
(113, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 23:55:29'),
(114, 1, 'Updated general settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:05:43'),
(115, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:08:24'),
(116, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:09:13'),
(117, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:11:24'),
(118, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:12:11'),
(119, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:12:18'),
(120, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:12:27'),
(121, 17, 'Booked appointment #113', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:26:42'),
(122, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:32:29'),
(123, 3, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:32:53'),
(124, 3, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:35:08'),
(125, 3, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:35:33'),
(126, 3, 'Completed appointment #26 for patient: Shirani Mendis', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:35:49'),
(127, 3, 'Confirmed appointment #113 for patient: Udeshika Kumari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:37:15'),
(128, 3, 'User logged in', '192.168.1.110', NULL, '2026-03-15 02:45:00'),
(129, 3, 'Viewed patient list', '192.168.1.110', NULL, '2026-03-15 02:50:00'),
(130, 3, 'Updated medical record for patient #8', '192.168.1.110', NULL, '2026-03-15 04:00:00'),
(131, 3, 'Confirmed appointment #26', '192.168.1.110', NULL, '2026-03-15 04:45:00'),
(132, 3, 'Added new prescription', '192.168.1.110', NULL, '2026-03-15 06:15:00'),
(133, 3, 'User logged out', '192.168.1.110', NULL, '2026-03-15 12:00:00'),
(134, 3, 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:38:53'),
(135, 3, 'Added medical record for patient: Udeshika Kumari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:40:08'),
(136, 3, 'Added progress reading for patient: Udeshika Kumari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:40:20'),
(137, 3, 'Added medical record for patient: Saman Perera', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:40:45'),
(138, 3, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:44:21'),
(139, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:45:06'),
(140, 1, 'Replied to message #10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:53:28'),
(141, 1, 'Marked message #16 as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:53:35'),
(142, 1, 'Deleted message #9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:58:02'),
(143, 1, 'Marked message #8 as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 00:58:06'),
(144, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 01:47:50'),
(145, 1, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 01:48:23'),
(146, 1, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 02:00:47'),
(147, 17, 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 02:00:56'),
(148, 17, 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-15 02:01:29');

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
(26, 23, 3, '2026-03-18', '15:00:00', 'completed', 'Child vaccination', NULL, '2026-03-09 14:53:43'),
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
(39, 17, 7, '2026-03-14', '09:00:00', 'pending', 'Women\'s health', NULL, '2026-03-09 14:54:44'),
(40, 18, 8, '2026-04-04', '10:00:00', 'pending', 'Migraine', NULL, '2026-03-09 14:54:44'),
(41, 19, 9, '2026-04-04', '11:30:00', 'pending', 'Eye checkup', NULL, '2026-03-09 14:54:44'),
(42, 20, 10, '2026-04-05', '14:30:00', 'pending', 'Ear infection', NULL, '2026-03-09 14:54:44'),
(43, 21, 11, '2026-04-05', '16:00:00', 'pending', 'Tooth sensitivity', NULL, '2026-03-09 14:54:44'),
(45, 17, 6, '2026-03-13', '09:00:00', 'pending', '', NULL, '2026-03-11 15:22:18'),
(46, 101, 2, '2025-12-10', '10:30:00', 'completed', 'Fever and headache for 3 days', 'Prescribed paracetamol and rest', '2025-12-01 08:50:00'),
(47, 101, 3, '2025-12-20', '09:00:00', 'completed', 'Cough and cold', 'Recommended cough syrup', '2025-12-15 06:00:00'),
(48, 101, 4, '2026-01-05', '14:15:00', 'completed', 'Chest pain occasionally', 'ECG done, normal', '2025-12-28 11:15:00'),
(49, 101, 2, '2026-01-15', '11:00:00', 'completed', 'Follow-up for fever', 'Recovered well', '2026-01-10 04:45:00'),
(50, 101, 5, '2026-01-25', '15:30:00', 'completed', 'Knee pain', 'X-ray requested', '2026-01-18 04:15:00'),
(51, 101, 2, '2026-02-05', '09:45:00', 'confirmed', 'Regular checkup', '', '2026-01-30 07:50:00'),
(52, 101, 3, '2026-02-18', '10:00:00', 'pending', 'Child fever', '', '2026-02-10 10:00:00'),
(96, 101, 14, '2026-01-05', '09:30:00', 'completed', 'Fever and headache', 'Prescribed paracetamol', '2025-12-28 04:50:00'),
(97, 101, 14, '2026-01-20', '10:15:00', 'completed', 'Follow-up', 'Recovering well', '2026-01-15 09:00:00'),
(98, 101, 14, '2026-02-05', '11:00:00', 'completed', 'General checkup', 'BP normal', '2026-01-30 04:15:00'),
(99, 101, 14, '2026-02-20', '14:30:00', 'completed', 'Cough and cold', 'Prescribed cough syrup', '2026-02-15 10:50:00'),
(100, 101, 14, '2026-03-05', '09:45:00', 'completed', 'Seasonal allergies', 'Antihistamines given', '2026-02-28 05:45:00'),
(101, 101, 14, '2026-03-18', '10:30:00', 'confirmed', 'Regular checkup', '', '2026-03-10 08:10:00'),
(107, 101, 14, '2026-01-05', '09:30:00', 'completed', 'Fever and headache', 'Prescribed paracetamol', '2025-12-28 04:50:00'),
(108, 101, 14, '2026-01-20', '10:15:00', 'completed', 'Follow-up', 'Recovering well', '2026-01-15 09:00:00'),
(109, 101, 14, '2026-02-05', '11:00:00', 'completed', 'General checkup', 'BP normal', '2026-01-30 04:15:00'),
(110, 101, 14, '2026-02-20', '14:30:00', 'completed', 'Cough and cold', 'Prescribed cough syrup', '2026-02-15 10:50:00'),
(111, 101, 14, '2026-03-05', '09:45:00', 'completed', 'Seasonal allergies', 'Antihistamines given', '2026-02-28 05:45:00'),
(112, 101, 14, '2026-03-18', '10:30:00', 'confirmed', 'Regular checkup', '', '2026-03-10 08:10:00'),
(113, 17, 3, '2026-03-16', '09:30:00', 'completed', '', NULL, '2026-03-15 00:26:42'),
(114, 8, 3, '2026-03-20', '09:30:00', 'confirmed', 'Cough and runny nose for 3 days', 'Possible upper respiratory infection', '2026-03-15 03:00:00'),
(115, 13, 3, '2026-03-20', '11:00:00', 'confirmed', 'Child has fever of 101°F', 'Check for ear infection', '2026-03-16 03:45:00'),
(116, 15, 3, '2026-03-21', '10:00:00', 'pending', 'Routine checkup and vaccinations', 'Due for 2-year vaccines', '2026-03-17 05:00:00'),
(117, 18, 3, '2026-03-21', '14:30:00', 'confirmed', 'Skin rash on arms and legs', 'Possible allergic reaction', '2026-03-18 06:15:00'),
(118, 23, 3, '2026-03-22', '09:00:00', 'pending', 'Child not eating well, weight loss', 'Nutritional assessment needed', '2026-03-19 07:50:00'),
(119, 26, 3, '2026-03-22', '15:00:00', 'confirmed', 'Frequent headaches', 'Screen for vision problems', '2026-03-20 03:15:00'),
(120, 17, 3, '2024-02-10', '10:30:00', 'completed', 'Persistent cough for 2 weeks, mild fever at night', 'Possible allergic cough, prescribed antihistamines', '2024-02-05 03:45:00'),
(121, 17, 3, '2024-05-15', '14:00:00', 'completed', 'Seasonal allergies - sneezing, itchy eyes, runny nose', 'Allergic rhinitis, prescribed nasal spray', '2024-05-10 06:00:00'),
(122, 17, 3, '2024-08-22', '09:15:00', 'completed', 'Sore throat, difficulty swallowing, fever 101°F', 'Strep throat positive, prescribed antibiotics', '2024-08-18 09:15:00'),
(123, 17, 3, '2024-11-05', '11:45:00', 'completed', 'Headache, fatigue, low energy for 2 weeks', 'Vitamin D deficiency diagnosed', '2024-10-30 04:50:00'),
(124, 17, 3, '2025-01-18', '15:30:00', 'completed', 'Flu symptoms - body aches, high fever, cough', 'Influenza A, prescribed antivirals', '2025-01-12 07:45:00'),
(125, 17, 3, '2025-04-02', '10:00:00', 'completed', 'Follow-up on vitamin levels', 'Vitamin D improving, continue supplements', '2025-03-28 04:00:00'),
(126, 17, 3, '2025-06-20', '13:45:00', 'completed', 'Digestive issues, bloating, irregular bowel movements', 'IBS symptoms, dietary recommendations', '2025-06-15 10:50:00'),
(127, 17, 3, '2025-09-12', '09:30:00', 'completed', 'Annual checkup and blood work', 'All vitals normal, healthy overall', '2025-09-05 03:15:00'),
(128, 17, 3, '2025-12-05', '14:15:00', 'completed', 'Winter allergies, sinus congestion', 'Sinusitis, prescribed decongestants', '2025-11-30 05:40:00'),
(129, 17, 3, '2026-02-28', '11:00:00', 'completed', 'Pre-health journey consultation', 'Discussed fitness goals and health tracking', '2026-02-22 10:00:00'),
(130, 17, 3, '2026-03-20', '10:30:00', 'confirmed', '3-month health progress review', 'Review health tracking data and achievements', '2026-03-15 04:15:00'),
(131, 17, 3, '2026-04-15', '14:30:00', 'pending', 'Follow-up on weight loss progress', 'Scheduled quarterly check-in', '2026-03-14 04:50:00'),
(132, 1, 2, '2026-02-20', '09:00:00', 'completed', 'Regular checkup', NULL, '2026-03-15 02:00:13'),
(133, 2, 3, '2026-02-22', '10:30:00', 'completed', 'Fever and cough', NULL, '2026-03-15 02:00:13'),
(134, 3, 2, '2026-02-25', '14:15:00', 'completed', 'Headache', NULL, '2026-03-15 02:00:13'),
(135, 4, 3, '2026-02-28', '11:00:00', 'confirmed', 'Follow-up', NULL, '2026-03-15 02:00:13'),
(136, 5, 2, '2026-03-02', '15:30:00', 'pending', 'Skin rash', NULL, '2026-03-15 02:00:13'),
(137, 6, 3, '2026-03-05', '09:45:00', 'confirmed', 'Chest pain', NULL, '2026-03-15 02:00:13'),
(138, 7, 2, '2026-03-08', '13:15:00', 'pending', 'Allergy symptoms', NULL, '2026-03-15 02:00:13'),
(139, 8, 3, '2026-03-10', '10:00:00', 'completed', 'Regular checkup', NULL, '2026-03-15 02:00:13'),
(140, 9, 2, '2026-03-12', '16:30:00', 'confirmed', 'Blood pressure check', NULL, '2026-03-15 02:00:13'),
(141, 10, 3, '2026-03-14', '08:30:00', 'pending', 'Vaccination', NULL, '2026-03-15 02:00:13');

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
(13, 'Common Eye Problems', 'Learn about common eye conditions and when to see an ophthalmologist...', 'Understanding eye health issues.', 'eye-health.jpg', 'Ophthalmology', 9, 'published', 134, '2026-03-06 14:59:00', '2026-03-09 14:59:00'),
(14, '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips from our cardiologists...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', 4, 'published', 245, '2026-01-05 03:30:00', '2026-03-14 23:05:45'),
(15, 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases. Our pediatricians explain the schedule...', 'A comprehensive guide to childhood immunization.', 'vaccination.jpg', 'Pediatrics', 3, 'published', 189, '2026-01-10 05:00:00', '2026-03-14 23:05:45'),
(16, 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes. Learn about natural ways to control blood sugar.', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', 2, 'published', 312, '2026-01-15 06:15:00', '2026-03-14 23:05:45'),
(17, 'Skin Care in Summer', 'Protect your skin during hot summer months with these dermatologist-approved tips.', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', 6, 'published', 156, '2026-01-20 08:50:00', '2026-03-14 23:05:45'),
(18, 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis. Our orthopedic specialist shares the best exercises.', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', 5, 'published', 178, '2026-01-25 03:45:00', '2026-03-14 23:05:45'),
(19, 'Warning Signs of Heart Attack', 'Know the warning signs of a heart attack. Early recognition can save lives.', 'Critical signs everyone should know.', 'heart-attack.jpg', 'Cardiology', 4, 'published', 423, '2026-02-01 04:30:00', '2026-03-14 23:05:45'),
(20, 'Fever in Children: When to Worry', 'A parent\'s guide to childhood fevers. Learn when to visit the doctor.', 'Understanding childhood fevers.', 'child-fever.jpg', 'Pediatrics', 3, 'published', 267, '2026-02-05 06:00:00', '2026-03-14 23:05:45'),
(21, 'Healthy Eating on a Budget', 'Eating healthy doesn\'t have to be expensive. Tips for nutritious meals without breaking the bank.', 'Nutritious meals on a budget.', 'healthy-eating.jpg', 'Nutrition', 2, 'published', 198, '2026-02-10 08:15:00', '2026-03-14 23:05:45'),
(22, 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases. Here\'s what every parent should know about the immunization schedule.\n\n## Why Vaccinations Matter\nVaccines protect children from potentially life-threatening diseases like measles, polio, and whooping cough. They work by stimulating the body\'s natural immune system to produce antibodies that fight off infections.\n\n## Recommended Vaccination Schedule\n- **Birth**: BCG, Hepatitis B, OPV\n- **2 months**: DPT, Hib, Hepatitis B, PCV, Rotavirus\n- **4 months**: DPT, Hib, PCV, Rotavirus, OPV\n- **6 months**: DPT, Hepatitis B, PCV, OPV\n- **9 months**: Measles, MMR\n- **12 months**: Hepatitis A\n- **15 months**: MMR, Varicella\n- **18 months**: DPT, OPV\n- **5 years**: DPT, OPV, MMR\n\n## Common Concerns\nMany parents worry about vaccine side effects. Mild reactions like low-grade fever or soreness at injection site are normal and temporary. Serious side effects are extremely rare.\n\n## Herd Immunity\nWhen enough people are vaccinated, it helps protect those who cannot be vaccinated due to medical reasons. This is called herd immunity.\n\nAlways consult with your pediatrician about the best vaccination schedule for your child.', 'A comprehensive guide to childhood immunization schedule and why vaccines matter.', 'vaccination.jpg', 'Pediatrics', 3, 'published', 245, '2026-01-09 23:30:00', '2026-03-15 00:38:22'),
(23, 'Fever in Children: When to Worry', 'Fever is one of the most common reasons parents bring children to the doctor. Here\'s how to know when it\'s serious.\n\n## What is a Fever?\nA fever is a temporary increase in body temperature, often due to an illness. For children, a temperature of 100.4°F (38°C) or higher is considered a fever.\n\n## When to Call the Doctor Immediately\n- Infants under 3 months with rectal temperature of 100.4°F or higher\n- Children 3-6 months with fever above 102°F and acting unusually\n- Fever lasting more than 5 days\n- Fever accompanied by rash, difficulty breathing, severe headache, or stiff neck\n- Child is very irritable, confused, or difficult to wake\n- Signs of dehydration (dry mouth, no tears, no wet diapers for 8 hours)\n\n## Home Care Tips\n- Keep your child comfortable with light clothing\n- Encourage fluids to prevent dehydration\n- Use acetaminophen or ibuprofen as directed (avoid aspirin)\n- Lukewarm sponge baths can help (avoid cold water)\n- Ensure plenty of rest\n\n## What NOT to Do\n- Don\'t bundle your child in heavy blankets\n- Don\'t use ice baths or alcohol rubs\n- Don\'t give aspirin to children\n- Don\'t wake a sleeping child to give fever medicine\n\nRemember, fever is the body\'s natural defense against infection. The height of the fever doesn\'t always indicate the severity of illness – how your child is acting matters more.', 'A parent\'s guide to childhood fevers – when to worry and when to stay calm.', 'child-fever.jpg', 'Pediatrics', 3, 'published', 312, '2026-02-05 00:30:00', '2026-03-15 00:38:22'),
(24, 'Nutrition Tips for Picky Eaters', 'Is your child a picky eater? Here are strategies to ensure they get proper nutrition.\n\n## Understanding Picky Eating\nPicky eating is a normal developmental stage for many toddlers and preschoolers. It often peaks between ages 2-6 and usually resolves on its own.\n\n## Strategies That Work\n**1. Offer Choices**\nGive limited choices: \"Would you like carrots or peas with dinner?\" This gives children a sense of control.\n\n**2. Be a Role Model**\nEat a variety of healthy foods yourself. Children learn by watching.\n\n**3. Make Food Fun**\nUse cookie cutters to create fun shapes. Arrange food into smiley faces on the plate.\n\n**4. Involve Children**\nLet them help with grocery shopping and meal preparation. They\'re more likely to eat what they helped make.\n\n**5. One-Bite Rule**\nEncourage one bite of new foods, but don\'t force more. It can take 10-15 exposures before a child accepts a new food.\n\n**6. Stick to a Schedule**\nOffer meals and snacks at consistent times. Avoid grazing throughout the day.\n\n## What to Avoid\n- Don\'t become a short-order cook making separate meals\n- Avoid using dessert as a reward\n- Don\'t force, bribe, or punish around food\n\n## Nutrient-Rich Foods Picky Eaters Often Accept\n- Smoothies with hidden spinach or avocado\n- Yogurt with fruit\n- Whole grain pancakes with mashed bananas\n- Cheese and whole grain crackers\n- Veggie-packed pasta sauce\n- Fruit kabobs\n\nWhen to Seek Help: If your child is losing weight, falling off growth curves, or has extreme anxiety around foods, consult your pediatrician.', 'Practical strategies for parents dealing with picky eaters and ensuring proper nutrition.', 'child-nutrition.jpg', 'Pediatrics', 3, 'published', 189, '2026-02-15 03:00:00', '2026-03-15 00:38:22'),
(25, 'Common Childhood Illnesses: A Parent\'s Guide', 'Learn to recognize and manage common childhood illnesses.\n\n## 1. Common Cold\n**Symptoms**: Runny nose, congestion, mild cough, low-grade fever\n**Treatment**: Rest, fluids, saline drops, humidifier\n**When to call doctor**: Fever over 102°F, difficulty breathing, symptoms lasting >10 days\n\n## 2. Hand, Foot, and Mouth Disease\n**Symptoms**: Fever, sore throat, painful mouth sores, rash on hands/feet\n**Treatment**: Pain relief, cold foods, hydration\n**Contagious period**: Most contagious first week\n\n## 3. Ear Infections\n**Symptoms**: Ear pain, fussiness, trouble sleeping, fever\n**Treatment**: Often resolves on its own; antibiotics for severe cases\n**Prevention**: Avoid smoke exposure, breastfeeding, upright feeding\n\n## 4. Strep Throat\n**Symptoms**: Severe sore throat, fever, swollen lymph nodes, no cough\n**Treatment**: Antibiotics required\n**Contagious until**: 24 hours after starting antibiotics\n\n## 5. Respiratory Syncytial Virus (RSV)\n**Symptoms**: Runny nose, cough, wheezing, difficulty breathing\n**Risk groups**: Infants under 6 months, premature babies\n**Treatment**: Supportive care, sometimes hospitalization\n\n## 6. Gastroenteritis (Stomach Flu)\n**Symptoms**: Vomiting, diarrhea, fever, abdominal pain\n**Treatment**: Oral rehydration solution, BRAT diet (bananas, rice, applesauce, toast)\n**Warning signs**: Signs of dehydration\n\n## Prevention Tips\n- Frequent handwashing\n- Cover coughs and sneezes\n- Keep sick children home\n- Stay up-to-date on vaccines\n- Disinfect frequently touched surfaces\n\nRemember, most childhood illnesses resolve on their own with supportive care. Trust your instincts – you know your child best.', 'A comprehensive guide to recognizing and managing common childhood illnesses.', 'child-illness.jpg', 'Pediatrics', 3, 'published', 267, '2026-02-22 01:45:00', '2026-03-15 00:38:22'),
(26, 'Sleep Training: Helping Your Child Sleep Well', 'Good sleep is essential for children\'s development. Here\'s how to establish healthy sleep habits.\n\n## Age-Appropriate Sleep Needs\n- **Newborns (0-3 months)**: 14-17 hours\n- **Infants (4-11 months)**: 12-15 hours\n- **Toddlers (1-2 years)**: 11-14 hours\n- **Preschoolers (3-5 years)**: 10-13 hours\n- **School-age (6-13 years)**: 9-11 hours\n\n## Creating a Sleep-Friendly Environment\n- Dark, quiet, and cool room\n- White noise machine for sound masking\n- Consistent bedtime routine (bath, story, cuddles)\n- Comfortable sleepwear and bedding\n- Remove screens from bedroom\n\n## Common Sleep Challenges\n**Night Wakings**\n- Brief awakenings are normal between sleep cycles\n- Teach self-soothing by putting baby down drowsy but awake\n\n**Bedtime Resistance**\n- Set firm, consistent boundaries\n- Use a visual chart for routine\n- Offer limited choices (\"Pajamas first or teeth first?\")\n\n**Night Terrors vs. Nightmares**\nNight terrors occur in deep sleep; child won\'t remember. Nightmares happen in REM sleep; child may need comfort.\n\n## Sleep Training Methods\n**1. Ferber Method** – Graduated extinction with timed check-ins\n**2. Chair Method** – Gradually move chair farther from crib\n**3. Pick-Up/Put-Down** – Comfort but don\'t let fall asleep in arms\n**4. Bedtime Fading** – Temporarily delay bedtime to build sleep pressure\n\n## Signs of Sleep Problems\n- Snoring or breathing issues\n- Excessive daytime sleepiness\n- Behavioral problems\n- Difficulty concentrating\n\nChoose a method that fits your parenting style and your child\'s temperament. Consistency is key!', 'Expert advice on establishing healthy sleep habits and addressing common sleep challenges in children.', 'child-sleep.jpg', 'Pediatrics', 3, 'published', 156, '2026-03-01 04:15:00', '2026-03-15 00:38:22');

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
(8, 'Thilak Weerasinghe', 'thilak.w@gmail.com', '0727890123', 'Insurance Question', 'Do you accept XYZ Insurance?', 1, 0, '2026-03-08 14:59:23'),
(10, 'Kamal Perera', 'kamal.p@gmail.com', '0771234567', 'Appointment Query', 'I would like to know how to book an appointment online. Please advise.', 1, 1, '2026-02-01 03:45:00'),
(11, 'Nimali Fernando', 'nimali.f@yahoo.com', '0722345678', 'Medical Records', 'How can I access my medical records online?', 1, 1, '2026-02-03 05:00:00'),
(12, 'Sunil Silva', 'sunil.s@gmail.com', '0773456789', 'Doctor Availability', 'Is Dr. Kumara available on Saturdays?', 1, 0, '2026-02-05 06:15:00'),
(13, 'Malani Dissanayake', 'malani.d@hotmail.com', '0764567890', 'Feedback', 'Excellent service at your hospital. The staff was very helpful.', 0, 0, '2026-02-07 08:50:00'),
(14, 'Priyantha Wijesinghe', 'priyantha.w@gmail.com', '0705678901', 'Emergency', 'I need to know your emergency contact number.', 1, 1, '2026-02-09 10:00:00'),
(15, 'Chamari Athukorala', 'chamari.a@gmail.com', '0719876543', 'Appointment Cancellation', 'I need to cancel my appointment for tomorrow.', 0, 0, '2026-02-11 03:15:00'),
(16, 'Thusitha Rajapaksha', 'thusitha.r@gmail.com', '0728765432', 'Prescription Refill', 'How can I get a prescription refill?', 1, 0, '2026-02-13 07:45:00'),
(17, 'Deepani Silva', 'deepani.s@gmail.com', '0776543210', 'General Inquiry', 'What documents do I need to bring for first visit?', 1, 1, '2026-02-15 04:00:00'),
(18, 'Nuwan Perera', 'nuwan.p@gmail.com', '0765432109', 'Feedback', 'The new online system is very easy to use. Great job!', 0, 0, '2026-02-17 05:50:00'),
(19, 'Kavinda Fernando', 'kavinda.f@gmail.com', '0701239876', 'Technical Support', 'I cannot log in to my patient account.', 0, 0, '2026-02-19 09:15:00');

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
(2, 3, 'Pediatrician', 'MBBS, DCH, MD (Pediatrics)', 12, 2, 2500.00, 'Mon,Tue,Wed,Thu,Fri,Sat,Sun', '09:00:00', '17:00:00', 'Dr. Nimali Perera is a compassionate pediatrician with over 12 years of experience in child healthcare. She specializes in developmental pediatrics, childhood nutrition, and respiratory illnesses in children. She is known for her gentle approach with children and clear communication with parents.'),
(3, 4, 'Cardiologist', 'MBBS, MD, DM (Cardiology)', 18, 3, 0.00, 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Dr. Priyantha Fernando is a senior cardiologist specializing in heart disease prevention and treatment.'),
(4, 5, 'Orthopedic Surgeon', 'MBBS, MS (Ortho)', 10, 4, 0.00, 'Mon,Tue,Thu,Fri', '08:00:00', '15:00:00', 'Dr. Malini Bandara specializes in bone and joint surgeries with advanced training in sports injuries.'),
(5, 6, 'Dermatologist', 'MBBS, DVD', 8, 5, 0.00, 'Wed,Thu,Fri,Sat', '09:00:00', '13:00:00', 'Dr. Sunil Jayawardena treats various skin conditions with modern dermatological techniques.'),
(6, 14, NULL, NULL, 0, NULL, 0.00, 'Mon,Tue,Wed,Thu,Fri,Sat,Sun', '09:00:00', '17:00:00', NULL),
(37, 7, 'Gynecologist', 'MBBS, MD', 14, 6, 0.00, 'Mon,Tue,Wed,Thu', '09:00:00', '16:00:00', 'Specializes in high-risk pregnancies and women\'s health.'),
(38, 8, 'Neurologist', 'MBBS, MD, DM', 16, 7, 0.00, 'Tue,Thu,Sat', '10:00:00', '15:00:00', 'Treats stroke, epilepsy, and movement disorders.'),
(39, 9, 'Ophthalmologist', 'MBBS, MS', 11, 8, 0.00, 'Mon,Wed,Fri', '09:00:00', '16:00:00', 'Performs cataract surgeries and treats glaucoma.'),
(40, 10, 'ENT Specialist', 'MBBS, DLO', 9, 9, 0.00, 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Treats ear infections, sinusitis, and performs tonsillectomies.'),
(41, 11, 'Dentist', 'BDS, MS', 13, 10, 0.00, 'Mon,Tue,Wed,Thu,Fri', '09:00:00', '17:00:00', 'Specializes in root canals and dental implants.'),
(52, 112, 'Cardiologist', 'MBBS, MD, DM (Cardiology)', 15, 3, 3000.00, 'Monday,Tuesday,Thursday,Friday', '09:00:00', '16:00:00', 'Dr. Anura Weerasinghe is a senior cardiologist specializing in interventional cardiology and heart failure management. He has performed over 500 successful cardiac procedures.'),
(53, 113, 'Neurologist', 'MBBS, MD, DM (Neurology)', 12, 7, 2800.00, 'Tuesday,Wednesday,Friday,Saturday', '10:00:00', '17:00:00', 'Dr. Kamini Gunaratne specializes in stroke management, epilepsy, and movement disorders. She is known for her compassionate approach to patient care.'),
(54, 114, 'Ophthalmologist', 'MBBS, MS (Ophthalmology)', 10, 8, 2200.00, 'Monday,Wednesday,Thursday,Friday', '08:30:00', '15:30:00', 'Dr. Priya Jayasuriya performs cataract surgeries and treats glaucoma, diabetic retinopathy, and other eye conditions with modern techniques.'),
(55, 115, 'ENT Specialist', 'MBBS, DLO, MS (ENT)', 14, 9, 2000.00, 'Monday,Tuesday,Thursday,Saturday', '09:00:00', '16:30:00', 'Dr. Thusitha Ekanayake specializes in sinus surgery, hearing disorders, and pediatric ENT conditions.');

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
(22, 'What are your emergency services?', 'We have a 24/7 emergency department. For life-threatening emergencies, please call 1990.', 'Emergency', 1, '2026-03-09 14:59:10'),
(23, 'When should my child first see a dentist?', 'Children should see a dentist by their first birthday or within 6 months of their first tooth erupting. Early visits help establish good habits and prevent problems.', 'Pediatrics', 5, '2026-03-15 00:38:22'),
(24, 'How can I tell if my child has an ear infection?', 'Signs include tugging at ears, fussiness, trouble sleeping, fever, and fluid draining from ears. Infants may be irritable and cry more than usual.', 'Pediatrics', 6, '2026-03-15 00:38:22'),
(25, 'Is it normal for my toddler to have tantrums?', 'Yes, tantrums are normal between ages 1-3. They occur because toddlers have big emotions but limited communication skills. Stay calm, acknowledge feelings, and set consistent limits.', 'Pediatrics', 7, '2026-03-15 00:38:22'),
(26, 'When do babies start teething?', 'Most babies start teething around 6 months, but it can occur anytime between 3-12 months. Signs include drooling, irritability, and wanting to chew on things.', 'Pediatrics', 8, '2026-03-15 00:38:22'),
(27, 'How much screen time is okay for my child?', 'For children under 18 months, avoid screens except video chatting. For 18-24 months, limited high-quality programming with parent. For 2-5 years, limit to 1 hour per day of quality programming.', 'Pediatrics', 9, '2026-03-15 00:38:22'),
(28, 'What should I do if my child has a allergic reaction?', 'For mild reactions (hives, itching), give antihistamines and monitor. For severe reactions (difficulty breathing, swelling of face/lips, vomiting), use epinephrine if available and call emergency services immediately.', 'Pediatrics', 10, '2026-03-15 00:38:22');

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
(25, 21, 11, NULL, 4, 'Painless dental procedure. Very satisfied.', '2026-03-09 14:57:14'),
(27, 101, 2, NULL, 5, 'Dr. Kumara Silva was very thorough and explained everything clearly.', '2025-12-10 07:00:00'),
(28, 101, 3, NULL, 5, 'Dr. Perera is wonderful with children. My daughter loves visiting her.', '2025-12-20 06:15:00'),
(29, 101, 4, NULL, 4, 'Good experience overall. Dr. Fernando explained everything well.', '2026-01-05 10:50:00'),
(30, 101, 2, NULL, 5, 'Very professional and caring. Treatment worked well.', '2026-01-15 07:45:00'),
(31, 101, 5, NULL, 4, 'Helpful consultation, knee pain improved.', '2026-01-25 11:30:00'),
(42, 17, 6, 45, 5, 'Dr. Jayawardena was very thorough and explained everything clearly. Great experience!', '2026-03-15 00:18:25'),
(43, 17, 7, 39, 5, 'Dr. Ratnayake is very caring and professional. Highly recommended.', '2026-03-15 00:18:25'),
(44, 17, 4, 14, 4, 'Dr. Fernando was helpful and provided good advice for my health goals.', '2026-03-15 00:18:25'),
(45, 8, 3, NULL, 5, 'Dr. Perera is wonderful with children! My daughter loves visiting her. She explains everything clearly and puts us at ease.', '2026-02-15 05:00:00'),
(46, 13, 3, NULL, 5, 'Very patient and kind doctor. She took time to answer all my questions about my child\'s ear infection.', '2026-02-25 09:15:00'),
(47, 15, 3, NULL, 5, 'Excellent pediatrician! She made the vaccination process so much less stressful for my toddler.', '2026-03-01 03:50:00'),
(48, 18, 3, NULL, 4, 'Good experience overall. The rash is clearing up nicely. Would recommend.', '2026-03-12 11:00:00'),
(49, 23, 3, NULL, 5, 'Dr. Perera is amazing! She created an asthma action plan that really works for my child.', '2026-03-22 05:45:00');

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
(20, 'X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment', '2026-03-09 14:58:45'),
(21, 'Pediatric Department', 'Child-friendly waiting area in the pediatric department', 'pediatric-waiting.jpg', 'department', '2026-03-15 00:38:22'),
(22, 'Dr. Perera with Patient', 'Dr. Nimali Perera examining a young patient', 'dr-perera-patient.jpg', 'staff', '2026-03-15 00:38:22'),
(23, 'Children\'s Play Area', 'Safe play area for children in the pediatric ward', 'children-play.jpg', 'facility', '2026-03-15 00:38:22'),
(24, 'Vaccination Room', 'Comfortable vaccination room designed to reduce anxiety', 'vaccination-room.jpg', 'department', '2026-03-15 00:38:22'),
(25, 'Pediatric Ward', 'Bright and cheerful pediatric ward', 'pediatric-ward.jpg', 'facility', '2026-03-15 00:38:22');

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
(7, 18, NULL, 'trend', 'Your headache frequency has decreased.', 'info', 1, 0, '2026-03-05 14:58:31'),
(9, 17, NULL, 'weight_loss', 'Great progress! You\'ve lost 3.3 kg since starting!', 'info', 0, 0, '2026-03-15 00:18:25'),
(10, 17, NULL, 'trend', 'Your step count has increased by 500% since January!', 'info', 0, 0, '2026-03-15 00:18:25'),
(11, 17, NULL, 'trend', 'You\'ve achieved 25,000 steps - new personal record!', 'info', 1, 0, '2026-03-15 00:18:25'),
(12, 17, NULL, 'hr_low', 'Your resting heart rate has improved from 72 to 65 bpm', 'info', 0, 0, '2026-03-15 00:18:25'),
(13, 13, 3, 'medication_missed', 'Patient missed evening medication for asthma', 'warning', 0, 0, '2026-03-15 00:38:22'),
(14, 8, 3, 'trend', 'Patient showing improvement in respiratory symptoms', 'info', 1, 0, '2026-03-15 00:38:22'),
(15, 15, 3, 'bp_low', 'Blood pressure slightly low in recent reading', 'info', 0, 0, '2026-03-15 00:38:22'),
(16, 18, 3, 'trend', 'Skin condition improving with treatment', 'info', 1, 0, '2026-03-15 00:38:22');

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
(15, 24, 'sleep', 'Sleep 8 hours daily', 8.00, 7.00, 'hours', '2026-03-01', '2026-04-01', NULL, 'active', NULL, '2026-03-09 14:57:41', '2026-03-09 14:57:41'),
(16, 101, 'weight', 'Reach healthy weight', 65.00, 72.50, 'kg', '2026-01-01', '2026-04-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(17, 101, 'bp', 'Lower blood pressure', 120.00, 125.00, 'mmHg', '2026-01-01', '2026-03-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(18, 101, 'exercise', 'Exercise daily', 60.00, 30.00, 'minutes', '2026-01-01', '2026-03-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(19, 101, '', '10,000 steps daily', 10000.00, 5000.00, 'steps', '2026-01-01', '2026-03-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(20, 101, 'water', 'Drink more water', 2500.00, 1800.00, 'ml', '2026-01-01', '2026-03-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(21, 101, 'sleep', 'Better sleep', 8.00, 7.00, 'hours', '2026-01-01', '2026-03-01', NULL, 'active', NULL, '2026-03-14 23:01:29', '2026-03-14 23:01:29'),
(22, 17, 'weight', 'Reach ideal weight', 55.00, 61.70, 'kg', '2026-01-08', '2026-06-08', NULL, 'active', 'Want to lose 10kg gradually', '2026-03-15 00:18:25', '2026-03-15 00:18:25'),
(23, 17, 'exercise', 'Daily morning walk', 30.00, 35.00, 'minutes', '2026-01-08', '2026-04-08', NULL, 'active', 'Walk 30 minutes daily', '2026-03-15 00:18:25', '2026-03-15 00:18:25'),
(24, 17, 'water', 'Increase water intake', 2500.00, 2800.00, 'ml', '2026-01-08', '2026-04-08', NULL, 'active', 'Drink at least 2.5L water daily', '2026-03-15 00:18:25', '2026-03-15 00:18:25'),
(25, 17, 'sleep', 'Improve sleep quality', 8.00, 9.50, 'hours', '2026-01-08', '2026-04-08', NULL, 'active', 'Sleep 8 hours regularly', '2026-03-15 00:18:25', '2026-03-15 00:18:25'),
(26, 17, 'custom', 'Reduce screen time', 2.00, 4.00, 'hours', '2026-01-08', '2026-03-08', NULL, 'achieved', 'Reduce phone usage before bed', '2026-03-15 00:18:25', '2026-03-15 00:18:25');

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
(5, 11, 6, '2026-02-28', 'Eczema', 'Topical cream and antihistamines', 'Avoid triggers', '2026-03-28', NULL, '2026-03-02 14:14:49'),
(6, 101, 2, '2025-12-10', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Patient advised to rest and drink fluids', '2025-12-17', NULL, '2025-12-10 06:15:00'),
(7, 101, 3, '2025-12-20', 'Upper Respiratory Infection', 'Antibiotics and cough syrup for 5 days', 'Improvement noticed', '2025-12-27', NULL, '2025-12-20 04:45:00'),
(8, 101, 4, '2026-01-05', 'Mild Hypertension', 'Amlodipine 5mg daily', 'BP slightly elevated, monitor regularly', '2026-02-05', NULL, '2026-01-05 10:00:00'),
(9, 101, 2, '2026-01-15', 'Seasonal Allergies', 'Antihistamines as needed', 'Patient recovering well', NULL, NULL, '2026-01-15 06:30:00'),
(10, 101, 5, '2026-01-25', 'Mild Osteoarthritis', 'Painkillers and physiotherapy recommended', 'Knee pain improving', '2026-02-25', NULL, '2026-01-25 10:50:00'),
(21, 101, 14, '2026-01-05', 'Viral Fever', 'Paracetamol 500mg', 'Rest and fluids', '2026-01-12', NULL, '2026-01-05 05:00:00'),
(22, 101, 14, '2026-01-20', 'Seasonal Allergies', 'Antihistamines', 'Avoid triggers', '2026-02-20', NULL, '2026-01-20 05:45:00'),
(23, 101, 14, '2026-02-05', 'Upper Respiratory Infection', 'Antibiotics', 'Complete course', '2026-02-12', NULL, '2026-02-05 06:30:00'),
(24, 101, 14, '2026-02-20', 'Common Cold', 'Cough syrup', 'Rest', NULL, NULL, '2026-02-20 10:00:00'),
(25, 101, 14, '2026-03-05', 'Seasonal Allergies', 'Antihistamines', 'Improving', NULL, NULL, '2026-03-05 05:15:00'),
(26, 17, 3, '2024-01-15', 'Seasonal Allergies', 'Prescribed Cetirizine 10mg daily for 7 days', 'Patient reported sneezing and itchy eyes', NULL, NULL, '2024-01-15 04:00:00'),
(27, 17, 2, '2024-03-22', 'Common Cold', 'Rest, fluids, and Paracetamol 500mg as needed', 'Recovered within 5 days', NULL, NULL, '2024-03-22 04:45:00'),
(28, 17, 6, '2024-05-10', 'Mild Acne', 'Prescribed Benzoyl Peroxide cream 5% for topical application', 'Advise to use sunscreen', '2024-06-10', NULL, '2024-05-10 06:15:00'),
(29, 17, 2, '2024-08-05', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Temperature was 101°F, advised complete rest', '2024-08-12', NULL, '2024-08-05 09:00:00'),
(30, 17, 3, '2024-09-18', 'Allergic Rhinitis', 'Prescribed Loratadine 10mg daily and nasal spray', 'Triggered by dust', '2024-10-18', NULL, '2024-09-18 03:30:00'),
(31, 17, 5, '2024-11-30', 'Knee Pain', 'Recommended rest, ice packs, and Physiotherapy', 'Mild sprain from exercise', '2024-12-30', NULL, '2024-11-30 10:15:00'),
(32, 17, 2, '2025-01-20', 'Seasonal Flu', 'Oseltamivir and Paracetamol prescribed', 'Tested positive for Influenza A', '2025-01-27', NULL, '2025-01-20 05:00:00'),
(33, 17, 3, '2025-02-14', 'Sinusitis', 'Amoxicillin 500mg three times daily for 7 days', 'Prescribed decongestants as well', '2025-02-28', NULL, '2025-02-14 05:45:00'),
(34, 17, 6, '2025-03-05', 'Contact Dermatitis', 'Hydrocortisone cream 1% and oral antihistamines', 'Reaction to new skincare product', '2025-04-05', NULL, '2025-03-05 08:30:00'),
(35, 17, 4, '2025-04-12', 'Iron Deficiency Anemia', 'Ferrous Sulfate 325mg daily for 3 months', 'Hb was 10.2 g/dL, recommend iron-rich diet', '2025-07-12', NULL, '2025-04-12 04:15:00'),
(36, 17, 2, '2025-06-08', 'Tonsillitis', 'Amoxicillin 500mg three times daily for 10 days', 'Difficulty swallowing, fever', '2025-06-22', NULL, '2025-06-08 08:00:00'),
(37, 17, 3, '2025-07-19', 'Migraine', 'Sumatriptan 50mg as needed, preventive measures', 'Triggers: stress, lack of sleep', '2025-08-19', NULL, '2025-07-19 04:30:00'),
(38, 17, 5, '2025-08-25', 'Back Pain', 'Muscle relaxants and physiotherapy recommended', 'Poor posture from studying', '2025-09-25', NULL, '2025-08-25 10:45:00'),
(39, 17, 2, '2025-09-30', 'Gastroenteritis', 'ORS, probiotics, and dietary changes', 'Food poisoning suspected', NULL, NULL, '2025-09-30 06:00:00'),
(40, 17, 4, '2025-10-15', 'Vitamin D Deficiency', 'Vitamin D3 2000 IU daily for 3 months', 'Levels low, advise sun exposure', '2026-01-15', NULL, '2025-10-15 09:15:00'),
(41, 17, 6, '2025-11-22', 'Dry Skin', 'Moisturizing lotion and gentle cleansers', 'Winter-related dryness', NULL, NULL, '2025-11-22 03:45:00'),
(42, 17, 3, '2025-12-05', 'Upper Respiratory Infection', 'Cough suppressant and steam inhalation', 'Persistent cough for 1 week', '2025-12-19', NULL, '2025-12-05 10:00:00'),
(43, 17, 2, '2026-01-08', 'General Health Checkup', 'All vitals normal, recommended continue healthy lifestyle', 'First health tracking started', '2026-04-08', NULL, '2026-01-08 04:30:00'),
(44, 17, 6, '2026-01-15', 'Skin Consultation', 'Skin healthy, continue current routine', 'No concerns', NULL, NULL, '2026-01-15 06:00:00'),
(45, 17, 5, '2026-02-10', 'Sports Injury Prevention', 'Guidance on proper exercise form and stretching', 'For running routine', NULL, NULL, '2026-02-10 08:45:00'),
(46, 17, 4, '2026-02-22', 'Nutrition Counseling', 'Diet plan for weight management and energy', 'High protein, balanced diet', '2026-05-22', NULL, '2026-02-22 04:15:00'),
(47, 17, 7, '2026-03-11', 'Women\'s Health Checkup', 'All normal, recommended annual checkup', NULL, '2027-03-11', NULL, '2026-03-11 10:00:00'),
(48, 17, 6, '2026-03-14', 'Dermatology Follow-up', 'Skin improved, continue healthy routine', NULL, NULL, NULL, '2026-03-14 04:50:00'),
(49, 8, 3, '2026-02-10', 'Upper Respiratory Infection', 'Amoxicillin 250mg three times daily for 7 days, cough syrup', 'Mild fever, improving with treatment', '2026-02-24', NULL, '2026-03-15 00:38:22'),
(50, 13, 3, '2026-02-18', 'Acute Otitis Media (Ear Infection)', 'Amoxicillin 250mg three times daily for 10 days, pain relief', 'Left ear infected, moderate pain', '2026-03-04', NULL, '2026-03-15 00:38:22'),
(51, 15, 3, '2026-02-22', 'Routine Checkup', 'Vaccinations administered (DPT, MMR)', 'Growth and development normal for age', '2026-08-22', NULL, '2026-03-15 00:38:22'),
(52, 18, 3, '2026-03-02', 'Allergic Dermatitis', 'Hydrocortisone cream 1%, antihistamines', 'Reaction to new laundry detergent', '2026-03-16', NULL, '2026-03-15 00:38:22'),
(53, 23, 3, '2026-02-05', 'Failure to Thrive', 'Nutrition counseling, appetite stimulant', 'Weight below 5th percentile', '2026-03-05', NULL, '2026-03-15 00:38:22'),
(54, 8, 3, '2026-01-15', 'Viral Gastroenteritis', 'ORS, probiotics, BRAT diet', 'Vomiting and diarrhea for 2 days', NULL, NULL, '2026-03-15 00:38:22'),
(55, 13, 3, '2026-01-22', 'Bronchiolitis', 'Nebulization, monitoring', 'Wheezing, RSV positive', '2026-01-29', NULL, '2026-03-15 00:38:22'),
(56, 15, 3, '2026-02-28', 'Conjunctivitis', 'Antibiotic eye drops', 'Pink eye, both eyes', NULL, NULL, '2026-03-15 00:38:22'),
(57, 18, 3, '2026-03-10', 'Constipation', 'Lactulose, dietary changes', 'Increase fiber and water', '2026-03-24', NULL, '2026-03-15 00:38:22'),
(58, 23, 3, '2026-03-18', 'Asthma', 'Inhaler with spacer, action plan', 'Mild persistent asthma', '2026-04-18', NULL, '2026-03-15 00:38:22'),
(59, 17, 3, '2026-03-15', 'aaa', 'aaa', 'aaa', '2026-03-25', NULL, '2026-03-15 00:40:08'),
(60, 12, 3, '2026-03-15', 'aaa', 'aaa', 'aa', '2026-03-26', NULL, '2026-03-15 00:40:45');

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
(18, 20, 8, 'Amoxicillin', '500mg', '20:00:00', 1, '20:05:00', NULL, '2026-03-06', '2026-03-09 14:58:19'),
(19, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:05:00', NULL, '2026-03-15', '2026-03-14 23:01:48'),
(20, 101, 4, 'Cetrizine', '10mg', '21:00:00', 0, NULL, NULL, '2026-03-15', '2026-03-14 23:01:48'),
(21, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:10:00', NULL, '2026-03-14', '2026-03-14 23:01:48'),
(22, 101, 4, 'Cetrizine', '10mg', '21:00:00', 1, '21:15:00', NULL, '2026-03-14', '2026-03-14 23:01:48'),
(23, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:00:00', NULL, '2026-03-13', '2026-03-14 23:01:48'),
(24, 101, 4, 'Cetrizine', '10mg', '21:00:00', 1, '21:30:00', NULL, '2026-03-13', '2026-03-14 23:01:48'),
(25, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:15:00', NULL, '2026-03-12', '2026-03-14 23:01:48'),
(26, 101, 4, 'Cetrizine', '10mg', '21:00:00', 0, NULL, NULL, '2026-03-12', '2026-03-14 23:01:48'),
(27, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:05:00', NULL, '2026-03-11', '2026-03-14 23:01:48'),
(28, 101, 4, 'Cetrizine', '10mg', '21:00:00', 1, '21:10:00', NULL, '2026-03-11', '2026-03-14 23:01:48'),
(29, 101, 3, 'Amlodipine', '5mg', '08:00:00', 1, '08:20:00', NULL, '2026-03-10', '2026-03-14 23:01:48'),
(30, 101, 4, 'Cetrizine', '10mg', '21:00:00', 1, '21:05:00', NULL, '2026-03-10', '2026-03-14 23:01:48'),
(31, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-01', '2026-03-15 00:18:25'),
(32, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:05:00', NULL, '2026-03-02', '2026-03-15 00:18:25'),
(33, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:20:00', NULL, '2026-03-03', '2026-03-15 00:18:25'),
(34, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-04', '2026-03-15 00:18:25'),
(35, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:00:00', NULL, '2026-03-05', '2026-03-15 00:18:25'),
(36, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:25:00', NULL, '2026-03-06', '2026-03-15 00:18:25'),
(37, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-07', '2026-03-15 00:18:25'),
(38, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:30:00', NULL, '2026-03-08', '2026-03-15 00:18:25'),
(39, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:20:00', NULL, '2026-03-09', '2026-03-15 00:18:25'),
(40, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-10', '2026-03-15 00:18:25'),
(41, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:05:00', NULL, '2026-03-11', '2026-03-15 00:18:25'),
(42, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-12', '2026-03-15 00:18:25'),
(43, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:25:00', NULL, '2026-03-13', '2026-03-15 00:18:25'),
(44, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:20:00', NULL, '2026-03-14', '2026-03-15 00:18:25'),
(45, 17, NULL, 'Vitamin D', '1000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-15', '2026-03-15 00:18:25'),
(46, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:05:00', NULL, '2026-03-01', '2026-03-15 00:29:51'),
(47, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-02', '2026-03-15 00:29:51'),
(48, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:00:00', NULL, '2026-03-03', '2026-03-15 00:29:51'),
(49, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-04', '2026-03-15 00:29:51'),
(50, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:20:00', NULL, '2026-03-05', '2026-03-15 00:29:51'),
(51, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:05:00', NULL, '2026-03-06', '2026-03-15 00:29:51'),
(52, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:30:00', NULL, '2026-03-07', '2026-03-15 00:29:51'),
(53, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-08', '2026-03-15 00:29:51'),
(54, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-09', '2026-03-15 00:29:51'),
(55, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:25:00', NULL, '2026-03-10', '2026-03-15 00:29:51'),
(56, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:05:00', NULL, '2026-03-11', '2026-03-15 00:29:51'),
(57, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:20:00', NULL, '2026-03-12', '2026-03-15 00:29:51'),
(58, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:15:00', NULL, '2026-03-13', '2026-03-15 00:29:51'),
(59, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:10:00', NULL, '2026-03-14', '2026-03-15 00:29:51'),
(60, 17, 52, 'Vitamin D3', '2000 IU', '08:00:00', 1, '08:00:00', NULL, '2026-03-15', '2026-03-15 00:29:51'),
(61, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:35:00', NULL, '2026-03-01', '2026-03-15 00:29:51'),
(62, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:40:00', NULL, '2026-03-02', '2026-03-15 00:29:51'),
(63, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:30:00', NULL, '2026-03-03', '2026-03-15 00:29:51'),
(64, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:45:00', NULL, '2026-03-04', '2026-03-15 00:29:51'),
(65, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:50:00', NULL, '2026-03-05', '2026-03-15 00:29:51'),
(66, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:35:00', NULL, '2026-03-06', '2026-03-15 00:29:51'),
(67, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '08:00:00', NULL, '2026-03-07', '2026-03-15 00:29:51'),
(68, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:45:00', NULL, '2026-03-08', '2026-03-15 00:29:51'),
(69, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:40:00', NULL, '2026-03-09', '2026-03-15 00:29:51'),
(70, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:55:00', NULL, '2026-03-10', '2026-03-15 00:29:51'),
(71, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:35:00', NULL, '2026-03-11', '2026-03-15 00:29:51'),
(72, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:50:00', NULL, '2026-03-12', '2026-03-15 00:29:51'),
(73, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:45:00', NULL, '2026-03-13', '2026-03-15 00:29:51'),
(74, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:40:00', NULL, '2026-03-14', '2026-03-15 00:29:51'),
(75, 17, 53, 'Multivitamin', '1 tablet', '07:30:00', 1, '07:30:00', NULL, '2026-03-15', '2026-03-15 00:29:51'),
(76, 17, 54, 'Calcium Carbonate', '600mg', '20:00:00', 1, '20:05:00', NULL, '2026-03-11', '2026-03-15 00:29:51'),
(77, 17, 54, 'Calcium Carbonate', '600mg', '20:00:00', 1, '20:10:00', NULL, '2026-03-12', '2026-03-15 00:29:51'),
(78, 17, 54, 'Calcium Carbonate', '600mg', '20:00:00', 1, '20:00:00', NULL, '2026-03-13', '2026-03-15 00:29:51'),
(79, 17, 54, 'Calcium Carbonate', '600mg', '20:00:00', 1, '20:15:00', NULL, '2026-03-14', '2026-03-15 00:29:51'),
(80, 17, 54, 'Calcium Carbonate', '600mg', '20:00:00', 1, '20:05:00', NULL, '2026-03-15', '2026-03-15 00:29:51');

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
(61, 7, 'New Appointment', 'You have a new appointment with patient Priyantha Wijesinghe.', 'appointment', 0, '2026-03-09 14:56:55'),
(63, 6, 'New Appointment Request', 'A new appointment has been requested for 13 Mar 2026 at 09:00 AM', 'appointment', 0, '2026-03-11 15:22:18'),
(64, 7, 'Appointment Rescheduled', 'Appointment has been rescheduled to 14 Mar 2026 at 09:00 AM', 'appointment', 0, '2026-03-11 15:24:22'),
(65, 7, 'Appointment Confirmed', 'Your appointment with Dr. Kumara Silva on 2026-03-01 at 09:00 AM has been confirmed.', 'appointment', 1, '2026-02-20 05:00:00'),
(66, 8, 'Appointment Confirmed', 'Your appointment with Dr. Nimali Perera on 2026-03-03 at 10:30 AM has been confirmed.', 'appointment', 0, '2026-02-22 09:30:00'),
(67, 9, 'Appointment Pending', 'Your appointment request for 2026-03-05 is pending confirmation.', 'appointment', 0, '2026-02-24 04:45:00'),
(68, 2, 'New Appointment', 'You have a new appointment request from Saman Perera on 2026-03-01.', 'appointment', 1, '2026-02-20 04:15:00'),
(69, 3, 'New Appointment', 'You have a new appointment request from Nimali Fernando on 2026-03-03.', 'appointment', 0, '2026-02-22 09:00:00'),
(70, 4, 'New Appointment', 'You have a new appointment request from Kamal Silva on 2026-03-05.', 'appointment', 0, '2026-02-24 03:50:00'),
(71, 7, 'Medical Record Added', 'Dr. Kumara Silva added a new medical record for you.', '', 1, '2026-01-10 06:30:00'),
(72, 8, 'Prescription Added', 'Dr. Nimali Perera issued a new prescription for you.', '', 0, '2026-01-11 07:45:00'),
(73, 1, 'System Backup', 'Daily system backup completed successfully.', 'system', 1, '2026-03-15 17:30:00'),
(74, 23, 'Appointment Confirmed', 'Your appointment with Dr. Dr. Nimali Perera on 18 Mar 2026 at 03:00 PM has been confirmed.', 'appointment', 0, '2026-03-14 23:53:32'),
(75, 3, 'New Appointment Request', 'A new appointment has been requested for 16 Mar 2026 at 09:30 AM', 'appointment', 0, '2026-03-15 00:26:42'),
(76, 23, 'Appointment Completed', 'Your appointment with Dr. Dr. Nimali Perera on 18 Mar 2026 has been marked as completed.', 'appointment', 0, '2026-03-15 00:35:49'),
(77, 17, 'Appointment Confirmed', 'Your appointment with Dr. Dr. Nimali Perera on 16 Mar 2026 at 09:30 AM has been confirmed.', 'appointment', 0, '2026-03-15 00:37:15'),
(78, 3, 'New Appointment Request', 'You have a new appointment request for March 20, 2026 at 09:30 AM', 'appointment', 0, '2026-03-15 00:38:22'),
(79, 3, 'Appointment Reminder', 'You have 3 appointments scheduled for tomorrow', 'reminder', 0, '2026-03-15 00:38:22'),
(80, 3, 'Medical Record Update', 'Please review and update medical records for patient #13', 'system', 1, '2026-03-15 00:38:22'),
(81, 3, 'New Message', 'You have received a new message from a patient', 'system', 0, '2026-03-15 00:38:22'),
(82, 3, 'Schedule Change', 'Your schedule has been updated for next week', 'system', 1, '2026-03-15 00:38:22'),
(83, 17, 'New Medical Record', 'Dr. Dr. Nimali Perera has added a new medical record for you.', '', 0, '2026-03-15 00:40:08'),
(84, 12, 'New Medical Record', 'Dr. Dr. Nimali Perera has added a new medical record for you.', '', 0, '2026-03-15 00:40:45');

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
(26, 30, '1989-07-30', 'male', 'AB-', '0761234567', 'Mrs. Senaratne', 'Iodine', 'Heart Disease', 'Aspirin', NULL),
(31, 101, '1995-05-20', 'female', 'O+', '0777654321', 'Mr. Kumari (Father)', 'Penicillin, Dust', 'None', 'None', NULL),
(43, 102, '1988-03-15', 'male', 'O+', '0771122334', 'Mrs. Perera', 'Penicillin', 'None', 'None', 1.72),
(44, 103, '1992-07-22', 'female', 'A+', '0722233445', 'Mr. Silva', 'Dust', 'Asthma', 'Inhaler PRN', 1.65),
(45, 104, '1985-11-08', 'male', 'B+', '0773344556', 'Mrs. Fernando', 'None', 'Hypertension', 'Amlodipine 5mg', 1.78),
(46, 105, '1990-05-12', 'female', 'AB+', '0764455667', 'Mr. Ratnayake', 'Sulfa', 'None', 'None', 1.63),
(47, 106, '1982-09-30', 'male', 'A-', '0705566778', 'Mrs. Weerasinghe', 'Iodine', 'Diabetes Type 2', 'Metformin 500mg', 1.75),
(48, 107, '1995-12-18', 'female', 'O-', '0716677889', 'Mr. Gunaratne', 'Latex', 'None', 'None', 1.68),
(49, 108, '1979-04-25', 'male', 'B-', '0727788990', 'Mrs. Jayasinghe', 'Codeine', 'Heart Disease', 'Aspirin 75mg', 1.80),
(50, 109, '1987-08-14', 'female', 'AB-', '0778899001', 'Mr. Karunaratne', 'Pollen', 'Thyroid', 'Levothyroxine 50mcg', 1.62),
(51, 110, '1983-01-07', 'male', 'O+', '0769900112', 'Mrs. Bandara', 'None', 'Arthritis', 'Ibuprofen PRN', 1.73),
(52, 111, '1993-06-21', 'female', 'A-', '0701011122', 'Mr. Mendis', 'Penicillin', 'Migraine', 'Sumatriptan PRN', 1.67);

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
  `steps` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_progress`
--

INSERT INTO `patient_progress` (`id`, `patient_id`, `recorded_date`, `blood_pressure_systolic`, `blood_pressure_diastolic`, `heart_rate`, `weight`, `temperature`, `blood_sugar`, `notes`, `recorded_by`, `oxygen_saturation`, `mood`, `exercise_minutes`, `sleep_hours`, `water_intake`, `steps`, `created_at`) VALUES
(1, 9, '2026-03-01', 140, 90, 78, 75.50, 98.60, 110, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(2, 9, '2026-03-08', 135, 85, 76, 75.00, 98.40, 115, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(3, 9, '2026-03-15', 130, 82, 74, 74.50, 98.40, 108, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(4, 7, '2026-03-15', 120, 80, 72, 70.00, 99.10, 95, NULL, 2, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(5, 8, '2026-03-10', 118, 78, 80, 62.50, 98.80, 90, NULL, 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(6, 7, '2026-03-04', 120, 70, 75, 70.00, 99.99, 120, 'no', NULL, 100, 2, 30, 8.0, 4000, 8000, '2026-03-15 00:39:40'),
(7, 14, '2026-02-20', 145, 92, 78, 75.50, 98.60, 110, 'Initial reading', 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(8, 14, '2026-02-27', 142, 88, 76, 75.20, 98.40, 115, 'Slight improvement', 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(9, 14, '2026-03-06', 138, 85, 74, 75.00, 98.40, 108, 'BP improving', 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(10, 14, '2026-03-13', 135, 82, 72, 74.80, 98.60, 105, 'Good progress', 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(11, 22, '2026-03-01', 128, 82, 70, 82.00, 98.40, 95, 'Normal reading', 2, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(12, 22, '2026-03-08', 125, 80, 68, 81.50, 98.60, 98, 'Stable', 2, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(13, 18, '2026-03-02', 118, 76, 65, 68.50, 98.40, 92, 'Normal', 8, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(14, 18, '2026-03-09', 120, 78, 68, 68.30, 98.60, 94, 'Stable', 8, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(15, 26, '2026-03-12', 110, 70, 72, 62.00, 98.40, 88, 'Healthy', 6, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(16, 12, '2026-02-16', 118, 78, 80, 70.00, 99.10, 95, 'Recovering from fever', 2, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(17, 13, '2026-02-19', 110, 70, 90, 58.00, 99.00, 90, 'Child recovering', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(18, 15, '2026-02-23', 125, 82, 72, 85.00, 98.60, 102, 'Normal', 5, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(19, 20, '2026-03-06', 128, 84, 76, 78.00, 98.80, 110, 'Slightly elevated', 10, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(20, 24, '2026-03-11', 135, 88, 78, 88.00, 98.60, 118, 'Monitor', 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(22, 17, '2026-03-11', NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:39:40'),
(23, 101, '2026-01-01', 125, 82, 78, 72.50, 98.60, 105, 'Feeling okay', NULL, 98, 4, 20, 7.5, 1800, 5000, '2026-03-15 00:39:40'),
(24, 101, '2026-01-02', 124, 81, 77, 72.40, 98.50, 108, 'Good day', NULL, 98, 4, 25, 8.0, 2000, 5500, '2026-03-15 00:39:40'),
(25, 101, '2026-01-03', 126, 83, 79, 72.60, 98.70, 110, 'Slight headache', NULL, 97, 3, 15, 7.0, 1500, 4000, '2026-03-15 00:39:40'),
(26, 101, '2026-01-04', 123, 80, 76, 72.30, 98.40, 104, 'Felt energetic', NULL, 99, 5, 30, 8.0, 2200, 7000, '2026-03-15 00:39:40'),
(27, 101, '2026-01-05', 127, 84, 80, 72.70, 98.80, 112, 'Tired today', NULL, 97, 3, 10, 6.5, 1600, 3500, '2026-03-15 00:39:40'),
(28, 101, '2026-01-06', 124, 81, 77, 72.40, 98.50, 107, 'Normal day', NULL, 98, 4, 25, 7.5, 1900, 6000, '2026-03-15 00:39:40'),
(29, 101, '2026-01-07', 122, 80, 75, 72.20, 98.40, 103, 'Felt great', NULL, 99, 5, 35, 8.0, 2100, 7500, '2026-03-15 00:39:40'),
(30, 101, '2026-01-08', 123, 81, 76, 72.10, 98.50, 106, '', NULL, 98, 4, 30, 7.5, 2000, 6500, '2026-03-15 00:39:40'),
(31, 101, '2026-01-09', 122, 80, 75, 72.00, 98.40, 104, '', NULL, 98, 4, 25, 8.0, 2100, 6200, '2026-03-15 00:39:40'),
(32, 101, '2026-01-10', 121, 79, 74, 71.90, 98.30, 102, 'Walked in the morning', NULL, 99, 5, 40, 8.0, 2300, 8000, '2026-03-15 00:39:40'),
(33, 101, '2026-01-11', 122, 80, 75, 71.80, 98.40, 105, '', NULL, 98, 4, 20, 7.0, 1800, 4800, '2026-03-15 00:39:40'),
(34, 101, '2026-01-12', 120, 78, 73, 71.70, 98.20, 101, 'Good sleep', NULL, 99, 5, 35, 8.5, 2200, 7200, '2026-03-15 00:39:40'),
(35, 101, '2026-01-13', 121, 79, 74, 71.60, 98.30, 103, '', NULL, 98, 4, 30, 7.5, 2000, 6800, '2026-03-15 00:39:40'),
(36, 101, '2026-01-14', 119, 78, 72, 71.50, 98.10, 100, 'Excellent day', NULL, 99, 5, 45, 8.0, 2400, 8500, '2026-03-15 00:39:40'),
(37, 101, '2026-01-15', 120, 78, 73, 71.40, 98.20, 102, '', NULL, 98, 4, 30, 7.5, 2000, 7000, '2026-03-15 00:39:40'),
(38, 101, '2026-01-16', 119, 77, 72, 71.30, 98.10, 101, '', NULL, 99, 5, 35, 8.0, 2100, 7500, '2026-03-15 00:39:40'),
(39, 101, '2026-01-17', 118, 77, 71, 71.20, 98.00, 100, '', NULL, 99, 5, 40, 8.0, 2200, 7800, '2026-03-15 00:39:40'),
(40, 101, '2026-01-18', 119, 78, 72, 71.10, 98.10, 102, '', NULL, 98, 4, 25, 7.0, 1900, 5500, '2026-03-15 00:39:40'),
(41, 101, '2026-01-19', 117, 76, 70, 71.00, 97.90, 99, 'Feeling healthy', NULL, 99, 5, 45, 8.5, 2300, 8200, '2026-03-15 00:39:40'),
(42, 101, '2026-01-20', 118, 77, 71, 70.90, 98.00, 100, '', NULL, 99, 5, 40, 8.0, 2200, 8000, '2026-03-15 00:39:40'),
(43, 101, '2026-01-21', 117, 76, 70, 70.80, 97.90, 98, 'New personal best steps', NULL, 99, 5, 50, 8.5, 2500, 9000, '2026-03-15 00:39:40'),
(44, 101, '2026-01-22', 116, 75, 69, 70.70, 97.80, 97, '', NULL, 99, 5, 45, 8.0, 2400, 8500, '2026-03-15 00:39:40'),
(45, 101, '2026-01-23', 117, 76, 70, 70.60, 97.90, 99, '', NULL, 98, 4, 35, 7.5, 2100, 7200, '2026-03-15 00:39:40'),
(46, 101, '2026-01-24', 115, 75, 68, 70.50, 97.70, 96, '', NULL, 99, 5, 50, 8.5, 2500, 8800, '2026-03-15 00:39:40'),
(47, 101, '2026-01-25', 116, 75, 69, 70.40, 97.80, 97, '', NULL, 99, 5, 40, 8.0, 2300, 8000, '2026-03-15 00:39:40'),
(48, 101, '2026-01-26', 115, 74, 68, 70.30, 97.70, 96, '', NULL, 99, 5, 45, 8.5, 2400, 8300, '2026-03-15 00:39:40'),
(49, 101, '2026-01-27', 114, 74, 67, 70.20, 97.60, 95, 'Feeling great', NULL, 100, 5, 55, 9.0, 2600, 9500, '2026-03-15 00:39:40'),
(50, 101, '2026-01-28', 115, 75, 68, 70.10, 97.70, 96, '', NULL, 99, 5, 45, 8.0, 2300, 8100, '2026-03-15 00:39:40'),
(51, 101, '2026-01-29', 114, 74, 67, 70.00, 97.60, 95, '', NULL, 99, 5, 50, 8.5, 2500, 8700, '2026-03-15 00:39:40'),
(52, 101, '2026-01-30', 113, 73, 66, 69.90, 97.50, 94, 'Reached 10,000 steps!', NULL, 100, 5, 60, 9.0, 2700, 10000, '2026-03-15 00:39:40'),
(53, 101, '2026-01-31', 114, 74, 67, 69.80, 97.60, 95, 'Good month', NULL, 99, 5, 45, 8.0, 2400, 8200, '2026-03-15 00:39:40'),
(54, 101, '2026-02-01', 113, 73, 66, 69.70, 97.50, 94, '', NULL, 99, 5, 50, 8.5, 2500, 8800, '2026-03-15 00:39:40'),
(55, 101, '2026-02-02', 112, 72, 65, 69.60, 97.40, 93, '', NULL, 100, 5, 55, 9.0, 2600, 9200, '2026-03-15 00:39:40'),
(56, 101, '2026-02-03', 113, 73, 66, 69.50, 97.50, 94, '', NULL, 99, 5, 45, 8.0, 2400, 8500, '2026-03-15 00:39:40'),
(57, 101, '2026-02-04', 112, 72, 65, 69.40, 97.40, 93, '', NULL, 100, 5, 50, 8.5, 2500, 8900, '2026-03-15 00:39:40'),
(58, 101, '2026-02-05', 111, 71, 64, 69.30, 97.30, 92, '', NULL, 100, 5, 60, 9.0, 2700, 9800, '2026-03-15 00:39:40'),
(59, 101, '2026-02-06', 112, 72, 65, 69.20, 97.40, 93, '', NULL, 99, 5, 50, 8.5, 2500, 8700, '2026-03-15 00:39:40'),
(60, 101, '2026-02-07', 111, 71, 64, 69.10, 97.30, 92, '', NULL, 100, 5, 55, 9.0, 2600, 9300, '2026-03-15 00:39:40'),
(61, 101, '2026-02-08', 110, 70, 63, 69.00, 97.20, 91, 'New record!', NULL, 100, 5, 65, 9.0, 2800, 10500, '2026-03-15 00:39:40'),
(62, 101, '2026-02-09', 111, 71, 64, 68.90, 97.30, 92, '', NULL, 99, 5, 50, 8.5, 2500, 8600, '2026-03-15 00:39:40'),
(63, 101, '2026-02-10', 110, 70, 63, 68.80, 97.20, 91, '', NULL, 100, 5, 60, 9.0, 2700, 9500, '2026-03-15 00:39:40'),
(64, 101, '2026-02-11', 109, 69, 62, 68.70, 97.10, 90, '', NULL, 100, 5, 65, 9.5, 2800, 10200, '2026-03-15 00:39:40'),
(65, 101, '2026-02-12', 110, 70, 63, 68.60, 97.20, 91, '', NULL, 99, 5, 55, 8.5, 2600, 8900, '2026-03-15 00:39:40'),
(66, 101, '2026-02-13', 109, 69, 62, 68.50, 97.10, 90, '', NULL, 100, 5, 60, 9.0, 2700, 9800, '2026-03-15 00:39:40'),
(67, 101, '2026-02-14', 108, 68, 61, 68.40, 97.00, 89, 'Feeling fantastic!', NULL, 100, 5, 70, 9.5, 2900, 11000, '2026-03-15 00:39:40'),
(68, 101, '2026-02-15', 109, 69, 62, 68.30, 97.10, 90, '', NULL, 100, 5, 60, 9.0, 2700, 9600, '2026-03-15 00:39:40'),
(69, 101, '2026-02-16', 108, 68, 61, 68.20, 97.00, 89, '', NULL, 100, 5, 65, 9.5, 2800, 10300, '2026-03-15 00:39:40'),
(70, 101, '2026-02-17', 107, 67, 60, 68.10, 96.90, 88, 'Perfect health', NULL, 100, 5, 75, 10.0, 3000, 11500, '2026-03-15 00:39:40'),
(71, 101, '2026-02-18', 108, 68, 61, 68.00, 97.00, 89, '', NULL, 100, 5, 65, 9.0, 2800, 10000, '2026-03-15 00:39:40'),
(72, 101, '2026-02-19', 107, 67, 60, 67.90, 96.90, 88, '', NULL, 100, 5, 70, 9.5, 2900, 10800, '2026-03-15 00:39:40'),
(73, 101, '2026-02-20', 106, 66, 59, 67.80, 96.80, 87, 'Best day ever!', NULL, 100, 5, 80, 10.0, 3100, 12000, '2026-03-15 00:39:40'),
(74, 101, '2026-02-21', 107, 67, 60, 67.70, 96.90, 88, '', NULL, 100, 5, 70, 9.5, 2900, 10500, '2026-03-15 00:39:40'),
(75, 101, '2026-02-22', 106, 66, 59, 67.60, 96.80, 87, '', NULL, 100, 5, 75, 10.0, 3000, 11200, '2026-03-15 00:39:40'),
(76, 101, '2026-02-23', 105, 65, 58, 67.50, 96.70, 86, 'Amazing progress', NULL, 100, 5, 85, 10.5, 3200, 12500, '2026-03-15 00:39:40'),
(77, 101, '2026-02-24', 106, 66, 59, 67.40, 96.80, 87, '', NULL, 100, 5, 75, 9.5, 3000, 10800, '2026-03-15 00:39:40'),
(78, 101, '2026-02-25', 105, 65, 58, 67.30, 96.70, 86, '', NULL, 100, 5, 80, 10.0, 3100, 11500, '2026-03-15 00:39:40'),
(79, 101, '2026-02-26', 104, 64, 57, 67.20, 96.60, 85, 'New milestone!', NULL, 100, 5, 90, 10.5, 3300, 13000, '2026-03-15 00:39:40'),
(80, 101, '2026-02-27', 105, 65, 58, 67.10, 96.70, 86, '', NULL, 100, 5, 80, 10.0, 3100, 11800, '2026-03-15 00:39:40'),
(81, 101, '2026-02-28', 104, 64, 57, 67.00, 96.60, 85, '', NULL, 100, 5, 85, 10.5, 3200, 12500, '2026-03-15 00:39:40'),
(82, 101, '2026-03-01', 103, 63, 56, 66.90, 96.50, 84, 'Strong start to March', NULL, 100, 5, 95, 11.0, 3400, 13500, '2026-03-15 00:39:40'),
(83, 101, '2026-03-02', 104, 64, 57, 66.80, 96.60, 85, '', NULL, 100, 5, 85, 10.0, 3200, 12200, '2026-03-15 00:39:40'),
(84, 101, '2026-03-03', 103, 63, 56, 66.70, 96.50, 84, '', NULL, 100, 5, 90, 10.5, 3300, 12800, '2026-03-15 00:39:40'),
(85, 101, '2026-03-04', 102, 62, 55, 66.60, 96.40, 83, 'Excellent progress!', NULL, 100, 5, 100, 11.0, 3500, 14000, '2026-03-15 00:39:40'),
(86, 101, '2026-03-05', 103, 63, 56, 66.50, 96.50, 84, '', NULL, 100, 5, 90, 10.5, 3300, 12500, '2026-03-15 00:39:40'),
(87, 101, '2026-03-06', 102, 62, 55, 66.40, 96.40, 83, '', NULL, 100, 5, 95, 11.0, 3400, 13200, '2026-03-15 00:39:40'),
(88, 101, '2026-03-07', 101, 61, 54, 66.30, 96.30, 82, 'Feeling my best!', NULL, 100, 5, 105, 11.5, 3600, 14500, '2026-03-15 00:39:40'),
(89, 101, '2026-03-08', 102, 62, 55, 66.20, 96.40, 83, '', NULL, 100, 5, 95, 10.5, 3400, 13000, '2026-03-15 00:39:40'),
(90, 101, '2026-03-09', 101, 61, 54, 66.10, 96.30, 82, '', NULL, 100, 5, 100, 11.0, 3500, 13800, '2026-03-15 00:39:40'),
(91, 101, '2026-03-10', 100, 60, 53, 66.00, 96.20, 81, 'Perfect health today!', NULL, 100, 5, 110, 12.0, 3700, 15000, '2026-03-15 00:39:40'),
(92, 101, '2026-03-11', 101, 61, 54, 65.90, 96.30, 82, '', NULL, 100, 5, 100, 11.0, 3500, 14200, '2026-03-15 00:39:40'),
(93, 101, '2026-03-12', 100, 60, 53, 65.80, 96.20, 81, '', NULL, 100, 5, 105, 11.5, 3600, 14800, '2026-03-15 00:39:40'),
(94, 101, '2026-03-13', 99, 59, 52, 65.70, 96.10, 80, 'Amazing improvement!', NULL, 100, 5, 115, 12.0, 3800, 15500, '2026-03-15 00:39:40'),
(95, 101, '2026-03-14', 100, 60, 53, 65.60, 96.20, 81, '', NULL, 100, 5, 105, 11.0, 3600, 14500, '2026-03-15 00:39:40'),
(96, 101, '2026-03-15', 98, 58, 51, 65.50, 96.00, 79, 'New personal best!', NULL, 100, 5, 120, 12.5, 3900, 16000, '2026-03-15 00:39:40'),
(107, 17, '2026-01-08', 118, 76, 72, 65.00, 98.40, 95, 'Started tracking health', NULL, 98, 4, 15, 6.5, 1200, 3500, '2026-03-15 00:39:40'),
(108, 17, '2026-01-09', 117, 75, 71, 64.90, 98.30, 94, 'Felt energetic', NULL, 98, 4, 20, 7.0, 1500, 4200, '2026-03-15 00:39:40'),
(109, 17, '2026-01-10', 116, 75, 70, 64.80, 98.40, 93, 'Good day', NULL, 99, 5, 25, 7.5, 1800, 5000, '2026-03-15 00:39:40'),
(110, 17, '2026-01-11', 118, 76, 72, 64.85, 98.50, 95, '', NULL, 98, 4, 20, 7.0, 1600, 4800, '2026-03-15 00:39:40'),
(111, 17, '2026-01-12', 115, 74, 69, 64.70, 98.20, 92, 'Walked in the morning', NULL, 99, 5, 30, 8.0, 2000, 6200, '2026-03-15 00:39:40'),
(112, 17, '2026-01-13', 117, 75, 71, 64.75, 98.30, 94, '', NULL, 98, 4, 25, 7.5, 1700, 5400, '2026-03-15 00:39:40'),
(113, 17, '2026-01-14', 116, 74, 70, 64.65, 98.20, 93, 'Feeling great', NULL, 99, 5, 30, 8.0, 2100, 6800, '2026-03-15 00:39:40'),
(114, 17, '2026-01-15', 118, 76, 72, 64.70, 98.40, 95, '', NULL, 98, 4, 25, 7.5, 1800, 5900, '2026-03-15 00:39:40'),
(115, 17, '2026-01-16', 115, 73, 69, 64.60, 98.10, 92, 'New step record', NULL, 99, 5, 35, 8.0, 2200, 7100, '2026-03-15 00:39:40'),
(116, 17, '2026-01-17', 117, 75, 71, 64.55, 98.30, 94, '', NULL, 98, 4, 30, 7.5, 1900, 6300, '2026-03-15 00:39:40'),
(117, 17, '2026-01-18', 116, 74, 70, 64.50, 98.20, 93, 'Consistent progress', NULL, 99, 5, 35, 8.0, 2300, 7500, '2026-03-15 00:39:40'),
(118, 17, '2026-01-19', 118, 76, 72, 64.45, 98.40, 95, '', NULL, 98, 4, 30, 7.5, 2000, 6700, '2026-03-15 00:39:40'),
(119, 17, '2026-01-20', 115, 73, 69, 64.40, 98.10, 92, 'Reached 8000 steps!', NULL, 99, 5, 40, 8.5, 2400, 8000, '2026-03-15 00:39:40'),
(120, 17, '2026-01-21', 117, 75, 71, 64.35, 98.30, 94, '', NULL, 98, 4, 35, 8.0, 2100, 7200, '2026-03-15 00:39:40'),
(121, 17, '2026-01-22', 116, 74, 70, 64.30, 98.20, 93, 'Feeling energetic', NULL, 99, 5, 40, 8.5, 2500, 8200, '2026-03-15 00:39:40'),
(122, 17, '2026-01-23', 118, 76, 72, 64.25, 98.40, 95, '', NULL, 98, 4, 35, 8.0, 2200, 7500, '2026-03-15 00:39:40'),
(123, 17, '2026-01-24', 115, 73, 69, 64.20, 98.10, 92, 'Great weekend', NULL, 99, 5, 45, 9.0, 2600, 8800, '2026-03-15 00:39:40'),
(124, 17, '2026-01-25', 117, 75, 71, 64.15, 98.30, 94, '', NULL, 98, 4, 40, 8.5, 2300, 8000, '2026-03-15 00:39:40'),
(125, 17, '2026-01-26', 116, 74, 70, 64.10, 98.20, 93, 'New record!', NULL, 99, 5, 45, 9.0, 2700, 9100, '2026-03-15 00:39:40'),
(126, 17, '2026-01-27', 118, 76, 72, 64.05, 98.40, 95, '', NULL, 98, 4, 40, 8.5, 2400, 8300, '2026-03-15 00:39:40'),
(127, 17, '2026-01-28', 115, 73, 69, 64.00, 98.10, 92, 'Almost 10k steps', NULL, 99, 5, 50, 9.0, 2800, 9500, '2026-03-15 00:39:40'),
(128, 17, '2026-01-29', 117, 75, 71, 63.95, 98.30, 94, '', NULL, 98, 4, 45, 8.5, 2500, 8700, '2026-03-15 00:39:40'),
(129, 17, '2026-01-30', 116, 74, 70, 63.90, 98.20, 93, 'REACHED 10,000 STEPS!', NULL, 99, 5, 50, 9.0, 2900, 10000, '2026-03-15 00:39:40'),
(130, 17, '2026-01-31', 115, 73, 69, 63.85, 98.10, 92, 'Great month', NULL, 99, 5, 45, 8.5, 2700, 9200, '2026-03-15 00:39:40'),
(131, 17, '2026-02-01', 117, 75, 71, 63.80, 98.30, 94, '', NULL, 98, 4, 40, 8.0, 2500, 8600, '2026-03-15 00:39:40'),
(132, 17, '2026-02-02', 116, 74, 70, 63.75, 98.20, 93, '', NULL, 99, 5, 45, 8.5, 2800, 9400, '2026-03-15 00:39:40'),
(133, 17, '2026-02-03', 115, 73, 69, 63.70, 98.10, 92, 'Over 10k again', NULL, 99, 5, 50, 9.0, 3000, 10200, '2026-03-15 00:39:40'),
(134, 17, '2026-02-04', 117, 75, 71, 63.65, 98.30, 94, '', NULL, 98, 4, 45, 8.5, 2700, 8900, '2026-03-15 00:39:40'),
(135, 17, '2026-02-05', 116, 74, 70, 63.60, 98.20, 93, 'New record!', NULL, 99, 5, 50, 9.0, 3100, 10500, '2026-03-15 00:39:40'),
(136, 17, '2026-02-06', 115, 73, 69, 63.55, 98.10, 92, '', NULL, 99, 5, 45, 8.5, 2900, 9600, '2026-03-15 00:39:40'),
(137, 17, '2026-02-07', 117, 75, 71, 63.50, 98.30, 94, 'Feeling great', NULL, 98, 4, 50, 9.0, 3200, 10800, '2026-03-15 00:39:40'),
(138, 17, '2026-02-08', 116, 74, 70, 63.45, 98.20, 93, 'Amazing progress', NULL, 99, 5, 55, 9.0, 3300, 11200, '2026-03-15 00:39:40'),
(139, 17, '2026-02-09', 115, 73, 69, 63.40, 98.10, 92, '', NULL, 99, 5, 50, 8.5, 3100, 10500, '2026-03-15 00:39:40'),
(140, 17, '2026-02-10', 117, 75, 71, 63.35, 98.30, 94, 'New milestone', NULL, 98, 4, 55, 9.0, 3400, 11500, '2026-03-15 00:39:40'),
(141, 17, '2026-02-11', 116, 74, 70, 63.30, 98.20, 93, '12K steps!', NULL, 99, 5, 60, 9.5, 3500, 12000, '2026-03-15 00:39:40'),
(142, 17, '2026-02-12', 115, 73, 69, 63.25, 98.10, 92, '', NULL, 99, 5, 55, 9.0, 3300, 11200, '2026-03-15 00:39:40'),
(143, 17, '2026-02-13', 117, 75, 71, 63.20, 98.30, 94, 'Feeling strong', NULL, 98, 4, 60, 9.5, 3600, 12500, '2026-03-15 00:39:40'),
(144, 17, '2026-02-14', 116, 74, 70, 63.15, 98.20, 93, 'Valentine\'s day walk', NULL, 99, 5, 65, 9.5, 3800, 13000, '2026-03-15 00:39:40'),
(145, 17, '2026-02-15', 115, 73, 69, 63.10, 98.10, 92, '', NULL, 99, 5, 60, 9.0, 3500, 11800, '2026-03-15 00:39:40'),
(146, 17, '2026-02-16', 117, 75, 71, 63.05, 98.30, 94, 'New personal best', NULL, 98, 4, 65, 9.5, 3900, 13500, '2026-03-15 00:39:40'),
(147, 17, '2026-02-17', 116, 74, 70, 63.00, 98.20, 93, '14K steps!', NULL, 99, 5, 70, 10.0, 4000, 14000, '2026-03-15 00:39:40'),
(148, 17, '2026-02-18', 115, 73, 69, 62.95, 98.10, 92, '', NULL, 99, 5, 65, 9.5, 3800, 13200, '2026-03-15 00:39:40'),
(149, 17, '2026-02-19', 117, 75, 71, 62.90, 98.30, 94, 'Amazing energy', NULL, 98, 4, 70, 10.0, 4200, 14500, '2026-03-15 00:39:40'),
(150, 17, '2026-02-20', 116, 74, 70, 62.85, 98.20, 93, '15K steps!', NULL, 99, 5, 75, 10.0, 4300, 15000, '2026-03-15 00:39:40'),
(151, 17, '2026-02-21', 115, 73, 69, 62.80, 98.10, 92, '', NULL, 99, 5, 70, 9.5, 4000, 13800, '2026-03-15 00:39:40'),
(152, 17, '2026-02-22', 117, 75, 71, 62.75, 98.30, 94, 'New record', NULL, 98, 4, 75, 10.0, 4400, 15200, '2026-03-15 00:39:40'),
(153, 17, '2026-02-23', 116, 74, 70, 62.70, 98.20, 93, 'Feeling fantastic', NULL, 99, 5, 80, 10.5, 4500, 15800, '2026-03-15 00:39:40'),
(154, 17, '2026-02-24', 115, 73, 69, 62.65, 98.10, 92, '', NULL, 99, 5, 75, 10.0, 4200, 14800, '2026-03-15 00:39:40'),
(155, 17, '2026-02-25', 117, 75, 71, 62.60, 98.30, 94, '16K steps!', NULL, 98, 4, 80, 10.5, 4600, 16000, '2026-03-15 00:39:40'),
(156, 17, '2026-02-26', 116, 74, 70, 62.55, 98.20, 93, 'Amazing progress', NULL, 99, 5, 85, 10.5, 4800, 16500, '2026-03-15 00:39:40'),
(157, 17, '2026-02-27', 115, 73, 69, 62.50, 98.10, 92, '', NULL, 99, 5, 80, 10.0, 4500, 15500, '2026-03-15 00:39:40'),
(158, 17, '2026-02-28', 114, 72, 68, 62.45, 98.00, 91, 'MONTH END RECORD!', NULL, 100, 5, 90, 11.0, 5000, 17000, '2026-03-15 00:39:40'),
(159, 17, '2026-03-01', 116, 74, 70, 62.40, 98.20, 93, '', NULL, 99, 5, 85, 10.5, 4800, 16200, '2026-03-15 00:39:40'),
(160, 17, '2026-03-02', 115, 73, 69, 62.35, 98.10, 92, 'New record', NULL, 99, 5, 90, 11.0, 5000, 17500, '2026-03-15 00:39:40'),
(161, 17, '2026-03-03', 114, 72, 68, 62.30, 98.00, 91, '18K steps!', NULL, 100, 5, 95, 11.0, 5200, 18000, '2026-03-15 00:39:40'),
(162, 17, '2026-03-04', 116, 74, 70, 62.25, 98.20, 93, '', NULL, 99, 5, 90, 10.5, 4900, 16800, '2026-03-15 00:39:40'),
(163, 17, '2026-03-05', 115, 73, 69, 62.20, 98.10, 92, '19K steps!', NULL, 99, 5, 100, 11.5, 5500, 19000, '2026-03-15 00:39:40'),
(164, 17, '2026-03-06', 114, 72, 68, 62.15, 98.00, 91, '', NULL, 100, 5, 95, 11.0, 5300, 18200, '2026-03-15 00:39:40'),
(165, 17, '2026-03-07', 113, 71, 67, 62.10, 97.90, 90, '20,000 STEPS! TARGET ACHIEVED', NULL, 100, 5, 105, 12.0, 5800, 20000, '2026-03-15 00:39:40'),
(166, 17, '2026-03-08', 115, 73, 69, 62.05, 98.10, 92, '', NULL, 99, 5, 100, 11.5, 5500, 18500, '2026-03-15 00:39:40'),
(167, 17, '2026-03-09', 114, 72, 68, 62.00, 98.00, 91, 'New all-time record', NULL, 100, 5, 105, 12.0, 6000, 21000, '2026-03-15 00:39:40'),
(168, 17, '2026-03-10', 113, 71, 67, 61.95, 97.90, 90, 'Feeling incredible', NULL, 100, 5, 110, 12.0, 6200, 21500, '2026-03-15 00:39:40'),
(169, 17, '2026-03-11', 115, 73, 69, 61.90, 98.10, 92, '', NULL, 99, 5, 105, 11.5, 5800, 19500, '2026-03-15 00:39:40'),
(170, 17, '2026-03-12', 114, 72, 68, 61.85, 98.00, 91, '22K steps!', NULL, 100, 5, 115, 12.5, 6500, 22000, '2026-03-15 00:39:40'),
(171, 17, '2026-03-13', 113, 71, 67, 61.80, 97.90, 90, 'New personal best', NULL, 100, 5, 120, 12.5, 6800, 23000, '2026-03-15 00:39:40'),
(172, 17, '2026-03-14', 112, 70, 66, 61.75, 97.80, 89, '25,000 STEPS!', NULL, 100, 5, 125, 13.0, 7000, 25000, '2026-03-15 00:39:40'),
(173, 17, '2026-03-15', 111, 69, 65, 61.70, 97.70, 88, 'PEAK PERFORMANCE!', NULL, 100, 5, 130, 13.0, 7200, 26000, '2026-03-15 00:39:40'),
(174, 17, '2026-03-15', NULL, NULL, NULL, NULL, NULL, NULL, '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:40:20');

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
(12, 26, 6, '2026-03-12', 'Acne', 'Apply at night', '2026-05-12', '2026-03-09 14:55:48'),
(14, 101, 2, '2025-12-10', 'Viral Fever', 'Take after meals', '2025-12-17', '2025-12-10 06:20:00'),
(15, 101, 3, '2025-12-20', 'Respiratory Infection', 'Complete the course', '2025-12-27', '2025-12-20 04:50:00'),
(16, 101, 4, '2026-01-05', 'Hypertension', 'Take daily at same time', '2026-04-05', '2026-01-05 10:05:00'),
(17, 101, 2, '2026-01-15', 'Allergies', 'Take when symptoms appear', '2026-04-15', '2026-01-15 06:35:00'),
(18, 101, 14, '2026-01-05', 'Viral Fever', 'Take after meals', '2026-01-12', '2026-01-05 05:05:00'),
(19, 101, 14, '2026-02-05', 'Respiratory Infection', 'Complete course', '2026-02-12', '2026-02-05 06:35:00'),
(20, 101, 14, '2026-02-20', 'Common Cold', 'As needed', '2026-03-20', '2026-02-20 10:05:00'),
(21, 17, 3, '2024-01-15', 'Seasonal Allergies', 'Take as needed for allergy symptoms', '2024-04-15', '2026-03-15 00:27:10'),
(22, 17, 2, '2024-03-22', 'Common Cold', 'Take for fever and body aches', '2024-04-22', '2026-03-15 00:27:10'),
(23, 17, 6, '2024-05-10', 'Mild Acne', 'Apply at night, avoid sun exposure', '2024-08-10', '2026-03-15 00:27:10'),
(24, 17, 2, '2024-08-05', 'Viral Fever', 'Complete 3-day course', '2024-08-12', '2026-03-15 00:27:10'),
(25, 17, 3, '2024-09-18', 'Allergic Rhinitis', 'Use daily during allergy season', '2024-12-18', '2026-03-15 00:27:10'),
(26, 17, 5, '2024-11-30', 'Knee Pain', 'Take only when pain occurs', '2025-02-28', '2026-03-15 00:27:10'),
(27, 17, 2, '2025-01-20', 'Seasonal Flu', 'Start within 48 hours of symptoms', '2025-02-20', '2026-03-15 00:27:10'),
(28, 17, 3, '2025-02-14', 'Sinusitis', 'Complete full course even if feeling better', '2025-03-14', '2026-03-15 00:27:10'),
(29, 17, 6, '2025-03-05', 'Contact Dermatitis', 'Apply thin layer to affected areas', '2025-06-05', '2026-03-15 00:27:10'),
(30, 17, 4, '2025-04-12', 'Iron Deficiency Anemia', 'Take with vitamin C for better absorption', '2025-10-12', '2026-03-15 00:27:10'),
(31, 17, 2, '2025-06-08', 'Tonsillitis', 'Complete full 10-day course', '2025-07-08', '2026-03-15 00:27:10'),
(32, 17, 3, '2025-07-19', 'Migraine', 'Take at first sign of migraine', '2026-01-19', '2026-03-15 00:27:10'),
(33, 17, 5, '2025-08-25', 'Back Pain', 'Take with food, may cause drowsiness', '2025-11-25', '2026-03-15 00:27:10'),
(34, 17, 2, '2025-09-30', 'Gastroenteritis', 'Stay hydrated, take probiotics', '2025-10-30', '2026-03-15 00:27:10'),
(35, 17, 4, '2025-10-15', 'Vitamin D Deficiency', 'Take daily with meal', '2026-04-15', '2026-03-15 00:27:10'),
(36, 17, 2, '2026-01-08', 'General Health', 'Multivitamin for overall wellness', '2026-07-08', '2026-03-15 00:27:10'),
(37, 17, 7, '2026-03-11', 'Women\'s Health', 'Calcium and Vitamin D supplements', '2026-09-11', '2026-03-15 00:27:10'),
(38, 17, 3, '2024-01-15', 'Seasonal Allergies', 'Take as needed for allergy symptoms', '2024-04-15', '2026-03-15 00:29:51'),
(39, 17, 2, '2024-03-22', 'Common Cold', 'Take for fever and body aches', '2024-04-22', '2026-03-15 00:29:51'),
(40, 17, 6, '2024-05-10', 'Mild Acne', 'Apply at night, avoid sun exposure', '2024-08-10', '2026-03-15 00:29:51'),
(41, 17, 2, '2024-08-05', 'Viral Fever', 'Complete 3-day course', '2024-08-12', '2026-03-15 00:29:51'),
(42, 17, 3, '2024-09-18', 'Allergic Rhinitis', 'Use daily during allergy season', '2024-12-18', '2026-03-15 00:29:51'),
(43, 17, 5, '2024-11-30', 'Knee Pain', 'Take only when pain occurs', '2025-02-28', '2026-03-15 00:29:51'),
(44, 17, 2, '2025-01-20', 'Seasonal Flu', 'Start within 48 hours of symptoms', '2025-02-20', '2026-03-15 00:29:51'),
(45, 17, 3, '2025-02-14', 'Sinusitis', 'Complete full course even if feeling better', '2025-03-14', '2026-03-15 00:29:51'),
(46, 17, 6, '2025-03-05', 'Contact Dermatitis', 'Apply thin layer to affected areas', '2025-06-05', '2026-03-15 00:29:51'),
(47, 17, 4, '2025-04-12', 'Iron Deficiency Anemia', 'Take with vitamin C for better absorption', '2025-10-12', '2026-03-15 00:29:51'),
(48, 17, 2, '2025-06-08', 'Tonsillitis', 'Complete full 10-day course', '2025-07-08', '2026-03-15 00:29:51'),
(49, 17, 3, '2025-07-19', 'Migraine', 'Take at first sign of migraine', '2026-01-19', '2026-03-15 00:29:51'),
(50, 17, 5, '2025-08-25', 'Back Pain', 'Take with food, may cause drowsiness', '2025-11-25', '2026-03-15 00:29:51'),
(51, 17, 2, '2025-09-30', 'Gastroenteritis', 'Stay hydrated, take probiotics', '2025-10-30', '2026-03-15 00:29:51'),
(52, 17, 4, '2025-10-15', 'Vitamin D Deficiency', 'Take daily with meal', '2026-04-15', '2026-03-15 00:29:51'),
(53, 17, 2, '2026-01-08', 'General Health', 'Multivitamin for overall wellness', '2026-07-08', '2026-03-15 00:29:51'),
(54, 17, 7, '2026-03-11', 'Women\'s Health', 'Calcium and Vitamin D supplements', '2026-09-11', '2026-03-15 00:29:51'),
(55, 8, 3, '2026-02-10', 'Upper Respiratory Infection', 'Complete full course even if feeling better', '2026-03-10', '2026-03-15 00:38:22'),
(56, 13, 3, '2026-02-18', 'Ear Infection', 'Shake well before use', '2026-03-18', '2026-03-15 00:38:22'),
(57, 15, 3, '2026-02-22', 'Routine Vaccination', 'Next vaccines due at 5 years', '2026-08-22', '2026-03-15 00:38:22'),
(58, 18, 3, '2026-03-02', 'Allergic Dermatitis', 'Apply thin layer only to affected areas', '2026-04-02', '2026-03-15 00:38:22'),
(59, 23, 3, '2026-03-18', 'Asthma', 'Use spacer with inhaler for better delivery', '2026-06-18', '2026-03-15 00:38:22'),
(60, 8, 3, '2026-01-15', 'Gastroenteritis', 'Continue BRAT diet until symptoms resolve', '2026-02-15', '2026-03-15 00:38:22');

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
(19, 10, 'Tretinoin Cream', '0.025%', 'At night', '30 days', 'Avoid sunlight'),
(20, 1, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals'),
(21, 1, 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water'),
(22, 2, 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals'),
(23, 2, 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use'),
(24, 3, 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning'),
(25, 4, 'Cetrizine', '10mg', 'Once daily', '7 days', 'At night'),
(26, 1, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals'),
(27, 1, 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water'),
(28, 2, 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals'),
(29, 2, 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use'),
(30, 3, 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning'),
(31, 4, 'Ibuprofen', '400mg', 'As needed', '7 days', 'With food'),
(32, 4, 'Paracetamol', '500mg', 'As needed', '7 days', 'For pain'),
(33, 5, 'Hydrocortisone Cream', '1%', 'Twice daily', '14 days', 'Apply thin layer'),
(34, 5, 'Cetrizine', '10mg', 'Once daily', '14 days', 'At night'),
(61, 38, 'Cetirizine', '10mg', 'Once daily', '7 days', 'Take at bedtime'),
(62, 39, 'Paracetamol', '500mg', 'As needed', '5 days', 'Take every 6-8 hours if fever or pain'),
(63, 40, 'Benzoyl Peroxide Cream', '5%', 'Once daily at night', '30 days', 'Apply thin layer to affected areas, use sunscreen in morning'),
(64, 41, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'Take after meals'),
(65, 42, 'Loratadine', '10mg', 'Once daily', '30 days', 'Take in morning'),
(66, 42, 'Fluticasone Nasal Spray', '50mcg/spray', 'Twice daily', '30 days', '1 spray each nostril'),
(67, 43, 'Ibuprofen', '400mg', 'As needed', '10 days', 'Take with food, not exceeding 3 times daily'),
(68, 44, 'Oseltamivir', '75mg', 'Twice daily', '5 days', 'Start immediately, complete full course'),
(69, 44, 'Paracetamol', '500mg', 'As needed', '5 days', 'For fever and body aches'),
(70, 45, 'Amoxicillin', '500mg', 'Three times daily', '7 days', 'Complete full course'),
(71, 45, 'Pseudoephedrine', '60mg', 'Twice daily', '5 days', 'For congestion'),
(72, 46, 'Hydrocortisone Cream', '1%', 'Twice daily', '14 days', 'Apply thin layer, do not use on face'),
(73, 46, 'Cetirizine', '10mg', 'Once daily', '14 days', 'At bedtime'),
(74, 47, 'Ferrous Sulfate', '325mg', 'Once daily', '90 days', 'Take with orange juice, avoid tea/coffee'),
(75, 47, 'Vitamin C', '500mg', 'Once daily', '90 days', 'Take with iron supplement'),
(76, 48, 'Amoxicillin', '500mg', 'Three times daily', '10 days', 'Complete full course'),
(77, 48, 'Paracetamol', '500mg', 'As needed', '10 days', 'For pain and fever'),
(78, 49, 'Sumatriptan', '50mg', 'As needed', '30 days', 'Take at first sign of migraine, max 2 tablets per week'),
(79, 50, 'Cyclobenzaprine', '10mg', 'Once daily at night', '14 days', 'May cause drowsiness, take before bed'),
(80, 50, 'Ibuprofen', '400mg', 'As needed', '14 days', 'For pain, take with food'),
(81, 51, 'ORS Packets', '1 packet/L', 'As needed', '5 days', 'Mix with water, drink throughout day'),
(82, 51, 'Probiotic Capsules', '1 capsule', 'Once daily', '14 days', 'Take with food'),
(83, 52, 'Vitamin D3', '2000 IU', 'Once daily', '90 days', 'Take with meal containing fat'),
(84, 53, 'Multivitamin', '1 tablet', 'Once daily', '180 days', 'Take with breakfast'),
(85, 54, 'Calcium Carbonate', '600mg', 'Once daily', '180 days', 'Take with food'),
(86, 54, 'Vitamin D3', '1000 IU', 'Once daily', '180 days', 'Take with calcium'),
(87, 55, 'Amoxicillin', '250mg', 'Three times daily', '7 days', 'Take with food'),
(88, 55, 'Cough Syrup', '5ml', 'Three times daily', '7 days', 'Shake well before use'),
(89, 5, 'Amoxicillin', '250mg', 'Three times daily', '10 days', 'Complete full course'),
(90, 5, 'Ibuprofen', '100mg', 'As needed', '5 days', 'For pain, every 6-8 hours'),
(91, 58, 'Hydrocortisone Cream', '1%', 'Twice daily', '14 days', 'Apply thin layer'),
(92, 58, 'Cetirizine', '5mg', 'Once daily', '14 days', 'At bedtime'),
(93, 59, 'Albuterol Inhaler', '90mcg', '2 puffs as needed', '30 days', 'Use spacer, rinse mouth after use');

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

--
-- Dumping data for table `progress_notes`
--

INSERT INTO `progress_notes` (`id`, `patient_id`, `doctor_id`, `note_date`, `note_type`, `note_text`, `is_important`, `created_at`) VALUES
(1, 8, 3, '2026-03-15', 'observation', 'Patient responding well to antibiotics. Cough decreasing.', 0, '2026-03-15 00:38:22'),
(2, 13, 3, '2026-03-14', 'recommendation', 'Increase fluid intake and use humidifier at night', 1, '2026-03-15 00:38:22'),
(3, 15, 3, '2026-03-10', 'follow_up', 'Schedule next vaccination in 6 months', 1, '2026-03-15 00:38:22'),
(4, 18, 3, '2026-03-16', 'alert', 'Patient showed mild allergic reaction - monitor closely', 1, '2026-03-15 00:38:22'),
(5, 23, 3, '2026-03-18', 'observation', 'Asthma well-controlled with current treatment plan', 0, '2026-03-15 00:38:22');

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
(14, 'email_from_name', '', 'text', '2026-03-02 17:23:54', '2026-03-02 17:23:54'),
(21, 'about_hospital', 'Delthota Divisional Hospital is committed to providing quality healthcare services to our community with compassion and excellence.', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(22, 'facebook_url', 'https://facebook.com/delthotahospital', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(23, 'twitter_url', 'https://twitter.com/delthotahospital', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(24, 'instagram_url', 'https://instagram.com/delthotahospital', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(25, 'linkedin_url', 'https://linkedin.com/company/delthotahospital', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(26, 'currency', 'LKR', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(27, 'timezone', 'Asia/Colombo', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(28, 'date_format', 'd/m/Y', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43'),
(29, 'time_format', 'h:i A', 'text', '2026-03-15 00:05:43', '2026-03-15 00:05:43');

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
(20, 22, '2026-03-07', 'Sneezing', 'mild', '2 days', 'nose', 'Pollen', 'Medicine', 'Seasonal', '2026-03-09 14:58:06'),
(22, 101, '2026-01-03', 'Headache', 'moderate', '2 hours', 'head', 'stress', 'rest', 'After work', '2026-03-14 23:01:17'),
(23, 101, '2026-01-05', 'Fatigue', 'mild', '1 day', 'whole body', 'lack of sleep', 'coffee', 'Felt tired all day', '2026-03-14 23:01:17'),
(24, 101, '2026-01-12', 'Cough', 'mild', '2 days', 'chest', 'cold weather', 'warm water', 'Getting better', '2026-03-14 23:01:17'),
(25, 101, '2026-01-18', 'Joint pain', 'moderate', '3 hours', 'knee', 'walking', 'rest', 'After long walk', '2026-03-14 23:01:17'),
(26, 101, '2026-01-25', 'Headache', 'mild', '1 hour', 'head', 'screen time', 'break', '', '2026-03-14 23:01:17'),
(27, 101, '2026-02-03', 'Dizziness', 'moderate', '30 minutes', 'head', 'standing up fast', 'sitting', '', '2026-03-14 23:01:17'),
(28, 101, '2026-02-14', 'Back pain', 'mild', '2 hours', 'lower back', 'sitting long', 'stretching', '', '2026-03-14 23:01:17'),
(29, 101, '2026-02-22', 'Headache', 'severe', '4 hours', 'head', 'stress', 'medicine', 'Took paracetamol', '2026-03-14 23:01:17'),
(30, 101, '2026-03-05', 'Fatigue', 'mild', '1 day', 'whole body', 'busy week', 'rest', 'Better after sleep', '2026-03-14 23:01:17'),
(31, 17, '2026-01-12', 'Headache', 'mild', '2 hours', 'head', 'screen time', 'rest', 'After long study session', '2026-03-15 00:18:25'),
(32, 17, '2026-01-18', 'Fatigue', 'mild', '1 day', 'whole body', 'lack of sleep', 'coffee', 'Stayed up late', '2026-03-15 00:18:25'),
(33, 17, '2026-01-25', 'Neck pain', 'mild', '3 hours', 'neck', 'bad posture', 'stretching', 'From studying', '2026-03-15 00:18:25'),
(34, 17, '2026-02-05', 'Headache', 'moderate', '4 hours', 'head', 'stress', 'paracetamol', 'Exam stress', '2026-03-15 00:18:25'),
(35, 17, '2026-02-14', 'Back pain', 'mild', '2 hours', 'lower back', 'sitting', 'walking', 'Better after moving', '2026-03-15 00:18:25'),
(36, 17, '2026-02-22', 'Eye strain', 'mild', '1 day', 'eyes', 'phone screen', 'eye drops', 'Reduce screen time', '2026-03-15 00:18:25'),
(37, 17, '2026-03-03', 'Headache', 'mild', '1 hour', 'head', 'dehydration', 'water', 'Forgot to drink water', '2026-03-15 00:18:25'),
(38, 17, '2026-03-10', 'Fatigue', 'mild', '2 hours', 'whole body', 'intense exercise', 'rest', 'After long walk', '2026-03-15 00:18:25');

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
(1, 'admin', 'admin@hospital.lk', '$2y$10$L7nMa2VY/kT3bjukFy/9b.PEwNzkQJFVwdq/C34Ba3lZ/Z7VoH5Wu', 'System Administrator', '0771234567', 'Delthota', 'admin', 'default-avatar.png', 1, '2026-03-15 01:48:23', '2026-03-02 14:14:49', '2026-03-15 01:48:23', NULL),
(2, 'Doctor', 'Doctor@hospit.lk', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Dr.Doctor', '0771234567', 'Kandy', 'doctor', '', 1, '2026-03-06 13:18:05', '2026-03-02 14:14:49', '2026-03-15 00:29:08', NULL),
(3, 'dr_perera', 'dr.perera@hospital.lk', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Dr. Nimali Perera', '0772345678', 'Delthota', 'doctor', 'dr-perera-profile.jpg', 1, '2026-03-15 00:32:53', '2026-03-02 14:14:49', '2026-03-15 00:38:22', NULL),
(4, 'dr_fernando', 'dr.fernando@hospital.lk', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Dr. Priyantha Fernando', '0773456789', 'Gampola', 'doctor', 'doctor3.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-15 00:29:08', NULL),
(5, 'dr_bandara', 'dr.bandara@hospital.lk', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Dr. Malini Bandara', '0774567890', 'Kandy', 'doctor', 'doctor4.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-15 00:29:08', NULL),
(6, 'dr_jayawardena', 'dr.jayawardena@hospital.lk', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Dr. Sunil Jayawardena', '0775678901', 'Delthota', 'doctor', 'doctor5.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-15 00:29:08', NULL),
(7, 'dr_saman', 'dr.aman@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Saman Perera', '0711234567', '123 Main St, Delthota', 'patient', 'patient1.jpg', 1, '2026-03-03 18:41:37', '2026-03-02 14:14:49', '2026-03-14 23:12:28', NULL),
(8, 'nimali_f', 'nimali.f@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Nimali Fernando', '0722345678', '45 Lake Road, Delthota', 'patient', 'patient2.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-14 23:12:28', NULL),
(9, 'kamal_s', 'kamal.s@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Kamal Silva', '0773456789', '78 Temple Street, Delthota', 'patient', 'patient3.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-14 23:12:28', NULL),
(10, 'malini_d', 'malini.d@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Malini Dissanayake', '0764567890', '234 New Town, Delthota', 'patient', 'patient4.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-14 23:12:28', NULL),
(11, 'priyantha_w', 'priyantha.w@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Priyantha Wijesinghe', '0705678901', '567 Hill Street, Delthota', 'patient', 'patient5.jpg', 1, NULL, '2026-03-02 14:14:49', '2026-03-14 23:12:28', NULL),
(12, 'saman_perera', 'saman.perera@gmail.com', '$2y$10$eLnav38yKfsgKxXZGlFLBe2Z2z8CNUIvFzE4WbFHT0puZxWQV70W6', 'Saman Perera', '0711234567', '123, Main Street, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-15 00:11:14', NULL),
(13, 'admin2', 'admin2@gmail.com', '$2y$10$L7nMa2VY/kT3bjukFy/9b.PEwNzkQJFVwdq/C34Ba3lZ/Z7VoH5Wu', 'admin2', '0771111111', 'galaha', 'admin', 'default-avatar.png', 1, NULL, '2026-03-02 14:33:16', '2026-03-02 16:13:17', NULL),
(14, 'Saman', 'saman@gmail.com', '$2y$10$75E/JUC0BlPQpzzkWFyS4Og9AD9wyovos.Iy3WSgd9bkNjhRzlOEq', 'Saman', '0777777777', 'galaha', 'doctor', 'default-avatar.png', 1, '2026-03-14 23:32:01', '2026-03-02 14:44:07', '2026-03-15 00:29:08', NULL),
(15, 'Shashini', 'shashini@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Shashini Kaveesha', '0777777777', 'No.60, Kandy road, Galaha', 'patient', 'default-avatar.png', 1, NULL, '2026-03-03 23:31:54', '2026-03-14 23:12:28', NULL),
(17, 'udeshika', 'udeshika@gmail.com', '$2y$10$oYxh3XiBRNHC6zWtWDGKLugJJh7sAzWzrSAu3S7se9TPYPzY.qr66', 'Udeshika Kumari', '0777777777', 'No.25, Kandy road, Deltota', 'patient', 'default-avatar.png', 1, '2026-03-15 02:00:56', '2026-03-09 11:30:21', '2026-03-15 02:00:56', NULL),
(18, 'thilak_weerasinghe', 'thilak.w@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Thilak Weerasinghe', '0727890123', '123, Park Lane, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(19, 'kumari_ratnayake', 'kumari.r@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Kumari Ratnayake', '0778901234', '234, Lake Drive, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(20, 'sunil_gunaratne', 'sunil.g@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Sunil Gunaratne', '0769012345', '345, Temple Road, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(21, 'deepa_karunaratne', 'deepa.k@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Deepa Karunaratne', '0701234567', '456, Hill Top, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(22, 'nimal_jayawardena', 'nimal.j@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Nimal Jayawardena', '0712345678', '567, Valley Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(23, 'shirani_mendis', 'shirani.m@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Shirani Mendis', '0723456789', '678, Garden Lane, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(24, 'hemal_perera', 'hemal.p@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Hemal Perera', '0774567890', '789, Station Road, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(25, 'rohini_abeysekera', 'rohini.a@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Rohini Abeysekera', '0765678901', '890, Church Street, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(26, 'lal_ekanayake', 'lal.e@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Lal Ekanayake', '0706789012', '901, Market Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(27, 'mangala_amarasinghe', 'mangala.a@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Mangala Amarasinghe', '0717890123', '123, Lake Road, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(28, 'priyani_jayasuriya', 'priyani.j@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Priyani Jayasuriya', '0728901234', '234, Hill Street, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(29, 'upali_liyanage', 'upali.l@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Upali Liyanage', '0779012345', '345, River Side, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(30, 'chitra_senaratne', 'chitra.s@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Chitra Senaratne', '0761234567', '456, Park Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(31, 'palitha_herath', 'palitha.h@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Palitha Herath', '0702345678', '567, Temple Lane, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-09 14:51:59', '2026-03-14 23:12:28', NULL),
(101, 'udeshika_k', 'udeshika.k@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Udeshika Kumari', '0771234567', '123 Main Street, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2025-11-15 04:00:00', '2026-03-14 23:12:28', NULL),
(102, 'kasun_perera', 'kasun.p@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Kasun Perera', '0771122334', '123, Main Street, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(103, 'amali_silva', 'amali.s@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Amali Silva', '0722233445', '45, Lake Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(104, 'nuwan_fernando', 'nuwan.f@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Nuwan Fernando', '0773344556', '78, Temple Street, Delthota', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(105, 'chamari_ratnayake', 'chamari.r@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Chamari Ratnayake', '0764455667', '234, New Town, Nawalapitiya', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(106, 'tharaka_weerasinghe', 'tharaka.w@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Tharaka Weerasinghe', '0705566778', '567, Hill Street, Hatton', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(107, 'dilini_gunaratne', 'dilini.g@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Dilini Gunaratne', '0716677889', '890, Valley Road, Gampola', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(108, 'ruwan_jayasinghe', 'ruwan.j@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Ruwan Jayasinghe', '0727788990', '123, Park Lane, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(109, 'nadee_karunaratne', 'nadee.k@hotmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Nadee Karunaratne', '0778899001', '456, Garden Road, Peradeniya', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(110, 'chaminda_bandara', 'chaminda.b@gmail.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Chaminda Bandara', '0769900112', '789, Station Road, Nawalapitiya', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(111, 'sachini_mendis', 'sachini.m@yahoo.com', '$2y$10$xzTnGh.dT8ZZvqe1gH9jTeHTE50xheAgdmQ7dixpYLPlRk8XFRqJW', 'Sachini Mendis', '0701011122', '321, Lake Drive, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(112, 'dr_weerasinghe', 'dr.weerasinghe@hospital.lk', '$2y$10$n4IyyK2tK0sipDXVX.iJUOAPKwYD6D3KEKYQg0YCdx3nbWxFNAJKO', 'Dr. Anura Weerasinghe', '0771237890', 'Kandy', 'doctor', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(113, 'dr_gunaratne', 'dr.gunaratne@hospital.lk', '$2y$10$n4IyyK2tK0sipDXVX.iJUOAPKwYD6D3KEKYQg0YCdx3nbWxFNAJKO', 'Dr. Kamini Gunaratne', '0772348901', 'Gampola', 'doctor', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(114, 'dr_jayasuriya', 'dr.jayasuriya@hospital.lk', '$2y$10$n4IyyK2tK0sipDXVX.iJUOAPKwYD6D3KEKYQg0YCdx3nbWxFNAJKO', 'Dr. Priya Jayasuriya', '0773459012', 'Nawalapitiya', 'doctor', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(115, 'dr_ekanayake', 'dr.ekanayake@hospital.lk', '$2y$10$n4IyyK2tK0sipDXVX.iJUOAPKwYD6D3KEKYQg0YCdx3nbWxFNAJKO', 'Dr. Thusitha Ekanayake', '0774560123', 'Hatton', 'doctor', 'default-avatar.png', 1, NULL, '2026-03-15 00:48:03', '2026-03-15 00:48:03', NULL),
(116, 'john_doe', 'john@example.com', '$2y$10$YourHashedPasswordHere', 'John Doe', '0771234567', '123 Main St, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-01-15 05:00:00', '2026-03-15 01:57:26', NULL),
(117, 'jane_smith', 'jane@example.com', '$2y$10$YourHashedPasswordHere', 'Jane Smith', '0772345678', '45 Lake Road, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-01-20 08:45:00', '2026-03-15 01:57:26', NULL),
(118, 'mike_wilson', 'mike@example.com', '$2y$10$YourHashedPasswordHere', 'Mike Wilson', '0773456789', '78 Temple St, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-02-01 04:15:00', '2026-03-15 01:57:26', NULL),
(119, 'sarah_johnson', 'sarah@example.com', '$2y$10$YourHashedPasswordHere', 'Sarah Johnson', '0774567890', '234 New Town, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-02-10 05:50:00', '2026-03-15 01:57:26', NULL),
(120, 'david_brown', 'david@example.com', '$2y$10$YourHashedPasswordHere', 'David Brown', '0775678901', '567 Hill St, Kandy', 'patient', 'default-avatar.png', 1, NULL, '2026-02-15 11:00:00', '2026-03-15 01:57:26', NULL);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `health_alerts`
--
ALTER TABLE `health_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `health_goals`
--
ALTER TABLE `health_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `health_predictions`
--
ALTER TABLE `health_predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `medication_tracker`
--
ALTER TABLE `medication_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `patient_progress`
--
ALTER TABLE `patient_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `prescription_items`
--
ALTER TABLE `prescription_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `progress_notes`
--
ALTER TABLE `progress_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `site_content`
--
ALTER TABLE `site_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `symptom_tracker`
--
ALTER TABLE `symptom_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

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
