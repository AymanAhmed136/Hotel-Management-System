<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin();
$rooms=(int)$pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$customers=(int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$bookings=(int)$pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$active=(int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE booking_status='Confirmed'")->fetchColumn();
$page_title='Admin dashboard'; $asset_prefix='../'; $home_link='../index.php'; include '../includes/header.php';
?>
<h2>Admin Dashboard</h2><div class="grid">
<div class="card"><div class="muted">Total rooms</div><div class="stats"><?= $rooms ?></div></div>
<div class="card"><div class="muted">Customers</div><div class="stats"><?= $customers ?></div></div>
<div class="card"><div class="muted">All reservations</div><div class="stats"><?= $bookings ?></div></div>
<div class="card"><div class="muted">Confirmed bookings</div><div class="stats"><?= $active ?></div></div>
</div>
<div class="panel"><h3>Management</h3><div class="actions">
<a class="btn" href="rooms.php">Manage Rooms</a><a class="btn" href="reservations.php">Manage Reservations</a><a class="btn secondary" href="customers.php">View Customers</a><a class="btn secondary" href="../index.php">View Website</a>
</div></div>
<?php include '../includes/footer.php'; ?>
