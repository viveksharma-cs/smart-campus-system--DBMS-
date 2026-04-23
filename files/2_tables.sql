-- ============================================================
--  UNIVERSITY MANAGEMENT SYSTEM — TABLE DEFINITIONS
--  Based on ER Diagram
-- ============================================================

-- -------------------------------------------------------
-- 1. DEPARTMENT
-- -------------------------------------------------------
CREATE TABLE DEPARTMENT (
    DEPT_ID     INT          PRIMARY KEY,
    DEPT_NAME   VARCHAR(100) NOT NULL
);

-- -------------------------------------------------------
-- 2. FACULTY
-- -------------------------------------------------------
CREATE TABLE FACULTY (
    FACULTY_ID  INT          PRIMARY KEY,
    FIRST_NAME  VARCHAR(50)  NOT NULL,
    MIDDLE_NAME VARCHAR(50),
    LAST_NAME   VARCHAR(50)  NOT NULL,
    EMAIL       VARCHAR(100) UNIQUE NOT NULL,
    GENDER      ENUM('MALE', 'FEMALE') NOT NULL,
    DEPT_ID     INT,
    FOREIGN KEY (DEPT_ID) REFERENCES DEPARTMENT(DEPT_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 3. COURSE
-- -------------------------------------------------------
CREATE TABLE COURSE (
    COURSE_ID   INT          PRIMARY KEY,
    COURSE_NAME VARCHAR(150) NOT NULL,
    CREDITS     INT          NOT NULL CHECK (CREDITS > 0),
    FACULTY_ID  INT,
    DEPT_ID     INT,
    FOREIGN KEY (FACULTY_ID) REFERENCES FACULTY(FACULTY_ID)
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (DEPT_ID) REFERENCES DEPARTMENT(DEPT_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 4. HOSTEL
-- -------------------------------------------------------
CREATE TABLE HOSTEL (
    HOSTEL_ID   INT          PRIMARY KEY,
    HOSTEL_NAME VARCHAR(100) NOT NULL
);

-- -------------------------------------------------------
-- 5. ROOMS
-- -------------------------------------------------------
CREATE TABLE ROOMS (
    ROOM_NO    INT  PRIMARY KEY,
    BLOCK      VARCHAR(10) NOT NULL,
    CAPACITY   INT         NOT NULL CHECK (CAPACITY > 0),
    HOSTEL_ID  INT,
    FOREIGN KEY (HOSTEL_ID) REFERENCES HOSTEL(HOSTEL_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 6. BUS
-- -------------------------------------------------------
CREATE TABLE BUS (
    BUS_NO           INT          PRIMARY KEY,
    ROUTE            VARCHAR(200) NOT NULL,
    DRIVER_FIRSTNAME VARCHAR(50)  NOT NULL,
    DRIVER_MIDNAME   VARCHAR(50),
    DRIVER_LASTNAME  VARCHAR(50)  NOT NULL
);

-- -------------------------------------------------------
-- 7. STUDENTS
-- -------------------------------------------------------
CREATE TABLE STUDENTS (
    STUDENT_ID  INT          PRIMARY KEY,
    FIRST_NAME  VARCHAR(50)  NOT NULL,
    MIDDLE_NAME VARCHAR(50),
    LAST_NAME   VARCHAR(50)  NOT NULL,
    MOBILE_NO   VARCHAR(15)  UNIQUE NOT NULL,
    EMAIL       VARCHAR(100) UNIQUE NOT NULL,
    DOB         DATE         NOT NULL,
    BATCH_YEAR  YEAR         NOT NULL,
    GENDER      ENUM('MALE', 'FEMALE', 'OTHERS') NOT NULL,
    STREET      VARCHAR(100),
    CITY        VARCHAR(50),
    STATE       VARCHAR(50),
    PINCODE     VARCHAR(10),
    ROOM_NO     INT,
    BUS_NO      INT,
    FOREIGN KEY (ROOM_NO) REFERENCES ROOMS(ROOM_NO)
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (BUS_NO) REFERENCES BUS(BUS_NO)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 8. FEES
-- -------------------------------------------------------
CREATE TABLE FEES (
    FEE_ID       INT          PRIMARY KEY AUTO_INCREMENT,
    STUDENT_ID   INT          NOT NULL,
    AMOUNT       DECIMAL(10,2) NOT NULL CHECK (AMOUNT >= 0),
    PAYMENT_DATE DATE,
    FEE_STATUS   ENUM('PAID', 'PENDING', 'OVERDUE') NOT NULL DEFAULT 'PENDING',
    FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 9. ENROLLMENT (STUDENTS ENROLLED IN COURSE)
-- -------------------------------------------------------
CREATE TABLE ENROLLMENT (
    STUDENT_ID  INT  NOT NULL,
    COURSE_ID   INT  NOT NULL,
    PRIMARY KEY (STUDENT_ID, COURSE_ID),
    FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (COURSE_ID)  REFERENCES COURSE(COURSE_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- -------------------------------------------------------
-- 10. ATTENDANCE (STUDENTS ATTENDS COURSE)
-- -------------------------------------------------------
CREATE TABLE ATTENDANCE (
    STUDENT_ID  INT    NOT NULL,
    COURSE_ID   INT    NOT NULL,
    DATE        DATE   NOT NULL,
    STATUS      ENUM('PRESENT', 'ABSENT', 'LATE') NOT NULL,
    PRIMARY KEY (STUDENT_ID, COURSE_ID, DATE),
    FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (COURSE_ID)  REFERENCES COURSE(COURSE_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- SAMPLE INSERT STATEMENTS
-- ============================================================

-- Departments
INSERT INTO DEPARTMENT VALUES (1, 'Computer Science');
INSERT INTO DEPARTMENT VALUES (2, 'Electronics');
INSERT INTO DEPARTMENT VALUES (3, 'Mechanical');
INSERT INTO DEPARTMENT VALUES (4, 'Civil');
INSERT INTO DEPARTMENT VALUES (5, 'Mathematics');

-- Hostels
INSERT INTO HOSTEL VALUES (1, 'Boys Hostel A');
INSERT INTO HOSTEL VALUES (2, 'Girls Hostel B');
INSERT INTO HOSTEL VALUES (3, 'Boys Hostel C');

-- Rooms
INSERT INTO ROOMS VALUES (101, 'A', 3, 1);
INSERT INTO ROOMS VALUES (102, 'A', 3, 1);
INSERT INTO ROOMS VALUES (201, 'B', 2, 2);
INSERT INTO ROOMS VALUES (202, 'B', 2, 2);
INSERT INTO ROOMS VALUES (301, 'C', 4, 3);

-- Bus
INSERT INTO BUS VALUES (1, 'Route 1 - City Center', 'Ramesh', 'Kumar', 'Singh');
INSERT INTO BUS VALUES (2, 'Route 2 - North Campus', 'Suresh', NULL, 'Verma');
INSERT INTO BUS VALUES (3, 'Route 3 - South Gate', 'Manoj', 'Lal', 'Gupta');

-- Faculty
INSERT INTO FACULTY VALUES (1, 'Amit',  'Kumar', 'Sharma',  'amit.sharma@uni.edu',  'MALE',   1);
INSERT INTO FACULTY VALUES (2, 'Priya', NULL,    'Nair',    'priya.nair@uni.edu',   'FEMALE', 2);
INSERT INTO FACULTY VALUES (3, 'Rajan', 'Das',   'Mehta',   'rajan.mehta@uni.edu',  'MALE',   1);
INSERT INTO FACULTY VALUES (4, 'Sunita','Rani',  'Kapoor',  'sunita.kapoor@uni.edu','FEMALE', 3);
INSERT INTO FACULTY VALUES (5, 'Vijay', NULL,    'Reddy',   'vijay.reddy@uni.edu',  'MALE',   4);

-- Courses
INSERT INTO COURSE VALUES (101, 'Data Structures',        4, 1, 1);
INSERT INTO COURSE VALUES (102, 'Digital Electronics',    3, 2, 2);
INSERT INTO COURSE VALUES (103, 'Database Management',    4, 3, 1);
INSERT INTO COURSE VALUES (104, 'Fluid Mechanics',        3, 4, 3);
INSERT INTO COURSE VALUES (105, 'Discrete Mathematics',   3, 5, 5);

-- Students
INSERT INTO STUDENTS VALUES (1001, 'Aakash', 'Raj',  'Gupta',   '9876543210', 'aakash@uni.edu',  '2003-05-12', 2022, 'MALE',   '12 MG Road',   'Delhi',   'Delhi',     '110001', 101, 1);
INSERT INTO STUDENTS VALUES (1002, 'Bhavna', NULL,   'Sharma',  '9876543211', 'bhavna@uni.edu',  '2003-08-22', 2022, 'FEMALE', '34 Park Ave',  'Mumbai',  'Maharashtra','400001', 201, 2);
INSERT INTO STUDENTS VALUES (1003, 'Chirag', 'Dev',  'Patel',   '9876543212', 'chirag@uni.edu',  '2002-11-05', 2021, 'MALE',   '56 Lake View', 'Ahmedabad','Gujarat',  '380001', 102, 1);
INSERT INTO STUDENTS VALUES (1004, 'Diya',   'Lata', 'Verma',   '9876543213', 'diya@uni.edu',    '2004-02-18', 2023, 'FEMALE', '78 Hill Road', 'Pune',    'Maharashtra','411001', 202, 3);
INSERT INTO STUDENTS VALUES (1005, 'Eshan',  NULL,   'Joshi',   '9876543214', 'eshan@uni.edu',   '2003-07-30', 2022, 'MALE',   '90 River St',  'Jaipur',  'Rajasthan', '302001', 301, 2);

-- Fees
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES (1001, 75000.00, '2024-07-01', 'PAID');
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES (1002, 75000.00, '2024-07-05', 'PAID');
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES (1003, 75000.00,  NULL,        'PENDING');
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES (1004, 75000.00,  NULL,        'OVERDUE');
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES (1005, 75000.00, '2024-07-10', 'PAID');

-- Enrollment
INSERT INTO ENROLLMENT VALUES (1001, 101);
INSERT INTO ENROLLMENT VALUES (1001, 103);
INSERT INTO ENROLLMENT VALUES (1002, 102);
INSERT INTO ENROLLMENT VALUES (1002, 105);
INSERT INTO ENROLLMENT VALUES (1003, 101);
INSERT INTO ENROLLMENT VALUES (1003, 103);
INSERT INTO ENROLLMENT VALUES (1004, 104);
INSERT INTO ENROLLMENT VALUES (1005, 101);
INSERT INTO ENROLLMENT VALUES (1005, 105);

-- Attendance
INSERT INTO ATTENDANCE VALUES (1001, 101, '2024-08-01', 'PRESENT');
INSERT INTO ATTENDANCE VALUES (1001, 101, '2024-08-02', 'ABSENT');
INSERT INTO ATTENDANCE VALUES (1002, 102, '2024-08-01', 'PRESENT');
INSERT INTO ATTENDANCE VALUES (1003, 101, '2024-08-01', 'LATE');
INSERT INTO ATTENDANCE VALUES (1004, 104, '2024-08-01', 'PRESENT');
INSERT INTO ATTENDANCE VALUES (1005, 105, '2024-08-01', 'PRESENT');
