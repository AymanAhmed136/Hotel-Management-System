<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin();
$rows=$pdo->query("SELECT c.customer_id,c.name,c.email,c.phone,c.created_at,COUNT(r.reservation_id) AS booking_count FROM customers c LEFT JOIN reservations r ON c.customer_id=r.customer_id GROUP BY c.customer_id ORDER BY c.created_at DESC")->fetchAll();
$page_title='Customers';$asset_prefix='../';$home_link='../index.php';include '../includes/header.php';
?>
<h2>Registered Customers</h2><div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Reservations</th><th>Registered</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['customer_id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= (int)$r['booking_count'] ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?>
</table></div>
<?php include '../includes/footer.php'; ?>
