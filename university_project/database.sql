-- ============================================================
--  UNIVERSITY MANAGEMENT SYSTEM
--  Compatible with: XAMPP MariaDB 10.x / phpMyAdmin
--  How to use:
--    1. Open phpMyAdmin → http://localhost/phpmyadmin
--    2. Click "SQL" tab at the top
--    3. Paste this entire file and click "Go"
--    OR open HeidiSQL → connect → File → Run SQL file
-- ============================================================

-- ─────────────────────────────────────────────
--  STEP 1: CREATE & SELECT THE DATABASE
-- ─────────────────────────────────────────────
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE university_db;

-- ─────────────────────────────────────────────
--  STEP 2: DROP TABLES (safe re-run order)
-- ─────────────────────────────────────────────
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ATTENDANCE;
DROP TABLE IF EXISTS ENROLLMENT;
DROP TABLE IF EXISTS FEES;
DROP TABLE IF EXISTS STUDENTS;
DROP TABLE IF EXISTS BUS;
DROP TABLE IF EXISTS ROOMS;
DROP TABLE IF EXISTS HOSTEL;
DROP TABLE IF EXISTS COURSE;
DROP TABLE IF EXISTS FACULTY;
DROP TABLE IF EXISTS DEPARTMENT;
SET FOREIGN_KEY_CHECKS = 1;

-- ─────────────────────────────────────────────
--  STEP 3: CREATE ALL TABLES
-- ─────────────────────────────────────────────

-- 1. DEPARTMENT
CREATE TABLE DEPARTMENT (
    DEPT_ID     INT          NOT NULL AUTO_INCREMENT,
    DEPT_NAME   VARCHAR(100) NOT NULL,
    PRIMARY KEY (DEPT_ID)
) ENGINE=InnoDB;

