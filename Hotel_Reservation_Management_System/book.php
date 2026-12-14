<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
require_customer();
$room_id=(int)($_GET['room_id']??$_POST['room_id']??0);
$stmt=$pdo->prepare("SELECT * FROM rooms WHERE room_id=? AND status='Available'"); $stmt->execute([$room_id]); $room=$stmt->fetch();
if(!$room){ flash('Room not found or currently unavailable.','error'); header('Location: index.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $in=$_POST['check_in']??''; $out=$_POST['check_out']??'';
 $today=date('Y-m-d');
 if(!$in || !$out || $in<$today || $out<=$in) $error='Choose valid dates. Check-out must be after check-in.';
 else {
   $start=new DateTime($in); $end=new DateTime($out); $nights=(int)$start->diff($end)->days;
   try {
     $pdo->beginTransaction();
     $lock=$pdo->prepare("SELECT room_id FROM rooms WHERE room_id=? AND status='Available' FOR UPDATE"); $lock->execute([$room_id]);
     if(!$lock->fetch()) throw new Exception('This room is not available.');
     $overlap=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id=? AND booking_status='Confirmed' AND check_in < ? AND check_out > ?");
     $overlap->execute([$room_id,$out,$in]);
     if((int)$overlap->fetchColumn()>0) throw new Exception('This room is already booked for at least one of those dates.');
     $total=$nights*(float)$room['price_per_night'];
     $insert=$pdo->prepare("INSERT INTO reservations(customer_id,room_id,check_in,check_out,total_cost) VALUES(?,?,?,?,?)");
     $insert->execute([$_SESSION['customer_id'],$room_id,$in,$out,$total]);
     $pdo->commit(); flash('Reservation confirmed successfully.'); header('Location: my_bookings.php'); exit;
   } catch(Throwable $ex) { if($pdo->inTransaction()) $pdo->rollBack(); $error=$ex->getMessage(); }
 }
}
$page_title='Book room'; $asset_prefix=''; include 'includes/header.php';
?>
<div class="panel form"><h2>Book <?= e($room['room_type']) ?> Room <?= e($room['room_number']) ?></h2>
<p class="price">৳<?= number_format((float)$room['price_per_night'],2) ?> per night</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="room_id" value="<?= $room_id ?>">
<label>Check-in date</label><input type="date" name="check_in" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['check_in']??'') ?>">
<label>Check-out date</label><input type="date" name="check_out" min="<?= date('Y-m-d',strtotime('+1 day')) ?>" required value="<?= e($_POST['check_out']??'') ?>">
<button>Confirm Reservation</button></form></div>
<?php include 'includes/footer.php'; ?>
