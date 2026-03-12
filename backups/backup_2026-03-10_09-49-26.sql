-- Database Backup
-- Generated: 2026-03-10 09:49:26
-- Database: hospital_db



CREATE TABLE `achievement_badges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `badge_name` varchar(100) NOT NULL,
  `badge_icon` varchar(50) DEFAULT NULL,
  `badge_color` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `achieved_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `achievement_badges_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO achievement_badges VALUES('1', '7', 'Goal Achieved: aaa', 'fa-trophy', '#10b981', 'You achieved your health goal!', '2026-03-04', '2026-03-04 00:12:21');
INSERT INTO achievement_badges VALUES('2', '7', 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-03-04', '2026-03-04 01:11:26');
INSERT INTO achievement_badges VALUES('3', '7', 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading', '2026-03-04', '2026-03-04 03:14:59');
INSERT INTO achievement_badges VALUES('4', '8', 'Weekly Warrior', 'fa-calendar-week', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-02-27', '2026-03-04 03:14:59');
INSERT INTO achievement_badges VALUES('5', '7', 'Medication Master', 'fa-pills', '#8b5cf6', '90% medication adherence', '2026-03-04', '2026-03-04 04:08:18');
INSERT INTO achievement_badges VALUES('6', '12', 'First Steps', 'fa-footstep', '#10b981', 'Logged first health reading', '2026-02-16', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('7', '13', 'Medication Master', 'fa-pills', '#8b5cf6', '90% medication adherence for 30 days', '2026-03-01', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('8', '14', 'Consistent Tracker', 'fa-calendar-check', '#3b82f6', 'Logged health data for 7 consecutive days', '2026-03-10', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('9', '18', 'Goal Getter', 'fa-bullseye', '#84cc16', 'Achieved exercise goal', '2026-03-05', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('10', '22', 'Health Starter', 'fa-heart', '#10b981', 'Started health tracking', '2026-03-01', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('11', '12', 'Active Tracker', 'fa-chart-line', '#f59e0b', 'Logged 10 health readings', '2026-03-10', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('12', '14', 'BP Monitor', 'fa-heartbeat', '#ef4444', 'Tracked blood pressure for 2 weeks', '2026-03-12', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('13', '26', 'Weight Watcher', 'fa-weight-scale', '#10b981', 'Started weight loss journey', '2026-03-12', '2026-03-09 20:27:53');
INSERT INTO achievement_badges VALUES('14', '17', 'Health Starter', 'fa-footstep', '#10b981', 'Started health journey', '2025-12-05', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('15', '17', 'Consistent Tracker', 'fa-calendar-check', '#3b82f6', 'Logged health for 30 days', '2026-01-15', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('16', '17', 'BP Champion', 'fa-heartbeat', '#ef4444', 'Blood pressure normalized', '2026-02-15', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('17', '17', '10K Club', 'fa-shoe-prints', '#f59e0b', '10,000 steps daily', '2026-02-20', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('18', '17', 'Medication Master', 'fa-pills', '#8b5cf6', '100% adherence for 30 days', '2026-02-28', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('19', '17', 'Sleep Champion', 'fa-bed', '#6366f1', '8+ hours sleep for 30 days', '2026-02-28', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('20', '17', 'Weight Warrior', 'fa-weight-scale', '#10b981', 'Lost 4.5 kg', '2026-03-01', '2026-03-09 20:37:33');
INSERT INTO achievement_badges VALUES('21', '17', 'Dedicated Tracker', 'fa-crown', '#8b5cf6', '50 health logs', '2026-03-05', '2026-03-09 20:37:33');


CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO activity_logs VALUES('1', '1', 'User logged in', '192.168.1.100', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('2', '2', 'Viewed appointments', '192.168.1.101', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('3', '7', 'Booked appointment', '192.168.1.102', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('4', '1', 'Added new doctor', '192.168.1.100', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('5', '3', 'Updated medical record', '192.168.1.103', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('6', '', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:48:51');
INSERT INTO activity_logs VALUES('7', '', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:50:21');
INSERT INTO activity_logs VALUES('8', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:12:25');
INSERT INTO activity_logs VALUES('9', '1', 'Updated user: admin2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:13:17');
INSERT INTO activity_logs VALUES('10', '1', 'Created new user: Saman', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:14:07');
INSERT INTO activity_logs VALUES('11', '1', 'Changed role for user Saman from patient to doctor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:14:25');
INSERT INTO activity_logs VALUES('12', '1', 'Added new department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:59:56');
INSERT INTO activity_logs VALUES('13', '1', 'Assigned head to department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:00:14');
INSERT INTO activity_logs VALUES('14', '1', 'Deleted department ID: 9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:00:32');
INSERT INTO activity_logs VALUES('15', '1', 'Created database backup: backup_2026-03-02_21-27-07.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:27:07');
INSERT INTO activity_logs VALUES('16', '1', 'Created medical records backup: medical_records_backup_2026-03-02_22-09-42.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 22:09:42');
INSERT INTO activity_logs VALUES('17', '1', 'Created medical records backup: medical_records_backup_2026-03-02_22-24-04.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 22:24:04');
INSERT INTO activity_logs VALUES('18', '1', 'Updated email settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 22:53:54');
INSERT INTO activity_logs VALUES('19', '1', 'Updated schedule for doctor: Dr. Kumara Silva', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 23:45:28');
INSERT INTO activity_logs VALUES('20', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 00:13:12');
INSERT INTO activity_logs VALUES('21', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 00:23:00');
INSERT INTO activity_logs VALUES('22', '2', 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 00:52:30');
INSERT INTO activity_logs VALUES('23', '2', 'Updated profile information', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 00:55:01');
INSERT INTO activity_logs VALUES('24', '2', 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 00:56:38');
INSERT INTO activity_logs VALUES('25', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 01:03:25');
INSERT INTO activity_logs VALUES('26', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 01:27:17');
INSERT INTO activity_logs VALUES('27', '7', 'Booked appointment #7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 01:28:06');
INSERT INTO activity_logs VALUES('28', '7', 'Booked appointment #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 01:35:45');
INSERT INTO activity_logs VALUES('29', '7', 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 01:58:54');
INSERT INTO activity_logs VALUES('30', '7', 'Submitted feedback for doctor ID: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 02:03:47');
INSERT INTO activity_logs VALUES('31', '7', 'Booked appointment #9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 02:49:39');
INSERT INTO activity_logs VALUES('32', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:06:30');
INSERT INTO activity_logs VALUES('33', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:07:45');
INSERT INTO activity_logs VALUES('34', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:08:34');
INSERT INTO activity_logs VALUES('35', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:09:37');
INSERT INTO activity_logs VALUES('36', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:11:32');
INSERT INTO activity_logs VALUES('37', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:11:53');
INSERT INTO activity_logs VALUES('38', '2', 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:12:36');
INSERT INTO activity_logs VALUES('39', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:12:51');
INSERT INTO activity_logs VALUES('40', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:13:11');
INSERT INTO activity_logs VALUES('41', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 03:17:10');
INSERT INTO activity_logs VALUES('42', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 14:32:15');
INSERT INTO activity_logs VALUES('43', '7', 'Booked appointment #10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 14:36:50');
INSERT INTO activity_logs VALUES('44', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:16:17');
INSERT INTO activity_logs VALUES('45', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:16:45');
INSERT INTO activity_logs VALUES('46', '2', 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:21:22');
INSERT INTO activity_logs VALUES('47', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:24:22');
INSERT INTO activity_logs VALUES('48', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:24:42');
INSERT INTO activity_logs VALUES('49', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:45:11');
INSERT INTO activity_logs VALUES('50', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 15:45:54');
INSERT INTO activity_logs VALUES('51', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 20:38:02');
INSERT INTO activity_logs VALUES('52', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 23:39:50');
INSERT INTO activity_logs VALUES('53', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 00:11:37');
INSERT INTO activity_logs VALUES('54', '7', 'Booked appointment #11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 02:05:21');
INSERT INTO activity_logs VALUES('55', '7', 'Rescheduled appointment #6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 02:05:56');
INSERT INTO activity_logs VALUES('56', '7', 'Booked appointment #12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 03:42:07');
INSERT INTO activity_logs VALUES('57', '7', 'Cancelled appointment #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 03:42:23');
INSERT INTO activity_logs VALUES('58', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 04:40:02');
INSERT INTO activity_logs VALUES('59', '', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 05:52:17');
INSERT INTO activity_logs VALUES('60', '', 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 05:55:59');
INSERT INTO activity_logs VALUES('61', '', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 06:21:35');
INSERT INTO activity_logs VALUES('62', '', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 08:52:59');
INSERT INTO activity_logs VALUES('63', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 17:52:21');
INSERT INTO activity_logs VALUES('64', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 18:22:48');
INSERT INTO activity_logs VALUES('65', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 18:48:05');
INSERT INTO activity_logs VALUES('66', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 17:03:58');
INSERT INTO activity_logs VALUES('67', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 17:06:30');
INSERT INTO activity_logs VALUES('68', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 17:10:06');
INSERT INTO activity_logs VALUES('69', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 17:12:15');
INSERT INTO activity_logs VALUES('70', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:06:33');
INSERT INTO activity_logs VALUES('71', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:07:25');
INSERT INTO activity_logs VALUES('72', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:09:51');
INSERT INTO activity_logs VALUES('73', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:10:13');
INSERT INTO activity_logs VALUES('74', '17', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:10:54');
INSERT INTO activity_logs VALUES('75', '17', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:12:07');
INSERT INTO activity_logs VALUES('76', '17', 'Password reset completed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:12:49');
INSERT INTO activity_logs VALUES('77', '17', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:13:24');
INSERT INTO activity_logs VALUES('78', '17', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:13:46');
INSERT INTO activity_logs VALUES('79', '17', 'Password reset completed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:14:14');
INSERT INTO activity_logs VALUES('80', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:15:32');
INSERT INTO activity_logs VALUES('81', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:52:54');
INSERT INTO activity_logs VALUES('82', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 19:57:40');
INSERT INTO activity_logs VALUES('83', '17', 'Booked appointment #13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 20:02:59');
INSERT INTO activity_logs VALUES('84', '17', 'Rescheduled appointment #13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 20:04:24');
INSERT INTO activity_logs VALUES('85', '17', 'Booked appointment #14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 20:06:49');
INSERT INTO activity_logs VALUES('86', '17', 'Booked appointment #15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 20:09:22');
INSERT INTO activity_logs VALUES('87', '12', 'User logged in', '192.168.1.105', '', '2026-03-09 15:27:28');
INSERT INTO activity_logs VALUES('88', '12', 'Booked appointment', '192.168.1.105', '', '2026-03-09 16:27:28');
INSERT INTO activity_logs VALUES('89', '12', 'Viewed medical history', '192.168.1.105', '', '2026-03-09 17:27:28');
INSERT INTO activity_logs VALUES('90', '2', 'User logged in', '192.168.1.110', '', '2026-03-09 14:27:28');
INSERT INTO activity_logs VALUES('91', '2', 'Confirmed appointment', '192.168.1.110', '', '2026-03-09 15:27:28');
INSERT INTO activity_logs VALUES('92', '2', 'Added medical record', '192.168.1.110', '', '2026-03-09 16:27:28');
INSERT INTO activity_logs VALUES('93', '1', 'User logged in', '192.168.1.100', '', '2026-03-09 12:27:28');
INSERT INTO activity_logs VALUES('94', '1', 'Viewed users list', '192.168.1.100', '', '2026-03-09 13:27:28');
INSERT INTO activity_logs VALUES('95', '1', 'Generated report', '192.168.1.100', '', '2026-03-09 14:27:28');
INSERT INTO activity_logs VALUES('96', '13', 'User logged in', '192.168.1.115', '', '2026-03-09 17:27:28');
INSERT INTO activity_logs VALUES('97', '13', 'Viewed prescriptions', '192.168.1.115', '', '2026-03-09 18:27:28');
INSERT INTO activity_logs VALUES('98', '3', 'User logged in', '192.168.1.120', '', '2026-03-09 16:27:28');
INSERT INTO activity_logs VALUES('99', '3', 'Added prescription', '192.168.1.120', '', '2026-03-09 17:27:28');
INSERT INTO activity_logs VALUES('100', '14', 'User logged in', '192.168.1.125', '', '2026-03-09 18:27:28');
INSERT INTO activity_logs VALUES('101', '14', 'Updated profile', '192.168.1.125', '', '2026-03-09 19:27:28');
INSERT INTO activity_logs VALUES('102', '17', 'Booked appointment #54', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 21:14:27');
INSERT INTO activity_logs VALUES('103', '17', 'Booked appointment #55', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 21:26:29');
INSERT INTO activity_logs VALUES('104', '17', 'Rescheduled appointment #51', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 21:28:24');
INSERT INTO activity_logs VALUES('105', '17', 'Cancelled appointment #53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 21:30:51');
INSERT INTO activity_logs VALUES('106', '17', 'Rescheduled appointment #52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 21:54:16');
INSERT INTO activity_logs VALUES('107', '17', 'Rescheduled appointment #51', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 22:34:37');
INSERT INTO activity_logs VALUES('108', '17', 'Updated profile information', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 00:30:06');
INSERT INTO activity_logs VALUES('109', '17', 'Changed password', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 00:35:25');
INSERT INTO activity_logs VALUES('110', '17', 'Changed password', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 00:36:49');
INSERT INTO activity_logs VALUES('111', '17', 'Submitted feedback for doctor ID: 6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 00:42:18');
INSERT INTO activity_logs VALUES('112', '17', 'Marked all notifications as read', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 01:03:58');
INSERT INTO activity_logs VALUES('113', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 02:35:46');
INSERT INTO activity_logs VALUES('114', '100', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 02:58:09');
INSERT INTO activity_logs VALUES('115', '100', 'Password reset requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 02:58:41');
INSERT INTO activity_logs VALUES('116', '100', 'Password reset completed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 02:59:42');
INSERT INTO activity_logs VALUES('117', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 03:02:56');
INSERT INTO activity_logs VALUES('118', '17', 'Booked appointment #56', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 03:29:30');
INSERT INTO activity_logs VALUES('119', '17', 'Booked appointment #57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 04:32:13');
INSERT INTO activity_logs VALUES('120', '17', 'Booked appointment #58', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 04:32:59');
INSERT INTO activity_logs VALUES('121', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:08:46');
INSERT INTO activity_logs VALUES('122', '17', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:09:49');
INSERT INTO activity_logs VALUES('123', '17', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:09:57');
INSERT INTO activity_logs VALUES('124', '7', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:14:10');
INSERT INTO activity_logs VALUES('125', '7', 'Updated availability schedule', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:22:55');
INSERT INTO activity_logs VALUES('126', '7', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:24:31');
INSERT INTO activity_logs VALUES('127', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 06:24:46');
INSERT INTO activity_logs VALUES('128', '1', 'Created new user: chathuni', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:34:56');
INSERT INTO activity_logs VALUES('129', '1', 'Updated user: chathuni', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:37:42');
INSERT INTO activity_logs VALUES('130', '1', 'Deleted patient: Chathuni', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:40:45');
INSERT INTO activity_logs VALUES('131', '1', 'Changed role for user kumari_ratnayake from patient to doctor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:44:52');
INSERT INTO activity_logs VALUES('132', '1', 'Changed role for user kumari_ratnayake from doctor to patient', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:45:22');
INSERT INTO activity_logs VALUES('133', '1', 'Added new doctor: Dr.Aruni Chathumika', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:50:48');
INSERT INTO activity_logs VALUES('134', '1', 'Assigned department to doctor: Dr.Aruni Chathumika', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:53:14');
INSERT INTO activity_logs VALUES('135', '1', 'Assigned head to department: Cardiology', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:54:02');
INSERT INTO activity_logs VALUES('136', '1', 'Assigned head to department: Cardiology', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 08:54:09');
INSERT INTO activity_logs VALUES('137', '1', 'Updated appointment #43', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 09:06:39');
INSERT INTO activity_logs VALUES('138', '1', 'Added new department: ABC', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 09:12:38');
INSERT INTO activity_logs VALUES('139', '1', 'Assigned head to department: Cardiology', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 09:33:25');
INSERT INTO activity_logs VALUES('140', '1', 'Created database backup: backup_2026-03-10_09-49-01.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 09:49:02');
INSERT INTO activity_logs VALUES('141', '1', 'Created database backup: backup_2026-03-10_09-49-11.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 09:49:11');


CREATE TABLE `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `symptoms` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO appointments VALUES('1', '7', '2', '2026-03-15', '10:00:00', 'completed', 'Fever, headache for 2 days', 'Prescribed paracetamol and rest', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('2', '8', '3', '2026-03-16', '14:30:00', 'confirmed', 'Cough and cold', 'Follow up in 3 days', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('3', '9', '4', '2026-03-17', '09:15:00', 'pending', 'Chest pain occasionally', 'ECG scheduled', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('4', '10', '5', '2026-03-18', '11:00:00', 'confirmed', 'Knee pain', 'X-ray requested', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('5', '11', '6', '2026-03-19', '15:30:00', 'pending', 'Skin rash', 'Allergy test recommended', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('6', '7', '3', '2026-03-19', '14:30:00', 'pending', 'Child fever', '', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('7', '7', '5', '2026-03-14', '10:30:00', 'pending', 'head ache', '', '2026-03-03 01:28:06');
INSERT INTO appointments VALUES('8', '7', '4', '2026-03-20', '10:30:00', 'cancelled', '', '', '2026-03-03 01:35:45');
INSERT INTO appointments VALUES('9', '7', '4', '2026-03-05', '10:30:00', 'pending', '', '', '2026-03-03 02:49:39');
INSERT INTO appointments VALUES('10', '7', '4', '2026-03-03', '10:30:00', 'pending', '', '', '2026-03-03 14:36:50');
INSERT INTO appointments VALUES('11', '7', '2', '2026-03-06', '14:30:00', 'pending', '', '', '2026-03-04 02:05:21');
INSERT INTO appointments VALUES('12', '7', '6', '2026-03-14', '10:30:00', 'pending', '', '', '2026-03-04 03:42:07');
INSERT INTO appointments VALUES('13', '17', '6', '2026-03-12', '11:00:00', 'pending', '', '', '2026-03-09 20:02:59');
INSERT INTO appointments VALUES('14', '17', '4', '2026-03-10', '10:30:00', 'pending', '', '', '2026-03-09 20:06:49');
INSERT INTO appointments VALUES('15', '17', '5', '2026-03-19', '09:30:00', 'pending', '', '', '2026-03-09 20:09:22');
INSERT INTO appointments VALUES('16', '12', '2', '2026-03-15', '09:00:00', 'completed', 'Fever and headache for 3 days', 'Prescribed paracetamol and rest', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('17', '13', '3', '2026-03-15', '10:30:00', 'completed', 'Child has cough and runny nose', 'Prescribed cough syrup', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('18', '14', '4', '2026-03-15', '14:00:00', 'confirmed', 'Chest pain occasionally', 'ECG scheduled for next week', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('19', '15', '5', '2026-03-16', '09:30:00', 'confirmed', 'Knee pain after running', 'X-ray requested', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('20', '17', '7', '2026-03-16', '15:30:00', 'pending', 'Regular checkup', '', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('21', '18', '8', '2026-03-17', '09:00:00', 'confirmed', 'Frequent headaches', 'MRI scheduled', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('22', '19', '9', '2026-03-17', '11:30:00', 'completed', 'Eye irritation', 'Prescribed eye drops', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('23', '20', '10', '2026-03-17', '14:30:00', 'confirmed', 'Ear pain', 'Antibiotics prescribed', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('24', '21', '11', '2026-03-18', '10:00:00', 'pending', 'Toothache', 'X-ray needed', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('25', '22', '2', '2026-03-18', '11:30:00', 'confirmed', 'Blood pressure check', 'Medication adjusted', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('26', '23', '3', '2026-03-18', '15:00:00', 'pending', 'Child vaccination', '', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('27', '24', '4', '2026-03-19', '09:30:00', 'confirmed', 'Heart palpitations', 'Holter monitor recommended', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('28', '25', '5', '2026-03-19', '14:00:00', 'pending', 'Back pain', 'Physiotherapy recommended', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('29', '26', '6', '2026-03-19', '15:30:00', 'pending', 'Acne treatment', 'Prescribed topical cream', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('30', '27', '7', '2026-03-20', '09:00:00', 'confirmed', 'Pregnancy checkup', 'Ultrasound scheduled', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('31', '28', '8', '2026-03-20', '11:00:00', 'pending', 'Numbness in hands', 'Nerve conduction study', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('32', '29', '9', '2026-03-20', '14:30:00', 'pending', 'Blurry vision', 'Eye exam needed', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('33', '30', '10', '2026-03-21', '10:00:00', 'pending', 'Sinus infection', 'Prescribed antibiotics', '2026-03-09 20:23:43');
INSERT INTO appointments VALUES('35', '12', '3', '2026-04-01', '09:30:00', 'pending', 'Child fever', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('36', '13', '4', '2026-04-01', '11:00:00', 'pending', 'Chest discomfort', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('37', '14', '5', '2026-04-02', '10:30:00', 'pending', 'Joint pain', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('38', '15', '6', '2026-04-02', '14:00:00', 'pending', 'Skin allergy', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('39', '17', '7', '2026-04-03', '15:00:00', 'pending', 'Women\'s health', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('40', '18', '8', '2026-04-04', '10:00:00', 'pending', 'Migraine', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('41', '19', '9', '2026-04-04', '11:30:00', 'pending', 'Eye checkup', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('42', '20', '10', '2026-04-05', '14:30:00', 'pending', 'Ear infection', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('43', '21', '5', '2026-04-05', '16:00:00', 'confirmed', 'Tooth sensitivity', '', '2026-03-09 20:24:44');
INSERT INTO appointments VALUES('45', '17', '2', '2025-12-05', '10:30:00', 'completed', 'Headache, fatigue', 'BP elevated, advised lifestyle changes', '2025-11-20 09:00:00');
INSERT INTO appointments VALUES('46', '17', '6', '2025-12-20', '14:00:00', 'completed', 'Skin rash on arms', 'Allergic reaction - prescribed cream', '2025-12-01 10:30:00');
INSERT INTO appointments VALUES('47', '17', '2', '2026-01-15', '11:00:00', 'completed', 'Follow-up BP check', 'BP improving - 128/84', '2026-01-05 14:15:00');
INSERT INTO appointments VALUES('48', '17', '2', '2026-02-10', '09:30:00', 'completed', 'Monthly checkup', 'BP normal - 118/78', '2026-01-25 11:45:00');
INSERT INTO appointments VALUES('49', '17', '2', '2026-03-05', '15:00:00', 'completed', 'Progress review', 'BP perfect - 114/74', '2026-02-20 16:30:00');
INSERT INTO appointments VALUES('50', '17', '2', '2026-03-20', '10:00:00', 'confirmed', 'Regular checkup', '', '2026-03-01 09:00:00');
INSERT INTO appointments VALUES('51', '17', '6', '2026-03-25', '14:00:00', 'pending', 'Skin follow-up', '', '2026-03-05 11:20:00');
INSERT INTO appointments VALUES('52', '17', '2', '2026-03-18', '11:00:00', 'pending', 'Quarterly review', '', '2026-03-08 13:45:00');
INSERT INTO appointments VALUES('53', '17', '2', '2026-05-15', '09:00:00', 'cancelled', 'Regular checkup', '', '2026-03-09 10:15:00');
INSERT INTO appointments VALUES('54', '17', '7', '2026-03-20', '10:00:00', 'pending', '', '', '2026-03-09 21:14:27');
INSERT INTO appointments VALUES('55', '17', '4', '2026-03-12', '12:00:00', 'pending', '', '', '2026-03-09 21:26:29');
INSERT INTO appointments VALUES('56', '17', '4', '2026-03-12', '14:00:00', 'pending', '', '', '2026-03-10 03:29:30');
INSERT INTO appointments VALUES('57', '17', '4', '2026-03-12', '10:00:00', 'pending', '', '', '2026-03-10 04:32:13');
INSERT INTO appointments VALUES('58', '17', '4', '2026-03-26', '09:30:00', 'pending', '', '', '2026-03-10 04:32:59');


CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO blog_posts VALUES('1', '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', '4', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('2', 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', '3', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('3', 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', '2', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('4', 'Skin Care in Summer', 'Protect your skin during hot summer months with these tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', '6', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('5', 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', '5', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('6', '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips from our cardiologists...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', '4', 'published', '245', '2026-02-17 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('7', 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases. Here\'s what every parent should know...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', '3', 'published', '189', '2026-02-19 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('8', 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes. Learn about natural approaches...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', '2', 'published', '320', '2026-02-22 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('9', 'Skin Care in Summer', 'Protect your skin during hot summer months with these dermatologist-approved tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', '6', 'published', '156', '2026-02-25 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('10', 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis. Here are the best exercises...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', '5', 'published', '178', '2026-02-27 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('11', 'Mental Health Awareness', 'Taking care of your mental health is just as important as physical health. Learn to recognize signs of stress...', 'Understanding and managing mental health.', 'mental-health.jpg', 'Psychiatry', '12', 'published', '210', '2026-03-01 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('12', 'Pregnancy Nutrition Guide', 'Proper nutrition during pregnancy is essential for mother and baby. Here\'s what to eat and what to avoid...', 'Essential nutrition tips for expecting mothers.', 'pregnancy.jpg', 'Gynecology', '7', 'published', '267', '2026-03-04 20:29:00', '2026-03-09 20:29:00');
INSERT INTO blog_posts VALUES('13', 'Common Eye Problems', 'Learn about common eye conditions and when to see an ophthalmologist...', 'Understanding eye health issues.', 'eye-health.jpg', 'Ophthalmology', '9', 'published', '134', '2026-03-06 20:29:00', '2026-03-09 20:29:00');


CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `replied` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO contact_messages VALUES('1', 'Saman', 'saman@gmail.com', '0777777777', 'about the eye clinic', 'when the eye clinic shedule', '0', '0', '2026-03-03 03:22:32');
INSERT INTO contact_messages VALUES('2', 'Saman Perera', 'saman.perera@gmail.com', '0711234567', 'Appointment Inquiry', 'I would like to know if Dr. Weerasinghe is available next Monday?', '1', '1', '2026-02-27 20:29:23');
INSERT INTO contact_messages VALUES('3', 'Nimali Fernando', 'nimali.f@yahoo.com', '0722345678', 'Billing Question', 'I need help understanding my recent bill. Can someone call me?', '1', '0', '2026-03-01 20:29:23');
INSERT INTO contact_messages VALUES('4', 'Kamal Silva', 'kamal.silva@gmail.com', '0773456789', 'Medical Records', 'How can I get a copy of my medical records?', '0', '0', '2026-03-04 20:29:23');
INSERT INTO contact_messages VALUES('5', 'Malini Dissanayake', 'malini.d@hotmail.com', '0764567890', 'Feedback', 'Excellent service at your hospital. Thank you!', '0', '0', '2026-03-05 20:29:23');
INSERT INTO contact_messages VALUES('6', 'Priyantha Wijesinghe', 'priyantha.w@gmail.com', '0705678901', 'Appointment Cancellation', 'I need to cancel my appointment on March 20th.', '1', '1', '2026-03-06 20:29:23');
INSERT INTO contact_messages VALUES('7', 'Chamari Bandara', 'chamari.b@yahoo.com', '0716789012', 'Prescription Refill', 'Need to refill my medication. Please advise.', '0', '0', '2026-03-07 20:29:23');
INSERT INTO contact_messages VALUES('8', 'Thilak Weerasinghe', 'thilak.w@gmail.com', '0727890123', 'Insurance Question', 'Do you accept XYZ Insurance?', '0', '0', '2026-03-08 20:29:23');
INSERT INTO contact_messages VALUES('9', 'Kumari Ratnayake', 'kumari.r@hotmail.com', '0778901234', 'Thank You', 'Thank you to Dr. Gunaratne for the excellent care!', '0', '0', '2026-03-09 20:29:23');


CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `head_doctor_id` int(11) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `head_doctor_id` (`head_doctor_id`),
  CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`head_doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO departments VALUES('1', 'General Medicine', 'General medical consultations and treatments for all ages', '', 'fa-stethoscope', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('2', 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', '', 'fa-child', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('3', 'Cardiology', 'Diagnosis and treatment of heart-related conditions', '4', 'fa-heartbeat', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('4', 'Orthopedics', 'Treatment of bone, joint, and muscle problems', '', 'fa-bone', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('5', 'Dermatology', 'Skin, hair, and nail care and treatment', '', 'fa-allergies', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('6', 'Gynecology', 'Women\'s health and reproductive system care', '', 'fa-female', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('7', 'Neurology', 'Treatment of nervous system disorders', '', 'fa-brain', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('8', 'Ophthalmology', 'Eye care and vision treatment', '', 'fa-eye', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('9', 'ENT', 'Ear, Nose, and Throat specialist care', '', 'fa-ear-deaf', '2026-03-09 20:20:14');
INSERT INTO departments VALUES('10', 'General Medicine', 'General medical consultations and treatments for all ages', '', 'fa-stethoscope', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('11', 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', '', 'fa-child', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('12', 'Cardiology', 'Diagnosis and treatment of heart-related conditions', '', 'fa-heartbeat', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('13', 'Orthopedics', 'Treatment of bone, joint, and muscle problems', '', 'fa-bone', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('14', 'Dermatology', 'Skin, hair, and nail care and treatment', '', 'fa-allergies', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('15', 'Gynecology', 'Women\'s health and reproductive system care', '', 'fa-female', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('16', 'Neurology', 'Treatment of nervous system disorders', '', 'fa-brain', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('17', 'Ophthalmology', 'Eye care and vision treatment', '', 'fa-eye', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('18', 'Dentistry', 'Dental care and oral health', '', 'fa-tooth', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('19', 'ENT', 'Ear, Nose and Throat specialist', '', 'fa-ear-listen', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('20', 'Psychiatry', 'Mental health and emotional well-being', '', 'fa-brain', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('21', 'Physiotherapy', 'Physical therapy and rehabilitation', '', 'fa-person-walking', '2026-03-09 20:11:30');
INSERT INTO departments VALUES('22', 'General Medicine', 'General medical consultations and treatments for all ages', '', 'fa-stethoscope', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('23', 'Cardiology', 'Diagnosis and treatment of heart-related conditions', '', 'fa-heartbeat', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('24', 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', '', 'fa-child', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('25', 'Orthopedics', 'Treatment of bone, joint, and muscle problems', '', 'fa-bone', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('26', 'Dermatology', 'Skin, hair, and nail care and treatment', '', 'fa-allergies', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('27', 'Gynecology', 'Women\'s health and reproductive system care', '', 'fa-female', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('28', 'Neurology', 'Treatment of nervous system disorders', '', 'fa-brain', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('29', 'Ophthalmology', 'Eye care and vision treatment', '', 'fa-eye', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('30', 'ENT', 'Ear, Nose, and Throat specialist care', '', 'fa-ear-deaf', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('31', 'Dentistry', 'Dental care and oral health', '', 'fa-tooth', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('32', 'Psychiatry', 'Mental health and emotional well-being', '', 'fa-brain', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('33', 'Oncology', 'Cancer diagnosis and treatment', '', 'fa-ribbon', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('34', 'Nephrology', 'Kidney care and dialysis', '', 'fa-kidneys', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('35', 'Pulmonology', 'Respiratory and lung care', '', 'fa-lungs', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('36', 'Endocrinology', 'Hormone and diabetes care', '', 'fa-droplet', '2026-03-09 20:16:02');
INSERT INTO departments VALUES('37', 'ABC', 'AAAAAA', '', 'fa-building', '2026-03-10 09:12:38');


;

INSERT INTO doctor_patient_summary VALUES('2', '7', 'Saman Perera', '2026-03-15', '120.0', '75.0', '73.5', '70.0', '4', '0');
INSERT INTO doctor_patient_summary VALUES('2', '12', 'Saman Perera', '2026-02-16', '118.0', '78.0', '80.0', '70.0', '1', '0');
INSERT INTO doctor_patient_summary VALUES('2', '17', 'Udeshika Kumari', '2026-03-08', '121.9', '79.8', '72.7', '70.4', '42', '0');
INSERT INTO doctor_patient_summary VALUES('2', '22', 'Nimal Jayawardena', '2026-03-08', '126.5', '81.0', '69.0', '81.8', '2', '0');
INSERT INTO doctor_patient_summary VALUES('3', '7', 'Saman Perera', '2026-03-15', '120.0', '75.0', '73.5', '70.0', '2', '0');
INSERT INTO doctor_patient_summary VALUES('3', '8', 'Nimali Fernando', '2026-03-10', '118.0', '78.0', '80.0', '62.5', '1', '0');
INSERT INTO doctor_patient_summary VALUES('3', '12', 'Saman Perera', '2026-02-16', '118.0', '78.0', '80.0', '70.0', '1', '0');
INSERT INTO doctor_patient_summary VALUES('3', '13', 'admin2', '2026-02-19', '110.0', '70.0', '90.0', '58.0', '1', '1');
INSERT INTO doctor_patient_summary VALUES('3', '23', 'Shirani Mendis', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('4', '7', 'Saman Perera', '2026-03-15', '120.0', '75.0', '73.5', '70.0', '6', '0');
INSERT INTO doctor_patient_summary VALUES('4', '9', 'Kamal Silva', '2026-03-15', '135.0', '85.7', '76.0', '75.0', '3', '0');
INSERT INTO doctor_patient_summary VALUES('4', '13', 'admin2', '2026-02-19', '110.0', '70.0', '90.0', '58.0', '1', '1');
INSERT INTO doctor_patient_summary VALUES('4', '14', 'Saman', '2026-03-13', '140.0', '86.8', '75.0', '75.1', '4', '1');
INSERT INTO doctor_patient_summary VALUES('4', '17', 'Udeshika Kumari', '2026-03-08', '121.9', '79.8', '72.7', '70.4', '30', '0');
INSERT INTO doctor_patient_summary VALUES('4', '24', 'Hemal Perera', '2026-03-11', '135.0', '88.0', '78.0', '88.0', '1', '1');
INSERT INTO doctor_patient_summary VALUES('5', '7', 'Saman Perera', '2026-03-15', '120.0', '75.0', '73.5', '70.0', '2', '0');
INSERT INTO doctor_patient_summary VALUES('5', '10', 'Malini Dissanayake', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('5', '14', 'Saman', '2026-03-13', '140.0', '86.8', '75.0', '75.1', '4', '1');
INSERT INTO doctor_patient_summary VALUES('5', '15', 'Shashini Kaveesha', '2026-02-23', '125.0', '82.0', '72.0', '85.0', '1', '0');
INSERT INTO doctor_patient_summary VALUES('5', '17', 'Udeshika Kumari', '2026-03-08', '121.9', '79.8', '72.7', '70.4', '6', '0');
INSERT INTO doctor_patient_summary VALUES('5', '21', 'Deepa Karunaratne', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('5', '25', 'Rohini Abeysekera', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('6', '7', 'Saman Perera', '2026-03-15', '120.0', '75.0', '73.5', '70.0', '2', '0');
INSERT INTO doctor_patient_summary VALUES('6', '11', 'Priyantha Wijesinghe', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('6', '15', 'Shashini Kaveesha', '2026-02-23', '125.0', '82.0', '72.0', '85.0', '1', '0');
INSERT INTO doctor_patient_summary VALUES('6', '17', 'Udeshika Kumari', '2026-03-08', '121.9', '79.8', '72.7', '70.4', '18', '0');
INSERT INTO doctor_patient_summary VALUES('6', '26', 'Lal Ekanayake', '2026-03-12', '110.0', '70.0', '72.0', '62.0', '1', '0');
INSERT INTO doctor_patient_summary VALUES('7', '17', 'Udeshika Kumari', '2026-03-08', '121.9', '79.8', '72.7', '70.4', '18', '0');
INSERT INTO doctor_patient_summary VALUES('7', '27', 'Mangala Amarasinghe', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('8', '18', 'Thilak Weerasinghe', '2026-03-09', '119.0', '77.0', '66.5', '68.4', '4', '0');
INSERT INTO doctor_patient_summary VALUES('8', '28', 'Priyani Jayasuriya', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('9', '19', 'Kumari Ratnayake', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('9', '29', 'Upali Liyanage', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('10', '20', 'Sunil Gunaratne', '2026-03-06', '128.0', '84.0', '76.0', '78.0', '2', '1');
INSERT INTO doctor_patient_summary VALUES('10', '30', 'Chitra Senaratne', '', '', '', '', '', '0', '0');
INSERT INTO doctor_patient_summary VALUES('11', '21', 'Deepa Karunaratne', '', '', '', '', '', '0', '0');


CREATE TABLE `doctors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualification` text DEFAULT NULL,
  `experience` int(11) DEFAULT 0,
  `department_id` int(11) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT 0.00,
  `available_days` varchar(100) DEFAULT NULL,
  `available_time_start` time DEFAULT NULL,
  `available_time_end` time DEFAULT NULL,
  `about` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO doctors VALUES('1', '2', 'General Physician', 'MBBS, MD (Internal Medicine)', '15', '1', '0.00', 'Mon,Tue,Wed,Thu,Fri', '08:00:00', '16:00:00', 'Dr. Kumara Silva is a highly experienced general physician with over 15 years of practice. He specializes in internal medicine and preventive healthcare.');
INSERT INTO doctors VALUES('2', '3', 'Pediatrician', 'MBBS, DCH, MD (Pediatrics)', '12', '2', '0.00', 'Mon,Wed,Fri', '10:00:00', '15:00:00', 'Dr. Nimali Perera is a compassionate pediatrician dedicated to children\'s health and development.');
INSERT INTO doctors VALUES('3', '4', 'Cardiologist', 'MBBS, MD, DM (Cardiology)', '18', '3', '0.00', 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Dr. Priyantha Fernando is a senior cardiologist specializing in heart disease prevention and treatment.');
INSERT INTO doctors VALUES('4', '5', 'Orthopedic Surgeon', 'MBBS, MS (Ortho)', '10', '4', '0.00', 'Mon,Tue,Thu,Fri', '08:00:00', '15:00:00', 'Dr. Malini Bandara specializes in bone and joint surgeries with advanced training in sports injuries.');
INSERT INTO doctors VALUES('5', '6', 'Dermatologist', 'MBBS, DVD', '8', '5', '0.00', 'Wed,Thu,Fri,Sat', '09:00:00', '13:00:00', 'Dr. Sunil Jayawardena treats various skin conditions with modern dermatological techniques.');
INSERT INTO doctors VALUES('6', '14', '', '', '0', '', '0.00', '', '', '', '');
INSERT INTO doctors VALUES('38', '8', 'Neurologist', 'MBBS, MD, DM', '16', '7', '0.00', 'Tue,Thu,Sat', '10:00:00', '15:00:00', 'Treats stroke, epilepsy, and movement disorders.');
INSERT INTO doctors VALUES('39', '9', 'Ophthalmologist', 'MBBS, MS', '11', '8', '0.00', 'Mon,Wed,Fri', '09:00:00', '16:00:00', 'Performs cataract surgeries and treats glaucoma.');
INSERT INTO doctors VALUES('40', '10', 'ENT Specialist', 'MBBS, DLO', '9', '9', '0.00', 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Treats ear infections, sinusitis, and performs tonsillectomies.');
INSERT INTO doctors VALUES('41', '11', 'Dentist', 'BDS, MS', '13', '10', '0.00', 'Mon,Tue,Wed,Thu,Fri', '09:00:00', '17:00:00', 'Specializes in root canals and dental implants.');
INSERT INTO doctors VALUES('54', '7', 'General Physician & Cardiologist', 'MBBS (Peradeniya), MD (Colombo), DM (Cardiology)', '12', '3', '1500.00', 'Mon,Tue,Thu,Fri,Sat', '09:00:00', '17:00:00', 'Dr. Saman Perera is a highly qualified physician with specialization in cardiology.');
INSERT INTO doctors VALUES('55', '19', '', '', '0', '', '0.00', '', '', '', '');
INSERT INTO doctors VALUES('56', '102', 'Neurology', 'MBBS, MD (Internal Medicine)', '2', '14', '0.00', '', '', '', 'Dr. Aruni Chathumika is a best doctor for Neurology');


CREATE TABLE `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO faq VALUES('1', 'What are your hospital visiting hours?', 'Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.', 'General', '1', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('2', 'How do I book an appointment?', 'You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.', 'Appointments', '1', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('3', 'Is there parking available?', 'Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.', 'Facilities', '2', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('4', 'How early should I arrive for my appointment?', 'Please arrive at least 15 minutes before your scheduled appointment time for registration.', 'Appointments', '2', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('5', 'Can I cancel or reschedule my appointment?', 'Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.', 'Appointments', '3', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('6', 'How can I access my medical records?', 'You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.', 'Medical Records', '1', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('7', 'Are my medical records private?', 'Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.', 'Medical Records', '2', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('8', 'Do you accept health insurance?', 'Yes, we accept most major health insurance providers. Please bring your insurance card to your appointment.', 'Billing', '1', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('9', 'What should I bring to my appointment?', 'Please bring your ID, insurance card, list of current medications, and any relevant medical records or test results.', 'Appointments', '4', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('10', 'Is there a pharmacy on site?', 'Yes, we have a 24/7 pharmacy with all essential medications available.', 'Facilities', '1', '2026-03-02 19:44:49');
INSERT INTO faq VALUES('11', 'What are your hospital visiting hours?', 'Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.', 'General', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('12', 'How do I book an appointment?', 'You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.', 'Appointments', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('13', 'Is there parking available?', 'Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.', 'Facilities', '2', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('14', 'How early should I arrive for my appointment?', 'Please arrive at least 15 minutes before your scheduled appointment time for registration.', 'Appointments', '2', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('15', 'Can I cancel or reschedule my appointment?', 'Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.', 'Appointments', '3', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('16', 'How can I access my medical records?', 'You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.', 'Medical Records', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('17', 'Are my medical records private?', 'Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.', 'Medical Records', '2', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('18', 'Do you accept health insurance?', 'Yes, we accept most major health insurance providers. Please bring your insurance card to your appointment.', 'Billing', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('19', 'What should I bring to my appointment?', 'Please bring your ID, insurance card, list of current medications, and any relevant medical records or test results.', 'Appointments', '4', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('20', 'Is there a pharmacy on site?', 'Yes, we have a 24/7 pharmacy with all essential medications available.', 'Facilities', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('21', 'How do I get a prescription refill?', 'You can request prescription refills through your patient dashboard or by contacting your doctor\'s office directly.', 'Prescriptions', '1', '2026-03-09 20:29:10');
INSERT INTO faq VALUES('22', 'What are your emergency services?', 'We have a 24/7 emergency department. For life-threatening emergencies, please call 1990.', 'Emergency', '1', '2026-03-09 20:29:10');


CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  KEY `appointment_id` (`appointment_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO feedback VALUES('1', '7', '2', '', '5', 'Excellent doctor! Very thorough examination and clear explanation.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('2', '8', '3', '', '5', 'Dr. Perera is wonderful with children. My daughter loves visiting her.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('3', '9', '4', '', '4', 'Good experience overall. Dr. Fernando explained everything well.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('4', '10', '5', '', '5', 'Very professional and caring. Treatment worked well.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('5', '11', '6', '', '5', 'Skin condition improved significantly. Thank you doctor!', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('6', '7', '2', '1', '1', '', '2026-03-03 02:03:47');
INSERT INTO feedback VALUES('7', '12', '2', '', '5', 'Excellent doctor! Very thorough examination and clear explanation.', '2026-02-27 20:27:07');
INSERT INTO feedback VALUES('8', '13', '3', '', '5', 'Dr. Fernando is wonderful with children. My daughter loves visiting her.', '2026-03-01 20:27:07');
INSERT INTO feedback VALUES('9', '14', '4', '', '4', 'Good experience. Dr. Silva explained everything well.', '2026-03-02 20:27:07');
INSERT INTO feedback VALUES('10', '15', '5', '', '5', 'Very professional and caring. Treatment worked well.', '2026-03-03 20:27:07');
INSERT INTO feedback VALUES('11', '17', '7', '', '5', 'Very supportive and understanding. Great experience.', '2026-03-05 20:27:07');
INSERT INTO feedback VALUES('12', '18', '8', '', '5', 'Dr. Gunaratne is very knowledgeable and kind.', '2026-03-06 20:27:07');
INSERT INTO feedback VALUES('13', '19', '9', '', '4', 'Good eye examination. Prescribed correct glasses.', '2026-03-07 20:27:07');
INSERT INTO feedback VALUES('14', '20', '10', '', '5', 'Sinuses much better after treatment. Thank you!', '2026-03-08 20:27:07');
INSERT INTO feedback VALUES('15', '21', '11', '', '4', 'Painless dental procedure. Very satisfied.', '2026-03-09 20:27:07');
INSERT INTO feedback VALUES('17', '12', '2', '', '5', 'Excellent doctor! Very thorough examination and clear explanation.', '2026-02-27 20:27:14');
INSERT INTO feedback VALUES('18', '13', '3', '', '5', 'Dr. Fernando is wonderful with children. My daughter loves visiting her.', '2026-03-01 20:27:14');
INSERT INTO feedback VALUES('19', '14', '4', '', '4', 'Good experience. Dr. Silva explained everything well.', '2026-03-02 20:27:14');
INSERT INTO feedback VALUES('20', '15', '5', '', '5', 'Very professional and caring. Treatment worked well.', '2026-03-03 20:27:14');
INSERT INTO feedback VALUES('21', '17', '7', '', '5', 'Very supportive and understanding. Great experience.', '2026-03-05 20:27:14');
INSERT INTO feedback VALUES('22', '18', '8', '', '5', 'Dr. Gunaratne is very knowledgeable and kind.', '2026-03-06 20:27:14');
INSERT INTO feedback VALUES('23', '19', '9', '', '4', 'Good eye examination. Prescribed correct glasses.', '2026-03-07 20:27:14');
INSERT INTO feedback VALUES('24', '20', '10', '', '5', 'Sinuses much better after treatment. Thank you!', '2026-03-08 20:27:14');
INSERT INTO feedback VALUES('25', '21', '11', '', '4', 'Painless dental procedure. Very satisfied.', '2026-03-09 20:27:14');
INSERT INTO feedback VALUES('27', '17', '2', '', '5', 'Dr. Weerasinghe is excellent! Very thorough and caring.', '2025-12-15 10:30:00');
INSERT INTO feedback VALUES('28', '17', '6', '', '4', 'Dr. Jayawardena helped clear my skin rash quickly.', '2026-01-05 14:20:00');
INSERT INTO feedback VALUES('29', '17', '2', '', '5', 'Very pleased with my progress. Doctor explains everything well.', '2026-02-15 11:45:00');
INSERT INTO feedback VALUES('30', '17', '2', '', '5', 'Best doctor I\'ve ever had. BP now normal thanks to his advice.', '2026-03-06 16:30:00');
INSERT INTO feedback VALUES('31', '17', '6', '49', '5', '', '2026-03-10 00:42:18');


CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` enum('facility','department','staff','equipment') DEFAULT 'facility',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO gallery VALUES('1', 'Hospital Building', 'Main building of Delthota Divisional Hospital', 'hospital-building.jpg', 'facility', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('2', 'Emergency Unit', '24/7 emergency care facility', 'emergency-unit.jpg', 'facility', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('3', 'General Ward', 'Comfortable patient ward with modern amenities', 'general-ward.jpg', 'facility', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('4', 'Operation Theater', 'Modern surgical facility', 'operation-theater.jpg', 'department', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('5', 'Pediatric Department', 'Child-friendly healthcare environment', 'pediatric-dept.jpg', 'department', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('6', 'Medical Team', 'Our dedicated team of doctors and nurses', 'medical-team.jpg', 'staff', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('7', 'Doctors Conference', 'Weekly medical review meeting', 'doctors-conference.jpg', 'staff', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('8', 'MRI Scanner', 'State-of-the-art diagnostic equipment', 'mri-scanner.jpg', 'equipment', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('9', 'X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('10', 'Laboratory', 'Modern diagnostic laboratory', 'laboratory.jpg', 'equipment', '2026-03-02 19:44:49');
INSERT INTO gallery VALUES('11', 'Hospital Building', 'Main building of Delthota Divisional Hospital', 'hospital-building.jpg', 'facility', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('12', 'Emergency Unit', '24/7 emergency care facility', 'emergency-unit.jpg', 'facility', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('13', 'General Ward', 'Comfortable patient ward with modern amenities', 'general-ward.jpg', 'facility', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('14', 'Operation Theater', 'Modern surgical facility', 'operation-theater.jpg', 'department', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('15', 'Pediatric Department', 'Child-friendly healthcare environment', 'pediatric-dept.jpg', 'department', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('16', 'Cardiology Unit', 'Heart care department with modern equipment', 'cardiology-unit.jpg', 'department', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('17', 'Medical Team', 'Our dedicated team of doctors and nurses', 'medical-team.jpg', 'staff', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('18', 'Doctors Conference', 'Weekly medical review meeting', 'doctors-conference.jpg', 'staff', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('19', 'MRI Scanner', 'State-of-the-art diagnostic equipment', 'mri-scanner.jpg', 'equipment', '2026-03-09 20:28:45');
INSERT INTO gallery VALUES('20', 'X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment', '2026-03-09 20:28:45');


CREATE TABLE `health_alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `alert_type` enum('bp_high','bp_low','weight_gain','weight_loss','hr_high','hr_low','medication_missed','trend') NOT NULL,
  `alert_message` varchar(255) NOT NULL,
  `alert_severity` enum('info','warning','danger') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `is_dismissed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_health_alerts_patient_status` (`patient_id`,`is_read`,`is_dismissed`),
  KEY `idx_health_alerts_created` (`created_at`),
  KEY `idx_health_alerts_doctor_status` (`doctor_id`,`is_read`,`is_dismissed`),
  KEY `idx_health_alerts_type` (`alert_type`),
  KEY `idx_health_alerts_severity` (`alert_severity`),
  KEY `idx_health_alerts_doctor` (`doctor_id`),
  KEY `idx_health_alerts_patient` (`patient_id`),
  CONSTRAINT `fk_health_alerts_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `health_alerts_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `health_alerts_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO health_alerts VALUES('1', '14', '', 'bp_high', 'Your blood pressure is elevated (145/92). Please monitor.', 'warning', '1', '0', '2026-02-27 20:28:31');
INSERT INTO health_alerts VALUES('2', '14', '', 'bp_high', 'Your blood pressure is still high (142/88).', 'warning', '0', '0', '2026-03-04 20:28:31');
INSERT INTO health_alerts VALUES('3', '20', '', 'bp_high', 'Your blood pressure reading is 128/84 - slightly elevated.', 'info', '0', '0', '2026-03-06 20:28:31');
INSERT INTO health_alerts VALUES('4', '13', '', 'medication_missed', 'You missed your evening medication yesterday.', 'info', '0', '0', '2026-03-07 20:28:31');
INSERT INTO health_alerts VALUES('5', '24', '', 'bp_high', 'Your blood pressure reading is 135/88.', 'warning', '0', '0', '2026-03-08 20:28:31');
INSERT INTO health_alerts VALUES('6', '12', '', 'trend', 'Your fever has resolved. Great improvement!', 'info', '1', '0', '2026-03-01 20:28:31');
INSERT INTO health_alerts VALUES('7', '18', '', 'trend', 'Your headache frequency has decreased.', 'info', '1', '0', '2026-03-05 20:28:31');
INSERT INTO health_alerts VALUES('9', '17', '', 'bp_high', 'Your blood pressure reading is 135/88 - slightly elevated', 'info', '1', '0', '2025-12-05 10:30:00');
INSERT INTO health_alerts VALUES('10', '17', '', 'hr_high', 'Heart rate elevated (98 bpm) during exercise', 'info', '1', '0', '2025-12-15 15:45:00');
INSERT INTO health_alerts VALUES('11', '17', '', 'trend', 'You\'ve logged symptoms for 3 consecutive days', 'info', '1', '0', '2025-12-20 09:00:00');
INSERT INTO health_alerts VALUES('12', '17', '', 'bp_high', 'Blood pressure still elevated - keep monitoring', 'info', '1', '0', '2026-01-10 14:20:00');
INSERT INTO health_alerts VALUES('13', '17', '', 'trend', 'Blood pressure improving - good job!', 'info', '1', '0', '2026-02-01 08:15:00');
INSERT INTO health_alerts VALUES('14', '17', '', 'trend', 'Congratulations! BP now in normal range', 'info', '1', '0', '2026-02-15 11:30:00');
INSERT INTO health_alerts VALUES('15', '17', '', 'trend', 'You\'ve reached your exercise goal!', 'info', '1', '0', '2026-02-20 17:00:00');
INSERT INTO health_alerts VALUES('16', '17', '', 'medication_missed', 'Missed evening medication yesterday', 'info', '1', '0', '2026-02-25 09:00:00');


CREATE TABLE `health_goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `health_goals_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO health_goals VALUES('1', '7', 'exercise', 'aaa', '30.00', '2.10', '', '2026-03-03', '', '2026-03-04', 'achieved', '', '2026-03-03 23:45:58', '2026-03-04 00:12:21');
INSERT INTO health_goals VALUES('2', '7', 'weight', 'Lose 5 kg', '70.00', '75.00', 'kg', '2026-03-04', '2026-06-02', '', 'active', '', '2026-03-04 03:14:59', '2026-03-04 03:14:59');
INSERT INTO health_goals VALUES('3', '7', 'exercise', 'Exercise 3 times/week', '3.00', '1.00', 'times', '2026-03-04', '2026-04-03', '', 'active', '', '2026-03-04 03:14:59', '2026-03-04 03:14:59');
INSERT INTO health_goals VALUES('4', '8', 'bp', 'Lower blood pressure', '120.00', '135.00', 'mmHg', '2026-03-04', '2026-05-03', '', 'active', '', '2026-03-04 03:14:59', '2026-03-04 03:14:59');
INSERT INTO health_goals VALUES('5', '17', 'weight', 'Lose weight', '55.00', '65.00', '', '2026-01-08', '2026-03-10', '', 'active', '', '2026-03-09 19:52:10', '2026-03-09 19:52:10');
INSERT INTO health_goals VALUES('6', '14', 'weight', 'Reduce weight to 70kg', '70.00', '75.00', 'kg', '2026-02-01', '2026-05-01', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('7', '14', 'bp', 'Lower blood pressure to 120/80', '120.00', '135.00', 'mmHg', '2026-02-01', '2026-04-01', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('8', '22', 'weight', 'Maintain current weight', '82.00', '81.50', 'kg', '2026-03-01', '', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('9', '18', 'exercise', 'Exercise 3 times per week', '12.00', '8.00', 'sessions', '2026-03-01', '2026-04-01', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('10', '26', 'weight', 'Lose 5kg', '57.00', '62.00', 'kg', '2026-03-01', '2026-06-01', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('11', '12', 'exercise', 'Walk 30 minutes daily', '30.00', '20.00', 'minutes', '2026-02-15', '2026-03-15', '', 'achieved', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('12', '13', 'medication', 'Take asthma medication regularly', '90.00', '95.00', '%', '2026-02-01', '2026-03-01', '', 'achieved', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('13', '15', 'weight', 'Reach 80kg', '80.00', '85.00', 'kg', '2026-02-15', '2026-04-15', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('14', '20', 'bp', 'Normalize blood pressure', '120.00', '128.00', 'mmHg', '2026-03-01', '2026-04-15', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('15', '24', 'sleep', 'Sleep 8 hours daily', '8.00', '7.00', 'hours', '2026-03-01', '2026-04-01', '', 'active', '', '2026-03-09 20:27:41', '2026-03-09 20:27:41');
INSERT INTO health_goals VALUES('16', '17', 'weight', 'Reach ideal weight', '65.00', '68.00', 'kg', '2025-12-01', '2026-04-01', '', 'active', 'Lose 7.5 kg total - 4.5 kg lost so far', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('17', '17', 'bp', 'Normalize blood pressure', '115.00', '114.00', 'mmHg', '2025-12-01', '2026-03-15', '', 'active', 'BP now in normal range!', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('18', '17', 'exercise', 'Walk 10,000 steps daily', '10000.00', '11500.00', 'steps', '2026-01-01', '2026-03-01', '', 'achieved', 'Consistently reaching goal', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('19', '17', 'sleep', 'Sleep 8 hours nightly', '8.00', '9.00', 'hours', '2026-01-01', '2026-03-01', '', 'achieved', 'Sleep quality improved', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('20', '17', 'water', 'Drink 2.5L water daily', '2500.00', '3000.00', 'ml', '2026-01-15', '2026-03-15', '', 'active', 'Hydration improved', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('21', '17', 'medication', 'Medication adherence', '95.00', '100.00', '%', '2026-01-01', '2026-03-01', '', 'achieved', 'Perfect adherence last month', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('22', '17', 'exercise', 'Exercise 5 days/week', '5.00', '5.00', 'days', '2026-02-01', '2026-03-01', '', 'achieved', 'Regular exercise established', '2026-03-09 20:37:20', '2026-03-09 20:37:20');
INSERT INTO health_goals VALUES('23', '17', 'weight', 'Target weight', '65.00', '68.00', 'kg', '2025-12-01', '2026-04-01', '', 'active', 'On track to meet goal', '2026-03-09 20:37:20', '2026-03-09 20:37:20');


CREATE TABLE `health_predictions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `prediction_type` varchar(50) NOT NULL,
  `prediction_value` decimal(10,2) DEFAULT NULL,
  `probability` decimal(5,2) DEFAULT NULL,
  `prediction_date` date NOT NULL,
  `target_date` date DEFAULT NULL,
  `is_acknowledged` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_patient_predictions` (`patient_id`,`prediction_date`),
  KEY `idx_prediction_type` (`prediction_type`),
  KEY `idx_prediction_date` (`prediction_date`),
  CONSTRAINT `health_predictions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `attachments` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO medical_records VALUES('1', '7', '2', '2026-03-15', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Patient advised to rest and drink fluids', '2026-03-22', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('2', '8', '3', '2026-03-10', 'Upper Respiratory Infection', 'Antibiotics and cough syrup', 'Improvement noticed', '2026-03-17', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('3', '9', '4', '2026-03-05', 'Hypertension', 'Amlodipine 5mg daily', 'BP under control', '2026-04-05', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('4', '10', '5', '2026-03-01', 'Osteoarthritis', 'Painkillers and physiotherapy', 'Continue exercises', '2026-03-15', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('5', '11', '6', '2026-02-28', 'Eczema', 'Topical cream and antihistamines', 'Avoid triggers', '2026-03-28', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('6', '17', '2', '2025-12-05', 'Mild Hypertension', 'Lifestyle modifications, reduce salt', 'BP 135/88 - borderline', '2026-01-15', '', '2026-03-09 20:38:13');
INSERT INTO medical_records VALUES('7', '17', '6', '2025-12-20', 'Contact Dermatitis', 'Topical hydrocortisone cream', 'Reaction to new soap', '', '', '2026-03-09 20:38:13');
INSERT INTO medical_records VALUES('8', '17', '2', '2026-01-15', 'Hypertension - Improving', 'Continue lifestyle changes', 'BP 128/84 - improvement noted', '2026-02-10', '', '2026-03-09 20:38:13');
INSERT INTO medical_records VALUES('9', '17', '2', '2026-02-10', 'BP Normalized', 'Maintain healthy habits', 'BP 118/78 - excellent progress', '2026-03-05', '', '2026-03-09 20:38:13');
INSERT INTO medical_records VALUES('10', '17', '2', '2026-03-05', 'BP Well Controlled', 'Continue current regimen', 'BP 114/74 - optimal', '2026-04-10', '', '2026-03-09 20:38:13');
INSERT INTO medical_records VALUES('11', '17', '1', '2025-11-10', 'Viral Fever', 'Paracetamol, rest', 'Recovered in 3 days', '', '', '2026-03-09 20:38:13');


CREATE TABLE `medication_tracker` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `scheduled_time` time NOT NULL,
  `taken` tinyint(1) DEFAULT 0,
  `taken_time` time DEFAULT NULL,
  `missed_reason` varchar(255) DEFAULT NULL,
  `recorded_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `prescription_id` (`prescription_id`),
  KEY `idx_patient_date` (`patient_id`,`recorded_date`),
  CONSTRAINT `medication_tracker_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `medication_tracker_ibfk_2` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO medication_tracker VALUES('1', '7', '1', 'Paracetamol', '', '08:00:00', '1', '', '', '2026-03-04', '2026-03-04 03:14:59');
INSERT INTO medication_tracker VALUES('2', '7', '1', 'Paracetamol', '', '20:00:00', '1', '03:38:53', '', '2026-03-04', '2026-03-04 03:14:59');
INSERT INTO medication_tracker VALUES('3', '8', '2', 'Amoxicillin', '', '09:00:00', '1', '', '', '2026-03-04', '2026-03-04 03:14:59');
INSERT INTO medication_tracker VALUES('4', '12', '1', 'Paracetamol', '500mg', '08:00:00', '1', '08:15:00', '', '2026-02-16', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('5', '12', '1', 'Paracetamol', '500mg', '20:00:00', '1', '20:10:00', '', '2026-02-16', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('6', '12', '1', 'Vitamin C', '500mg', '09:00:00', '1', '09:05:00', '', '2026-02-16', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('7', '13', '2', 'Amoxicillin', '250mg', '08:00:00', '1', '08:20:00', '', '2026-02-19', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('8', '13', '2', 'Amoxicillin', '250mg', '14:00:00', '1', '14:15:00', '', '2026-02-19', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('9', '13', '2', 'Amoxicillin', '250mg', '20:00:00', '1', '20:05:00', '', '2026-02-19', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('10', '13', '2', 'Cough Syrup', '10ml', '08:00:00', '1', '08:10:00', '', '2026-02-19', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('11', '14', '3', 'Amlodipine', '5mg', '07:00:00', '1', '07:05:00', '', '2026-02-21', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('12', '14', '3', 'Aspirin', '75mg', '07:00:00', '1', '07:06:00', '', '2026-02-21', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('13', '15', '4', 'Ibuprofen', '400mg', '12:00:00', '1', '12:30:00', '', '2026-02-23', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('14', '18', '6', 'Ibuprofen', '200mg', '14:00:00', '1', '14:20:00', '', '2026-03-02', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('15', '19', '7', 'Eye Drops', '1 drop', '08:00:00', '1', '08:05:00', '', '2026-03-04', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('16', '19', '7', 'Eye Drops', '1 drop', '20:00:00', '1', '20:10:00', '', '2026-03-04', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('17', '20', '8', 'Amoxicillin', '500mg', '08:00:00', '1', '08:15:00', '', '2026-03-06', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('18', '20', '8', 'Amoxicillin', '500mg', '20:00:00', '1', '20:05:00', '', '2026-03-06', '2026-03-09 20:28:19');
INSERT INTO medication_tracker VALUES('19', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-09', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('20', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-10', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('21', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-02-11', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('22', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:20:00', '', '2026-02-12', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('23', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-13', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('24', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:30:00', '', '2026-02-14', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('25', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-15', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('26', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-16', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('27', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-02-17', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('28', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-18', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('29', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-19', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('30', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:20:00', '', '2026-02-20', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('31', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-21', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('32', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-02-22', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('33', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-23', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('34', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:20:00', '', '2026-02-24', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('35', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-25', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('36', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-02-26', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('37', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-02-27', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('38', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-02-28', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('39', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-03-01', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('40', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-03-02', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('41', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:20:00', '', '2026-03-03', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('42', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-03-04', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('43', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-03-05', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('44', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-03-06', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('45', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:15:00', '', '2026-03-07', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('46', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:05:00', '', '2026-03-08', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('47', '17', '', 'Cetirizine', '10mg', '20:00:00', '1', '20:10:00', '', '2026-03-09', '2026-03-09 20:36:49');
INSERT INTO medication_tracker VALUES('48', '17', '', 'Ventolin Inhaler', '2 puffs', '08:00:00', '1', '08:05:00', '', '2026-02-17', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('49', '17', '', 'Ventolin Inhaler', '2 puffs', '18:00:00', '1', '18:10:00', '', '2026-02-17', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('50', '17', '', 'Ventolin Inhaler', '2 puffs', '08:00:00', '1', '08:05:00', '', '2026-02-22', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('51', '17', '', 'Ventolin Inhaler', '2 puffs', '20:00:00', '1', '20:05:00', '', '2026-02-22', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('52', '17', '', 'Ventolin Inhaler', '2 puffs', '07:30:00', '1', '07:35:00', '', '2026-03-01', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('53', '17', '', 'Ventolin Inhaler', '2 puffs', '19:30:00', '1', '19:40:00', '', '2026-03-01', '2026-03-09 20:37:08');
INSERT INTO medication_tracker VALUES('54', '17', '', 'Ventolin Inhaler', '2 puffs', '08:00:00', '1', '08:10:00', '', '2026-03-07', '2026-03-09 20:37:08');


CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('appointment','reminder','system') DEFAULT 'system',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO notifications VALUES('1', '7', 'Appointment Confirmed', 'Your appointment with Dr. Kumara Silva on 2026-03-15 at 10:00 AM has been confirmed.', 'appointment', '1', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('2', '8', 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 2:30 PM with Dr. Nimali Perera.', 'reminder', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('3', '9', 'New Prescription', 'Dr. Priyantha Fernando has issued a new prescription for you.', 'system', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('4', '2', 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-20.', 'appointment', '1', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('5', '3', 'Appointment Cancelled', 'Your appointment with patient Kamal Silva has been cancelled.', 'appointment', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('7', '5', 'New Appointment Request', 'A new appointment has been requested for 14 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-03 01:28:06');
INSERT INTO notifications VALUES('8', '4', 'New Appointment Request', 'A new appointment has been requested for 20 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-03 01:35:45');
INSERT INTO notifications VALUES('9', '4', 'New Appointment Request', 'A new appointment has been requested for 05 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-03 02:49:39');
INSERT INTO notifications VALUES('10', '4', 'New Appointment Request', 'A new appointment has been requested for 03 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-03 14:36:50');
INSERT INTO notifications VALUES('11', '2', 'New Appointment Request', 'A new appointment has been requested for 06 Mar 2026 at 02:30 PM', 'appointment', '0', '2026-03-04 02:05:21');
INSERT INTO notifications VALUES('12', '3', 'Appointment Rescheduled', 'Appointment has been rescheduled to 19 Mar 2026 at 02:30 PM', 'appointment', '0', '2026-03-04 02:05:56');
INSERT INTO notifications VALUES('13', '6', 'New Appointment Request', 'A new appointment has been requested for 14 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-04 03:42:07');
INSERT INTO notifications VALUES('14', '4', 'Appointment Cancelled', 'An appointment on 20 Mar 2026 at 10:30 AM has been cancelled by the patient.', 'appointment', '0', '2026-03-04 03:42:23');
INSERT INTO notifications VALUES('15', '15', 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', '0', '2026-03-04 05:01:54');
INSERT INTO notifications VALUES('17', '17', 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', '1', '2026-03-09 17:00:21');
INSERT INTO notifications VALUES('19', '6', 'New Appointment Request', 'A new appointment has been requested for 11 Mar 2026 at 12:30 PM', 'appointment', '0', '2026-03-09 20:02:59');
INSERT INTO notifications VALUES('20', '6', 'Appointment Rescheduled', 'Appointment has been rescheduled to 12 Mar 2026 at 11:00 AM', 'appointment', '0', '2026-03-09 20:04:24');
INSERT INTO notifications VALUES('21', '4', 'New Appointment Request', 'A new appointment has been requested for 10 Mar 2026 at 10:30 AM', 'appointment', '0', '2026-03-09 20:06:49');
INSERT INTO notifications VALUES('22', '5', 'New Appointment Request', 'A new appointment has been requested for 19 Mar 2026 at 09:30 AM', 'appointment', '0', '2026-03-09 20:09:22');
INSERT INTO notifications VALUES('23', '12', 'Appointment Confirmed', 'Your appointment with Dr. Weerasinghe on 2026-03-15 at 09:00 AM has been confirmed.', 'appointment', '1', '2026-03-07 20:26:44');
INSERT INTO notifications VALUES('24', '13', 'Appointment Confirmed', 'Your appointment with Dr. Fernando on 2026-03-15 at 10:30 AM has been confirmed.', 'appointment', '1', '2026-03-07 20:26:44');
INSERT INTO notifications VALUES('25', '14', 'New Prescription', 'Dr. Silva has issued a new prescription for you.', '', '0', '2026-03-08 20:26:44');
INSERT INTO notifications VALUES('26', '15', 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 09:30 AM with Dr. Jayawardena.', 'reminder', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('27', '2', 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-18.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('28', '3', 'Appointment Cancelled', 'Your appointment with patient Nimali Fernando has been rescheduled.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('29', '17', 'Appointment Confirmed', 'Your appointment with Dr. Ratnayake on 2026-03-16 at 15:30 has been confirmed.', 'appointment', '1', '2026-03-08 20:26:44');
INSERT INTO notifications VALUES('30', '18', 'Appointment Reminder', 'Reminder: Appointment with Dr. Gunaratne tomorrow at 09:00 AM.', 'reminder', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('31', '4', 'Appointment Completed', 'Your appointment with patient Kamal Silva has been marked completed.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('32', '19', 'New Prescription', 'Dr. Karunaratne has issued an eye drop prescription.', '', '0', '2026-03-07 20:26:44');
INSERT INTO notifications VALUES('33', '20', 'Appointment Confirmed', 'Your appointment with Dr. Wijesinghe on 2026-03-16 at 11:00 is confirmed.', 'appointment', '1', '2026-03-08 20:26:44');
INSERT INTO notifications VALUES('34', '21', 'Progress Recorded', 'Dr. Dissanayake has recorded new health progress for you.', '', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('35', '5', 'New Appointment', 'You have a new appointment with patient Malini Dissanayake.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('36', '22', 'Appointment Rescheduled', 'Your appointment has been rescheduled to 2026-03-18 at 11:30 AM.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('37', '23', 'Medical Record Added', 'Dr. Mendis has added to your medical history.', '', '0', '2026-03-05 20:26:44');
INSERT INTO notifications VALUES('38', '24', 'Appointment Confirmed', 'Your appointment with Dr. Perera on 2026-03-18 at 15:00 is confirmed.', 'appointment', '1', '2026-03-08 20:26:44');
INSERT INTO notifications VALUES('39', '6', 'Appointment Cancelled', 'An appointment has been cancelled by patient.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('40', '25', 'New Prescription', 'Dr. Abeysekera has prescribed medication for you.', '', '0', '2026-03-07 20:26:44');
INSERT INTO notifications VALUES('41', '7', 'New Appointment', 'You have a new appointment with patient Priyantha Wijesinghe.', 'appointment', '0', '2026-03-09 20:26:44');
INSERT INTO notifications VALUES('43', '12', 'Appointment Confirmed', 'Your appointment with Dr. Weerasinghe on 2026-03-15 at 09:00 AM has been confirmed.', 'appointment', '1', '2026-03-07 20:26:55');
INSERT INTO notifications VALUES('44', '13', 'Appointment Confirmed', 'Your appointment with Dr. Fernando on 2026-03-15 at 10:30 AM has been confirmed.', 'appointment', '1', '2026-03-07 20:26:55');
INSERT INTO notifications VALUES('45', '14', 'New Prescription', 'Dr. Silva has issued a new prescription for you.', '', '0', '2026-03-08 20:26:55');
INSERT INTO notifications VALUES('46', '15', 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 09:30 AM with Dr. Jayawardena.', 'reminder', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('47', '2', 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-18.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('48', '3', 'Appointment Cancelled', 'Your appointment with patient Nimali Fernando has been rescheduled.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('49', '17', 'Appointment Confirmed', 'Your appointment with Dr. Ratnayake on 2026-03-16 at 15:30 has been confirmed.', 'appointment', '1', '2026-03-08 20:26:55');
INSERT INTO notifications VALUES('50', '18', 'Appointment Reminder', 'Reminder: Appointment with Dr. Gunaratne tomorrow at 09:00 AM.', 'reminder', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('51', '4', 'Appointment Completed', 'Your appointment with patient Kamal Silva has been marked completed.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('52', '19', 'New Prescription', 'Dr. Karunaratne has issued an eye drop prescription.', '', '0', '2026-03-07 20:26:55');
INSERT INTO notifications VALUES('53', '20', 'Appointment Confirmed', 'Your appointment with Dr. Wijesinghe on 2026-03-16 at 11:00 is confirmed.', 'appointment', '1', '2026-03-08 20:26:55');
INSERT INTO notifications VALUES('54', '21', 'Progress Recorded', 'Dr. Dissanayake has recorded new health progress for you.', '', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('55', '5', 'New Appointment', 'You have a new appointment with patient Malini Dissanayake.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('56', '22', 'Appointment Rescheduled', 'Your appointment has been rescheduled to 2026-03-18 at 11:30 AM.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('57', '23', 'Medical Record Added', 'Dr. Mendis has added to your medical history.', '', '0', '2026-03-05 20:26:55');
INSERT INTO notifications VALUES('58', '24', 'Appointment Confirmed', 'Your appointment with Dr. Perera on 2026-03-18 at 15:00 is confirmed.', 'appointment', '1', '2026-03-08 20:26:55');
INSERT INTO notifications VALUES('59', '6', 'Appointment Cancelled', 'An appointment has been cancelled by patient.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('60', '25', 'New Prescription', 'Dr. Abeysekera has prescribed medication for you.', '', '0', '2026-03-07 20:26:55');
INSERT INTO notifications VALUES('61', '7', 'New Appointment', 'You have a new appointment with patient Priyantha Wijesinghe.', 'appointment', '0', '2026-03-09 20:26:55');
INSERT INTO notifications VALUES('63', '17', 'Appointment Confirmed', 'Your appointment with Dr. Weerasinghe on March 20 at 10:00 AM has been confirmed.', 'appointment', '1', '2026-03-02 09:15:00');
INSERT INTO notifications VALUES('64', '17', 'Health Goal Achieved', 'Congratulations! You\'ve reached your 10,000 steps goal!', 'system', '1', '2026-03-01 20:30:00');
INSERT INTO notifications VALUES('65', '17', 'New Achievement', 'You earned the \"BP Champion\" badge!', 'system', '1', '2026-02-15 14:20:00');
INSERT INTO notifications VALUES('66', '17', 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 3:00 PM.', 'reminder', '1', '2026-03-04 09:00:00');
INSERT INTO notifications VALUES('67', '17', 'Health Alert', 'Your blood pressure reading is perfect! Great job!', 'system', '1', '2026-03-08 10:15:00');
INSERT INTO notifications VALUES('68', '17', 'Medication Reminder', 'Time to take your evening medication', 'reminder', '1', '2026-03-09 19:00:00');
INSERT INTO notifications VALUES('69', '7', 'New Appointment Request', 'A new appointment has been requested for 20 Mar 2026 at 10:00 AM', 'appointment', '0', '2026-03-09 21:14:27');
INSERT INTO notifications VALUES('70', '4', 'New Appointment Request', 'A new appointment has been requested for 12 Mar 2026 at 12:00 PM', 'appointment', '0', '2026-03-09 21:26:29');
INSERT INTO notifications VALUES('71', '6', 'Appointment Rescheduled', 'Appointment has been rescheduled to 18 Mar 2026 at 02:00 PM', 'appointment', '0', '2026-03-09 21:28:24');
INSERT INTO notifications VALUES('72', '2', 'Appointment Cancelled', 'An appointment on 15 May 2026 at 09:00 AM has been cancelled by the patient.', 'appointment', '0', '2026-03-09 21:30:51');
INSERT INTO notifications VALUES('73', '2', 'Appointment Rescheduled', 'Appointment has been rescheduled to 18 Mar 2026 at 11:00 AM', 'appointment', '0', '2026-03-09 21:54:16');
INSERT INTO notifications VALUES('74', '6', 'Appointment Rescheduled', 'Appointment has been rescheduled to 25 Mar 2026 at 02:00 PM', 'appointment', '0', '2026-03-09 22:34:37');
INSERT INTO notifications VALUES('75', '100', 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', '0', '2026-03-10 02:56:00');
INSERT INTO notifications VALUES('76', '4', 'New Appointment Request', 'A new appointment has been requested for 12 Mar 2026 at 02:00 PM', 'appointment', '0', '2026-03-10 03:29:30');
INSERT INTO notifications VALUES('77', '4', 'New Appointment Request', 'A new appointment has been requested for 12 Mar 2026 at 10:00 AM', 'appointment', '0', '2026-03-10 04:32:13');
INSERT INTO notifications VALUES('78', '4', 'New Appointment Request', 'A new appointment has been requested for 26 Mar 2026 at 09:30 AM', 'appointment', '0', '2026-03-10 04:32:59');


CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



;

INSERT INTO patient_health_summary VALUES('7', 'Saman Perera', '2', '120.0000', '73.5000', '70.000000', '120', '120', '0.0000', '0');
INSERT INTO patient_health_summary VALUES('8', 'Nimali Fernando', '1', '118.0000', '80.0000', '62.500000', '118', '118', '0.0000', '0');
INSERT INTO patient_health_summary VALUES('9', 'Kamal Silva', '3', '135.0000', '76.0000', '75.000000', '130', '140', '4.0825', '0');
INSERT INTO patient_health_summary VALUES('10', 'Malini Dissanayake', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('11', 'Priyantha Wijesinghe', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('12', 'Saman Perera', '1', '118.0000', '80.0000', '70.000000', '118', '118', '0.0000', '0');
INSERT INTO patient_health_summary VALUES('13', 'admin2', '1', '110.0000', '90.0000', '58.000000', '110', '110', '0.0000', '1');
INSERT INTO patient_health_summary VALUES('14', 'Saman', '4', '140.0000', '75.0000', '75.125000', '135', '145', '3.8079', '1');
INSERT INTO patient_health_summary VALUES('15', 'Shashini Kaveesha', '1', '125.0000', '72.0000', '85.000000', '125', '125', '0.0000', '0');
INSERT INTO patient_health_summary VALUES('17', 'Udeshika Kumari', '15', '121.9333', '72.7333', '70.386667', '114', '135', '6.5774', '0');
INSERT INTO patient_health_summary VALUES('18', 'Thilak Weerasinghe', '2', '119.0000', '66.5000', '68.400000', '118', '120', '1.0000', '0');
INSERT INTO patient_health_summary VALUES('19', 'Kumari Ratnayake', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('20', 'Sunil Gunaratne', '1', '128.0000', '76.0000', '78.000000', '128', '128', '0.0000', '1');
INSERT INTO patient_health_summary VALUES('21', 'Deepa Karunaratne', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('22', 'Nimal Jayawardena', '2', '126.5000', '69.0000', '81.750000', '125', '128', '1.5000', '0');
INSERT INTO patient_health_summary VALUES('23', 'Shirani Mendis', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('24', 'Hemal Perera', '1', '135.0000', '78.0000', '88.000000', '135', '135', '0.0000', '1');
INSERT INTO patient_health_summary VALUES('25', 'Rohini Abeysekera', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('26', 'Lal Ekanayake', '1', '110.0000', '72.0000', '62.000000', '110', '110', '0.0000', '0');
INSERT INTO patient_health_summary VALUES('27', 'Mangala Amarasinghe', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('28', 'Priyani Jayasuriya', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('29', 'Upali Liyanage', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('30', 'Chitra Senaratne', '0', '', '', '', '', '', '', '0');
INSERT INTO patient_health_summary VALUES('100', 'Udeshi', '0', '', '', '', '', '', '', '0');


CREATE TABLE `patient_progress` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `recorded_by` (`recorded_by`),
  CONSTRAINT `patient_progress_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `patient_progress_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO patient_progress VALUES('1', '9', '2026-03-01', '140', '90', '78', '75.50', '98.60', '110', '', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('2', '9', '2026-03-08', '135', '85', '76', '75.00', '98.40', '115', '', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('3', '9', '2026-03-15', '130', '82', '74', '74.50', '98.40', '108', '', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('4', '7', '2026-03-15', '120', '80', '72', '70.00', '99.10', '95', '', '2', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('5', '8', '2026-03-10', '118', '78', '80', '62.50', '98.80', '90', '', '3', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('6', '7', '2026-03-04', '120', '70', '75', '70.00', '99.99', '120', 'no', '', '100', '2', '30', '8.0', '4000', '8000');
INSERT INTO patient_progress VALUES('7', '14', '2026-02-20', '145', '92', '78', '75.50', '98.60', '110', 'Initial reading', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('8', '14', '2026-02-27', '142', '88', '76', '75.20', '98.40', '115', 'Slight improvement', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('9', '14', '2026-03-06', '138', '85', '74', '75.00', '98.40', '108', 'BP improving', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('10', '14', '2026-03-13', '135', '82', '72', '74.80', '98.60', '105', 'Good progress', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('11', '22', '2026-03-01', '128', '82', '70', '82.00', '98.40', '95', 'Normal reading', '2', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('12', '22', '2026-03-08', '125', '80', '68', '81.50', '98.60', '98', 'Stable', '2', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('13', '18', '2026-03-02', '118', '76', '65', '68.50', '98.40', '92', 'Normal', '8', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('14', '18', '2026-03-09', '120', '78', '68', '68.30', '98.60', '94', 'Stable', '8', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('15', '26', '2026-03-12', '110', '70', '72', '62.00', '98.40', '88', 'Healthy', '6', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('16', '12', '2026-02-16', '118', '78', '80', '70.00', '99.10', '95', 'Recovering from fever', '2', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('17', '13', '2026-02-19', '110', '70', '90', '58.00', '99.00', '90', 'Child recovering', '3', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('18', '15', '2026-02-23', '125', '82', '72', '85.00', '98.60', '102', 'Normal', '5', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('19', '20', '2026-03-06', '128', '84', '76', '78.00', '98.80', '110', 'Slightly elevated', '10', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('20', '24', '2026-03-11', '135', '88', '78', '88.00', '98.60', '118', 'Monitor', '4', '', '', '', '', '', '');
INSERT INTO patient_progress VALUES('22', '17', '2025-12-05', '135', '88', '82', '72.50', '98.40', '105', 'Feeling tired, slight headache', '', '96', '3', '15', '6.5', '1500', '3500');
INSERT INTO patient_progress VALUES('23', '17', '2025-12-12', '132', '86', '80', '72.30', '98.60', '108', 'Started light walking', '', '97', '3', '20', '7.0', '1800', '4200');
INSERT INTO patient_progress VALUES('24', '17', '2025-12-19', '130', '85', '78', '72.00', '98.40', '103', 'Feeling better', '', '97', '4', '25', '7.5', '2000', '5000');
INSERT INTO patient_progress VALUES('25', '17', '2025-12-27', '128', '84', '76', '71.80', '98.60', '100', 'Good progress', '', '98', '4', '30', '8.0', '2200', '6000');
INSERT INTO patient_progress VALUES('26', '17', '2026-01-05', '125', '82', '75', '71.50', '98.40', '98', 'Regular exercise helping', '', '98', '4', '35', '8.0', '2000', '6500');
INSERT INTO patient_progress VALUES('27', '17', '2026-01-12', '124', '81', '74', '71.20', '98.60', '97', 'Energy levels improving', '', '98', '5', '40', '8.5', '2200', '7200');
INSERT INTO patient_progress VALUES('28', '17', '2026-01-19', '122', '80', '73', '70.80', '98.40', '96', 'Great week!', '', '99', '5', '45', '8.0', '2300', '8000');
INSERT INTO patient_progress VALUES('29', '17', '2026-01-26', '120', '79', '72', '70.50', '98.60', '95', 'BP normalizing', '', '99', '5', '45', '8.5', '2400', '8500');
INSERT INTO patient_progress VALUES('30', '17', '2026-02-02', '119', '78', '71', '70.20', '98.40', '94', 'Feeling fantastic', '', '99', '5', '50', '8.0', '2500', '9000');
INSERT INTO patient_progress VALUES('31', '17', '2026-02-09', '118', '78', '70', '69.80', '98.60', '93', 'Weight loss visible', '', '99', '5', '50', '8.5', '2500', '9500');
INSERT INTO patient_progress VALUES('32', '17', '2026-02-16', '117', '77', '70', '69.50', '98.40', '92', 'Reached 10,000 steps!', '', '100', '5', '55', '9.0', '2600', '10000');
INSERT INTO patient_progress VALUES('33', '17', '2026-02-23', '116', '76', '68', '69.00', '98.60', '91', 'New personal best', '', '100', '5', '60', '8.5', '2700', '10500');
INSERT INTO patient_progress VALUES('34', '17', '2026-03-02', '115', '75', '68', '68.50', '98.40', '90', 'BP perfect!', '', '100', '5', '60', '9.0', '2800', '11000');
INSERT INTO patient_progress VALUES('35', '17', '2026-03-05', '114', '74', '67', '68.20', '98.60', '89', 'Feeling great', '', '100', '5', '65', '8.5', '2800', '11200');
INSERT INTO patient_progress VALUES('36', '17', '2026-03-08', '114', '74', '67', '68.00', '98.40', '88', 'Goal weight almost reached', '', '100', '5', '65', '9.0', '3000', '11500');


CREATE TABLE `patients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `emergency_contact` varchar(15) DEFAULT NULL,
  `emergency_name` varchar(100) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `chronic_diseases` text DEFAULT NULL,
  `current_medications` text DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL COMMENT 'Height in meters',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO patients VALUES('1', '7', '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None', '');
INSERT INTO patients VALUES('2', '8', '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler', '');
INSERT INTO patients VALUES('3', '9', '1978-11-10', 'male', 'B+', '0773456789', 'Mrs. Silva', 'Sulfa', 'Diabetes', 'Metformin', '');
INSERT INTO patients VALUES('4', '10', '1982-03-18', 'female', 'AB+', '0764567890', 'Mr. Dissanayake', 'None', 'Hypertension', 'Amlodipine', '');
INSERT INTO patients VALUES('5', '11', '1995-12-05', 'male', 'O-', '0705678901', 'Mrs. Wijesinghe', 'None', 'None', 'None', '');
INSERT INTO patients VALUES('7', '14', '', '', '', '', '', '', '', '', '');
INSERT INTO patients VALUES('8', '15', '2023-02-22', 'female', 'AB+', '', '', '', '', '', '');
INSERT INTO patients VALUES('10', '17', '2001-07-20', 'female', 'AB+', '', '', '', '', '', '');
INSERT INTO patients VALUES('12', '12', '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None', '');
INSERT INTO patients VALUES('13', '13', '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler', '');
INSERT INTO patients VALUES('14', '18', '1975-09-30', 'male', 'A-', '0727890123', 'Mrs. Weerasinghe', 'Iodine', 'Heart Disease', 'Aspirin', '');
INSERT INTO patients VALUES('15', '19', '1992-02-28', 'female', 'AB-', '0778901234', 'Mr. Ratnayake', 'Latex', 'Thyroid', 'Levothyroxine', '');
INSERT INTO patients VALUES('16', '20', '1980-06-17', 'male', 'O+', '0769012345', 'Mrs. Gunaratne', 'None', 'Arthritis', 'Ibuprofen', '');
INSERT INTO patients VALUES('17', '21', '1987-11-23', 'female', 'A+', '0701234567', 'Mr. Karunaratne', 'Pollen', 'None', 'None', '');
INSERT INTO patients VALUES('18', '22', '1972-04-05', 'male', 'B+', '0712345678', 'Mrs. Jayawardena', 'Codeine', 'Diabetes', 'Metformin', '');
INSERT INTO patients VALUES('19', '23', '1983-12-12', 'female', 'O+', '0723456789', 'Mr. Mendis', 'None', 'None', 'None', '');
INSERT INTO patients VALUES('20', '24', '1991-08-19', 'male', 'A-', '0774567890', 'Mrs. Perera', 'Sulfa', 'Asthma', 'Inhaler', '');
INSERT INTO patients VALUES('21', '25', '1977-03-25', 'female', 'B-', '0765678901', 'Mr. Abeysekera', 'Penicillin', 'Hypertension', 'Amlodipine', '');
INSERT INTO patients VALUES('22', '26', '1986-10-08', 'male', 'AB+', '0706789012', 'Mrs. Ekanayake', 'None', 'None', 'None', '');
INSERT INTO patients VALUES('23', '27', '1993-05-21', 'female', 'O-', '0717890123', 'Mr. Amarasinghe', 'Dust', 'Migraine', 'Sumatriptan', '');
INSERT INTO patients VALUES('24', '28', '1979-09-14', 'male', 'A+', '0728901234', 'Mrs. Jayasuriya', 'None', 'Diabetes', 'Metformin', '');
INSERT INTO patients VALUES('25', '29', '1984-02-17', 'female', 'B+', '0779012345', 'Mr. Liyanage', 'Latex', 'None', 'None', '');
INSERT INTO patients VALUES('26', '30', '1989-07-30', 'male', 'AB-', '0761234567', 'Mrs. Senaratne', 'Iodine', 'Heart Disease', 'Aspirin', '');
INSERT INTO patients VALUES('31', '100', '2001-03-13', 'female', 'AB+', '', '', '', '', '', '');


CREATE TABLE `prescription_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prescription_id` int(11) NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prescription_id` (`prescription_id`),
  CONSTRAINT `prescription_items_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO prescription_items VALUES('1', '1', 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals');
INSERT INTO prescription_items VALUES('2', '1', 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water');
INSERT INTO prescription_items VALUES('3', '2', 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals');
INSERT INTO prescription_items VALUES('4', '2', 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use');
INSERT INTO prescription_items VALUES('5', '3', 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning');
INSERT INTO prescription_items VALUES('6', '1', 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals');
INSERT INTO prescription_items VALUES('7', '1', 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water');
INSERT INTO prescription_items VALUES('8', '2', 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals');
INSERT INTO prescription_items VALUES('9', '2', 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use');
INSERT INTO prescription_items VALUES('10', '3', 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning');
INSERT INTO prescription_items VALUES('11', '3', 'Aspirin', '75mg', 'Once daily', '30 days', 'After food');
INSERT INTO prescription_items VALUES('12', '4', 'Ibuprofen', '400mg', 'As needed', '5 days', 'For pain only');
INSERT INTO prescription_items VALUES('13', '5', 'Hydrocortisone Cream', '1%', 'Twice daily', '7 days', 'Thin layer');
INSERT INTO prescription_items VALUES('14', '6', 'Ibuprofen', '200mg', 'As needed', '3 days', 'For headache');
INSERT INTO prescription_items VALUES('15', '7', 'Ciprofloxacin Eye Drops', '0.3%', '4 times daily', '7 days', 'Do not touch eye with dropper');
INSERT INTO prescription_items VALUES('16', '8', 'Amoxicillin', '500mg', 'Twice daily', '7 days', 'Complete course');
INSERT INTO prescription_items VALUES('17', '8', 'Nasal Spray', '1 spray', 'Twice daily', '7 days', 'Each nostril');
INSERT INTO prescription_items VALUES('18', '9', 'Cetirizine', '10mg', 'Once daily', '14 days', 'At night');
INSERT INTO prescription_items VALUES('19', '10', 'Tretinoin Cream', '0.025%', 'At night', '30 days', 'Avoid sunlight');
INSERT INTO prescription_items VALUES('20', '16', 'Lisinopril', '5mg', 'Once daily', 'Ongoing', 'Take in the morning');
INSERT INTO prescription_items VALUES('21', '16', 'Aspirin', '81mg', 'Once daily', 'Ongoing', 'Take with food');
INSERT INTO prescription_items VALUES('22', '18', 'Hydrocortisone Cream', '1%', 'Twice daily', '7 days', 'Apply thin layer to affected area');
INSERT INTO prescription_items VALUES('23', '14', 'Cetirizine', '10mg', 'Once daily', 'As needed', 'Take at night for allergies');
INSERT INTO prescription_items VALUES('24', '15', 'Ventolin Inhaler', '2 puffs', 'As needed', 'Ongoing', 'Use when experiencing shortness of breath');
INSERT INTO prescription_items VALUES('25', '22', 'Multivitamin', '1 tablet', 'Once daily', 'Ongoing', 'Take with breakfast');


CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `prescribed_date` date NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO prescriptions VALUES('1', '7', '2', '2026-03-15', 'Viral Fever', 'Take after meals', '2026-03-22', '2026-03-02 19:44:49');
INSERT INTO prescriptions VALUES('2', '8', '3', '2026-03-10', 'Respiratory Infection', 'Complete the course', '2026-03-17', '2026-03-02 19:44:49');
INSERT INTO prescriptions VALUES('3', '9', '4', '2026-03-05', 'Hypertension', 'Take daily at same time', '2026-06-05', '2026-03-02 19:44:49');
INSERT INTO prescriptions VALUES('4', '12', '2', '2026-02-15', 'Viral Fever', 'Take after meals', '2026-03-15', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('5', '13', '3', '2026-02-18', 'Respiratory Infection', 'Complete the course', '2026-03-18', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('6', '14', '4', '2026-02-20', 'Hypertension', 'Take daily at same time', '2026-05-20', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('7', '15', '5', '2026-02-22', 'Knee Sprain', 'As needed for pain', '2026-03-22', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('8', '18', '8', '2026-03-01', 'Headache', 'Take when headache starts', '2026-04-01', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('9', '19', '9', '2026-03-03', 'Conjunctivitis', 'Use for 7 days', '2026-04-03', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('10', '20', '10', '2026-03-05', 'Sinusitis', 'Complete full course', '2026-04-05', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('11', '22', '2', '2026-03-08', 'Allergies', 'Take once daily', '2026-04-08', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('12', '26', '6', '2026-03-12', 'Acne', 'Apply at night', '2026-05-12', '2026-03-09 20:25:48');
INSERT INTO prescriptions VALUES('14', '17', '2', '2025-12-01', 'Seasonal Allergies', 'Take as needed', '2026-06-01', '2026-03-09 20:36:21');
INSERT INTO prescriptions VALUES('15', '17', '2', '2025-12-01', 'Asthma', 'Use when symptomatic', '2026-06-01', '2026-03-09 20:36:21');
INSERT INTO prescriptions VALUES('16', '17', '4', '2026-01-15', 'Mild Hypertension', 'Monitor BP regularly', '2026-04-15', '2026-03-09 20:36:21');
INSERT INTO prescriptions VALUES('17', '17', '2', '2025-12-05', 'Mild Hypertension', 'Monitor BP regularly', '2026-06-05', '2026-03-09 20:38:22');
INSERT INTO prescriptions VALUES('18', '17', '6', '2025-12-20', 'Contact Dermatitis', 'Use cream as needed', '2026-03-20', '2026-03-09 20:38:22');
INSERT INTO prescriptions VALUES('19', '17', '2', '2025-12-01', 'Seasonal Allergies', 'Take when symptoms occur', '2026-06-01', '2026-03-09 20:38:22');
INSERT INTO prescriptions VALUES('20', '17', '2', '2025-12-01', 'Asthma', 'Use inhaler as needed', '2026-06-01', '2026-03-09 20:38:22');
INSERT INTO prescriptions VALUES('21', '17', '2', '2026-01-15', 'Allergies - Follow up', 'Continue as needed', '2026-07-15', '2026-03-09 20:38:22');
INSERT INTO prescriptions VALUES('22', '17', '2', '2026-02-10', 'Preventive Care', 'Multivitamin daily', '2026-08-10', '2026-03-09 20:38:22');


CREATE TABLE `progress_notes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `note_date` date NOT NULL,
  `note_type` enum('observation','recommendation','alert','follow_up') NOT NULL,
  `note_text` text NOT NULL,
  `is_important` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  CONSTRAINT `progress_notes_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `progress_notes_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO roles VALUES('1', 'Administrator', 'Full system access', '[\"view_dashboard\",\"view_stats\",\"view_reports\",\"view_users\",\"create_users\",\"edit_users\",\"delete_users\",\"manage_roles\",\"view_doctors\",\"create_doctors\",\"edit_doctors\",\"delete_doctors\",\"assign_departments\",\"manage_schedules\",\"view_patients\",\"create_patients\",\"edit_patients\",\"delete_patients\",\"view_medical_history\",\"export_patients\",\"view_appointments\",\"create_appointments\",\"edit_appointments\",\"delete_appointments\",\"manage_status\",\"view_calendar\",\"view_records\",\"create_records\",\"edit_records\",\"delete_records\",\"backup_records\",\"export_records\",\"view_prescriptions\",\"create_prescriptions\",\"edit_prescriptions\",\"delete_prescriptions\",\"print_prescriptions\",\"view_departments\",\"create_departments\",\"edit_departments\",\"delete_departments\",\"assign_heads\",\"view_reports\",\"generate_reports\",\"export_reports\",\"print_reports\",\"view_gallery\",\"upload_images\",\"edit_images\",\"delete_images\",\"manage_categories\",\"view_posts\",\"create_posts\",\"edit_posts\",\"delete_posts\",\"manage_categories\",\"manage_comments\",\"view_settings\",\"edit_settings\",\"manage_backup\",\"view_logs\",\"manage_email\"]', '2026-03-02 23:22:45', '2026-03-02 23:22:45');
INSERT INTO roles VALUES('2', 'Doctor', 'Medical staff access', '[\"view_dashboard\",\"view_patients\",\"view_medical_history\",\"view_appointments\",\"manage_status\",\"view_records\",\"create_records\",\"edit_records\",\"view_prescriptions\",\"create_prescriptions\",\"edit_prescriptions\"]', '2026-03-02 23:22:45', '2026-03-02 23:22:45');
INSERT INTO roles VALUES('3', 'Receptionist', 'Front desk access', '[\"view_dashboard\",\"view_patients\",\"create_patients\",\"edit_patients\",\"view_appointments\",\"create_appointments\",\"edit_appointments\",\"manage_status\"]', '2026-03-02 23:22:45', '2026-03-02 23:22:45');
INSERT INTO roles VALUES('4', 'Nurse', 'Nursing staff access', '[\"view_dashboard\",\"view_patients\",\"view_medical_history\",\"view_appointments\",\"view_records\"]', '2026-03-02 23:22:45', '2026-03-02 23:22:45');
INSERT INTO roles VALUES('5', 'Patient', 'Patient portal access', '[\"view_dashboard\",\"view_own_appointments\",\"create_appointments\",\"view_own_records\"]', '2026-03-02 23:22:45', '2026-03-02 23:22:45');


CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO settings VALUES('1', 'site_name', 'Delthota Divisional Hospital', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('2', 'site_email', 'info@delthotahospital.lk', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('3', 'site_phone', '+94 81 123 4567', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('4', 'site_address', 'Delthota Road, Delthota, Sri Lanka', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('5', 'emergency_phone', '1990', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('6', 'working_hours', 'Mon-Fri: 8AM-8PM, Sat-Sun: 9AM-5PM', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('7', 'email_protocol', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('8', 'email_host', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('9', 'email_port', '0', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('10', 'email_user', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('11', 'email_pass', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('12', 'email_encryption', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('13', 'email_from', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');
INSERT INTO settings VALUES('14', 'email_from_name', '', 'text', '2026-03-02 22:53:54', '2026-03-02 22:53:54');


CREATE TABLE `site_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_content VALUES('1', 'privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy', '2026-03-02 19:44:49');
INSERT INTO site_content VALUES('2', 'terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies', '2026-03-02 19:44:49');
INSERT INTO site_content VALUES('3', 'privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy', '2026-03-09 20:29:34');
INSERT INTO site_content VALUES('4', 'terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies', '2026-03-09 20:29:34');


CREATE TABLE `symptom_tracker` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `recorded_date` date NOT NULL,
  `symptom_name` varchar(100) NOT NULL,
  `severity` enum('mild','moderate','severe') NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `body_part` varchar(100) DEFAULT NULL,
  `triggers` text DEFAULT NULL,
  `relieved_by` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_patient_date` (`patient_id`,`recorded_date`),
  CONSTRAINT `symptom_tracker_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO symptom_tracker VALUES('1', '7', '2026-03-03', 'Fever', 'moderate', '3', '', '', '', '', '2026-03-03 23:48:02');
INSERT INTO symptom_tracker VALUES('2', '7', '2026-03-04', 'Headache', 'mild', '2 hours', '', '', '', '', '2026-03-04 03:14:59');
INSERT INTO symptom_tracker VALUES('3', '7', '2026-03-02', 'Fatigue', 'moderate', '1 day', '', '', '', '', '2026-03-04 03:14:59');
INSERT INTO symptom_tracker VALUES('4', '8', '2026-03-01', 'Cough', 'mild', '3 days', '', '', '', '', '2026-03-04 03:14:59');
INSERT INTO symptom_tracker VALUES('5', '7', '2026-03-04', 'Fever', 'moderate', '3', '', '', '', '', '2026-03-04 03:50:09');
INSERT INTO symptom_tracker VALUES('6', '7', '2026-03-04', 'Cough', 'moderate', '2days', '', '', '', '', '2026-03-04 04:11:39');
INSERT INTO symptom_tracker VALUES('8', '17', '2026-03-01', 'Fever', 'moderate', '2 hours', 'head', '', '', '', '2026-03-09 17:10:50');
INSERT INTO symptom_tracker VALUES('9', '17', '2026-03-03', 'Cough', 'moderate', '1 day', '', '', '', '', '2026-03-09 17:11:15');
INSERT INTO symptom_tracker VALUES('10', '12', '2026-02-14', 'Headache', 'moderate', '2 days', 'head', 'Stress', 'Rest', 'Started after work', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('11', '12', '2026-02-15', 'Fever', 'severe', '3 days', 'whole body', 'Infection', 'Paracetamol', 'Temperature 102°F', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('12', '13', '2026-02-17', 'Cough', 'moderate', '4 days', 'chest', 'Cold air', 'Cough syrup', 'Dry cough', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('13', '13', '2026-02-18', 'Runny nose', 'mild', '3 days', 'nose', 'Allergies', 'Antihistamine', 'Clear discharge', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('14', '14', '2026-02-19', 'Chest pain', 'moderate', '1 day', 'chest', 'Exercise', 'Rest', 'Sharp pain', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('15', '15', '2026-02-21', 'Knee pain', 'moderate', '5 days', 'knee', 'Walking', 'Ice pack', 'Swelling present', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('16', '18', '2026-02-28', 'Headache', 'mild', '1 day', 'head', 'Screen time', 'Rest', 'Behind eyes', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('17', '19', '2026-03-02', 'Eye irritation', 'moderate', '2 days', 'eyes', 'Dust', 'Eye drops', 'Redness', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('18', '20', '2026-03-04', 'Sinus pain', 'severe', '3 days', 'face', 'Weather', 'Steam', 'Pressure', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('19', '21', '2026-03-06', 'Tooth pain', 'severe', '2 days', 'teeth', 'Hot/cold', 'Pain killer', 'Sensitivity', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('20', '22', '2026-03-07', 'Sneezing', 'mild', '2 days', 'nose', 'Pollen', 'Medicine', 'Seasonal', '2026-03-09 20:28:06');
INSERT INTO symptom_tracker VALUES('22', '17', '2025-12-05', 'Headache', 'moderate', '2 days', 'head', 'Stress, screen time', 'Rest, water', 'Tension headache', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('23', '17', '2025-12-06', 'Fatigue', 'moderate', '3 days', 'whole body', 'Poor sleep', 'Rest', 'Low energy', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('24', '17', '2025-12-10', 'Cough', 'mild', '4 days', 'chest', 'Cold air', 'Inhaler', 'Asthma flare-up', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('25', '17', '2025-12-15', 'Shortness of breath', 'mild', '2 days', 'chest', 'Exercise', 'Inhaler', 'After running', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('26', '17', '2026-01-08', 'Headache', 'mild', '1 day', 'head', 'Lack of sleep', 'Rest', 'Occasional', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('27', '17', '2026-01-20', 'Nasal congestion', 'mild', '2 days', 'nose', 'Pollen', 'Antihistamine', 'Seasonal allergy', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('28', '17', '2026-01-25', 'Mild fatigue', 'mild', '1 day', 'whole body', 'Long work day', 'Rest', 'Better after sleep', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('29', '17', '2026-02-14', 'Slight headache', 'mild', 'few hours', 'head', 'Long screen time', 'Rest', 'Quick recovery', '2026-03-09 20:35:46');
INSERT INTO symptom_tracker VALUES('30', '17', '2025-11-10', 'Fever', 'severe', '3 days', 'whole body', 'Viral infection', 'Paracetamol', 'Recovered fully', '2026-03-09 20:36:07');
INSERT INTO symptom_tracker VALUES('31', '17', '2025-11-15', 'Cough', 'moderate', '5 days', 'chest', 'Post-viral', 'Cough syrup', 'Resolved', '2026-03-09 20:36:07');
INSERT INTO symptom_tracker VALUES('32', '17', '2025-10-20', 'Skin rash', 'moderate', '3 days', 'arms', 'New soap', 'Cream', 'Allergic reaction', '2026-03-09 20:36:07');


CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `role_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO users VALUES('1', 'admin', 'admin@hospital.lk', '$2y$10$fVHOPyefE83qFJ/dJL4l2O8pGSvPke761GIHRrskI4rxncGLyiX46', 'System Administrator', '0771234567', 'Delthota', 'admin', 'default-avatar.png', '1', '2026-03-10 06:24:46', '2026-03-02 19:44:49', '2026-03-10 06:24:46', '');
INSERT INTO users VALUES('2', 'Doctor', 'Doctor@hospit.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Dr.Doctor', '0771234567', 'Kandy', 'doctor', '', '1', '2026-03-06 18:48:05', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('3', 'dr_perera', 'dr.perera@hospital.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Dr. Nimali Perera', '0772345678', 'Delthota', 'doctor', 'doctor2.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('4', 'dr_fernando', 'dr.fernando@hospital.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Dr. Priyantha Fernando', '0773456789', 'Gampola', 'doctor', 'doctor3.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('5', 'dr_bandara', 'dr.bandara@hospital.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Dr. Malini Bandara', '0774567890', 'Kandy', 'doctor', 'doctor4.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('6', 'dr_jayawardena', 'dr.jayawardena@hospital.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Dr. Sunil Jayawardena', '0775678901', 'Delthota', 'doctor', 'doctor5.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('7', 'dr_saman_perera', 'dr.saman@hospital.lk', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Saman Perera', '0777123456', 'No. 45, Kandy Road, Peradeniya', 'doctor', 'dr-saman.jpg', '1', '2026-03-10 06:14:10', '2026-03-02 19:44:49', '2026-03-10 06:14:10', '');
INSERT INTO users VALUES('8', 'nimali_f', 'nimali.f@yahoo.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Nimali Fernando', '0722345678', '45 Lake Road, Delthota', 'patient', 'patient2.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('9', 'kamal_s', 'kamal.s@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Kamal Silva', '0773456789', '78 Temple Street, Delthota', 'patient', 'patient3.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('10', 'malini_d', 'malini.d@hotmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Malini Dissanayake', '0764567890', '234 New Town, Delthota', 'patient', 'patient4.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('11', 'priyantha_w', 'priyantha.w@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Priyantha Wijesinghe', '0705678901', '567 Hill Street, Delthota', 'patient', 'patient5.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('12', 'saman_perera', 'saman.perera@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Saman Perera', '0711234567', '123, Main Street, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('13', 'admin2', 'admin2@gmail.com', '$2y$10$fVHOPyefE83qFJ/dJL4l2O8pGSvPke761GIHRrskI4rxncGLyiX46', 'admin2', '0771111111', 'galaha', 'admin', 'default-avatar.png', '1', '', '2026-03-02 20:03:16', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('14', 'Saman', 'saman@gmail.com', '$2y$10$ikSKvf/u5F0z5oxkUfbe5ucejWMDMLu5sn9yEKDbEQiqFp3ocayFS', 'Saman', '0777777777', 'galaha', 'doctor', 'default-avatar.png', '1', '', '2026-03-02 20:14:07', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('15', 'Shashini', 'shashini@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Shashini Kaveesha', '0777777777', 'No.60, Kandy road, Galaha', 'patient', 'default-avatar.png', '1', '', '2026-03-04 05:01:54', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('17', 'Udeshika', 'udeshika@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Udeshika Kumari', '0777777777', 'No. 25, Kandy Road, Deltota, Sri Lanka', 'patient', 'patient-udeshika.jpg', '1', '2026-03-10 06:09:49', '2026-03-09 17:00:21', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('18', 'thilak_weerasinghe', 'thilak.w@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Thilak Weerasinghe', '0727890123', '123, Park Lane, Gampola', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('19', 'kumari_ratnayake', 'kumari.r@hotmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Kumari Ratnayake', '0778901234', '234, Lake Drive, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 08:45:22', '');
INSERT INTO users VALUES('20', 'sunil_gunaratne', 'sunil.g@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Sunil Gunaratne', '0769012345', '345, Temple Road, Kandy', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('21', 'deepa_karunaratne', 'deepa.k@yahoo.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Deepa Karunaratne', '0701234567', '456, Hill Top, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('22', 'nimal_jayawardena', 'nimal.j@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Nimal Jayawardena', '0712345678', '567, Valley Road, Gampola', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('23', 'shirani_mendis', 'shirani.m@hotmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Shirani Mendis', '0723456789', '678, Garden Lane, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('24', 'hemal_perera', 'hemal.p@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Hemal Perera', '0774567890', '789, Station Road, Kandy', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('25', 'rohini_abeysekera', 'rohini.a@yahoo.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Rohini Abeysekera', '0765678901', '890, Church Street, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('26', 'lal_ekanayake', 'lal.e@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Lal Ekanayake', '0706789012', '901, Market Road, Gampola', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('27', 'mangala_amarasinghe', 'mangala.a@hotmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Mangala Amarasinghe', '0717890123', '123, Lake Road, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('28', 'priyani_jayasuriya', 'priyani.j@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Priyani Jayasuriya', '0728901234', '234, Hill Street, Kandy', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('29', 'upali_liyanage', 'upali.l@yahoo.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Upali Liyanage', '0779012345', '345, River Side, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('30', 'chitra_senaratne', 'chitra.s@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Chitra Senaratne', '0761234567', '456, Park Road, Gampola', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('31', 'palitha_herath', 'palitha.h@hotmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Palitha Herath', '0702345678', '567, Temple Lane, Delthota', 'patient', 'default-avatar.png', '1', '', '2026-03-09 20:21:59', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('100', 'Udeshi', 'udeshi@gmail.com', '$2y$10$vshkZU3yOB2WyfBBvmk2m.i/MnPBVvFNoJmJ2VqrFdLgtWWgjNC2e', 'Udeshi', '0772222222', 'N0. 23, Kandy road, Galaha', 'patient', 'default-avatar.png', '1', '', '2026-03-10 02:56:00', '2026-03-10 06:13:18', '');
INSERT INTO users VALUES('102', 'dr_Aruni', 'aruni@gmail.com', '$2y$10$eN9r4rl3axYiuheCVFtRkuXmP3UphSmVbdkUy8HycaM02hUlSr/2e', 'Dr.Aruni Chathumika', '0751111111', 'Galaha', 'doctor', 'default-avatar.png', '1', '', '2026-03-10 08:50:48', '2026-03-10 08:50:48', '');
