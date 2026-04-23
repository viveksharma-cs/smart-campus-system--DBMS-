<?php
$page_title = 'Fees';
require_once 'includes/header.php';

// Update status
if (isset($_GET['update']) && isset($_GET['status'])) {
    $id  = (int)$_GET['update'];
    $st  = clean($conn, $_GET['status']);
    $date = ($st === 'PAID') ? ", PAYMENT_DATE=CURDATE()" : ", PAYMENT_DATE=NULL";
    $conn->query("UPDATE FEES SET FEE_STATUS='$st'$date WHERE FEE_ID=$id");
    flash("Fee status updated to $st.");
    header('Location: fees.php'); exit;
}

// Add fee record
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid    = (int)$_POST['student_id'];
    $amt    = (float)$_POST['amount'];
    $status = clean($conn, $_POST['fee_status']);
    $date   = $status === 'PAID' ? "'".date('Y-m-d')."'" : 'NULL';
    $conn->query("INSERT INTO FEES (STUDENT_ID,AMOUNT,PAYMENT_DATE,FEE_STATUS) VALUES ($sid,$amt,$date,'$status')");
    flash('Fee record added!');
    header('Location: fees.php'); exit;
}

$filter = clean($conn, $_GET['filter'] ?? '');
$where  = $filter ? "WHERE F.FEE_STATUS='$filter'" : '';
$fees = $conn->query("SELECT F.*, CONCAT(S.FIRST_NAME,' ',S.LAST_NAME) AS SNAME, S.MOBILE_NO FROM FEES F JOIN STUDENTS S ON F.STUDENT_ID=S.STUDENT_ID $where ORDER BY F.FEE_ID DESC");
$students = $conn->query("SELECT STUDENT_ID, CONCAT(FIRST_NAME,' ',LAST_NAME) AS NAME FROM STUDENTS ORDER BY FIRST_NAME");
$stats = $conn->query("SELECT FEE_STATUS, COUNT(*) c, SUM(AMOUNT) total FROM FEES GROUP BY FEE_STATUS")->fetch_all(MYSQLI_ASSOC);
$stat_map = [];
foreach ($stats as $st) $stat_map[$st['FEE_STATUS']] = $st;
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Fees</span></div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Add Fee</button>
  </div>
  <div class="page-body">
    <?php show_flash(); ?>
    <div class="page-header"><h1>Fee Management</h1></div>

    <!-- Summary cards -->
    <div class="row g-3 mb-4">
      <?php foreach (['PAID'=>['#059669','check-circle'],'PENDING'=>['#D97706','clock'],'OVERDUE'=>['#DC2626','exclamation-triangle']] as $s=>[$col,$icon]): ?>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-icon" style="background:<?= $col ?>"><i class="fas fa-<?= $icon ?>"></i></div>
          <div>
            <div class="stat-label"><?= $s ?></div>
            <div class="stat-value"><?= $stat_map[$s]['c'] ?? 0 ?></div>
            <div style="font-size:12px;color:var(--muted)">₹<?= number_format($stat_map[$s]['total'] ?? 0) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Filter tabs -->
    <div class="mb-3 d-flex gap-2">
      <a href="fees.php" class="btn btn-sm <?= !$filter?'btn-primary':'btn-outline-secondary' ?>">All</a>
      <a href="fees.php?filter=PAID" class="btn btn-sm <?= $filter==='PAID'?'btn-success':'btn-outline-success' ?>">Paid</a>
      <a href="fees.php?filter=PENDING" class="btn btn-sm <?= $filter==='PENDING'?'btn-warning':'btn-outline-warning' ?>">Pending</a>
      <a href="fees.php?filter=OVERDUE" class="btn btn-sm <?= $filter==='OVERDUE'?'btn-danger':'btn-outline-danger' ?>">Overdue</a>
    </div>

    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Fee ID</th><th>Student</th><th>Amount</th><th>Payment Date</th><th>Status</th><th>Change Status</th></tr></thead>
          <tbody>
          <?php while ($f = $fees->fetch_assoc()):
            $cls = match($f['FEE_STATUS']) { 'PAID'=>'badge-paid', 'OVERDUE'=>'badge-overdue', default=>'badge-pending' };
          ?>
          <tr>
            <td class="text-muted">#<?= $f['FEE_ID'] ?></td>
            <td>
              <div class="fw-600"><?= htmlspecialchars($f['SNAME']) ?></div>
              <div class="text-muted" style="font-size:11px"><?= $f['MOBILE_NO'] ?></div>
            </td>
            <td class="fw-700">₹<?= number_format($f['AMOUNT']) ?></td>
            <td><?= $f['PAYMENT_DATE'] ? date('d M Y', strtotime($f['PAYMENT_DATE'])) : '<span class="text-muted">—</span>' ?></td>
            <td><span class="badge <?= $cls ?>"><?= $f['FEE_STATUS'] ?></span></td>
            <td>
              <div class="d-flex gap-1">
                <?php if ($f['FEE_STATUS'] !== 'PAID'): ?>
                <a href="fees.php?update=<?= $f['FEE_ID'] ?>&status=PAID" class="btn btn-xs btn-outline-success btn-action" style="font-size:11px;padding:3px 8px">✓ Mark Paid</a>
                <?php endif; ?>
                <?php if ($f['FEE_STATUS'] !== 'OVERDUE'): ?>
                <a href="fees.php?update=<?= $f['FEE_ID'] ?>&status=OVERDUE" class="btn btn-xs btn-outline-danger btn-action" style="font-size:11px;padding:3px 8px">⚠ Overdue</a>
                <?php endif; ?>
              </div>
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

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Add Fee Record</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form method="POST"><div class="modal-body">
    <div class="row g-3">
      <div class="col-12"><label class="form-label">Student *</label>
        <select name="student_id" class="form-select" required>
          <?php while ($s = $students->fetch_assoc()): ?><option value="<?= $s['STUDENT_ID'] ?>"><?= htmlspecialchars($s['NAME']) ?></option><?php endwhile; ?>
        </select>
      </div>
      <div class="col-6"><label class="form-label">Amount (₹) *</label><input type="number" name="amount" class="form-control" min="0" step="0.01" value="75000" required></div>
      <div class="col-6"><label class="form-label">Status</label>
        <select name="fee_status" class="form-select">
          <option value="PENDING">Pending</option><option value="PAID">Paid</option><option value="OVERDUE">Overdue</option>
        </select>
      </div>
    </div>
  </div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add</button></div>
  </form>
</div></div></div>
<?php require_once 'includes/footer.php'; ?>
