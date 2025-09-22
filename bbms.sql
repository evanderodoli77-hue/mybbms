DROP DATABASE IF EXISTS bbms;
CREATE DATABASE bbms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bbms;

-- Users table (admins/staff)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

  -- Donors table
CREATE TABLE donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  gender ENUM('Male','Female','Other') NOT NULL,
  phone VARCHAR(50),
  address VARCHAR(255),
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  last_donation_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Donations table
CREATE TABLE donations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  volume_ml INT NOT NULL,
  donation_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
);

-- Requests table (blood requests from patients/hospitals)
CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_name VARCHAR(150) NOT NULL,
  hospital VARCHAR(150) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  volume_ml INT NOT NULL,
  request_date DATE NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Screened blood results table
CREATE TABLE screened (
  id INT AUTO_INCREMENT PRIMARY KEY,
  request_id INT NOT NULL,
  result ENUM('safe','unsafe') NOT NULL,
  notes TEXT,
  screened_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

-- email Log table(optional if using email feature)
CREATE TABLE email_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  to_email VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed admin user (password = admin123)
INSERT INTO users (name, email, password_hash) VALUES
('Administrator', 'admin@example.com', '$2y$10$FvtsJgbln5S9g6J4lS5lqO3mW7Zb9Mdu.M7F9MI7xE6oU1B7R9f5W');
