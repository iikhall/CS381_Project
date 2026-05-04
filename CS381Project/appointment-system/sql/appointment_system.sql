-- ============================================================
-- University Appointment Scheduling System
-- Database: appointment_system
-- Default password for all sample accounts: password
-- ============================================================

CREATE DATABASE IF NOT EXISTS appointment_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE appointment_system;

-- ============================================================
-- DROP TABLES (safe re-run order)
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS time_slots;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE users (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)    NOT NULL,
    student_id  VARCHAR(20)     DEFAULT NULL,
    email       VARCHAR(150)    NOT NULL,
    password    VARCHAR(255)    NOT NULL,
    role        ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_email      (email),
    UNIQUE KEY uq_student_id (student_id),
    INDEX idx_role (role)
);

-- ============================================================
-- TABLE: staff
-- ============================================================
CREATE TABLE staff (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    department  VARCHAR(100)    NOT NULL,
    role        ENUM('lecturer','advisor','service') NOT NULL,
    email       VARCHAR(150)    NOT NULL,
    UNIQUE KEY uq_email (email),
    INDEX idx_role (role)
);

-- ============================================================
-- TABLE: services
-- ============================================================
CREATE TABLE services (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_name    VARCHAR(100) NOT NULL,
    description     TEXT         DEFAULT NULL
);

-- ============================================================
-- TABLE: time_slots
-- ============================================================
CREATE TABLE time_slots (
    id                  INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    staff_id            INT UNSIGNED    DEFAULT NULL,
    service_id          INT UNSIGNED    DEFAULT NULL,
    slot_date           DATE            NOT NULL,
    slot_time           TIME            NOT NULL,
    availability_status ENUM('available','booked','cancelled') NOT NULL DEFAULT 'available',
    FOREIGN KEY (staff_id)   REFERENCES staff(id)    ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_date   (slot_date),
    INDEX idx_status (availability_status)
);

-- ============================================================
-- TABLE: appointments
-- ============================================================
CREATE TABLE appointments (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    student_id  INT UNSIGNED    NOT NULL,
    slot_id     INT UNSIGNED    NOT NULL,
    status      ENUM('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
    notes       TEXT            DEFAULT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id)       ON DELETE CASCADE,
    FOREIGN KEY (slot_id)    REFERENCES time_slots(id)  ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_status  (status)
);

