<?php
$page_title = 'SQL Query Runner';
require_once 'includes/header.php';

// ── All 40 Queries ─────────────────────────────────────────
$all_queries = [
  // Section A
  ['A','Q1', 'Retrieve All Students',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS FULL_NAME, EMAIL, BATCH_YEAR, GENDER FROM STUDENTS"],
  ['A','Q2', 'Retrieve All Faculty',
   "SELECT FACULTY_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS NAME, EMAIL, GENDER FROM FACULTY"],
  ['A','Q3', 'All Department Names',
   "SELECT DEPT_ID, DEPT_NAME FROM DEPARTMENT"],
  ['A','Q4', 'All Courses with Credits',
   "SELECT COURSE_ID, COURSE_NAME, CREDITS FROM COURSE"],
  ['A','Q5', 'Female Students Only',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS NAME, EMAIL FROM STUDENTS WHERE GENDER='FEMALE'"],
  ['A','Q6', 'Students from Batch 2022',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS NAME, BATCH_YEAR FROM STUDENTS WHERE BATCH_YEAR=2022"],
  ['A','Q7', 'All PAID Fee Records',
   "SELECT FEE_ID, STUDENT_ID, AMOUNT, PAYMENT_DATE FROM FEES WHERE FEE_STATUS='PAID'"],
  ['A','Q8', 'Rooms in Block A',
   "SELECT ROOM_NO, BLOCK, CAPACITY FROM ROOMS WHERE BLOCK='A'"],
  ['A','Q9', 'All Buses with Driver Name',
   "SELECT BUS_NO, ROUTE, CONCAT(DRIVER_FIRSTNAME,' ',IFNULL(DRIVER_MIDNAME,''),' ',DRIVER_LASTNAME) AS DRIVER FROM BUS"],
  ['A','Q10','Students Sorted A–Z by Last Name',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS FULL_NAME, EMAIL FROM STUDENTS ORDER BY LAST_NAME ASC"],

  // Section B
  ['B','Q11','Count Total Students',
   "SELECT COUNT(*) AS TOTAL_STUDENTS FROM STUDENTS"],
  ['B','Q12','Students per Batch Year',
   "SELECT BATCH_YEAR, COUNT(*) AS STUDENT_COUNT FROM STUDENTS GROUP BY BATCH_YEAR ORDER BY BATCH_YEAR"],
  ['B','Q13','Average Fee Amount',
   "SELECT ROUND(AVG(AMOUNT),2) AS AVERAGE_FEE FROM FEES"],
  ['B','Q14','Total Fees Collected (PAID)',
   "SELECT SUM(AMOUNT) AS TOTAL_COLLECTED FROM FEES WHERE FEE_STATUS='PAID'"],
  ['B','Q15','Students per Gender',
   "SELECT GENDER, COUNT(*) AS STUDENT_COUNT FROM STUDENTS GROUP BY GENDER"],
  ['B','Q16','Courses with More than 3 Credits',
   "SELECT COURSE_ID, COURSE_NAME, CREDITS FROM COURSE WHERE CREDITS>3 ORDER BY CREDITS DESC"],
  ['B','Q17','Rooms with Capacity > 2',
   "SELECT ROOM_NO, BLOCK, CAPACITY FROM ROOMS WHERE CAPACITY>2 ORDER BY CAPACITY DESC"],
  ['B','Q18','Distinct Cities of Students',
   "SELECT DISTINCT CITY, STATE FROM STUDENTS WHERE CITY IS NOT NULL ORDER BY STATE, CITY"],
  ['B','Q19','OVERDUE or PENDING Fees',
   "SELECT STUDENT_ID, FEE_STATUS, AMOUNT FROM FEES WHERE FEE_STATUS IN ('OVERDUE','PENDING') ORDER BY FEE_STATUS"],
  ['B','Q20','Attendance Status Count',
   "SELECT STATUS, COUNT(*) AS TOTAL_COUNT FROM ATTENDANCE GROUP BY STATUS ORDER BY TOTAL_COUNT DESC"],

  // Section C
  ['C','Q21','Students Who Have Not Paid',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS STUDENT_NAME FROM STUDENTS WHERE STUDENT_ID IN (SELECT STUDENT_ID FROM FEES WHERE FEE_STATUS!='PAID')"],
  ['C','Q22','Courses in Computer Science Dept',
   "SELECT COURSE_ID, COURSE_NAME, CREDITS FROM COURSE WHERE DEPT_ID=(SELECT DEPT_ID FROM DEPARTMENT WHERE DEPT_NAME='Computer Science')"],
  ['C','Q23','Students Enrolled in More than 1 Course',
   "SELECT STUDENT_ID, COUNT(COURSE_ID) AS COURSES_ENROLLED FROM ENROLLMENT GROUP BY STUDENT_ID HAVING COUNT(COURSE_ID)>1 ORDER BY COURSES_ENROLLED DESC"],
  ['C','Q24','Hostel with Maximum Rooms',
   "SELECT H.HOSTEL_NAME, COUNT(R.ROOM_NO) AS ROOM_COUNT FROM HOSTEL H JOIN ROOMS R ON H.HOSTEL_ID=R.HOSTEL_ID GROUP BY H.HOSTEL_ID ORDER BY ROOM_COUNT DESC LIMIT 1"],
  ['C','Q25','Students with at Least One Absence',
   "SELECT DISTINCT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME FROM STUDENTS S WHERE S.STUDENT_ID IN (SELECT STUDENT_ID FROM ATTENDANCE WHERE STATUS='ABSENT')"],
  ['C','Q26','Courses with No Enrollments',
   "SELECT COURSE_ID, COURSE_NAME FROM COURSE WHERE COURSE_ID NOT IN (SELECT DISTINCT COURSE_ID FROM ENROLLMENT)"],
  ['C','Q27','Number of Students per Hostel',
   "SELECT H.HOSTEL_NAME, COUNT(S.STUDENT_ID) AS STUDENT_COUNT FROM HOSTEL H JOIN ROOMS R ON H.HOSTEL_ID=R.HOSTEL_ID JOIN STUDENTS S ON S.ROOM_NO=R.ROOM_NO GROUP BY H.HOSTEL_ID, H.HOSTEL_NAME ORDER BY STUDENT_COUNT DESC"],
  ['C','Q28','Students Using Bus #2',
   "SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS STUDENT_NAME, MOBILE_NO FROM STUDENTS WHERE BUS_NO=2"],

  // Section D
  // Section D

['D','Q29','INNER JOIN: Students + Room + Hostel',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, R.ROOM_NO, R.BLOCK, H.HOSTEL_NAME 
FROM STUDENTS S 
INNER JOIN ROOMS R ON S.ROOM_NO=R.ROOM_NO 
INNER JOIN HOSTEL H ON R.HOSTEL_ID=H.HOSTEL_ID 
ORDER BY H.HOSTEL_NAME, R.BLOCK"],

['D','Q30','INNER JOIN: Students + Bus Details',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, B.BUS_NO, B.ROUTE, 
CONCAT(B.DRIVER_FIRSTNAME,' ',B.DRIVER_LASTNAME) AS DRIVER 
FROM STUDENTS S 
INNER JOIN BUS B ON S.BUS_NO=B.BUS_NO 
ORDER BY B.BUS_NO"],

['D','Q31','INNER JOIN: Students + Enrolled Courses',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, C.COURSE_NAME 
FROM STUDENTS S 
INNER JOIN ENROLLMENT E ON S.STUDENT_ID=E.STUDENT_ID 
INNER JOIN COURSE C ON E.COURSE_ID=C.COURSE_ID 
ORDER BY S.STUDENT_ID"],

['D','Q32','INNER JOIN: Faculty + Department',
"SELECT F.FACULTY_ID, CONCAT(F.FIRST_NAME,' ',F.LAST_NAME) AS FACULTY_NAME, F.EMAIL, D.DEPT_NAME 
FROM FACULTY F 
INNER JOIN DEPARTMENT D ON F.DEPT_ID=D.DEPT_ID 
ORDER BY D.DEPT_NAME"],

['D','Q33','INNER JOIN: Course + Teaching Faculty',
"SELECT C.COURSE_ID, C.COURSE_NAME, C.CREDITS, CONCAT(F.FIRST_NAME,' ',F.LAST_NAME) AS FACULTY_NAME 
FROM COURSE C 
INNER JOIN FACULTY F ON C.FACULTY_ID=F.FACULTY_ID 
ORDER BY C.COURSE_NAME"],

['D','Q34','INNER JOIN: Course + Department',
"SELECT C.COURSE_NAME, C.CREDITS, D.DEPT_NAME 
FROM COURSE C 
INNER JOIN DEPARTMENT D ON C.DEPT_ID=D.DEPT_ID 
ORDER BY D.DEPT_NAME, C.COURSE_NAME"],

['D','Q35','LEFT JOIN: All Students + Fee Status',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, 
IFNULL(F.FEE_STATUS,'No Record') AS FEE_STATUS, IFNULL(F.AMOUNT,0) AS AMOUNT 
FROM STUDENTS S 
LEFT JOIN FEES F ON S.STUDENT_ID=F.STUDENT_ID 
ORDER BY FEE_STATUS"],

['D','Q36','LEFT JOIN: Courses + Enrolled Count',
"SELECT C.COURSE_ID, C.COURSE_NAME, COUNT(E.STUDENT_ID) AS ENROLLED_COUNT 
FROM COURSE C 
LEFT JOIN ENROLLMENT E ON C.COURSE_ID=E.COURSE_ID 
GROUP BY C.COURSE_ID, C.COURSE_NAME 
ORDER BY ENROLLED_COUNT DESC"],

/* NEW RIGHT JOIN QUERIES */

['D','Q37','RIGHT JOIN: Students + Rooms (All Rooms)',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, R.ROOM_NO, R.BLOCK 
FROM STUDENTS S 
RIGHT JOIN ROOMS R ON S.ROOM_NO=R.ROOM_NO 
ORDER BY R.ROOM_NO"],

['D','Q38','RIGHT JOIN: Rooms + Hostel (All Hostels)',
"SELECT R.ROOM_NO, R.BLOCK, H.HOSTEL_NAME 
FROM ROOMS R 
RIGHT JOIN HOSTEL H ON R.HOSTEL_ID=H.HOSTEL_ID 
ORDER BY H.HOSTEL_NAME"],

['D','Q39','RIGHT JOIN: Students + Bus (All Buses)',
"SELECT S.STUDENT_ID, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS STUDENT_NAME, B.BUS_NO, B.ROUTE 
FROM STUDENTS S 
RIGHT JOIN BUS B ON S.BUS_NO=B.BUS_NO 
ORDER BY B.BUS_NO"],

['D','Q40','RIGHT JOIN: Enrollment + Course (All Courses)',
"SELECT E.STUDENT_ID, C.COURSE_NAME 
FROM ENROLLMENT E 
RIGHT JOIN COURSE C ON E.COURSE_ID=C.COURSE_ID 
ORDER BY C.COURSE_NAME"]];

// Run custom query
$custom_sql = $_POST['custom_sql'] ?? '';
$custom_result = null;
$custom_error = '';
if ($custom_sql && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_custom'])) {
    $safe_sql = trim($custom_sql);
    // Only allow SELECT
    if (stripos($safe_sql, 'select') === 0) {
        $r = $conn->query($safe_sql);
        if ($r) $custom_result = $r;
        else $custom_error = $conn->error;
    } else {
        $custom_error = 'Only SELECT queries are allowed in the runner.';
    }
}

$section_colors = ['A'=>'#1A4B8C','B'=>'#028090','C'=>'#6D28D9','D'=>'#DC2626'];
$section_names  = ['A'=>'Basic SELECT','B'=>'Aggregation','C'=>'Subqueries','D'=>'JOIN Queries'];

// Run query chosen by user (AJAX-style via GET)
$run_q = isset($_GET['run']) ? (int)$_GET['run'] : -1;
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">SQL Query Runner</span>
    </div>
    <span class="badge bg-success">40 Queries</span>
  </div>
  <div class="page-body">
    <div class="page-header">
      <h1>Live SQL Query Runner</h1>
      <p>Click any query to execute it against the live database and see results instantly</p>
    </div>

    <!-- Custom Query Box -->
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-terminal" style="color:var(--teal)"></i>
        <span>Custom Query</span>
      </div>
      <div class="card-body p-3">
        <form method="POST">
          <textarea name="custom_sql" class="form-control mb-2" rows="3"
            style="font-family:'JetBrains Mono',monospace;font-size:13px;background:#0d1117;color:#c9d1d9;border:1px solid #30363d"
            placeholder="Type any SELECT query here..."><?= htmlspecialchars($custom_sql) ?></textarea>
          <button type="submit" name="run_custom" class="btn btn-teal btn-sm"><i class="fas fa-play me-1"></i>Run Query</button>
        </form>
        <?php if ($custom_error): ?>
          <div class="alert alert-danger mt-2 py-2"><?= htmlspecialchars($custom_error) ?></div>
        <?php elseif ($custom_result): ?>
          <div class="mt-3">
          <?php
            $cols = [];
            for ($ci = 0; $ci < $custom_result->field_count; $ci++) $cols[] = $custom_result->fetch_field_direct($ci)->name;
            $rows = $custom_result->fetch_all(MYSQLI_ASSOC);
          ?>
          <div class="result-table-wrap" style="max-height:300px">
            <table class="table table-sm table-bordered">
              <thead><tr><?php foreach ($cols as $col): ?><th><?= htmlspecialchars($col) ?></th><?php endforeach; ?></tr></thead>
              <tbody>
              <?php foreach ($rows as $row): ?>
              <tr><?php foreach ($row as $val): ?><td><?= htmlspecialchars($val ?? 'NULL') ?></td><?php endforeach; ?></tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="row-count"><?= count($rows) ?> rows returned</div>
          <?php endif; ?>
      </div>
    </div>

    <!-- Section tabs -->
    <div class="d-flex gap-2 flex-wrap mb-3">
      <?php foreach ($section_names as $sec => $name): ?>
      <a href="#section-<?= $sec ?>" class="btn btn-sm" style="background:<?= $section_colors[$sec] ?>;color:#fff">
        Section <?= $sec ?>: <?= $name ?>
      </a>
      <?php endforeach; ?>
      <a href="?expand=all" class="btn btn-sm btn-outline-secondary">Expand All</a>
    </div>

    <?php
    $expand_all = ($_GET['expand'] ?? '') === 'all';
    $current_sec = '';
    foreach ($all_queries as $idx => [$sec, $qnum, $title, $sql]):
      if ($sec !== $current_sec):
        if ($current_sec !== '') echo '</div><br>'; // close previous group
        $current_sec = $sec;
        echo "<div id='section-$sec'>";
        echo "<div class='d-flex align-items-center gap-2 mb-2'>
          <div style='width:4px;height:22px;background:{$section_colors[$sec]};border-radius:2px'></div>
          <span style='font-weight:700;font-size:15px;color:var(--navy)'>Section {$sec}: {$section_names[$sec]}</span>
        </div>";
      endif;

      // Execute this query
      $result = $conn->query($sql);
      $rows = [];
      $cols = [];
      $err  = '';
      if ($result) {
          for ($ci = 0; $ci < $result->field_count; $ci++) $cols[] = $result->fetch_field_direct($ci)->name;
          $rows = $result->fetch_all(MYSQLI_ASSOC);
      } else {
          $err = $conn->error;
      }
      $open = ($expand_all || $run_q === $idx) ? '' : 'collapsed';
      $show = ($expand_all || $run_q === $idx) ? 'show' : '';
    ?>
    <div class="query-card">
      <div class="query-header" data-bs-toggle="collapse" data-bs-target="#q<?= $idx ?>">
        <div class="d-flex align-items-center gap-2">
          <span class="query-num"><?= $qnum ?></span>
          <span class="query-title"><?= htmlspecialchars($title) ?></span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-secondary" style="font-size:10px"><?= count($rows) ?> rows</span>
          <span class="query-section-badge" style="background:<?= $section_colors[$sec] ?>">Section <?= $sec ?></span>
          <i class="fas fa-chevron-down" style="font-size:11px;color:var(--muted)"></i>
        </div>
      </div>
      <div class="collapse <?= $show ?>" id="q<?= $idx ?>">
        <div class="sql-code"><?= htmlspecialchars($sql) ?></div>
        <?php if ($err): ?>
          <div class="p-3"><div class="alert alert-danger py-2 mb-0">Error: <?= htmlspecialchars($err) ?></div></div>
        <?php elseif (count($rows) === 0): ?>
          <div class="p-3 text-muted" style="font-size:13px"><i class="fas fa-inbox me-1"></i>No rows returned.</div>
        <?php else: ?>
        <div class="result-table-wrap">
          <table class="table table-sm table-bordered table-hover mb-0">
            <thead>
              <tr><?php foreach ($cols as $col): ?><th><?= htmlspecialchars($col) ?></th><?php endforeach; ?></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
            <tr><?php foreach ($row as $val): ?><td><?= htmlspecialchars($val ?? 'NULL') ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="row-count"><i class="fas fa-table me-1"></i><?= count($rows) ?> rows &nbsp;·&nbsp; <?= count($cols) ?> columns</div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    </div><!-- close last section -->

  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
