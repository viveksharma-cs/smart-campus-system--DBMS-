
 SMART CAMPUS SYSTEM — 40 SQL QUERIES

-- ════════════════════════════════════════════════
--  SECTION A: BASIC SELECT QUERIES (Q1–Q10)
-- ════════════════════════════════════════════════

-- Q1. Retrieve all students
SELECT * FROM STUDENTS;

-- Q2. Retrieve all faculty members
SELECT * FROM FACULTY;

-- Q3. Retrieve all department names
SELECT DEPT_NAME FROM DEPARTMENT;

-- Q4. Retrieve all courses with their credits
SELECT COURSE_NAME, CREDITS FROM COURSE;

-- Q5. Retrieve all female students
SELECT STUDENT_ID, FIRST_NAME, LAST_NAME
FROM STUDENTS
WHERE GENDER = 'FEMALE';

-- Q6. Retrieve all students enrolled in batch year 2022
SELECT STUDENT_ID, FIRST_NAME, LAST_NAME, BATCH_YEAR
FROM STUDENTS
WHERE BATCH_YEAR = 2022;

-- Q7. Retrieve all PAID fee records
SELECT * FROM FEES WHERE FEE_STATUS = 'PAID';

-- Q8. Retrieve all rooms in Block 'A'
SELECT ROOM_NO, BLOCK, CAPACITY
FROM ROOMS
WHERE BLOCK = 'A';

-- Q9. Retrieve all buses with their routes
SELECT BUS_NO, ROUTE FROM BUS;

-- Q10. Retrieve students sorted by last name alphabetically
SELECT FIRST_NAME, LAST_NAME, EMAIL
FROM STUDENTS
ORDER BY LAST_NAME ASC;


-- ════════════════════════════════════════════════
--  SECTION B: FILTERING & AGGREGATION (Q11–Q20)
-- ════════════════════════════════════════════════

-- Q11. Count total number of students
SELECT COUNT(*) AS TOTAL_STUDENTS FROM STUDENTS;

-- Q12. Count total students per batch year
SELECT BATCH_YEAR, COUNT(*) AS STUDENT_COUNT
FROM STUDENTS
GROUP BY BATCH_YEAR
ORDER BY BATCH_YEAR;

-- Q13. Find the average fee amount
SELECT ROUND(AVG(AMOUNT), 2) AS AVG_FEE FROM FEES;

-- Q14. Find the total amount collected (PAID fees only)
SELECT SUM(AMOUNT) AS TOTAL_COLLECTED
FROM FEES
WHERE FEE_STATUS = 'PAID';

-- Q15. Count students per gender
SELECT GENDER, COUNT(*) AS COUNT
FROM STUDENTS
GROUP BY GENDER;

-- Q16. Find all courses with more than 3 credits
SELECT COURSE_NAME, CREDITS FROM COURSE
WHERE CREDITS > 3;

-- Q17. Find rooms with capacity greater than 2
SELECT ROOM_NO, BLOCK, CAPACITY
FROM ROOMS
WHERE CAPACITY > 2;

-- Q18. Retrieve distinct cities where students come from
SELECT DISTINCT CITY FROM STUDENTS WHERE CITY IS NOT NULL;

-- Q19. Find students whose fee is OVERDUE
SELECT STUDENT_ID, FEE_STATUS FROM FEES
WHERE FEE_STATUS = 'OVERDUE';

-- Q20. Count attendance status occurrences
SELECT STATUS, COUNT(*) AS COUNT
FROM ATTENDANCE
GROUP BY STATUS;


-- ════════════════════════════════════════════════
--  SECTION C: SUBQUERIES & FILTERING (Q21–Q28)
-- ════════════════════════════════════════════════

-- Q21. Find students who have NOT paid fees
SELECT FIRST_NAME, LAST_NAME
FROM STUDENTS
WHERE STUDENT_ID IN (
    SELECT STUDENT_ID FROM FEES
    WHERE FEE_STATUS != 'PAID'
);

-- Q22. Find courses taught by faculty in department 1
SELECT COURSE_NAME FROM COURSE
WHERE DEPT_ID = 1;

-- Q23. Find students who are enrolled in more than 1 course
SELECT STUDENT_ID, COUNT(COURSE_ID) AS COURSE_COUNT
FROM ENROLLMENT
GROUP BY STUDENT_ID
HAVING COUNT(COURSE_ID) > 1;

