<?php
$page_title = 'Enrollment';
require_once 'includes/header.php';

if (isset($_GET['remove'])) {
    [$sid,$cid] = explode('-', $_GET['remove']);
    $conn->query("DELETE FROM ENROLLMENT WHERE STUDENT_ID=".(int)$sid." AND COURSE_ID=".(int)$cid);
    flash('Enrollment removed.'); header('Location: enrollment.php'); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid = (int)$_POST['student_id']; $cid = (int)$_POST['course_id'];
    $exists = $conn->query("SELECT 1 FROM ENROLLMENT WHERE STUDENT_ID=$sid AND COURSE_ID=$cid")->num_rows;
    if ($exists) $errors[] = 'Student is already enrolled in this course.';
    else { $conn->query("INSERT INTO ENROLLMENT (STUDENT_ID,COURSE_ID) VALUES ($sid,$cid)"); flash('Enrolled!'); header('Location: enrollment.php'); exit; }
}

$enrollments = $conn->query("SELECT E.*, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) SNAME, C.COURSE_NAME, D.DEPT_NAME FROM ENROLLMENT E JOIN STUDENTS S ON E.STUDENT_ID=S.STUDENT_ID JOIN COURSE C ON E.COURSE_ID=C.COURSE_ID LEFT JOIN DEPARTMENT D ON C.DEPT_ID=D.DEPT_ID ORDER BY S.FIRST_NAME, C.COURSE_NAME");
$students = $conn->query("SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) N FROM STUDENTS ORDER BY FIRST_NAME");
$courses  = $conn->query("SELECT COURSE_ID, COURSE_NAME FROM COURSE ORDER BY COURSE_NAME");
$total    = $conn->query("SELECT COUNT(*) c FROM ENROLLMENT")->fetch_assoc()['c'];
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Enrollment</span></div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Enroll Student</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Enrollment <span class="badge bg-primary ms-1"><?= $total ?></span></h1><p>Student–course enrollment records</p></div>
    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Student</th><th>Course</th><th>Department</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while ($e = $enrollments->fetch_assoc()): ?>
          <tr>
            <td class="fw-600"><?= htmlspecialchars($e['SNAME']) ?> <small class="text-muted">(#<?= $e['STUDENT_ID'] ?>)</small></td>
            <td><?= htmlspecialchars($e['COURSE_NAME']) ?></td>
            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($e['DEPT_NAME']??'—') ?></span></td>
            <td><a href="enrollment.php?remove=<?= $e['STUDENT_ID'].'-'.$e['COURSE_ID'] ?>" class="btn btn-sm btn-outline-danger btn-action" onclick="return confirm('Remove enrollment?')"><i class="fas fa-times"></i> Remove</a></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="overlay"></div>
<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Enroll Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form method="POST"><div class="modal-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= $errors[0] ?></div><?php endif; ?>
    <div class="row g-3">
      <div class="col-12"><label class="form-label">Student *</label><select name="student_id" class="form-select" required><?php while ($s=$students->fetch_assoc()): ?><option value="<?= $s['STUDENT_ID'] ?>"><?= htmlspecialchars($s['N']) ?></option><?php endwhile; ?></select></div>
      <div class="col-12"><label class="form-label">Course *</label><select name="course_id" class="form-select" required><?php while ($c=$courses->fetch_assoc()): ?><option value="<?= $c['COURSE_ID'] ?>"><?= htmlspecialchars($c['COURSE_NAME']) ?></option><?php endwhile; ?></select></div>
    </div>
  </div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Enroll</button></div>
  </form>
</div></div></div>
<?php if ($errors): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('addModal')).show())</script><?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
