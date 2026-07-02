CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    class_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_student_class
        FOREIGN KEY (class_id)
        REFERENCES classes(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE student_subjects (
    student_id INT NOT NULL,
    subject_id INT NOT NULL,

    PRIMARY KEY (student_id, subject_id),

    CONSTRAINT fk_ss_student
        FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_ss_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE CASCADE
);
INSERT INTO classes (class_name) VALUES
('BCA'),
('B.Tech'),
('B.Sc'),
('B.Com'),
('MBA');
INSERT INTO subjects (subject_name) VALUES
('Java'),
('PHP'),
('Python'),
('DBMS'),
('Operating System'),
('Computer Networks'),
('Data Structures');
-- Default Admin Login
-- Username: admin
-- Password: admin123
INSERT INTO users (username, password)
VALUES (
    'admin',
    '$2y$10$tq1qCoUqRmCJefD7/PWXIez5lUzAgaJQp21sGMibxVbwWmGsgGdMC'
);