<?php
$page_title = 'Edit Student';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: students.php'); exit; }

$s = $conn->query("SELECT * FROM STUDENTS WHERE STUDENT_ID=$id")->fetch_assoc();
if (!$s) { flash('Student not found.','danger'); header('Location: students.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fn    = clean($conn, $_POST['first_name']);
    $mn    = clean($conn, $_POST['middle_name']);
    $ln    = clean($conn, $_POST['last_name']);
    $mob   = clean($conn, $_POST['mobile_no']);
    $email = clean($conn, $_POST['email']);
    $dob   = clean($conn, $_POST['dob']);
    $batch = (int)$_POST['batch_year'];
    $gen   = clean($conn, $_POST['gender']);
    $str   = clean($conn, $_POST['street']);
    $city  = clean($conn, $_POST['city']);
    $state = clean($conn, $_POST['state']);
    $pin   = clean($conn, $_POST['pincode']);
    $room  = $_POST['room_no'] ? (int)$_POST['room_no'] : null;
    $bus   = $_POST['bus_no']  ? (int)$_POST['bus_no']  : null;

    if (!$fn) $errors[] = 'First name required';
    if (!$ln) $errors[] = 'Last name required';

    if (!$errors) {
        $mn_val  = $mn   ? "'$mn'"   : 'NULL';
        $str_val = $str  ? "'$str'"  : 'NULL';
        $city_v  = $city ? "'$city'" : 'NULL';
        $stat_v  = $state? "'$state'": 'NULL';
        $pin_v   = $pin  ? "'$pin'"  : 'NULL';
        $room_v  = $room  ? $room    : 'NULL';
        $bus_v   = $bus   ? $bus     : 'NULL';

        $conn->query("UPDATE STUDENTS SET
            FIRST_NAME='$fn', MIDDLE_NAME=$mn_val, LAST_NAME='$ln',
            MOBILE_NO='$mob', EMAIL='$email', DOB='$dob',
            BATCH_YEAR=$batch, GENDER='$gen',
            STREET=$str_val, CITY=$city_v, STATE=$stat_v, PINCODE=$pin_v,
            ROOM_NO=$room_v, BUS_NO=$bus_v
            WHERE STUDENT_ID=$id");
        flash('Student updated successfully!');
        header('Location: students.php'); exit;
    }
    // Repopulate $s for form
    $s = array_merge($s, $_POST);
}

$rooms = $conn->query("SELECT R.ROOM_NO, R.BLOCK, H.HOSTEL_NAME FROM ROOMS R JOIN HOSTEL H ON R.HOSTEL_ID=H.HOSTEL_ID ORDER BY H.HOSTEL_NAME,R.BLOCK");
$buses = $conn->query("SELECT BUS_NO, ROUTE FROM BUS ORDER BY BUS_NO");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Edit Student #<?= $id ?></span>
    </div>
    <a href="students.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  </div>
  <div class="page-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>✗ $e</div>"; ?></div><?php endif; ?>
    <form method="POST">
    <div class="row g-4">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Personal Information</div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">First Name *</label><input type="text" name="first_name" class="form-control" required value="<?= htmlspecialchars($s['FIRST_NAME']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">Middle Name</label><input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($s['MIDDLE_NAME']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">Last Name *</label><input type="text" name="last_name" class="form-control" required value="<?= htmlspecialchars($s['LAST_NAME']??'') ?>"></div>
              <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($s['EMAIL']??'') ?>"></div>
              <div class="col-md-6"><label class="form-label">Mobile No.</label><input type="text" name="mobile_no" class="form-control" maxlength="10" value="<?= htmlspecialchars($s['MOBILE_NO']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">Date of Birth</label><input type="date" name="dob" class="form-control" value="<?= $s['DOB']??'' ?>"></div>
              <div class="col-md-4"><label class="form-label">Batch Year</label><input type="number" name="batch_year" class="form-control" value="<?= $s['BATCH_YEAR']??'' ?>"></div>
              <div class="col-md-4"><label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                  <?php foreach (['MALE','FEMALE','OTHERS'] as $g): ?>
                  <option value="<?= $g ?>" <?= ($s['GENDER']??'')===$g?'selected':'' ?>><?= ucfirst(strtolower($g)) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="card mt-3">
          <div class="card-header">Address</div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-12"><label class="form-label">Street</label><input type="text" name="street" class="form-control" value="<?= htmlspecialchars($s['STREET']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($s['CITY']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?= htmlspecialchars($s['STATE']??'') ?>"></div>
              <div class="col-md-4"><label class="form-label">Pincode</label><input type="text" name="pincode" class="form-control" value="<?= htmlspecialchars($s['PINCODE']??'') ?>"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">Room Assignment</div>
          <div class="card-body p-4">
            <select name="room_no" class="form-select">
              <option value="">No Room</option>
              <?php while ($r = $rooms->fetch_assoc()): ?>
              <option value="<?= $r['ROOM_NO'] ?>" <?= ($s['ROOM_NO']??'')==$r['ROOM_NO']?'selected':'' ?>>
                <?= $r['HOSTEL_NAME'] ?> – Rm <?= $r['ROOM_NO'] ?> (Block <?= $r['BLOCK'] ?>)
              </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="card mt-3">
          <div class="card-header">Bus Assignment</div>
          <div class="card-body p-4">
            <select name="bus_no" class="form-select">
              <option value="">No Bus</option>
              <?php while ($b = $buses->fetch_assoc()): ?>
              <option value="<?= $b['BUS_NO'] ?>" <?= ($s['BUS_NO']??'')==$b['BUS_NO']?'selected':'' ?>>
                Bus #<?= $b['BUS_NO'] ?> – <?= htmlspecialchars($b['ROUTE']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <button type="submit" class="btn btn-primary w-100 py-2"><i class="fas fa-save me-2"></i>Update Student</button>
          <a href="students.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
