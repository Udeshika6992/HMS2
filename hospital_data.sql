USE hospital_db;

-- Insert Settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_name', 'Delthota Divisional Hospital', 'text'),
('site_email', 'info@delthotahospital.lk', 'text'),
('site_phone', '+94 81 123 4567', 'text'),
('site_address', 'Delthota Road, Delthota, Sri Lanka', 'text'),
('emergency_phone', '1990', 'text'),
('working_hours', 'Mon-Fri: 8AM-8PM, Sat-Sun: 9AM-5PM', 'text');

-- Insert Departments
INSERT INTO departments (name, description, icon) VALUES
('General Medicine', 'General medical consultations and treatments for all ages', 'fa-stethoscope'),
('Pediatrics', 'Specialized healthcare for infants, children, and adolescents', 'fa-child'),
('Cardiology', 'Diagnosis and treatment of heart-related conditions', 'fa-heartbeat'),
('Orthopedics', 'Treatment of bone, joint, and muscle problems', 'fa-bone'),
('Dermatology', 'Skin, hair, and nail care and treatment', 'fa-allergies'),
('Gynecology', 'Women\'s health and reproductive system care', 'fa-female'),
('Neurology', 'Treatment of nervous system disorders', 'fa-brain'),
('Ophthalmology', 'Eye care and vision treatment', 'fa-eye');

-- Insert Admin User (password: Admin@123)
INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES 
('admin', 'admin@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', '0771234567', 'Delthota', 'admin');

-- Insert Doctors
INSERT INTO users (username, email, password, full_name, phone, address, role, profile_image) VALUES
('dr_kumara', 'dr.kumara@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Kumara Silva', '0771234567', 'Kandy', 'doctor', 'doctor1.jpg'),
('dr_perera', 'dr.perera@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Nimali Perera', '0772345678', 'Delthota', 'doctor', 'doctor2.jpg'),
('dr_fernando', 'dr.fernando@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Priyantha Fernando', '0773456789', 'Gampola', 'doctor', 'doctor3.jpg'),
('dr_bandara', 'dr.bandara@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Malini Bandara', '0774567890', 'Kandy', 'doctor', 'doctor4.jpg'),
('dr_jayawardena', 'dr.jayawardena@hospital.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Sunil Jayawardena', '0775678901', 'Delthota', 'doctor', 'doctor5.jpg');

-- Insert Doctor Details
INSERT INTO doctors (user_id, specialization, qualification, experience, department_id, available_days, available_time_start, available_time_end, about) VALUES
(2, 'General Physician', 'MBBS, MD (Internal Medicine)', 15, 1, 'Mon,Tue,Wed,Thu,Fri', '09:00:00', '16:00:00', 'Dr. Kumara Silva is a highly experienced general physician with over 15 years of practice. He specializes in internal medicine and preventive healthcare.'),
(3, 'Pediatrician', 'MBBS, DCH, MD (Pediatrics)', 12, 2, 'Mon,Wed,Fri', '10:00:00', '15:00:00', 'Dr. Nimali Perera is a compassionate pediatrician dedicated to children\'s health and development.'),
(4, 'Cardiologist', 'MBBS, MD, DM (Cardiology)', 18, 3, 'Tue,Thu,Sat', '09:00:00', '14:00:00', 'Dr. Priyantha Fernando is a senior cardiologist specializing in heart disease prevention and treatment.'),
(5, 'Orthopedic Surgeon', 'MBBS, MS (Ortho)', 10, 4, 'Mon,Tue,Thu,Fri', '08:00:00', '15:00:00', 'Dr. Malini Bandara specializes in bone and joint surgeries with advanced training in sports injuries.'),
(6, 'Dermatologist', 'MBBS, DVD', 8, 5, 'Wed,Thu,Fri,Sat', '09:00:00', '13:00:00', 'Dr. Sunil Jayawardena treats various skin conditions with modern dermatological techniques.');

