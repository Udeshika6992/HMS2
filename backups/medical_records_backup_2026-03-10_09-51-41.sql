-- Medical Records Backup
-- Generated: 2026-03-10 09:51:41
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
