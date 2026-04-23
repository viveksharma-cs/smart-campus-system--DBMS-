<?php
$page_title = 'Departments';
require_once 'includes/header.php';

if (isset($_GET['delete'])) { $conn->query("DELETE FROM DEPARTMENT WHERE DEPT_ID=".(int)$_GET['delete']); flash('Deleted.'); header('Location: departments.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($conn, $_POST['dept_name']);
    if (!$name) $errors[] = 'Name required';
    if (!$errors) { $conn->query("INSERT INTO DEPARTMENT (DEPT_NAME) VALUES ('$name')"); flash('Department added!'); header('Location: departments.php'); exit; }
}

$depts = $conn->query("SELECT D.*, COUNT(DISTINCT F.FACULTY_ID) fc, COUNT(DISTINCT C.COURSE_ID) cc FROM DEPARTMENT D LEFT JOIN FACULTY F ON D.DEPT_ID=F.DEPT_ID LEFT JOIN COURSE C ON D.DEPT_ID=C.DEPT_ID GROUP BY D.DEPT_ID ORDER BY D.DEPT_NAME");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Departments</span></div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Add Department</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Departments</h1></div>
    <div class="row g-3">
    <?php $colors=['#1A4B8C','#028090','#6D28D9','#D97706','#059669','#DC2626'];$i=0;
    while ($d = $depts->fetch_assoc()): $col=$colors[$i++%6]; ?>
    <div class="col-md-4">
      <div class="card p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="stat-icon" style="background:<?= $col ?>"><i class="fas fa-sitemap"></i></div>
          <div>
            <div class="fw-700" style="font-size:16px"><?= htmlspecialchars($d['DEPT_NAME']) ?></div>
            <div class="text-muted" style="font-size:12px">ID: <?= $d['DEPT_ID'] ?></div>
          </div>
        </div>
        <div class="d-flex gap-3">
          <div class="text-center"><div style="font-size:22px;font-weight:700;color:var(--blue)"><?= $d['fc'] ?></div><div style="font-size:11px;color:var(--muted)">Faculty</div></div>
          <div class="text-center"><div style="font-size:22px;font-weight:700;color:var(--teal)"><?= $d['cc'] ?></div><div style="font-size:11px;color:var(--muted)">Courses</div></div>
        </div>
        <div class="mt-3"><a href="departments.php?delete=<?= $d['DEPT_ID'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i> Delete</a></div>
      </div>
    </div>
    <?php endwhile; ?>
    </div>
  </div>
</div>
<div id="overlay"></div>
<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Add Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form method="POST"><div class="modal-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= $errors[0] ?></div><?php endif; ?>
    <label class="form-label">Department Name *</label>
    <input type="text" name="dept_name" class="form-control" required value="<?= htmlspecialchars($_POST['dept_name']??'') ?>">
  </div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add</button></div>
  </form>
</div></div></div>
<?php if ($errors): ?><script>document.addEventListener('DOMContentLoaded',()=>new bootstrap.Modal(document.getElementById('addModal')).show())</script><?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