-- ============================================================
-- SAMPLE DATA: users  (12 records)
-- All passwords = 'password'
-- Hash verified with PHP password_verify()
-- ============================================================
INSERT INTO users (full_name, student_id, email, password, role) VALUES
('System Administrator',  NULL,         'admin@university.edu',          '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Academic Office Staff', NULL,         'staff@university.edu',          '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Alice Johnson',         'STU2024001', 'alice.johnson@student.edu',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Bob Martinez',          'STU2024002', 'bob.martinez@student.edu',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Carol White',           'STU2024003', 'carol.white@student.edu',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('David Lee',             'STU2024004', 'david.lee@student.edu',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Emma Davis',            'STU2024005', 'emma.davis@student.edu',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Frank Brown',           'STU2024006', 'frank.brown@student.edu',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Grace Taylor',          'STU2024007', 'grace.taylor@student.edu',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Henry Anderson',        'STU2024008', 'henry.anderson@student.edu',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Isabel Garcia',         'STU2024009', 'isabel.garcia@student.edu',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Jack Thompson',         'STU2024010', 'jack.thompson@student.edu',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- ============================================================
-- SAMPLE DATA: staff  (12 records)
-- ============================================================
INSERT INTO staff (name, department, role, email) VALUES
('Dr. Sarah Mitchell',  'Computer Science',        'lecturer', 's.mitchell@university.edu'),
('Prof. Robert Chen',   'Mathematics',             'lecturer', 'r.chen@university.edu'),
('Dr. Laura Adams',     'Physics',                 'lecturer', 'l.adams@university.edu'),
('Prof. Michael Scott', 'Business Administration', 'lecturer', 'm.scott@university.edu'),
('Dr. Emily Turner',    'Engineering',             'lecturer', 'e.turner@university.edu'),
('Dr. James Wilson',    'Chemistry',               'lecturer', 'j.wilson@university.edu'),
('Ms. Patricia Moore',  'Academic Affairs',        'advisor',  'p.moore@university.edu'),
('Mr. Steven Clark',    'Career Development',      'advisor',  's.clark@university.edu'),
('Ms. Jennifer Hall',   'Financial Aid',           'advisor',  'j.hall@university.edu'),
('Mr. Thomas Wright',   'International Affairs',   'advisor',  't.wright@university.edu'),
('Mr. Daniel Harris',   'IT Department',           'service',  'd.harris@university.edu'),
('Ms. Linda Robinson',  'Library Services',        'service',  'l.robinson@university.edu');

-- ============================================================
-- SAMPLE DATA: services  (12 records)
-- ============================================================
INSERT INTO services (service_name, description) VALUES
('Academic Advising',          'General academic guidance, course selection, and degree planning assistance'),
('Career Counseling',          'Career path guidance, resume review, interview preparation, and job search'),
('Financial Aid Consultation', 'Scholarship information, student loan guidance, and financial planning'),
('Library Research Support',   'Research assistance, database access, citation help, and source evaluation'),
('IT Support Services',        'Technical assistance with university systems, accounts, and software tools'),
('Mental Health Counseling',   'Confidential counseling services and mental wellness resource referrals'),
('International Student Help', 'Visa guidance, cultural integration support, and international affairs'),
('Disability Services',        'Accommodation requests, disability support planning and coordination'),
('Registration & Records',     'Course registration assistance, transcript requests, enrollment management'),
('Student Affairs',            'General student support, grievance resolution, and campus life guidance'),
('Research Supervision',       'Faculty-supervised research mentorship, project planning, and guidance'),
('Graduate Studies Advising',  'Graduate program advising, thesis support, and postgraduate planning');

-- ============================================================
-- SAMPLE DATA: time_slots  (20 records)
-- Slots 1-10 are 'booked' (matched by appointments below)
-- Slots 11-12 are 'available' (freed after cancellation)
-- Slots 13-20 are 'available' (open for new bookings)
-- ============================================================
INSERT INTO time_slots (staff_id, service_id, slot_date, slot_time, availability_status) VALUES
-- Booked slots (1–10)
(1,  1,  DATE_ADD(CURDATE(), INTERVAL 1 DAY),  '09:00:00', 'booked'),
(1,  1,  DATE_ADD(CURDATE(), INTERVAL 1 DAY),  '10:00:00', 'booked'),
(2,  1,  DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '09:00:00', 'booked'),
(2,  11, DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '10:00:00', 'booked'),
(3,  2,  DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '13:00:00', 'booked'),
(4,  3,  DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '09:30:00', 'booked'),
(5,  11, DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '11:00:00', 'booked'),
(7,  1,  DATE_ADD(CURDATE(), INTERVAL 4 DAY),  '09:00:00', 'booked'),
(8,  2,  DATE_ADD(CURDATE(), INTERVAL 4 DAY),  '11:00:00', 'booked'),
(9,  3,  DATE_ADD(CURDATE(), INTERVAL 5 DAY),  '10:00:00', 'booked'),
-- Available slots (11–20)
(1,  1,  DATE_ADD(CURDATE(), INTERVAL 1 DAY),  '14:00:00', 'available'),
(10, 7,  DATE_ADD(CURDATE(), INTERVAL 6 DAY),  '09:00:00', 'available'),
(3,  2,  DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '15:00:00', 'available'),
(4,  3,  DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '10:30:00', 'available'),
(5,  11, DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '14:00:00', 'available'),
(7,  1,  DATE_ADD(CURDATE(), INTERVAL 4 DAY),  '10:30:00', 'available'),
(8,  2,  DATE_ADD(CURDATE(), INTERVAL 5 DAY),  '09:00:00', 'available'),
(9,  3,  DATE_ADD(CURDATE(), INTERVAL 5 DAY),  '13:00:00', 'available'),
(11, 5,  DATE_ADD(CURDATE(), INTERVAL 7 DAY),  '09:00:00', 'available'),
(12, 4,  DATE_ADD(CURDATE(), INTERVAL 7 DAY),  '14:00:00', 'available');

-- ============================================================
-- SAMPLE DATA: appointments  (12 records)
-- student IDs: 3=Alice, 4=Bob, 5=Carol, 6=David, 7=Emma,
--              8=Frank, 9=Grace, 10=Henry, 11=Isabel, 12=Jack
-- ============================================================
INSERT INTO appointments (student_id, slot_id, status, notes) VALUES
(3,  1,  'approved',  'Need guidance on course registration for next semester'),
(4,  2,  'approved',  'Follow-up on advanced computer science coursework'),
(5,  3,  'pending',   'Requesting general academic planning session'),
(6,  4,  'approved',  'Research supervision for engineering thesis'),
(7,  5,  'pending',   'Career counseling and internship opportunities'),
(8,  6,  'approved',  'Financial aid and scholarship application review'),
(9,  7,  'pending',   'Research project mentorship meeting'),
(10, 8,  'pending',   'Academic advising for second-year course selection'),
(11, 9,  'approved',  'Career development and CV review session'),
(12, 10, 'pending',   'Financial aid consultation for upcoming semester'),
(3,  11, 'cancelled', 'Schedule conflict - rescheduled to a later slot'),
(4,  12, 'cancelled', 'Personal reasons - will book a new appointment');
