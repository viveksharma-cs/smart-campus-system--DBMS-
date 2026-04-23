<?php
$page_title = 'Students';
require_once 'includes/header.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM STUDENTS WHERE STUDENT_ID=$id");
    flash('Student deleted successfully.');
    header('Location: students.php'); exit;
}

// Search/filter
$search = clean($conn, $_GET['search'] ?? '');
$batch  = clean($conn, $_GET['batch']  ?? '');
$gender = clean($conn, $_GET['gender'] ?? '');

$where = "WHERE 1";
if ($search) $where .= " AND (S.FIRST_NAME LIKE '%$search%' OR S.LAST_NAME LIKE '%$search%' OR S.EMAIL LIKE '%$search%' OR S.MOBILE_NO LIKE '%$search%')";
if ($batch)  $where .= " AND S.BATCH_YEAR='$batch'";
if ($gender) $where .= " AND S.GENDER='$gender'";

$students = $conn->query("
    SELECT S.*, H.HOSTEL_NAME, R.BLOCK, B.ROUTE,
           IFNULL(F.FEE_STATUS,'—') AS FEE_STATUS
    FROM STUDENTS S
    LEFT JOIN ROOMS R ON S.ROOM_NO=R.ROOM_NO
    LEFT JOIN HOSTEL H ON R.HOSTEL_ID=H.HOSTEL_ID
    LEFT JOIN BUS B ON S.BUS_NO=B.BUS_NO
    LEFT JOIN FEES F ON S.STUDENT_ID=F.STUDENT_ID
    $where ORDER BY S.STUDENT_ID DESC");

$total = $students->num_rows;

$batch_years = $conn->query("SELECT DISTINCT BATCH_YEAR FROM STUDENTS ORDER BY BATCH_YEAR");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Students</span>
    </div>
    <a href="add_student.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Student</a>
  </div>

  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header">
      <h1>Students <span class="badge bg-primary ms-1"><?= $total ?></span></h1>
      <p>Manage all student records</p>
    </div>

    <!-- Filters -->
    <form method="GET" class="card p-3 mb-4">
      <div class="row g-2">
        <div class="col-md-5">
          <div class="search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, mobile..." value="<?= htmlspecialchars($search) ?>">
          </div>
        </div>
        <div class="col-md-2">
          <select name="batch" class="form-select">
            <option value="">All Batches</option>
            <?php while ($b = $batch_years->fetch_assoc()): ?>
            <option value="<?= $b['BATCH_YEAR'] ?>" <?= $batch==$b['BATCH_YEAR']?'selected':'' ?>><?= $b['BATCH_YEAR'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2">
          <select name="gender" class="form-select">
            <option value="">All Genders</option>
            <option value="MALE"   <?= $gender=='MALE'?'selected':'' ?>>Male</option>
            <option value="FEMALE" <?= $gender=='FEMALE'?'selected':'' ?>>Female</option>
            <option value="OTHERS" <?= $gender=='OTHERS'?'selected':'' ?>>Others</option>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button class="btn btn-primary flex-fill">Filter</button>
          <a href="students.php" class="btn btn-outline-secondary">Reset</a>
        </div>
      </div>
    </form>

    <!-- Table -->
    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>ID</th><th>Student</th><th>Contact</th>
              <th>Batch</th><th>Gender</th><th>Hostel</th>
              <th>Fee Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($total === 0): ?>
            <tr><td colspan="8" class="text-center py-5 text-muted">No students found.</td></tr>
          <?php else: while ($s = $students->fetch_assoc()):
            $initials = strtoupper(substr($s['FIRST_NAME'],0,1).substr($s['LAST_NAME'],0,1));
            $colors = ['#1A4B8C','#028090','#6D28D9','#D97706','#059669','#DC2626'];
            $color = $colors[$s['STUDENT_ID'] % 6];
            $feeBadge = match($s['FEE_STATUS']) {
              'PAID'    => 'badge-paid',
              'PENDING' => 'badge-pending',
              'OVERDUE' => 'badge-overdue',
              default   => 'bg-light text-muted'
            };
          ?>
          <tr>
            <td class="text-muted fw-500"><?= $s['STUDENT_ID'] ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar" style="background:<?= $color ?>"><?= $initials ?></div>
                <div>
                  <div class="fw-600"><?= htmlspecialchars($s['FIRST_NAME'].' '.($s['MIDDLE_NAME']??'').' '.$s['LAST_NAME']) ?></div>
                  <div class="text-muted" style="font-size:11px"><?= htmlspecialchars($s['EMAIL']) ?></div>
                </div>
              </div>
            </td>
            <td><?= htmlspecialchars($s['MOBILE_NO']) ?></td>
            <td><span class="badge bg-light text-dark"><?= $s['BATCH_YEAR'] ?></span></td>
            <td><span class="badge gender-<?= strtolower($s['GENDER']) ?>"><?= $s['GENDER'] ?></span></td>
            <td>
              <?php if ($s['HOSTEL_NAME']): ?>
                <small><?= htmlspecialchars($s['HOSTEL_NAME']) ?><br><span class="text-muted">Rm <?= $s['ROOM_NO'] ?> – Block <?= $s['BLOCK'] ?></span></small>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td><span class="badge <?= $feeBadge ?>"><?= $s['FEE_STATUS'] ?></span></td>
            <td>
              <div class="d-flex gap-1">
                <a href="edit_student.php?id=<?= $s['STUDENT_ID'] ?>" class="btn btn-sm btn-outline-primary btn-action" title="Edit"><i class="fas fa-edit"></i></a>
                <a href="students.php?delete=<?= $s['STUDENT_ID'] ?>" class="btn btn-sm btn-outline-danger btn-action" title="Delete"
                   onclick="return confirm('Delete this student?')"><i class="fas fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
