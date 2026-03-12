-- Medical Records Backup
-- Generated: 2026-03-02 22:24:04
-- Database: hospital_db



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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO medical_records VALUES('1', '7', '2', '2026-03-15', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Patient advised to rest and drink fluids', '2026-03-22', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('2', '8', '3', '2026-03-10', 'Upper Respiratory Infection', 'Antibiotics and cough syrup', 'Improvement noticed', '2026-03-17', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('3', '9', '4', '2026-03-05', 'Hypertension', 'Amlodipine 5mg daily', 'BP under control', '2026-04-05', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('4', '10', '5', '2026-03-01', 'Osteoarthritis', 'Painkillers and physiotherapy', 'Continue exercises', '2026-03-15', '', '2026-03-02 19:44:49');
INSERT INTO medical_records VALUES('5', '11', '6', '2026-02-28', 'Eczema', 'Topical cream and antihistamines', 'Avoid triggers', '2026-03-28', '', '2026-03-02 19:44:49');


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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO prescriptions VALUES('1', '7', '2', '2026-03-15', 'Viral Fever', 'Take after meals', '2026-03-22', '2026-03-02 19:44:49');
INSERT INTO prescriptions VALUES('2', '8', '3', '2026-03-10', 'Respiratory Infection', 'Complete the course', '2026-03-17', '2026-03-02 19:44:49');
INSERT INTO prescriptions VALUES('3', '9', '4', '2026-03-05', 'Hypertension', 'Take daily at same time', '2026-06-05', '2026-03-02 19:44:49');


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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO prescription_items VALUES('1', '1', 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals');
INSERT INTO prescription_items VALUES('2', '1', 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water');
INSERT INTO prescription_items VALUES('3', '2', 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals');
INSERT INTO prescription_items VALUES('4', '2', 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use');
INSERT INTO prescription_items VALUES('5', '3', 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning');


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
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `recorded_by` (`recorded_by`),
  CONSTRAINT `patient_progress_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `patient_progress_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO patient_progress VALUES('1', '9', '2026-03-01', '140', '90', '78', '75.50', '98.60', '110', '', '4');
INSERT INTO patient_progress VALUES('2', '9', '2026-03-08', '135', '85', '76', '75.00', '98.40', '115', '', '4');
INSERT INTO patient_progress VALUES('3', '9', '2026-03-15', '130', '82', '74', '74.50', '98.40', '108', '', '4');
INSERT INTO patient_progress VALUES('4', '7', '2026-03-15', '120', '80', '72', '70.00', '99.10', '95', '', '2');
INSERT INTO patient_progress VALUES('5', '8', '2026-03-10', '118', '78', '80', '62.50', '98.80', '90', '', '3');
