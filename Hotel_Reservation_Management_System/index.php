<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$page_title = 'Find your room';
$asset_prefix = '';
$home_link = 'index.php';
$stmt = $pdo->query("SELECT * FROM rooms WHERE status='Available' ORDER BY room_id DESC");
$rooms = $stmt->fetchAll();
include 'includes/header.php';
?>
<section class="hero">
<h1>Find a place to feel at home.</h1>
<p>Explore rooms, check availability for your dates, and manage your hotel reservations in one place.</p>
<a class="btn" href="register.php">Create an account</a>
<a class="btn secondary" href="login.php">Sign in</a>
</section>
<h2>Our Rooms</h2>
<div class="grid">
<?php foreach ($rooms as $room): ?>
<div class="card">
<h3><?= e($room['room_type']) ?> Room · <?= e($room['room_number']) ?></h3>
<p><?= e($room['description']) ?></p>
<p class="price">৳<?= number_format((float)$room['price_per_night'],2) ?> <small>/ night</small></p>
<p class="muted">Capacity: <?= (int)$room['capacity'] ?> guest(s)</p>
<a class="btn" href="book.php?room_id=<?= (int)$room['room_id'] ?>">Book this room</a>
</div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
