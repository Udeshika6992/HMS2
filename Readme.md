===============================================================================
HOSPITAL MANAGEMENT SYSTEM (HMS2) - Delthota Hospital
===============================================================================

A simple web system for Delthota Divisional Hospital to manage patients,
doctors, appointments and health records.

===============================================================================
WHAT YOU NEED
===============================================================================

- XAMPP (free from apachefriends.org)
- Web browser (Chrome, Firefox, etc.)
- This project folder

===============================================================================
QUICK SETUP (5 Minutes)
===============================================================================

1. Install XAMPP and start Apache & MySQL

2. Copy this HMS2 folder to:
   C:\xampp\htdocs\HMS2

3. Open phpMyAdmin: http://localhost/phpmyadmin
   - Create new database: hospital_db
   - Import the file: sql/hospital_db.sql

4. Open browser and go to:
   http://localhost/HMS2

5. Login with:
   Admin - Username: admin | Password: Admin@123

===============================================================================
DEFAULT LOGINS (FOR TESTING)
===============================================================================

ADMIN:
Username: admin
Password: Admin@123

DOCTORS:
Username: dr_kumara   | Password: Doctor@123
Username: dr_perera   | Password: Doctor@123

PATIENTS:
Username: patient1    | Password: Patient@123
Username: patient2    | Password: Patient@123

===============================================================================
WHAT EACH USER CAN DO
===============================================================================

PATIENT
- Register / Login
- Book appointments with doctors
- View my appointments
- See my medical history
- Download prescriptions
- Track my health (weight, BP, heart rate)
- See progress charts
- Give feedback

DOCTOR
- See today's appointments
- Confirm or cancel appointments
- Add medical records for patients
- Write prescriptions
- View patient health progress
- Set my available days and times

ADMIN
- See dashboard with statistics
- Add / edit / delete users
- Manage doctors and departments
- View all appointments
- Generate reports
- Backup database

===============================================================================
FOLDER STRUCTURE (Simple View)
===============================================================================

HMS2/
│
├── index.php              - Homepage
├── config.php             - Database settings
├── functions.php          - Helper functions
│
├── /assets                - CSS, JS, images
├── /includes              - Header, footer, sidebars
├── /auth                  - Login, register pages
├── /public                - Public website pages
├── /patient               - Patient panel
├── /doctor                - Doctor panel
├── /admin                 - Admin panel
└── /sql                   - Database file (hospital_db.sql)

===============================================================================
COMMON PROBLEMS & FIXES
===============================================================================

PROBLEM: "Database connection failed"
FIX: Open config.php and check:
      $db_user = 'root';
      $db_pass = ''; (leave empty for XAMPP)
      $db_name = 'hospital_db';

PROBLEM: "404 page not found"
FIX: Make sure folder is in C:\xampp\htdocs\HMS2
      Use URL: http://localhost/HMS2

PROBLEM: "Cannot login"
FIX: Use default logins above
      Make sure database imported correctly

PROBLEM: "Blank white page"
FIX: Add these lines to config.php to see errors:
      error_reporting(E_ALL);
      ini_set('display_errors', 1);

===============================================================================
NEED HELP?
===============================================================================

Project by: M.G. Udeshika Saman Kumari
Student ID: 20288897
University: Cardiff Metropolitan University
Institute: ICBT Kandy Campus

===============================================================================
THANK YOU
===============================================================================