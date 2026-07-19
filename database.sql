CREATE DATABASE IF NOT EXISTS care_group;
USE care_group;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'patient') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS specialties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    city_id INT NOT NULL,
    specialty_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    profile_image VARCHAR(255) DEFAULT NULL,
    bio TEXT,
    availability_slots JSON,
    is_approved TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE,
    FOREIGN KEY (specialty_id) REFERENCES specialties(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    medical_record_number VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('Pending', 'Cleared', 'Confirmed') DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Pending', 'Cleared', 'Confirmed') DEFAULT 'Pending',
    fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    published_date DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS diseases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    prevention TEXT NOT NULL,
    cure TEXT NOT NULL,
    image_path VARCHAR(255)
);

-- =============================================
-- SEED DATA (Combined from database.sql + seed_more.php)
-- =============================================

-- 1. Admin User
INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- 2. Cities
INSERT IGNORE INTO cities (name) VALUES 
('Karachi'), 
('Lahore'), 
('Islamabad'), 
('Rawalpindi'), 
('Peshawar'), 
('Quetta'), 
('Multan');

-- 3. Specialties
INSERT IGNORE INTO specialties (name) VALUES 
('Cardiologist'), 
('Neurologist'), 
('Orthopedic'), 
('Dermatologist'), 
('Pediatrician'), 
('General Physician');

