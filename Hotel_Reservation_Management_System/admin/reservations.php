<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['reservation_id']??0);$status=$_POST['booking_status']??'';
 if(in_array($status,['Confirmed','Cancelled','Completed'],true)){
  $s=$pdo->prepare("UPDATE reservations SET booking_status=? WHERE reservation_id=?");$s->execute([$status,$id]);flash('Reservation status updated.');
 }
 header('Location: reservations.php');exit;
}
$rows=$pdo->query("SELECT r.*,c.name,c.email,rm.room_number,rm.room_type FROM reservations r JOIN customers c ON r.customer_id=c.customer_id JOIN rooms rm ON r.room_id=rm.room_id ORDER BY r.created_at DESC")->fetchAll();
$page_title='Manage reservations';$asset_prefix='../';$home_link='../index.php';include '../includes/header.php';
?>
<h2>Reservation Management</h2><div class="table-wrap"><table><tr><th>ID</th><th>Customer</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Update status</th></tr>
<?php foreach($rows as $r): ?><tr><td>#<?= (int)$r['reservation_id'] ?></td><td><?= e($r['name']) ?><br><small><?= e($r['email']) ?></small></td><td><?= e($r['room_type'].' '.$r['room_number']) ?></td><td><?= e($r['check_in']) ?> → <?= e($r['check_out']) ?></td><td>৳<?= number_format((float)$r['total_cost'],2) ?></td><td><?= e($r['booking_status']) ?></td><td><form method="post"><input type="hidden" name="reservation_id" value="<?= (int)$r['reservation_id'] ?>"><select name="booking_status"><?php foreach(['Confirmed','Cancelled','Completed'] as $s): ?><option <?= $r['booking_status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select><button>Update</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">No reservations found.</td></tr><?php endif; ?></table></div>
<?php include '../includes/footer.php'; ?>
