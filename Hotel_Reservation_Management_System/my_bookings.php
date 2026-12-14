<?php
require_once 'config/database.php'; require_once 'includes/functions.php'; require_customer();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['cancel_id'])){
 $stmt=$pdo->prepare("UPDATE reservations SET booking_status='Cancelled' WHERE reservation_id=? AND customer_id=? AND booking_status='Confirmed'");
 $stmt->execute([(int)$_POST['cancel_id'],$_SESSION['customer_id']]);
 flash($stmt->rowCount()?'Reservation cancelled.':'Reservation could not be cancelled.','success');
 header('Location: my_bookings.php'); exit;
}
$stmt=$pdo->prepare("SELECT r.*, rm.room_number,rm.room_type FROM reservations r JOIN rooms rm ON r.room_id=rm.room_id WHERE r.customer_id=? ORDER BY r.created_at DESC");
$stmt->execute([$_SESSION['customer_id']]); $rows=$stmt->fetchAll();
$page_title='My bookings'; $asset_prefix=''; include 'includes/header.php';
?>
<h2>My Reservations</h2><div class="table-wrap"><table><tr><th>Booking ID</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $r): ?><tr>
<td>#<?= (int)$r['reservation_id'] ?></td><td><?= e($r['room_type'].' '.$r['room_number']) ?></td><td><?= e($r['check_in']) ?></td><td><?= e($r['check_out']) ?></td><td>৳<?= number_format((float)$r['total_cost'],2) ?></td>
<td class="status <?= e($r['booking_status']) ?>"><?= e($r['booking_status']) ?></td><td>
<?php if($r['booking_status']==='Confirmed' && $r['check_in']>date('Y-m-d')): ?>
<form method="post" class="inline-form" data-confirm="Cancel this reservation?"><input type="hidden" name="cancel_id" value="<?= (int)$r['reservation_id'] ?>"><button class="danger">Cancel</button></form>
<?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">You have no reservations yet.</td></tr><?php endif; ?>
</table></div>
<?php include 'includes/footer.php'; ?>
