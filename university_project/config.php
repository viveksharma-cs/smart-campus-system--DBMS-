<?php
// ── Database Configuration for XAMPP MariaDB ──────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default: no password
define('DB_NAME', 'university_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif;padding:40px;background:#fff3f3;border:2px solid #e74c3c;border-radius:8px;max-width:600px;margin:60px auto;'>
      <h2 style='color:#e74c3c'>⚠ Database Connection Failed</h2>
      <p><strong>Error:</strong> " . $conn->connect_error . "</p>
      <hr>
      <p>Make sure:</p>
      <ul>
        <li>XAMPP is running (Apache + MySQL/MariaDB started)</li>
        <li>You imported <code>database.sql</code> in phpMyAdmin</li>
        <li>Database name is <code>university_db</code></li>
      </ul>
    </div>");
}
$conn->set_charset("utf8mb4");

// ── Helper: sanitize input ─────────────────────────────────
function clean($conn, $val) {
    return $conn->real_escape_string(trim($val));
}

// ── Helper: flash message ──────────────────────────────────
function flash($msg, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        $icon = $f['type'] === 'success' ? '✓' : '✗';
        echo "<div class='alert alert-{$f['type']} alert-dismissible fade show' role='alert'>
            <strong>{$icon}</strong> {$f['msg']}
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
        unset($_SESSION['flash']);
    }
}
?>
