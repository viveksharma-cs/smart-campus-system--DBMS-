<?php
$page_title = 'Attendance';
require_once 'includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid    = (int)$_POST['student_id'];
    $cid    = (int)$_POST['course_id'];
    $date   = clean($conn, $_POST['att_date']);
    $status = clean($conn, $_POST['status']);
    $check  = $conn->query("SELECT * FROM ATTENDANCE WHERE STUDENT_ID=$sid AND COURSE_ID=$cid AND ATT_DATE='$date'")->num_rows;
    if ($check) { $errors[] = 'Attendance already recorded for this student/course/date.'; }
    else { $conn->query("INSERT INTO ATTENDANCE (STUDENT_ID,COURSE_ID,ATT_DATE,STATUS) VALUES ($sid,$cid,'$date','$status')"); flash('Attendance marked!'); header('Location: attendance.php'); exit; }
}

$filter_date = clean($conn, $_GET['date'] ?? date('Y-m-d'));
$att = $conn->query("SELECT A.*, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) SNAME, C.COURSE_NAME FROM ATTENDANCE A JOIN STUDENTS S ON A.STUDENT_ID=S.STUDENT_ID JOIN COURSE C ON A.COURSE_ID=C.COURSE_ID WHERE A.ATT_DATE='$filter_date' ORDER BY C.COURSE_NAME, S.FIRST_NAME");

// Summary
$summary = $conn->query("SELECT STATUS, COUNT(*) c FROM ATTENDANCE WHERE ATT_DATE='$filter_date' GROUP BY STATUS")->fetch_all(MYSQLI_ASSOC);
$sum_map = []; foreach ($summary as $s) $sum_map[$s['STATUS']] = $s['c'];

$students = $conn->query("SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) NAME FROM STUDENTS ORDER BY FIRST_NAME");
$courses  = $conn->query("SELECT COURSE_ID, COURSE_NAME FROM COURSE ORDER BY COURSE_NAME");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Attendance</span></div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Mark Attendance</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Attendance</h1></div>

    <!-- Date filter -->
    <form method="GET" class="card p-3 mb-3">
      <div class="d-flex gap-2 align-items-center">
        <label class="form-label mb-0 text-nowrap">Select Date:</label>
        <input type="date" name="date" class="form-control" style="max-width:200px" value="<?= $filter_date ?>">
        <button class="btn btn-primary">Go</button>
        <a href="attendance.php" class="btn btn-outline-secondary">Today</a>
      </div>
    </form>

    <!-- Summary -->
    <div class="d-flex gap-3 mb-3">
      <span class="badge badge-present" style="font-size:13px;padding:6px 14px"><i class="fas fa-check me-1"></i>Present: <?= $sum_map['PRESENT']??0 ?></span>
      <span class="badge badge-absent"  style="font-size:13px;padding:6px 14px"><i class="fas fa-times me-1"></i>Absent: <?= $sum_map['ABSENT']??0 ?></span>
      <span class="badge badge-late"    style="font-size:13px;padding:6px 14px"><i class="fas fa-clock me-1"></i>Late: <?= $sum_map['LATE']??0 ?></span>
    </div>

    <div class="card">
      <div class="card-header">Attendance for <?= date('d M Y', strtotime($filter_date)) ?></div>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Student</th><th>Course</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php if ($att->num_rows === 0): ?>
            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fas fa-calendar-xmark d-block mb-2" style="font-size:32px;opacity:.3"></i>No attendance records for this date</td></tr>
          <?php else: while ($a = $att->fetch_assoc()):
            $cls = match($a['STATUS']) { 'PRESENT'=>'badge-present', 'ABSENT'=>'badge-absent', default=>'badge-late' };
          ?>
          <tr>
            <td class="fw-600"><?= htmlspecialchars($a['SNAME']) ?></td>
            <td><?= htmlspecialchars($a['COURSE_NAME']) ?></td>
            <td><?= date('d M Y', strtotime($a['ATT_DATE'])) ?></td>
            <td><span class="badge <?= $cls ?>"><?= $a['STATUS'] ?></span></td>
          </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="overlay"></div>

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Mark Attendance</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form method="POST"><div class="modal-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= $errors[0] ?></div><?php endif; ?>
    <div class="row g-3">
      <div class="col-12"><label class="form-label">Student *</label><select name="student_id" class="form-select" required><?php while ($s=$students->fetch_assoc()): ?><option value="<?= $s['STUDENT_ID'] ?>"><?= htmlspecialchars($s['NAME']) ?></option><?php endwhile; ?></select></div>
      <div class="col-12"><label class="form-label">Course *</label><select name="course_id" class="form-select" required><?php while ($c=$courses->fetch_assoc()): ?><option value="<?= $c['COURSE_ID'] ?>"><?= htmlspecialchars($c['COURSE_NAME']) ?></option><?php endwhile; ?></select></div>
      <div class="col-6"><label class="form-label">Date *</label><input type="date" name="att_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      <div class="col-6"><label class="form-label">Status *</label>
        <select name="status" class="form-select" required>
          <option value="PRESENT">Present</option><option value="ABSENT">Absent</option><option value="LATE">Late</option>
        </select>
      </div>
    </div>
  </div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Mark</button></div>
  </form>
</div></div></div>
<?php if ($errors): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('addModal')).show())</script><?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