-- 2. FACULTY
CREATE TABLE FACULTY (
    FACULTY_ID  INT          NOT NULL AUTO_INCREMENT,
    FIRST_NAME  VARCHAR(50)  NOT NULL,
    MIDDLE_NAME VARCHAR(50)  DEFAULT NULL,
    LAST_NAME   VARCHAR(50)  NOT NULL,
    EMAIL       VARCHAR(100) NOT NULL,
    GENDER      ENUM('MALE','FEMALE') NOT NULL,
    DEPT_ID     INT          DEFAULT NULL,
    PRIMARY KEY (FACULTY_ID),
    UNIQUE KEY uq_faculty_email (EMAIL),
    CONSTRAINT fk_faculty_dept
        FOREIGN KEY (DEPT_ID) REFERENCES DEPARTMENT(DEPT_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. COURSE
CREATE TABLE COURSE (
    COURSE_ID   INT          NOT NULL AUTO_INCREMENT,
    COURSE_NAME VARCHAR(150) NOT NULL,
    CREDITS     INT          NOT NULL,
    FACULTY_ID  INT          DEFAULT NULL,
    DEPT_ID     INT          DEFAULT NULL,
    PRIMARY KEY (COURSE_ID),
    CONSTRAINT chk_credits CHECK (CREDITS > 0),
    CONSTRAINT fk_course_faculty
        FOREIGN KEY (FACULTY_ID) REFERENCES FACULTY(FACULTY_ID)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_course_dept
        FOREIGN KEY (DEPT_ID) REFERENCES DEPARTMENT(DEPT_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. HOSTEL
CREATE TABLE HOSTEL (
    HOSTEL_ID   INT          NOT NULL AUTO_INCREMENT,
    HOSTEL_NAME VARCHAR(100) NOT NULL,
    PRIMARY KEY (HOSTEL_ID)
) ENGINE=InnoDB;

-- 5. ROOMS
CREATE TABLE ROOMS (
    ROOM_NO    INT         NOT NULL,
    BLOCK      VARCHAR(10) NOT NULL,
    CAPACITY   INT         NOT NULL,
    HOSTEL_ID  INT         DEFAULT NULL,
    PRIMARY KEY (ROOM_NO),
    CONSTRAINT chk_capacity CHECK (CAPACITY > 0),
    CONSTRAINT fk_rooms_hostel
        FOREIGN KEY (HOSTEL_ID) REFERENCES HOSTEL(HOSTEL_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. BUS
CREATE TABLE BUS (
    BUS_NO           INT          NOT NULL,
    ROUTE            VARCHAR(200) NOT NULL,
    DRIVER_FIRSTNAME VARCHAR(50)  NOT NULL,
    DRIVER_MIDNAME   VARCHAR(50)  DEFAULT NULL,
    DRIVER_LASTNAME  VARCHAR(50)  NOT NULL,
    PRIMARY KEY (BUS_NO)
) ENGINE=InnoDB;

-- 7. STUDENTS
CREATE TABLE STUDENTS (
    STUDENT_ID  INT          NOT NULL AUTO_INCREMENT,
    FIRST_NAME  VARCHAR(50)  NOT NULL,
    MIDDLE_NAME VARCHAR(50)  DEFAULT NULL,
    LAST_NAME   VARCHAR(50)  NOT NULL,
    MOBILE_NO   VARCHAR(15)  NOT NULL,
    EMAIL       VARCHAR(100) NOT NULL,
    DOB         DATE         NOT NULL,
    BATCH_YEAR  INT(4)       NOT NULL,
    GENDER      ENUM('MALE','FEMALE','OTHERS') NOT NULL,
    STREET      VARCHAR(100) DEFAULT NULL,
    CITY        VARCHAR(50)  DEFAULT NULL,
    STATE       VARCHAR(50)  DEFAULT NULL,
    PINCODE     VARCHAR(10)  DEFAULT NULL,
    ROOM_NO     INT          DEFAULT NULL,
    BUS_NO      INT          DEFAULT NULL,
    PRIMARY KEY (STUDENT_ID),
    UNIQUE KEY uq_student_mobile (MOBILE_NO),
    UNIQUE KEY uq_student_email  (EMAIL),
    CONSTRAINT fk_student_room
        FOREIGN KEY (ROOM_NO) REFERENCES ROOMS(ROOM_NO)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_student_bus
        FOREIGN KEY (BUS_NO) REFERENCES BUS(BUS_NO)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. FEES
CREATE TABLE FEES (
    FEE_ID       INT            NOT NULL AUTO_INCREMENT,
    STUDENT_ID   INT            NOT NULL,
    AMOUNT       DECIMAL(10,2)  NOT NULL,
    PAYMENT_DATE DATE           DEFAULT NULL,
    FEE_STATUS   ENUM('PAID','PENDING','OVERDUE') NOT NULL DEFAULT 'PENDING',
    PRIMARY KEY (FEE_ID),
    CONSTRAINT chk_amount CHECK (AMOUNT >= 0),
    CONSTRAINT fk_fees_student
        FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. ENROLLMENT  (Students ENROLLED IN Course — M:N bridge)
CREATE TABLE ENROLLMENT (
    STUDENT_ID INT NOT NULL,
    COURSE_ID  INT NOT NULL,
    PRIMARY KEY (STUDENT_ID, COURSE_ID),
    CONSTRAINT fk_enroll_student
        FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (COURSE_ID)  REFERENCES COURSE(COURSE_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. ATTENDANCE  (Students ATTEND Course — M:N with attributes)
CREATE TABLE ATTENDANCE (
    STUDENT_ID INT    NOT NULL,
    COURSE_ID  INT    NOT NULL,
    ATT_DATE   DATE   NOT NULL,
    STATUS     ENUM('PRESENT','ABSENT','LATE') NOT NULL,
    PRIMARY KEY (STUDENT_ID, COURSE_ID, ATT_DATE),
    CONSTRAINT fk_att_student
        FOREIGN KEY (STUDENT_ID) REFERENCES STUDENTS(STUDENT_ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_att_course
        FOREIGN KEY (COURSE_ID)  REFERENCES COURSE(COURSE_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  STEP 4: INSERT SAMPLE DATA
-- ─────────────────────────────────────────────

-- DEPARTMENT
INSERT INTO DEPARTMENT (DEPT_NAME) VALUES
    ('Computer Science'),
    ('Electronics'),
    ('Mechanical'),
    ('Civil'),
    ('Mathematics');

-- HOSTEL
INSERT INTO HOSTEL (HOSTEL_NAME) VALUES
    ('Boys Hostel A'),
    ('Girls Hostel B'),
    ('Boys Hostel C');

-- ROOMS
INSERT INTO ROOMS (ROOM_NO, BLOCK, CAPACITY, HOSTEL_ID) VALUES
    (101, 'A', 3, 1),
    (102, 'A', 3, 1),
    (103, 'A', 2, 1),
    (201, 'B', 2, 2),
    (202, 'B', 2, 2),
    (301, 'C', 4, 3),
    (302, 'C', 4, 3);

-- BUS
INSERT INTO BUS (BUS_NO, ROUTE, DRIVER_FIRSTNAME, DRIVER_MIDNAME, DRIVER_LASTNAME) VALUES
    (1, 'Route 1 - City Center',  'Ramesh', 'Kumar', 'Singh'),
    (2, 'Route 2 - North Campus', 'Suresh', NULL,    'Verma'),
    (3, 'Route 3 - South Gate',   'Manoj',  'Lal',   'Gupta'),
    (4, 'Route 4 - East Campus',  'Dinesh', NULL,    'Yadav');

-- FACULTY
INSERT INTO FACULTY (FIRST_NAME, MIDDLE_NAME, LAST_NAME, EMAIL, GENDER, DEPT_ID) VALUES
    ('Amit',   'Kumar', 'Sharma',  'amit.sharma@uni.edu',   'MALE',   1),
    ('Priya',  NULL,    'Nair',    'priya.nair@uni.edu',    'FEMALE', 2),
    ('Rajan',  'Das',   'Mehta',   'rajan.mehta@uni.edu',   'MALE',   1),
    ('Sunita', 'Rani',  'Kapoor',  'sunita.kapoor@uni.edu', 'FEMALE', 3),
    ('Vijay',  NULL,    'Reddy',   'vijay.reddy@uni.edu',   'MALE',   4),
    ('Ananya', NULL,    'Bose',    'ananya.bose@uni.edu',   'FEMALE', 5);

-- COURSE
INSERT INTO COURSE (COURSE_NAME, CREDITS, FACULTY_ID, DEPT_ID) VALUES
    ('Data Structures',       4, 1, 1),
    ('Digital Electronics',   3, 2, 2),
    ('Database Management',   4, 3, 1),
    ('Fluid Mechanics',       3, 4, 3),
    ('Discrete Mathematics',  3, 6, 5),
    ('Operating Systems',     4, 1, 1),
    ('Structural Analysis',   3, 5, 4);

-- STUDENTS
INSERT INTO STUDENTS
    (FIRST_NAME, MIDDLE_NAME, LAST_NAME, MOBILE_NO, EMAIL, DOB, BATCH_YEAR, GENDER,
     STREET, CITY, STATE, PINCODE, ROOM_NO, BUS_NO)
VALUES
    ('Aakash', 'Raj',  'Gupta',   '9876543210', 'aakash@uni.edu',  '2003-05-12', 2022, 'MALE',   '12 MG Road',     'Delhi',     'Delhi',         '110001', 101, 1),
    ('Bhavna', NULL,   'Sharma',  '9876543211', 'bhavna@uni.edu',  '2003-08-22', 2022, 'FEMALE', '34 Park Ave',    'Mumbai',    'Maharashtra',   '400001', 201, 2),
    ('Chirag', 'Dev',  'Patel',   '9876543212', 'chirag@uni.edu',  '2002-11-05', 2021, 'MALE',   '56 Lake View',   'Ahmedabad', 'Gujarat',       '380001', 102, 1),
    ('Diya',   'Lata', 'Verma',   '9876543213', 'diya@uni.edu',    '2004-02-18', 2023, 'FEMALE', '78 Hill Road',   'Pune',      'Maharashtra',   '411001', 202, 3),
    ('Eshan',  NULL,   'Joshi',   '9876543214', 'eshan@uni.edu',   '2003-07-30', 2022, 'MALE',   '90 River St',    'Jaipur',    'Rajasthan',     '302001', 301, 2),
    ('Farah',  'Ali',  'Khan',    '9876543215', 'farah@uni.edu',   '2003-03-14', 2022, 'FEMALE', '11 Silk Route',  'Hyderabad', 'Telangana',     '500001', 201, 4),
    ('Gaurav', NULL,   'Mishra',  '9876543216', 'gaurav@uni.edu',  '2002-09-01', 2021, 'MALE',   '22 Oak St',      'Lucknow',   'Uttar Pradesh', '226001', 103, 1),
    ('Hema',   'Devi', 'Rao',     '9876543217', 'hema@uni.edu',    '2004-12-25', 2023, 'FEMALE', '33 Palm Ave',    'Chennai',   'Tamil Nadu',    '600001', 202, 3),
    ('Ishan',  NULL,   'Tiwari',  '9876543218', 'ishan@uni.edu',   '2003-06-11', 2022, 'MALE',   '44 Blue Cross',  'Bhopal',    'Madhya Pradesh','462001', 302, 2),
    ('Jaya',   'Sri',  'Pillai',  '9876543219', 'jaya@uni.edu',    '2002-04-07', 2021, 'FEMALE', '55 Green Park',  'Kochi',     'Kerala',        '682001', 301, 4);

-- FEES
INSERT INTO FEES (STUDENT_ID, AMOUNT, PAYMENT_DATE, FEE_STATUS) VALUES
    (1,  75000.00, '2024-07-01', 'PAID'),
    (2,  75000.00, '2024-07-05', 'PAID'),
    (3,  75000.00,  NULL,        'PENDING'),
    (4,  75000.00,  NULL,        'OVERDUE'),
    (5,  75000.00, '2024-07-10', 'PAID'),
    (6,  75000.00, '2024-07-12', 'PAID'),
    (7,  75000.00,  NULL,        'OVERDUE'),
    (8,  75000.00,  NULL,        'PENDING'),
    (9,  75000.00, '2024-07-15', 'PAID'),
    (10, 75000.00,  NULL,        'PENDING');

-- ENROLLMENT
INSERT INTO ENROLLMENT (STUDENT_ID, COURSE_ID) VALUES
    (1,  1), (1,  3),
    (2,  2), (2,  5),
    (3,  1), (3,  3), (3, 6),
    (4,  4), (4,  7),
    (5,  1), (5,  5),
    (6,  2), (6,  5),
    (7,  3), (7,  6),
    (8,  4), (8,  7),
    (9,  1), (9,  3),
    (10, 4), (10, 5);

-- ATTENDANCE
INSERT INTO ATTENDANCE (STUDENT_ID, COURSE_ID, ATT_DATE, STATUS) VALUES
    (1,  1, '2024-08-01', 'PRESENT'),
    (1,  1, '2024-08-02', 'ABSENT'),
    (1,  1, '2024-08-05', 'PRESENT'),
    (1,  3, '2024-08-01', 'PRESENT'),
    (2,  2, '2024-08-01', 'PRESENT'),
    (2,  2, '2024-08-02', 'LATE'),
    (3,  1, '2024-08-01', 'LATE'),
    (3,  1, '2024-08-02', 'PRESENT'),
    (3,  3, '2024-08-01', 'ABSENT'),
    (4,  4, '2024-08-01', 'PRESENT'),
    (4,  4, '2024-08-02', 'PRESENT'),
    (5,  1, '2024-08-01', 'PRESENT'),
    (5,  5, '2024-08-01', 'ABSENT'),
    (6,  2, '2024-08-01', 'PRESENT'),
    (7,  3, '2024-08-01', 'PRESENT'),
    (7,  6, '2024-08-01', 'LATE'),
    (8,  4, '2024-08-01', 'ABSENT'),
    (9,  1, '2024-08-01', 'PRESENT'),
    (9,  3, '2024-08-01', 'PRESENT'),
    (10, 5, '2024-08-01', 'PRESENT');

-- ==============================================================
-- ██████████████████████████████████████████████████████████████
--              40 SQL QUERIES — XAMPP MariaDB
-- ██████████████████████████████████████████████████████████████
-- ==============================================================


-- ════════════════════════════════════════════════════════
--  SECTION A │ BASIC SELECT QUERIES (Q1 – Q10)
-- ════════════════════════════════════════════════════════

-- ─────────────────────────────────────────────
-- Q1. Retrieve all students
-- ─────────────────────────────────────────────
SELECT * FROM STUDENTS;

-- ─────────────────────────────────────────────
-- Q2. Retrieve all faculty members
-- ─────────────────────────────────────────────
SELECT * FROM FACULTY;

-- ─────────────────────────────────────────────
-- Q3. Retrieve all department names
-- ─────────────────────────────────────────────
SELECT DEPT_ID, DEPT_NAME FROM DEPARTMENT;

-- ─────────────────────────────────────────────
-- Q4. Retrieve all courses with their credits
-- ─────────────────────────────────────────────
SELECT COURSE_ID, COURSE_NAME, CREDITS FROM COURSE;

-- ─────────────────────────────────────────────
-- Q5. Retrieve all FEMALE students
-- ─────────────────────────────────────────────
SELECT STUDENT_ID, FIRST_NAME, LAST_NAME, EMAIL
FROM   STUDENTS
WHERE  GENDER = 'FEMALE';

-- ─────────────────────────────────────────────
-- Q6. Retrieve students from batch year 2022
-- ─────────────────────────────────────────────
SELECT STUDENT_ID, FIRST_NAME, LAST_NAME, BATCH_YEAR
FROM   STUDENTS
WHERE  BATCH_YEAR = 2022;

-- ─────────────────────────────────────────────
-- Q7. Retrieve all PAID fee records
-- ─────────────────────────────────────────────
SELECT FEE_ID, STUDENT_ID, AMOUNT, PAYMENT_DATE
FROM   FEES
WHERE  FEE_STATUS = 'PAID';

-- ─────────────────────────────────────────────
-- Q8. Retrieve all rooms in Block 'A'
-- ─────────────────────────────────────────────
SELECT ROOM_NO, BLOCK, CAPACITY
FROM   ROOMS
WHERE  BLOCK = 'A';

-- ─────────────────────────────────────────────
-- Q9. Retrieve all buses and their routes
-- ─────────────────────────────────────────────
SELECT BUS_NO, ROUTE,
       CONCAT(DRIVER_FIRSTNAME, ' ', IFNULL(DRIVER_MIDNAME, ''), ' ', DRIVER_LASTNAME)
       AS DRIVER_FULL_NAME
FROM   BUS;

-- ─────────────────────────────────────────────
-- Q10. Retrieve students sorted A-Z by last name
-- ─────────────────────────────────────────────
SELECT STUDENT_ID,
       CONCAT(FIRST_NAME, ' ', IFNULL(MIDDLE_NAME,''), ' ', LAST_NAME) AS FULL_NAME,
       EMAIL
FROM   STUDENTS
ORDER BY LAST_NAME ASC;


-- ════════════════════════════════════════════════════════
--  SECTION B │ FILTERING & AGGREGATION (Q11 – Q20)
-- ════════════════════════════════════════════════════════

-- ─────────────────────────────────────────────
-- Q11. Count total number of students
-- ─────────────────────────────────────────────
SELECT COUNT(*) AS TOTAL_STUDENTS FROM STUDENTS;

-- ─────────────────────────────────────────────
-- Q12. Count students per batch year
-- ─────────────────────────────────────────────
SELECT BATCH_YEAR,
       COUNT(*) AS STUDENT_COUNT
FROM   STUDENTS
GROUP  BY BATCH_YEAR
ORDER  BY BATCH_YEAR ASC;

-- ─────────────────────────────────────────────
-- Q13. Average fee amount across all records
-- ─────────────────────────────────────────────
SELECT ROUND(AVG(AMOUNT), 2) AS AVERAGE_FEE
FROM   FEES;

-- ─────────────────────────────────────────────
-- Q14. Total amount collected (PAID fees only)
-- ─────────────────────────────────────────────
SELECT SUM(AMOUNT) AS TOTAL_COLLECTED
FROM   FEES
WHERE  FEE_STATUS = 'PAID';

-- ─────────────────────────────────────────────
-- Q15. Count students per gender
-- ─────────────────────────────────────────────
SELECT GENDER,
       COUNT(*) AS STUDENT_COUNT
FROM   STUDENTS
GROUP  BY GENDER;

-- ─────────────────────────────────────────────
-- Q16. Find courses with more than 3 credits
-- ─────────────────────────────────────────────
SELECT COURSE_ID, COURSE_NAME, CREDITS
FROM   COURSE
WHERE  CREDITS > 3
ORDER  BY CREDITS DESC;

-- ─────────────────────────────────────────────
-- Q17. Find rooms with capacity greater than 2
-- ─────────────────────────────────────────────
SELECT ROOM_NO, BLOCK, CAPACITY
FROM   ROOMS
WHERE  CAPACITY > 2
ORDER  BY CAPACITY DESC;

-- ─────────────────────────────────────────────
-- Q18. Distinct cities where students come from
-- ─────────────────────────────────────────────
SELECT DISTINCT CITY, STATE
FROM   STUDENTS
WHERE  CITY IS NOT NULL
ORDER  BY STATE, CITY;

-- ─────────────────────────────────────────────
-- Q19. Students with OVERDUE or PENDING fees
-- ─────────────────────────────────────────────
SELECT STUDENT_ID, FEE_STATUS, AMOUNT
FROM   FEES
WHERE  FEE_STATUS IN ('OVERDUE', 'PENDING')
ORDER  BY FEE_STATUS;

-- ─────────────────────────────────────────────
-- Q20. Count attendance status occurrences
-- ─────────────────────────────────────────────
SELECT STATUS,
       COUNT(*) AS TOTAL_COUNT
FROM   ATTENDANCE
GROUP  BY STATUS
ORDER  BY TOTAL_COUNT DESC;


-- ════════════════════════════════════════════════════════
--  SECTION C │ SUBQUERIES & ADVANCED FILTERING (Q21 – Q28)
-- ════════════════════════════════════════════════════════

-- ─────────────────────────────────────────────
-- Q21. Students who have NOT paid their fees
-- ─────────────────────────────────────────────
SELECT STUDENT_ID,
       CONCAT(FIRST_NAME, ' ', LAST_NAME) AS STUDENT_NAME
FROM   STUDENTS
WHERE  STUDENT_ID IN (
           SELECT STUDENT_ID
           FROM   FEES
           WHERE  FEE_STATUS != 'PAID'
       );

-- ─────────────────────────────────────────────
-- Q22. Courses belonging to Computer Science dept
-- ─────────────────────────────────────────────
SELECT COURSE_ID, COURSE_NAME, CREDITS
FROM   COURSE
WHERE  DEPT_ID = (
           SELECT DEPT_ID
           FROM   DEPARTMENT
           WHERE  DEPT_NAME = 'Computer Science'
       );

-- ─────────────────────────────────────────────
-- Q23. Students enrolled in more than 1 course
-- ─────────────────────────────────────────────
SELECT STUDENT_ID,
       COUNT(COURSE_ID) AS COURSES_ENROLLED
FROM   ENROLLMENT
GROUP  BY STUDENT_ID
HAVING COUNT(COURSE_ID) > 1
ORDER  BY COURSES_ENROLLED DESC;

-- ─────────────────────────────────────────────
-- Q24. Hostel with the maximum number of rooms
-- ─────────────────────────────────────────────
SELECT H.HOSTEL_NAME,
       COUNT(R.ROOM_NO) AS ROOM_COUNT
FROM   HOSTEL H
JOIN   ROOMS  R ON H.HOSTEL_ID = R.HOSTEL_ID
GROUP  BY H.HOSTEL_ID, H.HOSTEL_NAME
ORDER  BY ROOM_COUNT DESC
LIMIT  1;

-- ─────────────────────────────────────────────
-- Q25. Students who were ABSENT at least once
-- ─────────────────────────────────────────────
SELECT DISTINCT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME
FROM   STUDENTS   S
WHERE  S.STUDENT_ID IN (
           SELECT STUDENT_ID
           FROM   ATTENDANCE
           WHERE  STATUS = 'ABSENT'
       );

-- ─────────────────────────────────────────────
-- Q26. Courses with NO students enrolled
-- ─────────────────────────────────────────────
SELECT COURSE_ID, COURSE_NAME
FROM   COURSE
WHERE  COURSE_ID NOT IN (
           SELECT DISTINCT COURSE_ID FROM ENROLLMENT
       );

-- ─────────────────────────────────────────────
-- Q27. Number of students in each hostel
-- ─────────────────────────────────────────────
SELECT H.HOSTEL_NAME,
       COUNT(S.STUDENT_ID) AS STUDENT_COUNT
FROM   HOSTEL   H
JOIN   ROOMS    R ON H.HOSTEL_ID  = R.HOSTEL_ID
JOIN   STUDENTS S ON S.ROOM_NO    = R.ROOM_NO
GROUP  BY H.HOSTEL_ID, H.HOSTEL_NAME
ORDER  BY STUDENT_COUNT DESC;

-- ─────────────────────────────────────────────
-- Q28. Students using a specific bus (Bus No 2)
-- ─────────────────────────────────────────────
SELECT STUDENT_ID,
       CONCAT(FIRST_NAME, ' ', LAST_NAME) AS STUDENT_NAME,
       MOBILE_NO
FROM   STUDENTS
WHERE  BUS_NO = 2;


-- ════════════════════════════════════════════════════════
--  SECTION D │ JOIN QUERIES (Q29 – Q40)
-- ════════════════════════════════════════════════════════

-- ─────────────────────────────────────────────
-- Q29. INNER JOIN — Students with room & hostel
-- ─────────────────────────────────────────────
SELECT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       R.ROOM_NO,
       R.BLOCK,
       H.HOSTEL_NAME
FROM   STUDENTS S
INNER  JOIN ROOMS  R ON S.ROOM_NO   = R.ROOM_NO
INNER  JOIN HOSTEL H ON R.HOSTEL_ID = H.HOSTEL_ID
ORDER  BY H.HOSTEL_NAME, R.BLOCK;

-- ─────────────────────────────────────────────
-- Q30. INNER JOIN — Students with bus details
-- ─────────────────────────────────────────────
SELECT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       B.BUS_NO,
       B.ROUTE,
       CONCAT(B.DRIVER_FIRSTNAME, ' ', B.DRIVER_LASTNAME) AS DRIVER
FROM   STUDENTS S
INNER  JOIN BUS B ON S.BUS_NO = B.BUS_NO
ORDER  BY B.BUS_NO;

-- ─────────────────────────────────────────────
-- Q31. INNER JOIN — Students and enrolled courses
-- ─────────────────────────────────────────────
SELECT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       C.COURSE_ID,
       C.COURSE_NAME
FROM   STUDENTS   S
INNER  JOIN ENROLLMENT E ON S.STUDENT_ID = E.STUDENT_ID
INNER  JOIN COURSE     C ON E.COURSE_ID  = C.COURSE_ID
ORDER  BY S.STUDENT_ID, C.COURSE_NAME;

-- ─────────────────────────────────────────────
-- Q32. INNER JOIN — Faculty with their department
-- ─────────────────────────────────────────────
SELECT F.FACULTY_ID,
       CONCAT(F.FIRST_NAME, ' ', F.LAST_NAME) AS FACULTY_NAME,
       F.EMAIL,
       D.DEPT_NAME
FROM   FACULTY    F
INNER  JOIN DEPARTMENT D ON F.DEPT_ID = D.DEPT_ID
ORDER  BY D.DEPT_NAME;

-- ─────────────────────────────────────────────
-- Q33. INNER JOIN — Course with teaching faculty
-- ─────────────────────────────────────────────
SELECT C.COURSE_ID,
       C.COURSE_NAME,
       C.CREDITS,
       CONCAT(F.FIRST_NAME, ' ', F.LAST_NAME) AS FACULTY_NAME
FROM   COURSE  C
INNER  JOIN FACULTY F ON C.FACULTY_ID = F.FACULTY_ID
ORDER  BY C.COURSE_NAME;

-- ─────────────────────────────────────────────
-- Q34. INNER JOIN — Course with its department
-- ─────────────────────────────────────────────
SELECT C.COURSE_NAME,
       C.CREDITS,
       D.DEPT_NAME
FROM   COURSE      C
INNER  JOIN DEPARTMENT D ON C.DEPT_ID = D.DEPT_ID
ORDER  BY D.DEPT_NAME, C.COURSE_NAME;

-- ─────────────────────────────────────────────
-- Q35. LEFT JOIN — All students + fee status
--      (includes students with no fee record)
-- ─────────────────────────────────────────────
SELECT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       IFNULL(F.FEE_STATUS, 'No Record')       AS FEE_STATUS,
       IFNULL(F.AMOUNT, 0)                      AS AMOUNT
FROM   STUDENTS S
LEFT   JOIN FEES F ON S.STUDENT_ID = F.STUDENT_ID
ORDER  BY FEE_STATUS;

-- ─────────────────────────────────────────────
-- Q36. LEFT JOIN — Courses with enrolled count
--      (shows 0 for courses with no enrolments)
-- ─────────────────────────────────────────────
SELECT C.COURSE_ID,
       C.COURSE_NAME,
       COUNT(E.STUDENT_ID) AS ENROLLED_COUNT
FROM   COURSE      C
LEFT   JOIN ENROLLMENT E ON C.COURSE_ID = E.COURSE_ID
GROUP  BY C.COURSE_ID, C.COURSE_NAME
ORDER  BY ENROLLED_COUNT DESC;

-- ─────────────────────────────────────────────
-- Q37. MULTI-TABLE JOIN — Attendance details
--      (student name + course name + date + status)
-- ─────────────────────────────────────────────
SELECT CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       C.COURSE_NAME,
       A.ATT_DATE,
       A.STATUS
FROM   STUDENTS  S
INNER  JOIN ATTENDANCE A ON S.STUDENT_ID = A.STUDENT_ID
INNER  JOIN COURSE     C ON A.COURSE_ID  = C.COURSE_ID
ORDER  BY A.ATT_DATE, S.LAST_NAME;

-- ─────────────────────────────────────────────
-- Q38. MULTI-TABLE JOIN — Full academic profile
--      Student → Enrollment → Course → Faculty → Department
-- ─────────────────────────────────────────────
SELECT CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       C.COURSE_NAME,
       C.CREDITS,
       CONCAT(F.FIRST_NAME, ' ', F.LAST_NAME)  AS FACULTY_NAME,
       D.DEPT_NAME
FROM   STUDENTS    S
INNER  JOIN ENROLLMENT  E ON S.STUDENT_ID = E.STUDENT_ID
INNER  JOIN COURSE      C ON E.COURSE_ID  = C.COURSE_ID
INNER  JOIN FACULTY     F ON C.FACULTY_ID = F.FACULTY_ID
INNER  JOIN DEPARTMENT  D ON C.DEPT_ID    = D.DEPT_ID
ORDER  BY S.LAST_NAME, C.COURSE_NAME;

-- ─────────────────────────────────────────────
-- Q39. MULTI-TABLE JOIN — Full hostel profile
--      Student → Room → Hostel
-- ─────────────────────────────────────────────
SELECT CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS STUDENT_NAME,
       S.GENDER,
       R.ROOM_NO,
       R.BLOCK,
       R.CAPACITY,
       H.HOSTEL_NAME
FROM   STUDENTS S
INNER  JOIN ROOMS  R ON S.ROOM_NO   = R.ROOM_NO
INNER  JOIN HOSTEL H ON R.HOSTEL_ID = H.HOSTEL_ID
ORDER  BY H.HOSTEL_NAME, R.BLOCK, R.ROOM_NO;

-- ─────────────────────────────────────────────
-- Q40. COMPREHENSIVE JOIN — Complete student summary
--      Student + Hostel + Bus + Fees + Enrolled Course Count
--      (6 tables joined)
-- ─────────────────────────────────────────────
SELECT S.STUDENT_ID,
       CONCAT(S.FIRST_NAME, ' ', S.LAST_NAME) AS FULL_NAME,
       S.BATCH_YEAR,
       S.GENDER,
       IFNULL(H.HOSTEL_NAME,  'No Hostel')    AS HOSTEL,
       IFNULL(B.ROUTE,        'No Bus')        AS BUS_ROUTE,
       IFNULL(F.FEE_STATUS,   'No Record')     AS FEE_STATUS,
       COUNT(E.COURSE_ID)                       AS COURSES_ENROLLED
FROM   STUDENTS    S
LEFT   JOIN ROOMS      R ON S.ROOM_NO    = R.ROOM_NO
LEFT   JOIN HOSTEL     H ON R.HOSTEL_ID  = H.HOSTEL_ID
LEFT   JOIN BUS        B ON S.BUS_NO     = B.BUS_NO
LEFT   JOIN FEES       F ON S.STUDENT_ID = F.STUDENT_ID
LEFT   JOIN ENROLLMENT E ON S.STUDENT_ID = E.STUDENT_ID
GROUP  BY S.STUDENT_ID, FULL_NAME, S.BATCH_YEAR, S.GENDER,
          H.HOSTEL_NAME, B.ROUTE, F.FEE_STATUS
ORDER  BY S.STUDENT_ID;

-- ============================================================
--  END — All 40 queries executed successfully
--  Database: university_db  |  Engine: InnoDB  |  MariaDB 10.x
-- ============================================================
