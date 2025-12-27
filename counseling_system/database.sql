
CREATE DATABASE IF NOT EXISTS counseling_system;
USE counseling_system;


CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    role ENUM('student', 'counselor', 'admin') NOT NULL DEFAULT 'student'
);


CREATE TABLE User_phone (
    user_id INT,
    phone VARCHAR(20),
    PRIMARY KEY (user_id, phone),
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);

CREATE TABLE User_email (
    user_id INT,
    email VARCHAR(255),
    PRIMARY KEY (user_id, email),
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);


CREATE TABLE Students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    program VARCHAR(100),
    year INT,
    user_id INT UNIQUE,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);


CREATE TABLE Counselors (
    counselor_id INT AUTO_INCREMENT PRIMARY KEY,
    bio TEXT,
    office VARCHAR(100),
    user_id INT UNIQUE,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);


CREATE TABLE Academic_Counselor (
    academic_counselor_id INT AUTO_INCREMENT PRIMARY KEY,
    specialities VARCHAR(255),
    counselor_id INT UNIQUE,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE CASCADE
);

CREATE TABLE Career_Counselor (
    career_counselor_id INT AUTO_INCREMENT PRIMARY KEY,
    industries VARCHAR(255),
    counselor_id INT UNIQUE,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE CASCADE
);

CREATE TABLE Psychological_Counselor (
    psychological_counselor_id INT AUTO_INCREMENT PRIMARY KEY,
    therapy VARCHAR(255),
    counselor_id INT UNIQUE,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE CASCADE
);


CREATE TABLE Availability_slots (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    weekday VARCHAR(20),
    start_time TIME,
    end_time TIME,
    active TINYINT(1) DEFAULT 1,
    counselor_id INT,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE CASCADE
);


CREATE TABLE Appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_date DATE,
    start_time TIME,
    end_time TIME,
    status VARCHAR(50),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    student_id INT,
    counselor_id INT,
    FOREIGN KEY (student_id) REFERENCES Students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE CASCADE
);


CREATE TABLE Takes (
    counselor_id INT,
    student_id INT,
    slot_id INT,
    PRIMARY KEY (counselor_id, student_id, slot_id),
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id),
    FOREIGN KEY (student_id) REFERENCES Students(student_id),
    FOREIGN KEY (slot_id) REFERENCES Availability_slots(slot_id)
);


CREATE TABLE Sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    counselor_id INT,
    appointment_id INT,
    session_date DATE,
    duration_minutes INT,
    summary TEXT,
    recommendations TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id),
    FOREIGN KEY (appointment_id) REFERENCES Appointments(appointment_id) ON DELETE CASCADE
);

CREATE TABLE Resources (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    file_path VARCHAR(255),
    resource_type VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    counselor_id INT,
    FOREIGN KEY (counselor_id) REFERENCES Counselors(counselor_id) ON DELETE SET NULL
);


CREATE TABLE Views (
    student_id INT,
    resource_id INT,
    PRIMARY KEY (student_id, resource_id),
    FOREIGN KEY (student_id) REFERENCES Students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (resource_id) REFERENCES Resources(resource_id) ON DELETE CASCADE
);



-- USERS
INSERT INTO Users (email, password_hash, first_name, last_name, dob, role) VALUES
('admin@gmail.com', MD5('admin123'), 'System', 'Admin', '1995-01-01', 'admin'),
('student1@gmail.com', MD5('student123'), 'Mahfuzur', 'Rahman', '2002-05-12', 'student'),
('counselor1@gmail.com', MD5('counselor123'), 'Tonoy', 'Ahmed', '1988-09-20', 'counselor');

-- USER PHONE
INSERT INTO User_phone VALUES
(1, '01711111111'),
(2, '01822222222'),
(3, '01933333333');

-- USER EMAIL
INSERT INTO User_email VALUES
(2, 'student1@gmail.com'),
(3, 'counselor1@gmail.com');

-- STUDENT
INSERT INTO Students (program, year, user_id)
VALUES ('Computer Science', 3, 2);

-- COUNSELOR
INSERT INTO Counselors (bio, office, user_id)
VALUES ('Experienced academic counselor', 'Room 405', 3);

-- SPECIALIZATION
INSERT INTO Academic_Counselor (specialities, counselor_id)
VALUES ('Study Planning, Course Advising', 1);

INSERT INTO Career_Counselor (industries, counselor_id)
VALUES ('IT, Software Engineering', 1);

INSERT INTO Psychological_Counselor (therapy, counselor_id)
VALUES ('Stress Management, Anxiety', 1);

-- AVAILABILITY
INSERT INTO Availability_slots (weekday, start_time, end_time, counselor_id) VALUES
('Monday', '10:00:00', '12:00:00', 1),
('Wednesday', '14:00:00', '16:00:00', 1);

-- APPOINTMENT
INSERT INTO Appointments
(appointment_date, start_time, end_time, status, reason, student_id, counselor_id)
VALUES
('2025-01-10', '10:00:00', '10:30:00', 'Confirmed', 'Academic guidance', 1, 1);

-- TAKES
INSERT INTO Takes VALUES (1, 1, 1);

-- SESSION
INSERT INTO Sessions
(counselor_id, appointment_id, session_date, duration_minutes, summary, recommendations)
VALUES
(1, 1, '2025-01-10', 30, 'Discussed course roadmap', 'Focus on core subjects');

-- RESOURCE
INSERT INTO Resources
(title, description, file_path, resource_type, counselor_id)
VALUES
('Study Abroad Guide', 'Guide for international students', '/uploads/resources/guide.pdf', 'PDF', 1);

-- VIEW
INSERT INTO Views VALUES (1, 1);
