<?php
$page_title = 'Add Student';
require_once 'includes/header.php';

$errors = []; $success = false;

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
    $room  = $_POST['room_no'] ? (int)$_POST['room_no'] : 'NULL';
    $bus   = $_POST['bus_no']  ? (int)$_POST['bus_no']  : 'NULL';

    if (!$fn) $errors[] = 'First name is required';
    if (!$ln) $errors[] = 'Last name is required';
    if (!$mob || !preg_match('/^\d{10}$/', $mob)) $errors[] = 'Valid 10-digit mobile required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (!$dob) $errors[] = 'Date of birth is required';
    if (!$batch) $errors[] = 'Batch year is required';

    if (!$errors) {
        $mn_val  = $mn  ? "'$mn'"  : 'NULL';
        $str_val = $str ? "'$str'" : 'NULL';
        $city_val= $city? "'$city'": 'NULL';
        $state_v = $state?  "'$state'":'NULL';
        $pin_val = $pin ? "'$pin'" : 'NULL';
        $room_val= is_int($room) ? $room : 'NULL';
        $bus_val = is_int($bus)  ? $bus  : 'NULL';

        $sql = "INSERT INTO STUDENTS (FIRST_NAME,MIDDLE_NAME,LAST_NAME,MOBILE_NO,EMAIL,DOB,BATCH_YEAR,GENDER,STREET,CITY,STATE,PINCODE,ROOM_NO,BUS_NO)
                VALUES ('$fn',$mn_val,'$ln','$mob','$email','$dob',$batch,'$gen',$str_val,$city_val,$state_v,$pin_val,$room_val,$bus_val)";
        if ($conn->query($sql)) {
            flash('Student added successfully!');
            header('Location: students.php'); exit;
        } else {
            $errors[] = 'DB Error: '.$conn->error;
        }
    }
}

$rooms = $conn->query("SELECT R.ROOM_NO, R.BLOCK, H.HOSTEL_NAME FROM ROOMS R JOIN HOSTEL H ON R.HOSTEL_ID=H.HOSTEL_ID ORDER BY H.HOSTEL_NAME, R.BLOCK");
$buses = $conn->query("SELECT BUS_NO, ROUTE FROM BUS ORDER BY BUS_NO");
?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">Add Student</span>
    </div>
    <a href="students.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  </div>
  <div class="page-body">
    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?><div>✗ <?= $e ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
    <div class="row g-4">
      <!-- Personal Info -->
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Personal Information</div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" class="form-control" required value="<?= htmlspecialchars($_POST['first_name']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($_POST['middle_name']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" class="form-control" required value="<?= htmlspecialchars($_POST['last_name']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile No. *</label>
                <input type="text" name="mobile_no" class="form-control" maxlength="10" placeholder="10-digit number" value="<?= htmlspecialchars($_POST['mobile_no']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="dob" class="form-control" required value="<?= $_POST['dob']??'' ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Batch Year *</label>
                <input type="number" name="batch_year" class="form-control" min="2000" max="2030" placeholder="e.g. 2022" required value="<?= $_POST['batch_year']??'' ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-select" required>
                  <option value="">Select</option>
                  <option value="MALE"   <?= ($_POST['gender']??'')==='MALE'?'selected':'' ?>>Male</option>
                  <option value="FEMALE" <?= ($_POST['gender']??'')==='FEMALE'?'selected':'' ?>>Female</option>
                  <option value="OTHERS" <?= ($_POST['gender']??'')==='OTHERS'?'selected':'' ?>>Others</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">Address</div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Street</label>
                <input type="text" name="street" class="form-control" value="<?= htmlspecialchars($_POST['street']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($_POST['city']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($_POST['state']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Pincode</label>
                <input type="text" name="pincode" class="form-control" maxlength="10" value="<?= htmlspecialchars($_POST['pincode']??'') ?>">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Assignments -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">Room Assignment</div>
          <div class="card-body p-4">
            <label class="form-label">Select Room</label>
            <select name="room_no" class="form-select">
              <option value="">No Room</option>
              <?php while ($r = $rooms->fetch_assoc()): ?>
              <option value="<?= $r['ROOM_NO'] ?>" <?= ($_POST['room_no']??'')==$r['ROOM_NO']?'selected':'' ?>>
                <?= $r['HOSTEL_NAME'] ?> – Rm <?= $r['ROOM_NO'] ?> (Block <?= $r['BLOCK'] ?>)
              </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">Bus Assignment</div>
          <div class="card-body p-4">
            <label class="form-label">Select Bus</label>
            <select name="bus_no" class="form-select">
              <option value="">No Bus</option>
              <?php while ($b = $buses->fetch_assoc()): ?>
              <option value="<?= $b['BUS_NO'] ?>" <?= ($_POST['bus_no']??'')==$b['BUS_NO']?'selected':'' ?>>
                Bus #<?= $b['BUS_NO'] ?> – <?= htmlspecialchars($b['ROUTE']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="mt-3">
          <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-save me-2"></i>Save Student
          </button>
          <a href="students.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>
<div id="overlay"></div>
<?php require_once 'includes/footer.php'; ?>
