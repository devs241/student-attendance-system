CREATE DATABASE IF NOT EXISTS student_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE student_attendance;

DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    status ENUM('Active', 'Inactive', 'Transferred') DEFAULT 'Active'
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;

CREATE TABLE attendance (
    student_id VARCHAR(20),
    date DATE,
    status ENUM('present', 'absent') DEFAULT 'absent',
    PRIMARY KEY (student_id, date)
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;

INSERT INTO students (name, student_id) VALUES 
('Jecel Cabasag', 'S001'),
('Justine Gaamil', 'S002'),
('Mikabels Garol', 'S003');