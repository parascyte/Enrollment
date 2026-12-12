CREATE DATABASE IF NOT EXISTS enrollment_db;
USE enrollment_db;

CREATE TABLE IF NOT EXISTS students (
  student_id VARCHAR(20) PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  program    VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS subjects (
  subject_code  VARCHAR(20) PRIMARY KEY,
  subject_title VARCHAR(150) NOT NULL,
  units         INT NOT NULL
);

CREATE TABLE IF NOT EXISTS enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id   VARCHAR(20) NOT NULL,
  subject_code VARCHAR(20) NOT NULL,
  enrolled_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_enrollment (student_id, subject_code),
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (subject_code) REFERENCES subjects(subject_code) ON DELETE CASCADE
);
