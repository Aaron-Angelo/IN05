CREATE DATABASE IF NOT EXISTS in05 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE in05;

CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject VARCHAR(120) NOT NULL,
  section VARCHAR(80) NOT NULL,
  instructor VARCHAR(120) NOT NULL,
  semester VARCHAR(40) NOT NULL,
  school_year VARCHAR(25) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_id INT NOT NULL,
  student_no VARCHAR(40) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  middle_name VARCHAR(80) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_student (class_id, student_no),
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE lab_activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_id INT NOT NULL,
  lab_date DATE NOT NULL,
  title VARCHAR(160) NOT NULL,
  a_type ENUM('Experiment','Practical','Hands-on','Project','Other') NOT NULL DEFAULT 'Experiment',
  max_score DECIMAL(6,2) NOT NULL DEFAULT 100.00,
  weight_percent DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE lab_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  activity_id INT NOT NULL,
  student_id INT NOT NULL,
  score DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_score (activity_id, student_id),
  FOREIGN KEY (activity_id) REFERENCES lab_activities(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
