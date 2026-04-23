<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';

// ── Fetch stats ─────────────────────────────────────────────
$stats = [
  'students'   => $conn->query("SELECT COUNT(*) c FROM STUDENTS")->fetch_assoc()['c'],
  'faculty'    => $conn->query("SELECT COUNT(*) c FROM FACULTY")->fetch_assoc()['c'],
  'courses'    => $conn->query("SELECT COUNT(*) c FROM COURSE")->fetch_assoc()['c'],
  'depts'      => $conn->query("SELECT COUNT(*) c FROM DEPARTMENT")->fetch_assoc()['c'],
  'hostels'    => $conn->query("SELECT COUNT(*) c FROM HOSTEL")->fetch_assoc()['c'],
  'buses'      => $conn->query("SELECT COUNT(*) c FROM BUS")->fetch_assoc()['c'],
  'paid'       => $conn->query("SELECT COUNT(*) c FROM FEES WHERE FEE_STATUS='PAID'")->fetch_assoc()['c'],
  'pending'    => $conn->query("SELECT COUNT(*) c FROM FEES WHERE FEE_STATUS='PENDING'")->fetch_assoc()['c'],
  'overdue'    => $conn->query("SELECT COUNT(*) c FROM FEES WHERE FEE_STATUS='OVERDUE'")->fetch_assoc()['c'],
  'total_col'  => $conn->query("SELECT IFNULL(SUM(AMOUNT),0) s FROM FEES WHERE FEE_STATUS='PAID'")->fetch_assoc()['s'],
];

// Batch year chart data
$batch_res = $conn->query("SELECT BATCH_YEAR, COUNT(*) c FROM STUDENTS GROUP BY BATCH_YEAR ORDER BY BATCH_YEAR");
$batch_labels = $batch_vals = [];
while ($r = $batch_res->fetch_assoc()) { $batch_labels[] = $r['BATCH_YEAR']; $batch_vals[] = $r['c']; }

// Gender chart
$gender_res = $conn->query("SELECT GENDER, COUNT(*) c FROM STUDENTS GROUP BY GENDER");
$gender_labels = $gender_vals = [];
while ($r = $gender_res->fetch_assoc()) { $gender_labels[] = $r['GENDER']; $gender_vals[] = $r['c']; }

// Recent students
$recent = $conn->query("SELECT STUDENT_ID, FIRST_NAME, LAST_NAME, EMAIL, BATCH_YEAR, GENDER FROM STUDENTS ORDER BY STUDENT_ID DESC LIMIT 6");

// Top enrolled courses
$top_courses = $conn->query("SELECT C.COURSE_NAME, COUNT(E.STUDENT_ID) cnt FROM COURSE C LEFT JOIN ENROLLMENT E ON C.COURSE_ID=E.COURSE_ID GROUP BY C.COURSE_ID ORDER BY cnt DESC LIMIT 5");
?>

