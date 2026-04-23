<?php
session_start();
require_once __DIR__ . '/../config.php';
$page_title = $page_title ?? 'University MS';

// active page helper
function isActive($pages) {
    $current = basename($_SERVER['PHP_SELF']);
    if (is_array($pages)) return in_array($current, $pages) ? 'active' : '';
    return $current === $pages ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?> | UniMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= str_repeat('../', substr_count(basename(dirname($_SERVER['PHP_SELF'])), '/')) ?>assets/css/style.css">
</head>
<body>
<div class="wrapper">