-- Insert Patients
INSERT INTO users (username, email, password, full_name, phone, address, role, profile_image) VALUES
('saman_p', 'saman.p@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Saman Perera', '0711234567', '123 Main St, Delthota', 'patient', 'patient1.jpg'),
('nimali_f', 'nimali.f@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nimali Fernando', '0722345678', '45 Lake Road, Delthota', 'patient', 'patient2.jpg'),
('kamal_s', 'kamal.s@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kamal Silva', '0773456789', '78 Temple Street, Delthota', 'patient', 'patient3.jpg'),
('malini_d', 'malini.d@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Malini Dissanayake', '0764567890', '234 New Town, Delthota', 'patient', 'patient4.jpg'),
('priyantha_w', 'priyantha.w@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Priyantha Wijesinghe', '0705678901', '567 Hill Street, Delthota', 'patient', 'patient5.jpg');

-- Insert Patient Details
INSERT INTO patients (user_id, date_of_birth, gender, blood_group, emergency_contact, emergency_name, allergies, chronic_diseases, current_medications) VALUES
(7, '1985-05-15', 'male', 'O+', '0771234567', 'Mrs. Perera', 'Penicillin', 'None', 'None'),
(8, '1990-08-22', 'female', 'A+', '0722345678', 'Mr. Fernando', 'None', 'Asthma', 'Inhaler'),
(9, '1978-11-10', 'male', 'B+', '0773456789', 'Mrs. Silva', 'Sulfa', 'Diabetes', 'Metformin'),
(10, '1982-03-18', 'female', 'AB+', '0764567890', 'Mr. Dissanayake', 'None', 'Hypertension', 'Amlodipine'),
(11, '1995-12-05', 'male', 'O-', '0705678901', 'Mrs. Wijesinghe', 'None', 'None', 'None');

-- Insert Appointments
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, symptoms, notes) VALUES
(7, 2, '2026-03-15', '10:00:00', 'completed', 'Fever, headache for 2 days', 'Prescribed paracetamol and rest'),
(8, 3, '2026-03-16', '14:30:00', 'confirmed', 'Cough and cold', 'Follow up in 3 days'),
(9, 4, '2026-03-17', '09:15:00', 'pending', 'Chest pain occasionally', 'ECG scheduled'),
(10, 5, '2026-03-18', '11:00:00', 'confirmed', 'Knee pain', 'X-ray requested'),
(11, 6, '2026-03-19', '15:30:00', 'pending', 'Skin rash', 'Allergy test recommended'),
(7, 3, '2026-03-20', '10:30:00', 'pending', 'Child fever', NULL);

-- Insert Medical Records
INSERT INTO medical_records (patient_id, doctor_id, record_date, diagnosis, treatment, notes, follow_up_date) VALUES
(7, 2, '2026-03-15', 'Viral Fever', 'Paracetamol 500mg twice daily for 3 days', 'Patient advised to rest and drink fluids', '2026-03-22'),
(8, 3, '2026-03-10', 'Upper Respiratory Infection', 'Antibiotics and cough syrup', 'Improvement noticed', '2026-03-17'),
(9, 4, '2026-03-05', 'Hypertension', 'Amlodipine 5mg daily', 'BP under control', '2026-04-05'),
(10, 5, '2026-03-01', 'Osteoarthritis', 'Painkillers and physiotherapy', 'Continue exercises', '2026-03-15'),
(11, 6, '2026-02-28', 'Eczema', 'Topical cream and antihistamines', 'Avoid triggers', '2026-03-28');

-- Insert Prescriptions
INSERT INTO prescriptions (patient_id, doctor_id, prescribed_date, diagnosis, notes, valid_until) VALUES
(7, 2, '2026-03-15', 'Viral Fever', 'Take after meals', '2026-03-22'),
(8, 3, '2026-03-10', 'Respiratory Infection', 'Complete the course', '2026-03-17'),
(9, 4, '2026-03-05', 'Hypertension', 'Take daily at same time', '2026-06-05');

-- Insert Prescription Items
INSERT INTO prescription_items (prescription_id, medicine_name, dosage, frequency, duration, instructions) VALUES
(1, 'Paracetamol', '500mg', 'Twice daily', '3 days', 'After meals'),
(1, 'Vitamin C', '500mg', 'Once daily', '5 days', 'With water'),
(2, 'Amoxicillin', '250mg', 'Three times daily', '5 days', 'After meals'),
(2, 'Cough Syrup', '10ml', 'Three times daily', '5 days', 'Shake well before use'),
(3, 'Amlodipine', '5mg', 'Once daily', '30 days', 'Morning');