<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content" id="mainContent">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Dashboard</span>
    </div>
    <div class="topbar-right">
      <span class="text-muted" style="font-size:12px"><i class="fas fa-calendar me-1"></i><?= date('d M Y') ?></span>
    </div>
  </div>

  <div class="page-body">
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <?php
      $cards = [
        ['Students',    $stats['students'],  'fas fa-user-graduate',      '#1A4B8C'],
        ['Faculty',     $stats['faculty'],   'fas fa-chalkboard-teacher', '#028090'],
        ['Courses',     $stats['courses'],   'fas fa-book-open',          '#6D28D9'],
        ['Departments', $stats['depts'],     'fas fa-sitemap',            '#D97706'],
        ['Hostels',     $stats['hostels'],   'fas fa-building',           '#059669'],
        ['Buses',       $stats['buses'],     'fas fa-bus',                '#DC2626'],
      ];
      foreach ($cards as [$label, $val, $icon, $color]):
      ?>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card">
          <div class="stat-icon" style="background:<?= $color ?>">
            <i class="<?= $icon ?>"></i>
          </div>
          <div>
            <div class="stat-label"><?= $label ?></div>
            <div class="stat-value"><?= $val ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Fee summary strip -->
    <div class="card mb-4">
      <div class="card-body py-3">
        <div class="row text-center g-0">
          <div class="col-3">
            <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase">Total Collected</div>
            <div style="font-size:22px;font-weight:700;color:#059669">₹<?= number_format($stats['total_col']) ?></div>
          </div>
          <div class="col-3">
            <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase">Paid</div>
            <div style="font-size:22px;font-weight:700;color:#059669"><?= $stats['paid'] ?></div>
          </div>
          <div class="col-3">
            <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase">Pending</div>
            <div style="font-size:22px;font-weight:700;color:#D97706"><?= $stats['pending'] ?></div>
          </div>
          <div class="col-3">
            <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase">Overdue</div>
            <div style="font-size:22px;font-weight:700;color:#DC2626"><?= $stats['overdue'] ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <!-- Batch Year Chart -->
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-header">Students by Batch Year</div>
          <div class="card-body d-flex align-items-center justify-content-center" style="height:220px">
            <canvas id="batchChart"></canvas>
          </div>
        </div>
      </div>
      <!-- Gender Chart -->
      <div class="col-md-3">
        <div class="card h-100">
          <div class="card-header">Gender Distribution</div>
          <div class="card-body d-flex align-items-center justify-content-center" style="height:220px">
            <canvas id="genderChart"></canvas>
          </div>
        </div>
      </div>
      <!-- Fee Status -->
      <div class="col-md-3">
        <div class="card h-100">
          <div class="card-header">Fee Status</div>
          <div class="card-body d-flex align-items-center justify-content-center" style="height:220px">
            <canvas id="feeChart"></canvas>
          </div>
        </div>
      </div>
      <!-- Top courses -->
      <div class="col-md-2">
        <div class="card h-100">
          <div class="card-header">Top Courses</div>
          <div class="card-body p-0" style="height:220px;overflow-y:auto">
            <table class="table table-sm mb-0">
              <tbody>
              <?php while ($r = $top_courses->fetch_assoc()): ?>
              <tr>
                <td style="font-size:12px"><?= htmlspecialchars($r['COURSE_NAME']) ?></td>
                <td class="text-end"><span class="badge bg-primary"><?= $r['cnt'] ?></span></td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Students -->
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Students</span>
        <a href="students.php" class="btn btn-sm btn-primary">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Batch</th><th>Gender</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php while ($s = $recent->fetch_assoc()): 
              $initials = strtoupper(substr($s['FIRST_NAME'],0,1).substr($s['LAST_NAME'],0,1));
              $colors = ['#1A4B8C','#028090','#6D28D9','#D97706','#059669','#DC2626'];
              $color = $colors[$s['STUDENT_ID'] % count($colors)];
            ?>
            <tr>
              <td><?= $s['STUDENT_ID'] ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="avatar" style="background:<?= $color ?>"><?= $initials ?></div>
                  <span class="fw-500"><?= htmlspecialchars($s['FIRST_NAME'].' '.$s['LAST_NAME']) ?></span>
                </div>
              </td>
              <td class="text-muted"><?= htmlspecialchars($s['EMAIL']) ?></td>
              <td><?= $s['BATCH_YEAR'] ?></td>
              <td><span class="badge gender-<?= strtolower($s['GENDER']) ?>"><?= $s['GENDER'] ?></span></td>
              <td>
                <a href="edit_student.php?id=<?= $s['STUDENT_ID'] ?>" class="btn btn-sm btn-outline-primary btn-action"><i class="fas fa-edit"></i></a>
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

<?php
$extra_js = '<script>
const batchCtx = document.getElementById("batchChart");
new Chart(batchCtx, { type:"bar", data: {
  labels:'.json_encode($batch_labels).',
  datasets:[{label:"Students",data:'.json_encode($batch_vals).',
    backgroundColor:["#1A4B8C","#028090","#6D28D9","#D97706"],borderRadius:6}]
}, options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}}}});

const genderCtx = document.getElementById("genderChart");
new Chart(genderCtx, { type:"doughnut", data:{
  labels:'.json_encode($gender_labels).',
  datasets:[{data:'.json_encode($gender_vals).',backgroundColor:["#1A4B8C","#EC4899","#7C3AED"],borderWidth:0}]
}, options:{plugins:{legend:{position:"bottom",labels:{font:{size:11},boxWidth:12}}},cutout:"65%"}});

const feeCtx = document.getElementById("feeChart");
new Chart(feeCtx, { type:"doughnut", data:{
  labels:["Paid","Pending","Overdue"],
  datasets:[{data:['.($stats['paid']).','.($stats['pending']).','.($stats['overdue']).'],
    backgroundColor:["#059669","#D97706","#DC2626"],borderWidth:0}]
}, options:{plugins:{legend:{position:"bottom",labels:{font:{size:11},boxWidth:12}}},cutout:"65%"}});
</script>';
require_once 'includes/footer.php';
?>
