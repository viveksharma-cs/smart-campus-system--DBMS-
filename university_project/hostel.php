<?php
$page_title = 'Hostel & Rooms';
require_once 'includes/header.php';
$hostels = $conn->query("SELECT H.*, COUNT(R.ROOM_NO) rc, SUM(R.CAPACITY) cap, COUNT(S.STUDENT_ID) sc FROM HOSTEL H LEFT JOIN ROOMS R ON H.HOSTEL_ID=R.HOSTEL_ID LEFT JOIN STUDENTS S ON R.ROOM_NO=S.ROOM_NO GROUP BY H.HOSTEL_ID");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3"><button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button><span class="topbar-title">Hostel & Rooms</span></div>
  </div>
  <div class="page-body">
    <div class="page-header"><h1>Hostel Management</h1><p>Hostel rooms and student allocations</p></div>
    <div class="row g-4">
    <?php $colors=['#1A4B8C','#028090','#6D28D9'];$i=0;
    while ($h = $hostels->fetch_assoc()):
      $col = $colors[$i++%3];
      $rooms_in = $conn->query("SELECT R.ROOM_NO, R.BLOCK, R.CAPACITY, COUNT(S.STUDENT_ID) occ FROM ROOMS R LEFT JOIN STUDENTS S ON R.ROOM_NO=S.ROOM_NO WHERE R.HOSTEL_ID=".$h['HOSTEL_ID']." GROUP BY R.ROOM_NO ORDER BY R.BLOCK, R.ROOM_NO");
    ?>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="card-header d-flex align-items-center gap-2" style="background:<?= $col ?>;color:#fff;border-radius:12px 12px 0 0">
          <i class="fas fa-building"></i>
          <span><?= htmlspecialchars($h['HOSTEL_NAME']) ?></span>
        </div>
        <div class="card-body p-0">
          <div class="d-flex text-center p-3" style="background:#f8fafc;border-bottom:1px solid var(--border)">
            <div class="flex-fill"><div style="font-size:20px;font-weight:700;color:var(--navy)"><?= $h['rc'] ?></div><div style="font-size:11px;color:var(--muted)">Rooms</div></div>
            <div class="flex-fill"><div style="font-size:20px;font-weight:700;color:var(--teal)"><?= $h['cap'] ?></div><div style="font-size:11px;color:var(--muted)">Capacity</div></div>
            <div class="flex-fill"><div style="font-size:20px;font-weight:700;color:#059669"><?= $h['sc'] ?></div><div style="font-size:11px;color:var(--muted)">Occupied</div></div>
          </div>
          <table class="table table-sm mb-0">
            <thead><tr><th>Room</th><th>Block</th><th>Capacity</th><th>Occupied</th></tr></thead>
            <tbody>
            <?php while ($r = $rooms_in->fetch_assoc()):
              $pct = $r['CAPACITY'] > 0 ? round($r['occ']/$r['CAPACITY']*100) : 0;
              $barCol = $pct >= 100 ? '#DC2626' : ($pct >= 70 ? '#D97706' : '#059669');
            ?>
            <tr>
              <td class="fw-600"><?= $r['ROOM_NO'] ?></td>
              <td><?= $r['BLOCK'] ?></td>
              <td><?= $r['CAPACITY'] ?></td>
              <td>
                <div style="font-size:12px"><?= $r['occ'] ?>/<?= $r['CAPACITY'] ?></div>
                <div style="height:4px;background:#e2e8f0;border-radius:2px;margin-top:2px">
                  <div style="height:4px;background:<?= $barCol ?>;border-radius:2px;width:<?= $pct ?>%"></div>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    </div>
  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