-- Insert Patient Progress
INSERT INTO patient_progress (patient_id, recorded_date, blood_pressure_systolic, blood_pressure_diastolic, heart_rate, weight, temperature, blood_sugar, recorded_by) VALUES
(9, '2026-03-01', 140, 90, 78, 75.5, 98.6, 110, 4),
(9, '2026-03-08', 135, 85, 76, 75.0, 98.4, 115, 4),
(9, '2026-03-15', 130, 82, 74, 74.5, 98.4, 108, 4),
(7, '2026-03-15', 120, 80, 72, 70.0, 99.1, 95, 2),
(8, '2026-03-10', 118, 78, 80, 62.5, 98.8, 90, 3);

-- Insert Notifications
INSERT INTO notifications (user_id, title, message, type) VALUES
(7, 'Appointment Confirmed', 'Your appointment with Dr. Kumara Silva on 2026-03-15 at 10:00 AM has been confirmed.', 'appointment'),
(8, 'Appointment Reminder', 'Reminder: You have an appointment tomorrow at 2:30 PM with Dr. Nimali Perera.', 'reminder'),
(9, 'New Prescription', 'Dr. Priyantha Fernando has issued a new prescription for you.', 'system'),
(2, 'New Appointment', 'You have a new appointment with patient Saman Perera on 2026-03-20.', 'appointment'),
(3, 'Appointment Cancelled', 'Your appointment with patient Kamal Silva has been cancelled.', 'appointment');

-- Insert Feedback
INSERT INTO feedback (patient_id, doctor_id, rating, comment) VALUES
(7, 2, 5, 'Excellent doctor! Very thorough examination and clear explanation.'),
(8, 3, 5, 'Dr. Perera is wonderful with children. My daughter loves visiting her.'),
(9, 4, 4, 'Good experience overall. Dr. Fernando explained everything well.'),
(10, 5, 5, 'Very professional and caring. Treatment worked well.'),
(11, 6, 5, 'Skin condition improved significantly. Thank you doctor!');

-- Insert Gallery Images
INSERT INTO gallery (title, description, image_path, category) VALUES
('Hospital Building', 'Main building of Delthota Divisional Hospital', 'hospital-building.jpg', 'facility'),
('Emergency Unit', '24/7 emergency care facility', 'emergency-unit.jpg', 'facility'),
('General Ward', 'Comfortable patient ward with modern amenities', 'general-ward.jpg', 'facility'),
('Operation Theater', 'Modern surgical facility', 'operation-theater.jpg', 'department'),
('Pediatric Department', 'Child-friendly healthcare environment', 'pediatric-dept.jpg', 'department'),
('Medical Team', 'Our dedicated team of doctors and nurses', 'medical-team.jpg', 'staff'),
('Doctors Conference', 'Weekly medical review meeting', 'doctors-conference.jpg', 'staff'),
('MRI Scanner', 'State-of-the-art diagnostic equipment', 'mri-scanner.jpg', 'equipment'),
('X-Ray Machine', 'Digital X-ray system', 'xray-machine.jpg', 'equipment'),
('Laboratory', 'Modern diagnostic laboratory', 'laboratory.jpg', 'equipment');

-- Insert Blog Posts
INSERT INTO blog_posts (title, content, excerpt, image, category, author_id, status) VALUES
('10 Tips for a Healthy Heart', 'Maintaining a healthy heart is crucial for overall well-being. Here are 10 essential tips...', 'Learn how to keep your heart healthy with these simple tips.', 'heart-health.jpg', 'Cardiology', 4, 'published'),
('Understanding Childhood Vaccinations', 'Vaccinations are essential for protecting children from serious diseases...', 'A comprehensive guide to childhood immunization schedule.', 'vaccination.jpg', 'Pediatrics', 3, 'published'),
('Managing Diabetes Naturally', 'Diabetes can be managed effectively with proper diet and lifestyle changes...', 'Natural ways to control blood sugar levels.', 'diabetes.jpg', 'General Medicine', 2, 'published'),
('Skin Care in Summer', 'Protect your skin during hot summer months with these tips...', 'Essential summer skin care routine.', 'skincare.jpg', 'Dermatology', 6, 'published'),
('Exercise for Bone Health', 'Regular exercise is key to maintaining strong bones and preventing osteoporosis...', 'Best exercises for bone strength.', 'exercise.jpg', 'Orthopedics', 5, 'published');

