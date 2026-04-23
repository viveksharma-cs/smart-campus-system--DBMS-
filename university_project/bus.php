<?php
$page_title = 'Bus';
require_once 'includes/header.php';
$buses = $conn->query("SELECT B.*, COUNT(S.STUDENT_ID) sc FROM BUS B LEFT JOIN STUDENTS S ON B.BUS_NO=S.BUS_NO GROUP BY B.BUS_NO ORDER BY B.BUS_NO");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Bus Management</span></div>
  </div>
  <div class="page-body">
    <div class="page-header"><h1>Bus Routes</h1><p>University bus fleet and passenger details</p></div>
    <div class="row g-3">
    <?php $colors=['#1A4B8C','#028090','#6D28D9','#D97706'];$i=0;
    while ($b = $buses->fetch_assoc()):
      $col = $colors[$i++%4];
      $pass = $conn->query("SELECT CONCAT(FIRST_NAME,' ',LAST_NAME) NAME, CITY FROM STUDENTS WHERE BUS_NO=".$b['BUS_NO']." ORDER BY FIRST_NAME");
    ?>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header" style="background:<?= $col ?>;color:#fff;border-radius:12px 12px 0 0">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2"><i class="fas fa-bus"></i><span>Bus #<?= $b['BUS_NO'] ?></span></div>
            <span class="badge bg-white" style="color:<?= $col ?>"><?= $b['sc'] ?> passengers</span>
          </div>
        </div>
        <div class="card-body p-4">
          <div class="mb-3">
            <div style="font-size:13px;font-weight:600;margin-bottom:4px"><i class="fas fa-route me-2" style="color:<?= $col ?>"></i><?= htmlspecialchars($b['ROUTE']) ?></div>
            <div style="font-size:13px;color:var(--muted)"><i class="fas fa-user-tie me-2"></i>Driver: <?= htmlspecialchars($b['DRIVER_FIRSTNAME'].' '.($b['DRIVER_MIDNAME']?$b['DRIVER_MIDNAME'].' ':'').$b['DRIVER_LASTNAME']) ?></div>
          </div>
          <?php if ($b['sc'] > 0): ?>
          <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px">Passengers</div>
          <div style="display:flex;flex-wrap:wrap;gap:4px">
            <?php while ($p = $pass->fetch_assoc()): ?>
            <span class="badge bg-light text-dark" style="font-size:11px"><?= htmlspecialchars($p['NAME']) ?></span>
            <?php endwhile; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    </div>
  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
