<?php
$page_title = 'Faculty';
require_once 'includes/header.php';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM FACULTY WHERE FACULTY_ID=$id");
    flash('Faculty member deleted.');
    header('Location: faculty.php'); exit;
}

// Add
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fn   = clean($conn, $_POST['first_name']);
    $mn   = clean($conn, $_POST['middle_name']);
    $ln   = clean($conn, $_POST['last_name']);
    $em   = clean($conn, $_POST['email']);
    $gen  = clean($conn, $_POST['gender']);
    $dept = (int)$_POST['dept_id'];

    if (!$fn || !$ln) $errors[] = 'Name is required';
    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';

    if (!$errors) {
        $mn_v = $mn ? "'$mn'" : 'NULL';
        $conn->query("INSERT INTO FACULTY (FIRST_NAME,MIDDLE_NAME,LAST_NAME,EMAIL,GENDER,DEPT_ID) VALUES ('$fn',$mn_v,'$ln','$em','$gen',$dept)");
        flash('Faculty added!');
        header('Location: faculty.php'); exit;
    }
}

$faculty = $conn->query("SELECT F.*, D.DEPT_NAME, COUNT(C.COURSE_ID) AS COURSE_COUNT FROM FACULTY F LEFT JOIN DEPARTMENT D ON F.DEPT_ID=D.DEPT_ID LEFT JOIN COURSE C ON F.FACULTY_ID=C.FACULTY_ID GROUP BY F.FACULTY_ID ORDER BY F.FIRST_NAME");
$depts   = $conn->query("SELECT * FROM DEPARTMENT ORDER BY DEPT_NAME");
$depts_arr = [];
$depts->data_seek(0);
while ($d = $depts->fetch_assoc()) $depts_arr[$d['DEPT_ID']] = $d['DEPT_NAME'];
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Faculty</span>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Add Faculty</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Faculty Members</h1><p>Manage teaching staff</p></div>

    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>ID</th><th>Faculty</th><th>Email</th><th>Gender</th><th>Department</th><th>Courses</th><th>Actions</th></tr></thead>
          <tbody>
          <?php $colors=['#1A4B8C','#028090','#6D28D9','#D97706','#059669','#DC2626'];
          while ($f = $faculty->fetch_assoc()):
            $initials = strtoupper(substr($f['FIRST_NAME'],0,1).substr($f['LAST_NAME'],0,1));
            $col = $colors[$f['FACULTY_ID']%6];
          ?>
          <tr>
            <td class="text-muted"><?= $f['FACULTY_ID'] ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar" style="background:<?= $col ?>"><?= $initials ?></div>
                <div>
                  <div class="fw-600"><?= htmlspecialchars($f['FIRST_NAME'].' '.($f['MIDDLE_NAME']??'').' '.$f['LAST_NAME']) ?></div>
                  <div class="text-muted" style="font-size:11px">ID: <?= $f['FACULTY_ID'] ?></div>
                </div>
              </div>
            </td>
            <td><?= htmlspecialchars($f['EMAIL']) ?></td>
            <td><span class="badge gender-<?= strtolower($f['GENDER']) ?>"><?= $f['GENDER'] ?></span></td>
            <td><?= htmlspecialchars($f['DEPT_NAME'] ?? '—') ?></td>
            <td><span class="badge bg-primary"><?= $f['COURSE_COUNT'] ?></span></td>
            <td>
              <a href="faculty.php?delete=<?= $f['FACULTY_ID'] ?>" class="btn btn-sm btn-outline-danger btn-action"
                 onclick="return confirm('Delete faculty?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="overlay"></div>

<!-- Add Faculty Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Faculty</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form method="POST">
      <div class="modal-body">
        <?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
        <div class="row g-3">
          <div class="col-4"><label class="form-label">First Name*</label><input type="text" name="first_name" class="form-control" required value="<?= htmlspecialchars($_POST['first_name']??'') ?>"></div>
          <div class="col-4"><label class="form-label">Middle</label><input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($_POST['middle_name']??'') ?>"></div>
          <div class="col-4"><label class="form-label">Last Name*</label><input type="text" name="last_name" class="form-control" required value="<?= htmlspecialchars($_POST['last_name']??'') ?>"></div>
          <div class="col-8"><label class="form-label">Email*</label><input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
          <div class="col-4"><label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option value="MALE">Male</option><option value="FEMALE">Female</option>
            </select>
          </div>
          <div class="col-12"><label class="form-label">Department</label>
            <select name="dept_id" class="form-select" required>
              <?php foreach ($depts_arr as $did => $dn): ?><option value="<?= $did ?>"><?= htmlspecialchars($dn) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add Faculty</button></div>
      </form>
    </div>
  </div>
</div>
<?php if ($errors): ?>
<script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('addModal')).show())</script>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