-- Insert FAQs
INSERT INTO faq (question, answer, category, display_order) VALUES
('What are your hospital visiting hours?', 'Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.', 'General', 1),
('How do I book an appointment?', 'You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.', 'Appointments', 1),
('Is there parking available?', 'Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.', 'Facilities', 2),
('How early should I arrive for my appointment?', 'Please arrive at least 15 minutes before your scheduled appointment time for registration.', 'Appointments', 2),
('Can I cancel or reschedule my appointment?', 'Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.', 'Appointments', 3),
('How can I access my medical records?', 'You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.', 'Medical Records', 1),
('Are my medical records private?', 'Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.', 'Medical Records', 2),
('Do you accept health insurance?', 'Yes, we accept most major health insurance providers. Please bring your insurance card to your appointment.', 'Billing', 1),
('What should I bring to my appointment?', 'Please bring your ID, insurance card, list of current medications, and any relevant medical records or test results.', 'Appointments', 4),
('Is there a pharmacy on site?', 'Yes, we have a 24/7 pharmacy with all essential medications available.', 'Facilities', 1);

-- Insert Site Content
INSERT INTO site_content (page, title, content, meta_description, meta_keywords) VALUES
('privacy-policy', 'Privacy Policy', 'At Delthota Divisional Hospital, we are committed to protecting your privacy and ensuring the security of your personal information. This privacy policy explains how we collect, use, and safeguard your data when you use our services.\n\nInformation We Collect:\n- Personal information (name, contact details, date of birth)\n- Medical history and health records\n- Appointment information\n- Payment information\n\nHow We Use Your Information:\n- To provide medical care and treatment\n- To schedule and manage appointments\n- To communicate with you about your healthcare\n- To improve our services\n\nData Security:\nWe implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.\n\nYour Rights:\nYou have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.\n\nContact Us:\nIf you have any questions about this privacy policy, please contact us at privacy@delthotahospital.lk', 'Privacy policy for Delthota Divisional Hospital', 'privacy, data protection, healthcare privacy'),
('terms', 'Terms and Conditions', 'Welcome to Delthota Divisional Hospital. By using our services and website, you agree to comply with and be bound by the following terms and conditions.\n\nAppointments and Cancellations:\n- Appointments must be booked in advance\n- Please arrive 15 minutes before scheduled time\n- Cancellations should be made at least 2 hours in advance\n- Repeated no-shows may result in restricted booking privileges\n\nMedical Records:\n- You have the right to access your medical records\n- Records are confidential and protected by law\n- Request for records may take up to 7 working days\n\nPayments and Insurance:\n- Payment is due at the time of service\n- We accept cash, credit cards, and most insurance plans\n- Please verify your insurance coverage before your visit\n\nWebsite Usage:\n- Content is for informational purposes only\n- Not a substitute for professional medical advice\n- Links to external sites are not endorsements\n\nLimitation of Liability:\nDelthota Divisional Hospital shall not be liable for any damages arising from the use of our services or website.\n\nChanges to Terms:\nWe reserve the right to modify these terms at any time. Continued use of our services constitutes acceptance of updated terms.', 'Terms and conditions for Delthota Divisional Hospital', 'terms, conditions, hospital policies');

-- Insert Activity Logs
INSERT INTO activity_logs (user_id, action, ip_address) VALUES
(1, 'User logged in', '192.168.1.100'),
(2, 'Viewed appointments', '192.168.1.101'),
(7, 'Booked appointment', '192.168.1.102'),
(1, 'Added new doctor', '192.168.1.100'),
(3, 'Updated medical record', '192.168.1.103');