-- Q24. Find the hostel with most rooms
SELECT HOSTEL_ID, COUNT(ROOM_NO) AS ROOM_COUNT
FROM ROOMS
GROUP BY HOSTEL_ID
ORDER BY ROOM_COUNT DESC
LIMIT 1;

-- Q25. Find students who were ABSENT at least once
SELECT DISTINCT STUDENT_ID FROM ATTENDANCE
WHERE STATUS = 'ABSENT';

-- Q26. Find courses with no students enrolled
SELECT COURSE_ID, COURSE_NAME FROM COURSE
WHERE COURSE_ID NOT IN (SELECT DISTINCT COURSE_ID FROM ENROLLMENT);

-- Q27. Count how many students stay in each hostel
SELECT H.HOSTEL_NAME, COUNT(S.STUDENT_ID) AS STUDENT_COUNT
FROM HOSTEL H
JOIN ROOMS R   ON H.HOSTEL_ID = R.HOSTEL_ID
JOIN STUDENTS S ON S.ROOM_NO = R.ROOM_NO
GROUP BY H.HOSTEL_NAME;

-- Q28. Find students whose email contains 'uni.edu'
SELECT FIRST_NAME, LAST_NAME, EMAIL
FROM STUDENTS
WHERE EMAIL LIKE '%uni.edu%';


-- ════════════════════════════════════════════════
--  SECTION D: JOIN QUERIES (Q29–40)
-- ════════════════════════════════════════════════

-- Q29. INNER JOIN — Students with their room and hostel info
SELECT S.FIRST_NAME, S.LAST_NAME,
       R.ROOM_NO, R.BLOCK,
       H.HOSTEL_NAME
FROM STUDENTS S
INNER JOIN ROOMS  R ON S.ROOM_NO = R.ROOM_NO
INNER JOIN HOSTEL H ON R.HOSTEL_ID = H.HOSTEL_ID;

-- Q30. INNER JOIN — Students with the bus they use
SELECT S.FIRST_NAME, S.LAST_NAME,
       B.BUS_NO, B.ROUTE
FROM STUDENTS S
INNER JOIN BUS B ON S.BUS_NO = B.BUS_NO;

-- Q31. INNER JOIN — Students and courses they are enrolled in
SELECT S.FIRST_NAME, S.LAST_NAME, C.COURSE_NAME
FROM STUDENTS S
INNER JOIN ENROLLMENT E ON S.STUDENT_ID = E.STUDENT_ID
INNER JOIN COURSE     C ON E.COURSE_ID   = C.COURSE_ID;

-- Q32. INNER JOIN — Faculty with the department they work in
SELECT F.FIRST_NAME, F.LAST_NAME, D.DEPT_NAME
FROM FACULTY F
INNER JOIN DEPARTMENT D ON F.DEPT_ID = D.DEPT_ID;

-- Q33. INNER JOIN — Course with the faculty who teaches it
SELECT C.COURSE_NAME, C.CREDITS,
       F.FIRST_NAME AS FACULTY_FNAME,
       F.LAST_NAME  AS FACULTY_LNAME
FROM COURSE C
INNER JOIN FACULTY F ON C.FACULTY_ID = F.FACULTY_ID;

-- Q34. INNER JOIN — Course with its department
SELECT C.COURSE_NAME, D.DEPT_NAME
FROM COURSE C
INNER JOIN DEPARTMENT D ON C.DEPT_ID = D.DEPT_ID;

-- Q35. LEFT JOIN — All students with their fee status (including those with no fee record)
SELECT S.FIRST_NAME, S.LAST_NAME,
       COALESCE(F.FEE_STATUS, 'No Record') AS FEE_STATUS
FROM STUDENTS S
LEFT JOIN FEES F ON S.STUDENT_ID = F.STUDENT_ID;

-- Q36. LEFT JOIN — All courses with enrolled student count (including empty courses)
SELECT C.COURSE_NAME,
       COUNT(E.STUDENT_ID) AS ENROLLED_COUNT
FROM COURSE C
LEFT JOIN ENROLLMENT E ON C.COURSE_ID = E.COURSE_ID
GROUP BY C.COURSE_NAME;




-- ============================================================
-- END OF 40 QUERIES
-- ============================================================
