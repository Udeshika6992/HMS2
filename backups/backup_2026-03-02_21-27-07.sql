-- Database Backup
-- Generated: 2026-03-02 21:27:07
-- Database: hospital_db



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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO activity_logs VALUES('1', '1', 'User logged in', '192.168.1.100', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('2', '2', 'Viewed appointments', '192.168.1.101', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('3', '7', 'Booked appointment', '192.168.1.102', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('4', '1', 'Added new doctor', '192.168.1.100', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('5', '3', 'Updated medical record', '192.168.1.103', '', '2026-03-02 19:44:50');
INSERT INTO activity_logs VALUES('6', '12', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:48:51');
INSERT INTO activity_logs VALUES('7', '12', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 19:50:21');
INSERT INTO activity_logs VALUES('8', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:12:25');
INSERT INTO activity_logs VALUES('9', '1', 'Updated user: admin2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:13:17');
INSERT INTO activity_logs VALUES('10', '1', 'Created new user: Saman', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:14:07');
INSERT INTO activity_logs VALUES('11', '1', 'Changed role for user Saman from patient to doctor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:14:25');
INSERT INTO activity_logs VALUES('12', '1', 'Added new department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 20:59:56');
INSERT INTO activity_logs VALUES('13', '1', 'Assigned head to department: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:00:14');
INSERT INTO activity_logs VALUES('14', '1', 'Deleted department ID: 9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-02 21:00:32');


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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO appointments VALUES('1', '7', '2', '2026-03-15', '10:00:00', 'completed', 'Fever, headache for 2 days', 'Prescribed paracetamol and rest', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('2', '8', '3', '2026-03-16', '14:30:00', 'confirmed', 'Cough and cold', 'Follow up in 3 days', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('3', '9', '4', '2026-03-17', '09:15:00', 'pending', 'Chest pain occasionally', 'ECG scheduled', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('4', '10', '5', '2026-03-18', '11:00:00', 'confirmed', 'Knee pain', 'X-ray requested', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('5', '11', '6', '2026-03-19', '15:30:00', 'pending', 'Skin rash', 'Allergy test recommended', '2026-03-02 19:44:49');
INSERT INTO appointments VALUES('6', '7', '3', '2026-03-20', '10:30:00', 'pending', 'Child fever', '', '2026-03-02 19:44:49');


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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO blog_posts VALUES('1', '10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', '4', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('2', 'Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', '3', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('3', 'Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', '2', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('4', 'Skin Care in Summer', 'Protect your skin during hot summer months with these tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', '6', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO blog_posts VALUES('5', 'Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', '5', 'published', '0', '2026-03-02 19:44:49', '2026-03-02 19:44:49');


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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO departments VALUES('1', 'General Medicine', 'General medical consultations and treatments for all ages', '', 'fa-stethoscope', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('2', 'Pediatrics', 'Specialized healthcare for infants, children, and adolescents', '', 'fa-child', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('3', 'Cardiology', 'Diagnosis and treatment of heart-related conditions', '', 'fa-heartbeat', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('4', 'Orthopedics', 'Treatment of bone, joint, and muscle problems', '', 'fa-bone', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('5', 'Dermatology', 'Skin, hair, and nail care and treatment', '', 'fa-allergies', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('6', 'Gynecology', 'Women\'s health and reproductive system care', '', 'fa-female', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('7', 'Neurology', 'Treatment of nervous system disorders', '', 'fa-brain', '2026-03-02 19:44:49');
INSERT INTO departments VALUES('8', 'Ophthalmology', 'Eye care and vision treatment', '', 'fa-eye', '2026-03-02 19:44:49');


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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO doctors VALUES('1', '2', 'General Physician', 'MBBS, MD (Internal Medicine)', '15', '1', '0.00', 'Mon,Tue,Wed,Thu,Fri', '09:00:00', '16:00:00', 'Dr. Kumara Silva is a highly experienced general physician with over 15 years of practice. He specializes in internal medicine and preventive healthcare.');
INSERT INTO doctors VALUES('2', '3', 'Pediatrician', 'MBBS, DCH, MD (Pediatrics)', '12', '2', '0.00', 'Mon,Wed,Fri', '10:00:00', '15:00:00', 'Dr. Nimali Perera is a compassionate pediatrician dedicated to children\'s health and development.');
INSERT INTO doctors VALUES('3', '4', 'Cardiologist', 'MBBS, MD, DM (Cardiology)', '18', '3', '0.00', 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Dr. Priyantha Fernando is a senior cardiologist specializing in heart disease prevention and treatment.');
INSERT INTO doctors VALUES('4', '5', 'Orthopedic Surgeon', 'MBBS, MS (Ortho)', '10', '4', '0.00', 'Mon,Tue,Thu,Fri', '08:00:00', '15:00:00', 'Dr. Malini Bandara specializes in bone and joint surgeries with advanced training in sports injuries.');
INSERT INTO doctors VALUES('5', '6', 'Dermatologist', 'MBBS, DVD', '8', '5', '0.00', 'Wed,Thu,Fri,Sat', '09:00:00', '13:00:00', 'Dr. Sunil Jayawardena treats various skin conditions with modern dermatological techniques.');
INSERT INTO doctors VALUES('6', '14', '', '', '0', '', '0.00', '', '', '', '');


CREATE TABLE `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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


CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO feedback VALUES('1', '7', '2', '5', 'Excellent doctor! Very thorough examination and clear explanation.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('2', '8', '3', '5', 'Dr. Perera is wonderful with children. My daughter loves visiting her.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('3', '9', '4', '4', 'Good experience overall. Dr. Fernando explained everything well.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('4', '10', '5', '5', 'Very professional and caring. Treatment worked well.', '2026-03-02 19:44:49');
INSERT INTO feedback VALUES('5', '11', '6', '5', 'Skin condition improved significantly. Thank you doctor!', '2026-03-02 19:44:49');


CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` enum('facility','department','staff','equipment') DEFAULT 'facility',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO notifications VALUES('1', '7', 'Appointment Confirmed', 'Your appointment with Dr. Kumara Silva on 2026-03-15 at 10:00 AM has been confirmed.', 'appointment', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('2', '8', 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 2:30 PM with Dr. Nimali Perera.', 'reminder', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('3', '9', 'New Prescription', 'Dr. Priyantha Fernando has issued a new prescription for you.', 'system', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('4', '2', 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-20.', 'appointment', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('5', '3', 'Appointment Cancelled', 'Your appointment with patient Kamal Silva has been cancelled.', 'appointment', '0', '2026-03-02 19:44:49');
INSERT INTO notifications VALUES('6', '12', 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system', '0', '2026-03-02 19:48:24');


CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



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
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO patients VALUES('1', '7', '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None');
INSERT INTO patients VALUES('2', '8', '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler');
INSERT INTO patients VALUES('3', '9', '1978-11-10', 'male', 'B+', '0773456789', 'Mrs. Silva', 'Sulfa', 'Diabetes', 'Metformin');
INSERT INTO patients VALUES('4', '10', '1982-03-18', 'female', 'AB+', '0764567890', 'Mr. Dissanayake', 'None', 'Hypertension', 'Amlodipine');
INSERT INTO patients VALUES('5', '11', '1995-12-05', 'male', 'O-', '0705678901', 'Mrs. Wijesinghe', 'None', 'None', 'None');
INSERT INTO patients VALUES('6', '12', '2022-02-16', 'female', 'AB+', '', '', '', '', '');
INSERT INTO patients VALUES('7', '14', '', '', '', '', '', '', '', '');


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


CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO settings VALUES('1', 'site_name', 'Delthota Divisional Hospital', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('2', 'site_email', 'info@delthotahospital.lk', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('3', 'site_phone', '+94 81 123 4567', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('4', 'site_address', 'Delthota Road, Delthota, Sri Lanka', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('5', 'emergency_phone', '1990', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');
INSERT INTO settings VALUES('6', 'working_hours', 'Mon-Fri: 8AM-8PM, Sat-Sun: 9AM-5PM', 'text', '2026-03-02 19:44:49', '2026-03-02 19:44:49');


CREATE TABLE `site_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_content VALUES('1', 'privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy', '2026-03-02 19:44:49');
INSERT INTO site_content VALUES('2', 'terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies', '2026-03-02 19:44:49');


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
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO users VALUES('1', 'admin', 'admin@hospital.lk', '$2y$10$FBYmmwm5yrXF5oGNLEEzkeS2cGKKFMla78229rXDzXcbGlimK3n4y', 'System Administrator', '0771234567', 'Delthota', 'admin', 'default-avatar.png', '1', '2026-03-02 20:12:25', '2026-03-02 19:44:49', '2026-03-02 20:12:25');
INSERT INTO users VALUES('2', 'dr_kumara', 'dr.kumara@hospital.lk', '$2y$10$hg9.vHq4swh9M74QrPXXEuNizWYRLfRf.98nRmSo5RBtq4nSMA5LK', 'Dr. Kumara Silva', '0771234567', 'Kandy', 'doctor', 'doctor1.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('3', 'dr_perera', 'dr.perera@hospital.lk', '$2y$10$hg9.vHq4swh9M74QrPXXEuNizWYRLfRf.98nRmSo5RBtq4nSMA5LK', 'Dr. Nimali Perera', '0772345678', 'Delthota', 'doctor', 'doctor2.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('4', 'dr_fernando', 'dr.fernando@hospital.lk', '$2y$10$hg9.vHq4swh9M74QrPXXEuNizWYRLfRf.98nRmSo5RBtq4nSMA5LK', 'Dr. Priyantha Fernando', '0773456789', 'Gampola', 'doctor', 'doctor3.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('5', 'dr_bandara', 'dr.bandara@hospital.lk', '$2y$10$hg9.vHq4swh9M74QrPXXEuNizWYRLfRf.98nRmSo5RBtq4nSMA5LK', 'Dr. Malini Bandara', '0774567890', 'Kandy', 'doctor', 'doctor4.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('6', 'dr_jayawardena', 'dr.jayawardena@hospital.lk', '$2y$10$hg9.vHq4swh9M74QrPXXEuNizWYRLfRf.98nRmSo5RBtq4nSMA5LK', 'Dr. Sunil Jayawardena', '0775678901', 'Delthota', 'doctor', 'doctor5.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('7', 'saman_p', 'saman.p@gmail.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Saman Perera', '0711234567', '123 Main St, Delthota', 'patient', 'patient1.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('8', 'nimali_f', 'nimali.f@yahoo.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Nimali Fernando', '0722345678', '45 Lake Road, Delthota', 'patient', 'patient2.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('9', 'kamal_s', 'kamal.s@gmail.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Kamal Silva', '0773456789', '78 Temple Street, Delthota', 'patient', 'patient3.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('10', 'malini_d', 'malini.d@hotmail.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Malini Dissanayake', '0764567890', '234 New Town, Delthota', 'patient', 'patient4.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('11', 'priyantha_w', 'priyantha.w@gmail.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Priyantha Wijesinghe', '0705678901', '567 Hill Street, Delthota', 'patient', 'patient5.jpg', '1', '', '2026-03-02 19:44:49', '2026-03-02 20:11:22');
INSERT INTO users VALUES('12', 'Udeshika', 'udeshika@gmail.com', '$2y$10$TxUnFgLmIC1/YV0PPJUu/.TFmv7L5uA1uQJ0DmNB3sjrnitOyJyqu', 'Udeshika Kumari', '0777777771', 'galaha', 'patient', 'default-avatar.png', '1', '2026-03-02 19:48:51', '2026-03-02 19:48:24', '2026-03-02 20:11:22');
INSERT INTO users VALUES('13', 'admin2', 'admin2@gmail.com', '$2y$10$FBYmmwm5yrXF5oGNLEEzkeS2cGKKFMla78229rXDzXcbGlimK3n4y', 'admin2', '0771111111', 'galaha', 'admin', 'default-avatar.png', '1', '', '2026-03-02 20:03:16', '2026-03-02 20:11:22');
INSERT INTO users VALUES('14', 'Saman', 'saman@gmail.com', '$2y$10$t13.lZM0ckvXL2AUB/w8iek30XaQz7BPGIqE9qoWQ8HuO66UiUTSq', 'Saman', '0777777777', 'galaha', 'doctor', 'default-avatar.png', '1', '', '2026-03-02 20:14:07', '2026-03-02 20:14:25');
