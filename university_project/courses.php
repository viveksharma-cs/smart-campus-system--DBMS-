<?php
$page_title = 'Courses';
require_once 'includes/header.php';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM COURSE WHERE COURSE_ID=$id");
    flash('Course deleted.');
    header('Location: courses.php'); exit;
}

// Add
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($conn, $_POST['course_name']);
    $credits = (int)$_POST['credits'];
    $fac_id  = (int)$_POST['faculty_id'];
    $dept_id = (int)$_POST['dept_id'];
    if (!$name) $errors[] = 'Course name required';
    if ($credits < 1) $errors[] = 'Credits must be at least 1';
    if (!$errors) {
        $conn->query("INSERT INTO COURSE (COURSE_NAME,CREDITS,FACULTY_ID,DEPT_ID) VALUES ('$name',$credits,$fac_id,$dept_id)");
        flash('Course added!');
        header('Location: courses.php'); exit;
    }
}

$courses = $conn->query("SELECT C.*, D.DEPT_NAME, CONCAT(F.FIRST_NAME,' ',F.LAST_NAME) AS FAC_NAME, COUNT(E.STUDENT_ID) AS ENROLLED FROM COURSE C LEFT JOIN DEPARTMENT D ON C.DEPT_ID=D.DEPT_ID LEFT JOIN FACULTY F ON C.FACULTY_ID=F.FACULTY_ID LEFT JOIN ENROLLMENT E ON C.COURSE_ID=E.COURSE_ID GROUP BY C.COURSE_ID ORDER BY C.COURSE_NAME");
$faculty_opts = $conn->query("SELECT FACULTY_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS NAME FROM FACULTY ORDER BY FIRST_NAME");
$dept_opts    = $conn->query("SELECT * FROM DEPARTMENT ORDER BY DEPT_NAME");
$f_arr = $d_arr = [];
while ($r = $faculty_opts->fetch_assoc()) $f_arr[$r['FACULTY_ID']] = $r['NAME'];
while ($r = $dept_opts->fetch_assoc()) $d_arr[$r['DEPT_ID']] = $r['DEPT_NAME'];
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Courses</span>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Add Course</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Courses</h1><p>All academic courses</p></div>
    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>ID</th><th>Course Name</th><th>Credits</th><th>Faculty</th><th>Department</th><th>Enrolled</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while ($c = $courses->fetch_assoc()): ?>
          <tr>
            <td class="text-muted"><?= $c['COURSE_ID'] ?></td>
            <td class="fw-600"><?= htmlspecialchars($c['COURSE_NAME']) ?></td>
            <td><span class="badge bg-primary"><?= $c['CREDITS'] ?> cr</span></td>
            <td><?= htmlspecialchars($c['FAC_NAME']??'—') ?></td>
            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($c['DEPT_NAME']??'—') ?></span></td>
            <td><span class="badge bg-info text-dark"><?= $c['ENROLLED'] ?> students</span></td>
            <td><a href="courses.php?delete=<?= $c['COURSE_ID'] ?>" class="btn btn-sm btn-outline-danger btn-action" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="overlay"></div>

<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Add Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST"><div class="modal-body">
      <?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
      <div class="row g-3">
        <div class="col-8"><label class="form-label">Course Name *</label><input type="text" name="course_name" class="form-control" required value="<?= htmlspecialchars($_POST['course_name']??'') ?>"></div>
        <div class="col-4"><label class="form-label">Credits *</label><input type="number" name="credits" class="form-control" min="1" max="6" value="<?= $_POST['credits']??3 ?>"></div>
        <div class="col-6"><label class="form-label">Faculty</label><select name="faculty_id" class="form-select"><?php foreach ($f_arr as $fid=>$fn): ?><option value="<?= $fid ?>"><?= htmlspecialchars($fn) ?></option><?php endforeach; ?></select></div>
        <div class="col-6"><label class="form-label">Department</label><select name="dept_id" class="form-select"><?php foreach ($d_arr as $did=>$dn): ?><option value="<?= $did ?>"><?= htmlspecialchars($dn) ?></option><?php endforeach; ?></select></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add Course</button></div>
    </form>
  </div></div>
</div>
<?php if ($errors): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('addModal')).show())</script><?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