-- 4. Doctor Users
INSERT IGNORE INTO users (username, password, role) VALUES 
('dr_ahmed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_fatima', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_tariq', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_ayesha', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_kamran', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_sadia', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_usman', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_hina', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_bilal', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_sana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_imran', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('dr_zara', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor');

-- 5. Doctor Profiles
INSERT IGNORE INTO doctors (user_id, city_id, specialty_id, name, gender, phone, email, address, fee, profile_image, bio, availability_slots) VALUES
(2, 1, 1, 'Dr. Ahmed Khan', 'Male', '0300-1234567', 'ahmed@care.com', 'DHA Phase 5, Karachi', 2500, 'doctor1.jpg', 'Experienced Cardiologist with 15 years in practice.', '[{"day":"Monday","start":"09:00","end":"14:00"}]'),
(3, 2, 2, 'Dr. Fatima Ali', 'Female', '0301-7654321', 'fatima@care.com', 'Gulberg, Lahore', 3000, 'doctor2.jpg', 'Specializes in Neurology and brain disorders.', '[{"day":"Tuesday","start":"10:00","end":"16:00"}]'),
(4, 3, 3, 'Dr. Tariq Mahmood', 'Male', '0302-1112223', 'tariq@care.com', 'F-8 Markaz, Islamabad', 2000, 'doctor3.jpg', 'Orthopedic surgeon handling joint issues.', '[{"day":"Wednesday","start":"11:00","end":"15:00"}]'),
(5, 1, 4, 'Dr. Ayesha Malik', 'Female', '0303-3334445', 'ayesha@care.com', 'Clifton, Karachi', 1500, 'doctor4.jpg', 'Expert Dermatologist for skin care.', '[{"day":"Thursday","start":"09:00","end":"13:00"}]'),
(6, 4, 5, 'Dr. Kamran Siddiqui', 'Male', '0304-5556667', 'kamran@care.com', 'Saddar, Rawalpindi', 1800, 'doctor5.jpg', 'Friendly Pediatrician for kids.', '[{"day":"Friday","start":"08:00","end":"12:00"}]'),
(7, 5, 6, 'Dr. Sadia Shah', 'Female', '0305-7778889', 'sadia@care.com', 'Hayatabad, Peshawar', 1200, 'doctor6.jpg', 'General Physician for regular checkups.', '[{"day":"Monday","start":"15:00","end":"20:00"}]'),
(8, 2, 1, 'Dr. Usman Qureshi', 'Male', '0306-9990001', 'usman@care.com', 'Johar Town, Lahore', 2500, 'doctor7.jpg', 'Cardiologist with focus on preventive care.', '[{"day":"Tuesday","start":"09:00","end":"14:00"}]'),
(9, 3, 2, 'Dr. Hina Abbas', 'Female', '0307-1212121', 'hina@care.com', 'Blue Area, Islamabad', 3000, 'doctor8.jpg', 'Neurologist dealing with chronic migraines.', '[{"day":"Wednesday","start":"10:00","end":"16:00"}]'),
(10, 1, 3, 'Dr. Bilal Raza', 'Male', '0308-3434343', 'bilal@care.com', 'Tariq Road, Karachi', 2000, 'doctor9.jpg', 'Sports injury specialist.', '[{"day":"Thursday","start":"11:00","end":"15:00"}]'),
(11, 2, 4, 'Dr. Sana Iqbal', 'Female', '0309-5656565', 'sana@care.com', 'Model Town, Lahore', 1500, 'doctor10.jpg', 'Skin laser specialist.', '[{"day":"Friday","start":"09:00","end":"13:00"}]'),
(12, 3, 5, 'Dr. Imran Haider', 'Male', '0310-7878787', 'imran@care.com', 'G-11, Islamabad', 1800, 'doctor11.jpg', 'Pediatric care expert.', '[{"day":"Monday","start":"08:00","end":"12:00"}]'),
(13, 4, 6, 'Dr. Zara Jamil', 'Female', '0311-9090909', 'zara@care.com', 'Bahria Town, Rawalpindi', 1200, 'doctor12.jpg', 'Experienced family doctor.', '[{"day":"Tuesday","start":"15:00","end":"20:00"}]');

-- =============================================
-- 6. NEWS (Original 3 + 3 from seed_more.php = 6 total)
-- =============================================
INSERT IGNORE INTO news (title, content, image_path, published_date) VALUES 
('New MRI Machine Installed at CARE', 'We are proud to announce the latest MRI technology for better diagnostics.', 'news1.jpg', '2026-06-01'),
('COVID-19 Vaccination Drive', 'Join our drive to ensure everyone is safe and vaccinated.', 'news2.jpg', '2026-06-15'),
('Health Camp in Rural Areas', 'CARE group is organizing free health camps for under-privileged areas.', 'news3.jpg', '2026-06-20'),
('New Pediatric Wing Opened', 'We are expanding our services for children with a brand new wing.', 'news4.jpg', '2026-07-01'),
('Annual Free Checkup Camp', 'CARE Group announces its annual free general checkup camp this August.', 'news5.jpg', '2026-07-05'),
('Advanced Robotic Surgery', 'Introducing robotic-assisted surgery for precision and faster recovery.', 'news6.jpg', '2026-07-10');

-- =============================================
-- 7. DISEASES (Original 3 + 3 from seed_more.php = 6 total)
-- =============================================
INSERT IGNORE INTO diseases (name, prevention, cure, image_path) VALUES 
('Dengue Fever', 'Prevent mosquito bites by using repellents and wearing full sleeves. Eliminate standing water.', 'Fluid replacement, pain relievers. Rest is essential.', 'disease1.jpg'),
('Diabetes', 'Maintain a healthy diet, exercise regularly, and monitor blood sugar levels.', 'Insulin therapy, oral medications, lifestyle changes.', 'disease2.jpg'),
('Hypertension', 'Reduce salt intake, manage stress, limit alcohol, and stay physically active.', 'Blood pressure medications, dietary modifications.', 'disease3.jpg'),
('Asthma', 'Avoid allergens, quit smoking, and stay active.', 'Inhalers, long-term control medications.', 'disease4.jpg'),
('Tuberculosis (TB)', 'Vaccination (BCG), good ventilation, and avoiding close contact with infected individuals.', 'Long course of multiple antibiotics (6-9 months).', 'disease5.jpg'),
('Malaria', 'Use mosquito nets, insect repellents, and antimalarial drugs.', 'Prescription antimalarial drugs depending on the parasite type.', 'disease6.jpg');