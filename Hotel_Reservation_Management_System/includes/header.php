<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Hotel Reservation';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> | The Metro Luxury Hotel</title>
<link rel="stylesheet" href="<?= e($asset_prefix ?? '') ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e($home_link ?? 'index.php') ?>">The Metro Luxury Hotel</a>
  <nav>
    <?php if (customer_logged_in()): ?>
      <a href="<?= e($asset_prefix ?? '') ?>my_bookings.php">My Bookings</a>
      <a href="<?= e($asset_prefix ?? '') ?>logout.php">Logout</a>
    <?php elseif (admin_logged_in()): ?>
      <a href="<?= e($asset_prefix ?? '') ?>admin/dashboard.php">Dashboard</a>
      <a href="<?= e($asset_prefix ?? '') ?>logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= e($asset_prefix ?? '') ?>register.php">Register</a>
      <a href="<?= e($asset_prefix ?? '') ?>login.php">Customer Login</a>
      <a href="<?= e($asset_prefix ?? '') ?>admin/login.php">Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
