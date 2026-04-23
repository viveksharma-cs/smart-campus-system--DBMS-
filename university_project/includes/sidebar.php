<?php
$base = str_repeat('../', substr_count(ltrim(str_replace($_SERVER['DOCUMENT_ROOT'],'',$_SERVER['SCRIPT_FILENAME']),'/'), '/') - 1);
// Simple approach: always use relative path from project root
$pfx = ''; // files are in project root
?>
<nav class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-university"></i></div>
    <div class="brand-text">
      <span class="brand-name">UniMS</span>
      <span class="brand-sub">Management System</span>
    </div>
  </div>

  <div class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="index.php" class="nav-item <?= isActive('index.php') ?>">
      <i class="fas fa-gauge-high"></i><span>Dashboard</span>
    </a>

    <div class="nav-section-label">Academic</div>
    <a href="students.php" class="nav-item <?= isActive(['students.php','add_student.php','edit_student.php']) ?>">
      <i class="fas fa-user-graduate"></i><span>Students</span>
    </a>
    <a href="faculty.php" class="nav-item <?= isActive(['faculty.php','add_faculty.php','edit_faculty.php']) ?>">
      <i class="fas fa-chalkboard-teacher"></i><span>Faculty</span>
    </a>
    <a href="courses.php" class="nav-item <?= isActive(['courses.php','add_course.php']) ?>">
      <i class="fas fa-book-open"></i><span>Courses</span>
    </a>
    <a href="departments.php" class="nav-item <?= isActive('departments.php') ?>">
      <i class="fas fa-sitemap"></i><span>Departments</span>
    </a>
    <a href="enrollment.php" class="nav-item <?= isActive('enrollment.php') ?>">
      <i class="fas fa-clipboard-list"></i><span>Enrollment</span>
    </a>
    <a href="attendance.php" class="nav-item <?= isActive('attendance.php') ?>">
      <i class="fas fa-calendar-check"></i><span>Attendance</span>
    </a>

    <div class="nav-section-label">Finance & Infra</div>
    <a href="fees.php" class="nav-item <?= isActive('fees.php') ?>">
      <i class="fas fa-money-bill-wave"></i><span>Fees</span>
    </a>
    <a href="hostel.php" class="nav-item <?= isActive('hostel.php') ?>">
      <i class="fas fa-building"></i><span>Hostel & Rooms</span>
    </a>
    <a href="bus.php" class="nav-item <?= isActive('bus.php') ?>">
      <i class="fas fa-bus"></i><span>Bus</span>
    </a>

    <div class="nav-section-label">Developer</div>
    <a href="queries.php" class="nav-item <?= isActive('queries.php') ?>">
      <i class="fas fa-terminal"></i><span>SQL Query Runner</span>
    </a>
  </div>

  <div class="sidebar-footer">
    <i class="fas fa-circle-dot text-success me-1" style="font-size:8px"></i>
    MariaDB Connected
  </div>
</nav>
